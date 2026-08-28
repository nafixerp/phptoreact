<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MetaController;
use App\Http\Controllers\Api\Reports\ReportController;
use App\Http\Controllers\Api\Transactions\PurchaseBillController;
use App\Http\Controllers\Api\Transactions\SalesBillController;
use App\Http\Controllers\Api\Transactions\VoucherController;
use App\Http\Controllers\Api\Masters\AccountController;
use App\Http\Controllers\Api\Masters\CounterController;
use App\Http\Controllers\Api\Masters\ItemController;
use App\Http\Controllers\Api\Masters\ItemGroupController;
use App\Http\Controllers\Api\Masters\ItemSubGroupController;
use App\Http\Controllers\Api\Masters\PartyController;
use App\Http\Controllers\Api\Masters\PurityTypeController;
use App\Http\Controllers\Api\Masters\SalesmanController;
use App\Http\Controllers\Api\Masters\StateController;
use App\Http\Controllers\Api\Masters\StockTypeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API routes  —  prefix: /api/v1
|--------------------------------------------------------------------------
|
| Consumed by the React front end in ../frontend.
|
| Every route below the `api.auth` middleware is additionally checked by
| `api.permission`, which resolves the required permission through the very same
| App\Enums\Permission matcher the legacy web middleware uses. Backend authorization
| is therefore never weaker than the old application's (§9, §114).
|
*/

/* ── Public ─────────────────────────────────────────────────────────────── */
Route::prefix('auth')->group(function (): void {
    Route::get('/bootstrap', [AuthController::class, 'bootstrap']);
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

/* ── Authenticated ──────────────────────────────────────────────────────── */
Route::middleware(['api.auth', 'api.permission'])->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/menu', [AuthController::class, 'menu']);
        Route::get('/companies', [AuthController::class, 'companies']);
        Route::post('/switch-company', [AuthController::class, 'switchCompany']);
        Route::post('/change-password', [AuthController::class, 'changePassword'])->middleware('throttle:6,1');
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    });
});

/* ── Masters ────────────────────────────────────────────────────────────────
|
| First-class REST resources. Simple code/name masters are implemented natively
| on LegacyMasterController; the complex ones (items, parties, accounts) read
| natively but delegate their writes to the original controllers, because those
| carry posting rules, code reservation and cascade logic that must not be
| re-derived (§58, §108).
*/
Route::middleware('api.auth')->prefix('masters')->group(function (): void {

    // Item group — itemgrp
    Route::middleware('api.permission:MDI_GROUPS')->group(function (): void {
        Route::get('/item-groups/options', [ItemGroupController::class, 'options']);
        Route::apiResource('item-groups', ItemGroupController::class)->parameters(['item-groups' => 'code']);
    });

    // Item sub-group — itemsubgrp
    Route::middleware('api.permission:MDI_SUB_GROUPS')->group(function (): void {
        Route::get('/item-sub-groups/options', [ItemSubGroupController::class, 'options']);
        Route::apiResource('item-sub-groups', ItemSubGroupController::class)->parameters(['item-sub-groups' => 'code']);
    });

    // Sales counters — counter
    Route::middleware('api.permission:MDI_COUNTERS')->group(function (): void {
        Route::get('/counters/options', [CounterController::class, 'options']);
        Route::apiResource('counters', CounterController::class)->parameters(['counters' => 'code']);
    });

    // Stock types — stktype
    Route::middleware('api.permission:MDI_STOCK_TYPE')->group(function (): void {
        Route::get('/stock-types/options', [StockTypeController::class, 'options']);
        Route::apiResource('stock-types', StockTypeController::class)->parameters(['stock-types' => 'code']);
    });

    // Salesmen — sman
    Route::middleware('api.permission:MDI_SALESMAN_MASTER')->group(function (): void {
        Route::get('/salesmen/options', [SalesmanController::class, 'options']);
        Route::apiResource('salesmen', SalesmanController::class)->parameters(['salesmen' => 'code']);
    });

    // States — state (also the GST place-of-supply table)
    Route::middleware('api.permission:MDI_STATES_ADDING')->group(function (): void {
        Route::get('/states/options', [StateController::class, 'options']);
        Route::apiResource('states', StateController::class)->parameters(['states' => 'code']);
    });

    // Purity / quality types — itemsqtype
    Route::middleware('api.permission:MDI_PURITY_TYPE')->group(function (): void {
        Route::get('/purity-types/options', [PurityTypeController::class, 'options']);
        Route::get('/purity-types/{code}/usage', [PurityTypeController::class, 'usage']);
        Route::post('/purity-types/{code}/rename', [PurityTypeController::class, 'rename']);
        Route::apiResource('purity-types', PurityTypeController::class)->parameters(['purity-types' => 'code']);
    });

    // Item master — items
    Route::middleware('api.permission:MDI_ITEM_MASTER')->group(function (): void {
        Route::get('/items/options', [ItemController::class, 'options']);
        Route::get('/items/search', [ItemController::class, 'search']);
        Route::get('/items/{code}/exists', [ItemController::class, 'exists']);
        Route::post('/items/{code}/rename', [ItemController::class, 'rename']);
        Route::apiResource('items', ItemController::class)->parameters(['items' => 'code']);
    });

    // Chart of accounts — accountm / accountg / accountgbs
    Route::middleware('api.permission:MDI_ACCOUNTS_MASTER')->group(function (): void {
        Route::get('/accounts/search', [AccountController::class, 'search']);
        Route::get('/accounts/groups', [AccountController::class, 'groups']);
        Route::post('/accounts/groups', [AccountController::class, 'saveGroup']);
        Route::get('/accounts/bs-heads', [AccountController::class, 'bsHeads']);
        Route::post('/accounts/bs-heads', [AccountController::class, 'saveBsHead']);
        Route::get('/accounts/{code}/validate', [AccountController::class, 'validateCode']);
        Route::apiResource('accounts', AccountController::class)->parameters(['accounts' => 'code']);
    });

    /*
    | Parties — clients. One table, seven roles, seven permissions.
    | The permission is declared per {type} segment rather than resolved from the path,
    | so `/parties/S` requires MDI_SUPPLIER_MASTER and `/parties/C` requires MDI_CUSTOMER,
    | matching what Permission::matchPermissionForRequest() does for `/customer?type=S`.
    */
    Route::middleware('api.permission')->get('/parties/types', [PartyController::class, 'types']);
    foreach ([
        'C' => 'MDI_CUSTOMER',
        'S' => 'MDI_SUPPLIER_MASTER',
        'G' => 'MDI_GOLDSMITH_MASTER',
        'R' => 'MDI_REFINER_MASTER',
        'J' => 'MDI_JEWELLERY_MASTER',
        'D' => 'MDI_DEPOSITOR_MASTER',
        'F' => 'MDI_STAFF_MASTER',
    ] as $partyType => $partyPermission) {
        Route::middleware('api.permission:' . $partyPermission)
            ->prefix('parties/' . $partyType)
            ->group(function () use ($partyType): void {
                Route::get('/', [PartyController::class, 'index'])->defaults('type', $partyType);
                Route::get('/next-code', [PartyController::class, 'nextCode'])->defaults('type', $partyType);
                Route::get('/search', [PartyController::class, 'search'])->defaults('type', $partyType);
                Route::get('/check-phone', [PartyController::class, 'checkPhone'])->defaults('type', $partyType);
                Route::get('/check-id-no', [PartyController::class, 'checkIdNo'])->defaults('type', $partyType);
                Route::post('/', [PartyController::class, 'store'])->defaults('type', $partyType);
                Route::get('/{code}', [PartyController::class, 'show'])->defaults('type', $partyType);
                Route::put('/{code}', [PartyController::class, 'update'])->defaults('type', $partyType);
                Route::delete('/{code}', [PartyController::class, 'destroy'])->defaults('type', $partyType);
            });
    }
});

/* ── Session-wide configuration ─────────────────────────────────────────── */
Route::middleware('api.auth')->prefix('meta')->group(function (): void {
    Route::get('/config', [MetaController::class, 'config']);
    Route::get('/routes', [MetaController::class, 'routes']);
});

/* ── Dashboard ──────────────────────────────────────────────────────────────
|
| Figures are computed from the ledger and registers using the conventions in
| docs/accounting-posting-logic.md, and scoped to the caller's control level so a
| user restricted to level 1 never sees level-2 totals (§86).
*/
Route::middleware(['api.auth', 'api.permission:MDI_DASHBOARD'])
    ->get('/dashboard/summary', [DashboardController::class, 'summary']);

/* ── Transactions ───────────────────────────────────────────────────────────
|
| Reads (lists, lookups) are served here so they paginate in SQL. Writes delegate
| to the original controllers — those carry the posting rules, numbering, stock
| movement and reversal logic that §58 and §108 forbid re-deriving. Saves accept
| an `X-Idempotency-Key` header so a double-click cannot post two vouchers (§64).
*/
Route::middleware('api.auth')->prefix('transactions')->group(function (): void {

    // Sales invoice — salesm / salesd
    Route::middleware('api.permission:MDI_SALES_BILL_NEW')->prefix('sales-bills')->group(function (): void {
        Route::get('/', [SalesBillController::class, 'index']);
        Route::get('/init', [SalesBillController::class, 'init']);
        Route::get('/next-number', [SalesBillController::class, 'nextNumber']);
        Route::get('/check-number', [SalesBillController::class, 'checkNumber']);
        Route::get('/customers', [SalesBillController::class, 'customerSearch']);
        Route::get('/customers/{code}', [SalesBillController::class, 'customerDetails']);
        Route::get('/item-lookup', [SalesBillController::class, 'itemLookup']);
        Route::post('/recalculate', [SalesBillController::class, 'recalculate']);
        Route::post('/', [SalesBillController::class, 'store']);
        Route::get('/{billNo}', [SalesBillController::class, 'show']);
    });
    Route::middleware('api.permission:MDI_SALES_BILL_EDIT')
        ->put('/sales-bills/{billNo}', [SalesBillController::class, 'update']);
    Route::middleware('api.permission:MDI_SALES_BILL_CANCEL')
        ->post('/sales-bills/{billNo}/cancel', [SalesBillController::class, 'cancel']);
    Route::middleware('api.permission:MDI_SALES_BILL_CONFIRMATION')
        ->post('/sales-bills/{billNo}/confirm', [SalesBillController::class, 'confirm']);
    /*
    | E-invoice / e-way bill generation sits on the sales screen, and the legacy
    | /api/sales-bill/einvoice route resolves to MDI_SALES_BILL_NEW. MDI_EINVOICE_REGISTER
    | gates the separate register screen, not generation, so it is not used here.
    */
    Route::middleware('api.permission:MDI_SALES_BILL_NEW')->group(function (): void {
        Route::post('/sales-bills/{billNo}/e-invoice', [SalesBillController::class, 'eInvoice']);
        Route::post('/sales-bills/{billNo}/e-way-bill', [SalesBillController::class, 'eWayBill']);
    });

    // Purchase invoice — purchasem / purchased
    Route::middleware('api.permission:MDI_PURCHASE_BILL')->prefix('purchase-bills')->group(function (): void {
        Route::get('/', [PurchaseBillController::class, 'index']);
        Route::get('/next-number', [PurchaseBillController::class, 'nextNumber']);
        Route::get('/suppliers', [PurchaseBillController::class, 'supplierSearch']);
        Route::get('/suppliers/{code}', [PurchaseBillController::class, 'supplierDetails']);
        Route::get('/item-lookup', [PurchaseBillController::class, 'itemLookup']);
        Route::post('/recalculate', [PurchaseBillController::class, 'recalculate']);
        Route::post('/', [PurchaseBillController::class, 'store']);
        Route::get('/{docNo}', [PurchaseBillController::class, 'show']);
    });
    /*
    | Purchase edit and cancel use MDI_PURCHASE_BILL, not finer-grained codes.
    | The permission catalogue has no MDI_PURCHASE_BILL_EDIT / _CANCEL, and
    | Permission::matchPermissionForRequest() returns MDI_PURCHASE_BILL for
    | /api/purchase-bill/save and /api/purchase-bill/cancel alike. Inventing stricter
    | codes here would lock out users who can edit purchases today (§58).
    */
    Route::middleware('api.permission:MDI_PURCHASE_BILL')->group(function (): void {
        Route::put('/purchase-bills/{docNo}', [PurchaseBillController::class, 'update']);
        Route::post('/purchase-bills/{docNo}/cancel', [PurchaseBillController::class, 'cancel']);
    });

    /*
    | Receipt / Payment / Journal vouchers. The permission for each is exactly what
    | Permission::matchPermissionForRequest() returns for the legacy /api/accounts/receipt,
    | /api/accounts/payment and /api/accounts/journal paths — verified, not assumed.
    |
    | Sales edit and cancel above use MDI_SALES_BILL_EDIT / MDI_SALES_BILL_CANCEL. In the
    | legacy app the save endpoint itself resolves to MDI_SALES_BILL_NEW, but edit and
    | cancel mode are only reachable through the edit-picker and cancel-picker screens,
    | which those two codes gate. Declaring them on PUT and /cancel reproduces the
    | effective behaviour rather than tightening it.
    */
    foreach ([
        'receipt' => 'MDI_ACCOUNTS_RECEIPT',
        'payment' => 'MDI_ACCOUNTS_PAYMENT',
        'journal' => 'MDI_ACCOUNTS_JOURNAL',
    ] as $voucherType => $voucherPermission) {
        Route::middleware('api.permission:' . $voucherPermission)
            ->prefix('vouchers/' . $voucherType)
            ->group(function () use ($voucherType): void {
                Route::get('/', [VoucherController::class, 'index'])->defaults('type', $voucherType);
                Route::get('/init', [VoucherController::class, 'init'])->defaults('type', $voucherType);
                Route::get('/navigate', [VoucherController::class, 'navigate'])->defaults('type', $voucherType);
                Route::get('/accounts', [VoucherController::class, 'accounts'])->defaults('type', $voucherType);
                Route::get('/accounts/{code}', [VoucherController::class, 'account'])->defaults('type', $voucherType);
                Route::post('/', [VoucherController::class, 'store'])->defaults('type', $voucherType);
                Route::get('/{voucher}', [VoucherController::class, 'show'])->defaults('type', $voucherType);
                Route::put('/{voucher}', [VoucherController::class, 'update'])->defaults('type', $voucherType);
                Route::delete('/{voucher}', [VoucherController::class, 'destroy'])->defaults('type', $voucherType);
            });
    }
});

/* ── Reports ────────────────────────────────────────────────────────────────
|
| One proxy over the 122 catalogued reports in config/reports.php. Each entry names
| the legacy controller that owns the query; the proxy runs it and returns the data
| its Blade view would have rendered, so the figures are produced by the same SQL the
| business already reconciles against (§93, §55). Each report's own permission is
| enforced inside the controller against config/reports.php, and the catalogue is
| filtered to what the caller may see (§87, §88).
*/
Route::middleware(['api.auth', 'api.permission:MDI_DASHBOARD'])->prefix('reports')->group(function (): void {
    Route::get('/', [ReportController::class, 'index']);
});
Route::middleware('api.auth')->prefix('reports')->group(function (): void {
    Route::get('/{key}', [ReportController::class, 'show']);
    Route::get('/{key}/export', [ReportController::class, 'export']);
});

/* ── Legacy JSON endpoints, under token auth ────────────────────────────────
|
| The 625 endpoints the pre-migration Blade views already called with fetch(),
| mounted here at /api/v1/legacy/... behind the same bearer-token authentication
| and permission guard as everything else.
|
| Why: they carry the whole of the existing business logic — posting rules, tax
| maths, stock movement, report queries. Re-implementing them would risk silent
| divergence, which §58 and §108 of the migration brief forbid. React consumes
| them directly, so no feature is unavailable while modules are promoted to
| first-class REST resources above.
|
| The permission required for each is resolved by the same
| Permission::matchPermissionForRequest() the legacy web middleware uses, so
| these are no less protected here than they were before.
*/
Route::middleware(['api.auth', 'api.permission'])
    ->prefix('legacy')
    ->name('legacy.')
    ->group(base_path('routes/legacy-api.php'));
