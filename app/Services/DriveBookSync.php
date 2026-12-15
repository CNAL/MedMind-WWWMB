<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use RuntimeException;

final class DriveBookSync
{
    private const MAX_IMAGE_BYTES = 20 * 1024 * 1024;

    public function __construct(private readonly BookImages $book) {}

    /** @return array{changed: bool, downloaded: int}|null Null means another sync holds the lock. */
    public function run(): ?array
    {
        $key = trim((string) config('medmind.drive.api_key'));
        $folder = (string) config('medmind.drive.folder');

        if ($key === '' || ! preg_match('/\A[A-Za-z0-9_-]+\z/', $folder)) {
            throw new RuntimeException('Atur MEDMIND_DRIVE_API_KEY dan ID folder Drive yang valid.');
        }

        $directory = $this->book->storage();
        File::ensureDirectoryExists($directory);
        $lock = fopen($directory.'/sync.lock', 'c');

        if ($lock === false) {
            throw new RuntimeException('Folder cache gambar tidak dapat ditulis.');
        }

        try {
            if (! flock($lock, LOCK_EX | LOCK_NB)) {
                return null;
            }

            return $this->sync($this->client($key), $folder);
        } finally {
            fclose($lock);
        }
    }

    private function client(string $key): PendingRequest
    {
        return Http::baseUrl('https://www.googleapis.com/drive/v3')
            ->withHeaders(['X-Goog-Api-Key' => $key])
            ->withoutRedirecting()
            ->connectTimeout(8)
            ->timeout(30);
    }

    private function sync(PendingRequest $http, string $folder): array
    {
        $filenames = array_map(fn (string $label) => $label.'.png', array_values(config('medmind.book_pages')));
        $files = $this->listPages(clone $http, $folder, $filenames);
        $images = [];
        $downloaded = 0;

        foreach ($filenames as $filename) {
            $file = $files[$filename];
            $checksum = strtolower((string) ($file['md5Checksum'] ?? ''));
            $size = filter_var($file['size'] ?? null, FILTER_VALIDATE_INT);

            if (($file['mimeType'] ?? null) !== 'image/png' || ! preg_match('/\A[a-f0-9]{32}\z/', $checksum)
                || $size === false || $size < 1 || $size > self::MAX_IMAGE_BYTES) {
                throw new RuntimeException("Aset {$filename} di Drive harus berupa PNG valid dan maksimal 20 MB.");
            }

            $downloaded += (int) $this->cacheImage(clone $http, $filename, $file, $checksum, $size);
            $images[$filename] = $checksum;
        }

        $changed = $images !== $this->book->manifest();

        if ($changed) {
            File::replace($this->book->storage().'/manifest.json', json_encode(['images' => $images], JSON_THROW_ON_ERROR));
        }

        return ['changed' => $changed, 'downloaded' => $downloaded];
    }

    private function listPages(PendingRequest $http, string $folder, array $filenames): array
    {
        $expected = array_combine(array_map('strtolower', $filenames), $filenames);
        $selected = [];
        $seen = [];
        $query = [
            'q' => "'{$folder}' in parents and trashed = false",
            'fields' => 'nextPageToken,files(id,name,mimeType,md5Checksum,size,resourceKey)',
            'orderBy' => 'modifiedTime desc,createdTime desc',
            'pageSize' => 100,
            'supportsAllDrives' => 'true',
            'includeItemsFromAllDrives' => 'true',
        ];

        do {
            $response = $http->get('/files', $query);
            $this->requireSuccess($response, 'membaca folder');

            foreach ($response->json('files', []) as $file) {
                $filename = $expected[strtolower($file['name'] ?? '')] ?? null;
                if ($filename !== null) {
                    // Drive lists the most recently modified file first, including duplicate names.
                    $selected[$filename] ??= $file;
                }
            }

            $token = $response->json('nextPageToken');
            if ($token && isset($seen[$token])) {
                throw new RuntimeException('Drive mengulang token daftar file.');
            }
            if ($token) {
                $seen[$token] = true;
                $query['pageToken'] = $token;
            }
        } while ($token && count($selected) < count($expected));

        $missing = array_diff($filenames, array_keys($selected));
        if ($missing !== []) {
            throw new RuntimeException('Halaman belum lengkap di Drive: '.implode(', ', $missing).'.');
        }

        return $selected;
    }

    private function cacheImage(PendingRequest $http, string $filename, array $file, string $checksum, int $size): bool
    {
        $directory = $this->book->storage();
        $cached = $directory.'/'.$checksum.'.png';

        clearstatcache(true, $cached);
        if (is_file($cached) && filesize($cached) === $size) {
            return false;
        }

        $staged = tempnam($directory, 'page-');
        if ($staged === false) {
            throw new RuntimeException('File sementara sinkronisasi tidak dapat dibuat.');
        }

        try {
            $bundled = public_path('assets/book/'.$filename);
            if (is_file($bundled) && md5_file($bundled) === $checksum) {
                if (! copy($bundled, $staged)) {
                    throw new RuntimeException("Salinan lokal {$filename} gagal disiapkan.");
                }
                $downloaded = false;
            } else {
                $id = rawurlencode($file['id']);
                if (! empty($file['resourceKey'])) {
                    $http->withHeaders(['X-Goog-Drive-Resource-Keys' => $id.'/'.$file['resourceKey']]);
                }
                $response = $http->withOptions(['sink' => $staged, 'progress' => function ($total, $received) use ($size) {
                    if ($total > $size || $received > $size) {
                        throw new RuntimeException('Unduhan Drive melebihi ukuran file terdaftar.');
                    }
                }])->get('/files/'.$id, ['alt' => 'media', 'supportsAllDrives' => 'true']);
                $this->requireSuccess($response, "mengunduh {$filename}");
                $downloaded = true;
            }

            clearstatcache(true, $staged);
            if (filesize($staged) !== $size || md5_file($staged) !== $checksum) {
                throw new RuntimeException("Isi {$filename} berubah saat sinkronisasi atau unduhan tidak lengkap.");
            }

            $image = @getimagesize($staged);
            if ($image === false || $image[2] !== IMAGETYPE_PNG || $image[0] * $image[1] > 30_000_000) {
                throw new RuntimeException("Gambar {$filename} tidak valid atau resolusinya terlalu besar.");
            }

            chmod($staged, 0664);
            if (! rename($staged, $cached)) {
                throw new RuntimeException("Cache {$filename} tidak dapat disimpan.");
            }

            return $downloaded;
        } finally {
            if (is_file($staged)) {
                unlink($staged);
            }
        }
    }

    private function requireSuccess(Response $response, string $action): void
    {
        if (! $response->successful()) {
            throw new RuntimeException("Google Drive gagal {$action} (HTTP {$response->status()}).");
        }
    }
}
