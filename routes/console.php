<?php

use App\Services\DriveBookSync;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('medmind:sync-book', function (DriveBookSync $sync): int {
    try {
        $result = $sync->run();
    } catch (RuntimeException $exception) {
        $this->error($exception->getMessage());

        return 1;
    }

    $this->info(match (true) {
        $result === null => 'Sinkronisasi lain sedang berjalan.',
        $result['changed'] => "E-book diperbarui. {$result['downloaded']} gambar diunduh.",
        default => 'Gambar e-book sudah sesuai dengan Drive.',
    });

    return 0;
})->purpose('Sinkronkan gambar e-book MedMind dari folder Google Drive');

Schedule::command('medmind:sync-book')
    ->everyFiveMinutes()
    ->when(fn () => filled(config('medmind.drive.api_key')))
    ->appendOutputTo(storage_path('logs/medmind-book-sync.log'));
