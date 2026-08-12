<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
final class UserFactory extends Factory
{
    protected static ?string $password;

    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => self::$password ??= Hash::make('password'),
            'role' => fake()->randomElement([User::ROLE_USER, User::ROLE_USER, User::ROLE_USER, User::ROLE_EDITOR]),
            'avatar' => null,
            'bio' => fake()->optional()->sentence(),
            'phone' => fake()->optional()->phoneNumber(),
            'remember_token' => Str::random(10),
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
        ];
    }

    public function admin(): self
    {
        return $this->state(fn (): array => [
            'name' => 'Administrator Kotim',
            'email' => 'admin@lokalkotim.id',
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function editor(): self
    {
        return $this->state(fn (): array => [
            'role' => User::ROLE_EDITOR,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}
