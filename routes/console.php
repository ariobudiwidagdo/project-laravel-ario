<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:site-stats', function (): void {
    $this->info('=== Portal Kotim Site Stats ===');
    $this->newLine();
    $this->table(
        ['Metric', 'Count'],
        [
            ['Total UMKM', \App\Models\Umkm::count()],
            ['Active UMKM', \App\Models\Umkm::active()->count()],
            ['Total Pariwisata', \App\Models\Tourism::count()],
            ['Active Pariwisata', \App\Models\Tourism::active()->count()],
            ['Published Articles', \App\Models\Article::published()->count()],
            ['Registered Users', \App\Models\User::count()],
        ]
    );
})->purpose('Display site statistics');
