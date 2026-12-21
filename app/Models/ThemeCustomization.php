<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ThemeCustomization extends Model
{
    protected $fillable = [
        'theme',
        'page_slug',
        'payload',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    public static function cacheKey(string $theme, string $pageSlug): string
    {
        return "theme_custom_{$theme}_{$pageSlug}";
    }

    public static function getPayload(string $theme, string $pageSlug): array
    {
        return Cache::remember(self::cacheKey($theme, $pageSlug), 3600, function () use ($theme, $pageSlug) {
            $row = self::query()
                ->where('theme', $theme)
                ->where('page_slug', $pageSlug)
                ->first();

            return is_array($row?->payload) ? $row->payload : [];
        });
    }

    public static function savePayload(string $theme, string $pageSlug, array $payload, ?int $adminId = null): self
    {
        $record = self::updateOrCreate(
            ['theme' => $theme, 'page_slug' => $pageSlug],
            [
                'payload' => $payload,
                'updated_by' => $adminId,
            ]
        );

        Cache::forget(self::cacheKey($theme, $pageSlug));

        return $record;
    }
}
