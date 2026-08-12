<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'author_id',
        'excerpt',
        'content',
        'thumbnail',
        'thumbnail_caption',
        'status',
        'published_at',
        'view_count',
        'comment_count',
        'is_featured',
        'allow_comments',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'view_count' => 'integer',
            'comment_count' => 'integer',
            'is_featured' => 'boolean',
            'allow_comments' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Article $article): void {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title) . '-' . Str::random(5);
            }
            if (empty($article->excerpt)) {
                $article->excerpt = Str::limit(strip_tags($article->content), 200);
            }
            if (empty($article->meta_title)) {
                $article->meta_title = Str::limit($article->title, 60);
            }
            if (empty($article->meta_description)) {
                $article->meta_description = Str::limit($article->excerpt ?? strip_tags($article->content), 160);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->published();
    }

    public function scopeRecent(Builder $query, int $limit = 5): Builder
    {
        return $query->published()->orderByDesc('published_at')->limit($limit);
    }

    public function scopePopular(Builder $query, int $limit = 5): Builder
    {
        return $query->published()->orderByDesc('view_count')->limit($limit);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && $this->published_at && $this->published_at <= now();
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }

    public function allComments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function relatedArticles(int $limit = 3): Builder
    {
        return self::published()
            ->where('id', '!=', $this->id)
            ->where(function (Builder $query): void {
                if ($this->category_id) {
                    $query->where('category_id', $this->category_id);
                }
            })
            ->inRandomOrder()
            ->limit($limit);
    }

    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));

        return (int) ceil($wordCount / 200);
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->published_at
            ? $this->published_at->isoFormat('D MMMM YYYY')
            : $this->created_at->isoFormat('D MMMM YYYY');
    }
}
