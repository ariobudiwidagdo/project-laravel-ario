<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Tourism;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Tourism>
 */
final class TourismFactory extends Factory
{
    protected $model = Tourism::class;

    private array $types = [
        Tourism::TYPE_NATURE,
        Tourism::TYPE_CULTURE,
        Tourism::TYPE_CULINARY,
        Tourism::TYPE_HISTORY,
        Tourism::TYPE_RELIGION,
        Tourism::TYPE_MANMADE,
    ];

    private array $natureNames = [
        'Air Terjun Tepian',
        'Pantai Teluk Pandan',
        'Hutan Mangrove Sangatta',
        'Danau Kacang',
        'Bukit Biru',
        'Gua Batu Putih',
        'Sungai Sangatta',
    ];

    private array $facilities = [
        'Parkiran luas',
        'Toilet umum',
        'Warung makan',
        'Area foto',
        'Pendopo',
        'Mushola',
        'Papan informasi',
        'Tempat sampah',
        'Jalur pejalan kaki',
        'Tempat duduk',
    ];

    private array $activities = [
        'Berenang',
        'Fotografi',
        'Tracking',
        'Camping',
        'Memancing',
        'Wisata kuliner',
        'Belajar budaya',
        'Snorkeling',
        'Outbound',
    ];

    public function definition(): array
    {
        $name = fake()->randomElement($this->natureNames) . ' ' . fake()->word();
        $ticket = [null, 'Gratis', 'Rp 5.000', 'Rp 10.000', 'Rp 25.000', 'Rp 50.000'];

        $randomFacilities = fake()->randomElements($this->facilities, fake()->numberBetween(3, 7));
        $randomActivities = fake()->randomElements($this->activities, fake()->numberBetween(1, 5));

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'category_id' => Category::factory()->tourismType(),
            'user_id' => User::factory(),
            'description' => fake()->paragraphs(6, true),
            'short_description' => fake()->optional()->sentence(15),
            'type' => fake()->randomElement($this->types),
            'address' => fake()->address(),
            'village' => fake()->word() . ' Village',
            'district' => fake()->randomElement(['Sangatta Selatan', 'Teluk Pandan', 'Batu Ampar', 'Telen']),
            'latitude' => fake()->latitude(-0.5, 2.0),
            'longitude' => fake()->longitude(116.0, 118.0),
            'ticket_price' => fake()->randomElement($ticket),
            'opening_hours' => fake()->randomElement([
                'Setiap hari, 07.00 - 17.00 WITA',
                'Senin - Jumat, 08.00 - 16.00 WITA',
                'Hari libur, 06.00 - 18.00 WITA',
                '24 jam',
            ]),
            'phone' => fake()->optional()->phoneNumber(),
            'facilities' => array_values($randomFacilities),
            'activities' => array_values($randomActivities),
            'thumbnail' => null,
            'gallery' => null,
            'status' => fake()->randomElement([
                Tourism::STATUS_ACTIVE,
                Tourism::STATUS_ACTIVE,
                Tourism::STATUS_ACTIVE,
                Tourism::STATUS_DRAFT,
            ]),
            'view_count' => fake()->numberBetween(0, 10000),
            'avg_rating' => round(fake()->numberBetween(25, 50) / 10, 1),
            'rating_count' => fake()->numberBetween(0, 200),
            'is_featured' => fake()->boolean(25),
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'updated_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function active(): self
    {
        return $this->state(fn (): array => [
            'status' => Tourism::STATUS_ACTIVE,
        ]);
    }

    public function featured(): self
    {
        return $this->state(fn (): array => [
            'status' => Tourism::STATUS_ACTIVE,
            'is_featured' => true,
        ]);
    }
}
