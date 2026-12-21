<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = [
        'slug', 'name', 'category', 'version', 'description', 'catalog_imported_at',
    ];

    protected function casts(): array
    {
        return ['catalog_imported_at' => 'datetime'];
    }
}
