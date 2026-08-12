<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Console\Command;

final class SiteStatsCommand extends Command
{
    protected $signature   = 'app:site-stats';
    protected $description = 'Tampilkan ringkasan statistik portal UMKM & Pariwisata Kotim';

    public function handle(): int
    {
        $this->newLine();
        $this->line('  📊 <options=bold,fg=cyan>STATISTIK PORTAL LOKALKOTIM.ID</>');
        $this->newLine();

        $this->table(
            ['Modul', 'Total', 'Draft', 'Aktif/Terbit', 'Unggulan'],
            [
                [
                    '🏪 UMKM',
                    Umkm::withTrashed()->count(),
                    Umkm::where('status', 'draft')->count(),
                    Umkm::active()->count(),
                    Umkm::featured()->count(),
                ],
                [
                    '✈️  Pariwisata',
                    Tourism::withTrashed()->count(),
                    Tourism::where('status', 'draft')->count(),
                    Tourism::active()->count(),
                    Tourism::featured()->count(),
                ],
                [
                    '📰 Artikel',
                    Article::withTrashed()->count(),
                    Article::where('status', 'draft')->count(),
                    Article::published()->count(),
                    Article::featured()->count(),
                ],
                [
                    '📁 Kategori',
                    Category::withTrashed()->count(),
                    '-',
                    Category::query()->count(),
                    Category::where('is_featured', true)->count(),
                ],
                [
                    '👥 Pengguna',
                    User::withTrashed()->count(),
                    '-',
                    User::query()->count(),
                    '-',
                ],
            ]
        );

        $this->newLine();
        $this->line('  ✅ Admin Login     : <fg=green;options=bold>admin@lokalkotim.id</> / password');
        $this->line('  💡 Seed dengan     : <fg=white;bg=gray>php artisan migrate:fresh --seed</>');
        $this->newLine();

        return self::SUCCESS;
    }
}
