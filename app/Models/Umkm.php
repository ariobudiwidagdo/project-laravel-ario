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

class Umkm extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_REJECTED = 'rejected';

    protected $table = 'umkm';

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'user_id',
        'description',
        'short_description',
        'owner_name',
        'address',
        'village',
        'district',
        'city',
        'phone',
        'whatsapp',
        'email',
        'website',
        'facebook',
        'instagram',
        'tokopedia',
        'shopee',
        'latitude',
        'longitude',
        'thumbnail',
        'gallery',
        'price_range',
        'min_order',
        'status',
        'view_count',
        'rating_count',
        'avg_rating',
        'is_featured',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'min_order' => 'integer',
            'view_count' => 'integer',
            'rating_count' => 'integer',
            'avg_rating' => 'float',
            'is_featured' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Umkm $umkm): void {
            if (empty($umkm->slug)) {
                $umkm->slug = Str::slug($umkm->name) . '-' . Str::random(5);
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

    public function scopeByDistrict($query, ?string $district)
    {
        if ($district) {
            return $query->where('district', $district);
        }

        return $query;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function owner(): BelongsTo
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

    public function getWhatsappLinkAttribute(): ?string
    {
        if (!$this->whatsapp) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return "https://wa.me/{$phone}";
    }

    public function getMapLinkAttribute(): ?string
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }
}
