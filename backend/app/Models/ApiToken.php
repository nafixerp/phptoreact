<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Sanctum personal access token, pinned to the primary database and extended with the
 * session context the legacy app kept in PHP session state (company database, control
 * level, read-only flag).
 *
 * @property string|null $company_db
 * @property int         $control_level
 * @property bool        $readonly
 */
class ApiToken extends PersonalAccessToken
{
    protected $connection = 'mysql_primary';
    protected $table = 'personal_access_tokens';

    protected $fillable = [
        'name', 'token', 'abilities', 'expires_at',
        'company_db', 'control_level', 'readonly', 'ip', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'abilities' => 'json',
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
            'readonly' => 'boolean',
            'control_level' => 'integer',
        ];
    }

    /**
     * Issue a token for a user. Returns the plaintext value exactly once — only the
     * SHA-256 hash is stored.
     *
     * @return array{token: ApiToken, plainText: string}
     */
    public static function issue(
        LegacyUser $user,
        string $companyDb,
        int $controlLevel,
        bool $readonly,
        ?string $ip = null,
        ?string $userAgent = null,
        ?int $lifetimeMinutes = null,
    ): array {
        $plain = Str::random(48);

        $token = new self([
            'name' => 'api',
            'token' => hash('sha256', $plain),
            'abilities' => ['*'],
            'company_db' => $companyDb !== '' ? $companyDb : null,
            'control_level' => $controlLevel,
            'readonly' => $readonly,
            'ip' => $ip,
            'user_agent' => $userAgent !== null ? mb_substr($userAgent, 0, 512) : null,
            'expires_at' => $lifetimeMinutes ? Carbon::now()->addMinutes($lifetimeMinutes) : null,
        ]);

        $token->tokenable_type = LegacyUser::class;
        $token->tokenable_id = trim((string) $user->code);
        $token->save();

        return ['token' => $token, 'plainText' => $token->getKey() . '|' . $plain];
    }

    /** Resolve a `id|plaintext` bearer value, rejecting expired tokens. */
    public static function resolve(string $bearer): ?self
    {
        if (!str_contains($bearer, '|')) {
            return null;
        }

        [$id, $plain] = explode('|', $bearer, 2);

        /** @var self|null $token */
        $token = self::query()->find($id);
        if ($token === null) {
            return null;
        }

        if (!hash_equals((string) $token->token, hash('sha256', $plain))) {
            return null;
        }

        if ($token->expires_at !== null && $token->expires_at->isPast()) {
            $token->delete();

            return null;
        }

        return $token;
    }

    /** Housekeeping: drop tokens that have passed their expiry. */
    public static function purgeExpired(): int
    {
        return (int) self::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', Carbon::now())
            ->delete();
    }

    public function scopeForUser(Builder $q, string $code): Builder
    {
        return $q->where('tokenable_type', LegacyUser::class)->where('tokenable_id', trim($code));
    }
}
