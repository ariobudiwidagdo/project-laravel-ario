<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Article>
 */
final class ArticleFactory extends Factory
{
    protected $model = Article::class;

    private array $titles = [
        'Pemerintah Kotim Gelar Festival UMKM Tahunan',
        'Destinasi Wisata Baru di Teluk Pandan Resmi Dibuka',
        'Potensi Ekonomi Kreatif di Kutai Timur',
        'Ragam Kuliner Khas Sangatta Wajib Dicoba',
        'Program Bantuan UMKM Kotim Tahun Ini',
        'Pariwisata Alam Kotim Menjanjikan Investasi',
        'Kisah Sukses Pengusaha Lokal Muda Kotim',
        'Infrastruktur Jalan di Wilayah Pedesaan Diperbaiki',
        'Budaya Dayak di Kutai Timur Perlu Dilestarikan',
        'Kuliner Olahan Sagu Makanan Tradisional Khas Kotim',
        'Pelatihan Digital Marketing Untuk Pelaku UMKM',
        'Fasilitas Pantai Teluk Pandan Akan Ditingkatkan',
    ];

    public function definition(): array
    {
        $title = fake()->randomElement($this->titles) . ' ' . fake()->numerify('###');
        $content = '<p>' . implode('</p><p>', fake()->paragraphs(8)) . '</p>';
        $published = fake()->boolean(70);

        return [
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'category_id' => Category::factory()->articleType(),
            'author_id' => User::factory(),
            'excerpt' => Str::limit(strip_tags($content), 200),
            'content' => $content,
            'thumbnail' => null,
            'thumbnail_caption' => fake()->optional()->sentence(),
            'status' => $published ? Article::STATUS_PUBLISHED : Article::STATUS_DRAFT,
            'published_at' => $published ? fake()->dateTimeBetween('-6 months', 'now') : null,
            'view_count' => fake()->numberBetween(0, 20000),
            'comment_count' => fake()->numberBetween(0, 50),
            'is_featured' => fake()->boolean(20),
            'allow_comments' => true,
            'meta_title' => Str::limit($title, 60),
            'meta_description' => Str::limit(strip_tags($content), 160),
            'meta_keywords' => implode(', ', fake()->words(5)),
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'updated_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function published(): self
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    public function featured(): self
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'is_featured' => true,
            'view_count' => fake()->numberBetween(5000, 50000),
        ]);
    }

    public function draft(): self
    {
        return $this->state(fn (): array => [
            'status' => Article::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}
