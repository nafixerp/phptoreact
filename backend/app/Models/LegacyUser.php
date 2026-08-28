<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\HasApiTokens;

/**
 * Eloquent wrapper over the legacy `userm` table.
 *
 * `userm` has a CHAR primary key (`code`) and no timestamps. Existing password
 * verification stays in {@see UserM} — this model exists so Sanctum has a
 * tokenable owner and so the rest of the API can type-hint a user.
 */
class LegacyUser extends Model
{
    use HasApiTokens;

    protected $table = 'userm';
    protected $primaryKey = 'code';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $hidden = ['pcode'];

    protected $guarded = [];

    /** Superuser codes that bypass the `userd` permission list (legacy behaviour). */
    public const SUPERUSERS = ['ADMIN', 'MGR', 'DEVELOPER'];

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function isSuperuser(): bool
    {
        return in_array(strtoupper(trim((string) $this->code)), self::SUPERUSERS, true);
    }

    /**
     * Permission codes granted to this user in `userd`.
     *
     * @return list<string>
     */
    public function permissionCodes(): array
    {
        if (!Schema::hasTable('userd')) {
            return [];
        }

        return DB::table('userd')
            ->whereRaw('UPPER(TRIM(code)) = ?', [strtoupper(trim((string) $this->code))])
            ->pluck('menuitem')
            ->map(fn ($v) => strtoupper(trim((string) $v)))
            ->filter(fn ($v) => $v !== '')
            ->unique()
            ->values()
            ->all();
    }

    /** `userd.menuitem = 'READONLY'` suppresses every write action. */
    public function isReadonly(): bool
    {
        return in_array('READONLY', $this->permissionCodes(), true);
    }

    public static function findByCode(string $code): ?self
    {
        return static::query()->whereRaw('UPPER(TRIM(code)) = ?', [strtoupper(trim($code))])->first();
    }
}
