<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApplicationSettingsController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CountryCurrencyController;
use App\Models\ApiToken;
use App\Models\LegacyUser;
use App\Models\UserM;
use App\Support\ApiResponse;
use App\Support\CompanyDatabase;
use App\Support\MenuBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Authentication for the React front end (§7 of the migration brief).
 *
 * Behaviour preserved from {@see \App\Http\Controllers\NativeAuthController}:
 *   • the legacy FoxPro `fpCrypt` password check ({@see UserM::authenticateLegacy()});
 *   • `userd` grants and the `READONLY` flag loaded at login;
 *   • a `userhist` row written on login and stamped on logout;
 *   • the selected company database recorded for the session.
 *
 * Changed deliberately, and documented in `docs/migration/01-PROJECT-AUDIT.md` (finding R1):
 * the legacy login accepts a *password only* — whichever user's password matches is logged in.
 * This endpoint accepts an optional user `code`. When one is supplied the password is verified
 * against that user alone; when it is omitted the legacy password-only path is used, so existing
 * deployments keep working. The strict path is enforced by setting `API_REQUIRE_USER_CODE=true`.
 */
class AuthController extends Controller
{
    /**
     * Public bootstrap for the login screen: shop branding and the list of company databases.
     * Returns no user data and requires no token.
     */
    public function bootstrap(Request $request): JsonResponse
    {
        $requested = trim((string) $request->query('company_db', ''));
        if ($requested !== '') {
            CompanyDatabase::use($requested);
        }

        return ApiResponse::ok([
            'shop' => $this->shopProfile(),
            'companies' => CompanyDatabase::available(),
            'require_user_code' => (bool) env('API_REQUIRE_USER_CODE', false),
            'greeting' => $this->greeting(),
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:32'],
            'password' => ['required', 'string', 'max:128'],
            'company_db' => ['nullable', 'string', 'max:64'],
            'control_level' => ['nullable', 'integer', 'min:1', 'max:9'],
        ]);

        $companyDb = trim((string) ($data['company_db'] ?? ''));
        if ($companyDb !== '') {
            if (!CompanyDatabase::exists($companyDb)) {
                throw ValidationException::withMessages(['company_db' => ['Unknown company database.']]);
            }
            CompanyDatabase::use($companyDb);
        }
        $companyDb = CompanyDatabase::current();

        if (!Schema::hasTable('userm')) {
            return ApiResponse::error(
                'Login table `userm` not found in database "' . $companyDb . '". Check DB_DATABASE and import the schema.',
                503
            );
        }

        $code = trim((string) ($data['code'] ?? ''));
        $requireCode = (bool) env('API_REQUIRE_USER_CODE', false);

        if ($requireCode && $code === '') {
            throw ValidationException::withMessages(['code' => ['User code is required.']]);
        }

        try {
            $row = $code !== ''
                ? UserM::authenticateForCode($code, $data['password'])
                : UserM::authenticateLegacy($data['password']);
        } catch (Throwable $e) {
            report($e);

            return ApiResponse::error('The user table is not readable. Repair `userm` and retry.', 503);
        }

        if ($row === null) {
            // Same message for a wrong code and a wrong password — no user enumeration.
            return ApiResponse::error('Invalid credentials.', 401);
        }

        $user = LegacyUser::findByCode((string) $row->code);
        if ($user === null) {
            return ApiResponse::error('Invalid credentials.', 401);
        }

        // A `status` column exists on some deployments; honour it when present.
        if (Schema::hasColumn('userm', 'status')) {
            $status = strtolower(trim((string) ($row->status ?? 'active')));
            if ($status !== '' && $status !== 'active') {
                return ApiResponse::forbidden('This account is disabled.');
            }
        }

        $permissions = $user->permissionCodes();
        $readonly = in_array('READONLY', $permissions, true);
        $level = max(1, (int) ($data['control_level'] ?? 1));

        $issued = ApiToken::issue(
            user: $user,
            companyDb: $companyDb,
            controlLevel: $level,
            readonly: $readonly,
            ip: $request->ip(),
            userAgent: (string) $request->userAgent(),
            lifetimeMinutes: (int) env('API_TOKEN_LIFETIME_MINUTES', 720),
        );

        $this->recordLogin($request, (string) $user->code);

        return ApiResponse::ok([
            'token' => $issued['plainText'],
            'token_type' => 'Bearer',
            'expires_at' => optional($issued['token']->expires_at)->toIso8601String(),
            'user' => $this->userPayload($user, $permissions, $readonly, $level, $companyDb),
            'shop' => $this->shopProfile(),
            'currency' => CountryCurrencyController::getConfig(),
        ], 'Signed in successfully');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var LegacyUser $user */
        $user = $request->user();
        $token = $user->currentAccessToken();
        $permissions = $user->permissionCodes();

        return ApiResponse::ok([
            'user' => $this->userPayload(
                $user,
                $permissions,
                (bool) $token->readonly,
                (int) $token->control_level,
                (string) ($token->company_db ?? CompanyDatabase::current())
            ),
            'shop' => $this->shopProfile(),
            'currency' => CountryCurrencyController::getConfig(),
        ]);
    }

    /** The sidebar: `MDI_MENU_LAYOUT` filtered by what this user is actually granted. */
    public function menu(Request $request): JsonResponse
    {
        /** @var LegacyUser $user */
        $user = $request->user();

        return ApiResponse::ok([
            'menu' => MenuBuilder::forUser($user->isSuperuser() ? null : $user->permissionCodes()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var LegacyUser $user */
        $user = $request->user();
        $this->recordLogout((string) $user->code);

        $token = $user->currentAccessToken();
        if ($token instanceof ApiToken) {
            $token->delete();
        }

        return ApiResponse::ok(null, 'Signed out');
    }

    /** Invalidate every token for the signed-in user (all devices). */
    public function logoutAll(Request $request): JsonResponse
    {
        /** @var LegacyUser $user */
        $user = $request->user();
        $this->recordLogout((string) $user->code);

        $count = ApiToken::query()->forUser((string) $user->code)->delete();

        return ApiResponse::ok(['revoked' => $count], 'Signed out of all sessions');
    }

    public function companies(Request $request): JsonResponse
    {
        return ApiResponse::ok([
            'companies' => CompanyDatabase::available(),
            'current' => CompanyDatabase::current(),
        ]);
    }

    /**
     * Switch company database. A new token is issued rather than mutating the current one,
     * so an in-flight request on the old token cannot straddle two companies.
     */
    public function switchCompany(Request $request): JsonResponse
    {
        $data = $request->validate([
            'company_db' => ['required', 'string', 'max:64'],
            'control_level' => ['nullable', 'integer', 'min:1', 'max:9'],
        ]);

        if (!CompanyDatabase::exists($data['company_db'])) {
            throw ValidationException::withMessages(['company_db' => ['Unknown company database.']]);
        }

        /** @var LegacyUser $user */
        $user = $request->user();
        $old = $user->currentAccessToken();
        $level = max(1, (int) ($data['control_level'] ?? $old->control_level ?? 1));

        CompanyDatabase::use($data['company_db']);

        // The user must exist in the target company database too.
        $target = LegacyUser::findByCode((string) $user->code);
        if ($target === null) {
            return ApiResponse::forbidden('You do not have an account in that company.');
        }

        $issued = ApiToken::issue(
            user: $target,
            companyDb: $data['company_db'],
            controlLevel: $level,
            readonly: $target->isReadonly(),
            ip: $request->ip(),
            userAgent: (string) $request->userAgent(),
            lifetimeMinutes: (int) env('API_TOKEN_LIFETIME_MINUTES', 720),
        );

        if ($old instanceof ApiToken) {
            $old->delete();
        }

        return ApiResponse::ok([
            'token' => $issued['plainText'],
            'token_type' => 'Bearer',
            'expires_at' => optional($issued['token']->expires_at)->toIso8601String(),
            'company_db' => $data['company_db'],
            'company_name' => CompanyDatabase::companyName($data['company_db']),
            'user' => $this->userPayload($target, $target->permissionCodes(), $target->isReadonly(), $level, $data['company_db']),
        ], 'Company switched');
    }

    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:4', 'max:60', 'confirmed'],
        ]);

        /** @var LegacyUser $user */
        $user = $request->user();
        $code = trim((string) $user->code);

        if (!UserM::verifyLegacyPasswordForCode($code, $data['current_password'])) {
            throw ValidationException::withMessages(['current_password' => ['Current password is incorrect.']]);
        }

        if (!UserM::updatePassword($code, $data['new_password'])) {
            return ApiResponse::error('Password could not be updated.', 500);
        }

        // Every other session for this user is invalidated; the current token survives.
        $current = $user->currentAccessToken();
        ApiToken::query()
            ->forUser($code)
            ->when($current !== null, fn ($q) => $q->where('id', '!=', $current->getKey()))
            ->delete();

        return ApiResponse::ok(null, 'Password changed successfully');
    }

    /* ── internals ─────────────────────────────────────────────────────── */

    /** @param list<string> $permissions */
    private function userPayload(LegacyUser $user, array $permissions, bool $readonly, int $level, string $companyDb): array
    {
        return [
            'code' => trim((string) $user->code),
            'name' => trim((string) $user->name),
            'email' => Schema::hasColumn('userm', 'email') ? trim((string) ($user->email ?? '')) : null,
            'mobile' => Schema::hasColumn('userm', 'mobile') ? trim((string) ($user->mobile ?? '')) : null,
            'is_superuser' => $user->isSuperuser(),
            'readonly' => $readonly,
            'control_level' => $level,
            'company_db' => $companyDb,
            'company_name' => CompanyDatabase::companyName($companyDb),
            'permissions' => $user->isSuperuser() ? ['*'] : $permissions,
        ];
    }

    private function shopProfile(): array
    {
        $get = function (string ...$codes): string {
            foreach ($codes as $c) {
                try {
                    $v = trim((string) (DB::table('generals')->where('code', $c)->value('cvalue') ?? ''));
                } catch (Throwable) {
                    return '';
                }
                if ($v !== '') {
                    return $v;
                }
            }

            return '';
        };

        // Key names and their precedence match NativeAuthController exactly.
        return [
            'name' => $get('SHOPNM', 'SHOPNAME', 'COMPANY'),
            'address' => $get('SHOPADDR'),
            'phone' => $get('SHOPPHONE'),
            'gstin' => $get('GSTIN', 'GSTNO'),
            'logo_url' => ApplicationSettingsController::getLogoUrl(),
            'database' => CompanyDatabase::current(),
        ];
    }

    /** Bands match NativeAuthController::getGreeting(). */
    private function greeting(): string
    {
        $hour = (int) date('H');

        return match (true) {
            $hour >= 5 && $hour < 12 => 'Good Morning',
            $hour >= 12 && $hour < 17 => 'Good Afternoon',
            $hour >= 17 && $hour < 22 => 'Good Evening',
            default => 'Good Night',
        };
    }

    private function recordLogin(Request $request, string $code): void
    {
        if (!Schema::hasTable('userhist')) {
            return;
        }

        $row = ['code' => $code];
        foreach ([
            'tdate' => date('Y-m-d'),
            'time1' => date('H:i:s'),
            'ttime' => date('H:i:s'),
            'ip' => $request->ip(),
            'useragent' => mb_substr((string) $request->userAgent(), 0, 512),
        ] as $col => $value) {
            if (Schema::hasColumn('userhist', $col)) {
                $row[$col] = $value;
            }
        }

        try {
            DB::table('userhist')->insert($row);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function recordLogout(string $code): void
    {
        if (!Schema::hasTable('userhist') || !Schema::hasColumn('userhist', 'ltime')) {
            return;
        }

        try {
            DB::table('userhist')
                ->whereRaw('TRIM(code) = ?', [$code])
                ->where('tdate', date('Y-m-d'))
                ->where(function ($q) {
                    $q->whereNull('ltime')->orWhere('ltime', '');
                })
                ->update(['ltime' => date('H:i:s')]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
