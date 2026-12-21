<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTheme;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use BelongsToTheme, SoftDeletes;

    protected $fillable = [
        'name',
        'theme_slug',
        'slug',
        'logo',
        'is_featured',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function shopLink(): string
    {
        return route('product.by.brand', $this->slug);
    }

    public function logo(): string
    {
        return getImage($this->logo);
    }
}
