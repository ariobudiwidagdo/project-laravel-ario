<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Tourism extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'tourism';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_CLOSED = 'closed';

    public const TYPE_NATURE = 'alam';
    public const TYPE_CULTURE = 'budaya';
    public const TYPE_CULINARY = 'kuliner';
    public const TYPE_HISTORY = 'sejarah';
    public const TYPE_RELIGION = 'religi';
    public const TYPE_MANMADE = 'buatan';

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'user_id',
        'description',
        'short_description',
        'type',
        'address',
        'village',
        'district',
        'latitude',
        'longitude',
        'ticket_price',
        'opening_hours',
        'phone',
        'facilities',
        'activities',
        'thumbnail',
        'gallery',
        'status',
        'view_count',
        'avg_rating',
        'rating_count',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'activities' => 'array',
            'gallery' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'view_count' => 'integer',
            'rating_count' => 'integer',
            'avg_rating' => 'float',
            'is_featured' => 'boolean',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Tourism $tourism): void {
            if (empty($tourism->slug)) {
                $tourism->slug = Str::slug($tourism->name) . '-' . Str::random(5);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->active();
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    public function getMapLinkAttribute(): ?string
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_NATURE => 'bg-green-100 text-green-800',
            self::TYPE_CULTURE => 'bg-purple-100 text-purple-800',
            self::TYPE_CULINARY => 'bg-orange-100 text-orange-800',
            self::TYPE_HISTORY => 'bg-amber-100 text-amber-800',
            self::TYPE_RELIGION => 'bg-blue-100 text-blue-800',
            self::TYPE_MANMADE => 'bg-slate-100 text-slate-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_NATURE => 'Alam',
            self::TYPE_CULTURE => 'Budaya',
            self::TYPE_CULINARY => 'Kuliner',
            self::TYPE_HISTORY => 'Sejarah',
            self::TYPE_RELIGION => 'Religi',
            self::TYPE_MANMADE => 'Buatan',
            default => ucfirst($this->type),
        };
    }
}
