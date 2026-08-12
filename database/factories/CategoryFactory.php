<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
final class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $types = [Category::TYPE_UMKM, Category::TYPE_TOURISM, Category::TYPE_ARTICLE];
        $name = fake()->unique()->word();

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'type' => fake()->randomElement($types),
            'icon' => fake()->randomElement(['🏪', '🏖️', '🍜', '🗞️', '🏛️', '🌿']),
            'description' => fake()->optional()->sentence(),
            'color' => fake()->randomElement(['#22c55e', '#f97316', '#3b82f6', '#8b5cf6', '#ec4899']),
            'is_featured' => fake()->boolean(30),
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }

    public function umkmType(): self
    {
        return $this->state(fn (): array => [
            'type' => Category::TYPE_UMKM,
        ]);
    }

    public function tourismType(): self
    {
        return $this->state(fn (): array => [
            'type' => Category::TYPE_TOURISM,
        ]);
    }

    public function articleType(): self
    {
        return $this->state(fn (): array => [
            'type' => Category::TYPE_ARTICLE,
        ]);
    }
}
