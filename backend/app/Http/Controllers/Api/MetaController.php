<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApplicationSettingsController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CountryCurrencyController;
use App\Http\Middleware\ApiPermissionGuard;
use App\Support\ApiResponse;
use App\Support\CompanyDatabase;
use App\Support\Legacy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Throwable;

/**
 * Global configuration the React client needs once per session (§99).
 *
 * Decimal precision, currency, date format, tax labels, rounding and financial-year
 * settings all live in the `generals` / `generali` settings tables and the
 * `country_currency_config` row. They are served from here so no component hard-codes
 * them — the brief is explicit that global settings must not be baked into components.
 */
class MetaController extends Controller
{
    /**
     * Settings keys the front end needs. Kept explicit rather than dumping the whole
     * `generals` table, which also holds gateway tokens and backup paths.
     */
    private const EXPOSED_STRING_SETTINGS = [
        'SHOPNM' => 'shop_name',
        'SHOPADDR' => 'shop_address',
        'SHOPPHONE' => 'shop_phone',
        'GSTIN' => 'gstin',
        'GSTNO' => 'gstin_alt',
        'STATE' => 'shop_state',
        'STAXAC' => 'sales_tax_account',
        'RDISCAC' => 'receipt_discount_account',
        'ATAXAC' => 'additional_tax_account',
        'GSTAXAC' => 'gst_tax_account',
        'ADVSPLIT' => 'advance_split',
        'ADDTOCONT' => 'add_to_contact',
    ];

    public function config(Request $request): JsonResponse
    {
        return ApiResponse::ok([
            'company' => [
                'database' => CompanyDatabase::current(),
                'name' => CompanyDatabase::companyName(CompanyDatabase::current()),
            ],
            'shop' => $this->shopSettings(),
            'currency' => CountryCurrencyController::getConfig(),
            'logo_url' => ApplicationSettingsController::getLogoUrl(),
            'party_types' => Legacy::partyTypes(),
            'account_classes' => Legacy::accountClasses(),
            'control_level' => (int) $request->session()->get('gilevel', 1),
            'precision' => [
                // Column scales from the production schema — the UI must not round
                // differently from what MySQL will store (§66).
                'amount' => 2,
                'weight' => 3,
                'rate' => 2,
                'percent' => 2,
                'touch' => 3,
            ],
            'rates' => $this->currentRates(),
        ], 'Application configuration');
    }

    /**
     * Every API route with the permission it requires — the machine-readable form of
     * `docs/migration/06-PERMISSIONS.md`, used by the front end's route registry and by
     * anyone auditing coverage.
     */
    public function routes(Request $request): JsonResponse
    {
        $out = [];

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();
            if (!str_starts_with($uri, 'api/v1')) {
                continue;
            }

            $declared = null;
            foreach ($route->gatherMiddleware() as $m) {
                if (is_string($m) && str_starts_with($m, 'api.permission:')) {
                    $declared = substr($m, strlen('api.permission:'));
                    break;
                }
            }

            $probe = Request::create('/' . preg_replace('/\{[^}]+\}/', '1', $uri), $route->methods()[0]);

            $out[] = [
                'method' => $route->methods()[0],
                'uri' => '/' . $uri,
                'permission' => ApiPermissionGuard::permissionFor($probe, $declared),
                'legacy' => str_starts_with($uri, 'api/v1/legacy/'),
            ];
        }

        usort($out, fn ($a, $b) => [$a['uri'], $a['method']] <=> [$b['uri'], $b['method']]);

        return ApiResponse::ok($out, count($out) . ' API routes');
    }

    private function shopSettings(): array
    {
        $out = [];
        foreach (self::EXPOSED_STRING_SETTINGS as $code => $alias) {
            $out[$alias] = '';
        }

        try {
            $rows = DB::table('generals')
                ->whereIn(DB::raw('TRIM(code)'), array_keys(self::EXPOSED_STRING_SETTINGS))
                ->get(['code', 'cvalue']);

            foreach ($rows as $row) {
                $alias = self::EXPOSED_STRING_SETTINGS[trim((string) $row->code)] ?? null;
                if ($alias !== null) {
                    $out[$alias] = trim((string) $row->cvalue);
                }
            }
        } catch (Throwable $e) {
            report($e);
        }

        if ($out['gstin'] === '' && $out['gstin_alt'] !== '') {
            $out['gstin'] = $out['gstin_alt'];
        }
        unset($out['gstin_alt']);

        return $out;
    }

    /**
     * Today's metal rates — every transaction screen opens with these.
     *
     * The column → label mapping is taken from {@see \App\Http\Controllers\RateController}
     * rather than restated here, so the front end labels a rate exactly as the Rate
     * History screen does. Guessing at column names (`goldrate22k` rather than `grate`)
     * would silently show nothing.
     *
     * @return array{date: string|null, rates: list<array{key: string, label: string, value: float, decimals: int}>}
     */
    private function currentRates(): array
    {
        try {
            if (!$this->hasTable('ratehistory')) {
                return ['date' => null, 'rates' => []];
            }

            $row = DB::table('ratehistory')->orderByDesc('tdate')->first();
            if ($row === null) {
                return ['date' => null, 'rates' => []];
            }

            $columns = $this->columnList('ratehistory');
            $out = [];

            foreach (self::rateColumns() as $definition) {
                if (!in_array($definition['key'], $columns, true)) {
                    continue;
                }

                $value = (float) ($row->{$definition['key']} ?? 0);
                if ($value <= 0) {
                    continue;   // a zero rate is "not set", not "free"
                }

                $out[] = $definition + ['value' => round($value, $definition['decimals'])];
            }

            return ['date' => $row->tdate ?? null, 'rates' => $out];
        } catch (Throwable $e) {
            report($e);

            return ['date' => null, 'rates' => []];
        }
    }

    /**
     * Mirrors RateController::historyColumns(). Kept in step by
     * MetaConfigTest::test_rate_columns_match_the_rate_history_screen().
     *
     * @return list<array{key: string, label: string, decimals: int}>
     */
    public static function rateColumns(): array
    {
        return [
            ['key' => 'grate', 'label' => '22K Gold', 'decimals' => 2],
            ['key' => 'g18rate', 'label' => '18K', 'decimals' => 2],
            ['key' => 'g14rate', 'label' => '14K', 'decimals' => 2],
            ['key' => 'g9rate', 'label' => '9K', 'decimals' => 2],
            ['key' => 'g4rate', 'label' => '4K', 'decimals' => 2],
            ['key' => 'ograte', 'label' => 'Old Gold (OG)', 'decimals' => 2],
            ['key' => 'srate', 'label' => 'Silver', 'decimals' => 2],
            ['key' => 'osrate', 'label' => 'Old Silver', 'decimals' => 2],
            ['key' => 'thrate', 'label' => 'TH Rate', 'decimals' => 3],
            ['key' => 'prate', 'label' => 'Platinum', 'decimals' => 2],
            ['key' => 'jrate', 'label' => 'Smith', 'decimals' => 2],
            ['key' => 'bulrate', 'label' => 'Bullion', 'decimals' => 2],
            ['key' => 'bultouch', 'label' => 'Touch', 'decimals' => 3],
        ];
    }
}
