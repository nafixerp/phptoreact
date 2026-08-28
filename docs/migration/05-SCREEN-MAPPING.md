# Screen Mapping — Blade → React

Every `.blade.php` file in `resources/views` is listed. **315 files**, 117,997 lines total.

Classification:

- **Page** — rendered by a controller via `view(...)`; becomes a React page component.
- **Partial** — `@include`d by another view; becomes a React component under `components/`.
- **Print template** — a print/receipt layout; becomes a React print view + backend print-data endpoint.
- **Layout** — shell/wrapper; folded into `layouts/AppLayout.jsx`.
- **Error page** — handled by the SPA error boundary / status pages.

| # | Blade file | Lines | Type | Rendered by | React target |
|---|---|---|---|---|---|
| 1 | `account/book-stock.blade.php` | 76 | Page | `AccountMasterController` | `frontend/src/pages/account/BookStock.jsx` |
| 2 | `account/co-party-limit.blade.php` | 311 | Page | `AccountMasterController` | `frontend/src/pages/account/CoPartyLimit.jsx` |
| 3 | `account/customer-billwise-rcpt.blade.php` | 686 | Page | `CustomerBillwiseRcptController` | `frontend/src/pages/account/CustomerBillwiseRcpt.jsx` |
| 4 | `account/daily-statement.blade.php` | 577 | Page | `DailyStatementController` | `frontend/src/pages/account/DailyStatement.jsx` |
| 5 | `account/debit-credit-note.blade.php` | 514 | Page | `DebitCreditNoteController` | `frontend/src/pages/account/DebitCreditNote.jsx` |
| 6 | `account/edit-entry.blade.php` | 125 | Page | `AccountEditEntryController` | `frontend/src/pages/account/EditEntry.jsx` |
| 7 | `account/journal.blade.php` | 654 | Page | `JournalController` | `frontend/src/pages/account/Journal.jsx` |
| 8 | `account/master-account-print.blade.php` | 192 | Print template | _—_ | `frontend/src/pages/account/MasterAccountPrint.jsx` |
| 9 | `account/master-account.blade.php` | 882 | Page | `AccountMasterController` | `frontend/src/pages/account/MasterAccount.jsx` |
| 10 | `account/master-bs-heads.blade.php` | 290 | Page | `AccountMasterController` | `frontend/src/pages/account/MasterBsHeads.jsx` |
| 11 | `account/master-groups.blade.php` | 294 | Page | `AccountMasterController` | `frontend/src/pages/account/MasterGroups.jsx` |
| 12 | `account/op-stock-value-set.blade.php` | 105 | Page | `AccountMasterController` | `frontend/src/pages/account/OpStockValueSet.jsx` |
| 13 | `account/party-code-merge.blade.php` | 454 | Page | `PartyCodeMergeController` | `frontend/src/pages/account/PartyCodeMerge.jsx` |
| 14 | `account/payment.blade.php` | 814 | Page | `PaymentController` | `frontend/src/pages/account/Payment.jsx` |
| 15 | `account/pdc-collection.blade.php` | 268 | Page | `PdcCollectionController` | `frontend/src/pages/account/PdcCollection.jsx` |
| 16 | `account/position-settings.blade.php` | 176 | Page | `AccountMasterController` | `frontend/src/pages/account/PositionSettings.jsx` |
| 17 | `account/receipt.blade.php` | 851 | Print template | `ReceiptController` | `frontend/src/pages/account/Receipt.jsx` |
| 18 | `account/sales-man.blade.php` | 356 | Page | `AccountMasterController` | `frontend/src/pages/account/SalesMan.jsx` |
| 19 | `account/supplier-billwise-payment.blade.php` | 662 | Page | `SupplierBillwisePaymentController` | `frontend/src/pages/account/SupplierBillwisePayment.jsx` |
| 20 | `account/suspense-entry.blade.php` | 455 | Page | `SuspenseEntryController` | `frontend/src/pages/account/SuspenseEntry.jsx` |
| 21 | `account/suspense-master.blade.php` | 190 | Page | `SuspenseMasterController` | `frontend/src/pages/account/SuspenseMaster.jsx` |
| 22 | `account/voucher-print.blade.php` | 187 | Print template | `PaymentController`, `ReceiptController` | `frontend/src/pages/account/VoucherPrint.jsx` |
| 23 | `accounts-amt-wgt-transfer-entry/index.blade.php` | 311 | Page | `AmtWgtTransferController` | `frontend/src/pages/accounts-amt-wgt-transfer-entry/Index.jsx` |
| 24 | `accounts-change-duedate/index.blade.php` | 199 | Page | `ChangeDuedateController` | `frontend/src/pages/accounts-change-duedate/Index.jsx` |
| 25 | `accounts-denomination-entry/index.blade.php` | 207 | Page | `DenominationEntryController` | `frontend/src/pages/accounts-denomination-entry/Index.jsx` |
| 26 | `accounts-expense-voucher-entry/index.blade.php` | 446 | Page | `ExpenseVoucherEntryController` | `frontend/src/pages/accounts-expense-voucher-entry/Index.jsx` |
| 27 | `accounts-group-amt-allocation/index.blade.php` | 443 | Page | `GroupAmtAllocationController` | `frontend/src/pages/accounts-group-amt-allocation/Index.jsx` |
| 28 | `accounts-payment-confirmation/index.blade.php` | 197 | Page | `PaymentConfirmationController` | `frontend/src/pages/accounts-payment-confirmation/Index.jsx` |
| 29 | `accounts-rate-diff-adjustment/index.blade.php` | 401 | Page | `RateDiffAdjustmentController` | `frontend/src/pages/accounts-rate-diff-adjustment/Index.jsx` |
| 30 | `accounts-restart-date/index.blade.php` | 198 | Page | `AccountRestartDateController` | `frontend/src/pages/accounts-restart-date/Index.jsx` |
| 31 | `admin-tools/add-slno.blade.php` | 119 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/AddSlno.jsx` |
| 32 | `admin-tools/administration.blade.php` | 318 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/Administration.jsx` |
| 33 | `admin-tools/change-docno.blade.php` | 204 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/ChangeDocno.jsx` |
| 34 | `admin-tools/data-transfer.blade.php` | 293 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/DataTransfer.jsx` |
| 35 | `admin-tools/initialise-docno.blade.php` | 109 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/InitialiseDocno.jsx` |
| 36 | `admin-tools/initialise.blade.php` | 173 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/Initialise.jsx` |
| 37 | `admin-tools/rearrange-docnos.blade.php` | 183 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/RearrangeDocnos.jsx` |
| 38 | `admin-tools/sql-update.blade.php` | 161 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/SqlUpdate.jsx` |
| 39 | `admin-tools/stock-update.blade.php` | 104 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/StockUpdate.jsx` |
| 40 | `admin-tools/update-log.blade.php` | 301 | Page | `AdministrationController` | `frontend/src/pages/admin-tools/UpdateLog.jsx` |
| 41 | `admin/saas-tenants.blade.php` | 154 | Page | `SaasTenantAdminController` | `frontend/src/pages/admin/SaasTenants.jsx` |
| 42 | `admin/user-form.blade.php` | 77 | Page | `AdminController` | `frontend/src/pages/admin/UserForm.jsx` |
| 43 | `admin/user-history.blade.php` | 63 | Page | `AdminController` | `frontend/src/pages/admin/UserHistory.jsx` |
| 44 | `admin/user-permissions.blade.php` | 69 | Page | `AdminController` | `frontend/src/pages/admin/UserPermissions.jsx` |
| 45 | `admin/users.blade.php` | 92 | Page | `AdminController` | `frontend/src/pages/admin/Users.jsx` |
| 46 | `ai-insights/index.blade.php` | 389 | Page | `AiInsightsController` | `frontend/src/pages/ai-insights/Index.jsx` |
| 47 | `application-settings/index.blade.php` | 367 | Page | `ApplicationSettingsController` | `frontend/src/pages/application-settings/Index.jsx` |
| 48 | `backup/index.blade.php` | 590 | Page | `BackupController` | `frontend/src/pages/backup/Index.jsx` |
| 49 | `barcode-list/diamond-stock.blade.php` | 154 | Page | `DiamondStoneStockController` | `frontend/src/pages/barcode-list/DiamondStock.jsx` |
| 50 | `barcode-list/entry-comparison.blade.php` | 147 | Page | `BarcodeEntryComparisonController` | `frontend/src/pages/barcode-list/EntryComparison.jsx` |
| 51 | `barcode-list/history.blade.php` | 148 | Page | `BarcodeHistoryController` | `frontend/src/pages/barcode-list/History.jsx` |
| 52 | `barcode-list/index.blade.php` | 276 | Page | `BarcodeListController` | `frontend/src/pages/barcode-list/Index.jsx` |
| 53 | `barcode-list/samt-list.blade.php` | 193 | Page | `BarcodeSamtListController` | `frontend/src/pages/barcode-list/SamtList.jsx` |
| 54 | `barcode-list/stock-list.blade.php` | 256 | Page | `BarcodeStockListController` | `frontend/src/pages/barcode-list/StockList.jsx` |
| 55 | `barcode-list/stock-verify.blade.php` | 168 | Page | `BarcodeStockVerifyController` | `frontend/src/pages/barcode-list/StockVerify.jsx` |
| 56 | `barcode-multi-entry/index.blade.php` | 551 | Page | `BarcodeMultiEntryController` | `frontend/src/pages/barcode-multi-entry/Index.jsx` |
| 57 | `barcode-single-entry/index.blade.php` | 1440 | Page | `BarcodeEntryController` | `frontend/src/pages/barcode-single-entry/Index.jsx` |
| 58 | `barcode-single-entry/settings.blade.php` | 1681 | Page | `BarcodeSettingsController` | `frontend/src/pages/barcode-single-entry/Settings.jsx` |
| 59 | `bill-prefix/index.blade.php` | 495 | Page | `BillPrefixController` | `frontend/src/pages/bill-prefix/Index.jsx` |
| 60 | `branch/index.blade.php` | 201 | Page | `BranchController` | `frontend/src/pages/branch/Index.jsx` |
| 61 | `branch/report.blade.php` | 129 | Page | `BranchController` | `frontend/src/pages/branch/Report.jsx` |
| 62 | `branch/transfer.blade.php` | 267 | Page | `BranchController` | `frontend/src/pages/branch/Transfer.jsx` |
| 63 | `cash-balance/index.blade.php` | 54 | Page | `CashBalanceController` | `frontend/src/pages/cash-balance/Index.jsx` |
| 64 | `catalogue/gallery.blade.php` | 109 | Page | `ItemCatalogueController` | `frontend/src/pages/catalogue/Gallery.jsx` |
| 65 | `catalogue/index.blade.php` | 188 | Page | `ItemCatalogueController` | `frontend/src/pages/catalogue/Index.jsx` |
| 66 | `counter-issue/index.blade.php` | 397 | Page | `CounterIssueController` | `frontend/src/pages/counter-issue/Index.jsx` |
| 67 | `counters/index.blade.php` | 277 | Page | `CountersController` | `frontend/src/pages/counters/Index.jsx` |
| 68 | `country-currency/index.blade.php` | 436 | Page | `CountryCurrencyController` | `frontend/src/pages/country-currency/Index.jsx` |
| 69 | `customer-campaign/index.blade.php` | 826 | Page | `CustomerCampaignController` | `frontend/src/pages/customer-campaign/Index.jsx` |
| 70 | `customers/_style.blade.php` | 45 | Partial | included by 14 view(s) | `frontend/src/components/customers/Style.jsx` |
| 71 | `customers/bill-collection-details.blade.php` | 67 | Page | `CustomerReportsController` | `frontend/src/pages/customers/BillCollectionDetails.jsx` |
| 72 | `customers/billwise-details.blade.php` | 70 | Page | `CustomerReportsController` | `frontend/src/pages/customers/BillwiseDetails.jsx` |
| 73 | `customers/credit-bill-details.blade.php` | 81 | Page | `CustomerReportsController` | `frontend/src/pages/customers/CreditBillDetails.jsx` |
| 74 | `customers/data-check/index.blade.php` | 272 | Page | `CustomerDataCheckController` | `frontend/src/pages/customers/data-check/Index.jsx` |
| 75 | `customers/duedate-report.blade.php` | 88 | Page | `CustomerReportsController` | `frontend/src/pages/customers/DuedateReport.jsx` |
| 76 | `customers/list.blade.php` | 90 | Page | `CustomerReportsController` | `frontend/src/pages/customers/List.jsx` |
| 77 | `customers/party-history.blade.php` | 51 | Page | `CustomerReportsController` | `frontend/src/pages/customers/PartyHistory.jsx` |
| 78 | `customers/payment-details.blade.php` | 56 | Page | `CustomerReportsController` | `frontend/src/pages/customers/PaymentDetails.jsx` |
| 79 | `customers/received-details.blade.php` | 56 | Page | `CustomerReportsController` | `frontend/src/pages/customers/ReceivedDetails.jsx` |
| 80 | `customers/sales-summary.blade.php` | 72 | Page | `CustomerReportsController` | `frontend/src/pages/customers/SalesSummary.jsx` |
| 81 | `customers/summary.blade.php` | 68 | Page | `CustomerReportsController` | `frontend/src/pages/customers/Summary.jsx` |
| 82 | `customers/visit-report.blade.php` | 50 | Page | `CustomerReportsController` | `frontend/src/pages/customers/VisitReport.jsx` |
| 83 | `daybook/index.blade.php` | 536 | Page | `DayBookController` | `frontend/src/pages/daybook/Index.jsx` |
| 84 | `denomination-master/index.blade.php` | 459 | Page | `DenominationMasterController` | `frontend/src/pages/denomination-master/Index.jsx` |
| 85 | `deposit-reports/deposit-book.blade.php` | 145 | Page | `DepositReportController` | `frontend/src/pages/deposit-reports/DepositBook.jsx` |
| 86 | `deposit-reports/depositer-ledger.blade.php` | 134 | Page | `DepositReportController` | `frontend/src/pages/deposit-reports/DepositerLedger.jsx` |
| 87 | `deposit-reports/transactions.blade.php` | 140 | Page | `DepositReportController` | `frontend/src/pages/deposit-reports/Transactions.jsx` |
| 88 | `deposit-reports/wgt-amt-summary.blade.php` | 117 | Page | `DepositReportController` | `frontend/src/pages/deposit-reports/WgtAmtSummary.jsx` |
| 89 | `deposit-reports/wgt-balance-summary.blade.php` | 133 | Page | `DepositReportController` | `frontend/src/pages/deposit-reports/WgtBalanceSummary.jsx` |
| 90 | `diamond-purchase-return/index.blade.php` | 1399 | Page | `DiamondPurchaseReturnController` | `frontend/src/pages/diamond-purchase-return/Index.jsx` |
| 91 | `diamond-purchase/index.blade.php` | 1459 | Page | `DiamondPurchaseBillController` | `frontend/src/pages/diamond-purchase/Index.jsx` |
| 92 | `e-invoice-register/index.blade.php` | 424 | Page | `EInvoiceRegisterController` | `frontend/src/pages/e-invoice-register/Index.jsx` |
| 93 | `e-invoice-register/print.blade.php` | 405 | Print template | `EInvoiceRegisterController` | `frontend/src/pages/e-invoice-register/Print.jsx` |
| 94 | `errors/403.blade.php` | 84 | Error page | _—_ | `frontend/src/pages/errors/403.jsx` |
| 95 | `gift-table/index.blade.php` | 345 | Page | `GiftTableController` | `frontend/src/pages/gift-table/Index.jsx` |
| 96 | `gold-loan/index.blade.php` | 393 | Page | `GoldLoanController` | `frontend/src/pages/gold-loan/Index.jsx` |
| 97 | `gold-loan/report.blade.php` | 131 | Page | `GoldLoanController` | `frontend/src/pages/gold-loan/Report.jsx` |
| 98 | `goldsmith-transactions/index.blade.php` | 991 | Page | `GoldsmithTransactionController` | `frontend/src/pages/goldsmith-transactions/Index.jsx` |
| 99 | `goldsmith-transactions/interest-posting.blade.php` | 555 | Page | `GoldsmithTransactionController` | `frontend/src/pages/goldsmith-transactions/InterestPosting.jsx` |
| 100 | `goldsmith-transactions/new-work-note.blade.php` | 293 | Page | `GoldsmithTransactionController` | `frontend/src/pages/goldsmith-transactions/NewWorkNote.jsx` |
| 101 | `goldsmith-transactions/print.blade.php` | 364 | Print template | `GoldsmithTransactionController` | `frontend/src/pages/goldsmith-transactions/Print.jsx` |
| 102 | `groups/index.blade.php` | 175 | Page | `ItemGroupController` | `frontend/src/pages/groups/Index.jsx` |
| 103 | `hallmark/index.blade.php` | 278 | Page | `HallmarkController` | `frontend/src/pages/hallmark/Index.jsx` |
| 104 | `integrity-check/index.blade.php` | 69 | Page | `IntegrityCheckController` | `frontend/src/pages/integrity-check/Index.jsx` |
| 105 | `item-adjustment/add-less.blade.php` | 491 | Page | `ItemAdjustmentController` | `frontend/src/pages/item-adjustment/AddLess.jsx` |
| 106 | `item-adjustment/edit-cancel.blade.php` | 616 | Page | `ItemAdjustmentController` | `frontend/src/pages/item-adjustment/EditCancel.jsx` |
| 107 | `item-adjustment/index.blade.php` | 836 | Page | `ItemAdjustmentController` | `frontend/src/pages/item-adjustment/Index.jsx` |
| 108 | `item-adjustment/multi.blade.php` | 410 | Page | `ItemAdjustmentController` | `frontend/src/pages/item-adjustment/Multi.jsx` |
| 109 | `item-adjustment/report.blade.php` | 188 | Page | `ItemAdjustmentController` | `frontend/src/pages/item-adjustment/Report.jsx` |
| 110 | `item-adjustment/stock-adjustment.blade.php` | 274 | Unreferenced | _—_ | `frontend/src/pages/item-adjustment/StockAdjustment.jsx` |
| 111 | `item-help/index.blade.php` | 88 | Page | `ItemHelpController` | `frontend/src/pages/item-help/Index.jsx` |
| 112 | `item-reports/cost-list.blade.php` | 114 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/CostList.jsx` |
| 113 | `item-reports/item-movement.blade.php` | 286 | Page | `ItemMovementController` | `frontend/src/pages/item-reports/ItemMovement.jsx` |
| 114 | `item-reports/item-rate-report.blade.php` | 100 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/ItemRateReport.jsx` |
| 115 | `item-reports/item-stock-party-wgt-report.blade.php` | 128 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/ItemStockPartyWgtReport.jsx` |
| 116 | `item-reports/itemwise-profit.blade.php` | 110 | Page | `ItemwiseProfitController` | `frontend/src/pages/item-reports/ItemwiseProfit.jsx` |
| 117 | `item-reports/model-transfer-report.blade.php` | 121 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/ModelTransferReport.jsx` |
| 118 | `item-reports/rate-history.blade.php` | 96 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/RateHistory.jsx` |
| 119 | `item-reports/stone-trans-analysis.blade.php` | 93 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/StoneTransAnalysis.jsx` |
| 120 | `item-reports/trans-ra-report.blade.php` | 124 | Page | `ItemReportsController` | `frontend/src/pages/item-reports/TransRaReport.jsx` |
| 121 | `item-temp/index.blade.php` | 263 | Page | `ItemTempController` | `frontend/src/pages/item-temp/Index.jsx` |
| 122 | `items/master.blade.php` | 599 | Page | `ItemMasterController` | `frontend/src/pages/items/Master.jsx` |
| 123 | `kuri-collection/index.blade.php` | 486 | Page | `KuriCollectionController` | `frontend/src/pages/kuri-collection/Index.jsx` |
| 124 | `kuri-details/index.blade.php` | 661 | Page | `KuriDetailsController` | `frontend/src/pages/kuri-details/Index.jsx` |
| 125 | `kuri-finish/close-scheme.blade.php` | 194 | Page | `KuriFinishController` | `frontend/src/pages/kuri-finish/CloseScheme.jsx` |
| 126 | `kuri-finish/draw.blade.php` | 197 | Page | `KuriFinishController` | `frontend/src/pages/kuri-finish/Draw.jsx` |
| 127 | `kuri-finish/refund.blade.php` | 192 | Page | `KuriFinishController` | `frontend/src/pages/kuri-finish/Refund.jsx` |
| 128 | `kuri-int-post/index.blade.php` | 201 | Page | `KuriIntPostController` | `frontend/src/pages/kuri-int-post/Index.jsx` |
| 129 | `kuri-type-master/index.blade.php` | 329 | Page | `KuriTypeMasterController` | `frontend/src/pages/kuri-type-master/Index.jsx` |
| 130 | `mctable/index.blade.php` | 363 | Page | `MCTableController` | `frontend/src/pages/mctable/Index.jsx` |
| 131 | `models/index.blade.php` | 296 | Page | `ModelMasterController` | `frontend/src/pages/models/Index.jsx` |
| 132 | `native/company-select.blade.php` | 420 | Page | `CompanySelectController` | `frontend/src/pages/native/CompanySelect.jsx` |
| 133 | `native/customer/form-depositor.blade.php` | 591 | Unreferenced | _—_ | `frontend/src/pages/native/customer/FormDepositor.jsx` |
| 134 | `native/customer/form-smith.blade.php` | 576 | Unreferenced | _—_ | `frontend/src/pages/native/customer/FormSmith.jsx` |
| 135 | `native/customer/form.blade.php` | 1000 | Unreferenced | _—_ | `frontend/src/pages/native/customer/Form.jsx` |
| 136 | `native/customer/list.blade.php` | 99 | Page | `NativeCustomerController` | `frontend/src/pages/native/customer/List.jsx` |
| 137 | `native/customer/popups/advanced.blade.php` | 111 | Page | `CustomerPopupController` | `frontend/src/pages/native/customer/popups/Advanced.jsx` |
| 138 | `native/customer/popups/area.blade.php` | 99 | Page | `CustomerPopupController` | `frontend/src/pages/native/customer/popups/Area.jsx` |
| 139 | `native/customer/popups/pcard.blade.php` | 108 | Page | `CustomerPopupController` | `frontend/src/pages/native/customer/popups/Pcard.jsx` |
| 140 | `native/customer/popups/routes.blade.php` | 99 | Page | `CustomerPopupController` | `frontend/src/pages/native/customer/popups/Routes.jsx` |
| 141 | `native/dashboard-new-head.blade.php` | 436 | Unreferenced | _—_ | `frontend/src/pages/native/DashboardNewHead.jsx` |
| 142 | `native/dashboard.blade.php` | 5155 | Page | `NativeDashboardController` | `frontend/src/pages/native/Dashboard.jsx` |
| 143 | `native/login.blade.php` | 779 | Page | `NativeAuthController` | `frontend/src/pages/native/Login.jsx` |
| 144 | `native/states/index.blade.php` | 261 | Page | `NativeStatesController` | `frontend/src/pages/native/states/Index.jsx` |
| 145 | `op-bill-creation/customers.blade.php` | 364 | Page | `CustomerOpBillsController` | `frontend/src/pages/op-bill-creation/Customers.jsx` |
| 146 | `order-advance-after/index.blade.php` | 906 | Page | `OrderAdvanceAfterController` | `frontend/src/pages/order-advance-after/Index.jsx` |
| 147 | `order-advance-after/receipt.blade.php` | 283 | Print template | `OrderAdvanceAfterController` | `frontend/src/pages/order-advance-after/Receipt.jsx` |
| 148 | `order-bill/edit-picker.blade.php` | 245 | Page | `OrderBillController` | `frontend/src/pages/order-bill/EditPicker.jsx` |
| 149 | `order-bill/index.blade.php` | 1634 | Page | `OrderBillController` | `frontend/src/pages/order-bill/Index.jsx` |
| 150 | `order-bill/print.blade.php` | 325 | Print template | `OrderBillController` | `frontend/src/pages/order-bill/Print.jsx` |
| 151 | `order-block/index.blade.php` | 384 | Page | `OrderBlockController` | `frontend/src/pages/order-block/Index.jsx` |
| 152 | `order-cancel/index.blade.php` | 154 | Page | `OrderCancelController` | `frontend/src/pages/order-cancel/Index.jsx` |
| 153 | `order-rate-fix/index.blade.php` | 145 | Page | `OrderRateFixController` | `frontend/src/pages/order-rate-fix/Index.jsx` |
| 154 | `order-report/advance-report.blade.php` | 205 | Page | `OrderAdvanceReportController` | `frontend/src/pages/order-report/AdvanceReport.jsx` |
| 155 | `order-report/enquiry.blade.php` | 292 | Page | `OrderEnquiryController` | `frontend/src/pages/order-report/Enquiry.jsx` |
| 156 | `order-report/index.blade.php` | 351 | Page | `OrderEntryReportController` | `frontend/src/pages/order-report/Index.jsx` |
| 157 | `order-report/nos-list.blade.php` | 101 | Page | `OrderNosListController` | `frontend/src/pages/order-report/NosList.jsx` |
| 158 | `order-report/pending-details.blade.php` | 288 | Page | `OrderPendingDetailsController` | `frontend/src/pages/order-report/PendingDetails.jsx` |
| 159 | `order-report/pending-register.blade.php` | 348 | Page | `OrderPendingRegisterController` | `frontend/src/pages/order-report/PendingRegister.jsx` |
| 160 | `order-report/process.blade.php` | 130 | Page | `OrderProcessController` | `frontend/src/pages/order-report/Process.jsx` |
| 161 | `order-report/profit-analysis.blade.php` | 166 | Page | `OrderProfitAnalysisController` | `frontend/src/pages/order-report/ProfitAnalysis.jsx` |
| 162 | `order-report/returns.blade.php` | 250 | Page | `OrderReturnsController` | `frontend/src/pages/order-report/Returns.jsx` |
| 163 | `order-report/sample-stock.blade.php` | 118 | Page | `OrderSampleStockController` | `frontend/src/pages/order-report/SampleStock.jsx` |
| 164 | `order-report/send-mail.blade.php` | 191 | Page | `OrderSendMailController` | `frontend/src/pages/order-report/SendMail.jsx` |
| 165 | `order-reprint/index.blade.php` | 152 | Page | `OrderReprintController` | `frontend/src/pages/order-reprint/Index.jsx` |
| 166 | `order-sale/index.blade.php` | 2722 | Page | `OrderSaleController` | `frontend/src/pages/order-sale/Index.jsx` |
| 167 | `order-update/index.blade.php` | 795 | Page | `OrderUpdateController` | `frontend/src/pages/order-update/Index.jsx` |
| 168 | `other-item-reports/purchase-book.blade.php` | 116 | Page | `OtherItemReportController` | `frontend/src/pages/other-item-reports/PurchaseBook.jsx` |
| 169 | `other-item-reports/purchase-register.blade.php` | 123 | Page | `OtherItemReportController` | `frontend/src/pages/other-item-reports/PurchaseRegister.jsx` |
| 170 | `other-item-reports/sales-book.blade.php` | 117 | Page | `OtherItemReportController` | `frontend/src/pages/other-item-reports/SalesBook.jsx` |
| 171 | `other-item-reports/sales-register.blade.php` | 122 | Page | `OtherItemReportController` | `frontend/src/pages/other-item-reports/SalesRegister.jsx` |
| 172 | `other-item-reports/stock-ledger.blade.php` | 147 | Page | `OtherItemReportController` | `frontend/src/pages/other-item-reports/StockLedger.jsx` |
| 173 | `other-item-reports/stock-list.blade.php` | 131 | Page | `OtherItemReportController` | `frontend/src/pages/other-item-reports/StockList.jsx` |
| 174 | `other-item-trans/index.blade.php` | 466 | Page | `OtherItemTransController` | `frontend/src/pages/other-item-trans/Index.jsx` |
| 175 | `other-item-trans/picker.blade.php` | 277 | Page | `OtherItemTransController` | `frontend/src/pages/other-item-trans/Picker.jsx` |
| 176 | `other-items/help.blade.php` | 167 | Page | `OtherItemsController` | `frontend/src/pages/other-items/Help.jsx` |
| 177 | `other-items/index.blade.php` | 359 | Page | `OtherItemsController` | `frontend/src/pages/other-items/Index.jsx` |
| 178 | `partials/print-layout-head.blade.php` | 674 | Print template | included by 161 view(s) | `frontend/src/pages/partials/PrintLayoutHead.jsx` |
| 179 | `partymctable/index.blade.php` | 297 | Page | `PartyMCTableController` | `frontend/src/pages/partymctable/Index.jsx` |
| 180 | `passbook-print/index.blade.php` | 344 | Page | `PassbookPrintController` | `frontend/src/pages/passbook-print/Index.jsx` |
| 181 | `phone-book/index.blade.php` | 384 | Page | `PhoneBookController` | `frontend/src/pages/phone-book/Index.jsx` |
| 182 | `point-card/index.blade.php` | 501 | Page | `PointCardController` | `frontend/src/pages/point-card/Index.jsx` |
| 183 | `purchase-bill-confirmation/index.blade.php` | 261 | Page | `PurchaseBillConfirmationController` | `frontend/src/pages/purchase-bill-confirmation/Index.jsx` |
| 184 | `purchase-bill/doc-picker.blade.php` | 280 | Page | `DiamondPurchaseBillController`, `DiamondPurchaseReturnController`, `GoldsmithTransactionController`, `PurchaseBillController`, `PurchaseReturnController`, `RefineryBillController`, `RepairReturnController`, `SalesReturnController` | `frontend/src/pages/purchase-bill/DocPicker.jsx` |
| 185 | `purchase-bill/index.blade.php` | 1590 | Page | `PurchaseBillController` | `frontend/src/pages/purchase-bill/Index.jsx` |
| 186 | `purchase-bill/print.blade.php` | 413 | Print template | `PurchaseBillPrintController` | `frontend/src/pages/purchase-bill/Print.jsx` |
| 187 | `purchase-return/index.blade.php` | 1204 | Page | `PurchaseReturnController` | `frontend/src/pages/purchase-return/Index.jsx` |
| 188 | `purity-testing/certificate.blade.php` | 260 | Page | `PurityCertificateController` | `frontend/src/pages/purity-testing/Certificate.jsx` |
| 189 | `purity-testing/index.blade.php` | 205 | Page | `PurityTestingController` | `frontend/src/pages/purity-testing/Index.jsx` |
| 190 | `purity-testing/picker.blade.php` | 235 | Page | `PurityTestingController` | `frontend/src/pages/purity-testing/Picker.jsx` |
| 191 | `purity-type/index.blade.php` | 173 | Page | `ItemPurityTypeController` | `frontend/src/pages/purity-type/Index.jsx` |
| 192 | `rate/history.blade.php` | 61 | Page | `RateController` | `frontend/src/pages/rate/History.jsx` |
| 193 | `rate/index.blade.php` | 417 | Page | `RateController` | `frontend/src/pages/rate/Index.jsx` |
| 194 | `rate/story-maker.blade.php` | 748 | Page | `GoldRateStoryController` | `frontend/src/pages/rate/StoryMaker.jsx` |
| 195 | `refinery-bill/all-in-one.blade.php` | 97 | Page | `RefineryBillController` | `frontend/src/pages/refinery-bill/AllInOne.jsx` |
| 196 | `refinery-bill/index.blade.php` | 950 | Page | `RefineryBillController` | `frontend/src/pages/refinery-bill/Index.jsx` |
| 197 | `refinery-reports/ac-summary.blade.php` | 128 | Page | `RefineryReportController` | `frontend/src/pages/refinery-reports/AcSummary.jsx` |
| 198 | `refinery-reports/analysis.blade.php` | 156 | Page | `RefineryReportController` | `frontend/src/pages/refinery-reports/Analysis.jsx` |
| 199 | `refinery-reports/entry-report.blade.php` | 154 | Page | `RefineryReportController` | `frontend/src/pages/refinery-reports/EntryReport.jsx` |
| 200 | `refinery-reports/less-comparison.blade.php` | 160 | Page | `RefineryReportController` | `frontend/src/pages/refinery-reports/LessComparison.jsx` |
| 201 | `refinery-reports/refiners-summary.blade.php` | 124 | Page | `RefineryReportController` | `frontend/src/pages/refinery-reports/RefinersSummary.jsx` |
| 202 | `refinery-return/index.blade.php` | 893 | Page | `RefineryBillController` | `frontend/src/pages/refinery-return/Index.jsx` |
| 203 | `regional/help.blade.php` | 39 | Page | `RegionalHelpController` | `frontend/src/pages/regional/Help.jsx` |
| 204 | `remake-issue-memo-party/index.blade.php` | 437 | Page | `RemakeIssueMemoPartyController` | `frontend/src/pages/remake-issue-memo-party/Index.jsx` |
| 205 | `remake-reports/remake-pending.blade.php` | 138 | Page | `RemakeReportController` | `frontend/src/pages/remake-reports/RemakePending.jsx` |
| 206 | `remake-reports/remake-reports.blade.php` | 223 | Page | `RemakeReportController` | `frontend/src/pages/remake-reports/RemakeReports.jsx` |
| 207 | `remake-reports/remake-returns.blade.php` | 159 | Page | `RemakeReportController` | `frontend/src/pages/remake-reports/RemakeReturns.jsx` |
| 208 | `reminders/index.blade.php` | 471 | Page | `ReminderController` | `frontend/src/pages/reminders/Index.jsx` |
| 209 | `reorder/index.blade.php` | 243 | Page | `ReorderController` | `frontend/src/pages/reorder/Index.jsx` |
| 210 | `repair-complaints/index.blade.php` | 571 | Page | `RepairComplaintsController` | `frontend/src/pages/repair-complaints/Index.jsx` |
| 211 | `repair-receipt-memo-party/index.blade.php` | 988 | Page | `RepairReceiptMemoPartyController` | `frontend/src/pages/repair-receipt-memo-party/Index.jsx` |
| 212 | `repair-return/index.blade.php` | 900 | Page | `RepairReturnController` | `frontend/src/pages/repair-return/Index.jsx` |
| 213 | `reports/ac-receivable-payable-summary.blade.php` | 475 | Page | `AcReceivablePayableSummaryController` | `frontend/src/pages/reports/AcReceivablePayableSummary.jsx` |
| 214 | `reports/ac-summary.blade.php` | 227 | Page | `AcSummaryController` | `frontend/src/pages/reports/AcSummary.jsx` |
| 215 | `reports/account-ledger.blade.php` | 603 | Page | `AccountLedgerController` | `frontend/src/pages/reports/AccountLedger.jsx` |
| 216 | `reports/all-trans-report.blade.php` | 219 | Page | `AllTransReportController` | `frontend/src/pages/reports/AllTransReport.jsx` |
| 217 | `reports/avg-rate-profit.blade.php` | 304 | Page | `AvgRateProfitController` | `frontend/src/pages/reports/AvgRateProfit.jsx` |
| 218 | `reports/bank-book.blade.php` | 214 | Page | `BankBookController` | `frontend/src/pages/reports/BankBook.jsx` |
| 219 | `reports/barcode-profit.blade.php` | 255 | Page | `BarcodeProfitReportController` | `frontend/src/pages/reports/BarcodeProfit.jsx` |
| 220 | `reports/barcode-register.blade.php` | 204 | Page | `BarcodeRegisterController` | `frontend/src/pages/reports/BarcodeRegister.jsx` |
| 221 | `reports/cash-book.blade.php` | 252 | Page | `CashBookController` | `frontend/src/pages/reports/CashBook.jsx` |
| 222 | `reports/cash-flow-report.blade.php` | 198 | Page | `CashFlowReportController` | `frontend/src/pages/reports/CashFlowReport.jsx` |
| 223 | `reports/chart-of-accounts.blade.php` | 222 | Page | `ChartOfAccountsController` | `frontend/src/pages/reports/ChartOfAccounts.jsx` |
| 224 | `reports/day-summary.blade.php` | 256 | Page | `DaySummaryController` | `frontend/src/pages/reports/DaySummary.jsx` |
| 225 | `reports/delivery-status.blade.php` | 339 | Page | `DeliveryStatusReportController` | `frontend/src/pages/reports/DeliveryStatus.jsx` |
| 226 | `reports/extra-amt-report.blade.php` | 259 | Page | `ExtraAmtReportController` | `frontend/src/pages/reports/ExtraAmtReport.jsx` |
| 227 | `reports/financial-statements.blade.php` | 267 | Page | `FinancialStatementController` | `frontend/src/pages/reports/FinancialStatements.jsx` |
| 228 | `reports/goldsmith-transactions.blade.php` | 457 | Page | `GoldsmithTransactionsController` | `frontend/src/pages/reports/GoldsmithTransactions.jsx` |
| 229 | `reports/group-account-summary.blade.php` | 221 | Page | `GroupAccountSummaryController` | `frontend/src/pages/reports/GroupAccountSummary.jsx` |
| 230 | `reports/group-ledger.blade.php` | 202 | Page | `GroupLedgerController` | `frontend/src/pages/reports/GroupLedger.jsx` |
| 231 | `reports/groupwise-expanded-ledgers-print.blade.php` | 118 | Print template | `GroupwiseExpandedListController` | `frontend/src/pages/reports/GroupwiseExpandedLedgersPrint.jsx` |
| 232 | `reports/groupwise-expanded-list.blade.php` | 214 | Page | `GroupwiseExpandedListController` | `frontend/src/pages/reports/GroupwiseExpandedList.jsx` |
| 233 | `reports/gstr-report.blade.php` | 206 | Page | `GstrReportController` | `frontend/src/pages/reports/GstrReport.jsx` |
| 234 | `reports/integrity-checking.blade.php` | 147 | Page | `IntegrityCheckingController` | `frontend/src/pages/reports/IntegrityChecking.jsx` |
| 235 | `reports/item-add-less-report.blade.php` | 258 | Page | `ItemAdjustmentController` | `frontend/src/pages/reports/ItemAddLessReport.jsx` |
| 236 | `reports/jewel-summary.blade.php` | 204 | Page | `JewelSummaryController` | `frontend/src/pages/reports/JewelSummary.jsx` |
| 237 | `reports/jewl-profit-report.blade.php` | 240 | Page | `JewlProfitReportController` | `frontend/src/pages/reports/JewlProfitReport.jsx` |
| 238 | `reports/jewl-rep-email.blade.php` | 315 | Page | `JewlRepEmailController` | `frontend/src/pages/reports/JewlRepEmail.jsx` |
| 239 | `reports/jewllery-book.blade.php` | 259 | Page | `JewlleryBookController` | `frontend/src/pages/reports/JewlleryBook.jsx` |
| 240 | `reports/journal-report.blade.php` | 156 | Page | `JournalReportController` | `frontend/src/pages/reports/JournalReport.jsx` |
| 241 | `reports/marked-list.blade.php` | 249 | Page | `MarkedListController` | `frontend/src/pages/reports/MarkedList.jsx` |
| 242 | `reports/mc-profit.blade.php` | 274 | Page | `MCProfitReportController` | `frontend/src/pages/reports/McProfit.jsx` |
| 243 | `reports/monthly-sales.blade.php` | 262 | Page | `MonthlySalesReportController` | `frontend/src/pages/reports/MonthlySales.jsx` |
| 244 | `reports/net-sales.blade.php` | 319 | Page | `NetSalesReportController` | `frontend/src/pages/reports/NetSales.jsx` |
| 245 | `reports/non-transactional-days-report.blade.php` | 148 | Page | `NonTransactionalDaysReportController` | `frontend/src/pages/reports/NonTransactionalDaysReport.jsx` |
| 246 | `reports/outstanding-tax.blade.php` | 178 | Page | `OutstandingTaxReportController` | `frontend/src/pages/reports/OutstandingTax.jsx` |
| 247 | `reports/pdc-report.blade.php` | 208 | Page | `PdcReportController` | `frontend/src/pages/reports/PdcReport.jsx` |
| 248 | `reports/point-card-points.blade.php` | 204 | Page | `PointCardPointsReportController` | `frontend/src/pages/reports/PointCardPoints.jsx` |
| 249 | `reports/purchase-book.blade.php` | 368 | Page | `PurchaseBookController` | `frontend/src/pages/reports/PurchaseBook.jsx` |
| 250 | `reports/purchase-check-list.blade.php` | 215 | Page | `PurchaseCheckListController` | `frontend/src/pages/reports/PurchaseCheckList.jsx` |
| 251 | `reports/purchase-register.blade.php` | 581 | Page | `PurchaseRegisterController` | `frontend/src/pages/reports/PurchaseRegister.jsx` |
| 252 | `reports/purchase-return-register.blade.php` | 211 | Page | `PurchaseReturnRegisterController` | `frontend/src/pages/reports/PurchaseReturnRegister.jsx` |
| 253 | `reports/receipt-payment-report.blade.php` | 227 | Print template | `ReceiptPaymentReportController` | `frontend/src/pages/reports/ReceiptPaymentReport.jsx` |
| 254 | `reports/sales-book.blade.php` | 920 | Page | `SalesBookReportController` | `frontend/src/pages/reports/SalesBook.jsx` |
| 255 | `reports/sales-check-list.blade.php` | 282 | Page | `SalesCheckListController` | `frontend/src/pages/reports/SalesCheckList.jsx` |
| 256 | `reports/sales-register.blade.php` | 750 | Page | `SalesRegisterController` | `frontend/src/pages/reports/SalesRegister.jsx` |
| 257 | `reports/sales-return-register.blade.php` | 273 | Page | `SalesReturnRegisterController` | `frontend/src/pages/reports/SalesReturnRegister.jsx` |
| 258 | `reports/salesman-category.blade.php` | 190 | Page | `SalesmanCategoryReportController` | `frontend/src/pages/reports/SalesmanCategory.jsx` |
| 259 | `reports/smith-ageing-report.blade.php` | 282 | Page | `SmithAgeingReportController` | `frontend/src/pages/reports/SmithAgeingReport.jsx` |
| 260 | `reports/smith-book.blade.php` | 185 | Page | `SmithBookController` | `frontend/src/pages/reports/SmithBook.jsx` |
| 261 | `reports/smith-fixunfix-report.blade.php` | 231 | Page | `SmithFixUnfixReportController` | `frontend/src/pages/reports/SmithFixunfixReport.jsx` |
| 262 | `reports/smith-list.blade.php` | 299 | Page | `SmithListController` | `frontend/src/pages/reports/SmithList.jsx` |
| 263 | `reports/smith-lot-report.blade.php` | 230 | Page | `SmithLotReportController` | `frontend/src/pages/reports/SmithLotReport.jsx` |
| 264 | `reports/smith-trans-summary.blade.php` | 241 | Page | `SmithTransSummaryController` | `frontend/src/pages/reports/SmithTransSummary.jsx` |
| 265 | `reports/smith-wa-analysis.blade.php` | 273 | Page | `SmithWaAnalysisController` | `frontend/src/pages/reports/SmithWaAnalysis.jsx` |
| 266 | `reports/smith-wa-summary.blade.php` | 349 | Page | `SmithWaSummaryController` | `frontend/src/pages/reports/SmithWaSummary.jsx` |
| 267 | `reports/stock-register-summary.blade.php` | 233 | Page | `StockRegisterController` | `frontend/src/pages/reports/StockRegisterSummary.jsx` |
| 268 | `reports/stock-register.blade.php` | 247 | Page | `StockRegisterController` | `frontend/src/pages/reports/StockRegister.jsx` |
| 269 | `reports/suspense-ledger.blade.php` | 251 | Page | `SuspenseLedgerController` | `frontend/src/pages/reports/SuspenseLedger.jsx` |
| 270 | `reports/tax-purchase-book.blade.php` | 424 | Page | `TaxPurchaseBookController` | `frontend/src/pages/reports/TaxPurchaseBook.jsx` |
| 271 | `reports/tds-report.blade.php` | 255 | Page | `TdsReportController` | `frontend/src/pages/reports/TdsReport.jsx` |
| 272 | `reports/term-summary.blade.php` | 238 | Page | `TermSummaryController` | `frontend/src/pages/reports/TermSummary.jsx` |
| 273 | `reports/va-check-list.blade.php` | 190 | Page | `VACheckListController` | `frontend/src/pages/reports/VaCheckList.jsx` |
| 274 | `reports/va-check-report.blade.php` | 210 | Page | `VACheckReportController` | `frontend/src/pages/reports/VaCheckReport.jsx` |
| 275 | `reports/yearly-cash-balance.blade.php` | 170 | Page | `YearlyCashBalanceController` | `frontend/src/pages/reports/YearlyCashBalance.jsx` |
| 276 | `ruff-work/index.blade.php` | 352 | Page | `RuffWorkController` | `frontend/src/pages/ruff-work/Index.jsx` |
| 277 | `sales-bill-confirmation/index.blade.php` | 410 | Page | `SalesBillConfirmationController` | `frontend/src/pages/sales-bill-confirmation/Index.jsx` |
| 278 | `sales-bill/edit-picker.blade.php` | 300 | Page | `SalesBillController` | `frontend/src/pages/sales-bill/EditPicker.jsx` |
| 279 | `sales-bill/index.blade.php` | 6650 | Page | `SalesBillController` | `frontend/src/pages/sales-bill/Index.jsx` |
| 280 | `sales-bill/print.blade.php` | 930 | Print template | `SalesBillPrintController` | `frontend/src/pages/sales-bill/Print.jsx` |
| 281 | `sales-return/index.blade.php` | 1388 | Page | `SalesReturnController` | `frontend/src/pages/sales-return/Index.jsx` |
| 282 | `sales-return/print.blade.php` | 540 | Print template | `PurchaseReturnPrintController`, `SalesReturnPrintController` | `frontend/src/pages/sales-return/Print.jsx` |
| 283 | `scale/settings.blade.php` | 290 | Page | `ScaleController` | `frontend/src/pages/scale/Settings.jsx` |
| 284 | `staff-leave-entry/index.blade.php` | 243 | Page | `StaffLeaveEntryController` | `frontend/src/pages/staff-leave-entry/Index.jsx` |
| 285 | `staff-log-update/index.blade.php` | 558 | Page | `StaffLogUpdateController` | `frontend/src/pages/staff-log-update/Index.jsx` |
| 286 | `staff-payroll/index.blade.php` | 351 | Page | `StaffPayrollController` | `frontend/src/pages/staff-payroll/Index.jsx` |
| 287 | `staff-payroll/salary-slip.blade.php` | 138 | Page | `StaffPayrollController` | `frontend/src/pages/staff-payroll/SalarySlip.jsx` |
| 288 | `staff-reports/index.blade.php` | 804 | Page | `StaffReportsController` | `frontend/src/pages/staff-reports/Index.jsx` |
| 289 | `staff-transaction/index.blade.php` | 371 | Page | `StaffTransactionController` | `frontend/src/pages/staff-transaction/Index.jsx` |
| 290 | `staff-wgt-transaction/index.blade.php` | 489 | Page | `StaffWgtTransactionController` | `frontend/src/pages/staff-wgt-transaction/Index.jsx` |
| 291 | `stock-summary-cost-wise/index.blade.php` | 196 | Page | `StockSummaryCostWiseController` | `frontend/src/pages/stock-summary-cost-wise/Index.jsx` |
| 292 | `stock-summary-rate-wise/index.blade.php` | 210 | Page | `StockSummaryRateWiseController` | `frontend/src/pages/stock-summary-rate-wise/Index.jsx` |
| 293 | `stock-suspense-entry/index.blade.php` | 397 | Page | `StockSuspenseEntryController` | `frontend/src/pages/stock-suspense-entry/Index.jsx` |
| 294 | `stock-suspense-entry/picker.blade.php` | 228 | Page | `StockSuspenseEntryController` | `frontend/src/pages/stock-suspense-entry/Picker.jsx` |
| 295 | `stock-verification/index.blade.php` | 544 | Page | `StockVerificationController` | `frontend/src/pages/stock-verification/Index.jsx` |
| 296 | `stock/item-history.blade.php` | 575 | Page | `StockPeriodLedgerController` | `frontend/src/pages/stock/ItemHistory.jsx` |
| 297 | `stock/ledger.blade.php` | 179 | Page | `StockController` | `frontend/src/pages/stock/Ledger.jsx` |
| 298 | `stock/list.blade.php` | 302 | Page | `StockController` | `frontend/src/pages/stock/List.jsx` |
| 299 | `stock/opening-stock.blade.php` | 233 | Page | `StockController` | `frontend/src/pages/stock/OpeningStock.jsx` |
| 300 | `stock/period-ledger.blade.php` | 497 | Page | `StockPeriodLedgerController` | `frontend/src/pages/stock/PeriodLedger.jsx` |
| 301 | `stocktype/index.blade.php` | 257 | Page | `StockTypeController` | `frontend/src/pages/stocktype/Index.jsx` |
| 302 | `stocktype/module-settings.blade.php` | 21 | Page | `StockTypeController` | `frontend/src/pages/stocktype/ModuleSettings.jsx` |
| 303 | `subgroups/index.blade.php` | 110 | Page | `ItemSubGroupController` | `frontend/src/pages/subgroups/Index.jsx` |
| 304 | `suppliers/duedate-report.blade.php` | 90 | Page | `SupplierReportsController` | `frontend/src/pages/suppliers/DuedateReport.jsx` |
| 305 | `suppliers/list.blade.php` | 83 | Page | `SupplierReportsController` | `frontend/src/pages/suppliers/List.jsx` |
| 306 | `tally-export/index.blade.php` | 150 | Page | `TallyExportController` | `frontend/src/pages/tally-export/Index.jsx` |
| 307 | `user-access/index.blade.php` | 1510 | Page | `UserAccessController` | `frontend/src/pages/user-access/Index.jsx` |
| 308 | `wastage-table/index.blade.php` | 351 | Page | `WastageTableController` | `frontend/src/pages/wastage-table/Index.jsx` |
| 309 | `welcome.blade.php` | 277 | Unreferenced | _—_ | `frontend/src/pages/Welcome.jsx` |
| 310 | `wgt-rcpt-pmnt/index.blade.php` | 737 | Page | `WgtRcptPmntController` | `frontend/src/pages/wgt-rcpt-pmnt/Index.jsx` |
| 311 | `wgt-rcpt-pmnt/int-posting.blade.php` | 239 | Page | `DepositorsIntPostController` | `frontend/src/pages/wgt-rcpt-pmnt/IntPosting.jsx` |
| 312 | `wgt-rcpt-pmnt/op-weight.blade.php` | 215 | Page | `PartyOpWeightController` | `frontend/src/pages/wgt-rcpt-pmnt/OpWeight.jsx` |
| 313 | `whatsapp/log.blade.php` | 146 | Page | `WhatsAppGatewayController` | `frontend/src/pages/whatsapp/Log.jsx` |
| 314 | `whatsapp/settings.blade.php` | 283 | Page | `WhatsAppGatewayController` | `frontend/src/pages/whatsapp/Settings.jsx` |
| 315 | `year-end-account-close/index.blade.php` | 78 | Page | `YearEndAccountCloseController` | `frontend/src/pages/year-end-account-close/Index.jsx` |

## Summary

| Type | Count |
|---|---|
| Page | 294 |
| Partial | 1 |
| Print template | 13 |
| Layout | 0 |
| Error page | 1 |
| Unreferenced | 6 |
| **Total** | **315** |
