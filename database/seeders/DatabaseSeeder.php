<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Tourism;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()
            ->admin()
            ->create([
                'email_verified_at' => now(),
            ]);

        User::factory(2)->editor()->create();
        User::factory(10)->create();

        $umkmCategories = [
            ['name' => 'Makanan & Minuman', 'icon' => '🍜', 'color' => '#f97316', 'is_featured' => true],
            ['name' => 'Kerajinan Tangan', 'icon' => '🧶', 'color' => '#8b5cf6', 'is_featured' => true],
            ['name' => 'Fashion & Tekstil', 'icon' => '👕', 'color' => '#ec4899', 'is_featured' => true],
            ['name' => 'Pertanian & Perkebunan', 'icon' => '🌿', 'color' => '#22c55e', 'is_featured' => true],
            ['name' => 'Perikanan & Hasil Laut', 'icon' => '🐟', 'color' => '#0ea5e9', 'is_featured' => false],
            ['name' => 'Kuliner & Catering', 'icon' => '🍱', 'color' => '#f43f5e', 'is_featured' => false],
            ['name' => 'Jasa & Layanan', 'icon' => '💼', 'color' => '#6366f1', 'is_featured' => false],
            ['name' => 'Produk Kreatif', 'icon' => '🎨', 'color' => '#14b8a6', 'is_featured' => false],
        ];

        foreach ($umkmCategories as $cat) {
            Category::factory()->umkmType()->create($cat);
        }

        $tourismCategories = [
            ['name' => 'Pantai', 'icon' => '🏖️', 'color' => '#0ea5e9', 'is_featured' => true],
            ['name' => 'Air Terjun', 'icon' => '💧', 'color' => '#06b6d4', 'is_featured' => true],
            ['name' => 'Taman Nasional', 'icon' => '🌳', 'color' => '#22c55e', 'is_featured' => true],
            ['name' => 'Budaya & Sejarah', 'icon' => '🏛️', 'color' => '#f59e0b', 'is_featured' => false],
            ['name' => 'Kuliner', 'icon' => '🍽️', 'color' => '#ef4444', 'is_featured' => false],
            ['name' => 'Religi', 'icon' => '🕌', 'color' => '#84cc16', 'is_featured' => false],
        ];

        foreach ($tourismCategories as $cat) {
            Category::factory()->tourismType()->create($cat);
        }

        $articleCategories = [
            ['name' => 'Berita Daerah', 'icon' => '📰', 'color' => '#ef4444', 'is_featured' => true],
            ['name' => 'UMKM', 'icon' => '🏪', 'color' => '#f97316', 'is_featured' => true],
            ['name' => 'Pariwisata', 'icon' => '✈️', 'color' => '#3b82f6', 'is_featured' => true],
            ['name' => 'Ekonomi', 'icon' => '💰', 'color' => '#22c55e', 'is_featured' => false],
            ['name' => 'Budaya', 'icon' => '🎭', 'color' => '#8b5cf6', 'is_featured' => false],
            ['name' => 'Opini', 'icon' => '💭', 'color' => '#64748b', 'is_featured' => false],
        ];

        foreach ($articleCategories as $cat) {
            Category::factory()->articleType()->create($cat);
        }

        Umkm::factory(4)->featured()->create();
        Umkm::factory(36)->active()->create();
        Umkm::factory(8)->create();

        Tourism::factory(4)->featured()->create();
        Tourism::factory(26)->active()->create();
        Tourism::factory(6)->create();

        Article::factory(3)->featured()->create(['author_id' => $admin->id]);
        Article::factory(27)->published()->create();
        Article::factory(10)->draft()->create();

        Article::published()->get()->each(function (Article $article): void {
            Comment::factory(random_int(0, 8))
                ->approved()
                ->create(['article_id' => $article->id]);
        });

        $this->command->info('✅ Database seeded successfully!');
        $this->command->newLine();
        $this->command->table(['Akun Login'], [
            ['Email: admin@lokalkotim.id', 'Password: password', 'Role: Admin'],
            ['Cek Users lain di database', 'Password: password', 'Semua role'],
        ]);
    }
}
