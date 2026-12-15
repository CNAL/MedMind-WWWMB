<?php

namespace App\Services;

final class BookImages
{
    public function storage(): string
    {
        return config('medmind.drive.storage');
    }

    public function manifest(): array
    {
        $path = $this->storage().'/manifest.json';
        $json = is_file($path) ? file_get_contents($path) : false;

        $images = is_string($json) ? (json_decode($json, true)['images'] ?? null) : null;

        return is_array($images) ? $images : [];
    }

    public function path(string $filename): string
    {
        $checksum = $this->manifest()[$filename] ?? null;

        if (is_string($checksum) && preg_match('/\A[a-f0-9]{32}\z/', $checksum)) {
            $synced = $this->storage().'/'.$checksum.'.png';

            if (is_file($synced)) {
                return $synced;
            }
        }

        return public_path('assets/book/'.$filename);
    }
}
