<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ApiToken extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'token_hash',
        'last_used_at',
        'expires_at',
    ];

    /**
     * Nunca se serializa el hash del token en respuestas JSON.
     *
     * @var list<string>
     */
    protected $hidden = [
        'token_hash',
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
     * Emite un token nuevo y devuelve el valor en claro. El valor en claro
     * solo se muestra una vez; en la base de datos se guarda el hash SHA-256.
     */
    public static function issue(User $user, string $name = 'token'): string
    {
        $plain = 'cu_'.Str::random(48);

        static::create([
            'user_id' => $user->getKey(),
            'name' => $name,
            'token_hash' => static::hashToken($plain),
            'expires_at' => null,
        ]);

        return $plain;
    }

    public static function hashToken(string $plain): string
    {
        return hash('sha256', $plain);
    }

    public function isValid(): bool
    {
        return $this->expires_at === null || $this->expires_at->isFuture();
    }
}
