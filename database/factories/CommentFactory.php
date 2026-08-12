<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
final class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        $isUser = fake()->boolean(60);

        return [
            'article_id' => Article::factory()->published(),
            'user_id' => $isUser ? User::factory() : null,
            'parent_id' => null,
            'guest_name' => $isUser ? null : fake()->name(),
            'guest_email' => $isUser ? null : fake()->email(),
            'content' => fake()->paragraphs(rand(1, 3), true),
            'status' => fake()->randomElement([
                Comment::STATUS_APPROVED,
                Comment::STATUS_APPROVED,
                Comment::STATUS_PENDING,
            ]),
            'ip_address' => fake()->optional()->ipv4(),
            'user_agent' => fake()->optional()->userAgent(),
            'created_at' => fake()->dateTimeBetween('-1 year', 'now'),
            'updated_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }

    public function approved(): self
    {
        return $this->state(fn (): array => [
            'status' => Comment::STATUS_APPROVED,
        ]);
    }

    public function asReply(int $parentId): self
    {
        return $this->state(fn (): array => [
            'parent_id' => $parentId,
        ]);
    }
}
