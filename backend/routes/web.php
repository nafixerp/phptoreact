<?php

use App\Http\Controllers\AccountMasterController;
use App\Http\Controllers\AccountLedgerController;
use App\Http\Controllers\DayBookController;
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdministrationController;
use App\Http\Controllers\BillPrefixController;
use App\Http\Controllers\BarcodeEntryController;
use App\Http\Controllers\BarcodeMultiEntryController;
use App\Http\Controllers\BarcodeSettingsController;
use App\Http\Controllers\CountersController;
use App\Http\Controllers\CashBookController;
use App\Http\Controllers\CashBalanceController;
use App\Http\Controllers\CompanySelectController;
use App\Http\Controllers\BankBookController;
use App\Http\Controllers\YearlyCashBalanceController;
use App\Http\Controllers\PdcReportController;
use App\Http\Controllers\JournalReportController;
use App\Http\Controllers\AllTransReportController;
use App\Http\Controllers\ChartOfAccountsController;
use App\Http\Controllers\NonTransactionalDaysReportController;
use App\Http\Controllers\AcReceivablePayableSummaryController;
use App\Http\Controllers\GroupAccountSummaryController;
use App\Http\Controllers\GroupwiseExpandedListController;
use App\Http\Controllers\ReceiptPaymentReportController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\CustomerOpBillsController;
use App\Http\Controllers\CustomerPopupController;
use App\Http\Controllers\DenominationMasterController;
use App\Http\Controllers\GiftTableController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\ItemHelpController;
use App\Http\Controllers\ItemMasterController;
use App\Http\Controllers\ItemPurityTypeController;
use App\Http\Controllers\ItemSubGroupController;
use App\Http\Controllers\ItemTempController;
use App\Http\Controllers\MCTableController;
use App\Http\Controllers\CounterIssueController;
use App\Http\Controllers\StockVerificationController;
use App\Http\Controllers\StaffTransactionController;
use App\Http\Controllers\StaffLogUpdateController;
use App\Http\Controllers\StaffLeaveEntryController;
use App\Http\Controllers\StaffWgtTransactionController;
use App\Http\Controllers\ExpenseVoucherEntryController;
use App\Http\Controllers\SupplierBillwisePaymentController;
use App\Http\Controllers\RateDiffAdjustmentController;
use App\Http\Controllers\SuspenseLedgerController;
use App\Http\Controllers\GroupAmtAllocationController;
use App\Http\Controllers\GroupLedgerController;
use App\Http\Controllers\ChangeDuedateController;
use App\Http\Controllers\AccountRestartDateController;
use App\Http\Controllers\AmtWgtTransferController;
use App\Http\Controllers\PaymentConfirmationController;
use App\Http\Controllers\DenominationEntryController;
use App\Http\Controllers\PurchaseBillConfirmationController;
use App\Http\Controllers\SalesBillConfirmationController;
use App\Http\Controllers\StockSummaryCostWiseController;
use App\Http\Controllers\StockSummaryRateWiseController;
use App\Http\Controllers\ModelMasterController;
use App\Http\Controllers\NativeAuthController;
use App\Http\Controllers\OwnerAppApiController;
use App\Http\Controllers\SaasTenantAdminController;
use App\Http\Controllers\NativeCustomerController;
use App\Http\Controllers\NativeDashboardController;
use App\Http\Controllers\NativeStatesController;
use App\Http\Controllers\OtherItemsController;
use App\Http\Controllers\PartyMCTableController;
use App\Http\Controllers\PointCardController;
use App\Http\Controllers\PhoneBookController;
use App\Http\Controllers\YearEndAccountCloseController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\RegionalHelpController;
use App\Http\Controllers\ReorderController;
use App\Http\Controllers\RepairComplaintsController;
use App\Http\Controllers\RepairReceiptMemoPartyController;
use App\Http\Controllers\RepairReturnController;
use App\Http\Controllers\SalesBillController;
use App\Http\Controllers\SalesBillPrintController;
use App\Http\Controllers\SalesReturnPrintController;
use App\Http\Controllers\SalesBookReportController;
use App\Http\Controllers\EInvoiceRegisterController;
use App\Http\Controllers\SmithController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockPeriodLedgerController;
use App\Http\Controllers\StockTypeController;
use App\Http\Controllers\PurchaseBillController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\PurchaseReturnPrintController;
use App\Http\Controllers\DiamondPurchaseBillController;
use App\Http\Controllers\DiamondPurchaseReturnController;
use App\Http\Controllers\GoldsmithTransactionController;
use App\Http\Controllers\GoldsmithNewWorkNoteController;
use App\Http\Controllers\GoldRateStoryController;
use App\Http\Controllers\ItemAdjustmentController;
use App\Http\Controllers\ItemMovementController;
use App\Http\Controllers\ItemwiseProfitController;
use App\Http\Controllers\ItemReportsController;
use App\Http\Controllers\OrderBillController;
use App\Http\Controllers\OrderUpdateController;
use App\Http\Controllers\OrderBlockController;
use App\Http\Controllers\OrderAdvanceAfterController;
use App\Http\Controllers\OrderSaleController;
use App\Http\Controllers\OrderRateFixController;
use App\Http\Controllers\OrderReprintController;
use App\Http\Controllers\OrderCancelController;
use App\Http\Controllers\OrderAdvanceReportController;
use App\Http\Controllers\OrderEnquiryController;
use App\Http\Controllers\OrderEntryReportController;
use App\Http\Controllers\OrderPendingDetailsController;
use App\Http\Controllers\OrderPendingRegisterController;
use App\Http\Controllers\OrderProfitAnalysisController;
use App\Http\Controllers\OrderReturnsController;
use App\Http\Controllers\OrderSampleStockController;
use App\Http\Controllers\OrderNosListController;
use App\Http\Controllers\OrderProcessController;
use App\Http\Controllers\OrderSendMailController;
use App\Http\Controllers\BarcodeListController;
use App\Http\Controllers\BarcodeStockVerifyController;
use App\Http\Controllers\BarcodeSamtListController;
use App\Http\Controllers\BarcodeHistoryController;
use App\Http\Controllers\BarcodeStockListController;
use App\Http\Controllers\BarcodeEntryComparisonController;
use App\Http\Controllers\DiamondStoneStockController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\RefineryBillController;
use App\Http\Controllers\RefineryReportController;
use App\Http\Controllers\DepositReportController;
use App\Http\Controllers\OtherItemReportController;
use App\Http\Controllers\RemakeReportController;
use App\Http\Controllers\ApplicationSettingsController;
use App\Http\Controllers\CustomerBillwiseRcptController;
use App\Http\Controllers\CustomerDataCheckController;
use App\Http\Controllers\CustomerReportsController;
use App\Http\Controllers\SupplierReportsController;
use App\Http\Controllers\CustomerCampaignController;
use App\Http\Controllers\DebitCreditNoteController;
use App\Http\Controllers\UserAccessController;
use App\Http\Controllers\WastageTableController;
use App\Http\Controllers\WgtRcptPmntController;
use App\Http\Controllers\PartyOpWeightController;
use App\Http\Controllers\DepositorsIntPostController;
use App\Http\Controllers\KuriIntPostController;
use App\Http\Controllers\KuriFinishController;
use App\Http\Controllers\OtherItemTransController;
use App\Http\Controllers\StockSuspenseEntryController;
use App\Http\Controllers\PurityTestingController;
use App\Http\Controllers\PurityCertificateController;
use App\Http\Controllers\RuffWorkController;
use App\Http\Controllers\CountryCurrencyController;
use App\Http\Controllers\AiInsightsController;
use App\Http\Controllers\StaffReportsController;
use App\Http\Controllers\TermSummaryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Legacy JSON endpoints
|--------------------------------------------------------------------------
| The 625 `/api/...` endpoints the Blade views call with fetch() live in
| routes/legacy-api.php so the React API can mount the same definitions under
| /api/v1/legacy without duplicating them. Paths and behaviour here are
| unchanged from before the migration.
*/
Route::prefix('api')->group(base_path('routes/legacy-api.php'));

/*
|--------------------------------------------------------------------------
| Auth & Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/', function (Request $request) {
    return redirect('/login');
});
Route::get('/company-select', [CompanySelectController::class, 'index']);
Route::post('/company-select/save', [CompanySelectController::class, 'save']);
Route::post('/company-select/delete', [CompanySelectController::class, 'delete']);
Route::post('/company-select/switch', [CompanySelectController::class, 'switch']);
Route::post('/company-select/set-default', [CompanySelectController::class, 'setDefault']);
Route::get('/company-select/close', [CompanySelectController::class, 'close']);

/*
|--------------------------------------------------------------------------
| Application Settings
|--------------------------------------------------------------------------
*/
Route::get('/application-settings', [ApplicationSettingsController::class, 'index']);
/*
|--------------------------------------------------------------------------
| Country / Currency / Religion Settings
|--------------------------------------------------------------------------
*/
Route::get('/country-currency', [CountryCurrencyController::class, 'index']);
/*
|--------------------------------------------------------------------------
| AI Insights
|--------------------------------------------------------------------------
*/
Route::get('/ai-insights', [AiInsightsController::class, 'index']);
/*
|--------------------------------------------------------------------------
| Staff Reports
|--------------------------------------------------------------------------
*/
Route::get('/staff-reports',                         [StaffReportsController::class, 'index']);
Route::get('/term-summary', [TermSummaryController::class, 'index']);

Route::get('/administration', [AdministrationController::class, 'index']);
Route::get('/administration/initialise', [AdministrationController::class, 'initialise']);
Route::get('/administration/initialise-docno', [AdministrationController::class, 'initialiseDocNo']);
Route::get('/administration/add-slno', [AdministrationController::class, 'addSlno']);
Route::get('/administration/sql-update', [AdministrationController::class, 'sqlUpdate']);
Route::get('/administration/stock-update', [AdministrationController::class, 'stockUpdate']);
Route::get('/administration/data-transfer', [AdministrationController::class, 'dataTransfer']);
Route::get('/administration/update-log', [AdministrationController::class, 'updateLog']);
Route::get('/administration/change-docno', [AdministrationController::class, 'changeDocNo']);
Route::get('/administration/rearrange-docnos', [AdministrationController::class, 'rearrangeDocNos']);
Route::get('/customer-campaign', [CustomerCampaignController::class, 'index']);
Route::get('/phone-book', [PhoneBookController::class, 'index']);
Route::get('/reminders', [ReminderController::class, 'index']);
Route::get('/cash-balance', [CashBalanceController::class, 'index']);
Route::get('/year-end-account-close', [YearEndAccountCloseController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Customer Billwise Receipt
|--------------------------------------------------------------------------
*/
Route::get('/accounts/customer-billwise-rcpt', [CustomerBillwiseRcptController::class, 'index']);

Route::get('/accounts/supplier-billwise-payment', [SupplierBillwisePaymentController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Debit / Credit Note
|--------------------------------------------------------------------------
*/
Route::get('/accounts/debit-credit-note', [DebitCreditNoteController::class, 'index']);

Route::get('/accounts/rate-diff-adjustment', [RateDiffAdjustmentController::class, 'index']);

Route::get('/accounts/group-amt-allocation', [GroupAmtAllocationController::class, 'index']);

Route::get('/accounts/change-duedate', [ChangeDuedateController::class, 'index']);

Route::get('/accounts/restart-date', [AccountRestartDateController::class, 'index']);
Route::get('/accounts/ac-ledger', [AccountLedgerController::class, 'index']);
Route::post('/accounts/ac-ledger/repair-sales', [AccountLedgerController::class, 'repairSalesLedger']);
Route::post('/accounts/ac-ledger/clear-issue', [AccountLedgerController::class, 'clearLedgerIssue']);
Route::get('/accounts/group-ledger', [GroupLedgerController::class, 'index']);
Route::get('/accounts/cash-book', [CashBookController::class, 'index']);
Route::get('/accounts/bank-book', [BankBookController::class, 'index']);
Route::get('/accounts/yearly-cash-balance', [YearlyCashBalanceController::class, 'index']);
Route::get('/accounts/pdc-report', [PdcReportController::class, 'index']);
Route::post('/accounts/pdc-report/delete/{slno}', [PdcReportController::class, 'destroy']);
Route::get('/accounts/journal-report', [JournalReportController::class, 'index']);
Route::get('/accounts/all-trans-report', [AllTransReportController::class, 'index']);
Route::get('/accounts/chart-of-accounts', [ChartOfAccountsController::class, 'index']);
Route::get('/accounts/non-transactional-days-report', [NonTransactionalDaysReportController::class, 'index']);
Route::get('/accounts/ac-receivable-payable-summary', [AcReceivablePayableSummaryController::class, 'index']);

// Customer Reports
Route::get('/customers/credit-bill-details',    [CustomerReportsController::class, 'creditBillIndex']);
Route::get('/customers/summary',                [CustomerReportsController::class, 'summaryIndex']);
Route::get('/customers/received-details',       [CustomerReportsController::class, 'receivedIndex']);
Route::get('/customers/payment-details',        [CustomerReportsController::class, 'paymentIndex']);
Route::get('/customers/sales-summary',          [CustomerReportsController::class, 'salesSummaryIndex']);
Route::get('/customers/billwise-details',       [CustomerReportsController::class, 'billwiseDetailsIndex']);
Route::get('/customers/bill-collection-details',[CustomerReportsController::class, 'billCollectionIndex']);
Route::get('/customers/duedate-report',         [CustomerReportsController::class, 'duedateIndex']);
Route::get('/customers/party-history',          [CustomerReportsController::class, 'partyHistoryIndex']);
Route::get('/customers/visit-report',           [CustomerReportsController::class, 'visitReportIndex']);
Route::get('/customers/list',                   [CustomerReportsController::class, 'customerListIndex']);
Route::get('/customers/data-check',             [CustomerDataCheckController::class, 'index']);

// Supplier Reports
Route::get('/suppliers/duedate-report',         [SupplierReportsController::class, 'duedateIndex']);
Route::get('/suppliers/list',                   [SupplierReportsController::class, 'supplierListIndex']);
Route::get('/accounts/group-ac-summary', [GroupAccountSummaryController::class, 'index']);
Route::get('/accounts/groupwise-expanded-list', [GroupwiseExpandedListController::class, 'index']);
Route::get('/accounts/rcpt-pmnt-report', [ReceiptPaymentReportController::class, 'index']);
Route::get('/accounts/suspense-ac-ledger', [SuspenseLedgerController::class, 'index']);

Route::get('/accounts/amt-wgt-transfer-entry', [AmtWgtTransferController::class, 'index']);

Route::get('/accounts/payment-confirmation', [PaymentConfirmationController::class, 'index']);

Route::get('/stock-summary-cost-wise', [StockSummaryCostWiseController::class, 'index']);
Route::get('/stock-summary-cost-wise/show', [StockSummaryCostWiseController::class, 'show']);

Route::get('/stock-summary-rate-wise', [StockSummaryRateWiseController::class, 'index']);
Route::get('/stock-summary-rate-wise/show', [StockSummaryRateWiseController::class, 'show']);

Route::get('/sales-bill-confirmation', [SalesBillConfirmationController::class, 'index']);
Route::get('/sales-bill-confirmation/load', [SalesBillConfirmationController::class, 'load']);
Route::post('/sales-bill-confirmation/confirm', [SalesBillConfirmationController::class, 'confirm']);
Route::post('/sales-bill-confirmation/delete', [SalesBillConfirmationController::class, 'delete']);
Route::get('/sales-bill-confirmation/view', [SalesBillConfirmationController::class, 'view']);

Route::get('/purchase-bill-confirmation', [PurchaseBillConfirmationController::class, 'index']);
Route::get('/purchase-bill-confirmation/load', [PurchaseBillConfirmationController::class, 'load']);
Route::post('/purchase-bill-confirmation/confirm', [PurchaseBillConfirmationController::class, 'confirm']);
Route::post('/purchase-bill-confirmation/delete', [PurchaseBillConfirmationController::class, 'delete']);
Route::get('/purchase-bill-confirmation/view', [PurchaseBillConfirmationController::class, 'view']);

Route::get('/accounts/denomination-entry', [DenominationEntryController::class, 'index']);

// ── Owner App API (token-based, no session required) ────────────────────────
// Branch management (admin only)

Route::get('/login', [NativeAuthController::class, 'showLogin']);
Route::post('/login', [NativeAuthController::class, 'login']);
Route::get('/logout', [NativeAuthController::class, 'logout']);
Route::get('/goldplus-admin', [SaasTenantAdminController::class, 'index']);
Route::post('/goldplus-admin/unlock', [SaasTenantAdminController::class, 'unlock']);
Route::post('/goldplus-admin/tenants', [SaasTenantAdminController::class, 'save']);
Route::post('/goldplus-admin/tenants/{id}/delete', [SaasTenantAdminController::class, 'delete']);
Route::get('/dashboard', [NativeDashboardController::class, 'index']);
Route::get('/goldsmith-transactions-print', [GoldsmithTransactionController::class, 'printView'])->name('goldsmith-transactions.print');
Route::get('/goldsmith-transactions', [GoldsmithTransactionController::class, 'index'])->name('goldsmith-transactions.index');
Route::get('/goldsmith-transactions/{mode}', [GoldsmithTransactionController::class, 'index'])->name('goldsmith-transactions.mode');
Route::get('/goldsmith-transactions-picker/{action?}', [GoldsmithTransactionController::class, 'picker'])->name('goldsmith-transactions.picker');
Route::get('/item-stock-adjustment', [ItemAdjustmentController::class, 'index'])->name('item-stock-adjustment.index');
Route::get('/item-stock-adjustment-multi', [ItemAdjustmentController::class, 'multi'])->name('item-stock-adjustment.multi');
Route::get('/item-stock-add-less', [ItemAdjustmentController::class, 'addLess'])->name('item-stock-adjustment.add-less');
Route::get('/item-add-less-report', [ItemAdjustmentController::class, 'addLessReport'])->name('item-add-less-report.index');
Route::get('/item-stock-adjustment-compare', [ItemAdjustmentController::class, 'stockAdjustment'])->name('item-stock-adjustment.compare');
Route::get('/item-stock-adjustment-edit-cancel', [ItemAdjustmentController::class, 'editCancel'])->name('item-stock-adjustment.edit-cancel');
Route::get('/item-adjustment-report', [ItemAdjustmentController::class, 'report'])->name('item-adjustment-report.index');
Route::get('/item-movement', [ItemMovementController::class, 'index'])->name('item-movement.index');
Route::get('/itemwise-profit', [ItemwiseProfitController::class, 'index'])->name('itemwise-profit.index');
Route::get('/item-rate-report', [ItemReportsController::class, 'itemRate']);
Route::get('/cost-list', [ItemReportsController::class, 'costList']);
Route::get('/rate-history', [ItemReportsController::class, 'rateHistory']);
Route::get('/model-transfer-report', [ItemReportsController::class, 'modelTransfer']);
Route::get('/stone-trans-analysis', [ItemReportsController::class, 'stoneTransAnalysis']);
Route::get('/trans-ra-report', [ItemReportsController::class, 'transRa']);
Route::get('/item-stock-party-wgt-report', [ItemReportsController::class, 'itemStockPartyWgt']);

/*
|--------------------------------------------------------------------------
| Deposit Weight Receipt / Payment
|--------------------------------------------------------------------------
*/
Route::get('/wgt-rcpt-pmnt', [WgtRcptPmntController::class, 'index'])->name('wgt-rcpt-pmnt.index');
Route::get('/party-op-weight', [PartyOpWeightController::class, 'index'])->name('party-op-weight.index');
Route::get('/depositors-int-post', [DepositorsIntPostController::class, 'index'])->name('depositors-int-post.index');
Route::get('/kuri-int-post', [KuriIntPostController::class, 'index'])->name('kuri-int-post.index');
Route::get('/kuri-finish/close-scheme', [KuriFinishController::class, 'closeScheme']);
Route::get('/kuri-finish/draw', [KuriFinishController::class, 'draw']);
Route::get('/kuri-finish/refund', [KuriFinishController::class, 'refund']);

// Other Items Transaction (Sales / Purchase)
Route::get('/other-item-trans', [OtherItemTransController::class, 'index'])->name('other-item-trans.index');
Route::get('/other-item-trans/picker', [OtherItemTransController::class, 'picker'])->name('other-item-trans.picker');

// Stock Suspense (Model) Entry — Issue / Receipt / Cancel / Reprint
Route::get('/stock-suspense-entry', [StockSuspenseEntryController::class, 'index'])->name('stock-suspense-entry.index');
Route::get('/stock-suspense-entry/picker', [StockSuspenseEntryController::class, 'picker'])->name('stock-suspense-entry.picker');

// Purity Testing
Route::get('/purity-testing', [PurityTestingController::class, 'index'])->name('purity-testing.index');
Route::get('/purity-testing/picker', [PurityTestingController::class, 'picker'])->name('purity-testing.picker');

// Purity Certificate
Route::get('/purity-certificate', [PurityCertificateController::class, 'index'])->name('purity-certificate.index');

// Ruff Work
Route::get('/ruff-work', [RuffWorkController::class, 'index'])->name('ruff-work.index');

/*
|--------------------------------------------------------------------------
| Sales Bill
|--------------------------------------------------------------------------
*/
Route::get('/sales-bill/edit-picker', [SalesBillController::class, 'editPicker'])->name('sales-bill.edit-picker');
Route::get('/sales-bill/reprint-picker', [SalesBillController::class, 'reprintPicker'])->name('sales-bill.reprint-picker');
Route::get('/sales-bill/cancel-picker', [SalesBillController::class, 'cancelPicker'])->name('sales-bill.cancel-picker');
Route::get('/sales-bill/{mode?}', [SalesBillController::class, 'index'])->name('sales-bill.index');
Route::get('/sales-bill-print', [SalesBillPrintController::class, 'show'])->name('sales-bill.print');
Route::get('/sales-return-print', [SalesReturnPrintController::class, 'show'])->name('sales-return.print');
Route::get('/purchase-return-print', [PurchaseReturnPrintController::class, 'show'])->name('purchase-return.print');

/*
|--------------------------------------------------------------------------
| E-Invoice Register
|--------------------------------------------------------------------------
*/
Route::get('/e-invoice-register', [EInvoiceRegisterController::class, 'index'])->name('e-invoice-register.index');
Route::get('/e-invoice-print', [EInvoiceRegisterController::class, 'printView'])->name('e-invoice-register.print');
Route::get('/e-invoice-pdf', [EInvoiceRegisterController::class, 'pdf'])->name('e-invoice-register.pdf');

/*
|--------------------------------------------------------------------------
| Rate Management
|--------------------------------------------------------------------------
*/
Route::get('/rate/update', [RateController::class, 'index']);
Route::get('/rate/history', [RateController::class, 'history']);
Route::get('/gold-rate-story', [GoldRateStoryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Day Book Report
|--------------------------------------------------------------------------
*/
Route::get('/daybook', [DayBookController::class, 'index'])->name('daybook.index');
Route::get('/sales-book-report', [SalesBookReportController::class, 'index'])->name('sales-book-report.index');
Route::get('/sales-book-report/einvoice-download/{file}', [SalesBookReportController::class, 'downloadEInvoiceArchive'])->where('file', '.*');
Route::get('/monthly-sales-report', [App\Http\Controllers\MonthlySalesReportController::class, 'index']);
Route::get('/sales-register', [App\Http\Controllers\SalesRegisterController::class, 'index']);
Route::get('/salesman-category-report', [App\Http\Controllers\SalesmanCategoryReportController::class, 'index']);
Route::get('/sales-check-list', [App\Http\Controllers\SalesCheckListController::class, 'index']);
Route::get('/sales-return-register', [App\Http\Controllers\SalesReturnRegisterController::class, 'index']);
Route::get('/net-sales', [App\Http\Controllers\NetSalesReportController::class, 'index']);
Route::get('/barcode-register', [App\Http\Controllers\BarcodeRegisterController::class, 'index']);
Route::get('/barcode-profit', [App\Http\Controllers\BarcodeProfitReportController::class, 'index']);
Route::get('/marked-list', [App\Http\Controllers\MarkedListController::class, 'index']);
Route::get('/mc-profit', [App\Http\Controllers\MCProfitReportController::class, 'index']);
Route::get('/va-check-list', [App\Http\Controllers\VACheckListController::class, 'index']);
Route::get('/va-check-report', [App\Http\Controllers\VACheckReportController::class, 'index']);
Route::get('/delivery-status', [App\Http\Controllers\DeliveryStatusReportController::class, 'index']);
Route::get('/point-card-points', [App\Http\Controllers\PointCardPointsReportController::class, 'index']);
Route::get('/purchase-check-list', [App\Http\Controllers\PurchaseCheckListController::class, 'index']);
Route::get('/purchase-book', [App\Http\Controllers\PurchaseBookController::class, 'index']);
Route::get('/purchase-register', [App\Http\Controllers\PurchaseRegisterController::class, 'index']);
Route::get('/purchase-return-register', [App\Http\Controllers\PurchaseReturnRegisterController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Sales Return Bill
|--------------------------------------------------------------------------
*/
Route::get('/sales-return/picker/{action?}', [SalesReturnController::class, 'picker'])->name('sales-return.picker');
Route::get('/sales-return/{mode?}', [SalesReturnController::class, 'index'])->name('sales-return.index');

/*
|--------------------------------------------------------------------------
| Purchase Bill
|--------------------------------------------------------------------------
*/
Route::get('/purchase-bill/picker/{action?}',       [PurchaseBillController::class, 'picker'])->name('purchase-bill.picker');
Route::get('/purchase-bill-print',                  [App\Http\Controllers\PurchaseBillPrintController::class, 'show'])->name('purchase-bill.print');
Route::get('/purchase-bill/{mode?}',                [PurchaseBillController::class, 'index'])->name('purchase-bill.index');

/*
|--------------------------------------------------------------------------
| Diamond Purchase Bill
|--------------------------------------------------------------------------
*/
Route::get('/diamond-purchase/picker/{action?}',       [DiamondPurchaseBillController::class, 'picker']);
Route::get('/diamond-purchase/{mode?}',                [DiamondPurchaseBillController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Diamond Purchase Return
|--------------------------------------------------------------------------
*/
Route::get('/diamond-purchase-return/picker/{action?}',           [DiamondPurchaseReturnController::class, 'picker']);
Route::get('/diamond-purchase-return/{mode?}',                    [DiamondPurchaseReturnController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Purchase Return
|--------------------------------------------------------------------------
*/
Route::get('/purchase-return/picker/{action?}',       [PurchaseReturnController::class, 'picker'])->name('purchase-return.picker');
Route::get('/purchase-return/{mode?}',                [PurchaseReturnController::class, 'index'])->name('purchase-return.index');

/*
|--------------------------------------------------------------------------
| Order Bill
|--------------------------------------------------------------------------
*/
Route::get('/order-bill/edit-picker',             [OrderBillController::class, 'editPicker']);
Route::get('/order-bill/print',                  [OrderBillController::class, 'printView']);
Route::get('/order-bill/{mode?}',                [OrderBillController::class, 'index'])->name('order-bill.index');

/*
|--------------------------------------------------------------------------
| Order Advance After
|--------------------------------------------------------------------------
*/
Route::get('/order-advance-after/{mode?}',                   [OrderAdvanceAfterController::class, 'index']);
Route::get('/order-advance-after-receipt',                   [OrderAdvanceAfterController::class, 'receipt'])->name('order-advance-after.receipt');

/*
|--------------------------------------------------------------------------
| Order Sale
|--------------------------------------------------------------------------
*/
Route::get('/order-sale/{mode?}',                   [OrderSaleController::class, 'index']);
Route::get('/order-rate-fix',                       [OrderRateFixController::class, 'index']);
Route::get('/order-reprint',                        [OrderReprintController::class, 'index']);

Route::get('/order-cancel',                         [OrderCancelController::class, 'index']);

// Order Reports
Route::get('/order-entry-report',                   [OrderEntryReportController::class, 'index']);
Route::get('/order-pending-register',               [OrderPendingRegisterController::class, 'index']);
Route::get('/order-enquiry',                        [OrderEnquiryController::class, 'index']);
Route::get('/order-pending-details',                [OrderPendingDetailsController::class, 'index']);
Route::get('/order-returns',                        [OrderReturnsController::class, 'index']);
Route::get('/order-advance-report',                 [OrderAdvanceReportController::class, 'index']);
Route::get('/order-profit-analysis',                [OrderProfitAnalysisController::class, 'index']);
Route::get('/order-sample-stock',                   [OrderSampleStockController::class, 'index']);
Route::get('/order-nos-list',                       [OrderNosListController::class, 'index']);
Route::get('/order-process-report',                 [OrderProcessController::class, 'index']);
Route::get('/order-send-mail',                      [OrderSendMailController::class, 'index']);
Route::get('/order-send-mail/export',               [OrderSendMailController::class, 'exportCsv']);

// Barcode Reports
Route::get('/barcode-list',                         [BarcodeListController::class, 'index']);
Route::get('/barcode-stock-verify',                 [BarcodeStockVerifyController::class, 'index']);
Route::get('/barcode-samt-list',                    [BarcodeSamtListController::class, 'index']);
Route::get('/barcode-history',                      [BarcodeHistoryController::class, 'index']);
Route::get('/barcode-stock-list',                   [BarcodeStockListController::class, 'index']);
Route::get('/barcode-entry-comparison',             [BarcodeEntryComparisonController::class, 'index']);
Route::get('/diamond-stone-stock',                  [DiamondStoneStockController::class, 'index']);

// Backup
Route::get('/backup',                               [BackupController::class, 'index']);
Route::post('/backup/run',                           [BackupController::class, 'runBackup']);
Route::post('/backup/local-disk',                    [BackupController::class, 'runLocalDiskBackup']);
Route::post('/backup/local-disk/browser-copy',       [BackupController::class, 'runBrowserLocalDiskBackup']);
Route::post('/backup/local-disk/browse',             [BackupController::class, 'browseLocalDiskPath']);
Route::post('/backup/local-disk/save-path',          [BackupController::class, 'saveLocalDiskPath']);
Route::get('/backup/download/{file}',               [BackupController::class, 'download'])->where('file', '.*');
Route::post('/backup/delete',                        [BackupController::class, 'delete']);
Route::post('/backup/auto-settings',                 [BackupController::class, 'saveAutoSettings']);

// Refinery Bill
Route::get('/refinery-bill/all-in-one',                 [RefineryBillController::class, 'allInOne']);
Route::get('/refinery-bill/picker/{action?}',          [RefineryBillController::class, 'picker']);
Route::get('/refinery-bill/{mode?}',                   [RefineryBillController::class, 'index']);

// Refinery Reports
Route::get('/refinery-reports/entry-report',              [RefineryReportController::class, 'entryReport']);
Route::get('/refinery-reports/refiners-summary',          [RefineryReportController::class, 'refinersSummary']);
Route::get('/refinery-reports/analysis',                  [RefineryReportController::class, 'analysis']);
Route::get('/refinery-reports/ac-summary',                [RefineryReportController::class, 'acSummary']);
Route::get('/refinery-reports/less-comparison',           [RefineryReportController::class, 'lessComparison']);

// Deposit Reports — Party Wgt Deposit & Partners Deposit(Wgt)
Route::get('/deposit-reports/transactions',                   [DepositReportController::class, 'transactions']);
Route::get('/deposit-reports/depositer-ledger',               [DepositReportController::class, 'depositerLedger']);
Route::get('/deposit-reports/wgt-amt-summary',                [DepositReportController::class, 'wgtAmtSummary']);
Route::get('/deposit-reports/deposit-book',                   [DepositReportController::class, 'depositBook']);
Route::get('/deposit-reports/wgt-balance-summary',            [DepositReportController::class, 'wgtBalanceSummary']);

/*
|--------------------------------------------------------------------------
| Remake Reports
|--------------------------------------------------------------------------
*/
Route::get('/remake-reports/remake-reports',              [RemakeReportController::class, 'remakeReports']);
Route::get('/remake-reports/remake-pending',              [RemakeReportController::class, 'remakePending']);
Route::get('/remake-reports/remake-returns',              [RemakeReportController::class, 'remakeReturns']);

/*
|--------------------------------------------------------------------------
| Other Item Reports
|--------------------------------------------------------------------------
*/
Route::get('/other-item-reports/sales-book',                     [OtherItemReportController::class, 'salesBook']);
Route::get('/other-item-reports/sales-register',                 [OtherItemReportController::class, 'salesRegister']);
Route::get('/other-item-reports/purchase-book',                  [OtherItemReportController::class, 'purchaseBook']);
Route::get('/other-item-reports/purchase-register',              [OtherItemReportController::class, 'purchaseRegister']);
Route::get('/other-item-reports/stock-ledger',                   [OtherItemReportController::class, 'stockLedger']);
Route::get('/other-item-reports/stock-list',                     [OtherItemReportController::class, 'stockList']);

// Refinery Returns
Route::get('/refinery-return/{mode?}',                 [RefineryBillController::class, 'returnIndex']);

// Sales Return API

/*
|--------------------------------------------------------------------------
| Admin / User Management
|--------------------------------------------------------------------------
*/
Route::get('/admin/users', [AdminController::class, 'users']);
Route::match(['GET', 'POST'], '/admin/users/add', [AdminController::class, 'addUser']);
Route::match(['GET', 'POST'], '/admin/users/{code}/edit', [AdminController::class, 'editUser']);
Route::post('/admin/users/{code}/delete', [AdminController::class, 'deleteUser']);
Route::match(['GET', 'POST'], '/admin/users/{code}/permissions', [AdminController::class, 'userPermissions']);
Route::get('/admin/users/{code}/history', [AdminController::class, 'userHistory']);

/*
|--------------------------------------------------------------------------
| User Access Control (iframe-friendly)
|--------------------------------------------------------------------------
*/
Route::get('/user-access', [UserAccessController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Customer / Depositor Module
|--------------------------------------------------------------------------
*/
Route::get('/customer', [NativeCustomerController::class, 'index']);
Route::get('/customer/add', [NativeCustomerController::class, 'add']);
Route::get('/customer/edit', [NativeCustomerController::class, 'edit']);
Route::get('/customer/delete', [NativeCustomerController::class, 'deletePage']);
Route::get('/customer/picture', [NativeCustomerController::class, 'picture']);
Route::match(['GET', 'POST'], '/api/customer/check-phone', [NativeCustomerController::class, 'checkPhone']);
Route::match(['GET', 'POST'], '/api/customer/check-idno', [NativeCustomerController::class, 'checkIdNo']);
Route::post('/customer/import', [NativeCustomerController::class, 'importCsv']);
Route::post('/customer/sync-list', [NativeCustomerController::class, 'syncList']);
Route::get('/customer/popup/routes', [CustomerPopupController::class, 'routesPage']);
Route::post('/customer/popup/routes/retrieve', [CustomerPopupController::class, 'routesRetrieve']);
Route::post('/customer/popup/routes/save', [CustomerPopupController::class, 'routesSave']);
Route::get('/customer/popup/area', [CustomerPopupController::class, 'areaPage']);
Route::post('/customer/popup/area/retrieve', [CustomerPopupController::class, 'areaRetrieve']);
Route::post('/customer/popup/area/save', [CustomerPopupController::class, 'areaSave']);
Route::get('/customer/popup/pcard', [CustomerPopupController::class, 'pcardPage']);
Route::post('/customer/popup/pcard/retrieve', [CustomerPopupController::class, 'pcardRetrieve']);
Route::post('/customer/popup/pcard/save', [CustomerPopupController::class, 'pcardSave']);
Route::get('/customer/popup/advanced', [CustomerPopupController::class, 'advancedPage']);

/*
|--------------------------------------------------------------------------
| Barcode Single Entry
|--------------------------------------------------------------------------
*/
Route::get('/barcode-single-entry', [BarcodeEntryController::class, 'index'])->name('barcode-entry.index');
Route::match(['GET', 'POST'], '/api/barcode-entry/action', [BarcodeEntryController::class, 'action'])->name('barcode-entry.action');

// Barcode Settings (JSON editor)
Route::get('/barcode-single-entry/settings', [BarcodeSettingsController::class, 'index'])->name('barcode-settings.index');
Route::get('/barcode-single-entry/settings/get', [BarcodeSettingsController::class, 'get'])->name('barcode-settings.get');
Route::get('/barcode-single-entry/settings/printers', [BarcodeSettingsController::class, 'printers'])->name('barcode-settings.printers');
Route::get('/barcode-single-entry/settings/images', [BarcodeSettingsController::class, 'images'])->name('barcode-settings.images');
Route::post('/barcode-single-entry/settings/upload-image', [BarcodeSettingsController::class, 'uploadImage'])->name('barcode-settings.upload-image');
Route::post('/barcode-single-entry/settings/default-printer', [BarcodeSettingsController::class, 'setDefaultPrinter'])->name('barcode-settings.default-printer');
Route::post('/barcode-single-entry/settings/save', [BarcodeSettingsController::class, 'save'])->name('barcode-settings.save');

// Barcode Multi Entry
Route::get('/barcode-multi-entry',                     [BarcodeMultiEntryController::class, 'index']);

// Counter Issue
Route::get('/counter-issue',                          [CounterIssueController::class, 'index']);

// Stock Verification
Route::get('/stock-verification',                      [StockVerificationController::class, 'index']);

// Staff Transaction
Route::get('/staff-transaction',                        [StaffTransactionController::class, 'index']);

// Staff Log Update
Route::get('/staff-log-update',                         [StaffLogUpdateController::class, 'index']);

// Staff Leave Entry
Route::get('/staff-leave-entry',                        [StaffLeaveEntryController::class, 'index']);

// Staff Weight Transaction
Route::get('/staff-wgt-transaction',                        [StaffWgtTransactionController::class, 'index']);

// Expense Voucher Entry
Route::get('/accounts/expense-voucher-entry',               [ExpenseVoucherEntryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Accounts Master Module
|--------------------------------------------------------------------------
*/
Route::get('/accounts/master/account', [AccountMasterController::class, 'account']);
Route::get('/accounts/master/groups', [AccountMasterController::class, 'groups']);
Route::get('/accounts/master/bs-heads', [AccountMasterController::class, 'bsHeads']);
Route::get('/accounts/master/positions', [AccountMasterController::class, 'positionSettings']);
Route::match(['GET', 'POST'], '/accounts/master/book-stock', [AccountMasterController::class, 'bookStock']);
Route::match(['GET', 'POST'], '/accounts/master/op-stock-value-set', [AccountMasterController::class, 'opStockValueSet']);
Route::get('/accounts/master/co-party-limit', [AccountMasterController::class, 'coPartyLimit']);
Route::get('/accounts/master/sales-man', [AccountMasterController::class, 'salesMan']);

/*
|--------------------------------------------------------------------------
| Account Receipt / Payment
|--------------------------------------------------------------------------
*/
Route::get('/accounts/receipt', [App\Http\Controllers\ReceiptController::class, 'index']);
Route::get('/accounts/receipt-print', [App\Http\Controllers\ReceiptController::class, 'print']);
Route::get('/accounts/party-code-merge', [App\Http\Controllers\PartyCodeMergeController::class, 'index']);
Route::get('/accounts/payment', [App\Http\Controllers\PaymentController::class, 'index']);
Route::get('/accounts/payment-print', [App\Http\Controllers\PaymentController::class, 'print']);
Route::get('/accounts/suspense-entry', [App\Http\Controllers\SuspenseEntryController::class, 'index']);
Route::get('/accounts/suspense-master', [App\Http\Controllers\SuspenseMasterController::class, 'index']);
Route::get('/accounts/edit-entry', [App\Http\Controllers\AccountEditEntryController::class, 'index']);
Route::get('/accounts/journal', [App\Http\Controllers\JournalController::class, 'index']);
Route::get('/accounts/pdc-collection', [App\Http\Controllers\PdcCollectionController::class, 'index']);
Route::get('/accounts/daily-statement', [App\Http\Controllers\DailyStatementController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Financial Statements (P&L, Balance Sheet, Cash Flow)
|--------------------------------------------------------------------------
*/
Route::get('/reports/financial-statements', [App\Http\Controllers\FinancialStatementController::class, 'index']);

/*
|--------------------------------------------------------------------------
| States Adding
|--------------------------------------------------------------------------
*/
Route::get('/states-adding', [NativeStatesController::class, 'index']);
Route::match(['GET', 'POST'], '/api/states-adding', [NativeStatesController::class, 'api']);

/*
|--------------------------------------------------------------------------
| ReOrder Level Table
|--------------------------------------------------------------------------
*/
Route::prefix('/reorder')->name('reorder.')->group(function () {
    Route::get('/', [ReorderController::class, 'index'])->name('index');
    Route::post('/get-item', [ReorderController::class, 'getItem'])->name('getItem');
    Route::post('/save', [ReorderController::class, 'save'])->name('save');
    Route::post('/delete-all', [ReorderController::class, 'deleteAll'])->name('deleteAll');
    Route::get('/search-items', [ReorderController::class, 'searchItems'])->name('searchItems');
});

/*
|--------------------------------------------------------------------------
| Opening Stock Entry
|--------------------------------------------------------------------------
*/
Route::get('/stock/opening-stock', [StockController::class, 'index'])->name('stock.index');
Route::post('/stock/opening-stock/update', [StockController::class, 'update'])->name('stock.update');
Route::get('/stock/list', [StockController::class, 'stockList'])->name('stock.list');
Route::get('/stock/ledger', [StockController::class, 'ledger'])->name('stock.ledger');
Route::get('/stock/ledger/export', [StockController::class, 'ledgerExport'])->name('stock.ledger.export');
Route::get('/stock/period-ledger', [StockPeriodLedgerController::class, 'index'])->name('stock.period-ledger');
Route::get('/stock/item-history',  [StockPeriodLedgerController::class, 'itemHistory'])->name('stock.item-history');

/*
|--------------------------------------------------------------------------
| Models Master
|--------------------------------------------------------------------------
*/
Route::prefix('models')->name('models.')->group(function () {
    Route::get('/', [ModelMasterController::class, 'index'])->name('index');
    Route::post('/save', [ModelMasterController::class, 'save'])->name('save');
    Route::post('/delete', [ModelMasterController::class, 'delete'])->name('delete');
    Route::post('/check-duplicate', [ModelMasterController::class, 'checkDuplicate'])->name('check-duplicate');
    Route::post('/get-by-type', [ModelMasterController::class, 'getByType'])->name('get-by-type');
});

/*
|--------------------------------------------------------------------------
| Stock Type Master
|--------------------------------------------------------------------------
*/
Route::prefix('stocktype')->name('stocktype.')->group(function () {
    Route::get('/', [StockTypeController::class, 'index'])->name('index');
    Route::get('/list', [StockTypeController::class, 'getList'])->name('list');
    Route::post('/get-by-code', [StockTypeController::class, 'getByCode'])->name('get-by-code');
    Route::post('/check-code', [StockTypeController::class, 'checkCode'])->name('check-code');
    Route::get('/check-usage/{code}', [StockTypeController::class, 'checkUsage'])->name('check-usage');
    Route::get('/default', [StockTypeController::class, 'getDefault'])->name('default');
    Route::post('/', [StockTypeController::class, 'store'])->name('store');
    Route::put('/{code}', [StockTypeController::class, 'update'])->name('update');
    Route::delete('/{code}', [StockTypeController::class, 'destroy'])->name('destroy');
    Route::get('/module-settings', [StockTypeController::class, 'moduleSettings'])->name('module-settings');
});

/*
|--------------------------------------------------------------------------
| Party MC Table
|--------------------------------------------------------------------------
*/
Route::prefix('partymctable')->name('partymctable.')->group(function () {
    Route::get('/', [PartyMCTableController::class, 'index'])->name('index');
    Route::post('/get-party', [PartyMCTableController::class, 'getParty'])->name('get-party');
    Route::post('/get-mctable', [PartyMCTableController::class, 'getMCTable'])->name('get-mctable');
    Route::get('/items', [PartyMCTableController::class, 'getItems'])->name('items');
    Route::get('/models', [PartyMCTableController::class, 'getModels'])->name('models');
    Route::get('/parties', [PartyMCTableController::class, 'getParties'])->name('parties');
    Route::post('/save', [PartyMCTableController::class, 'save'])->name('save');
    Route::post('/delete-entry', [PartyMCTableController::class, 'deleteEntry'])->name('delete-entry');
});

/*
|--------------------------------------------------------------------------
| MC Table
|--------------------------------------------------------------------------
*/
Route::prefix('mctable')->name('mctable.')->group(function () {
    Route::get('/', [MCTableController::class, 'index'])->name('index');
    Route::post('/get-item', [MCTableController::class, 'getItem'])->name('get-item');
    Route::post('/get-mctable', [MCTableController::class, 'getMCTable'])->name('get-mctable');
    Route::post('/item-types', [MCTableController::class, 'getItemTypes'])->name('item-types');
    Route::post('/save', [MCTableController::class, 'save'])->name('save');
    Route::post('/delete-all', [MCTableController::class, 'deleteAll'])->name('delete-all');
    Route::post('/find-mc', [MCTableController::class, 'findMCForWeight'])->name('find-mc');
    Route::get('/items-list', [MCTableController::class, 'getItemsList'])->name('items-list');
});

/*
|--------------------------------------------------------------------------
| Gift Table
|--------------------------------------------------------------------------
*/
Route::prefix('gift-table')->name('gift-table.')->group(function () {
    Route::get('/', [GiftTableController::class, 'index'])->name('index');
    Route::post('/save', [GiftTableController::class, 'save'])->name('save');
});

/*
|--------------------------------------------------------------------------
| Point Card
|--------------------------------------------------------------------------
*/
Route::prefix('point-card')->name('point-card.')->group(function () {
    Route::get('/', [PointCardController::class, 'index'])->name('index');
    Route::post('/retrieve', [PointCardController::class, 'retrieve'])->name('retrieve');
    Route::post('/save', [PointCardController::class, 'save'])->name('save');
});

/*
|--------------------------------------------------------------------------
| Denomination Master
|--------------------------------------------------------------------------
*/
Route::prefix('denomination-master')->name('denomination-master.')->group(function () {
    Route::get('/', [DenominationMasterController::class, 'index'])->name('index');
    Route::post('/retrieve', [DenominationMasterController::class, 'retrieve'])->name('retrieve');
    Route::post('/save', [DenominationMasterController::class, 'save'])->name('save');
    Route::post('/check-ref', [DenominationMasterController::class, 'checkRef'])->name('check-ref');
});

/*
|--------------------------------------------------------------------------
| Op Bill Creation - Customers
|--------------------------------------------------------------------------
*/
Route::prefix('op-bill-creation/customers')->name('op-bill-creation.customers.')->group(function () {
    Route::get('/', [CustomerOpBillsController::class, 'index'])->name('index');
    Route::post('/lookup-customer', [CustomerOpBillsController::class, 'lookupCustomer'])->name('lookup-customer');
    Route::post('/retrieve-bills', [CustomerOpBillsController::class, 'retrieveBills'])->name('retrieve-bills');
    Route::post('/search-customers', [CustomerOpBillsController::class, 'searchCustomers'])->name('search-customers');
    Route::post('/save', [CustomerOpBillsController::class, 'save'])->name('save');
});

/*
|--------------------------------------------------------------------------
| Item Add/Edit
|--------------------------------------------------------------------------
*/
Route::prefix('item-master')->name('item-master.')->group(function () {
    Route::get('/', [ItemMasterController::class, 'index'])->name('index');
    Route::get('/options', [ItemMasterController::class, 'options'])->name('options');
    Route::get('/search', [ItemMasterController::class, 'search'])->name('search');
    Route::post('/get-item', [ItemMasterController::class, 'getItem'])->name('get-item');
    Route::post('/save', [ItemMasterController::class, 'save'])->name('save');
    Route::post('/delete', [ItemMasterController::class, 'delete'])->name('delete');
    Route::post('/code-exists', [ItemMasterController::class, 'codeExists'])->name('code-exists');
    Route::post('/rename-code', [ItemMasterController::class, 'renameCode'])->name('rename-code');
});

/*
|--------------------------------------------------------------------------
| Item Groups + Sub Groups
|--------------------------------------------------------------------------
*/
Route::get('/groups', [ItemGroupController::class, 'index'])->name('groups.index');
Route::post('/groups/save', [ItemGroupController::class, 'save'])->name('groups.save');

Route::get('/sub-groups', [ItemSubGroupController::class, 'index'])->name('subgroups.index');
Route::post('/sub-groups/save', [ItemSubGroupController::class, 'save'])->name('subgroups.save');
Route::post('/sub-groups/delete', [ItemSubGroupController::class, 'delete'])->name('subgroups.delete');

/*
|--------------------------------------------------------------------------
| Purity Type + Regional Help
|--------------------------------------------------------------------------
*/
Route::get('/purity-type', [ItemPurityTypeController::class, 'index'])->name('purity-type.index');
Route::post('/purity-type/save', [ItemPurityTypeController::class, 'save'])->name('purity-type.save');
Route::post('/purity-type/check-delete', [ItemPurityTypeController::class, 'checkDelete'])->name('purity-type.check-delete');

Route::get('/regional-help', [RegionalHelpController::class, 'index'])->name('regional-help.index');

/*
|--------------------------------------------------------------------------
| Item Temp + Item Help
|--------------------------------------------------------------------------
*/
Route::get('/item-temp', [ItemTempController::class, 'index'])->name('item-temp.index');
Route::post('/item-temp/save', [ItemTempController::class, 'save'])->name('item-temp.save');
Route::post('/item-temp/delete', [ItemTempController::class, 'delete'])->name('item-temp.delete');
Route::post('/item-temp/item-details', [ItemTempController::class, 'itemDetails'])->name('item-temp.item-details');
Route::post('/item-temp/check-duplicate', [ItemTempController::class, 'checkDuplicate'])->name('item-temp.check-duplicate');
Route::post('/item-temp/check-delete', [ItemTempController::class, 'checkDelete'])->name('item-temp.check-delete');

Route::get('/item-help', [ItemHelpController::class, 'index'])->name('item-help.index');

/*
|--------------------------------------------------------------------------
| Other Items
|--------------------------------------------------------------------------
*/
Route::get('/other-items', [OtherItemsController::class, 'index'])->name('other-items.index');
Route::get('/other-items/help', [OtherItemsController::class, 'help'])->name('other-items.help');
Route::post('/other-items/lookup', [OtherItemsController::class, 'lookup'])->name('other-items.lookup');
Route::post('/other-items/add', [OtherItemsController::class, 'add'])->name('other-items.add');
Route::post('/other-items/edit', [OtherItemsController::class, 'edit'])->name('other-items.edit');
Route::post('/other-items/delete', [OtherItemsController::class, 'delete'])->name('other-items.delete');

/*
|--------------------------------------------------------------------------
| Counters
|--------------------------------------------------------------------------
*/
Route::get('/counters', [CountersController::class, 'index'])->name('counters.index');
Route::post('/counters/save', [CountersController::class, 'save'])->name('counters.save');
Route::post('/counters/delete', [CountersController::class, 'delete'])->name('counters.delete');

/*
|--------------------------------------------------------------------------
| Wastage Table
|--------------------------------------------------------------------------
*/
Route::get('/wastage-table', [WastageTableController::class, 'index'])->name('wastage-table.index');
Route::post('/wastage-table/validate-item', [WastageTableController::class, 'validateItem'])->name('wastage-table.validate-item');
Route::post('/wastage-table/show', [WastageTableController::class, 'showRows'])->name('wastage-table.show');
Route::post('/wastage-table/save', [WastageTableController::class, 'save'])->name('wastage-table.save');

/*
|--------------------------------------------------------------------------
| Bill Prefix
|--------------------------------------------------------------------------
*/
Route::get('/bill-prefix', [BillPrefixController::class, 'index'])->name('bill-prefix.index');
Route::post('/bill-prefix/retrieve', [BillPrefixController::class, 'retrieve'])->name('bill-prefix.retrieve');
Route::post('/bill-prefix/save', [BillPrefixController::class, 'save'])->name('bill-prefix.save');
Route::post('/bill-prefix/check-delete', [BillPrefixController::class, 'checkDelete'])->name('bill-prefix.check-delete');

/*
|--------------------------------------------------------------------------
| Repair Complaints
|--------------------------------------------------------------------------
*/
Route::get('/repair-complaints', [RepairComplaintsController::class, 'index'])->name('repair-complaints.index');
Route::get('/remake-rcpt-memo-to-party/{mode?}', [RepairReceiptMemoPartyController::class, 'index']);

// Remake Issue Memo to Party (RM2) — modern dedicated module
Route::get('/remake-issue-memo-party/{mode?}', [App\Http\Controllers\RemakeIssueMemoPartyController::class, 'index']);

// Repair Return (RM4)
Route::get('/repair-return/picker/{action?}', [RepairReturnController::class, 'picker']);
Route::get('/repair-return/{mode?}', [RepairReturnController::class, 'index']);

Route::post('/repair-complaints/retrieve', [RepairComplaintsController::class, 'retrieve'])->name('repair-complaints.retrieve');
Route::post('/repair-complaints/save', [RepairComplaintsController::class, 'save'])->name('repair-complaints.save');
Route::post('/repair-complaints/lookup-item', [RepairComplaintsController::class, 'lookupItem'])->name('repair-complaints.lookup-item');
Route::post('/repair-complaints/help-list', [RepairComplaintsController::class, 'helpList'])->name('repair-complaints.help-list');

/*
|--------------------------------------------------------------------------
| Smith / Goldsmith API
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Order Update from Jewelleries
|--------------------------------------------------------------------------
*/
Route::get('/order-update',                      [OrderUpdateController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Order Block/Unblock
|--------------------------------------------------------------------------
*/
Route::get('/order-block',                       [OrderBlockController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Kuri / Scheme Details
|--------------------------------------------------------------------------
*/
Route::get('/kuri-details',                      [App\Http\Controllers\KuriDetailsController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Kuri / Scheme Collection
|--------------------------------------------------------------------------
*/
Route::get('/kuri-collection',                   [App\Http\Controllers\KuriCollectionController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Passbook Print
|--------------------------------------------------------------------------
*/
Route::get('/passbook-print',                    [App\Http\Controllers\PassbookPrintController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Kuri Type Master
|--------------------------------------------------------------------------
*/
Route::get('/kuri-type-master',                  [App\Http\Controllers\KuriTypeMasterController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Day Summary
|--------------------------------------------------------------------------
*/
Route::get('/day-summary',                [App\Http\Controllers\DaySummaryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Stock Register
|--------------------------------------------------------------------------
*/
Route::get('/stock-register',             [App\Http\Controllers\StockRegisterController::class, 'index']);
Route::get('/stock-register-summary',     [App\Http\Controllers\StockRegisterController::class, 'summaryIndex']);

/*
|--------------------------------------------------------------------------
| Smith Book (Tax Reports)
|--------------------------------------------------------------------------
*/
Route::get('/smith-book',                 [App\Http\Controllers\SmithBookController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Goldsmith / Jewellery Wgt/Amt Summary
|--------------------------------------------------------------------------
*/
Route::get('/smith-wa-summary',           [App\Http\Controllers\SmithWaSummaryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Goldsmith / Jewellery Wgt/Amt Analysis (date-range)
|--------------------------------------------------------------------------
*/
Route::get('/smith-wa-analysis',           [App\Http\Controllers\SmithWaAnalysisController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Goldsmith / Jewellery Ageing Report
|--------------------------------------------------------------------------
*/
Route::get('/smith-ageing-report',           [App\Http\Controllers\SmithAgeingReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Goldsmith / Jewellery Transaction Summary
|--------------------------------------------------------------------------
*/
Route::get('/smith-trans-summary',           [App\Http\Controllers\SmithTransSummaryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Smith/Jewl Lot Report
|--------------------------------------------------------------------------
*/
Route::get('/smith-lot-report',           [App\Http\Controllers\SmithLotReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Smith/Jewl Fix/Unfix Report
|--------------------------------------------------------------------------
*/
Route::get('/smith-fixunfix-report',           [App\Http\Controllers\SmithFixUnfixReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Smith List
|--------------------------------------------------------------------------
*/
Route::get('/smith-list',           [App\Http\Controllers\SmithListController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Sales/Purchase Item Report (Jewel Summary)
|--------------------------------------------------------------------------
*/
Route::get('/jewel-summary',           [App\Http\Controllers\JewelSummaryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Jewellery Profit Report
|--------------------------------------------------------------------------
*/
Route::get('/jewl-profit-report',           [App\Http\Controllers\JewlProfitReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| TDS Report
|--------------------------------------------------------------------------
*/
Route::get('/tds-report',           [App\Http\Controllers\TdsReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Extra Amt Report
|--------------------------------------------------------------------------
*/
Route::get('/extra-amt-report',           [App\Http\Controllers\ExtraAmtReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Account Summary (A/c Summary)
|--------------------------------------------------------------------------
*/
Route::get('/ac-summary',           [App\Http\Controllers\AcSummaryController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Jewellery Transactions Report (Send Mail To Jewl)
|--------------------------------------------------------------------------
*/
Route::get('/jewl-rep-email',              [App\Http\Controllers\JewlRepEmailController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Cash Flow Statement
|--------------------------------------------------------------------------
*/
Route::get('/cash-flow-report',           [App\Http\Controllers\CashFlowReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Integrity Checking
|--------------------------------------------------------------------------
*/
Route::get('/integrity-checking',              [App\Http\Controllers\IntegrityCheckingController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Tax Purchase Book
|--------------------------------------------------------------------------
*/
Route::get('/tax-purchase-book',                 [App\Http\Controllers\TaxPurchaseBookController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Jewllery Book (Tax Reports)
|--------------------------------------------------------------------------
*/
Route::get('/jewllery-book',                 [App\Http\Controllers\JewlleryBookController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Outstanding Tax Report
|--------------------------------------------------------------------------
*/
Route::get('/outstanding-tax',           [App\Http\Controllers\OutstandingTaxReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Goldsmith Transactions
|--------------------------------------------------------------------------
*/
Route::get('/goldsmith-transactions-report',       [App\Http\Controllers\GoldsmithTransactionsController::class, 'index']);

Route::get('/reports/avg-rate-profit', [App\Http\Controllers\AvgRateProfitController::class, 'index']);

/*
|--------------------------------------------------------------------------
| WhatsApp / SMS Gateway
|--------------------------------------------------------------------------
*/
Route::get('/whatsapp-gateway/settings',    [App\Http\Controllers\WhatsAppGatewayController::class, 'settings']);
Route::get('/whatsapp-gateway/log',         [App\Http\Controllers\WhatsAppGatewayController::class, 'log']);

/*
|--------------------------------------------------------------------------
| GSTR Reports
|--------------------------------------------------------------------------
*/
Route::get('/gstr-reports',        [App\Http\Controllers\GstrReportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Gold Loan Module
|--------------------------------------------------------------------------
*/
Route::get('/gold-loan',                        [App\Http\Controllers\GoldLoanController::class, 'index']);
Route::get('/gold-loan/report',                 [App\Http\Controllers\GoldLoanController::class, 'report']);

/*
|--------------------------------------------------------------------------
| Product Image Catalogue
|--------------------------------------------------------------------------
*/
Route::get('/catalogue',                [App\Http\Controllers\ItemCatalogueController::class, 'index']);
Route::get('/catalogue/gallery',        [App\Http\Controllers\ItemCatalogueController::class, 'gallery']);

/*
|--------------------------------------------------------------------------
| Tally Export
|--------------------------------------------------------------------------
*/
Route::get('/tally-export',             [App\Http\Controllers\TallyExportController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Hallmarking Records (BIS)
|--------------------------------------------------------------------------
*/
Route::get('/hallmark',                 [App\Http\Controllers\HallmarkController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Staff Payroll
|--------------------------------------------------------------------------
*/
Route::get('/staff-payroll',                    [App\Http\Controllers\StaffPayrollController::class, 'index']);
Route::get('/staff-payroll/salary-slip',        [App\Http\Controllers\StaffPayrollController::class, 'salarySlip']);

/*
|--------------------------------------------------------------------------
| Multi-Branch Consolidation
|--------------------------------------------------------------------------
*/
Route::get('/branch-master',                    [App\Http\Controllers\BranchController::class, 'index']);
Route::get('/branch-transfer',                  [App\Http\Controllers\BranchController::class, 'transfer']);
Route::get('/branch-transfer-report',           [App\Http\Controllers\BranchController::class, 'report']);

/*
|--------------------------------------------------------------------------
| Digital Weighing Scale
|--------------------------------------------------------------------------
*/
Route::get('/scale-settings',               [App\Http\Controllers\ScaleController::class, 'settings']);
