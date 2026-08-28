# Route Mapping — Laravel → REST API → React

Generated from `php artisan route:list` on the current source tree.

- Total registered routes: **1075**
- Controllers referenced: **218**
- Routes already returning JSON (`api/*`): **629**
- Routes rendering Blade views: **446**

## Legend

| Column | Meaning |
|---|---|
| Laravel URI | Path registered in `routes/web.php` |
| Method | HTTP verb(s) |
| Controller@method | Handler (source of truth for business logic) |
| Target API | Endpoint exposed by `backend/routes/api.php` in the migrated system |
| React route | SPA path, or `—` for pure data endpoints |

## (closure)

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/` | GET|HEAD | `(closure)@-` | `/api/` | `/` |
| `/storage/{path}` | GET|HEAD | `(closure)@-` | `/api/storage/{path}` | `/storage/{path}` |
| `/up` | GET|HEAD | `(closure)@-` | `/api/up` | `/up` |

## AcReceivablePayableSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/ac-receivable-payable-summary` | GET|HEAD | `AcReceivablePayableSummaryController@index` | `/api/accounts/ac-receivable-payable-summary` | `/accounts/ac-receivable-payable-summary` |
| `/api/accounts/ac-receivable-payable-summary/duedate` | POST | `AcReceivablePayableSummaryController@updateDuedate` | `/api/accounts/ac-receivable-payable-summary/duedate` | — |

## AcSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/ac-summary` | GET|HEAD | `AcSummaryController@index` | `/api/ac-summary` | `/ac-summary` |
| `/api/ac-summary/data` | GET|HEAD | `AcSummaryController@data` | `/api/ac-summary/data` | — |

## AccountEditEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/edit-entry` | GET|HEAD | `AccountEditEntryController@index` | `/api/accounts/edit-entry` | `/accounts/edit-entry` |
| `/api/accounts/edit-entry` | POST | `AccountEditEntryController@api` | `/api/accounts/edit-entry` | — |

## AccountLedgerController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/ac-ledger` | GET|HEAD | `AccountLedgerController@index` | `/api/accounts/ac-ledger` | `/accounts/ac-ledger` |
| `/accounts/ac-ledger/clear-issue` | POST | `AccountLedgerController@clearLedgerIssue` | `/api/accounts/ac-ledger/clear-issue` | `/accounts/ac-ledger/clear-issue` |
| `/accounts/ac-ledger/repair-sales` | POST | `AccountLedgerController@repairSalesLedger` | `/api/accounts/ac-ledger/repair-sales` | `/accounts/ac-ledger/repair-sales` |
| `/api/accounts/ac-ledger/search-accounts` | GET|HEAD | `AccountLedgerController@searchAccounts` | `/api/accounts/ac-ledger/search-accounts` | — |
| `/api/accounts/customer-ledger` | GET|HEAD | `AccountLedgerController@customerLedgerApi` | `/api/accounts/customer-ledger` | — |

## AccountMasterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/master/account` | GET|HEAD | `AccountMasterController@account` | `/api/accounts/master/account` | `/accounts/master/account` |
| `/accounts/master/book-stock` | GET|POST|HEAD | `AccountMasterController@bookStock` | `/api/accounts/master/book-stock` | `/accounts/master/book-stock` |
| `/accounts/master/bs-heads` | GET|HEAD | `AccountMasterController@bsHeads` | `/api/accounts/master/bs-heads` | `/accounts/master/bs-heads` |
| `/accounts/master/co-party-limit` | GET|HEAD | `AccountMasterController@coPartyLimit` | `/api/accounts/master/co-party-limit` | `/accounts/master/co-party-limit` |
| `/accounts/master/groups` | GET|HEAD | `AccountMasterController@groups` | `/api/accounts/master/groups` | `/accounts/master/groups` |
| `/accounts/master/op-stock-value-set` | GET|POST|HEAD | `AccountMasterController@opStockValueSet` | `/api/accounts/master/op-stock-value-set` | `/accounts/master/op-stock-value-set` |
| `/accounts/master/positions` | GET|HEAD | `AccountMasterController@positionSettings` | `/api/accounts/master/positions` | `/accounts/master/positions` |
| `/accounts/master/sales-man` | GET|HEAD | `AccountMasterController@salesMan` | `/api/accounts/master/sales-man` | `/accounts/master/sales-man` |
| `/api/accounts/master/account` | POST | `AccountMasterController@apiAccount` | `/api/accounts/master/account` | — |
| `/api/accounts/master/bs-heads` | POST | `AccountMasterController@apiBSHeads` | `/api/accounts/master/bs-heads` | — |
| `/api/accounts/master/co-party-limit` | POST | `AccountMasterController@apiCoPartyLimit` | `/api/accounts/master/co-party-limit` | — |
| `/api/accounts/master/groups` | POST | `AccountMasterController@apiGroups` | `/api/accounts/master/groups` | — |
| `/api/accounts/master/positions` | POST | `AccountMasterController@apiPositions` | `/api/accounts/master/positions` | — |
| `/api/accounts/master/sales-man` | POST | `AccountMasterController@apiSalesMan` | `/api/accounts/master/sales-man` | — |

## AccountRestartDateController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/restart-date` | GET|HEAD | `AccountRestartDateController@index` | `/api/accounts/restart-date` | `/accounts/restart-date` |
| `/api/restart-date/load-account` | GET|HEAD | `AccountRestartDateController@loadAccount` | `/api/restart-date/load-account` | — |
| `/api/restart-date/save` | POST | `AccountRestartDateController@save` | `/api/restart-date/save` | — |
| `/api/restart-date/search-account` | GET|HEAD | `AccountRestartDateController@searchAccount` | `/api/restart-date/search-account` | — |

## AdminController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/admin/users` | GET|HEAD | `AdminController@users` | `/api/admin/users` | `/admin/users` |
| `/admin/users/add` | GET|POST|HEAD | `AdminController@addUser` | `/api/admin/users/add` | `/admin/users/add` |
| `/admin/users/{code}/delete` | POST | `AdminController@deleteUser` | `/api/admin/users/{code}/delete` | `/admin/users/{code}/delete` |
| `/admin/users/{code}/edit` | GET|POST|HEAD | `AdminController@editUser` | `/api/admin/users/{code}/edit` | `/admin/users/{code}/edit` |
| `/admin/users/{code}/history` | GET|HEAD | `AdminController@userHistory` | `/api/admin/users/{code}/history` | `/admin/users/{code}/history` |
| `/admin/users/{code}/permissions` | GET|POST|HEAD | `AdminController@userPermissions` | `/api/admin/users/{code}/permissions` | `/admin/users/{code}/permissions` |

## AdministrationController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/administration` | GET|HEAD | `AdministrationController@index` | `/api/administration` | `/administration` |
| `/administration/add-slno` | GET|HEAD | `AdministrationController@addSlno` | `/api/administration/add-slno` | `/administration/add-slno` |
| `/administration/change-docno` | GET|HEAD | `AdministrationController@changeDocNo` | `/api/administration/change-docno` | `/administration/change-docno` |
| `/administration/data-transfer` | GET|HEAD | `AdministrationController@dataTransfer` | `/api/administration/data-transfer` | `/administration/data-transfer` |
| `/administration/initialise` | GET|HEAD | `AdministrationController@initialise` | `/api/administration/initialise` | `/administration/initialise` |
| `/administration/initialise-docno` | GET|HEAD | `AdministrationController@initialiseDocNo` | `/api/administration/initialise-docno` | `/administration/initialise-docno` |
| `/administration/rearrange-docnos` | GET|HEAD | `AdministrationController@rearrangeDocNos` | `/api/administration/rearrange-docnos` | `/administration/rearrange-docnos` |
| `/administration/sql-update` | GET|HEAD | `AdministrationController@sqlUpdate` | `/api/administration/sql-update` | `/administration/sql-update` |
| `/administration/stock-update` | GET|HEAD | `AdministrationController@stockUpdate` | `/api/administration/stock-update` | `/administration/stock-update` |
| `/administration/update-log` | GET|HEAD | `AdministrationController@updateLog` | `/api/administration/update-log` | `/administration/update-log` |
| `/api/administration/add-slno` | POST | `AdministrationController@runAddSlno` | `/api/administration/add-slno` | — |
| `/api/administration/change-docno` | POST | `AdministrationController@runChangeDocNo` | `/api/administration/change-docno` | — |
| `/api/administration/data-transfer/preview` | POST | `AdministrationController@dataTransferPreview` | `/api/administration/data-transfer/preview` | — |
| `/api/administration/data-transfer/run` | POST | `AdministrationController@dataTransferRun` | `/api/administration/data-transfer/run` | — |
| `/api/administration/initialise` | POST | `AdministrationController@runInitialise` | `/api/administration/initialise` | — |
| `/api/administration/initialise-docno` | POST | `AdministrationController@runInitialiseDocNo` | `/api/administration/initialise-docno` | — |
| `/api/administration/rearrange-docnos` | POST | `AdministrationController@runRearrangeDocNos` | `/api/administration/rearrange-docnos` | — |
| `/api/administration/sql-update` | POST | `AdministrationController@runSqlUpdate` | `/api/administration/sql-update` | — |
| `/api/administration/update-log` | GET|HEAD | `AdministrationController@updateLogData` | `/api/administration/update-log` | — |
| `/api/administration/update-log/clear` | POST | `AdministrationController@clearUpdateLog` | `/api/administration/update-log/clear` | — |

## AiInsightsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/ai-insights` | GET|HEAD | `AiInsightsController@index` | `/api/ai-insights` | `/ai-insights` |
| `/api/ai/business-insights` | GET|HEAD | `AiInsightsController@businessInsights` | `/api/ai/business-insights` | — |
| `/api/ai/chatbot` | POST | `AiInsightsController@chatbot` | `/api/ai/chatbot` | — |
| `/api/ai/customer-analytics` | GET|HEAD | `AiInsightsController@customerAnalytics` | `/api/ai/customer-analytics` | — |
| `/api/ai/customer-followup` | GET|HEAD | `AiInsightsController@customerFollowup` | `/api/ai/customer-followup` | — |
| `/api/ai/fraud-alerts` | GET|HEAD | `AiInsightsController@fraudAlerts` | `/api/ai/fraud-alerts` | — |
| `/api/ai/inventory-prediction` | GET|HEAD | `AiInsightsController@inventoryPrediction` | `/api/ai/inventory-prediction` | — |
| `/api/ai/order-predictions` | GET|HEAD | `AiInsightsController@orderPredictions` | `/api/ai/order-predictions` | — |
| `/api/ai/report-assistant` | POST | `AiInsightsController@reportAssistant` | `/api/ai/report-assistant` | — |
| `/api/ai/sales-assistant` | GET|HEAD | `AiInsightsController@salesAssistant` | `/api/ai/sales-assistant` | — |
| `/api/ai/sales-cashflow-forecast` | GET|HEAD | `AiInsightsController@salesCashFlowForecast` | `/api/ai/sales-cashflow-forecast` | — |
| `/api/ai/stock-recommendations` | GET|HEAD | `AiInsightsController@stockRecommendations` | `/api/ai/stock-recommendations` | — |

## AllTransReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/all-trans-report` | GET|HEAD | `AllTransReportController@index` | `/api/accounts/all-trans-report` | `/accounts/all-trans-report` |

## AmtWgtTransferController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/amt-wgt-transfer-entry` | GET|HEAD | `AmtWgtTransferController@index` | `/api/accounts/amt-wgt-transfer-entry` | `/accounts/amt-wgt-transfer-entry` |
| `/api/amt-wgt-transfer/init` | GET|HEAD | `AmtWgtTransferController@init` | `/api/amt-wgt-transfer/init` | — |
| `/api/amt-wgt-transfer/load-party` | GET|HEAD | `AmtWgtTransferController@loadParty` | `/api/amt-wgt-transfer/load-party` | — |
| `/api/amt-wgt-transfer/save` | POST | `AmtWgtTransferController@save` | `/api/amt-wgt-transfer/save` | — |
| `/api/amt-wgt-transfer/search-party` | GET|HEAD | `AmtWgtTransferController@searchParty` | `/api/amt-wgt-transfer/search-party` | — |

## ApplicationSettingsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/application-settings/load` | GET|HEAD | `ApplicationSettingsController@load` | `/api/application-settings/load` | — |
| `/api/application-settings/remove-logo` | POST | `ApplicationSettingsController@removeLogo` | `/api/application-settings/remove-logo` | — |
| `/api/application-settings/save` | POST | `ApplicationSettingsController@save` | `/api/application-settings/save` | — |
| `/api/application-settings/upload-logo` | POST | `ApplicationSettingsController@uploadLogo` | `/api/application-settings/upload-logo` | — |
| `/application-settings` | GET|HEAD | `ApplicationSettingsController@index` | `/api/application-settings` | `/application-settings` |

## AvgRateProfitController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/reports/avg-rate-profit` | GET|HEAD | `AvgRateProfitController@index` | `/api/reports/avg-rate-profit` | `/reports/avg-rate-profit` |

## BackupController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/backup` | GET|HEAD | `BackupController@index` | `/api/backup` | `/backup` |
| `/backup/auto-settings` | POST | `BackupController@saveAutoSettings` | `/api/backup/auto-settings` | `/backup/auto-settings` |
| `/backup/delete` | POST | `BackupController@delete` | `/api/backup/delete` | `/backup/delete` |
| `/backup/download/{file}` | GET|HEAD | `BackupController@download` | `/api/backup/download/{file}` | `/backup/download/{file}` |
| `/backup/local-disk` | POST | `BackupController@runLocalDiskBackup` | `/api/backup/local-disk` | `/backup/local-disk` |
| `/backup/local-disk/browse` | POST | `BackupController@browseLocalDiskPath` | `/api/backup/local-disk/browse` | `/backup/local-disk/browse` |
| `/backup/local-disk/browser-copy` | POST | `BackupController@runBrowserLocalDiskBackup` | `/api/backup/local-disk/browser-copy` | `/backup/local-disk/browser-copy` |
| `/backup/local-disk/save-path` | POST | `BackupController@saveLocalDiskPath` | `/api/backup/local-disk/save-path` | `/backup/local-disk/save-path` |
| `/backup/run` | POST | `BackupController@runBackup` | `/api/backup/run` | `/backup/run` |

## BankBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/bank-book` | GET|HEAD | `BankBookController@index` | `/api/accounts/bank-book` | `/accounts/bank-book` |

## BarcodeEntryComparisonController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-entry-comparison` | GET|HEAD | `BarcodeEntryComparisonController@index` | `/api/barcode-entry-comparison` | `/barcode-entry-comparison` |

## BarcodeEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/barcode-entry/action` | GET|POST|HEAD | `BarcodeEntryController@action` | `/api/barcode-entry/action` | — |
| `/api/barcode-entry/delete` | POST | `BarcodeEntryController@delete` | `/api/barcode-entry/delete` | — |
| `/api/barcode-entry/get` | GET|HEAD | `BarcodeEntryController@get` | `/api/barcode-entry/get` | — |
| `/api/barcode-entry/load-document` | GET|HEAD | `BarcodeEntryController@loadDocument` | `/api/barcode-entry/load-document` | — |
| `/api/barcode-entry/load-item` | GET|HEAD | `BarcodeEntryController@loadItem` | `/api/barcode-entry/load-item` | — |
| `/api/barcode-entry/lookups` | GET|HEAD | `BarcodeEntryController@lookups` | `/api/barcode-entry/lookups` | — |
| `/api/barcode-entry/next-barcode` | GET|HEAD | `BarcodeEntryController@nextBarcode` | `/api/barcode-entry/next-barcode` | — |
| `/api/barcode-entry/next-docno` | GET|HEAD | `BarcodeEntryController@nextDocNo` | `/api/barcode-entry/next-docno` | — |
| `/api/barcode-entry/print` | POST | `BarcodeEntryController@printBarcode` | `/api/barcode-entry/print` | — |
| `/api/barcode-entry/print-pair` | POST | `BarcodeEntryController@printBarcodePair` | `/api/barcode-entry/print-pair` | — |
| `/api/barcode-entry/print-sample` | POST | `BarcodeEntryController@printSample` | `/api/barcode-entry/print-sample` | — |
| `/api/barcode-entry/save` | POST | `BarcodeEntryController@save` | `/api/barcode-entry/save` | — |
| `/api/barcode-entry/search` | GET|HEAD | `BarcodeEntryController@search` | `/api/barcode-entry/search` | — |
| `/barcode-single-entry` | GET|HEAD | `BarcodeEntryController@index` | `/api/barcode-single-entry` | `/barcode-single-entry` |

## BarcodeHistoryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-history` | GET|HEAD | `BarcodeHistoryController@index` | `/api/barcode-history` | `/barcode-history` |

## BarcodeListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-list` | GET|HEAD | `BarcodeListController@index` | `/api/barcode-list` | `/barcode-list` |

## BarcodeMultiEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/barcode-multi/delete` | POST | `BarcodeMultiEntryController@deleteBarcode` | `/api/barcode-multi/delete` | — |
| `/api/barcode-multi/load-document` | GET|HEAD | `BarcodeMultiEntryController@loadDocument` | `/api/barcode-multi/load-document` | — |
| `/api/barcode-multi/load-item` | GET|HEAD | `BarcodeMultiEntryController@loadItem` | `/api/barcode-multi/load-item` | — |
| `/api/barcode-multi/next-barcode` | GET|HEAD | `BarcodeMultiEntryController@nextBarcode` | `/api/barcode-multi/next-barcode` | — |
| `/api/barcode-multi/next-docno` | GET|HEAD | `BarcodeMultiEntryController@nextDocNo` | `/api/barcode-multi/next-docno` | — |
| `/api/barcode-multi/save` | POST | `BarcodeMultiEntryController@save` | `/api/barcode-multi/save` | — |
| `/barcode-multi-entry` | GET|HEAD | `BarcodeMultiEntryController@index` | `/api/barcode-multi-entry` | `/barcode-multi-entry` |

## BarcodeProfitReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/barcode-profit/data` | GET|HEAD | `BarcodeProfitReportController@data` | `/api/barcode-profit/data` | — |
| `/api/barcode-profit/lookups` | GET|HEAD | `BarcodeProfitReportController@lookups` | `/api/barcode-profit/lookups` | — |
| `/barcode-profit` | GET|HEAD | `BarcodeProfitReportController@index` | `/api/barcode-profit` | `/barcode-profit` |

## BarcodeRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/barcode-register/data` | GET|HEAD | `BarcodeRegisterController@data` | `/api/barcode-register/data` | — |
| `/barcode-register` | GET|HEAD | `BarcodeRegisterController@index` | `/api/barcode-register` | `/barcode-register` |

## BarcodeSamtListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-samt-list` | GET|HEAD | `BarcodeSamtListController@index` | `/api/barcode-samt-list` | `/barcode-samt-list` |

## BarcodeSettingsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-single-entry/settings` | GET|HEAD | `BarcodeSettingsController@index` | `/api/barcode-single-entry/settings` | `/barcode-single-entry/settings` |
| `/barcode-single-entry/settings/default-printer` | POST | `BarcodeSettingsController@setDefaultPrinter` | `/api/barcode-single-entry/settings/default-printer` | `/barcode-single-entry/settings/default-printer` |
| `/barcode-single-entry/settings/get` | GET|HEAD | `BarcodeSettingsController@get` | `/api/barcode-single-entry/settings/get` | `/barcode-single-entry/settings/get` |
| `/barcode-single-entry/settings/images` | GET|HEAD | `BarcodeSettingsController@images` | `/api/barcode-single-entry/settings/images` | `/barcode-single-entry/settings/images` |
| `/barcode-single-entry/settings/printers` | GET|HEAD | `BarcodeSettingsController@printers` | `/api/barcode-single-entry/settings/printers` | `/barcode-single-entry/settings/printers` |
| `/barcode-single-entry/settings/save` | POST | `BarcodeSettingsController@save` | `/api/barcode-single-entry/settings/save` | `/barcode-single-entry/settings/save` |
| `/barcode-single-entry/settings/upload-image` | POST | `BarcodeSettingsController@uploadImage` | `/api/barcode-single-entry/settings/upload-image` | `/barcode-single-entry/settings/upload-image` |

## BarcodeStockListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-stock-list` | GET|HEAD | `BarcodeStockListController@index` | `/api/barcode-stock-list` | `/barcode-stock-list` |

## BarcodeStockVerifyController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/barcode-stock-verify` | GET|HEAD | `BarcodeStockVerifyController@index` | `/api/barcode-stock-verify` | `/barcode-stock-verify` |

## BillPrefixController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/bill-prefix` | GET|HEAD | `BillPrefixController@index` | `/api/bill-prefix` | `/bill-prefix` |
| `/bill-prefix/check-delete` | POST | `BillPrefixController@checkDelete` | `/api/bill-prefix/check-delete` | `/bill-prefix/check-delete` |
| `/bill-prefix/retrieve` | POST | `BillPrefixController@retrieve` | `/api/bill-prefix/retrieve` | `/bill-prefix/retrieve` |
| `/bill-prefix/save` | POST | `BillPrefixController@save` | `/api/bill-prefix/save` | `/bill-prefix/save` |

## BranchController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/branch/delete` | POST | `BranchController@deleteBranch` | `/api/branch/delete` | — |
| `/api/branch/list` | GET|HEAD | `BranchController@list` | `/api/branch/list` | — |
| `/api/branch/save` | POST | `BranchController@saveBranch` | `/api/branch/save` | — |
| `/api/branch/transfer/receive` | POST | `BranchController@receiveTransfer` | `/api/branch/transfer/receive` | — |
| `/api/branch/transfer/report` | GET|HEAD | `BranchController@transferReport` | `/api/branch/transfer/report` | — |
| `/api/branch/transfer/save` | POST | `BranchController@saveTransfer` | `/api/branch/transfer/save` | — |
| `/branch-master` | GET|HEAD | `BranchController@index` | `/api/branch-master` | `/branch-master` |
| `/branch-transfer` | GET|HEAD | `BranchController@transfer` | `/api/branch-transfer` | `/branch-transfer` |
| `/branch-transfer-report` | GET|HEAD | `BranchController@report` | `/api/branch-transfer-report` | `/branch-transfer-report` |

## CashBalanceController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/cash-balance` | GET|HEAD | `CashBalanceController@index` | `/api/cash-balance` | `/cash-balance` |

## CashBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/cash-book` | GET|HEAD | `CashBookController@index` | `/api/accounts/cash-book` | `/accounts/cash-book` |

## CashFlowReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/cash-flow-report/data` | GET|HEAD | `CashFlowReportController@data` | `/api/cash-flow-report/data` | — |
| `/cash-flow-report` | GET|HEAD | `CashFlowReportController@index` | `/api/cash-flow-report` | `/cash-flow-report` |

## ChangeDuedateController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/change-duedate` | GET|HEAD | `ChangeDuedateController@index` | `/api/accounts/change-duedate` | `/accounts/change-duedate` |
| `/api/change-duedate/load-party` | GET|HEAD | `ChangeDuedateController@loadParty` | `/api/change-duedate/load-party` | — |
| `/api/change-duedate/save` | POST | `ChangeDuedateController@save` | `/api/change-duedate/save` | — |
| `/api/change-duedate/search-party` | GET|HEAD | `ChangeDuedateController@searchParty` | `/api/change-duedate/search-party` | — |

## ChartOfAccountsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/chart-of-accounts` | GET|HEAD | `ChartOfAccountsController@index` | `/api/accounts/chart-of-accounts` | `/accounts/chart-of-accounts` |

## CompanySelectController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/company-select` | GET|HEAD | `CompanySelectController@index` | `/api/company-select` | `/company-select` |
| `/company-select/close` | GET|HEAD | `CompanySelectController@close` | `/api/company-select/close` | `/company-select/close` |
| `/company-select/delete` | POST | `CompanySelectController@delete` | `/api/company-select/delete` | `/company-select/delete` |
| `/company-select/save` | POST | `CompanySelectController@save` | `/api/company-select/save` | `/company-select/save` |
| `/company-select/set-default` | POST | `CompanySelectController@setDefault` | `/api/company-select/set-default` | `/company-select/set-default` |
| `/company-select/switch` | POST | `CompanySelectController@switch` | `/api/company-select/switch` | `/company-select/switch` |

## CounterIssueController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/counter-issue/items` | GET|HEAD | `CounterIssueController@loadItems` | `/api/counter-issue/items` | — |
| `/api/counter-issue/lookup` | GET|HEAD | `CounterIssueController@lookupBarcode` | `/api/counter-issue/lookup` | — |
| `/api/counter-issue/refresh` | POST | `CounterIssueController@refreshCounter` | `/api/counter-issue/refresh` | — |
| `/api/counter-issue/update` | POST | `CounterIssueController@updateCounter` | `/api/counter-issue/update` | — |
| `/counter-issue` | GET|HEAD | `CounterIssueController@index` | `/api/counter-issue` | `/counter-issue` |

## CountersController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/counters` | GET|HEAD | `CountersController@index` | `/api/counters` | `/counters` |
| `/counters/delete` | POST | `CountersController@delete` | `/api/counters/delete` | `/counters/delete` |
| `/counters/save` | POST | `CountersController@save` | `/api/counters/save` | `/counters/save` |

## CountryCurrencyController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/country-currency/config` | GET|HEAD | `CountryCurrencyController@configApi` | `/api/country-currency/config` | — |
| `/api/country-currency/load` | GET|HEAD | `CountryCurrencyController@load` | `/api/country-currency/load` | — |
| `/api/country-currency/save` | POST | `CountryCurrencyController@save` | `/api/country-currency/save` | — |
| `/country-currency` | GET|HEAD | `CountryCurrencyController@index` | `/api/country-currency` | `/country-currency` |

## CustomerBillwiseRcptController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/customer-billwise-rcpt` | GET|HEAD | `CustomerBillwiseRcptController@index` | `/api/accounts/customer-billwise-rcpt` | `/accounts/customer-billwise-rcpt` |
| `/api/accounts/customer-billwise-rcpt` | POST | `CustomerBillwiseRcptController@api` | `/api/accounts/customer-billwise-rcpt` | — |

## CustomerCampaignController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/customer-campaign/recipients` | GET|HEAD | `CustomerCampaignController@recipients` | `/api/customer-campaign/recipients` | — |
| `/customer-campaign` | GET|HEAD | `CustomerCampaignController@index` | `/api/customer-campaign` | `/customer-campaign` |

## CustomerDataCheckController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/customers/data-check` | GET|HEAD | `CustomerDataCheckController@data` | `/api/customers/data-check` | — |
| `/api/customers/data-check/update` | POST | `CustomerDataCheckController@updateIssue` | `/api/customers/data-check/update` | — |
| `/customers/data-check` | GET|HEAD | `CustomerDataCheckController@index` | `/api/customers/data-check` | `/customers/data-check` |

## CustomerOpBillsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/op-bill-creation/customers` | GET|HEAD | `CustomerOpBillsController@index` | `/api/op-bill-creation/customers` | `/op-bill-creation/customers` |
| `/op-bill-creation/customers/lookup-customer` | POST | `CustomerOpBillsController@lookupCustomer` | `/api/op-bill-creation/customers/lookup-customer` | `/op-bill-creation/customers/lookup-customer` |
| `/op-bill-creation/customers/retrieve-bills` | POST | `CustomerOpBillsController@retrieveBills` | `/api/op-bill-creation/customers/retrieve-bills` | `/op-bill-creation/customers/retrieve-bills` |
| `/op-bill-creation/customers/save` | POST | `CustomerOpBillsController@save` | `/api/op-bill-creation/customers/save` | `/op-bill-creation/customers/save` |
| `/op-bill-creation/customers/search-customers` | POST | `CustomerOpBillsController@searchCustomers` | `/api/op-bill-creation/customers/search-customers` | `/op-bill-creation/customers/search-customers` |

## CustomerPopupController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/customer/popup/advanced` | GET|HEAD | `CustomerPopupController@advancedPage` | `/api/customer/popup/advanced` | `/customer/popup/advanced` |
| `/customer/popup/area` | GET|HEAD | `CustomerPopupController@areaPage` | `/api/customer/popup/area` | `/customer/popup/area` |
| `/customer/popup/area/retrieve` | POST | `CustomerPopupController@areaRetrieve` | `/api/customer/popup/area/retrieve` | `/customer/popup/area/retrieve` |
| `/customer/popup/area/save` | POST | `CustomerPopupController@areaSave` | `/api/customer/popup/area/save` | `/customer/popup/area/save` |
| `/customer/popup/pcard` | GET|HEAD | `CustomerPopupController@pcardPage` | `/api/customer/popup/pcard` | `/customer/popup/pcard` |
| `/customer/popup/pcard/retrieve` | POST | `CustomerPopupController@pcardRetrieve` | `/api/customer/popup/pcard/retrieve` | `/customer/popup/pcard/retrieve` |
| `/customer/popup/pcard/save` | POST | `CustomerPopupController@pcardSave` | `/api/customer/popup/pcard/save` | `/customer/popup/pcard/save` |
| `/customer/popup/routes` | GET|HEAD | `CustomerPopupController@routesPage` | `/api/customer/popup/routes` | `/customer/popup/routes` |
| `/customer/popup/routes/retrieve` | POST | `CustomerPopupController@routesRetrieve` | `/api/customer/popup/routes/retrieve` | `/customer/popup/routes/retrieve` |
| `/customer/popup/routes/save` | POST | `CustomerPopupController@routesSave` | `/api/customer/popup/routes/save` | `/customer/popup/routes/save` |

## CustomerReportsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/customers/bill-collection-details` | GET|HEAD | `CustomerReportsController@billCollectionData` | `/api/customers/bill-collection-details` | — |
| `/api/customers/billwise-details` | GET|HEAD | `CustomerReportsController@billwiseDetailsData` | `/api/customers/billwise-details` | — |
| `/api/customers/credit-bill-details` | GET|HEAD | `CustomerReportsController@creditBillData` | `/api/customers/credit-bill-details` | — |
| `/api/customers/duedate-report` | GET|HEAD | `CustomerReportsController@duedateData` | `/api/customers/duedate-report` | — |
| `/api/customers/list` | GET|HEAD | `CustomerReportsController@customerListData` | `/api/customers/list` | — |
| `/api/customers/party-history` | GET|HEAD | `CustomerReportsController@partyHistoryData` | `/api/customers/party-history` | — |
| `/api/customers/payment-details` | GET|HEAD | `CustomerReportsController@paymentData` | `/api/customers/payment-details` | — |
| `/api/customers/received-details` | GET|HEAD | `CustomerReportsController@receivedData` | `/api/customers/received-details` | — |
| `/api/customers/sales-summary` | GET|HEAD | `CustomerReportsController@salesSummaryData` | `/api/customers/sales-summary` | — |
| `/api/customers/summary` | GET|HEAD | `CustomerReportsController@summaryData` | `/api/customers/summary` | — |
| `/api/customers/visit-report` | GET|HEAD | `CustomerReportsController@visitReportData` | `/api/customers/visit-report` | — |
| `/customers/bill-collection-details` | GET|HEAD | `CustomerReportsController@billCollectionIndex` | `/api/customers/bill-collection-details` | `/customers/bill-collection-details` |
| `/customers/billwise-details` | GET|HEAD | `CustomerReportsController@billwiseDetailsIndex` | `/api/customers/billwise-details` | `/customers/billwise-details` |
| `/customers/credit-bill-details` | GET|HEAD | `CustomerReportsController@creditBillIndex` | `/api/customers/credit-bill-details` | `/customers/credit-bill-details` |
| `/customers/duedate-report` | GET|HEAD | `CustomerReportsController@duedateIndex` | `/api/customers/duedate-report` | `/customers/duedate-report` |
| `/customers/list` | GET|HEAD | `CustomerReportsController@customerListIndex` | `/api/customers/list` | `/customers/list` |
| `/customers/party-history` | GET|HEAD | `CustomerReportsController@partyHistoryIndex` | `/api/customers/party-history` | `/customers/party-history` |
| `/customers/payment-details` | GET|HEAD | `CustomerReportsController@paymentIndex` | `/api/customers/payment-details` | `/customers/payment-details` |
| `/customers/received-details` | GET|HEAD | `CustomerReportsController@receivedIndex` | `/api/customers/received-details` | `/customers/received-details` |
| `/customers/sales-summary` | GET|HEAD | `CustomerReportsController@salesSummaryIndex` | `/api/customers/sales-summary` | `/customers/sales-summary` |
| `/customers/summary` | GET|HEAD | `CustomerReportsController@summaryIndex` | `/api/customers/summary` | `/customers/summary` |
| `/customers/visit-report` | GET|HEAD | `CustomerReportsController@visitReportIndex` | `/api/customers/visit-report` | `/customers/visit-report` |

## DailyStatementController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/daily-statement` | GET|HEAD | `DailyStatementController@index` | `/api/accounts/daily-statement` | `/accounts/daily-statement` |
| `/api/accounts/daily-statement` | POST | `DailyStatementController@api` | `/api/accounts/daily-statement` | — |

## DayBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/daybook` | GET|HEAD | `DayBookController@index` | `/api/daybook` | `/daybook` |

## DaySummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/day-summary/data` | GET|HEAD | `DaySummaryController@data` | `/api/day-summary/data` | — |
| `/day-summary` | GET|HEAD | `DaySummaryController@index` | `/api/day-summary` | `/day-summary` |

## DebitCreditNoteController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/debit-credit-note` | GET|HEAD | `DebitCreditNoteController@index` | `/api/accounts/debit-credit-note` | `/accounts/debit-credit-note` |
| `/api/accounts/debit-credit-note` | POST | `DebitCreditNoteController@api` | `/api/accounts/debit-credit-note` | — |

## DeliveryStatusReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/delivery-status/data` | GET|HEAD | `DeliveryStatusReportController@data` | `/api/delivery-status/data` | — |
| `/api/delivery-status/lookups` | GET|HEAD | `DeliveryStatusReportController@lookups` | `/api/delivery-status/lookups` | — |
| `/api/delivery-status/update` | POST | `DeliveryStatusReportController@updateStatus` | `/api/delivery-status/update` | — |
| `/delivery-status` | GET|HEAD | `DeliveryStatusReportController@index` | `/api/delivery-status` | `/delivery-status` |

## DenominationEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/denomination-entry` | GET|HEAD | `DenominationEntryController@index` | `/api/accounts/denomination-entry` | `/accounts/denomination-entry` |
| `/api/denomination-entry/load` | GET|HEAD | `DenominationEntryController@load` | `/api/denomination-entry/load` | — |
| `/api/denomination-entry/save` | POST | `DenominationEntryController@save` | `/api/denomination-entry/save` | — |

## DenominationMasterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/denomination-master` | GET|HEAD | `DenominationMasterController@index` | `/api/denomination-master` | `/denomination-master` |
| `/denomination-master/check-ref` | POST | `DenominationMasterController@checkRef` | `/api/denomination-master/check-ref` | `/denomination-master/check-ref` |
| `/denomination-master/retrieve` | POST | `DenominationMasterController@retrieve` | `/api/denomination-master/retrieve` | `/denomination-master/retrieve` |
| `/denomination-master/save` | POST | `DenominationMasterController@save` | `/api/denomination-master/save` | `/denomination-master/save` |

## DepositReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/deposit-reports/deposit-book/data` | GET|HEAD | `DepositReportController@depositBookData` | `/api/deposit-reports/deposit-book/data` | — |
| `/api/deposit-reports/depositer-ledger/data` | GET|HEAD | `DepositReportController@depositerLedgerData` | `/api/deposit-reports/depositer-ledger/data` | — |
| `/api/deposit-reports/transactions/data` | GET|HEAD | `DepositReportController@transactionsData` | `/api/deposit-reports/transactions/data` | — |
| `/api/deposit-reports/wgt-amt-summary/data` | GET|HEAD | `DepositReportController@wgtAmtSummaryData` | `/api/deposit-reports/wgt-amt-summary/data` | — |
| `/api/deposit-reports/wgt-balance-summary/data` | GET|HEAD | `DepositReportController@wgtBalanceSummaryData` | `/api/deposit-reports/wgt-balance-summary/data` | — |
| `/deposit-reports/deposit-book` | GET|HEAD | `DepositReportController@depositBook` | `/api/deposit-reports/deposit-book` | `/deposit-reports/deposit-book` |
| `/deposit-reports/depositer-ledger` | GET|HEAD | `DepositReportController@depositerLedger` | `/api/deposit-reports/depositer-ledger` | `/deposit-reports/depositer-ledger` |
| `/deposit-reports/transactions` | GET|HEAD | `DepositReportController@transactions` | `/api/deposit-reports/transactions` | `/deposit-reports/transactions` |
| `/deposit-reports/wgt-amt-summary` | GET|HEAD | `DepositReportController@wgtAmtSummary` | `/api/deposit-reports/wgt-amt-summary` | `/deposit-reports/wgt-amt-summary` |
| `/deposit-reports/wgt-balance-summary` | GET|HEAD | `DepositReportController@wgtBalanceSummary` | `/api/deposit-reports/wgt-balance-summary` | `/deposit-reports/wgt-balance-summary` |

## DepositorsIntPostController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/depositors-int-post` | POST | `DepositorsIntPostController@api` | `/api/depositors-int-post` | — |
| `/depositors-int-post` | GET|HEAD | `DepositorsIntPostController@index` | `/api/depositors-int-post` | `/depositors-int-post` |

## DiamondPurchaseBillController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/diamond-purchase/barcode-lookup` | GET|HEAD | `DiamondPurchaseBillController@barcodeLookup` | `/api/diamond-purchase/barcode-lookup` | — |
| `/api/diamond-purchase/cancel` | POST | `DiamondPurchaseBillController@cancelBill` | `/api/diamond-purchase/cancel` | — |
| `/api/diamond-purchase/create-supplier` | POST | `DiamondPurchaseBillController@createSupplier` | `/api/diamond-purchase/create-supplier` | — |
| `/api/diamond-purchase/get` | GET|HEAD | `DiamondPurchaseBillController@get` | `/api/diamond-purchase/get` | — |
| `/api/diamond-purchase/item-lookup` | GET|HEAD | `DiamondPurchaseBillController@itemLookup` | `/api/diamond-purchase/item-lookup` | — |
| `/api/diamond-purchase/item-search` | GET|HEAD | `DiamondPurchaseBillController@itemSearch` | `/api/diamond-purchase/item-search` | — |
| `/api/diamond-purchase/next` | GET|HEAD | `DiamondPurchaseBillController@nextBill` | `/api/diamond-purchase/next` | — |
| `/api/diamond-purchase/next-barcode` | GET|HEAD | `DiamondPurchaseBillController@nextBarcode` | `/api/diamond-purchase/next-barcode` | — |
| `/api/diamond-purchase/next-number` | GET|HEAD | `DiamondPurchaseBillController@nextBillNo` | `/api/diamond-purchase/next-number` | — |
| `/api/diamond-purchase/picker-resolve` | POST | `DiamondPurchaseBillController@pickerResolve` | `/api/diamond-purchase/picker-resolve` | — |
| `/api/diamond-purchase/picker-search` | GET|HEAD | `DiamondPurchaseBillController@pickerSearch` | `/api/diamond-purchase/picker-search` | — |
| `/api/diamond-purchase/prev` | GET|HEAD | `DiamondPurchaseBillController@prevBill` | `/api/diamond-purchase/prev` | — |
| `/api/diamond-purchase/rebuild-daybook` | POST | `DiamondPurchaseBillController@rebuildAllDaybook` | `/api/diamond-purchase/rebuild-daybook` | — |
| `/api/diamond-purchase/recalc` | POST | `DiamondPurchaseBillController@recalc` | `/api/diamond-purchase/recalc` | — |
| `/api/diamond-purchase/reprint` | POST | `DiamondPurchaseBillController@reprint` | `/api/diamond-purchase/reprint` | — |
| `/api/diamond-purchase/save` | POST | `DiamondPurchaseBillController@save` | `/api/diamond-purchase/save` | — |
| `/api/diamond-purchase/search` | GET|HEAD | `DiamondPurchaseBillController@search` | `/api/diamond-purchase/search` | — |
| `/api/diamond-purchase/supplier-details` | GET|HEAD | `DiamondPurchaseBillController@supplierDetails` | `/api/diamond-purchase/supplier-details` | — |
| `/api/diamond-purchase/supplier-search` | GET|HEAD | `DiamondPurchaseBillController@supplierSearch` | `/api/diamond-purchase/supplier-search` | — |
| `/diamond-purchase/picker/{action?}` | GET|HEAD | `DiamondPurchaseBillController@picker` | `/api/diamond-purchase/picker/{action?}` | `/diamond-purchase/picker/{action?}` |
| `/diamond-purchase/{mode?}` | GET|HEAD | `DiamondPurchaseBillController@index` | `/api/diamond-purchase/{mode?}` | `/diamond-purchase/{mode?}` |

## DiamondPurchaseReturnController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/diamond-purchase-return/barcode-lookup` | GET|HEAD | `DiamondPurchaseReturnController@barcodeLookup` | `/api/diamond-purchase-return/barcode-lookup` | — |
| `/api/diamond-purchase-return/cancel` | POST | `DiamondPurchaseReturnController@cancelBill` | `/api/diamond-purchase-return/cancel` | — |
| `/api/diamond-purchase-return/get` | GET|HEAD | `DiamondPurchaseReturnController@get` | `/api/diamond-purchase-return/get` | — |
| `/api/diamond-purchase-return/item-lookup` | GET|HEAD | `DiamondPurchaseReturnController@itemLookup` | `/api/diamond-purchase-return/item-lookup` | — |
| `/api/diamond-purchase-return/item-search` | GET|HEAD | `DiamondPurchaseReturnController@itemSearch` | `/api/diamond-purchase-return/item-search` | — |
| `/api/diamond-purchase-return/next` | GET|HEAD | `DiamondPurchaseReturnController@nextBill` | `/api/diamond-purchase-return/next` | — |
| `/api/diamond-purchase-return/next-barcode` | GET|HEAD | `DiamondPurchaseReturnController@nextBarcode` | `/api/diamond-purchase-return/next-barcode` | — |
| `/api/diamond-purchase-return/next-number` | GET|HEAD | `DiamondPurchaseReturnController@nextBillNo` | `/api/diamond-purchase-return/next-number` | — |
| `/api/diamond-purchase-return/picker-resolve` | POST | `DiamondPurchaseReturnController@pickerResolve` | `/api/diamond-purchase-return/picker-resolve` | — |
| `/api/diamond-purchase-return/picker-search` | GET|HEAD | `DiamondPurchaseReturnController@pickerSearch` | `/api/diamond-purchase-return/picker-search` | — |
| `/api/diamond-purchase-return/prev` | GET|HEAD | `DiamondPurchaseReturnController@prevBill` | `/api/diamond-purchase-return/prev` | — |
| `/api/diamond-purchase-return/save` | POST | `DiamondPurchaseReturnController@save` | `/api/diamond-purchase-return/save` | — |
| `/api/diamond-purchase-return/search` | GET|HEAD | `DiamondPurchaseReturnController@search` | `/api/diamond-purchase-return/search` | — |
| `/api/diamond-purchase-return/supplier-details` | GET|HEAD | `DiamondPurchaseReturnController@supplierDetails` | `/api/diamond-purchase-return/supplier-details` | — |
| `/api/diamond-purchase-return/supplier-search` | GET|HEAD | `DiamondPurchaseReturnController@supplierSearch` | `/api/diamond-purchase-return/supplier-search` | — |
| `/diamond-purchase-return/picker/{action?}` | GET|HEAD | `DiamondPurchaseReturnController@picker` | `/api/diamond-purchase-return/picker/{action?}` | `/diamond-purchase-return/picker/{action?}` |
| `/diamond-purchase-return/{mode?}` | GET|HEAD | `DiamondPurchaseReturnController@index` | `/api/diamond-purchase-return/{mode?}` | `/diamond-purchase-return/{mode?}` |

## DiamondStoneStockController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/diamond-stone-stock` | GET|HEAD | `DiamondStoneStockController@index` | `/api/diamond-stone-stock` | `/diamond-stone-stock` |

## EInvoiceRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/e-invoice-register/cancel` | POST | `EInvoiceRegisterController@cancel` | `/api/e-invoice-register/cancel` | — |
| `/api/e-invoice-register/data` | GET|HEAD | `EInvoiceRegisterController@data` | `/api/e-invoice-register/data` | — |
| `/api/e-invoice-register/details` | GET|HEAD | `EInvoiceRegisterController@details` | `/api/e-invoice-register/details` | — |
| `/api/e-invoice-register/irn-lookup` | GET|HEAD | `EInvoiceRegisterController@lookupIrn` | `/api/e-invoice-register/irn-lookup` | — |
| `/api/e-invoice-register/reprint` | GET|HEAD | `EInvoiceRegisterController@reprint` | `/api/e-invoice-register/reprint` | — |
| `/e-invoice-pdf` | GET|HEAD | `EInvoiceRegisterController@pdf` | `/api/e-invoice-pdf` | `/e-invoice-pdf` |
| `/e-invoice-print` | GET|HEAD | `EInvoiceRegisterController@printView` | `/api/e-invoice-print` | `/e-invoice-print` |
| `/e-invoice-register` | GET|HEAD | `EInvoiceRegisterController@index` | `/api/e-invoice-register` | `/e-invoice-register` |

## ExpenseVoucherEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/expense-voucher-entry` | GET|HEAD | `ExpenseVoucherEntryController@index` | `/api/accounts/expense-voucher-entry` | `/accounts/expense-voucher-entry` |
| `/api/expense-voucher/bill-types` | GET|HEAD | `ExpenseVoucherEntryController@loadBillTypes` | `/api/expense-voucher/bill-types` | — |
| `/api/expense-voucher/defaults` | GET|HEAD | `ExpenseVoucherEntryController@defaults` | `/api/expense-voucher/defaults` | — |
| `/api/expense-voucher/get` | GET|HEAD | `ExpenseVoucherEntryController@get` | `/api/expense-voucher/get` | — |
| `/api/expense-voucher/lookup-party` | GET|HEAD | `ExpenseVoucherEntryController@lookupParty` | `/api/expense-voucher/lookup-party` | — |
| `/api/expense-voucher/next-doc` | GET|HEAD | `ExpenseVoucherEntryController@nextDoc` | `/api/expense-voucher/next-doc` | — |
| `/api/expense-voucher/save` | POST | `ExpenseVoucherEntryController@save` | `/api/expense-voucher/save` | — |
| `/api/expense-voucher/search` | GET|HEAD | `ExpenseVoucherEntryController@search` | `/api/expense-voucher/search` | — |
| `/api/expense-voucher/search-account` | GET|HEAD | `ExpenseVoucherEntryController@searchAccount` | `/api/expense-voucher/search-account` | — |
| `/api/expense-voucher/search-party` | GET|HEAD | `ExpenseVoucherEntryController@searchParty` | `/api/expense-voucher/search-party` | — |

## ExtraAmtReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/extra-amt-report/data` | GET|HEAD | `ExtraAmtReportController@data` | `/api/extra-amt-report/data` | — |
| `/extra-amt-report` | GET|HEAD | `ExtraAmtReportController@index` | `/api/extra-amt-report` | `/extra-amt-report` |

## FinancialStatementController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/reports/financial-statements` | POST | `FinancialStatementController@api` | `/api/reports/financial-statements` | — |
| `/reports/financial-statements` | GET|HEAD | `FinancialStatementController@index` | `/api/reports/financial-statements` | `/reports/financial-statements` |

## GiftTableController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/gift-table` | GET|HEAD | `GiftTableController@index` | `/api/gift-table` | `/gift-table` |
| `/gift-table/save` | POST | `GiftTableController@save` | `/api/gift-table/save` | `/gift-table/save` |

## GoldLoanController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/gold-loan/collection` | POST | `GoldLoanController@addCollection` | `/api/gold-loan/collection` | — |
| `/api/gold-loan/customer-search` | GET|HEAD | `GoldLoanController@customerSearch` | `/api/gold-loan/customer-search` | — |
| `/api/gold-loan/interest-calc` | POST | `GoldLoanController@interestCalc` | `/api/gold-loan/interest-calc` | — |
| `/api/gold-loan/report` | GET|HEAD | `GoldLoanController@reportData` | `/api/gold-loan/report` | — |
| `/api/gold-loan/save` | POST | `GoldLoanController@save` | `/api/gold-loan/save` | — |
| `/gold-loan` | GET|HEAD | `GoldLoanController@index` | `/api/gold-loan` | `/gold-loan` |
| `/gold-loan/report` | GET|HEAD | `GoldLoanController@report` | `/api/gold-loan/report` | `/gold-loan/report` |

## GoldRateStoryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/gold-rate-story/data` | GET|HEAD | `GoldRateStoryController@data` | `/api/gold-rate-story/data` | — |
| `/gold-rate-story` | GET|HEAD | `GoldRateStoryController@index` | `/api/gold-rate-story` | `/gold-rate-story` |

## GoldsmithNewWorkNoteController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/goldsmith-new-work-note/delete` | POST | `GoldsmithNewWorkNoteController@delete` | `/api/goldsmith-new-work-note/delete` | — |
| `/api/goldsmith-new-work-note/list` | GET|HEAD | `GoldsmithNewWorkNoteController@list` | `/api/goldsmith-new-work-note/list` | — |
| `/api/goldsmith-new-work-note/save` | POST | `GoldsmithNewWorkNoteController@save` | `/api/goldsmith-new-work-note/save` | — |

## GoldsmithTransactionController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/goldsmith-transactions/balance` | GET|HEAD | `GoldsmithTransactionController@balance` | `/api/goldsmith-transactions/balance` | — |
| `/api/goldsmith-transactions/barcode-info` | GET|HEAD | `GoldsmithTransactionController@barcodeInfo` | `/api/goldsmith-transactions/barcode-info` | — |
| `/api/goldsmith-transactions/client-help` | GET|HEAD | `GoldsmithTransactionController@clientHelp` | `/api/goldsmith-transactions/client-help` | — |
| `/api/goldsmith-transactions/delete` | POST | `GoldsmithTransactionController@delete` | `/api/goldsmith-transactions/delete` | — |
| `/api/goldsmith-transactions/get` | GET|HEAD | `GoldsmithTransactionController@get` | `/api/goldsmith-transactions/get` | — |
| `/api/goldsmith-transactions/interest-posting/save` | POST | `GoldsmithTransactionController@interestPostingSave` | `/api/goldsmith-transactions/interest-posting/save` | — |
| `/api/goldsmith-transactions/interest-posting/show` | GET|HEAD | `GoldsmithTransactionController@interestPostingShow` | `/api/goldsmith-transactions/interest-posting/show` | — |
| `/api/goldsmith-transactions/item-help` | GET|HEAD | `GoldsmithTransactionController@itemHelp` | `/api/goldsmith-transactions/item-help` | — |
| `/api/goldsmith-transactions/item-info` | GET|HEAD | `GoldsmithTransactionController@itemInfo` | `/api/goldsmith-transactions/item-info` | — |
| `/api/goldsmith-transactions/next` | GET|HEAD | `GoldsmithTransactionController@next` | `/api/goldsmith-transactions/next` | — |
| `/api/goldsmith-transactions/next-number` | GET|HEAD | `GoldsmithTransactionController@nextNumber` | `/api/goldsmith-transactions/next-number` | — |
| `/api/goldsmith-transactions/picker-resolve` | POST | `GoldsmithTransactionController@pickerResolve` | `/api/goldsmith-transactions/picker-resolve` | — |
| `/api/goldsmith-transactions/picker-search` | GET|HEAD | `GoldsmithTransactionController@pickerSearch` | `/api/goldsmith-transactions/picker-search` | — |
| `/api/goldsmith-transactions/prev` | GET|HEAD | `GoldsmithTransactionController@prev` | `/api/goldsmith-transactions/prev` | — |
| `/api/goldsmith-transactions/save` | POST | `GoldsmithTransactionController@save` | `/api/goldsmith-transactions/save` | — |
| `/goldsmith-transactions` | GET|HEAD | `GoldsmithTransactionController@index` | `/api/goldsmith-transactions` | `/goldsmith-transactions` |
| `/goldsmith-transactions-picker/{action?}` | GET|HEAD | `GoldsmithTransactionController@picker` | `/api/goldsmith-transactions-picker/{action?}` | `/goldsmith-transactions-picker/{action?}` |
| `/goldsmith-transactions-print` | GET|HEAD | `GoldsmithTransactionController@printView` | `/api/goldsmith-transactions-print` | `/goldsmith-transactions-print` |
| `/goldsmith-transactions/{mode}` | GET|HEAD | `GoldsmithTransactionController@index` | `/api/goldsmith-transactions/{mode}` | `/goldsmith-transactions/{mode}` |

## GoldsmithTransactionsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/goldsmith-transactions/data` | GET|HEAD | `GoldsmithTransactionsController@data` | `/api/goldsmith-transactions/data` | — |
| `/api/goldsmith-transactions/lookups` | GET|HEAD | `GoldsmithTransactionsController@lookups` | `/api/goldsmith-transactions/lookups` | — |
| `/goldsmith-transactions-report` | GET|HEAD | `GoldsmithTransactionsController@index` | `/api/goldsmith-transactions-report` | `/goldsmith-transactions-report` |

## GroupAccountSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/group-ac-summary` | GET|HEAD | `GroupAccountSummaryController@index` | `/api/accounts/group-ac-summary` | `/accounts/group-ac-summary` |

## GroupAmtAllocationController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/group-amt-allocation` | GET|HEAD | `GroupAmtAllocationController@index` | `/api/accounts/group-amt-allocation` | `/accounts/group-amt-allocation` |
| `/api/group-amt-allocation/groups` | GET|HEAD | `GroupAmtAllocationController@groups` | `/api/group-amt-allocation/groups` | — |
| `/api/group-amt-allocation/save` | POST | `GroupAmtAllocationController@save` | `/api/group-amt-allocation/save` | — |
| `/api/group-amt-allocation/search-account` | GET|HEAD | `GroupAmtAllocationController@searchAccount` | `/api/group-amt-allocation/search-account` | — |
| `/api/group-amt-allocation/set-def` | POST | `GroupAmtAllocationController@setDef` | `/api/group-amt-allocation/set-def` | — |
| `/api/group-amt-allocation/show` | GET|HEAD | `GroupAmtAllocationController@show` | `/api/group-amt-allocation/show` | — |

## GroupLedgerController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/group-ledger` | GET|HEAD | `GroupLedgerController@index` | `/api/accounts/group-ledger` | `/accounts/group-ledger` |

## GroupwiseExpandedListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/groupwise-expanded-list` | GET|HEAD | `GroupwiseExpandedListController@index` | `/api/accounts/groupwise-expanded-list` | `/accounts/groupwise-expanded-list` |

## GstrReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/gstr/data` | GET|HEAD | `GstrReportController@data` | `/api/gstr/data` | — |
| `/gstr-reports` | GET|HEAD | `GstrReportController@index` | `/api/gstr-reports` | `/gstr-reports` |

## HallmarkController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/hallmark/batches` | GET|HEAD | `HallmarkController@batches` | `/api/hallmark/batches` | — |
| `/api/hallmark/check-huid` | GET|HEAD | `HallmarkController@checkHuid` | `/api/hallmark/check-huid` | — |
| `/api/hallmark/delete` | POST | `HallmarkController@delete` | `/api/hallmark/delete` | — |
| `/api/hallmark/load` | GET|HEAD | `HallmarkController@load` | `/api/hallmark/load` | — |
| `/api/hallmark/save` | POST | `HallmarkController@save` | `/api/hallmark/save` | — |
| `/hallmark` | GET|HEAD | `HallmarkController@index` | `/api/hallmark` | `/hallmark` |

## IntegrityCheckingController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/integrity-checking/check` | GET|HEAD | `IntegrityCheckingController@check` | `/api/integrity-checking/check` | — |
| `/integrity-checking` | GET|HEAD | `IntegrityCheckingController@index` | `/api/integrity-checking` | `/integrity-checking` |

## ItemAdjustmentController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/item-add-less-report/data` | GET|HEAD | `ItemAdjustmentController@addLessReportData` | `/api/item-add-less-report/data` | — |
| `/api/item-adjustment-report/data` | GET|HEAD | `ItemAdjustmentController@reportData` | `/api/item-adjustment-report/data` | — |
| `/api/item-stock-add-less/save` | POST | `ItemAdjustmentController@saveAddLess` | `/api/item-stock-add-less/save` | — |
| `/api/item-stock-adjustment-multi/bc-summary` | GET|HEAD | `ItemAdjustmentController@bcSummary` | `/api/item-stock-adjustment-multi/bc-summary` | — |
| `/api/item-stock-adjustment-multi/save` | POST | `ItemAdjustmentController@saveMulti` | `/api/item-stock-adjustment-multi/save` | — |
| `/api/item-stock-adjustment/barcode` | GET|HEAD | `ItemAdjustmentController@barcode` | `/api/item-stock-adjustment/barcode` | — |
| `/api/item-stock-adjustment/cancel` | POST | `ItemAdjustmentController@cancelAdjustment` | `/api/item-stock-adjustment/cancel` | — |
| `/api/item-stock-adjustment/compare` | GET|HEAD | `ItemAdjustmentController@stockAdjustmentData` | `/api/item-stock-adjustment/compare` | — |
| `/api/item-stock-adjustment/compare/save` | POST | `ItemAdjustmentController@saveStockAdjustment` | `/api/item-stock-adjustment/compare/save` | — |
| `/api/item-stock-adjustment/item` | GET|HEAD | `ItemAdjustmentController@item` | `/api/item-stock-adjustment/item` | — |
| `/api/item-stock-adjustment/item-search` | GET|HEAD | `ItemAdjustmentController@itemSearch` | `/api/item-stock-adjustment/item-search` | — |
| `/api/item-stock-adjustment/list` | GET|HEAD | `ItemAdjustmentController@listAdjustments` | `/api/item-stock-adjustment/list` | — |
| `/api/item-stock-adjustment/save` | POST | `ItemAdjustmentController@save` | `/api/item-stock-adjustment/save` | — |
| `/api/item-stock-adjustment/update` | POST | `ItemAdjustmentController@updateAdjustment` | `/api/item-stock-adjustment/update` | — |
| `/item-add-less-report` | GET|HEAD | `ItemAdjustmentController@addLessReport` | `/api/item-add-less-report` | `/item-add-less-report` |
| `/item-adjustment-report` | GET|HEAD | `ItemAdjustmentController@report` | `/api/item-adjustment-report` | `/item-adjustment-report` |
| `/item-stock-add-less` | GET|HEAD | `ItemAdjustmentController@addLess` | `/api/item-stock-add-less` | `/item-stock-add-less` |
| `/item-stock-adjustment` | GET|HEAD | `ItemAdjustmentController@index` | `/api/item-stock-adjustment` | `/item-stock-adjustment` |
| `/item-stock-adjustment-compare` | GET|HEAD | `ItemAdjustmentController@stockAdjustment` | `/api/item-stock-adjustment-compare` | `/item-stock-adjustment-compare` |
| `/item-stock-adjustment-edit-cancel` | GET|HEAD | `ItemAdjustmentController@editCancel` | `/api/item-stock-adjustment-edit-cancel` | `/item-stock-adjustment-edit-cancel` |
| `/item-stock-adjustment-multi` | GET|HEAD | `ItemAdjustmentController@multi` | `/api/item-stock-adjustment-multi` | `/item-stock-adjustment-multi` |

## ItemCatalogueController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/catalogue/delete` | POST | `ItemCatalogueController@delete` | `/api/catalogue/delete` | — |
| `/api/catalogue/gallery` | GET|HEAD | `ItemCatalogueController@galleryData` | `/api/catalogue/gallery` | — |
| `/api/catalogue/set-primary` | POST | `ItemCatalogueController@setPrimary` | `/api/catalogue/set-primary` | — |
| `/api/catalogue/upload` | POST | `ItemCatalogueController@upload` | `/api/catalogue/upload` | — |
| `/catalogue` | GET|HEAD | `ItemCatalogueController@index` | `/api/catalogue` | `/catalogue` |
| `/catalogue/gallery` | GET|HEAD | `ItemCatalogueController@gallery` | `/api/catalogue/gallery` | `/catalogue/gallery` |

## ItemGroupController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/groups` | GET|HEAD | `ItemGroupController@index` | `/api/groups` | `/groups` |
| `/groups/save` | POST | `ItemGroupController@save` | `/api/groups/save` | `/groups/save` |

## ItemHelpController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/item-help` | GET|HEAD | `ItemHelpController@index` | `/api/item-help` | `/item-help` |

## ItemMasterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/item-master` | GET|HEAD | `ItemMasterController@index` | `/api/item-master` | `/item-master` |
| `/item-master/code-exists` | POST | `ItemMasterController@codeExists` | `/api/item-master/code-exists` | `/item-master/code-exists` |
| `/item-master/delete` | POST | `ItemMasterController@delete` | `/api/item-master/delete` | `/item-master/delete` |
| `/item-master/get-item` | POST | `ItemMasterController@getItem` | `/api/item-master/get-item` | `/item-master/get-item` |
| `/item-master/options` | GET|HEAD | `ItemMasterController@options` | `/api/item-master/options` | `/item-master/options` |
| `/item-master/rename-code` | POST | `ItemMasterController@renameCode` | `/api/item-master/rename-code` | `/item-master/rename-code` |
| `/item-master/save` | POST | `ItemMasterController@save` | `/api/item-master/save` | `/item-master/save` |
| `/item-master/search` | GET|HEAD | `ItemMasterController@search` | `/api/item-master/search` | `/item-master/search` |

## ItemMovementController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/item-movement/data` | GET|HEAD | `ItemMovementController@data` | `/api/item-movement/data` | — |
| `/item-movement` | GET|HEAD | `ItemMovementController@index` | `/api/item-movement` | `/item-movement` |

## ItemPurityTypeController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/purity-type` | GET|HEAD | `ItemPurityTypeController@index` | `/api/purity-type` | `/purity-type` |
| `/purity-type/check-delete` | POST | `ItemPurityTypeController@checkDelete` | `/api/purity-type/check-delete` | `/purity-type/check-delete` |
| `/purity-type/save` | POST | `ItemPurityTypeController@save` | `/api/purity-type/save` | `/purity-type/save` |

## ItemReportsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/cost-list/data` | GET|HEAD | `ItemReportsController@costListData` | `/api/cost-list/data` | — |
| `/api/item-rate-report/data` | GET|HEAD | `ItemReportsController@itemRateData` | `/api/item-rate-report/data` | — |
| `/api/item-stock-party-wgt-report/data` | GET|HEAD | `ItemReportsController@itemStockPartyWgtData` | `/api/item-stock-party-wgt-report/data` | — |
| `/api/model-transfer-report/data` | GET|HEAD | `ItemReportsController@modelTransferData` | `/api/model-transfer-report/data` | — |
| `/api/rate-history/data` | GET|HEAD | `ItemReportsController@rateHistoryData` | `/api/rate-history/data` | — |
| `/api/stone-trans-analysis/data` | GET|HEAD | `ItemReportsController@stoneTransData` | `/api/stone-trans-analysis/data` | — |
| `/api/trans-ra-report/data` | GET|HEAD | `ItemReportsController@transRaData` | `/api/trans-ra-report/data` | — |
| `/cost-list` | GET|HEAD | `ItemReportsController@costList` | `/api/cost-list` | `/cost-list` |
| `/item-rate-report` | GET|HEAD | `ItemReportsController@itemRate` | `/api/item-rate-report` | `/item-rate-report` |
| `/item-stock-party-wgt-report` | GET|HEAD | `ItemReportsController@itemStockPartyWgt` | `/api/item-stock-party-wgt-report` | `/item-stock-party-wgt-report` |
| `/model-transfer-report` | GET|HEAD | `ItemReportsController@modelTransfer` | `/api/model-transfer-report` | `/model-transfer-report` |
| `/rate-history` | GET|HEAD | `ItemReportsController@rateHistory` | `/api/rate-history` | `/rate-history` |
| `/stone-trans-analysis` | GET|HEAD | `ItemReportsController@stoneTransAnalysis` | `/api/stone-trans-analysis` | `/stone-trans-analysis` |
| `/trans-ra-report` | GET|HEAD | `ItemReportsController@transRa` | `/api/trans-ra-report` | `/trans-ra-report` |

## ItemSubGroupController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/sub-groups` | GET|HEAD | `ItemSubGroupController@index` | `/api/sub-groups` | `/sub-groups` |
| `/sub-groups/delete` | POST | `ItemSubGroupController@delete` | `/api/sub-groups/delete` | `/sub-groups/delete` |
| `/sub-groups/save` | POST | `ItemSubGroupController@save` | `/api/sub-groups/save` | `/sub-groups/save` |

## ItemTempController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/item-temp` | GET|HEAD | `ItemTempController@index` | `/api/item-temp` | `/item-temp` |
| `/item-temp/check-delete` | POST | `ItemTempController@checkDelete` | `/api/item-temp/check-delete` | `/item-temp/check-delete` |
| `/item-temp/check-duplicate` | POST | `ItemTempController@checkDuplicate` | `/api/item-temp/check-duplicate` | `/item-temp/check-duplicate` |
| `/item-temp/delete` | POST | `ItemTempController@delete` | `/api/item-temp/delete` | `/item-temp/delete` |
| `/item-temp/item-details` | POST | `ItemTempController@itemDetails` | `/api/item-temp/item-details` | `/item-temp/item-details` |
| `/item-temp/save` | POST | `ItemTempController@save` | `/api/item-temp/save` | `/item-temp/save` |

## ItemwiseProfitController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/itemwise-profit/data` | GET|HEAD | `ItemwiseProfitController@data` | `/api/itemwise-profit/data` | — |
| `/itemwise-profit` | GET|HEAD | `ItemwiseProfitController@index` | `/api/itemwise-profit` | `/itemwise-profit` |

## JewelSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/jewel-summary/data` | GET|HEAD | `JewelSummaryController@data` | `/api/jewel-summary/data` | — |
| `/jewel-summary` | GET|HEAD | `JewelSummaryController@index` | `/api/jewel-summary` | `/jewel-summary` |

## JewlProfitReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/jewl-profit-report/data` | GET|HEAD | `JewlProfitReportController@data` | `/api/jewl-profit-report/data` | — |
| `/jewl-profit-report` | GET|HEAD | `JewlProfitReportController@index` | `/api/jewl-profit-report` | `/jewl-profit-report` |

## JewlRepEmailController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/jewl-rep-email/data` | GET|HEAD | `JewlRepEmailController@data` | `/api/jewl-rep-email/data` | — |
| `/api/jewl-rep-email/lookup` | GET|HEAD | `JewlRepEmailController@lookup` | `/api/jewl-rep-email/lookup` | — |
| `/jewl-rep-email` | GET|HEAD | `JewlRepEmailController@index` | `/api/jewl-rep-email` | `/jewl-rep-email` |

## JewlleryBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/jewllery-book/data` | GET|HEAD | `JewlleryBookController@data` | `/api/jewllery-book/data` | — |
| `/api/jewllery-book/lookups` | GET|HEAD | `JewlleryBookController@lookups` | `/api/jewllery-book/lookups` | — |
| `/jewllery-book` | GET|HEAD | `JewlleryBookController@index` | `/api/jewllery-book` | `/jewllery-book` |

## JournalController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/journal` | GET|HEAD | `JournalController@index` | `/api/accounts/journal` | `/accounts/journal` |
| `/api/accounts/journal` | POST | `JournalController@api` | `/api/accounts/journal` | — |

## JournalReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/journal-report` | GET|HEAD | `JournalReportController@index` | `/api/accounts/journal-report` | `/accounts/journal-report` |

## KuriCollectionController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/kuri-collection/delete` | POST | `KuriCollectionController@delete` | `/api/kuri-collection/delete` | — |
| `/api/kuri-collection/init` | POST | `KuriCollectionController@init` | `/api/kuri-collection/init` | — |
| `/api/kuri-collection/load` | POST | `KuriCollectionController@load` | `/api/kuri-collection/load` | — |
| `/api/kuri-collection/party-lookup` | POST | `KuriCollectionController@partyLookup` | `/api/kuri-collection/party-lookup` | — |
| `/api/kuri-collection/party-search` | POST | `KuriCollectionController@partySearch` | `/api/kuri-collection/party-search` | — |
| `/api/kuri-collection/save` | POST | `KuriCollectionController@save` | `/api/kuri-collection/save` | — |
| `/kuri-collection` | GET|HEAD | `KuriCollectionController@index` | `/api/kuri-collection` | `/kuri-collection` |

## KuriDetailsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/kuri-details/delete` | POST | `KuriDetailsController@delete` | `/api/kuri-details/delete` | — |
| `/api/kuri-details/load` | POST | `KuriDetailsController@load` | `/api/kuri-details/load` | — |
| `/api/kuri-details/next-code` | POST | `KuriDetailsController@nextCode` | `/api/kuri-details/next-code` | — |
| `/api/kuri-details/save` | POST | `KuriDetailsController@save` | `/api/kuri-details/save` | — |
| `/api/kuri-details/search` | POST | `KuriDetailsController@search` | `/api/kuri-details/search` | — |
| `/kuri-details` | GET|HEAD | `KuriDetailsController@index` | `/api/kuri-details` | `/kuri-details` |

## KuriFinishController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/kuri-finish` | POST | `KuriFinishController@api` | `/api/kuri-finish` | — |
| `/kuri-finish/close-scheme` | GET|HEAD | `KuriFinishController@closeScheme` | `/api/kuri-finish/close-scheme` | `/kuri-finish/close-scheme` |
| `/kuri-finish/draw` | GET|HEAD | `KuriFinishController@draw` | `/api/kuri-finish/draw` | `/kuri-finish/draw` |
| `/kuri-finish/refund` | GET|HEAD | `KuriFinishController@refund` | `/api/kuri-finish/refund` | `/kuri-finish/refund` |

## KuriIntPostController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/kuri-int-post` | POST | `KuriIntPostController@api` | `/api/kuri-int-post` | — |
| `/kuri-int-post` | GET|HEAD | `KuriIntPostController@index` | `/api/kuri-int-post` | `/kuri-int-post` |

## KuriTypeMasterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/kuri-type-master/check-usage` | POST | `KuriTypeMasterController@checkUsage` | `/api/kuri-type-master/check-usage` | — |
| `/api/kuri-type-master/get-type` | POST | `KuriTypeMasterController@getType` | `/api/kuri-type-master/get-type` | — |
| `/api/kuri-type-master/load` | GET|HEAD | `KuriTypeMasterController@load` | `/api/kuri-type-master/load` | — |
| `/api/kuri-type-master/save` | POST | `KuriTypeMasterController@save` | `/api/kuri-type-master/save` | — |
| `/kuri-type-master` | GET|HEAD | `KuriTypeMasterController@index` | `/api/kuri-type-master` | `/kuri-type-master` |

## MCProfitReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/mc-profit/data` | GET|HEAD | `MCProfitReportController@data` | `/api/mc-profit/data` | — |
| `/api/mc-profit/lookups` | GET|HEAD | `MCProfitReportController@lookups` | `/api/mc-profit/lookups` | — |
| `/mc-profit` | GET|HEAD | `MCProfitReportController@index` | `/api/mc-profit` | `/mc-profit` |

## MCTableController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/mctable` | GET|HEAD | `MCTableController@index` | `/api/mctable` | `/mctable` |
| `/mctable/delete-all` | POST | `MCTableController@deleteAll` | `/api/mctable/delete-all` | `/mctable/delete-all` |
| `/mctable/find-mc` | POST | `MCTableController@findMCForWeight` | `/api/mctable/find-mc` | `/mctable/find-mc` |
| `/mctable/get-item` | POST | `MCTableController@getItem` | `/api/mctable/get-item` | `/mctable/get-item` |
| `/mctable/get-mctable` | POST | `MCTableController@getMCTable` | `/api/mctable/get-mctable` | `/mctable/get-mctable` |
| `/mctable/item-types` | POST | `MCTableController@getItemTypes` | `/api/mctable/item-types` | `/mctable/item-types` |
| `/mctable/items-list` | GET|HEAD | `MCTableController@getItemsList` | `/api/mctable/items-list` | `/mctable/items-list` |
| `/mctable/save` | POST | `MCTableController@save` | `/api/mctable/save` | `/mctable/save` |

## MarkedListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/marked-list/data` | GET|HEAD | `MarkedListController@data` | `/api/marked-list/data` | — |
| `/api/marked-list/lookups` | GET|HEAD | `MarkedListController@lookups` | `/api/marked-list/lookups` | — |
| `/marked-list` | GET|HEAD | `MarkedListController@index` | `/api/marked-list` | `/marked-list` |

## ModelMasterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/models` | GET|HEAD | `ModelMasterController@index` | `/api/models` | `/models` |
| `/models/check-duplicate` | POST | `ModelMasterController@checkDuplicate` | `/api/models/check-duplicate` | `/models/check-duplicate` |
| `/models/delete` | POST | `ModelMasterController@delete` | `/api/models/delete` | `/models/delete` |
| `/models/get-by-type` | POST | `ModelMasterController@getByType` | `/api/models/get-by-type` | `/models/get-by-type` |
| `/models/save` | POST | `ModelMasterController@save` | `/api/models/save` | `/models/save` |

## MonthlySalesReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/monthly-sales-report/data` | GET|HEAD | `MonthlySalesReportController@data` | `/api/monthly-sales-report/data` | — |
| `/monthly-sales-report` | GET|HEAD | `MonthlySalesReportController@index` | `/api/monthly-sales-report` | `/monthly-sales-report` |

## NativeAuthController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/login` | GET|HEAD | `NativeAuthController@showLogin` | `/api/login` | `/login` |
| `/login` | POST | `NativeAuthController@login` | `/api/login` | `/login` |
| `/logout` | GET|HEAD | `NativeAuthController@logout` | `/api/logout` | `/logout` |

## NativeCustomerController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/customer/check-idno` | GET|POST|HEAD | `NativeCustomerController@checkIdNo` | `/api/customer/check-idno` | — |
| `/api/customer/check-phone` | GET|POST|HEAD | `NativeCustomerController@checkPhone` | `/api/customer/check-phone` | — |
| `/api/customer/delete` | POST | `NativeCustomerController@delete` | `/api/customer/delete` | — |
| `/api/customer/get` | GET|HEAD | `NativeCustomerController@get` | `/api/customer/get` | — |
| `/api/customer/next-code` | GET|HEAD | `NativeCustomerController@nextCode` | `/api/customer/next-code` | — |
| `/api/customer/save` | POST | `NativeCustomerController@save` | `/api/customer/save` | — |
| `/customer` | GET|HEAD | `NativeCustomerController@index` | `/api/customer` | `/customer` |
| `/customer/add` | GET|HEAD | `NativeCustomerController@add` | `/api/customer/add` | `/customer/add` |
| `/customer/delete` | GET|HEAD | `NativeCustomerController@deletePage` | `/api/customer/delete` | `/customer/delete` |
| `/customer/edit` | GET|HEAD | `NativeCustomerController@edit` | `/api/customer/edit` | `/customer/edit` |
| `/customer/import` | POST | `NativeCustomerController@importCsv` | `/api/customer/import` | `/customer/import` |
| `/customer/picture` | GET|HEAD | `NativeCustomerController@picture` | `/api/customer/picture` | `/customer/picture` |
| `/customer/sync-list` | POST | `NativeCustomerController@syncList` | `/api/customer/sync-list` | `/customer/sync-list` |

## NativeDashboardController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/dashboard` | GET|HEAD | `NativeDashboardController@index` | `/api/dashboard` | `/dashboard` |

## NativeStatesController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/states-adding` | GET|POST|HEAD | `NativeStatesController@api` | `/api/states-adding` | — |
| `/states-adding` | GET|HEAD | `NativeStatesController@index` | `/api/states-adding` | `/states-adding` |

## NetSalesReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/net-sales/data` | GET|HEAD | `NetSalesReportController@data` | `/api/net-sales/data` | — |
| `/api/net-sales/lookups` | GET|HEAD | `NetSalesReportController@lookups` | `/api/net-sales/lookups` | — |
| `/net-sales` | GET|HEAD | `NetSalesReportController@index` | `/api/net-sales` | `/net-sales` |

## NonTransactionalDaysReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/non-transactional-days-report` | GET|HEAD | `NonTransactionalDaysReportController@index` | `/api/accounts/non-transactional-days-report` | `/accounts/non-transactional-days-report` |

## OrderAdvanceAfterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-advance-after/delete` | POST | `OrderAdvanceAfterController@delete` | `/api/order-advance-after/delete` | — |
| `/api/order-advance-after/get` | GET|HEAD | `OrderAdvanceAfterController@get` | `/api/order-advance-after/get` | — |
| `/api/order-advance-after/item-lookup` | GET|HEAD | `OrderAdvanceAfterController@itemLookup` | `/api/order-advance-after/item-lookup` | — |
| `/api/order-advance-after/item-search` | GET|HEAD | `OrderAdvanceAfterController@itemSearch` | `/api/order-advance-after/item-search` | — |
| `/api/order-advance-after/next` | GET|HEAD | `OrderAdvanceAfterController@nextBill` | `/api/order-advance-after/next` | — |
| `/api/order-advance-after/order-lookup` | GET|HEAD | `OrderAdvanceAfterController@orderLookup` | `/api/order-advance-after/order-lookup` | — |
| `/api/order-advance-after/order-search` | GET|HEAD | `OrderAdvanceAfterController@orderSearch` | `/api/order-advance-after/order-search` | — |
| `/api/order-advance-after/prev` | GET|HEAD | `OrderAdvanceAfterController@prevBill` | `/api/order-advance-after/prev` | — |
| `/api/order-advance-after/save` | POST | `OrderAdvanceAfterController@save` | `/api/order-advance-after/save` | — |
| `/api/order-advance-after/search` | GET|HEAD | `OrderAdvanceAfterController@search` | `/api/order-advance-after/search` | — |
| `/order-advance-after-receipt` | GET|HEAD | `OrderAdvanceAfterController@receipt` | `/api/order-advance-after-receipt` | `/order-advance-after-receipt` |
| `/order-advance-after/{mode?}` | GET|HEAD | `OrderAdvanceAfterController@index` | `/api/order-advance-after/{mode?}` | `/order-advance-after/{mode?}` |

## OrderAdvanceReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-advance-report` | GET|HEAD | `OrderAdvanceReportController@index` | `/api/order-advance-report` | `/order-advance-report` |

## OrderBillController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-bill/action-resolve` | POST | `OrderBillController@resolveOrderAction` | `/api/order-bill/action-resolve` | — |
| `/api/order-bill/cancel` | POST | `OrderBillController@cancelBill` | `/api/order-bill/cancel` | — |
| `/api/order-bill/customer-details` | GET|HEAD | `OrderBillController@customerDetails` | `/api/order-bill/customer-details` | — |
| `/api/order-bill/customer-search` | GET|HEAD | `OrderBillController@customerSearch` | `/api/order-bill/customer-search` | — |
| `/api/order-bill/edit-search` | GET|HEAD | `OrderBillController@searchEditOrders` | `/api/order-bill/edit-search` | — |
| `/api/order-bill/get` | GET|HEAD | `OrderBillController@get` | `/api/order-bill/get` | — |
| `/api/order-bill/item-lookup` | GET|HEAD | `OrderBillController@itemLookup` | `/api/order-bill/item-lookup` | — |
| `/api/order-bill/item-search` | GET|HEAD | `OrderBillController@itemSearch` | `/api/order-bill/item-search` | — |
| `/api/order-bill/next` | GET|HEAD | `OrderBillController@nextBill` | `/api/order-bill/next` | — |
| `/api/order-bill/next-number` | GET|HEAD | `OrderBillController@nextBillNo` | `/api/order-bill/next-number` | — |
| `/api/order-bill/prev` | GET|HEAD | `OrderBillController@prevBill` | `/api/order-bill/prev` | — |
| `/api/order-bill/recalc` | POST | `OrderBillController@recalc` | `/api/order-bill/recalc` | — |
| `/api/order-bill/save` | POST | `OrderBillController@save` | `/api/order-bill/save` | — |
| `/api/order-bill/search` | GET|HEAD | `OrderBillController@search` | `/api/order-bill/search` | — |
| `/order-bill/edit-picker` | GET|HEAD | `OrderBillController@editPicker` | `/api/order-bill/edit-picker` | `/order-bill/edit-picker` |
| `/order-bill/print` | GET|HEAD | `OrderBillController@printView` | `/api/order-bill/print` | `/order-bill/print` |
| `/order-bill/{mode?}` | GET|HEAD | `OrderBillController@index` | `/api/order-bill/{mode?}` | `/order-bill/{mode?}` |

## OrderBlockController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-block/get` | GET|HEAD | `OrderBlockController@getOrder` | `/api/order-block/get` | — |
| `/api/order-block/search` | GET|HEAD | `OrderBlockController@searchOrders` | `/api/order-block/search` | — |
| `/api/order-block/toggle` | POST | `OrderBlockController@toggleBlock` | `/api/order-block/toggle` | — |
| `/order-block` | GET|HEAD | `OrderBlockController@index` | `/api/order-block` | `/order-block` |

## OrderCancelController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-cancel/apply` | POST | `OrderCancelController@apply` | `/api/order-cancel/apply` | — |
| `/api/order-cancel/search` | GET|HEAD | `OrderCancelController@search` | `/api/order-cancel/search` | — |
| `/order-cancel` | GET|HEAD | `OrderCancelController@index` | `/api/order-cancel` | `/order-cancel` |

## OrderEnquiryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-enquiry` | GET|HEAD | `OrderEnquiryController@index` | `/api/order-enquiry` | `/order-enquiry` |

## OrderEntryReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-entry-report` | GET|HEAD | `OrderEntryReportController@index` | `/api/order-entry-report` | `/order-entry-report` |

## OrderNosListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-nos-list` | GET|HEAD | `OrderNosListController@index` | `/api/order-nos-list` | `/order-nos-list` |

## OrderPendingDetailsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-pending-details` | GET|HEAD | `OrderPendingDetailsController@index` | `/api/order-pending-details` | `/order-pending-details` |

## OrderPendingRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-pending-register` | GET|HEAD | `OrderPendingRegisterController@index` | `/api/order-pending-register` | `/order-pending-register` |

## OrderProcessController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-process-report` | GET|HEAD | `OrderProcessController@index` | `/api/order-process-report` | `/order-process-report` |

## OrderProfitAnalysisController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-profit-analysis` | GET|HEAD | `OrderProfitAnalysisController@index` | `/api/order-profit-analysis` | `/order-profit-analysis` |

## OrderRateFixController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-rate-fix/apply` | POST | `OrderRateFixController@apply` | `/api/order-rate-fix/apply` | — |
| `/api/order-rate-fix/search` | GET|HEAD | `OrderRateFixController@search` | `/api/order-rate-fix/search` | — |
| `/order-rate-fix` | GET|HEAD | `OrderRateFixController@index` | `/api/order-rate-fix` | `/order-rate-fix` |

## OrderReprintController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-reprint/resolve` | GET|HEAD | `OrderReprintController@resolve` | `/api/order-reprint/resolve` | — |
| `/api/order-reprint/search` | GET|HEAD | `OrderReprintController@search` | `/api/order-reprint/search` | — |
| `/order-reprint` | GET|HEAD | `OrderReprintController@index` | `/api/order-reprint` | `/order-reprint` |

## OrderReturnsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-returns` | GET|HEAD | `OrderReturnsController@index` | `/api/order-returns` | `/order-returns` |

## OrderSaleController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-sale/cancel` | POST | `OrderSaleController@cancelBill` | `/api/order-sale/cancel` | — |
| `/api/order-sale/customer-details` | GET|HEAD | `OrderSaleController@customerDetails` | `/api/order-sale/customer-details` | — |
| `/api/order-sale/get` | GET|HEAD | `OrderSaleController@get` | `/api/order-sale/get` | — |
| `/api/order-sale/item-lookup` | GET|HEAD | `OrderSaleController@itemLookup` | `/api/order-sale/item-lookup` | — |
| `/api/order-sale/item-search` | GET|HEAD | `OrderSaleController@itemSearch` | `/api/order-sale/item-search` | — |
| `/api/order-sale/load-order` | GET|HEAD | `OrderSaleController@loadOrder` | `/api/order-sale/load-order` | — |
| `/api/order-sale/next` | GET|HEAD | `OrderSaleController@nextBill` | `/api/order-sale/next` | — |
| `/api/order-sale/order-search` | GET|HEAD | `OrderSaleController@orderSearch` | `/api/order-sale/order-search` | — |
| `/api/order-sale/peek-billno` | GET|HEAD | `OrderSaleController@peekBillNo` | `/api/order-sale/peek-billno` | — |
| `/api/order-sale/prev` | GET|HEAD | `OrderSaleController@prevBill` | `/api/order-sale/prev` | — |
| `/api/order-sale/recalc` | POST | `OrderSaleController@recalc` | `/api/order-sale/recalc` | — |
| `/api/order-sale/save` | POST | `OrderSaleController@save` | `/api/order-sale/save` | — |
| `/api/order-sale/search` | GET|HEAD | `OrderSaleController@search` | `/api/order-sale/search` | — |
| `/order-sale/{mode?}` | GET|HEAD | `OrderSaleController@index` | `/api/order-sale/{mode?}` | `/order-sale/{mode?}` |

## OrderSampleStockController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-sample-stock` | GET|HEAD | `OrderSampleStockController@index` | `/api/order-sample-stock` | `/order-sample-stock` |

## OrderSendMailController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/order-send-mail` | GET|HEAD | `OrderSendMailController@index` | `/api/order-send-mail` | `/order-send-mail` |
| `/order-send-mail/export` | GET|HEAD | `OrderSendMailController@exportCsv` | `/api/order-send-mail/export` | `/order-send-mail/export` |

## OrderUpdateController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/order-update/delete` | POST | `OrderUpdateController@deleteOrder` | `/api/order-update/delete` | — |
| `/api/order-update/import-csv` | POST | `OrderUpdateController@importCsv` | `/api/order-update/import-csv` | — |
| `/api/order-update/list` | GET|HEAD | `OrderUpdateController@listOrders` | `/api/order-update/list` | — |
| `/api/order-update/save-import` | POST | `OrderUpdateController@saveImport` | `/api/order-update/save-import` | — |
| `/api/order-update/save-manual` | POST | `OrderUpdateController@saveManual` | `/api/order-update/save-manual` | — |
| `/order-update` | GET|HEAD | `OrderUpdateController@index` | `/api/order-update` | `/order-update` |

## OtherItemReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/other-item-reports/items-lookup` | GET|HEAD | `OtherItemReportController@itemsLookup` | `/api/other-item-reports/items-lookup` | — |
| `/api/other-item-reports/purchase-book/data` | GET|HEAD | `OtherItemReportController@purchaseBookData` | `/api/other-item-reports/purchase-book/data` | — |
| `/api/other-item-reports/purchase-register/data` | GET|HEAD | `OtherItemReportController@purchaseRegisterData` | `/api/other-item-reports/purchase-register/data` | — |
| `/api/other-item-reports/sales-book/data` | GET|HEAD | `OtherItemReportController@salesBookData` | `/api/other-item-reports/sales-book/data` | — |
| `/api/other-item-reports/sales-register/data` | GET|HEAD | `OtherItemReportController@salesRegisterData` | `/api/other-item-reports/sales-register/data` | — |
| `/api/other-item-reports/stock-ledger/data` | GET|HEAD | `OtherItemReportController@stockLedgerData` | `/api/other-item-reports/stock-ledger/data` | — |
| `/api/other-item-reports/stock-list/data` | GET|HEAD | `OtherItemReportController@stockListData` | `/api/other-item-reports/stock-list/data` | — |
| `/other-item-reports/purchase-book` | GET|HEAD | `OtherItemReportController@purchaseBook` | `/api/other-item-reports/purchase-book` | `/other-item-reports/purchase-book` |
| `/other-item-reports/purchase-register` | GET|HEAD | `OtherItemReportController@purchaseRegister` | `/api/other-item-reports/purchase-register` | `/other-item-reports/purchase-register` |
| `/other-item-reports/sales-book` | GET|HEAD | `OtherItemReportController@salesBook` | `/api/other-item-reports/sales-book` | `/other-item-reports/sales-book` |
| `/other-item-reports/sales-register` | GET|HEAD | `OtherItemReportController@salesRegister` | `/api/other-item-reports/sales-register` | `/other-item-reports/sales-register` |
| `/other-item-reports/stock-ledger` | GET|HEAD | `OtherItemReportController@stockLedger` | `/api/other-item-reports/stock-ledger` | `/other-item-reports/stock-ledger` |
| `/other-item-reports/stock-list` | GET|HEAD | `OtherItemReportController@stockList` | `/api/other-item-reports/stock-list` | `/other-item-reports/stock-list` |

## OtherItemTransController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/other-item-trans` | POST | `OtherItemTransController@api` | `/api/other-item-trans` | — |
| `/other-item-trans` | GET|HEAD | `OtherItemTransController@index` | `/api/other-item-trans` | `/other-item-trans` |
| `/other-item-trans/picker` | GET|HEAD | `OtherItemTransController@picker` | `/api/other-item-trans/picker` | `/other-item-trans/picker` |

## OtherItemsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/other-items` | GET|HEAD | `OtherItemsController@index` | `/api/other-items` | `/other-items` |
| `/other-items/add` | POST | `OtherItemsController@add` | `/api/other-items/add` | `/other-items/add` |
| `/other-items/delete` | POST | `OtherItemsController@delete` | `/api/other-items/delete` | `/other-items/delete` |
| `/other-items/edit` | POST | `OtherItemsController@edit` | `/api/other-items/edit` | `/other-items/edit` |
| `/other-items/help` | GET|HEAD | `OtherItemsController@help` | `/api/other-items/help` | `/other-items/help` |
| `/other-items/lookup` | POST | `OtherItemsController@lookup` | `/api/other-items/lookup` | `/other-items/lookup` |

## OutstandingTaxReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/outstanding-tax/data` | GET|HEAD | `OutstandingTaxReportController@data` | `/api/outstanding-tax/data` | — |
| `/outstanding-tax` | GET|HEAD | `OutstandingTaxReportController@index` | `/api/outstanding-tax` | `/outstanding-tax` |

## OwnerAppApiController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/owner/admin/branches` | GET|HEAD | `OwnerAppApiController@branchList` | `/api/owner/admin/branches` | — |
| `/api/owner/admin/branches` | POST | `OwnerAppApiController@branchCreate` | `/api/owner/admin/branches` | — |
| `/api/owner/admin/branches/test-connection` | GET|HEAD | `OwnerAppApiController@branchTestConnection` | `/api/owner/admin/branches/test-connection` | — |
| `/api/owner/admin/branches/{id}` | PUT | `OwnerAppApiController@branchUpdate` | `/api/owner/admin/branches/{id}` | — |
| `/api/owner/admin/branches/{id}` | DELETE | `OwnerAppApiController@branchDelete` | `/api/owner/admin/branches/{id}` | — |
| `/api/owner/companies` | GET|HEAD | `OwnerAppApiController@companies` | `/api/owner/companies` | — |
| `/api/owner/dashboard` | GET|HEAD | `OwnerAppApiController@dashboard` | `/api/owner/dashboard` | — |
| `/api/owner/financial-report` | GET|HEAD | `OwnerAppApiController@financialReport` | `/api/owner/financial-report` | — |
| `/api/owner/goldsmith-summary` | GET|HEAD | `OwnerAppApiController@goldsmithSummary` | `/api/owner/goldsmith-summary` | — |
| `/api/owner/item-movement` | GET|HEAD | `OwnerAppApiController@itemMovement` | `/api/owner/item-movement` | — |
| `/api/owner/log-report` | GET|HEAD | `OwnerAppApiController@logReport` | `/api/owner/log-report` | — |
| `/api/owner/login` | POST | `OwnerAppApiController@login` | `/api/owner/login` | — |
| `/api/owner/logout` | POST | `OwnerAppApiController@logout` | `/api/owner/logout` | — |
| `/api/owner/pending-advances` | GET|HEAD | `OwnerAppApiController@pendingAdvances` | `/api/owner/pending-advances` | — |
| `/api/owner/receivable-payable` | GET|HEAD | `OwnerAppApiController@receivablePayable` | `/api/owner/receivable-payable` | — |
| `/api/owner/shop-info` | GET|HEAD | `OwnerAppApiController@shopInfo` | `/api/owner/shop-info` | — |
| `/api/owner/staff-sales` | GET|HEAD | `OwnerAppApiController@staffSales` | `/api/owner/staff-sales` | — |
| `/api/owner/stock-summary` | GET|HEAD | `OwnerAppApiController@stockSummary` | `/api/owner/stock-summary` | — |
| `/api/owner/tenant` | GET|HEAD | `OwnerAppApiController@tenantInfo` | `/api/owner/tenant` | — |
| `/api/owner/term-summary` | GET|HEAD | `OwnerAppApiController@termSummary` | `/api/owner/term-summary` | — |
| `/api/owner/users` | GET|HEAD | `OwnerAppApiController@users` | `/api/owner/users` | — |

## PartyCodeMergeController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/party-code-merge` | GET|HEAD | `PartyCodeMergeController@index` | `/api/accounts/party-code-merge` | `/accounts/party-code-merge` |
| `/api/accounts/party-code-merge/merge` | POST | `PartyCodeMergeController@merge` | `/api/accounts/party-code-merge/merge` | — |
| `/api/accounts/party-code-merge/preview` | POST | `PartyCodeMergeController@preview` | `/api/accounts/party-code-merge/preview` | — |
| `/api/accounts/party-code-merge/sale-bills-link` | POST | `PartyCodeMergeController@saleBillsLink` | `/api/accounts/party-code-merge/sale-bills-link` | — |
| `/api/accounts/party-code-merge/sale-bills-preview` | POST | `PartyCodeMergeController@saleBillsPreview` | `/api/accounts/party-code-merge/sale-bills-preview` | — |

## PartyMCTableController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/partymctable` | GET|HEAD | `PartyMCTableController@index` | `/api/partymctable` | `/partymctable` |
| `/partymctable/delete-entry` | POST | `PartyMCTableController@deleteEntry` | `/api/partymctable/delete-entry` | `/partymctable/delete-entry` |
| `/partymctable/get-mctable` | POST | `PartyMCTableController@getMCTable` | `/api/partymctable/get-mctable` | `/partymctable/get-mctable` |
| `/partymctable/get-party` | POST | `PartyMCTableController@getParty` | `/api/partymctable/get-party` | `/partymctable/get-party` |
| `/partymctable/items` | GET|HEAD | `PartyMCTableController@getItems` | `/api/partymctable/items` | `/partymctable/items` |
| `/partymctable/models` | GET|HEAD | `PartyMCTableController@getModels` | `/api/partymctable/models` | `/partymctable/models` |
| `/partymctable/parties` | GET|HEAD | `PartyMCTableController@getParties` | `/api/partymctable/parties` | `/partymctable/parties` |
| `/partymctable/save` | POST | `PartyMCTableController@save` | `/api/partymctable/save` | `/partymctable/save` |

## PartyOpWeightController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/party-op-weight` | POST | `PartyOpWeightController@api` | `/api/party-op-weight` | — |
| `/party-op-weight` | GET|HEAD | `PartyOpWeightController@index` | `/api/party-op-weight` | `/party-op-weight` |

## PassbookPrintController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/passbook-print/address` | POST | `PassbookPrintController@address` | `/api/passbook-print/address` | — |
| `/api/passbook-print/build` | POST | `PassbookPrintController@build` | `/api/passbook-print/build` | — |
| `/api/passbook-print/init` | POST | `PassbookPrintController@init` | `/api/passbook-print/init` | — |
| `/api/passbook-print/party-lookup` | POST | `PassbookPrintController@partyLookup` | `/api/passbook-print/party-lookup` | — |
| `/api/passbook-print/party-search` | POST | `PassbookPrintController@partySearch` | `/api/passbook-print/party-search` | — |
| `/passbook-print` | GET|HEAD | `PassbookPrintController@index` | `/api/passbook-print` | `/passbook-print` |

## PaymentConfirmationController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/payment-confirmation` | GET|HEAD | `PaymentConfirmationController@index` | `/api/accounts/payment-confirmation` | `/accounts/payment-confirmation` |
| `/api/payment-confirmation/cancel` | POST | `PaymentConfirmationController@cancel` | `/api/payment-confirmation/cancel` | — |
| `/api/payment-confirmation/confirm` | POST | `PaymentConfirmationController@confirm` | `/api/payment-confirmation/confirm` | — |
| `/api/payment-confirmation/load` | GET|HEAD | `PaymentConfirmationController@load` | `/api/payment-confirmation/load` | — |

## PaymentController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/payment` | GET|HEAD | `PaymentController@index` | `/api/accounts/payment` | `/accounts/payment` |
| `/accounts/payment-print` | GET|HEAD | `PaymentController@print` | `/api/accounts/payment-print` | `/accounts/payment-print` |
| `/api/accounts/payment` | POST | `PaymentController@api` | `/api/accounts/payment` | — |

## PdcCollectionController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/pdc-collection` | GET|HEAD | `PdcCollectionController@index` | `/api/accounts/pdc-collection` | `/accounts/pdc-collection` |
| `/api/accounts/pdc-collection` | POST | `PdcCollectionController@api` | `/api/accounts/pdc-collection` | — |

## PdcReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/pdc-report` | GET|HEAD | `PdcReportController@index` | `/api/accounts/pdc-report` | `/accounts/pdc-report` |
| `/accounts/pdc-report/delete/{slno}` | POST | `PdcReportController@destroy` | `/api/accounts/pdc-report/delete/{slno}` | `/accounts/pdc-report/delete/{slno}` |

## PhoneBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/phone-book/contacts` | GET|HEAD | `PhoneBookController@contacts` | `/api/phone-book/contacts` | — |
| `/api/phone-book/quick-lookup` | GET|HEAD | `PhoneBookController@quickLookup` | `/api/phone-book/quick-lookup` | — |
| `/phone-book` | GET|HEAD | `PhoneBookController@index` | `/api/phone-book` | `/phone-book` |

## PointCardController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/point-card` | GET|HEAD | `PointCardController@index` | `/api/point-card` | `/point-card` |
| `/point-card/retrieve` | POST | `PointCardController@retrieve` | `/api/point-card/retrieve` | `/point-card/retrieve` |
| `/point-card/save` | POST | `PointCardController@save` | `/api/point-card/save` | `/point-card/save` |

## PointCardPointsReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/point-card-points/data` | GET|HEAD | `PointCardPointsReportController@data` | `/api/point-card-points/data` | — |
| `/api/point-card-points/lookups` | GET|HEAD | `PointCardPointsReportController@lookups` | `/api/point-card-points/lookups` | — |
| `/point-card-points` | GET|HEAD | `PointCardPointsReportController@index` | `/api/point-card-points` | `/point-card-points` |

## PurchaseBillConfirmationController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/purchase-bill-confirmation` | GET|HEAD | `PurchaseBillConfirmationController@index` | `/api/purchase-bill-confirmation` | `/purchase-bill-confirmation` |
| `/purchase-bill-confirmation/confirm` | POST | `PurchaseBillConfirmationController@confirm` | `/api/purchase-bill-confirmation/confirm` | `/purchase-bill-confirmation/confirm` |
| `/purchase-bill-confirmation/delete` | POST | `PurchaseBillConfirmationController@delete` | `/api/purchase-bill-confirmation/delete` | `/purchase-bill-confirmation/delete` |
| `/purchase-bill-confirmation/load` | GET|HEAD | `PurchaseBillConfirmationController@load` | `/api/purchase-bill-confirmation/load` | `/purchase-bill-confirmation/load` |
| `/purchase-bill-confirmation/view` | GET|HEAD | `PurchaseBillConfirmationController@view` | `/api/purchase-bill-confirmation/view` | `/purchase-bill-confirmation/view` |

## PurchaseBillController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purchase-bill/cancel` | POST | `PurchaseBillController@cancelBill` | `/api/purchase-bill/cancel` | — |
| `/api/purchase-bill/create-supplier` | POST | `PurchaseBillController@createSupplier` | `/api/purchase-bill/create-supplier` | — |
| `/api/purchase-bill/get` | GET|HEAD | `PurchaseBillController@get` | `/api/purchase-bill/get` | — |
| `/api/purchase-bill/item-lookup` | GET|HEAD | `PurchaseBillController@itemLookup` | `/api/purchase-bill/item-lookup` | — |
| `/api/purchase-bill/item-search` | GET|HEAD | `PurchaseBillController@itemSearch` | `/api/purchase-bill/item-search` | — |
| `/api/purchase-bill/next` | GET|HEAD | `PurchaseBillController@nextBill` | `/api/purchase-bill/next` | — |
| `/api/purchase-bill/next-number` | GET|HEAD | `PurchaseBillController@nextBillNo` | `/api/purchase-bill/next-number` | — |
| `/api/purchase-bill/picker-resolve` | POST | `PurchaseBillController@pickerResolve` | `/api/purchase-bill/picker-resolve` | — |
| `/api/purchase-bill/picker-search` | GET|HEAD | `PurchaseBillController@pickerSearch` | `/api/purchase-bill/picker-search` | — |
| `/api/purchase-bill/prev` | GET|HEAD | `PurchaseBillController@prevBill` | `/api/purchase-bill/prev` | — |
| `/api/purchase-bill/rebuild-daybook` | POST | `PurchaseBillController@rebuildAllDaybook` | `/api/purchase-bill/rebuild-daybook` | — |
| `/api/purchase-bill/recalc` | POST | `PurchaseBillController@recalc` | `/api/purchase-bill/recalc` | — |
| `/api/purchase-bill/reprint` | POST | `PurchaseBillController@reprint` | `/api/purchase-bill/reprint` | — |
| `/api/purchase-bill/save` | POST | `PurchaseBillController@save` | `/api/purchase-bill/save` | — |
| `/api/purchase-bill/search` | GET|HEAD | `PurchaseBillController@search` | `/api/purchase-bill/search` | — |
| `/api/purchase-bill/supplier-details` | GET|HEAD | `PurchaseBillController@supplierDetails` | `/api/purchase-bill/supplier-details` | — |
| `/api/purchase-bill/supplier-search` | GET|HEAD | `PurchaseBillController@supplierSearch` | `/api/purchase-bill/supplier-search` | — |
| `/purchase-bill/picker/{action?}` | GET|HEAD | `PurchaseBillController@picker` | `/api/purchase-bill/picker/{action?}` | `/purchase-bill/picker/{action?}` |
| `/purchase-bill/{mode?}` | GET|HEAD | `PurchaseBillController@index` | `/api/purchase-bill/{mode?}` | `/purchase-bill/{mode?}` |

## PurchaseBillPrintController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/purchase-bill-print` | GET|HEAD | `PurchaseBillPrintController@show` | `/api/purchase-bill-print` | `/purchase-bill-print` |

## PurchaseBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purchase-book/data` | GET|HEAD | `PurchaseBookController@data` | `/api/purchase-book/data` | — |
| `/api/purchase-book/lookups` | GET|HEAD | `PurchaseBookController@lookups` | `/api/purchase-book/lookups` | — |
| `/purchase-book` | GET|HEAD | `PurchaseBookController@index` | `/api/purchase-book` | `/purchase-book` |

## PurchaseCheckListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purchase-check-list/data` | GET|HEAD | `PurchaseCheckListController@data` | `/api/purchase-check-list/data` | — |
| `/purchase-check-list` | GET|HEAD | `PurchaseCheckListController@index` | `/api/purchase-check-list` | `/purchase-check-list` |

## PurchaseRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purchase-register/data` | GET|HEAD | `PurchaseRegisterController@data` | `/api/purchase-register/data` | — |
| `/api/purchase-register/lookups` | GET|HEAD | `PurchaseRegisterController@lookups` | `/api/purchase-register/lookups` | — |
| `/purchase-register` | GET|HEAD | `PurchaseRegisterController@index` | `/api/purchase-register` | `/purchase-register` |

## PurchaseReturnController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purchase-return/cancel` | POST | `PurchaseReturnController@cancelBill` | `/api/purchase-return/cancel` | — |
| `/api/purchase-return/get` | GET|HEAD | `PurchaseReturnController@get` | `/api/purchase-return/get` | — |
| `/api/purchase-return/item-lookup` | GET|HEAD | `PurchaseReturnController@itemLookup` | `/api/purchase-return/item-lookup` | — |
| `/api/purchase-return/item-search` | GET|HEAD | `PurchaseReturnController@itemSearch` | `/api/purchase-return/item-search` | — |
| `/api/purchase-return/next` | GET|HEAD | `PurchaseReturnController@nextBill` | `/api/purchase-return/next` | — |
| `/api/purchase-return/next-number` | GET|HEAD | `PurchaseReturnController@nextBillNo` | `/api/purchase-return/next-number` | — |
| `/api/purchase-return/picker-resolve` | POST | `PurchaseReturnController@pickerResolve` | `/api/purchase-return/picker-resolve` | — |
| `/api/purchase-return/picker-search` | GET|HEAD | `PurchaseReturnController@pickerSearch` | `/api/purchase-return/picker-search` | — |
| `/api/purchase-return/prev` | GET|HEAD | `PurchaseReturnController@prevBill` | `/api/purchase-return/prev` | — |
| `/api/purchase-return/recalc` | POST | `PurchaseReturnController@recalc` | `/api/purchase-return/recalc` | — |
| `/api/purchase-return/reprint` | POST | `PurchaseReturnController@reprint` | `/api/purchase-return/reprint` | — |
| `/api/purchase-return/save` | POST | `PurchaseReturnController@save` | `/api/purchase-return/save` | — |
| `/api/purchase-return/search` | GET|HEAD | `PurchaseReturnController@search` | `/api/purchase-return/search` | — |
| `/api/purchase-return/supplier-details` | GET|HEAD | `PurchaseReturnController@supplierDetails` | `/api/purchase-return/supplier-details` | — |
| `/api/purchase-return/supplier-search` | GET|HEAD | `PurchaseReturnController@supplierSearch` | `/api/purchase-return/supplier-search` | — |
| `/purchase-return/picker/{action?}` | GET|HEAD | `PurchaseReturnController@picker` | `/api/purchase-return/picker/{action?}` | `/purchase-return/picker/{action?}` |
| `/purchase-return/{mode?}` | GET|HEAD | `PurchaseReturnController@index` | `/api/purchase-return/{mode?}` | `/purchase-return/{mode?}` |

## PurchaseReturnPrintController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/purchase-return-print` | GET|HEAD | `PurchaseReturnPrintController@show` | `/api/purchase-return-print` | `/purchase-return-print` |

## PurchaseReturnRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purchase-return-register/data` | GET|HEAD | `PurchaseReturnRegisterController@data` | `/api/purchase-return-register/data` | — |
| `/purchase-return-register` | GET|HEAD | `PurchaseReturnRegisterController@index` | `/api/purchase-return-register` | `/purchase-return-register` |

## PurityCertificateController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purity-certificate` | POST | `PurityCertificateController@api` | `/api/purity-certificate` | — |
| `/purity-certificate` | GET|HEAD | `PurityCertificateController@index` | `/api/purity-certificate` | `/purity-certificate` |

## PurityTestingController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/purity-testing` | POST | `PurityTestingController@api` | `/api/purity-testing` | — |
| `/purity-testing` | GET|HEAD | `PurityTestingController@index` | `/api/purity-testing` | `/purity-testing` |
| `/purity-testing/picker` | GET|HEAD | `PurityTestingController@picker` | `/api/purity-testing/picker` | `/purity-testing/picker` |

## RateController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/rate/current` | GET|HEAD | `RateController@current` | `/api/rate/current` | — |
| `/api/rate/save` | POST | `RateController@save` | `/api/rate/save` | — |
| `/rate/history` | GET|HEAD | `RateController@history` | `/api/rate/history` | `/rate/history` |
| `/rate/update` | GET|HEAD | `RateController@index` | `/api/rate/update` | `/rate/update` |

## RateDiffAdjustmentController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/rate-diff-adjustment` | GET|HEAD | `RateDiffAdjustmentController@index` | `/api/accounts/rate-diff-adjustment` | `/accounts/rate-diff-adjustment` |
| `/api/rate-diff-adjustment/init` | GET|HEAD | `RateDiffAdjustmentController@init` | `/api/rate-diff-adjustment/init` | — |
| `/api/rate-diff-adjustment/load-bill` | GET|HEAD | `RateDiffAdjustmentController@loadBill` | `/api/rate-diff-adjustment/load-bill` | — |
| `/api/rate-diff-adjustment/load-party` | GET|HEAD | `RateDiffAdjustmentController@loadParty` | `/api/rate-diff-adjustment/load-party` | — |
| `/api/rate-diff-adjustment/save` | POST | `RateDiffAdjustmentController@save` | `/api/rate-diff-adjustment/save` | — |
| `/api/rate-diff-adjustment/search-party` | GET|HEAD | `RateDiffAdjustmentController@searchParty` | `/api/rate-diff-adjustment/search-party` | — |

## ReceiptController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/receipt` | GET|HEAD | `ReceiptController@index` | `/api/accounts/receipt` | `/accounts/receipt` |
| `/accounts/receipt-print` | GET|HEAD | `ReceiptController@print` | `/api/accounts/receipt-print` | `/accounts/receipt-print` |
| `/api/accounts/receipt` | POST | `ReceiptController@api` | `/api/accounts/receipt` | — |

## ReceiptPaymentReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/rcpt-pmnt-report` | GET|HEAD | `ReceiptPaymentReportController@index` | `/api/accounts/rcpt-pmnt-report` | `/accounts/rcpt-pmnt-report` |

## RefineryBillController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/refinery-bill/cancel` | POST | `RefineryBillController@cancelBill` | `/api/refinery-bill/cancel` | — |
| `/api/refinery-bill/get` | GET|HEAD | `RefineryBillController@get` | `/api/refinery-bill/get` | — |
| `/api/refinery-bill/item-lookup` | GET|HEAD | `RefineryBillController@itemLookup` | `/api/refinery-bill/item-lookup` | — |
| `/api/refinery-bill/item-search` | GET|HEAD | `RefineryBillController@itemSearch` | `/api/refinery-bill/item-search` | — |
| `/api/refinery-bill/next` | GET|HEAD | `RefineryBillController@nextBill` | `/api/refinery-bill/next` | — |
| `/api/refinery-bill/picker-resolve` | POST | `RefineryBillController@pickerResolve` | `/api/refinery-bill/picker-resolve` | — |
| `/api/refinery-bill/picker-search` | GET|HEAD | `RefineryBillController@pickerSearch` | `/api/refinery-bill/picker-search` | — |
| `/api/refinery-bill/prev` | GET|HEAD | `RefineryBillController@prevBill` | `/api/refinery-bill/prev` | — |
| `/api/refinery-bill/refiner-lookup` | GET|HEAD | `RefineryBillController@refinerLookup` | `/api/refinery-bill/refiner-lookup` | — |
| `/api/refinery-bill/refiner-search` | GET|HEAD | `RefineryBillController@refinerSearch` | `/api/refinery-bill/refiner-search` | — |
| `/api/refinery-bill/save` | POST | `RefineryBillController@save` | `/api/refinery-bill/save` | — |
| `/api/refinery-bill/search` | GET|HEAD | `RefineryBillController@search` | `/api/refinery-bill/search` | — |
| `/api/refinery-return/get` | GET|HEAD | `RefineryBillController@getReturn` | `/api/refinery-return/get` | — |
| `/api/refinery-return/load` | GET|HEAD | `RefineryBillController@loadForReturn` | `/api/refinery-return/load` | — |
| `/api/refinery-return/next` | GET|HEAD | `RefineryBillController@nextReturn` | `/api/refinery-return/next` | — |
| `/api/refinery-return/prev` | GET|HEAD | `RefineryBillController@prevReturn` | `/api/refinery-return/prev` | — |
| `/api/refinery-return/save` | POST | `RefineryBillController@saveReturn` | `/api/refinery-return/save` | — |
| `/api/refinery-return/search` | GET|HEAD | `RefineryBillController@searchForReturn` | `/api/refinery-return/search` | — |
| `/api/refinery-return/search-returns` | GET|HEAD | `RefineryBillController@searchReturn` | `/api/refinery-return/search-returns` | — |
| `/refinery-bill/all-in-one` | GET|HEAD | `RefineryBillController@allInOne` | `/api/refinery-bill/all-in-one` | `/refinery-bill/all-in-one` |
| `/refinery-bill/picker/{action?}` | GET|HEAD | `RefineryBillController@picker` | `/api/refinery-bill/picker/{action?}` | `/refinery-bill/picker/{action?}` |
| `/refinery-bill/{mode?}` | GET|HEAD | `RefineryBillController@index` | `/api/refinery-bill/{mode?}` | `/refinery-bill/{mode?}` |
| `/refinery-return/{mode?}` | GET|HEAD | `RefineryBillController@returnIndex` | `/api/refinery-return/{mode?}` | `/refinery-return/{mode?}` |

## RefineryReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/refinery-reports/ac-summary/data` | GET|HEAD | `RefineryReportController@acSummaryData` | `/api/refinery-reports/ac-summary/data` | — |
| `/api/refinery-reports/analysis/data` | GET|HEAD | `RefineryReportController@analysisData` | `/api/refinery-reports/analysis/data` | — |
| `/api/refinery-reports/entry-report/data` | GET|HEAD | `RefineryReportController@entryReportData` | `/api/refinery-reports/entry-report/data` | — |
| `/api/refinery-reports/less-comparison/data` | GET|HEAD | `RefineryReportController@lessComparisonData` | `/api/refinery-reports/less-comparison/data` | — |
| `/api/refinery-reports/refiners-summary/data` | GET|HEAD | `RefineryReportController@refinersSummaryData` | `/api/refinery-reports/refiners-summary/data` | — |
| `/refinery-reports/ac-summary` | GET|HEAD | `RefineryReportController@acSummary` | `/api/refinery-reports/ac-summary` | `/refinery-reports/ac-summary` |
| `/refinery-reports/analysis` | GET|HEAD | `RefineryReportController@analysis` | `/api/refinery-reports/analysis` | `/refinery-reports/analysis` |
| `/refinery-reports/entry-report` | GET|HEAD | `RefineryReportController@entryReport` | `/api/refinery-reports/entry-report` | `/refinery-reports/entry-report` |
| `/refinery-reports/less-comparison` | GET|HEAD | `RefineryReportController@lessComparison` | `/api/refinery-reports/less-comparison` | `/refinery-reports/less-comparison` |
| `/refinery-reports/refiners-summary` | GET|HEAD | `RefineryReportController@refinersSummary` | `/api/refinery-reports/refiners-summary` | `/refinery-reports/refiners-summary` |

## RegionalHelpController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/regional-help` | GET|HEAD | `RegionalHelpController@index` | `/api/regional-help` | `/regional-help` |

## RemakeIssueMemoPartyController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/remake-issue-memo-party/cancel` | POST | `RemakeIssueMemoPartyController@cancel` | `/api/remake-issue-memo-party/cancel` | — |
| `/api/remake-issue-memo-party/customer` | GET|HEAD | `RemakeIssueMemoPartyController@lookupCustomer` | `/api/remake-issue-memo-party/customer` | — |
| `/api/remake-issue-memo-party/customers` | GET|HEAD | `RemakeIssueMemoPartyController@searchCustomers` | `/api/remake-issue-memo-party/customers` | — |
| `/api/remake-issue-memo-party/get` | GET|HEAD | `RemakeIssueMemoPartyController@get` | `/api/remake-issue-memo-party/get` | — |
| `/api/remake-issue-memo-party/item` | GET|HEAD | `RemakeIssueMemoPartyController@lookupItem` | `/api/remake-issue-memo-party/item` | — |
| `/api/remake-issue-memo-party/items` | GET|HEAD | `RemakeIssueMemoPartyController@searchItems` | `/api/remake-issue-memo-party/items` | — |
| `/api/remake-issue-memo-party/nav` | GET|HEAD | `RemakeIssueMemoPartyController@navigate` | `/api/remake-issue-memo-party/nav` | — |
| `/api/remake-issue-memo-party/next` | GET|HEAD | `RemakeIssueMemoPartyController@nextDoc` | `/api/remake-issue-memo-party/next` | — |
| `/api/remake-issue-memo-party/save` | POST | `RemakeIssueMemoPartyController@save` | `/api/remake-issue-memo-party/save` | — |
| `/api/remake-issue-memo-party/search` | GET|HEAD | `RemakeIssueMemoPartyController@search` | `/api/remake-issue-memo-party/search` | — |
| `/remake-issue-memo-party/{mode?}` | GET|HEAD | `RemakeIssueMemoPartyController@index` | `/api/remake-issue-memo-party/{mode?}` | `/remake-issue-memo-party/{mode?}` |

## RemakeReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/remake-reports/remake-pending/data` | GET|HEAD | `RemakeReportController@remakePendingData` | `/api/remake-reports/remake-pending/data` | — |
| `/api/remake-reports/remake-reports/data` | GET|HEAD | `RemakeReportController@remakeReportsData` | `/api/remake-reports/remake-reports/data` | — |
| `/api/remake-reports/remake-returns/data` | GET|HEAD | `RemakeReportController@remakeReturnsData` | `/api/remake-reports/remake-returns/data` | — |
| `/remake-reports/remake-pending` | GET|HEAD | `RemakeReportController@remakePending` | `/api/remake-reports/remake-pending` | `/remake-reports/remake-pending` |
| `/remake-reports/remake-reports` | GET|HEAD | `RemakeReportController@remakeReports` | `/api/remake-reports/remake-reports` | `/remake-reports/remake-reports` |
| `/remake-reports/remake-returns` | GET|HEAD | `RemakeReportController@remakeReturns` | `/api/remake-reports/remake-returns` | `/remake-reports/remake-returns` |

## ReminderController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/reminders` | GET|HEAD | `ReminderController@list` | `/api/reminders` | — |
| `/api/reminders` | POST | `ReminderController@store` | `/api/reminders` | — |
| `/api/reminders/bills` | GET|HEAD | `ReminderController@bills` | `/api/reminders/bills` | — |
| `/api/reminders/customers` | GET|HEAD | `ReminderController@customers` | `/api/reminders/customers` | — |
| `/api/reminders/{id}` | DELETE | `ReminderController@destroy` | `/api/reminders/{id}` | — |
| `/api/reminders/{id}/toggle` | PATCH | `ReminderController@toggle` | `/api/reminders/{id}/toggle` | — |
| `/reminders` | GET|HEAD | `ReminderController@index` | `/api/reminders` | `/reminders` |

## ReorderController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/reorder` | GET|HEAD | `ReorderController@index` | `/api/reorder` | `/reorder` |
| `/reorder/delete-all` | POST | `ReorderController@deleteAll` | `/api/reorder/delete-all` | `/reorder/delete-all` |
| `/reorder/get-item` | POST | `ReorderController@getItem` | `/api/reorder/get-item` | `/reorder/get-item` |
| `/reorder/save` | POST | `ReorderController@save` | `/api/reorder/save` | `/reorder/save` |
| `/reorder/search-items` | GET|HEAD | `ReorderController@searchItems` | `/api/reorder/search-items` | `/reorder/search-items` |

## RepairComplaintsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/repair-complaints` | GET|HEAD | `RepairComplaintsController@index` | `/api/repair-complaints` | `/repair-complaints` |
| `/repair-complaints/help-list` | POST | `RepairComplaintsController@helpList` | `/api/repair-complaints/help-list` | `/repair-complaints/help-list` |
| `/repair-complaints/lookup-item` | POST | `RepairComplaintsController@lookupItem` | `/api/repair-complaints/lookup-item` | `/repair-complaints/lookup-item` |
| `/repair-complaints/retrieve` | POST | `RepairComplaintsController@retrieve` | `/api/repair-complaints/retrieve` | `/repair-complaints/retrieve` |
| `/repair-complaints/save` | POST | `RepairComplaintsController@save` | `/api/repair-complaints/save` | `/repair-complaints/save` |

## RepairReceiptMemoPartyController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/remake-rcpt-memo-to-party/cancel` | POST | `RepairReceiptMemoPartyController@cancel` | `/api/remake-rcpt-memo-to-party/cancel` | — |
| `/api/remake-rcpt-memo-to-party/cash-banks` | GET|HEAD | `RepairReceiptMemoPartyController@cashBanks` | `/api/remake-rcpt-memo-to-party/cash-banks` | — |
| `/api/remake-rcpt-memo-to-party/customer` | GET|HEAD | `RepairReceiptMemoPartyController@lookupCustomer` | `/api/remake-rcpt-memo-to-party/customer` | — |
| `/api/remake-rcpt-memo-to-party/customers` | GET|HEAD | `RepairReceiptMemoPartyController@searchCustomers` | `/api/remake-rcpt-memo-to-party/customers` | — |
| `/api/remake-rcpt-memo-to-party/get` | GET|HEAD | `RepairReceiptMemoPartyController@get` | `/api/remake-rcpt-memo-to-party/get` | — |
| `/api/remake-rcpt-memo-to-party/item` | GET|HEAD | `RepairReceiptMemoPartyController@lookupItem` | `/api/remake-rcpt-memo-to-party/item` | — |
| `/api/remake-rcpt-memo-to-party/items` | GET|HEAD | `RepairReceiptMemoPartyController@searchItems` | `/api/remake-rcpt-memo-to-party/items` | — |
| `/api/remake-rcpt-memo-to-party/load-issue` | GET|HEAD | `RepairReceiptMemoPartyController@loadIssueBill` | `/api/remake-rcpt-memo-to-party/load-issue` | — |
| `/api/remake-rcpt-memo-to-party/nav` | GET|HEAD | `RepairReceiptMemoPartyController@navigate` | `/api/remake-rcpt-memo-to-party/nav` | — |
| `/api/remake-rcpt-memo-to-party/next` | GET|HEAD | `RepairReceiptMemoPartyController@nextDoc` | `/api/remake-rcpt-memo-to-party/next` | — |
| `/api/remake-rcpt-memo-to-party/save` | POST | `RepairReceiptMemoPartyController@save` | `/api/remake-rcpt-memo-to-party/save` | — |
| `/api/remake-rcpt-memo-to-party/search` | GET|HEAD | `RepairReceiptMemoPartyController@search` | `/api/remake-rcpt-memo-to-party/search` | — |
| `/remake-rcpt-memo-to-party/{mode?}` | GET|HEAD | `RepairReceiptMemoPartyController@index` | `/api/remake-rcpt-memo-to-party/{mode?}` | `/remake-rcpt-memo-to-party/{mode?}` |

## RepairReturnController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/repair-return/cancel` | POST | `RepairReturnController@cancel` | `/api/repair-return/cancel` | — |
| `/api/repair-return/customer` | GET|HEAD | `RepairReturnController@lookupCustomer` | `/api/repair-return/customer` | — |
| `/api/repair-return/get` | GET|HEAD | `RepairReturnController@get` | `/api/repair-return/get` | — |
| `/api/repair-return/load-receipt` | GET|HEAD | `RepairReturnController@loadReceipt` | `/api/repair-return/load-receipt` | — |
| `/api/repair-return/navigate` | GET|HEAD | `RepairReturnController@navigate` | `/api/repair-return/navigate` | — |
| `/api/repair-return/next` | GET|HEAD | `RepairReturnController@nextDoc` | `/api/repair-return/next` | — |
| `/api/repair-return/picker-resolve` | POST | `RepairReturnController@pickerResolve` | `/api/repair-return/picker-resolve` | — |
| `/api/repair-return/picker-search` | GET|HEAD | `RepairReturnController@pickerSearch` | `/api/repair-return/picker-search` | — |
| `/api/repair-return/save` | POST | `RepairReturnController@save` | `/api/repair-return/save` | — |
| `/api/repair-return/search` | GET|HEAD | `RepairReturnController@search` | `/api/repair-return/search` | — |
| `/api/repair-return/search-receipts` | GET|HEAD | `RepairReturnController@searchReceipts` | `/api/repair-return/search-receipts` | — |
| `/repair-return/picker/{action?}` | GET|HEAD | `RepairReturnController@picker` | `/api/repair-return/picker/{action?}` | `/repair-return/picker/{action?}` |
| `/repair-return/{mode?}` | GET|HEAD | `RepairReturnController@index` | `/api/repair-return/{mode?}` | `/repair-return/{mode?}` |

## RuffWorkController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/ruff-work` | POST | `RuffWorkController@api` | `/api/ruff-work` | — |
| `/ruff-work` | GET|HEAD | `RuffWorkController@index` | `/api/ruff-work` | `/ruff-work` |

## SaasTenantAdminController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/goldplus-admin` | GET|HEAD | `SaasTenantAdminController@index` | `/api/goldplus-admin` | `/goldplus-admin` |
| `/goldplus-admin/tenants` | POST | `SaasTenantAdminController@save` | `/api/goldplus-admin/tenants` | `/goldplus-admin/tenants` |
| `/goldplus-admin/tenants/{id}/delete` | POST | `SaasTenantAdminController@delete` | `/api/goldplus-admin/tenants/{id}/delete` | `/goldplus-admin/tenants/{id}/delete` |
| `/goldplus-admin/unlock` | POST | `SaasTenantAdminController@unlock` | `/api/goldplus-admin/unlock` | `/goldplus-admin/unlock` |

## SalesBillConfirmationController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/sales-bill-confirmation` | GET|HEAD | `SalesBillConfirmationController@index` | `/api/sales-bill-confirmation` | `/sales-bill-confirmation` |
| `/sales-bill-confirmation/confirm` | POST | `SalesBillConfirmationController@confirm` | `/api/sales-bill-confirmation/confirm` | `/sales-bill-confirmation/confirm` |
| `/sales-bill-confirmation/delete` | POST | `SalesBillConfirmationController@delete` | `/api/sales-bill-confirmation/delete` | `/sales-bill-confirmation/delete` |
| `/sales-bill-confirmation/load` | GET|HEAD | `SalesBillConfirmationController@load` | `/api/sales-bill-confirmation/load` | `/sales-bill-confirmation/load` |
| `/sales-bill-confirmation/view` | GET|HEAD | `SalesBillConfirmationController@view` | `/api/sales-bill-confirmation/view` | `/sales-bill-confirmation/view` |

## SalesBillController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-bill/action-resolve` | POST | `SalesBillController@resolveBillAction` | `/api/sales-bill/action-resolve` | — |
| `/api/sales-bill/cancel` | POST | `SalesBillController@cancelBill` | `/api/sales-bill/cancel` | — |
| `/api/sales-bill/check-bill-no` | GET|HEAD | `SalesBillController@checkBillNo` | `/api/sales-bill/check-bill-no` | — |
| `/api/sales-bill/confirm` | POST | `SalesBillController@confirmBill` | `/api/sales-bill/confirm` | — |
| `/api/sales-bill/customer-by-mobile` | GET|HEAD | `SalesBillController@customerByMobile` | `/api/sales-bill/customer-by-mobile` | — |
| `/api/sales-bill/customer-details` | GET|HEAD | `SalesBillController@customerDetails` | `/api/sales-bill/customer-details` | — |
| `/api/sales-bill/customer-search` | GET|HEAD | `SalesBillController@customerSearch` | `/api/sales-bill/customer-search` | — |
| `/api/sales-bill/edit-resolve` | POST | `SalesBillController@resolveEditBill` | `/api/sales-bill/edit-resolve` | — |
| `/api/sales-bill/edit-search` | GET|HEAD | `SalesBillController@searchEditBills` | `/api/sales-bill/edit-search` | — |
| `/api/sales-bill/einvoice` | POST | `SalesBillController@generateEInvoice` | `/api/sales-bill/einvoice` | — |
| `/api/sales-bill/ewaybill` | POST | `SalesBillController@generateEWayBill` | `/api/sales-bill/ewaybill` | — |
| `/api/sales-bill/get` | GET|HEAD | `SalesBillController@get` | `/api/sales-bill/get` | — |
| `/api/sales-bill/item-lookup` | GET|HEAD | `SalesBillController@itemLookup` | `/api/sales-bill/item-lookup` | — |
| `/api/sales-bill/next` | GET|HEAD | `SalesBillController@nextBill` | `/api/sales-bill/next` | — |
| `/api/sales-bill/next-number` | GET|HEAD | `SalesBillController@nextBillNo` | `/api/sales-bill/next-number` | — |
| `/api/sales-bill/prev` | GET|HEAD | `SalesBillController@prevBill` | `/api/sales-bill/prev` | — |
| `/api/sales-bill/quotation-list` | GET|HEAD | `SalesBillController@quotationList` | `/api/sales-bill/quotation-list` | — |
| `/api/sales-bill/recalc` | POST | `SalesBillController@recalc` | `/api/sales-bill/recalc` | — |
| `/api/sales-bill/reprint` | POST | `SalesBillController@reprint` | `/api/sales-bill/reprint` | — |
| `/api/sales-bill/save` | POST | `SalesBillController@save` | `/api/sales-bill/save` | — |
| `/api/sales-bill/search` | GET|HEAD | `SalesBillController@search` | `/api/sales-bill/search` | — |
| `/sales-bill/cancel-picker` | GET|HEAD | `SalesBillController@cancelPicker` | `/api/sales-bill/cancel-picker` | `/sales-bill/cancel-picker` |
| `/sales-bill/edit-picker` | GET|HEAD | `SalesBillController@editPicker` | `/api/sales-bill/edit-picker` | `/sales-bill/edit-picker` |
| `/sales-bill/reprint-picker` | GET|HEAD | `SalesBillController@reprintPicker` | `/api/sales-bill/reprint-picker` | `/sales-bill/reprint-picker` |
| `/sales-bill/{mode?}` | GET|HEAD | `SalesBillController@index` | `/api/sales-bill/{mode?}` | `/sales-bill/{mode?}` |

## SalesBillPrintController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-bill/save-setting` | POST | `SalesBillPrintController@saveSetting` | `/api/sales-bill/save-setting` | — |
| `/sales-bill-print` | GET|HEAD | `SalesBillPrintController@show` | `/api/sales-bill-print` | `/sales-bill-print` |

## SalesBookReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-book-report/data` | GET|HEAD | `SalesBookReportController@data` | `/api/sales-book-report/data` | — |
| `/api/sales-book-report/einvoice-json-bulk` | POST | `SalesBookReportController@bulkEInvoiceJson` | `/api/sales-book-report/einvoice-json-bulk` | — |
| `/api/sales-book-report/lookups` | GET|HEAD | `SalesBookReportController@lookups` | `/api/sales-book-report/lookups` | — |
| `/api/sales-book-report/rearrange` | POST | `SalesBookReportController@rearrangeBillNos` | `/api/sales-book-report/rearrange` | — |
| `/sales-book-report` | GET|HEAD | `SalesBookReportController@index` | `/api/sales-book-report` | `/sales-book-report` |
| `/sales-book-report/einvoice-download/{file}` | GET|HEAD | `SalesBookReportController@downloadEInvoiceArchive` | `/api/sales-book-report/einvoice-download/{file}` | `/sales-book-report/einvoice-download/{file}` |

## SalesCheckListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-check-list/data` | GET|HEAD | `SalesCheckListController@data` | `/api/sales-check-list/data` | — |
| `/sales-check-list` | GET|HEAD | `SalesCheckListController@index` | `/api/sales-check-list` | `/sales-check-list` |

## SalesRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-register/data` | GET|HEAD | `SalesRegisterController@data` | `/api/sales-register/data` | — |
| `/api/sales-register/lookups` | GET|HEAD | `SalesRegisterController@lookups` | `/api/sales-register/lookups` | — |
| `/sales-register` | GET|HEAD | `SalesRegisterController@index` | `/api/sales-register` | `/sales-register` |

## SalesReturnController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-return/bill-types` | GET|HEAD | `SalesReturnController@billTypes` | `/api/sales-return/bill-types` | — |
| `/api/sales-return/cash-banks` | GET|HEAD | `SalesReturnController@cashBanks` | `/api/sales-return/cash-banks` | — |
| `/api/sales-return/customer-balance` | GET|HEAD | `SalesReturnController@customerBalance` | `/api/sales-return/customer-balance` | — |
| `/api/sales-return/customers` | GET|HEAD | `SalesReturnController@customers` | `/api/sales-return/customers` | — |
| `/api/sales-return/delete` | POST | `SalesReturnController@delete` | `/api/sales-return/delete` | — |
| `/api/sales-return/get` | GET|HEAD | `SalesReturnController@get` | `/api/sales-return/get` | — |
| `/api/sales-return/gold-rate` | GET|HEAD | `SalesReturnController@goldRate` | `/api/sales-return/gold-rate` | — |
| `/api/sales-return/item-details` | GET|HEAD | `SalesReturnController@itemDetails` | `/api/sales-return/item-details` | — |
| `/api/sales-return/items` | GET|HEAD | `SalesReturnController@items` | `/api/sales-return/items` | — |
| `/api/sales-return/list` | GET|HEAD | `SalesReturnController@getList` | `/api/sales-return/list` | — |
| `/api/sales-return/next-number` | GET|HEAD | `SalesReturnController@nextNumber` | `/api/sales-return/next-number` | — |
| `/api/sales-return/picker-resolve` | POST | `SalesReturnController@pickerResolve` | `/api/sales-return/picker-resolve` | — |
| `/api/sales-return/picker-search` | GET|HEAD | `SalesReturnController@pickerSearch` | `/api/sales-return/picker-search` | — |
| `/api/sales-return/salesmen` | GET|HEAD | `SalesReturnController@salesmen` | `/api/sales-return/salesmen` | — |
| `/api/sales-return/save` | POST | `SalesReturnController@save` | `/api/sales-return/save` | — |
| `/api/sales-return/search-sale-bill` | GET|HEAD | `SalesReturnController@searchSaleBill` | `/api/sales-return/search-sale-bill` | — |
| `/api/sales-return/search-sale-bills` | GET|HEAD | `SalesReturnController@searchSaleBills` | `/api/sales-return/search-sale-bills` | — |
| `/sales-return/picker/{action?}` | GET|HEAD | `SalesReturnController@picker` | `/api/sales-return/picker/{action?}` | `/sales-return/picker/{action?}` |
| `/sales-return/{mode?}` | GET|HEAD | `SalesReturnController@index` | `/api/sales-return/{mode?}` | `/sales-return/{mode?}` |

## SalesReturnPrintController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/sales-return-print` | GET|HEAD | `SalesReturnPrintController@show` | `/api/sales-return-print` | `/sales-return-print` |

## SalesReturnRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/sales-return-register/data` | GET|HEAD | `SalesReturnRegisterController@data` | `/api/sales-return-register/data` | — |
| `/sales-return-register` | GET|HEAD | `SalesReturnRegisterController@index` | `/api/sales-return-register` | `/sales-return-register` |

## SalesmanCategoryReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/salesman-category-report/data` | GET|HEAD | `SalesmanCategoryReportController@data` | `/api/salesman-category-report/data` | — |
| `/api/salesman-category-report/lookups` | GET|HEAD | `SalesmanCategoryReportController@lookups` | `/api/salesman-category-report/lookups` | — |
| `/salesman-category-report` | GET|HEAD | `SalesmanCategoryReportController@index` | `/api/salesman-category-report` | `/salesman-category-report` |

## ScaleController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/scale/get-settings` | GET|HEAD | `ScaleController@getSettings` | `/api/scale/get-settings` | — |
| `/api/scale/save-settings` | POST | `ScaleController@saveSettings` | `/api/scale/save-settings` | — |
| `/scale-settings` | GET|HEAD | `ScaleController@settings` | `/api/scale-settings` | `/scale-settings` |

## SmithAgeingReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-ageing-report/data` | GET|HEAD | `SmithAgeingReportController@data` | `/api/smith-ageing-report/data` | — |
| `/smith-ageing-report` | GET|HEAD | `SmithAgeingReportController@index` | `/api/smith-ageing-report` | `/smith-ageing-report` |

## SmithBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-book/data` | GET|HEAD | `SmithBookController@data` | `/api/smith-book/data` | — |
| `/smith-book` | GET|HEAD | `SmithBookController@index` | `/api/smith-book` | `/smith-book` |

## SmithController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith` | GET|HEAD | `SmithController@index` | `/api/smith` | — |
| `/api/smith` | POST | `SmithController@store` | `/api/smith` | — |
| `/api/smith/groups` | GET|HEAD | `SmithController@groups` | `/api/smith/groups` | — |
| `/api/smith/photo` | GET|HEAD | `SmithController@photo` | `/api/smith/photo` | — |
| `/api/smith/search` | GET|HEAD | `SmithController@search` | `/api/smith/search` | — |
| `/api/smith/states` | GET|HEAD | `SmithController@states` | `/api/smith/states` | — |
| `/api/smith/{code}` | GET|HEAD | `SmithController@show` | `/api/smith/{code}` | — |
| `/api/smith/{code}` | PUT | `SmithController@update` | `/api/smith/{code}` | — |
| `/api/smith/{code}` | DELETE | `SmithController@destroy` | `/api/smith/{code}` | — |

## SmithFixUnfixReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-fixunfix-report/data` | GET|HEAD | `SmithFixUnfixReportController@data` | `/api/smith-fixunfix-report/data` | — |
| `/smith-fixunfix-report` | GET|HEAD | `SmithFixUnfixReportController@index` | `/api/smith-fixunfix-report` | `/smith-fixunfix-report` |

## SmithListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-list/data` | GET|HEAD | `SmithListController@data` | `/api/smith-list/data` | — |
| `/smith-list` | GET|HEAD | `SmithListController@index` | `/api/smith-list` | `/smith-list` |

## SmithLotReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-lot-report/data` | GET|HEAD | `SmithLotReportController@data` | `/api/smith-lot-report/data` | — |
| `/smith-lot-report` | GET|HEAD | `SmithLotReportController@index` | `/api/smith-lot-report` | `/smith-lot-report` |

## SmithTransSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-trans-summary/data` | GET|HEAD | `SmithTransSummaryController@data` | `/api/smith-trans-summary/data` | — |
| `/smith-trans-summary` | GET|HEAD | `SmithTransSummaryController@index` | `/api/smith-trans-summary` | `/smith-trans-summary` |

## SmithWaAnalysisController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-wa-analysis/data` | GET|HEAD | `SmithWaAnalysisController@data` | `/api/smith-wa-analysis/data` | — |
| `/smith-wa-analysis` | GET|HEAD | `SmithWaAnalysisController@index` | `/api/smith-wa-analysis` | `/smith-wa-analysis` |

## SmithWaSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/smith-wa-summary/data` | GET|HEAD | `SmithWaSummaryController@data` | `/api/smith-wa-summary/data` | — |
| `/smith-wa-summary` | GET|HEAD | `SmithWaSummaryController@index` | `/api/smith-wa-summary` | `/smith-wa-summary` |

## StaffLeaveEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/staff-leave-entry/load` | GET|HEAD | `StaffLeaveEntryController@loadData` | `/api/staff-leave-entry/load` | — |
| `/api/staff-leave-entry/save` | POST | `StaffLeaveEntryController@save` | `/api/staff-leave-entry/save` | — |
| `/staff-leave-entry` | GET|HEAD | `StaffLeaveEntryController@index` | `/api/staff-leave-entry` | `/staff-leave-entry` |

## StaffLogUpdateController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/staff-log-update/clear` | POST | `StaffLogUpdateController@clearLogs` | `/api/staff-log-update/clear` | — |
| `/api/staff-log-update/clear-device` | POST | `StaffLogUpdateController@clearDeviceLogs` | `/api/staff-log-update/clear-device` | — |
| `/api/staff-log-update/connect` | POST | `StaffLogUpdateController@connectDevice` | `/api/staff-log-update/connect` | — |
| `/api/staff-log-update/delete` | POST | `StaffLogUpdateController@deleteLog` | `/api/staff-log-update/delete` | — |
| `/api/staff-log-update/download-logs` | POST | `StaffLogUpdateController@downloadLogs` | `/api/staff-log-update/download-logs` | — |
| `/api/staff-log-update/download-users` | POST | `StaffLogUpdateController@downloadUsers` | `/api/staff-log-update/download-users` | — |
| `/api/staff-log-update/logs` | GET|HEAD | `StaffLogUpdateController@loadLogs` | `/api/staff-log-update/logs` | — |
| `/api/staff-log-update/update` | POST | `StaffLogUpdateController@updateLogs` | `/api/staff-log-update/update` | — |
| `/api/staff-log-update/users` | GET|HEAD | `StaffLogUpdateController@loadUsers` | `/api/staff-log-update/users` | — |
| `/staff-log-update` | GET|HEAD | `StaffLogUpdateController@index` | `/api/staff-log-update` | `/staff-log-update` |

## StaffPayrollController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/payroll/calculate` | POST | `StaffPayrollController@calculateSalary` | `/api/payroll/calculate` | — |
| `/api/payroll/monthly-register` | GET|HEAD | `StaffPayrollController@monthlyRegister` | `/api/payroll/monthly-register` | — |
| `/api/payroll/save-salary` | POST | `StaffPayrollController@saveSalary` | `/api/payroll/save-salary` | — |
| `/api/payroll/save-structure` | POST | `StaffPayrollController@saveStructure` | `/api/payroll/save-structure` | — |
| `/api/payroll/slip-data` | GET|HEAD | `StaffPayrollController@slipData` | `/api/payroll/slip-data` | — |
| `/api/payroll/staff-list` | GET|HEAD | `StaffPayrollController@staffList` | `/api/payroll/staff-list` | — |
| `/api/payroll/structure` | GET|HEAD | `StaffPayrollController@getStructure` | `/api/payroll/structure` | — |
| `/staff-payroll` | GET|HEAD | `StaffPayrollController@index` | `/api/staff-payroll` | `/staff-payroll` |
| `/staff-payroll/salary-slip` | GET|HEAD | `StaffPayrollController@salarySlip` | `/api/staff-payroll/salary-slip` | `/staff-payroll/salary-slip` |

## StaffReportsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/staff-reports/attendance` | GET|HEAD | `StaffReportsController@attendanceReport` | `/api/staff-reports/attendance` | — |
| `/api/staff-reports/commission-report` | GET|HEAD | `StaffReportsController@commissionReport` | `/api/staff-reports/commission-report` | — |
| `/api/staff-reports/counter-sales` | GET|HEAD | `StaffReportsController@counterSales` | `/api/staff-reports/counter-sales` | — |
| `/api/staff-reports/incharge-report` | GET|HEAD | `StaffReportsController@inchargeReport` | `/api/staff-reports/incharge-report` | — |
| `/api/staff-reports/leave` | GET|HEAD | `StaffReportsController@leaveReport` | `/api/staff-reports/leave` | — |
| `/api/staff-reports/ledger` | GET|HEAD | `StaffReportsController@ledger` | `/api/staff-reports/ledger` | — |
| `/api/staff-reports/performance` | GET|HEAD | `StaffReportsController@performance` | `/api/staff-reports/performance` | — |
| `/api/staff-reports/salesman-book` | GET|HEAD | `StaffReportsController@salesmanBook` | `/api/staff-reports/salesman-book` | — |
| `/api/staff-reports/salesman-summary` | GET|HEAD | `StaffReportsController@salesmanSummary` | `/api/staff-reports/salesman-summary` | — |
| `/api/staff-reports/staff-log` | GET|HEAD | `StaffReportsController@staffLog` | `/api/staff-reports/staff-log` | — |
| `/api/staff-reports/term-summary` | GET|HEAD | `StaffReportsController@termSummary` | `/api/staff-reports/term-summary` | — |
| `/api/staff-reports/wgt-trans` | GET|HEAD | `StaffReportsController@wgtTrans` | `/api/staff-reports/wgt-trans` | — |
| `/staff-reports` | GET|HEAD | `StaffReportsController@index` | `/api/staff-reports` | `/staff-reports` |

## StaffTransactionController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/staff-transaction/calc-salary` | POST | `StaffTransactionController@calcSalary` | `/api/staff-transaction/calc-salary` | — |
| `/api/staff-transaction/load` | GET|HEAD | `StaffTransactionController@loadStaff` | `/api/staff-transaction/load` | — |
| `/api/staff-transaction/log-based` | POST | `StaffTransactionController@logBasedCalc` | `/api/staff-transaction/log-based` | — |
| `/api/staff-transaction/lookup-account` | GET|HEAD | `StaffTransactionController@lookupAccount` | `/api/staff-transaction/lookup-account` | — |
| `/api/staff-transaction/save` | POST | `StaffTransactionController@save` | `/api/staff-transaction/save` | — |
| `/staff-transaction` | GET|HEAD | `StaffTransactionController@index` | `/api/staff-transaction` | `/staff-transaction` |

## StaffWgtTransactionController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/staff-wgt-transaction/cancel` | POST | `StaffWgtTransactionController@cancel` | `/api/staff-wgt-transaction/cancel` | — |
| `/api/staff-wgt-transaction/get` | GET|HEAD | `StaffWgtTransactionController@get` | `/api/staff-wgt-transaction/get` | — |
| `/api/staff-wgt-transaction/lookup-item` | GET|HEAD | `StaffWgtTransactionController@lookupItem` | `/api/staff-wgt-transaction/lookup-item` | — |
| `/api/staff-wgt-transaction/next-doc` | GET|HEAD | `StaffWgtTransactionController@nextDoc` | `/api/staff-wgt-transaction/next-doc` | — |
| `/api/staff-wgt-transaction/save` | POST | `StaffWgtTransactionController@save` | `/api/staff-wgt-transaction/save` | — |
| `/api/staff-wgt-transaction/search` | GET|HEAD | `StaffWgtTransactionController@search` | `/api/staff-wgt-transaction/search` | — |
| `/api/staff-wgt-transaction/search-items` | GET|HEAD | `StaffWgtTransactionController@searchItems` | `/api/staff-wgt-transaction/search-items` | — |
| `/api/staff-wgt-transaction/sman` | GET|HEAD | `StaffWgtTransactionController@loadSman` | `/api/staff-wgt-transaction/sman` | — |
| `/staff-wgt-transaction` | GET|HEAD | `StaffWgtTransactionController@index` | `/api/staff-wgt-transaction` | `/staff-wgt-transaction` |

## StockController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/stock/list/data` | GET|HEAD | `StockController@stockListData` | `/api/stock/list/data` | — |
| `/stock/ledger` | GET|HEAD | `StockController@ledger` | `/api/stock/ledger` | `/stock/ledger` |
| `/stock/ledger/export` | GET|HEAD | `StockController@ledgerExport` | `/api/stock/ledger/export` | `/stock/ledger/export` |
| `/stock/list` | GET|HEAD | `StockController@stockList` | `/api/stock/list` | `/stock/list` |
| `/stock/opening-stock` | GET|HEAD | `StockController@index` | `/api/stock/opening-stock` | `/stock/opening-stock` |
| `/stock/opening-stock/update` | POST | `StockController@update` | `/api/stock/opening-stock/update` | `/stock/opening-stock/update` |

## StockPeriodLedgerController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/stock/item-search` | GET|HEAD | `StockPeriodLedgerController@itemSearch` | `/api/stock/item-search` | — |
| `/stock/item-history` | GET|HEAD | `StockPeriodLedgerController@itemHistory` | `/api/stock/item-history` | `/stock/item-history` |
| `/stock/period-ledger` | GET|HEAD | `StockPeriodLedgerController@index` | `/api/stock/period-ledger` | `/stock/period-ledger` |

## StockRegisterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/stock-register-summary/data` | GET|HEAD | `StockRegisterController@summaryData` | `/api/stock-register-summary/data` | — |
| `/api/stock-register/data` | GET|HEAD | `StockRegisterController@data` | `/api/stock-register/data` | — |
| `/api/stock-register/lookups` | GET|HEAD | `StockRegisterController@lookups` | `/api/stock-register/lookups` | — |
| `/stock-register` | GET|HEAD | `StockRegisterController@index` | `/api/stock-register` | `/stock-register` |
| `/stock-register-summary` | GET|HEAD | `StockRegisterController@summaryIndex` | `/api/stock-register-summary` | `/stock-register-summary` |

## StockSummaryCostWiseController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/stock-summary-cost-wise` | GET|HEAD | `StockSummaryCostWiseController@index` | `/api/stock-summary-cost-wise` | `/stock-summary-cost-wise` |
| `/stock-summary-cost-wise/show` | GET|HEAD | `StockSummaryCostWiseController@show` | `/api/stock-summary-cost-wise/show` | `/stock-summary-cost-wise/show` |

## StockSummaryRateWiseController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/stock-summary-rate-wise` | GET|HEAD | `StockSummaryRateWiseController@index` | `/api/stock-summary-rate-wise` | `/stock-summary-rate-wise` |
| `/stock-summary-rate-wise/show` | GET|HEAD | `StockSummaryRateWiseController@show` | `/api/stock-summary-rate-wise/show` | `/stock-summary-rate-wise/show` |

## StockSuspenseEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/stock-suspense-entry` | POST | `StockSuspenseEntryController@api` | `/api/stock-suspense-entry` | — |
| `/stock-suspense-entry` | GET|HEAD | `StockSuspenseEntryController@index` | `/api/stock-suspense-entry` | `/stock-suspense-entry` |
| `/stock-suspense-entry/picker` | GET|HEAD | `StockSuspenseEntryController@picker` | `/api/stock-suspense-entry/picker` | `/stock-suspense-entry/picker` |

## StockTypeController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/stocktype` | GET|HEAD | `StockTypeController@index` | `/api/stocktype` | `/stocktype` |
| `/stocktype` | POST | `StockTypeController@store` | `/api/stocktype` | `/stocktype` |
| `/stocktype/check-code` | POST | `StockTypeController@checkCode` | `/api/stocktype/check-code` | `/stocktype/check-code` |
| `/stocktype/check-usage/{code}` | GET|HEAD | `StockTypeController@checkUsage` | `/api/stocktype/check-usage/{code}` | `/stocktype/check-usage/{code}` |
| `/stocktype/default` | GET|HEAD | `StockTypeController@getDefault` | `/api/stocktype/default` | `/stocktype/default` |
| `/stocktype/get-by-code` | POST | `StockTypeController@getByCode` | `/api/stocktype/get-by-code` | `/stocktype/get-by-code` |
| `/stocktype/list` | GET|HEAD | `StockTypeController@getList` | `/api/stocktype/list` | `/stocktype/list` |
| `/stocktype/module-settings` | GET|HEAD | `StockTypeController@moduleSettings` | `/api/stocktype/module-settings` | `/stocktype/module-settings` |
| `/stocktype/{code}` | PUT | `StockTypeController@update` | `/api/stocktype/{code}` | `/stocktype/{code}` |
| `/stocktype/{code}` | DELETE | `StockTypeController@destroy` | `/api/stocktype/{code}` | `/stocktype/{code}` |

## StockVerificationController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/stock-verification/delete` | POST | `StockVerificationController@deleteItem` | `/api/stock-verification/delete` | — |
| `/api/stock-verification/finished` | POST | `StockVerificationController@finished` | `/api/stock-verification/finished` | — |
| `/api/stock-verification/fresh-mark` | POST | `StockVerificationController@freshMark` | `/api/stock-verification/fresh-mark` | — |
| `/api/stock-verification/import-file` | POST | `StockVerificationController@importFile` | `/api/stock-verification/import-file` | — |
| `/api/stock-verification/lookup` | GET|HEAD | `StockVerificationController@lookupBarcode` | `/api/stock-verification/lookup` | — |
| `/api/stock-verification/summary` | POST | `StockVerificationController@summary` | `/api/stock-verification/summary` | — |
| `/api/stock-verification/update-correct` | POST | `StockVerificationController@updateAsCorrect` | `/api/stock-verification/update-correct` | — |
| `/stock-verification` | GET|HEAD | `StockVerificationController@index` | `/api/stock-verification` | `/stock-verification` |

## SupplierBillwisePaymentController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/supplier-billwise-payment` | GET|HEAD | `SupplierBillwisePaymentController@index` | `/api/accounts/supplier-billwise-payment` | `/accounts/supplier-billwise-payment` |
| `/api/accounts/supplier-billwise-payment` | POST | `SupplierBillwisePaymentController@api` | `/api/accounts/supplier-billwise-payment` | — |

## SupplierReportsController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/suppliers/duedate-report` | GET|HEAD | `SupplierReportsController@duedateData` | `/api/suppliers/duedate-report` | — |
| `/api/suppliers/list` | GET|HEAD | `SupplierReportsController@supplierListData` | `/api/suppliers/list` | — |
| `/suppliers/duedate-report` | GET|HEAD | `SupplierReportsController@duedateIndex` | `/api/suppliers/duedate-report` | `/suppliers/duedate-report` |
| `/suppliers/list` | GET|HEAD | `SupplierReportsController@supplierListIndex` | `/api/suppliers/list` | `/suppliers/list` |

## SuspenseEntryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/suspense-entry` | GET|HEAD | `SuspenseEntryController@index` | `/api/accounts/suspense-entry` | `/accounts/suspense-entry` |
| `/api/accounts/suspense-entry` | POST | `SuspenseEntryController@api` | `/api/accounts/suspense-entry` | — |

## SuspenseLedgerController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/suspense-ac-ledger` | GET|HEAD | `SuspenseLedgerController@index` | `/api/accounts/suspense-ac-ledger` | `/accounts/suspense-ac-ledger` |

## SuspenseMasterController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/suspense-master` | GET|HEAD | `SuspenseMasterController@index` | `/api/accounts/suspense-master` | `/accounts/suspense-master` |
| `/api/accounts/suspense-master` | POST | `SuspenseMasterController@api` | `/api/accounts/suspense-master` | — |

## TallyExportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/tally-export/export` | POST | `TallyExportController@export` | `/api/tally-export/export` | — |
| `/tally-export` | GET|HEAD | `TallyExportController@index` | `/api/tally-export` | `/tally-export` |

## TaxPurchaseBookController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/tax-purchase-book/bill-correct/apply` | POST | `TaxPurchaseBookController@billCorrectApply` | `/api/tax-purchase-book/bill-correct/apply` | — |
| `/api/tax-purchase-book/bill-correct/preview` | POST | `TaxPurchaseBookController@billCorrectPreview` | `/api/tax-purchase-book/bill-correct/preview` | — |
| `/api/tax-purchase-book/data` | GET|HEAD | `TaxPurchaseBookController@data` | `/api/tax-purchase-book/data` | — |
| `/api/tax-purchase-book/lookups` | GET|HEAD | `TaxPurchaseBookController@lookups` | `/api/tax-purchase-book/lookups` | — |
| `/tax-purchase-book` | GET|HEAD | `TaxPurchaseBookController@index` | `/api/tax-purchase-book` | `/tax-purchase-book` |

## TdsReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/tds-report/data` | GET|HEAD | `TdsReportController@data` | `/api/tds-report/data` | — |
| `/tds-report` | GET|HEAD | `TdsReportController@index` | `/api/tds-report` | `/tds-report` |

## TermSummaryController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/term-summary` | GET|HEAD | `TermSummaryController@data` | `/api/term-summary` | — |
| `/term-summary` | GET|HEAD | `TermSummaryController@index` | `/api/term-summary` | `/term-summary` |

## UserAccessController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/user-access/delete` | POST | `UserAccessController@deleteUser` | `/api/user-access/delete` | — |
| `/api/user-access/save` | POST | `UserAccessController@saveUser` | `/api/user-access/save` | — |
| `/api/user-access/user` | GET|HEAD | `UserAccessController@getUser` | `/api/user-access/user` | — |
| `/api/user-access/users` | GET|HEAD | `UserAccessController@getUsers` | `/api/user-access/users` | — |
| `/user-access` | GET|HEAD | `UserAccessController@index` | `/api/user-access` | `/user-access` |

## VACheckListController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/va-check-list/data` | GET|HEAD | `VACheckListController@data` | `/api/va-check-list/data` | — |
| `/va-check-list` | GET|HEAD | `VACheckListController@index` | `/api/va-check-list` | `/va-check-list` |

## VACheckReportController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/va-check-report/data` | GET|HEAD | `VACheckReportController@data` | `/api/va-check-report/data` | — |
| `/api/va-check-report/lookups` | GET|HEAD | `VACheckReportController@lookups` | `/api/va-check-report/lookups` | — |
| `/va-check-report` | GET|HEAD | `VACheckReportController@index` | `/api/va-check-report` | `/va-check-report` |

## WastageTableController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/wastage-table` | GET|HEAD | `WastageTableController@index` | `/api/wastage-table` | `/wastage-table` |
| `/wastage-table/save` | POST | `WastageTableController@save` | `/api/wastage-table/save` | `/wastage-table/save` |
| `/wastage-table/show` | POST | `WastageTableController@showRows` | `/api/wastage-table/show` | `/wastage-table/show` |
| `/wastage-table/validate-item` | POST | `WastageTableController@validateItem` | `/api/wastage-table/validate-item` | `/wastage-table/validate-item` |

## WgtRcptPmntController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/wgt-rcpt-pmnt` | POST | `WgtRcptPmntController@api` | `/api/wgt-rcpt-pmnt` | — |
| `/wgt-rcpt-pmnt` | GET|HEAD | `WgtRcptPmntController@index` | `/api/wgt-rcpt-pmnt` | `/wgt-rcpt-pmnt` |

## WhatsAppGatewayController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/whatsapp/bulk-send` | POST | `WhatsAppGatewayController@bulkSend` | `/api/whatsapp/bulk-send` | — |
| `/api/whatsapp/log` | GET|HEAD | `WhatsAppGatewayController@logData` | `/api/whatsapp/log` | — |
| `/api/whatsapp/save-settings` | POST | `WhatsAppGatewayController@saveSettings` | `/api/whatsapp/save-settings` | — |
| `/api/whatsapp/test-send` | POST | `WhatsAppGatewayController@testSend` | `/api/whatsapp/test-send` | — |
| `/whatsapp-gateway/log` | GET|HEAD | `WhatsAppGatewayController@log` | `/api/whatsapp-gateway/log` | `/whatsapp-gateway/log` |
| `/whatsapp-gateway/settings` | GET|HEAD | `WhatsAppGatewayController@settings` | `/api/whatsapp-gateway/settings` | `/whatsapp-gateway/settings` |

## YearEndAccountCloseController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/api/year-end-account-close/close` | POST | `YearEndAccountCloseController@closeAccounts` | `/api/year-end-account-close/close` | — |
| `/api/year-end-account-close/init-doc-nos` | POST | `YearEndAccountCloseController@initDocNos` | `/api/year-end-account-close/init-doc-nos` | — |
| `/year-end-account-close` | GET|HEAD | `YearEndAccountCloseController@index` | `/api/year-end-account-close` | `/year-end-account-close` |

## YearlyCashBalanceController

| Laravel URI | Method | Controller@method | Target API | React route |
|---|---|---|---|---|
| `/accounts/yearly-cash-balance` | GET|HEAD | `YearlyCashBalanceController@index` | `/api/accounts/yearly-cash-balance` | `/accounts/yearly-cash-balance` |

