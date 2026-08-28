<?php

namespace App\Http\Controllers\Api\Transactions;

use App\Http\Controllers\Api\Concerns\CallsLegacyController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\JournalController as LegacyJournal;
use App\Http\Controllers\PaymentController as LegacyPayment;
use App\Http\Controllers\ReceiptController as LegacyReceipt;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Receipt, Payment and Journal vouchers — the three direct postings to
 * `daybookpart` + `daybook`.
 *
 * The posting rules (`docs/accounting-posting-logic.md`) are not re-implemented here.
 * They are the most consequence-bearing code in the system:
 *
 *   **Receipt** — one `daybookpart` header plus two or three `daybook` legs:
 *     party account  `amount + discount`  positive, `opaccode` = cash/bank
 *     cash/bank      receipt amount        negative, `opaccode` = party
 *     discount       discount amount       negative, `opaccode` = party   (when present;
 *                    the account comes from `generals.RDISCAC`, default `DISC`)
 *
 *   **Payment** — header plus two legs:
 *     cash/bank      payment amount        positive, `opaccode` = party
 *     party account  payment amount        negative, `opaccode` = cash/bank
 *
 *   **Journal** — free-form legs that must sum to zero.
 *
 * Sign convention throughout: **negative = debit, positive = credit**, and every `slno`
 * group must sum to zero. Voucher numbers come from `generali` counters with the
 * prefixes `VRB/`, `VRE/`, `VRC/`, `VPB/`, `VPE/`, `VPC/`, `PDCR/`, `PDCP/`, `JL`,
 * chosen by control level, the cash/bank separate-numbering setting, and any secondary
 * database prefix override. A post-dated cheque writes to `pdclist` and does **not**
 * post to `daybook` until it is collected.
 *
 * All of that lives in the legacy controllers, which run inside a database transaction,
 * so this class translates and delegates (§30, §58, §108).
 */
class VoucherController extends Controller
{
    use CallsLegacyController;

    /** @var array<string, class-string> */
    private const HANDLERS = [
        'receipt' => LegacyReceipt::class,
        'payment' => LegacyPayment::class,
        'journal' => LegacyJournal::class,
    ];

    /** Screen bootstrap: cash/bank accounts, next voucher number, settings. */
    public function init(Request $request, string $type): JsonResponse
    {
        return $this->action($request, $type, 'init', [], 'Voucher screen data');
    }

    /** Paged list of vouchers of this type. */
    public function index(Request $request, string $type): JsonResponse
    {
        return $this->action($request, $type, 'list', $request->query(), 'Voucher list');
    }

    /** One voucher by `slno` or voucher number. */
    public function show(Request $request, string $type, string $voucher): JsonResponse
    {
        return $this->action($request, $type, 'load', ['slno' => $voucher, 'vchno' => $voucher], 'Voucher');
    }

    /**
     * Create or update a voucher.
     *
     * Idempotency (§64): a caller may send `X-Idempotency-Key`. A repeated request with
     * the same key inside the retention window returns the first result instead of
     * posting a second voucher — protection against a double-click or a retried request
     * that the front end's disabled-button guard cannot cover.
     */
    public function store(Request $request, string $type): JsonResponse
    {
        return $this->guardedSave($request, $type);
    }

    public function update(Request $request, string $type, string $voucher): JsonResponse
    {
        return $this->guardedSave($request, $type, $voucher);
    }

    public function destroy(Request $request, string $type, string $voucher): JsonResponse
    {
        return $this->action($request, $type, 'delete', ['slno' => $voucher, 'vchno' => $voucher], 'Voucher deleted');
    }

    /** Ledger accounts available for the voucher's account picker. */
    public function accounts(Request $request, string $type): JsonResponse
    {
        return $this->action($request, $type, 'account_list', $request->query(), 'Accounts');
    }

    /** Party/account details and running balance for the selected account. */
    public function account(Request $request, string $type, string $code): JsonResponse
    {
        return $this->action($request, $type, 'load_account', ['accode' => $code], 'Account');
    }

    /** First / previous / next / last navigation, as the legacy screen offers. */
    public function navigate(Request $request, string $type): JsonResponse
    {
        return $this->action($request, $type, 'navigate', $request->query(), 'Voucher');
    }

    /* ── internals ──────────────────────────────────────────────────────── */

    private function guardedSave(Request $request, string $type, ?string $voucher = null): JsonResponse
    {
        $handler = $this->handlerFor($type);

        $inputs = array_merge($request->all(), ['action' => 'save']);
        if ($voucher !== null) {
            $inputs['slno'] = $inputs['slno'] ?? $voucher;
        }

        $key = trim((string) $request->header('X-Idempotency-Key', ''));

        return \App\Support\Idempotency::run($key, $request->user()?->code, fn () => $this->legacyJson(
            $request,
            $handler,
            'api',
            $inputs,
            [],
            ucfirst($type) . ' voucher saved'
        ));
    }

    private function action(Request $request, string $type, string $action, array $inputs, string $message): JsonResponse
    {
        return $this->legacyJson(
            $request,
            $this->handlerFor($type),
            'api',
            array_merge($inputs, ['action' => $action]),
            [],
            $message
        );
    }

    /** @return class-string */
    private function handlerFor(string $type): string
    {
        $type = strtolower(trim($type));

        if (!isset(self::HANDLERS[$type])) {
            throw ValidationException::withMessages([
                'type' => ['Unknown voucher type "' . $type . '". Expected receipt, payment or journal.'],
            ]);
        }

        return self::HANDLERS[$type];
    }
}
