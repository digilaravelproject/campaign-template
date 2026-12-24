<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class UserApiToken extends Model
{
    protected $fillable = [
        'user_id',
        'theme_slug',
        'name',
        'token',
        'last_used_at',
        'expires_at',
    ];

    protected $hidden = [
        'token',
    ];

    protected function casts(): array
    {
        return [
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Issue a new plain-text token for a user within a theme and persist its SHA-256 hash.
     */
    public static function issueForUser(User $user, string $themeSlug, string $name = 'postman-api'): string
    {
        $plainText = Str::random(64);

        static::create([
            'user_id' => $user->id,
            'theme_slug' => $themeSlug,
            'name' => $name,
            'token' => hash('sha256', $plainText),
        ]);

        return $plainText;
    }

    /**
     * Find an active token record matching the plain-text bearer token and theme.
     */
    public static function findValidToken(string $plainText, string $themeSlug): ?self
    {
        $hashed = hash('sha256', $plainText);

        $record = static::where('token', $hashed)
            ->where('theme_slug', $themeSlug)
            ->first();

        if (! $record) {
            return null;
        }

        if ($record->expires_at && $record->expires_at->isPast()) {
            return null;
        }

        return $record;
    }
}
