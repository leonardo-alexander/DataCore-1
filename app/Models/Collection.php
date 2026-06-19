<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Collection extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'type',
        'price',
        'status',
        'quality_score',
        'quality_avg',
        'cleaning_report'
    ];

    protected $casts = [
        'price' => 'integer',
        'quality_score' => 'float',
        'quality_avg' => 'float',
        'cleaning_report' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Collection $collection) {
            if (empty($collection->slug)) {
                $collection->slug = static::uniqueSlug($collection->title);
            }
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'dataset';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('position');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(Entry::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isFree(): bool
    {
        return (int) $this->price === 0;
    }

    public function cleanState(): string
    {
        if ($this->entries()->whereNotNull('clean2_data')->exists()) {
            return 'clean2';
        }

        if ($this->entries()->whereNotNull('clean1_data')->exists()) {
            return 'clean1';
        }

        return 'raw';
    }

    public function averageRating(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    public function purchasedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->purchases()->where('user_id', $user->id)->exists();
    }
}
