<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Umkm>
 */
final class UmkmFactory extends Factory
{
    protected $model = Umkm::class;

    private array $districts = [
        'Sangatta Selatan',
        'Sangatta Utara',
        'Sangatta Barat',
        'Teluk Pandan',
        'Batu Ampar',
        'Busang',
        'Kongan',
        'Muara Wahau',
        'Telen',
        'Kaubun',
    ];

    private array $villages = [
        'Sangatta Kota',
        'Sumber Rejo',
        'Kebon Agung',
        'Griya Tama',
        'Karya Harapan',
        'Bukit Biru',
        'Air Hitam',
    ];

    public function definition(): array
    {
        $name = fake()->unique()->company();
        $prices = [
            null,
            'Rp 10.000 - Rp 50.000',
            'Rp 50.000 - Rp 200.000',
            'Rp 200.000 - Rp 1.000.000',
            'Rp 1.000.000+',
        ];

        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'category_id' => Category::factory()->umkmType(),
            'user_id' => User::factory(),
            'description' => fake()->paragraphs(5, true),
            'short_description' => fake()->optional()->sentence(15),
            'owner_name' => fake()->optional()->name(),
            'address' => fake()->address(),
            'village' => fake()->randomElement($this->villages),
            'district' => fake()->randomElement($this->districts),
            'city' => 'Kutai Timur',
            'phone' => fake()->optional()->phoneNumber(),
            'whatsapp' => '08' . fake()->unique()->numerify('##########'),
            'email' => fake()->optional()->companyEmail(),
            'website' => fake()->optional()->url(),
            'facebook' => fake()->optional()->url(),
            'instagram' => fake()->optional()->userName(),
            'tokopedia' => fake()->optional()->userName(),
            'shopee' => fake()->optional()->userName(),
            'latitude' => fake()->latitude(-0.5, 2.0),
            'longitude' => fake()->longitude(116.0, 118.0),
            'thumbnail' => null,
            'gallery' => null,
            'price_range' => fake()->randomElement($prices),
            'min_order' => fake()->optional()->numberBetween(1, 10),
            'status' => fake()->randomElement([
                Umkm::STATUS_ACTIVE,
                Umkm::STATUS_ACTIVE,
                Umkm::STATUS_ACTIVE,
                Umkm::STATUS_DRAFT,
            ]),
            'view_count' => fake()->numberBetween(0, 5000),
            'rating_count' => fake()->numberBetween(0, 100),
            'avg_rating' => round(fake()->numberBetween(20, 50) / 10, 1),
            'is_featured' => fake()->boolean(20),
            'verified_at' => fake()->optional()->dateTimeBetween('-6 months', 'now'),
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'updated_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function active(): self
    {
        return $this->state(fn (): array => [
            'status' => Umkm::STATUS_ACTIVE,
        ]);
    }

    public function featured(): self
    {
        return $this->state(fn (): array => [
            'status' => Umkm::STATUS_ACTIVE,
            'is_featured' => true,
        ]);
    }
}
