<?php

namespace App\Models\Concerns;

use App\Support\ThemeContext;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToTheme
{
    protected static function bootBelongsToTheme(): void
    {
        static::addGlobalScope('theme', function (Builder $builder): void {
            $context = app(ThemeContext::class);
            if ($context->active()) {
                $builder->where($builder->qualifyColumn('theme_slug'), $context->current());
            }
        });

        static::creating(function ($model): void {
            $context = app(ThemeContext::class);
            if ($context->active() && empty($model->theme_slug)) {
                $model->theme_slug = $context->current();
            }
        });
    }
}
