# Controller Inventory & Logic Mapping

Every controller under `app/Http/Controllers` with every **public** method, its route bindings, and its
migration disposition. A public method with no route is flagged so it cannot be silently dropped.

- Controllers: **220**
- Public methods: **1077**
- Public methods bound to a route: **1071**
- Public methods with no route (helpers / static utilities / dead code): **6**

## Unrouted public methods

These are listed so §57 (hidden features) and §110 (final audit) can be satisfied.
Most are `public static` helpers called from other controllers or Blade views.

- `GoldLoanController@load`
- `HallmarkController@bisCentres`
- `IntegrityCheckController@index`
- `IntegrityCheckController@run`
- `ItemCatalogueController@list`
- `OrderAdvanceAfterReportController@index`

---

## `AcReceivablePayableSummaryController`

- Source: `app/Http/Controllers/AcReceivablePayableSummaryController.php` (796 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clients`, `clients_kuridet`, `daybook`, `daybookratewgt`, `purchasem`, `salesm`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/ac-receivable-payable-summary` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |
| `updateDuedate()` | `/api/accounts/ac-receivable-payable-summary/duedate` | POST | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `AcSummaryController`

- Source: `app/Http/Controllers/AcSummaryController.php` (223 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clientsgs`, `daybook`, `daybookpart`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/ac-summary` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |
| `data()` | `/api/ac-summary/data` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `AccountEditEntryController`

- Source: `app/Http/Controllers/AccountEditEntryController.php` (136 lines)
- Public methods: **2**
- Tables touched: `advafter`, `daybook`, `daybookpart`, `pdclist`, `suspentry`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/edit-entry` | GET|HEAD | `MDI_ACCOUNTS_EDIT_ENTRY` | Migrate to API |
| `api()` | `/api/accounts/edit-entry` | POST | `MDI_ACCOUNTS_EDIT_ENTRY` | Migrate to API |

## `AccountLedgerController`

- Source: `app/Http/Controllers/AccountLedgerController.php` (1,066 lines)
- Public methods: **5**
- Tables touched: `accountm`, `clients`, `clients_kuridet`, `daybook`, `daybookpart`, `daybookratewgt`, `purchasem`, `purchaserm`, `salesm`, `salesrm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/ac-ledger` | GET|HEAD | `MDI_ACCOUNTS_AC_LEDGER` | Migrate to API |
| `customerLedgerApi()` | `/api/accounts/customer-ledger` | GET|HEAD | _none_ | Migrate to API |
| `searchAccounts()` | `/api/accounts/ac-ledger/search-accounts` | GET|HEAD | `MDI_ACCOUNTS_AC_LEDGER` | Migrate to API |
| `repairSalesLedger()` | `/accounts/ac-ledger/repair-sales` | POST | `MDI_ACCOUNTS_AC_LEDGER` | Migrate to API |
| `clearLedgerIssue()` | `/accounts/ac-ledger/clear-issue` | POST | `MDI_ACCOUNTS_AC_LEDGER` | Migrate to API |

## `AccountMasterController`

- Source: `app/Http/Controllers/AccountMasterController.php` (991 lines)
- Public methods: **14**
- Tables touched: `accountg`, `accountgbs`, `accountm`, `copartylimit`, `daybook`, `generals`, `orderm`, `sman`, `stkandprofit`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `account()` | `/accounts/master/account` | GET|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `groups()` | `/accounts/master/groups` | GET|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `bsHeads()` | `/accounts/master/bs-heads` | GET|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `positionSettings()` | `/accounts/master/positions` | GET|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `bookStock()` | `/accounts/master/book-stock` | GET|POST|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `opStockValueSet()` | `/accounts/master/op-stock-value-set` | GET|POST|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `coPartyLimit()` | `/accounts/master/co-party-limit` | GET|HEAD | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `salesMan()` | `/accounts/master/sales-man` | GET|HEAD | `MDI_SALESMAN_MASTER` | Migrate to API |
| `apiAccount()` | `/api/accounts/master/account` | POST | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `apiGroups()` | `/api/accounts/master/groups` | POST | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `apiBSHeads()` | `/api/accounts/master/bs-heads` | POST | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `apiPositions()` | `/api/accounts/master/positions` | POST | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `apiCoPartyLimit()` | `/api/accounts/master/co-party-limit` | POST | `MDI_ACCOUNTS_MASTER` | Migrate to API |
| `apiSalesMan()` | `/api/accounts/master/sales-man` | POST | `MDI_SALESMAN_MASTER` | Migrate to API |

## `AccountRestartDateController`

- Source: `app/Http/Controllers/AccountRestartDateController.php` (87 lines)
- Public methods: **4**
- Tables touched: `accountm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/restart-date` | GET|HEAD | `MDI_ACCOUNTS_RESTART_DATE` | Migrate to API |
| `loadAccount()` | `/api/restart-date/load-account` | GET|HEAD | _none_ | Migrate to API |
| `searchAccount()` | `/api/restart-date/search-account` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/restart-date/save` | POST | _none_ | Migrate to API |

## `AdminController`

- Source: `app/Http/Controllers/AdminController.php` (186 lines)
- Public methods: **6**
- Tables touched: `userd`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `users()` | `/admin/users` | GET|HEAD | `MDI_ADMIN_USERS` | Migrate to API |
| `addUser()` | `/admin/users/add` | GET|POST|HEAD | `MDI_ADMIN_USERS` | Migrate to API |
| `editUser()` | `/admin/users/{code}/edit` | GET|POST|HEAD | `MDI_ADMIN_USERS` | Migrate to API |
| `deleteUser()` | `/admin/users/{code}/delete` | POST | `MDI_ADMIN_USERS` | Migrate to API |
| `userPermissions()` | `/admin/users/{code}/permissions` | GET|POST|HEAD | `MDI_ADMIN_USERS` | Migrate to API |
| `userHistory()` | `/admin/users/{code}/history` | GET|HEAD | `MDI_ADMIN_USERS` | Migrate to API |

## `AdministrationController`

- Source: `app/Http/Controllers/AdministrationController.php` (5,159 lines)
- Public methods: **20**
- Tables touched: `accountm`, `barcode`, `cancelled_bill_audits`, `clients`, `clients_kuridet`, `clientsgs`, `daybook`, `daybookpart`, `delpart`, `generali`, `hallmark_records`, `item_images`, `items`, `itemsothers`, `kuricolln`, `loan`, `loancolln`, `message_log`, `orderd`, `orderdga`, `orderm`, `pdclist`, `purchased`, `purchasem`, `purchaserd`, `purchaserm`, `refinerym`, `repairm`, `salary_register`, `salesd`, `salesm`, `salesrd`, `salesrm`, `salestype`, `sman`, `smithd`, `smithm`, `userhist`, `userm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/administration` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `initialise()` | `/administration/initialise` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `stockUpdate()` | `/administration/stock-update` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `sqlUpdate()` | `/administration/sql-update` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `dataTransfer()` | `/administration/data-transfer` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `dataTransferPreview()` | `/api/administration/data-transfer/preview` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `dataTransferRun()` | `/api/administration/data-transfer/run` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `initialiseDocNo()` | `/administration/initialise-docno` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `addSlno()` | `/administration/add-slno` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `updateLog()` | `/administration/update-log` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `rearrangeDocNos()` | `/administration/rearrange-docnos` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `changeDocNo()` | `/administration/change-docno` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `updateLogData()` | `/api/administration/update-log` | GET|HEAD | `MDI_ADMINISTRATION` | Migrate to API |
| `clearUpdateLog()` | `/api/administration/update-log/clear` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `runInitialise()` | `/api/administration/initialise` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `runInitialiseDocNo()` | `/api/administration/initialise-docno` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `runRearrangeDocNos()` | `/api/administration/rearrange-docnos` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `runChangeDocNo()` | `/api/administration/change-docno` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `runAddSlno()` | `/api/administration/add-slno` | POST | `MDI_ADMINISTRATION` | Migrate to API |
| `runSqlUpdate()` | `/api/administration/sql-update` | POST | `MDI_ADMINISTRATION` | Migrate to API |

## `AiInsightsController`

- Source: `app/Http/Controllers/AiInsightsController.php` (1,244 lines)
- Public methods: **12**
- Tables touched: `clients`, `daybook`, `items`, `orderd`, `orderm`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/ai-insights` | GET|HEAD | `MDI_AI_INSIGHTS` | Migrate to API |
| `fraudAlerts()` | `/api/ai/fraud-alerts` | GET|HEAD | _none_ | Migrate to API |
| `customerAnalytics()` | `/api/ai/customer-analytics` | GET|HEAD | _none_ | Migrate to API |
| `inventoryPrediction()` | `/api/ai/inventory-prediction` | GET|HEAD | _none_ | Migrate to API |
| `businessInsights()` | `/api/ai/business-insights` | GET|HEAD | _none_ | Migrate to API |
| `salesCashFlowForecast()` | `/api/ai/sales-cashflow-forecast` | GET|HEAD | _none_ | Migrate to API |
| `salesAssistant()` | `/api/ai/sales-assistant` | GET|HEAD | _none_ | Migrate to API |
| `orderPredictions()` | `/api/ai/order-predictions` | GET|HEAD | _none_ | Migrate to API |
| `customerFollowup()` | `/api/ai/customer-followup` | GET|HEAD | _none_ | Migrate to API |
| `stockRecommendations()` | `/api/ai/stock-recommendations` | GET|HEAD | _none_ | Migrate to API |
| `reportAssistant()` | `/api/ai/report-assistant` | POST | _none_ | Migrate to API |
| `chatbot()` | `/api/ai/chatbot` | POST | _none_ | Migrate to API |

## `AllTransReportController`

- Source: `app/Http/Controllers/AllTransReportController.php` (636 lines)
- Public methods: **1**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `itemadj`, `orderm`, `purchasem`, `purchaserm`, `salesm`, `salesrm`, `salestype`, `smithm`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/all-trans-report` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `AmtWgtTransferController`

- Source: `app/Http/Controllers/AmtWgtTransferController.php` (214 lines)
- Public methods: **5**
- Tables touched: `clients`, `daybook`, `daybookpart`, `daybookratewgt`, `generald`, `generali`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/amt-wgt-transfer-entry` | GET|HEAD | `MDI_ACCOUNTS_AMT_WGT_TRANSFER` | Migrate to API |
| `init()` | `/api/amt-wgt-transfer/init` | GET|HEAD | _none_ | Migrate to API |
| `loadParty()` | `/api/amt-wgt-transfer/load-party` | GET|HEAD | _none_ | Migrate to API |
| `searchParty()` | `/api/amt-wgt-transfer/search-party` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/amt-wgt-transfer/save` | POST | _none_ | Migrate to API |

## `ApplicationSettingsController`

- Source: `app/Http/Controllers/ApplicationSettingsController.php` (704 lines)
- Public methods: **5**
- Tables touched: `generali`, `generals`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/application-settings` | GET|HEAD | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `load()` | `/api/application-settings/load` | GET|HEAD | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `save()` | `/api/application-settings/save` | POST | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `uploadLogo()` | `/api/application-settings/upload-logo` | POST | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `removeLogo()` | `/api/application-settings/remove-logo` | POST | `MDI_APPLICATION_SETTINGS` | Migrate to API |

## `AvgRateProfitController`

- Source: `app/Http/Controllers/AvgRateProfitController.php` (427 lines)
- Public methods: **1**
- Tables touched: `generald`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/reports/avg-rate-profit` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `BackupController`

- Source: `app/Http/Controllers/BackupController.php` (211 lines)
- Public methods: **9**
- Tables touched: `generals`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/backup` | GET|HEAD | `MDI_BACKUP` | Migrate to API |
| `runBackup()` | `/backup/run` | POST | `MDI_BACKUP` | Migrate to API |
| `download()` | `/backup/download/{file}` | GET|HEAD | `MDI_BACKUP` | Migrate to API |
| `delete()` | `/backup/delete` | POST | `MDI_BACKUP` | Migrate to API |
| `runLocalDiskBackup()` | `/backup/local-disk` | POST | `MDI_BACKUP` | Migrate to API |
| `runBrowserLocalDiskBackup()` | `/backup/local-disk/browser-copy` | POST | `MDI_BACKUP` | Migrate to API |
| `browseLocalDiskPath()` | `/backup/local-disk/browse` | POST | `MDI_BACKUP` | Migrate to API |
| `saveLocalDiskPath()` | `/backup/local-disk/save-path` | POST | `MDI_BACKUP` | Migrate to API |
| `saveAutoSettings()` | `/backup/auto-settings` | POST | `MDI_BACKUP` | Migrate to API |

## `BankBookController`

- Source: `app/Http/Controllers/BankBookController.php` (285 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`, `daybookpart`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/bank-book` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `BarcodeEntryComparisonController`

- Source: `app/Http/Controllers/BarcodeEntryComparisonController.php` (81 lines)
- Public methods: **1**
- Tables touched: `barcode`, `barcodedoc`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-entry-comparison` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `BarcodeEntryController`

- Source: `app/Http/Controllers/BarcodeEntryController.php` (2,910 lines)
- Public methods: **14**
- Tables touched: `barcode`, `barcode_dmddet`, `barcodedmd`, `barcodedoc`, `clients`, `delpart`, `generald`, `generali`, `items`, `itemsqtype`, `itemsubgrp`, `models`, `salesd`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-single-entry` | GET|HEAD | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `get()` | `/api/barcode-entry/get` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/barcode-entry/save` | POST | _none_ | Migrate to API |
| `delete()` | `/api/barcode-entry/delete` | POST | _none_ | Migrate to API |
| `printBarcode()` | `/api/barcode-entry/print` | POST | _none_ | Migrate to API |
| `printBarcodePair()` | `/api/barcode-entry/print-pair` | POST | _none_ | Migrate to API |
| `printSample()` | `/api/barcode-entry/print-sample` | POST | _none_ | Migrate to API |
| `search()` | `/api/barcode-entry/search` | GET|HEAD | _none_ | Migrate to API |
| `nextBarcode()` | `/api/barcode-entry/next-barcode` | GET|HEAD | _none_ | Migrate to API |
| `nextDocNo()` | `/api/barcode-entry/next-docno` | GET|HEAD | _none_ | Migrate to API |
| `loadItem()` | `/api/barcode-entry/load-item` | GET|HEAD | _none_ | Migrate to API |
| `loadDocument()` | `/api/barcode-entry/load-document` | GET|HEAD | _none_ | Migrate to API |
| `lookups()` | `/api/barcode-entry/lookups` | GET|HEAD | _none_ | Migrate to API |
| `action()` | `/api/barcode-entry/action` | GET|POST|HEAD | _none_ | Migrate to API |

## `BarcodeHistoryController`

- Source: `app/Http/Controllers/BarcodeHistoryController.php` (196 lines)
- Public methods: **1**
- Tables touched: `barcode`, `itemadj`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-history` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `BarcodeListController`

- Source: `app/Http/Controllers/BarcodeListController.php` (134 lines)
- Public methods: **1**
- Tables touched: `barcode`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-list` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `BarcodeMultiEntryController`

- Source: `app/Http/Controllers/BarcodeMultiEntryController.php` (376 lines)
- Public methods: **7**
- Tables touched: `accountm`, `barcode`, `barcode_dmddet`, `barcodedmd`, `barcodedoc`, `generali`, `items`, `itemsubgrp`, `models`, `salesman`, `stktype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-multi-entry` | GET|HEAD | `MDI_BARCODE_MULTI_ENTRY` | Migrate to API |
| `nextBarcode()` | `/api/barcode-multi/next-barcode` | GET|HEAD | _none_ | Migrate to API |
| `nextDocNo()` | `/api/barcode-multi/next-docno` | GET|HEAD | _none_ | Migrate to API |
| `loadItem()` | `/api/barcode-multi/load-item` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/barcode-multi/save` | POST | _none_ | Migrate to API |
| `deleteBarcode()` | `/api/barcode-multi/delete` | POST | _none_ | Migrate to API |
| `loadDocument()` | `/api/barcode-multi/load-document` | GET|HEAD | _none_ | Migrate to API |

## `BarcodeProfitReportController`

- Source: `app/Http/Controllers/BarcodeProfitReportController.php` (189 lines)
- Public methods: **3**
- Tables touched: `itemgrp`, `items`, `itemsubgrp`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-profit` | GET|HEAD | `MDI_BARCODE_PROFIT` | Migrate to API |
| `lookups()` | `/api/barcode-profit/lookups` | GET|HEAD | `MDI_BARCODE_PROFIT` | Migrate to API |
| `data()` | `/api/barcode-profit/data` | GET|HEAD | `MDI_BARCODE_PROFIT` | Migrate to API |

## `BarcodeRegisterController`

- Source: `app/Http/Controllers/BarcodeRegisterController.php` (90 lines)
- Public methods: **2**
- Tables touched: `items`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-register` | GET|HEAD | `MDI_BARCODE_REGISTER` | Migrate to API |
| `data()` | `/api/barcode-register/data` | GET|HEAD | `MDI_BARCODE_REGISTER` | Migrate to API |

## `BarcodeSamtListController`

- Source: `app/Http/Controllers/BarcodeSamtListController.php` (175 lines)
- Public methods: **1**
- Tables touched: `barcode`, `items`, `purchasem`, `salesd`, `salesrd`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-samt-list` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `BarcodeSettingsController`

- Source: `app/Http/Controllers/BarcodeSettingsController.php` (468 lines)
- Public methods: **7**
- Tables touched: _none directly_
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-single-entry/settings` | GET|HEAD | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `printers()` | `/barcode-single-entry/settings/printers` | GET|HEAD | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `get()` | `/barcode-single-entry/settings/get` | GET|HEAD | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `images()` | `/barcode-single-entry/settings/images` | GET|HEAD | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `uploadImage()` | `/barcode-single-entry/settings/upload-image` | POST | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `setDefaultPrinter()` | `/barcode-single-entry/settings/default-printer` | POST | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |
| `save()` | `/barcode-single-entry/settings/save` | POST | `MDI_BARCODE_SINGLE_ENTRY` | Migrate to API |

## `BarcodeStockListController`

- Source: `app/Http/Controllers/BarcodeStockListController.php` (288 lines)
- Public methods: **1**
- Tables touched: `barcode`, `counter`, `itemadj`, `items`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-stock-list` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `BarcodeStockVerifyController`

- Source: `app/Http/Controllers/BarcodeStockVerifyController.php` (150 lines)
- Public methods: **1**
- Tables touched: `barcode`, `counter`, `items`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/barcode-stock-verify` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `BillPrefixController`

- Source: `app/Http/Controllers/BillPrefixController.php` (406 lines)
- Public methods: **4**
- Tables touched: `generali`, `salesm`, `salestype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/bill-prefix` | GET|HEAD | `MDI_BILL_PREFIX` | Migrate to API |
| `retrieve()` | `/bill-prefix/retrieve` | POST | `MDI_BILL_PREFIX` | Migrate to API |
| `save()` | `/bill-prefix/save` | POST | `MDI_BILL_PREFIX` | Migrate to API |
| `checkDelete()` | `/bill-prefix/check-delete` | POST | `MDI_BILL_PREFIX` | Migrate to API |

## `BranchController`

- Source: `app/Http/Controllers/BranchController.php` (237 lines)
- Public methods: **9**
- Tables touched: `branches`, `inter_branch_transfers`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/branch-master` | GET|HEAD | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `transfer()` | `/branch-transfer` | GET|HEAD | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `report()` | `/branch-transfer-report` | GET|HEAD | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `list()` | `/api/branch/list` | GET|HEAD | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `saveBranch()` | `/api/branch/save` | POST | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `deleteBranch()` | `/api/branch/delete` | POST | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `saveTransfer()` | `/api/branch/transfer/save` | POST | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `receiveTransfer()` | `/api/branch/transfer/receive` | POST | `MDI_BRANCH_MANAGEMENT` | Migrate to API |
| `transferReport()` | `/api/branch/transfer/report` | GET|HEAD | `MDI_BRANCH_MANAGEMENT` | Migrate to API |

## `CashBalanceController`

- Source: `app/Http/Controllers/CashBalanceController.php` (63 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/cash-balance` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `CashBookController`

- Source: `app/Http/Controllers/CashBookController.php` (562 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `incharge`, `orderm`, `purchasem`, `purchaserm`, `salesm`, `salesrm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/cash-book` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `CashFlowReportController`

- Source: `app/Http/Controllers/CashFlowReportController.php` (148 lines)
- Public methods: **2**
- Tables touched: `accountm`, `daybook`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/cash-flow-report` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |
| `data()` | `/api/cash-flow-report/data` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `ChangeDuedateController`

- Source: `app/Http/Controllers/ChangeDuedateController.php` (87 lines)
- Public methods: **4**
- Tables touched: `clients`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/change-duedate` | GET|HEAD | `MDI_ACCOUNTS_CHANGE_DUEDATE` | Migrate to API |
| `loadParty()` | `/api/change-duedate/load-party` | GET|HEAD | _none_ | Migrate to API |
| `searchParty()` | `/api/change-duedate/search-party` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/change-duedate/save` | POST | _none_ | Migrate to API |

## `ChartOfAccountsController`

- Source: `app/Http/Controllers/ChartOfAccountsController.php` (281 lines)
- Public methods: **1**
- Tables touched: `accountg`, `accountgbs`, `accountm`, `daybook`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/chart-of-accounts` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `CompanySelectController`

- Source: `app/Http/Controllers/CompanySelectController.php` (498 lines)
- Public methods: **6**
- Tables touched: `user_company_access`, `userd`, `userhist`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/company-select` | GET|HEAD | `MDI_COMPANY_SELECT` | Migrate to API |
| `save()` | `/company-select/save` | POST | `MDI_COMPANY_SELECT` | Migrate to API |
| `delete()` | `/company-select/delete` | POST | `MDI_COMPANY_SELECT` | Migrate to API |
| `switch()` | `/company-select/switch` | POST | `MDI_COMPANY_SELECT` | Migrate to API |
| `close()` | `/company-select/close` | GET|HEAD | `MDI_COMPANY_SELECT` | Migrate to API |
| `setDefault()` | `/company-select/set-default` | POST | `MDI_COMPANY_SELECT` | Migrate to API |

## `CounterIssueController`

- Source: `app/Http/Controllers/CounterIssueController.php` (191 lines)
- Public methods: **5**
- Tables touched: `barcode`, `barcodedmd`, `counter`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/counter-issue` | GET|HEAD | `MDI_COUNTER_ISSUE` | Migrate to API |
| `loadItems()` | `/api/counter-issue/items` | GET|HEAD | `MDI_COUNTER_ISSUE` | Migrate to API |
| `lookupBarcode()` | `/api/counter-issue/lookup` | GET|HEAD | `MDI_COUNTER_ISSUE` | Migrate to API |
| `updateCounter()` | `/api/counter-issue/update` | POST | `MDI_COUNTER_ISSUE` | Migrate to API |
| `refreshCounter()` | `/api/counter-issue/refresh` | POST | `MDI_COUNTER_ISSUE` | Migrate to API |

## `CountersController`

- Source: `app/Http/Controllers/CountersController.php` (162 lines)
- Public methods: **3**
- Tables touched: `barcode`, `counter`, `generali`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/counters` | GET|HEAD | `MDI_COUNTERS` | Migrate to API |
| `save()` | `/counters/save` | POST | `MDI_COUNTERS` | Migrate to API |
| `delete()` | `/counters/delete` | POST | `MDI_COUNTERS` | Migrate to API |

## `CountryCurrencyController`

- Source: `app/Http/Controllers/CountryCurrencyController.php` (292 lines)
- Public methods: **4**
- Tables touched: `country_currency_config`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/country-currency` | GET|HEAD | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `load()` | `/api/country-currency/load` | GET|HEAD | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `save()` | `/api/country-currency/save` | POST | `MDI_APPLICATION_SETTINGS` | Migrate to API |
| `configApi()` | `/api/country-currency/config` | GET|HEAD | `MDI_APPLICATION_SETTINGS` | Migrate to API |

## `CustomerBillwiseRcptController`

- Source: `app/Http/Controllers/CustomerBillwiseRcptController.php` (595 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clients`, `collection`, `daybook`, `daybookpart`, `daybookratewgt`, `generald`, `generali`, `generals`, `salesm`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/customer-billwise-rcpt` | GET|HEAD | `MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT` | Migrate to API |
| `api()` | `/api/accounts/customer-billwise-rcpt` | POST | `MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT` | Migrate to API |

## `CustomerCampaignController`

- Source: `app/Http/Controllers/CustomerCampaignController.php` (295 lines)
- Public methods: **2**
- Tables touched: `clients`, `clients_advanced`, `generald`, `generals`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/customer-campaign` | GET|HEAD | `MDI_CUSTOMER_CAMPAIGN` | Migrate to API |
| `recipients()` | `/api/customer-campaign/recipients` | GET|HEAD | `MDI_CUSTOMER_CAMPAIGN` | Migrate to API |

## `CustomerDataCheckController`

- Source: `app/Http/Controllers/CustomerDataCheckController.php` (824 lines)
- Public methods: **3**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/customers/data-check` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `data()` | `/api/customers/data-check` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `updateIssue()` | `/api/customers/data-check/update` | POST | `MDI_CUSTOMER` | Migrate to API |

## `CustomerOpBillsController`

- Source: `app/Http/Controllers/CustomerOpBillsController.php` (310 lines)
- Public methods: **5**
- Tables touched: `accountm`, `clients`, `generali`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/op-bill-creation/customers` | GET|HEAD | `MDI_OP_BILL_CREATION_CUSTOMERS` | Migrate to API |
| `lookupCustomer()` | `/op-bill-creation/customers/lookup-customer` | POST | `MDI_OP_BILL_CREATION_CUSTOMERS` | Migrate to API |
| `retrieveBills()` | `/op-bill-creation/customers/retrieve-bills` | POST | `MDI_OP_BILL_CREATION_CUSTOMERS` | Migrate to API |
| `searchCustomers()` | `/op-bill-creation/customers/search-customers` | POST | `MDI_OP_BILL_CREATION_CUSTOMERS` | Migrate to API |
| `save()` | `/op-bill-creation/customers/save` | POST | `MDI_OP_BILL_CREATION_CUSTOMERS` | Migrate to API |

## `CustomerPopupController`

- Source: `app/Http/Controllers/CustomerPopupController.php` (320 lines)
- Public methods: **10**
- Tables touched: `area`, `clients`, `clients_advanced`, `pcard`, `route`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `routesPage()` | `/customer/popup/routes` | GET|HEAD | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `routesRetrieve()` | `/customer/popup/routes/retrieve` | POST | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `routesSave()` | `/customer/popup/routes/save` | POST | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `areaPage()` | `/customer/popup/area` | GET|HEAD | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `areaRetrieve()` | `/customer/popup/area/retrieve` | POST | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `areaSave()` | `/customer/popup/area/save` | POST | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `pcardPage()` | `/customer/popup/pcard` | GET|HEAD | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `pcardRetrieve()` | `/customer/popup/pcard/retrieve` | POST | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `pcardSave()` | `/customer/popup/pcard/save` | POST | `MDI_CUSTOMER_POPUP` | Migrate to API |
| `advancedPage()` | `/customer/popup/advanced` | GET|HEAD | `MDI_CUSTOMER_POPUP` | Migrate to API |

## `CustomerReportsController`

- Source: `app/Http/Controllers/CustomerReportsController.php` (838 lines)
- Public methods: **22**
- Tables touched: `accountm`, `appoint`, `clients`, `clientsgrp`, `collection`, `daybook`, `daybookpart`, `route`, `salesd`, `salesm`, `userhist`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `creditBillIndex()` | `/customers/credit-bill-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `creditBillData()` | `/api/customers/credit-bill-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `summaryIndex()` | `/customers/summary` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `summaryData()` | `/api/customers/summary` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `receivedIndex()` | `/customers/received-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `receivedData()` | `/api/customers/received-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `paymentIndex()` | `/customers/payment-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `paymentData()` | `/api/customers/payment-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `salesSummaryIndex()` | `/customers/sales-summary` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `salesSummaryData()` | `/api/customers/sales-summary` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `billwiseDetailsIndex()` | `/customers/billwise-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `billwiseDetailsData()` | `/api/customers/billwise-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `billCollectionIndex()` | `/customers/bill-collection-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `billCollectionData()` | `/api/customers/bill-collection-details` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `duedateIndex()` | `/customers/duedate-report` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `duedateData()` | `/api/customers/duedate-report` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `partyHistoryIndex()` | `/customers/party-history` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `partyHistoryData()` | `/api/customers/party-history` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `visitReportIndex()` | `/customers/visit-report` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `visitReportData()` | `/api/customers/visit-report` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `customerListIndex()` | `/customers/list` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `customerListData()` | `/api/customers/list` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |

## `DailyStatementController`

- Source: `app/Http/Controllers/DailyStatementController.php` (466 lines)
- Public methods: **2**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `generali`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/daily-statement` | GET|HEAD | `MDI_ACCOUNTS_DAILY_STATEMENT` | Migrate to API |
| `api()` | `/api/accounts/daily-statement` | POST | `MDI_ACCOUNTS_DAILY_STATEMENT` | Migrate to API |

## `DayBookController`

- Source: `app/Http/Controllers/DayBookController.php` (589 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `generals`, `purchasem`, `purchaserm`, `salesm`, `salesrm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/daybook` | GET|HEAD | `MDI_DAYBOOK` | Migrate to API |

## `DaySummaryController`

- Source: `app/Http/Controllers/DaySummaryController.php` (525 lines)
- Public methods: **2**
- Tables touched: `daybook`, `items`, `orderd`, `orderm`, `purchased`, `purchasem`, `purchaserm`, `salesd`, `salesm`, `salesrm`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/day-summary` | GET|HEAD | `MDI_DAY_SUMMARY` | Migrate to API |
| `data()` | `/api/day-summary/data` | GET|HEAD | `MDI_DAY_SUMMARY` | Migrate to API |

## `DebitCreditNoteController`

- Source: `app/Http/Controllers/DebitCreditNoteController.php` (381 lines)
- Public methods: **2**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `generali`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/debit-credit-note` | GET|HEAD | `MDI_ACCOUNTS_DEBIT_CREDIT_NOTE` | Migrate to API |
| `api()` | `/api/accounts/debit-credit-note` | POST | `MDI_ACCOUNTS_DEBIT_CREDIT_NOTE` | Migrate to API |

## `DeliveryStatusReportController`

- Source: `app/Http/Controllers/DeliveryStatusReportController.php` (223 lines)
- Public methods: **4**
- Tables touched: `accountm`, `salesm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/delivery-status` | GET|HEAD | `MDI_DELIVERY_STATUS_REPORT` | Migrate to API |
| `lookups()` | `/api/delivery-status/lookups` | GET|HEAD | `MDI_DELIVERY_STATUS_REPORT` | Migrate to API |
| `data()` | `/api/delivery-status/data` | GET|HEAD | `MDI_DELIVERY_STATUS_REPORT` | Migrate to API |
| `updateStatus()` | `/api/delivery-status/update` | POST | `MDI_DELIVERY_STATUS_REPORT` | Migrate to API |

## `DenominationEntryController`

- Source: `app/Http/Controllers/DenominationEntryController.php` (111 lines)
- Public methods: **3**
- Tables touched: `accountm`, `daybook`, `denom_master`, `denom_trans`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/denomination-entry` | GET|HEAD | `MDI_ACCOUNTS_DENOMINATION_ENTRY` | Migrate to API |
| `load()` | `/api/denomination-entry/load` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/denomination-entry/save` | POST | _none_ | Migrate to API |

## `DenominationMasterController`

- Source: `app/Http/Controllers/DenominationMasterController.php` (176 lines)
- Public methods: **4**
- Tables touched: `denom_master`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/denomination-master` | GET|HEAD | `MDI_DENOMINATION_MASTER` | Migrate to API |
| `retrieve()` | `/denomination-master/retrieve` | POST | `MDI_DENOMINATION_MASTER` | Migrate to API |
| `save()` | `/denomination-master/save` | POST | `MDI_DENOMINATION_MASTER` | Migrate to API |
| `checkRef()` | `/denomination-master/check-ref` | POST | `MDI_DENOMINATION_MASTER` | Migrate to API |

## `DepositReportController`

- Source: `app/Http/Controllers/DepositReportController.php` (503 lines)
- Public methods: **10**
- Tables touched: `clients`, `items`, `smithd`, `smithm`, `wgtrcptpmnt`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `transactions()` | `/deposit-reports/transactions` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `transactionsData()` | `/api/deposit-reports/transactions/data` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `depositerLedger()` | `/deposit-reports/depositer-ledger` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `depositerLedgerData()` | `/api/deposit-reports/depositer-ledger/data` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `wgtAmtSummary()` | `/deposit-reports/wgt-amt-summary` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `wgtAmtSummaryData()` | `/api/deposit-reports/wgt-amt-summary/data` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `depositBook()` | `/deposit-reports/deposit-book` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `depositBookData()` | `/api/deposit-reports/deposit-book/data` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `wgtBalanceSummary()` | `/deposit-reports/wgt-balance-summary` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |
| `wgtBalanceSummaryData()` | `/api/deposit-reports/wgt-balance-summary/data` | GET|HEAD | `MDI_DEPOSIT_ANALYTICS` | Migrate to API |

## `DepositorsIntPostController`

- Source: `app/Http/Controllers/DepositorsIntPostController.php` (342 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgs`, `daybook`, `daybookpart`, `generali`, `sman`, `smithd`, `smithm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/depositors-int-post` | GET|HEAD | `MDI_DEPOSITORS_INT_POST` | Migrate to API |
| `api()` | `/api/depositors-int-post` | POST | `MDI_DEPOSITORS_INT_POST` | Migrate to API |

## `DiamondPurchaseBillController`

- Source: `app/Http/Controllers/DiamondPurchaseBillController.php` (1,615 lines)
- Public methods: **21**
- Tables touched: `accountm`, `barcode`, `clients`, `counter`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `mctable`, `purchased`, `purchased_dmddet`, `purchasem`, `purchaserd`, `purchaserm`, `salestype`, `sman`, `state`, `statestate`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/diamond-purchase/{mode?}` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `picker()` | `/diamond-purchase/picker/{action?}` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `pickerSearch()` | `/api/diamond-purchase/picker-search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `pickerResolve()` | `/api/diamond-purchase/picker-resolve` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `nextBillNo()` | `/api/diamond-purchase/next-number` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `supplierSearch()` | `/api/diamond-purchase/supplier-search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `createSupplier()` | `/api/diamond-purchase/create-supplier` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `supplierDetails()` | `/api/diamond-purchase/supplier-details` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `itemSearch()` | `/api/diamond-purchase/item-search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `itemLookup()` | `/api/diamond-purchase/item-lookup` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `recalc()` | `/api/diamond-purchase/recalc` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `save()` | `/api/diamond-purchase/save` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `get()` | `/api/diamond-purchase/get` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `prevBill()` | `/api/diamond-purchase/prev` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `nextBill()` | `/api/diamond-purchase/next` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `search()` | `/api/diamond-purchase/search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `cancelBill()` | `/api/diamond-purchase/cancel` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `reprint()` | `/api/diamond-purchase/reprint` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `rebuildAllDaybook()` | `/api/diamond-purchase/rebuild-daybook` | POST | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `barcodeLookup()` | `/api/diamond-purchase/barcode-lookup` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |
| `nextBarcode()` | `/api/diamond-purchase/next-barcode` | GET|HEAD | `MDI_DIAMOND_PURCHASE_BILL` | Migrate to API |

## `DiamondPurchaseReturnController`

- Source: `app/Http/Controllers/DiamondPurchaseReturnController.php` (1,215 lines)
- Public methods: **17**
- Tables touched: `barcode`, `barcode_dmddet`, `barcodedmd`, `clients`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `purchased`, `purchased_dmddet`, `purchaserd`, `purchaserm`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/diamond-purchase-return/{mode?}` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `picker()` | `/diamond-purchase-return/picker/{action?}` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `pickerSearch()` | `/api/diamond-purchase-return/picker-search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `pickerResolve()` | `/api/diamond-purchase-return/picker-resolve` | POST | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `nextBillNo()` | `/api/diamond-purchase-return/next-number` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `supplierSearch()` | `/api/diamond-purchase-return/supplier-search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `supplierDetails()` | `/api/diamond-purchase-return/supplier-details` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `itemSearch()` | `/api/diamond-purchase-return/item-search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `itemLookup()` | `/api/diamond-purchase-return/item-lookup` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `barcodeLookup()` | `/api/diamond-purchase-return/barcode-lookup` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `nextBarcode()` | `/api/diamond-purchase-return/next-barcode` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `save()` | `/api/diamond-purchase-return/save` | POST | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `get()` | `/api/diamond-purchase-return/get` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `prevBill()` | `/api/diamond-purchase-return/prev` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `nextBill()` | `/api/diamond-purchase-return/next` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `search()` | `/api/diamond-purchase-return/search` | GET|HEAD | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |
| `cancelBill()` | `/api/diamond-purchase-return/cancel` | POST | `MDI_DIAMOND_PURCHASE_RETURN` | Migrate to API |

## `DiamondStoneStockController`

- Source: `app/Http/Controllers/DiamondStoneStockController.php` (184 lines)
- Public methods: **1**
- Tables touched: `barcode`, `barcode_dmddet`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/diamond-stone-stock` | GET|HEAD | `MDI_BARCODE_REPORTS` | Migrate to API |

## `EInvoiceRegisterController`

- Source: `app/Http/Controllers/EInvoiceRegisterController.php` (634 lines)
- Public methods: **8**
- Tables touched: `e_invoices`, `salesd`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/e-invoice-register` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `data()` | `/api/e-invoice-register/data` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `details()` | `/api/e-invoice-register/details` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `reprint()` | `/api/e-invoice-register/reprint` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `lookupIrn()` | `/api/e-invoice-register/irn-lookup` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `pdf()` | `/e-invoice-pdf` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `printView()` | `/e-invoice-print` | GET|HEAD | `MDI_EINVOICE_REGISTER` | Migrate to API |
| `cancel()` | `/api/e-invoice-register/cancel` | POST | `MDI_EINVOICE_REGISTER` | Migrate to API |

## `ExpenseVoucherEntryController`

- Source: `app/Http/Controllers/ExpenseVoucherEntryController.php` (467 lines)
- Public methods: **10**
- Tables touched: `clients`, `daybook`, `daybookpart`, `generali`, `generals`, `purchasem`, `salestype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/expense-voucher-entry` | GET|HEAD | `MDI_ACCOUNTS_EXPENSE_VOUCHER_ENTRY` | Migrate to API |
| `loadBillTypes()` | `/api/expense-voucher/bill-types` | GET|HEAD | _none_ | Migrate to API |
| `defaults()` | `/api/expense-voucher/defaults` | GET|HEAD | _none_ | Migrate to API |
| `nextDoc()` | `/api/expense-voucher/next-doc` | GET|HEAD | _none_ | Migrate to API |
| `lookupParty()` | `/api/expense-voucher/lookup-party` | GET|HEAD | _none_ | Migrate to API |
| `searchParty()` | `/api/expense-voucher/search-party` | GET|HEAD | _none_ | Migrate to API |
| `searchAccount()` | `/api/expense-voucher/search-account` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/expense-voucher/save` | POST | _none_ | Migrate to API |
| `get()` | `/api/expense-voucher/get` | GET|HEAD | _none_ | Migrate to API |
| `search()` | `/api/expense-voucher/search` | GET|HEAD | _none_ | Migrate to API |

## `ExtraAmtReportController`

- Source: `app/Http/Controllers/ExtraAmtReportController.php` (169 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgs`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/extra-amt-report` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |
| `data()` | `/api/extra-amt-report/data` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |

## `FinancialStatementController`

- Source: `app/Http/Controllers/FinancialStatementController.php` (549 lines)
- Public methods: **2**
- Tables touched: `accountg`, `accountm`, `daybook`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/reports/financial-statements` | GET|HEAD | `MDI_FINANCIAL_STATEMENTS` | Migrate to API |
| `api()` | `/api/reports/financial-statements` | POST | `MDI_FINANCIAL_STATEMENTS` | Migrate to API |

## `GiftTableController`

- Source: `app/Http/Controllers/GiftTableController.php` (123 lines)
- Public methods: **2**
- Tables touched: _none directly_
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/gift-table` | GET|HEAD | `MDI_GIFT_TABLE` | Migrate to API |
| `save()` | `/gift-table/save` | POST | `MDI_GIFT_TABLE` | Migrate to API |

## `GoldLoanController`

- Source: `app/Http/Controllers/GoldLoanController.php` (278 lines)
- Public methods: **8**
- Tables touched: `clients`, `loan`, `loan_items`, `loancolln`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/gold-loan` | GET|HEAD | `MDI_GOLD_LOAN` | Migrate to API |
| `report()` | `/gold-loan/report` | GET|HEAD | `MDI_GOLD_LOAN` | Migrate to API |
| `load()` | **no route** | — | _none_ | Verify: internal helper or dead code — see notes |
| `save()` | `/api/gold-loan/save` | POST | `MDI_GOLD_LOAN` | Migrate to API |
| `addCollection()` | `/api/gold-loan/collection` | POST | `MDI_GOLD_LOAN` | Migrate to API |
| `interestCalc()` | `/api/gold-loan/interest-calc` | POST | `MDI_GOLD_LOAN` | Migrate to API |
| `reportData()` | `/api/gold-loan/report` | GET|HEAD | `MDI_GOLD_LOAN` | Migrate to API |
| `customerSearch()` | `/api/gold-loan/customer-search` | GET|HEAD | `MDI_GOLD_LOAN` | Migrate to API |

## `GoldRateStoryController`

- Source: `app/Http/Controllers/GoldRateStoryController.php` (132 lines)
- Public methods: **2**
- Tables touched: `generald`, `generals`, `ratehistory`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/gold-rate-story` | GET|HEAD | `MDI_GOLD_RATE_STORY` | Migrate to API |
| `data()` | `/api/gold-rate-story/data` | GET|HEAD | `MDI_GOLD_RATE_STORY` | Migrate to API |

## `GoldsmithNewWorkNoteController`

- Source: `app/Http/Controllers/GoldsmithNewWorkNoteController.php` (174 lines)
- Public methods: **3**
- Tables touched: `clients`, `items`, `smithnewwrk`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `list()` | `/api/goldsmith-new-work-note/list` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/goldsmith-new-work-note/save` | POST | _none_ | Migrate to API |
| `delete()` | `/api/goldsmith-new-work-note/delete` | POST | _none_ | Migrate to API |

## `GoldsmithTransactionController`

- Source: `app/Http/Controllers/GoldsmithTransactionController.php` (1,481 lines)
- Public methods: **18**
- Tables touched: `accountm`, `barcode`, `clients`, `clientsgs`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `itemadj`, `items`, `itemsstk`, `sman`, `smithd`, `smithm`, `state`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `picker()` | `/goldsmith-transactions-picker/{action?}` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `index()` | `/goldsmith-transactions`, `/goldsmith-transactions/{mode}` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `pickerSearch()` | `/api/goldsmith-transactions/picker-search` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `pickerResolve()` | `/api/goldsmith-transactions/picker-resolve` | POST | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `nextNumber()` | `/api/goldsmith-transactions/next-number` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `get()` | `/api/goldsmith-transactions/get` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `printView()` | `/goldsmith-transactions-print` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `save()` | `/api/goldsmith-transactions/save` | POST | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `prev()` | `/api/goldsmith-transactions/prev` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `next()` | `/api/goldsmith-transactions/next` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `delete()` | `/api/goldsmith-transactions/delete` | POST | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `balance()` | `/api/goldsmith-transactions/balance` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `itemHelp()` | `/api/goldsmith-transactions/item-help` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `itemInfo()` | `/api/goldsmith-transactions/item-info` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `clientHelp()` | `/api/goldsmith-transactions/client-help` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `barcodeInfo()` | `/api/goldsmith-transactions/barcode-info` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `interestPostingShow()` | `/api/goldsmith-transactions/interest-posting/show` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `interestPostingSave()` | `/api/goldsmith-transactions/interest-posting/save` | POST | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |

## `GoldsmithTransactionsController`

- Source: `app/Http/Controllers/GoldsmithTransactionsController.php` (413 lines)
- Public methods: **3**
- Tables touched: `clients`, `clientsgs`, `daybook`, `daybookpart`, `items`, `smithd`, `smithm`, `smithsusp`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/goldsmith-transactions-report` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `lookups()` | `/api/goldsmith-transactions/lookups` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |
| `data()` | `/api/goldsmith-transactions/data` | GET|HEAD | `MDI_GOLDSMITH_TRANSACTIONS` | Migrate to API |

## `GroupAccountSummaryController`

- Source: `app/Http/Controllers/GroupAccountSummaryController.php` (280 lines)
- Public methods: **1**
- Tables touched: `accountg`, `accountm`, `clients`, `daybook`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/group-ac-summary` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `GroupAmtAllocationController`

- Source: `app/Http/Controllers/GroupAmtAllocationController.php` (272 lines)
- Public methods: **6**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `generali`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/group-amt-allocation` | GET|HEAD | `MDI_ACCOUNTS_GROUP_AMT_ALLOCATION` | Migrate to API |
| `groups()` | `/api/group-amt-allocation/groups` | GET|HEAD | _none_ | Migrate to API |
| `searchAccount()` | `/api/group-amt-allocation/search-account` | GET|HEAD | _none_ | Migrate to API |
| `show()` | `/api/group-amt-allocation/show` | GET|HEAD | _none_ | Migrate to API |
| `setDef()` | `/api/group-amt-allocation/set-def` | POST | _none_ | Migrate to API |
| `save()` | `/api/group-amt-allocation/save` | POST | _none_ | Migrate to API |

## `GroupLedgerController`

- Source: `app/Http/Controllers/GroupLedgerController.php` (265 lines)
- Public methods: **1**
- Tables touched: `accountg`, `accountm`, `daybook`, `daybookpart`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/group-ledger` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `GroupwiseExpandedListController`

- Source: `app/Http/Controllers/GroupwiseExpandedListController.php` (489 lines)
- Public methods: **1**
- Tables touched: `accountg`, `accountm`, `clients`, `daybook`, `daybookpart`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/groupwise-expanded-list` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `GstrReportController`

- Source: `app/Http/Controllers/GstrReportController.php` (279 lines)
- Public methods: **2**
- Tables touched: `generals`, `purchasem`, `sales_bills`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/gstr-reports` | GET|HEAD | `MDI_GSTR_REPORTS` | Migrate to API |
| `data()` | `/api/gstr/data` | GET|HEAD | `MDI_GSTR_REPORTS` | Migrate to API |

## `HallmarkController`

- Source: `app/Http/Controllers/HallmarkController.php` (183 lines)
- Public methods: **7**
- Tables touched: `hallmark_records`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/hallmark` | GET|HEAD | `MDI_HALLMARK` | Migrate to API |
| `load()` | `/api/hallmark/load` | GET|HEAD | `MDI_HALLMARK` | Migrate to API |
| `save()` | `/api/hallmark/save` | POST | `MDI_HALLMARK` | Migrate to API |
| `delete()` | `/api/hallmark/delete` | POST | `MDI_HALLMARK` | Migrate to API |
| `checkHuid()` | `/api/hallmark/check-huid` | GET|HEAD | `MDI_HALLMARK` | Migrate to API |
| `batches()` | `/api/hallmark/batches` | GET|HEAD | `MDI_HALLMARK` | Migrate to API |
| `bisCentres()` | **no route** | — | _none_ | Verify: internal helper or dead code — see notes |

## `IntegrityCheckController`

- Source: `app/Http/Controllers/IntegrityCheckController.php` (155 lines)
- Public methods: **2**
- Tables touched: `accountg`, `accountgbs`, `accountm`, `daybook`, `daybookpart`, `items`, `itemsstk`, `purchasem`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | **no route** | — | _none_ | Verify: internal helper or dead code — see notes |
| `run()` | **no route** | — | _none_ | Verify: internal helper or dead code — see notes |

## `IntegrityCheckingController`

- Source: `app/Http/Controllers/IntegrityCheckingController.php` (256 lines)
- Public methods: **2**
- Tables touched: `accountg`, `accountgbs`, `accountm`, `daybook`, `items`, `purchasem`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/integrity-checking` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |
| `check()` | `/api/integrity-checking/check` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `ItemAdjustmentController`

- Source: `app/Http/Controllers/ItemAdjustmentController.php` (1,773 lines)
- Public methods: **21**
- Tables touched: `barcode`, `delpart`, `generali`, `itemadj`, `itemgrp`, `items`, `itemsstk`, `sman`, `stktype`, `wgtrcptpmnt`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/item-stock-adjustment` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `multi()` | `/item-stock-adjustment-multi` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `addLess()` | `/item-stock-add-less` | GET|HEAD | `MDI_ITEM_STOCK_ADD_LESS` | Migrate to API |
| `addLessReport()` | `/item-add-less-report` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `addLessReportData()` | `/api/item-add-less-report/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `stockAdjustment()` | `/item-stock-adjustment-compare` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `item()` | `/api/item-stock-adjustment/item` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `itemSearch()` | `/api/item-stock-adjustment/item-search` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `barcode()` | `/api/item-stock-adjustment/barcode` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `save()` | `/api/item-stock-adjustment/save` | POST | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `bcSummary()` | `/api/item-stock-adjustment-multi/bc-summary` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `saveMulti()` | `/api/item-stock-adjustment-multi/save` | POST | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `saveAddLess()` | `/api/item-stock-add-less/save` | POST | `MDI_ITEM_STOCK_ADD_LESS` | Migrate to API |
| `stockAdjustmentData()` | `/api/item-stock-adjustment/compare` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `saveStockAdjustment()` | `/api/item-stock-adjustment/compare/save` | POST | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `editCancel()` | `/item-stock-adjustment-edit-cancel` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `report()` | `/item-adjustment-report` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `reportData()` | `/api/item-adjustment-report/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `listAdjustments()` | `/api/item-stock-adjustment/list` | GET|HEAD | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `updateAdjustment()` | `/api/item-stock-adjustment/update` | POST | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |
| `cancelAdjustment()` | `/api/item-stock-adjustment/cancel` | POST | `MDI_ITEM_STOCK_ADJUSTMENT` | Migrate to API |

## `ItemCatalogueController`

- Source: `app/Http/Controllers/ItemCatalogueController.php` (233 lines)
- Public methods: **7**
- Tables touched: `generals`, `item_images`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/catalogue` | GET|HEAD | `MDI_CATALOGUE` | Migrate to API |
| `gallery()` | `/catalogue/gallery` | GET|HEAD | `MDI_CATALOGUE` | Migrate to API |
| `list()` | **no route** | — | _none_ | Verify: internal helper or dead code — see notes |
| `upload()` | `/api/catalogue/upload` | POST | `MDI_CATALOGUE` | Migrate to API |
| `delete()` | `/api/catalogue/delete` | POST | `MDI_CATALOGUE` | Migrate to API |
| `setPrimary()` | `/api/catalogue/set-primary` | POST | `MDI_CATALOGUE` | Migrate to API |
| `galleryData()` | `/api/catalogue/gallery` | GET|HEAD | `MDI_CATALOGUE` | Migrate to API |

## `ItemGroupController`

- Source: `app/Http/Controllers/ItemGroupController.php` (196 lines)
- Public methods: **2**
- Tables touched: `itemgrp`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/groups` | GET|HEAD | `MDI_GROUPS` | Migrate to API |
| `save()` | `/groups/save` | POST | `MDI_GROUPS` | Migrate to API |

## `ItemHelpController`

- Source: `app/Http/Controllers/ItemHelpController.php` (52 lines)
- Public methods: **1**
- Tables touched: `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/item-help` | GET|HEAD | `MDI_ITEM_HELP` | Migrate to API |

## `ItemMasterController`

- Source: `app/Http/Controllers/ItemMasterController.php` (557 lines)
- Public methods: **8**
- Tables touched: `clients`, `itemadj`, `itemqtype`, `items`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/item-master` | GET|HEAD | `MDI_ITEM_MASTER` | Migrate to API |
| `options()` | `/item-master/options` | GET|HEAD | `MDI_ITEM_MASTER` | Migrate to API |
| `search()` | `/item-master/search` | GET|HEAD | `MDI_ITEM_MASTER` | Migrate to API |
| `getItem()` | `/item-master/get-item` | POST | `MDI_ITEM_MASTER` | Migrate to API |
| `save()` | `/item-master/save` | POST | `MDI_ITEM_MASTER` | Migrate to API |
| `delete()` | `/item-master/delete` | POST | `MDI_ITEM_MASTER` | Migrate to API |
| `codeExists()` | `/item-master/code-exists` | POST | `MDI_ITEM_MASTER` | Migrate to API |
| `renameCode()` | `/item-master/rename-code` | POST | `MDI_ITEM_MASTER` | Migrate to API |

## `ItemMovementController`

- Source: `app/Http/Controllers/ItemMovementController.php` (108 lines)
- Public methods: **2**
- Tables touched: `items`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/item-movement` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `data()` | `/api/item-movement/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |

## `ItemPurityTypeController`

- Source: `app/Http/Controllers/ItemPurityTypeController.php` (261 lines)
- Public methods: **3**
- Tables touched: `itemsqtype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purity-type` | GET|HEAD | `MDI_PURITY_TYPE` | Migrate to API |
| `checkDelete()` | `/purity-type/check-delete` | POST | `MDI_PURITY_TYPE` | Migrate to API |
| `save()` | `/purity-type/save` | POST | `MDI_PURITY_TYPE` | Migrate to API |

## `ItemReportsController`

- Source: `app/Http/Controllers/ItemReportsController.php` (290 lines)
- Public methods: **14**
- Tables touched: `clients`, `itemadjverify`, `items`, `itemsstk`, `modelm`, `ratehistory`, `salesd`, `salesm`, `stktype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `itemRate()` | `/item-rate-report` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `itemRateData()` | `/api/item-rate-report/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `costList()` | `/cost-list` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `costListData()` | `/api/cost-list/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `rateHistory()` | `/rate-history` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `rateHistoryData()` | `/api/rate-history/data` | GET|HEAD | _none_ | Migrate to API |
| `modelTransfer()` | `/model-transfer-report` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `modelTransferData()` | `/api/model-transfer-report/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `stoneTransAnalysis()` | `/stone-trans-analysis` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `stoneTransData()` | `/api/stone-trans-analysis/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `transRa()` | `/trans-ra-report` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `transRaData()` | `/api/trans-ra-report/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `itemStockPartyWgt()` | `/item-stock-party-wgt-report` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `itemStockPartyWgtData()` | `/api/item-stock-party-wgt-report/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |

## `ItemSubGroupController`

- Source: `app/Http/Controllers/ItemSubGroupController.php` (167 lines)
- Public methods: **3**
- Tables touched: `barcode`, `itemsubgrp`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sub-groups` | GET|HEAD | `MDI_SUB_GROUPS` | Migrate to API |
| `save()` | `/sub-groups/save` | POST | `MDI_SUB_GROUPS` | Migrate to API |
| `delete()` | `/sub-groups/delete` | POST | `MDI_SUB_GROUPS` | Migrate to API |

## `ItemTempController`

- Source: `app/Http/Controllers/ItemTempController.php` (300 lines)
- Public methods: **6**
- Tables touched: `items`, `itemstmp`, `orderm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/item-temp` | GET|HEAD | `MDI_ITEM_TEMP` | Migrate to API |
| `itemDetails()` | `/item-temp/item-details` | POST | `MDI_ITEM_TEMP` | Migrate to API |
| `checkDuplicate()` | `/item-temp/check-duplicate` | POST | `MDI_ITEM_TEMP` | Migrate to API |
| `checkDelete()` | `/item-temp/check-delete` | POST | `MDI_ITEM_TEMP` | Migrate to API |
| `save()` | `/item-temp/save` | POST | `MDI_ITEM_TEMP` | Migrate to API |
| `delete()` | `/item-temp/delete` | POST | `MDI_ITEM_TEMP` | Migrate to API |

## `ItemwiseProfitController`

- Source: `app/Http/Controllers/ItemwiseProfitController.php` (89 lines)
- Public methods: **2**
- Tables touched: `items`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/itemwise-profit` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |
| `data()` | `/api/itemwise-profit/data` | GET|HEAD | `MDI_INVENTORY_REPORTS` | Migrate to API |

## `JewelSummaryController`

- Source: `app/Http/Controllers/JewelSummaryController.php` (315 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clients`, `daybook`, `purchased`, `purchasem`, `purchaserd`, `purchaserm`, `salesd`, `salesm`, `salesrd`, `salesrm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/jewel-summary` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |
| `data()` | `/api/jewel-summary/data` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |

## `JewlProfitReportController`

- Source: `app/Http/Controllers/JewlProfitReportController.php` (149 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgs`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/jewl-profit-report` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |
| `data()` | `/api/jewl-profit-report/data` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |

## `JewlRepEmailController`

- Source: `app/Http/Controllers/JewlRepEmailController.php` (230 lines)
- Public methods: **3**
- Tables touched: `clients`, `clientsgs`, `items`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/jewl-rep-email` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |
| `data()` | `/api/jewl-rep-email/data` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |
| `lookup()` | `/api/jewl-rep-email/lookup` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |

## `JewlleryBookController`

- Source: `app/Http/Controllers/JewlleryBookController.php` (283 lines)
- Public methods: **3**
- Tables touched: `counter`, `incharge`, `items`, `salesd`, `salesm`, `salestype`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/jewllery-book` | GET|HEAD | `MDI_JEWLLERY_BOOK` | Migrate to API |
| `lookups()` | `/api/jewllery-book/lookups` | GET|HEAD | `MDI_JEWLLERY_BOOK` | Migrate to API |
| `data()` | `/api/jewllery-book/data` | GET|HEAD | `MDI_JEWLLERY_BOOK` | Migrate to API |

## `JournalController`

- Source: `app/Http/Controllers/JournalController.php` (530 lines)
- Public methods: **2**
- Tables touched: `accountm`, `collection`, `daybook`, `daybookpart`, `daybookratewgt`, `generali`, `kuricolln`, `kurifinishdet`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/journal` | GET|HEAD | `MDI_ACCOUNTS_JOURNAL` | Migrate to API |
| `api()` | `/api/accounts/journal` | POST | `MDI_ACCOUNTS_JOURNAL` | Migrate to API |

## `JournalReportController`

- Source: `app/Http/Controllers/JournalReportController.php` (130 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`, `daybookpart`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/journal-report` | GET|HEAD | `MDI_ACCOUNTS_JOURNAL` | Migrate to API |

## `KuriCollectionController`

- Source: `app/Http/Controllers/KuriCollectionController.php` (698 lines)
- Public methods: **7**
- Tables touched: `accountm`, `clients`, `clients_kuridet`, `daybook`, `daybookpart`, `generali`, `generals`, `kuricolln`, `ratehistory`, `sman`, `userd`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/kuri-collection` | GET|HEAD | `MDI_SCHEME_COLLECTION` | Migrate to API |
| `init()` | `/api/kuri-collection/init` | POST | `MDI_SCHEME_COLLECTION` | Migrate to API |
| `partySearch()` | `/api/kuri-collection/party-search` | POST | `MDI_SCHEME_COLLECTION` | Migrate to API |
| `partyLookup()` | `/api/kuri-collection/party-lookup` | POST | `MDI_SCHEME_COLLECTION` | Migrate to API |
| `load()` | `/api/kuri-collection/load` | POST | `MDI_SCHEME_COLLECTION` | Migrate to API |
| `save()` | `/api/kuri-collection/save` | POST | `MDI_SCHEME_COLLECTION` | Migrate to API |
| `delete()` | `/api/kuri-collection/delete` | POST | `MDI_SCHEME_COLLECTION` | Migrate to API |

## `KuriDetailsController`

- Source: `app/Http/Controllers/KuriDetailsController.php` (311 lines)
- Public methods: **6**
- Tables touched: `clients`, `clients_kuridet`, `clientsgrp`, `clientsroute`, `kuricolln`, `kuritype`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/kuri-details` | GET|HEAD | `MDI_KURI_DETAILS` | Migrate to API |
| `search()` | `/api/kuri-details/search` | POST | `MDI_KURI_DETAILS` | Migrate to API |
| `load()` | `/api/kuri-details/load` | POST | `MDI_KURI_DETAILS` | Migrate to API |
| `nextCode()` | `/api/kuri-details/next-code` | POST | `MDI_KURI_DETAILS` | Migrate to API |
| `save()` | `/api/kuri-details/save` | POST | `MDI_KURI_DETAILS` | Migrate to API |
| `delete()` | `/api/kuri-details/delete` | POST | `MDI_KURI_DETAILS` | Migrate to API |

## `KuriFinishController`

- Source: `app/Http/Controllers/KuriFinishController.php` (569 lines)
- Public methods: **4**
- Tables touched: `clients`, `clients_kuridet`, `daybook`, `daybookpart`, `generali`, `kuricolln`, `kurifinishdet`, `kuritype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `closeScheme()` | `/kuri-finish/close-scheme` | GET|HEAD | `MDI_SCHEME_CLOSE` | Migrate to API |
| `draw()` | `/kuri-finish/draw` | GET|HEAD | `MDI_SCHEME_CLOSE` | Migrate to API |
| `refund()` | `/kuri-finish/refund` | GET|HEAD | `MDI_SCHEME_REFUND` | Migrate to API |
| `api()` | `/api/kuri-finish` | POST | _none_ | Migrate to API |

## `KuriIntPostController`

- Source: `app/Http/Controllers/KuriIntPostController.php` (294 lines)
- Public methods: **2**
- Tables touched: `clients`, `daybook`, `daybookpart`, `generali`, `kuricolln`, `kuriint`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/kuri-int-post` | GET|HEAD | `MDI_SCHEME_INTEREST` | Migrate to API |
| `api()` | `/api/kuri-int-post` | POST | `MDI_SCHEME_INTEREST` | Migrate to API |

## `KuriTypeMasterController`

- Source: `app/Http/Controllers/KuriTypeMasterController.php` (120 lines)
- Public methods: **5**
- Tables touched: `clients_kuridet`, `kuritype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/kuri-type-master` | GET|HEAD | `MDI_KURI_TYPE_MASTER` | Migrate to API |
| `load()` | `/api/kuri-type-master/load` | GET|HEAD | `MDI_KURI_TYPE_MASTER` | Migrate to API |
| `save()` | `/api/kuri-type-master/save` | POST | `MDI_KURI_TYPE_MASTER` | Migrate to API |
| `getType()` | `/api/kuri-type-master/get-type` | POST | `MDI_KURI_TYPE_MASTER` | Migrate to API |
| `checkUsage()` | `/api/kuri-type-master/check-usage` | POST | `MDI_KURI_TYPE_MASTER` | Migrate to API |

## `MCProfitReportController`

- Source: `app/Http/Controllers/MCProfitReportController.php` (299 lines)
- Public methods: **3**
- Tables touched: `incharge`, `items`, `salesd`, `salesm`, `salesrd`, `salesrm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/mc-profit` | GET|HEAD | `MDI_MC_PROFIT` | Migrate to API |
| `lookups()` | `/api/mc-profit/lookups` | GET|HEAD | `MDI_MC_PROFIT` | Migrate to API |
| `data()` | `/api/mc-profit/data` | GET|HEAD | `MDI_MC_PROFIT` | Migrate to API |

## `MCTableController`

- Source: `app/Http/Controllers/MCTableController.php` (244 lines)
- Public methods: **8**
- Tables touched: `itemqtype`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/mctable` | GET|HEAD | `MDI_MC_TABLE` | Migrate to API |
| `getItem()` | `/mctable/get-item` | POST | `MDI_MC_TABLE` | Migrate to API |
| `getMCTable()` | `/mctable/get-mctable` | POST | `MDI_MC_TABLE` | Migrate to API |
| `getItemTypes()` | `/mctable/item-types` | POST | `MDI_MC_TABLE` | Migrate to API |
| `getItemsList()` | `/mctable/items-list` | GET|HEAD | `MDI_MC_TABLE` | Migrate to API |
| `save()` | `/mctable/save` | POST | `MDI_MC_TABLE` | Migrate to API |
| `deleteAll()` | `/mctable/delete-all` | POST | `MDI_MC_TABLE` | Migrate to API |
| `findMCForWeight()` | `/mctable/find-mc` | POST | `MDI_MC_TABLE` | Migrate to API |

## `MarkedListController`

- Source: `app/Http/Controllers/MarkedListController.php` (186 lines)
- Public methods: **3**
- Tables touched: `items`, `salesd`, `salesm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/marked-list` | GET|HEAD | `MDI_MARKED_LIST` | Migrate to API |
| `lookups()` | `/api/marked-list/lookups` | GET|HEAD | `MDI_MARKED_LIST` | Migrate to API |
| `data()` | `/api/marked-list/data` | GET|HEAD | `MDI_MARKED_LIST` | Migrate to API |

## `ModelMasterController`

- Source: `app/Http/Controllers/ModelMasterController.php` (179 lines)
- Public methods: **5**
- Tables touched: _none directly_
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/models` | GET|HEAD | `MDI_MODEL_MASTER` | Migrate to API |
| `getByType()` | `/models/get-by-type` | POST | `MDI_MODEL_MASTER` | Migrate to API |
| `save()` | `/models/save` | POST | `MDI_MODEL_MASTER` | Migrate to API |
| `delete()` | `/models/delete` | POST | `MDI_MODEL_MASTER` | Migrate to API |
| `checkDuplicate()` | `/models/check-duplicate` | POST | `MDI_MODEL_MASTER` | Migrate to API |

## `MonthlySalesReportController`

- Source: `app/Http/Controllers/MonthlySalesReportController.php` (253 lines)
- Public methods: **2**
- Tables touched: `salesm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/monthly-sales-report` | GET|HEAD | `MDI_MONTHLY_SALES_REPORT` | Migrate to API |
| `data()` | `/api/monthly-sales-report/data` | GET|HEAD | `MDI_MONTHLY_SALES_REPORT` | Migrate to API |

## `NativeAuthController`

- Source: `app/Http/Controllers/NativeAuthController.php` (274 lines)
- Public methods: **3**
- Tables touched: `generals`, `userd`, `userhist`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `showLogin()` | `/login` | GET|HEAD, POST | _none_ | Migrate to API |
| `login()` | `/login` | GET|HEAD, POST | _none_ | Migrate to API |
| `logout()` | `/logout` | GET|HEAD | _none_ | Migrate to API |

## `NativeCustomerController`

- Source: `app/Http/Controllers/NativeCustomerController.php` (1,587 lines)
- Public methods: **13**
- Tables touched: `accountg`, `accountgbs`, `accountm`, `area`, `clients`, `clients_advanced`, `clients_kuridet`, `clientsgs`, `clientspict`, `daybook`, `generali`, `generals`, `route`, `sman`, `state`, `statestate`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/customer` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `add()` | `/customer/add` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `edit()` | `/customer/edit` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `deletePage()` | `/customer/delete` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `picture()` | `/customer/picture` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `nextCode()` | `/api/customer/next-code` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `get()` | `/api/customer/get` | GET|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `checkPhone()` | `/api/customer/check-phone` | GET|POST|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `checkIdNo()` | `/api/customer/check-idno` | GET|POST|HEAD | `MDI_CUSTOMER` | Migrate to API |
| `save()` | `/api/customer/save` | POST | `MDI_CUSTOMER` | Migrate to API |
| `delete()` | `/api/customer/delete` | POST | `MDI_CUSTOMER` | Migrate to API |
| `importCsv()` | `/customer/import` | POST | `MDI_CUSTOMER` | Migrate to API |
| `syncList()` | `/customer/sync-list` | POST | `MDI_CUSTOMER` | Migrate to API |

## `NativeDashboardController`

- Source: `app/Http/Controllers/NativeDashboardController.php` (836 lines)
- Public methods: **1**
- Tables touched: `accountm`, `clients`, `daybook`, `generald`, `generals`, `items`, `purchased`, `purchasem`, `salesd`, `salesm`, `salesrd`, `salesrm`, `userd`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/dashboard` | GET|HEAD | `MDI_DASHBOARD` | Migrate to API |

## `NativeStatesController`

- Source: `app/Http/Controllers/NativeStatesController.php` (254 lines)
- Public methods: **2**
- Tables touched: `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/states-adding` | GET|HEAD | `MDI_STATES_ADDING` | Migrate to API |
| `api()` | `/api/states-adding` | GET|POST|HEAD | `MDI_STATES_ADDING` | Migrate to API |

## `NetSalesReportController`

- Source: `app/Http/Controllers/NetSalesReportController.php` (311 lines)
- Public methods: **3**
- Tables touched: `accountm`, `counter`, `incharge`, `salesm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/net-sales` | GET|HEAD | `MDI_NET_SALES_REPORT` | Migrate to API |
| `lookups()` | `/api/net-sales/lookups` | GET|HEAD | `MDI_NET_SALES_REPORT` | Migrate to API |
| `data()` | `/api/net-sales/data` | GET|HEAD | `MDI_NET_SALES_REPORT` | Migrate to API |

## `NonTransactionalDaysReportController`

- Source: `app/Http/Controllers/NonTransactionalDaysReportController.php` (124 lines)
- Public methods: **1**
- Tables touched: `daybook`, `smithm`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/non-transactional-days-report` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `OrderAdvanceAfterController`

- Source: `app/Http/Controllers/OrderAdvanceAfterController.php` (886 lines)
- Public methods: **12**
- Tables touched: `accountm`, `advafter`, `clients`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `orderdga`, `orderm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-advance-after/{mode?}` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `orderSearch()` | `/api/order-advance-after/order-search` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `orderLookup()` | `/api/order-advance-after/order-lookup` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `itemLookup()` | `/api/order-advance-after/item-lookup` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `itemSearch()` | `/api/order-advance-after/item-search` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `save()` | `/api/order-advance-after/save` | POST | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `get()` | `/api/order-advance-after/get` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `search()` | `/api/order-advance-after/search` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `delete()` | `/api/order-advance-after/delete` | POST | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `prevBill()` | `/api/order-advance-after/prev` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `nextBill()` | `/api/order-advance-after/next` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |
| `receipt()` | `/order-advance-after-receipt` | GET|HEAD | `MDI_ORDER_ADVANCE_AFTER` | Migrate to API |

## `OrderAdvanceAfterReportController`

- Source: `app/Http/Controllers/OrderAdvanceAfterReportController.php` (95 lines)
- Public methods: **1**
- Tables touched: `advafter`, `counter`, `orderm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | **no route** | — | _none_ | Verify: internal helper or dead code — see notes |

## `OrderAdvanceReportController`

- Source: `app/Http/Controllers/OrderAdvanceReportController.php` (114 lines)
- Public methods: **1**
- Tables touched: `advafter`, `counter`, `orderm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-advance-report` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderBillController`

- Source: `app/Http/Controllers/OrderBillController.php` (2,005 lines)
- Public methods: **17**
- Tables touched: `accountm`, `advafter`, `clients`, `counter`, `daybook`, `daybookpart`, `delpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `oglist`, `orderd`, `orderdga`, `orderm`, `ordermodel`, `pdclist`, `purchased`, `purchasem`, `salesm`, `salesrd`, `salesrm`, `sman`, `smithnewwrk`, `stkandprofit`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `editPicker()` | `/order-bill/edit-picker` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `searchEditOrders()` | `/api/order-bill/edit-search` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `resolveOrderAction()` | `/api/order-bill/action-resolve` | POST | `MDI_ORDER_BILL` | Migrate to API |
| `index()` | `/order-bill/{mode?}` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `printView()` | `/order-bill/print` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `nextBillNo()` | `/api/order-bill/next-number` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `customerSearch()` | `/api/order-bill/customer-search` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `customerDetails()` | `/api/order-bill/customer-details` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `itemSearch()` | `/api/order-bill/item-search` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `itemLookup()` | `/api/order-bill/item-lookup` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `recalc()` | `/api/order-bill/recalc` | POST | `MDI_ORDER_BILL` | Migrate to API |
| `save()` | `/api/order-bill/save` | POST | `MDI_ORDER_BILL` | Migrate to API |
| `get()` | `/api/order-bill/get` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `prevBill()` | `/api/order-bill/prev` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `nextBill()` | `/api/order-bill/next` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `search()` | `/api/order-bill/search` | GET|HEAD | `MDI_ORDER_BILL` | Migrate to API |
| `cancelBill()` | `/api/order-bill/cancel` | POST | `MDI_ORDER_BILL` | Migrate to API |

## `OrderBlockController`

- Source: `app/Http/Controllers/OrderBlockController.php` (167 lines)
- Public methods: **4**
- Tables touched: `generals`, `orderm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-block` | GET|HEAD | `MDI_ORDER_BLOCK` | Migrate to API |
| `searchOrders()` | `/api/order-block/search` | GET|HEAD | `MDI_ORDER_BLOCK` | Migrate to API |
| `getOrder()` | `/api/order-block/get` | GET|HEAD | `MDI_ORDER_BLOCK` | Migrate to API |
| `toggleBlock()` | `/api/order-block/toggle` | POST | `MDI_ORDER_BLOCK` | Migrate to API |

## `OrderCancelController`

- Source: `app/Http/Controllers/OrderCancelController.php` (65 lines)
- Public methods: **3**
- Tables touched: `orderm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-cancel` | GET|HEAD | `MDI_ORDER_CANCEL` | Migrate to API |
| `search()` | `/api/order-cancel/search` | GET|HEAD | `MDI_ORDER_CANCEL` | Migrate to API |
| `apply()` | `/api/order-cancel/apply` | POST | `MDI_ORDER_CANCEL` | Migrate to API |

## `OrderEnquiryController`

- Source: `app/Http/Controllers/OrderEnquiryController.php` (172 lines)
- Public methods: **1**
- Tables touched: `advafter`, `items`, `orderd`, `orderdga`, `orderm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-enquiry` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderEntryReportController`

- Source: `app/Http/Controllers/OrderEntryReportController.php` (209 lines)
- Public methods: **1**
- Tables touched: `advafter`, `items`, `orderd`, `orderdga`, `orderm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-entry-report` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderNosListController`

- Source: `app/Http/Controllers/OrderNosListController.php` (58 lines)
- Public methods: **1**
- Tables touched: `orderm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-nos-list` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderPendingDetailsController`

- Source: `app/Http/Controllers/OrderPendingDetailsController.php` (205 lines)
- Public methods: **1**
- Tables touched: `advafter`, `items`, `orderd`, `orderdga`, `orderm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-pending-details` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderPendingRegisterController`

- Source: `app/Http/Controllers/OrderPendingRegisterController.php` (202 lines)
- Public methods: **1**
- Tables touched: `counter`, `items`, `orderd`, `orderm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-pending-register` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderProcessController`

- Source: `app/Http/Controllers/OrderProcessController.php` (92 lines)
- Public methods: **1**
- Tables touched: `clients`, `items`, `orderd`, `orderm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-process-report` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderProfitAnalysisController`

- Source: `app/Http/Controllers/OrderProfitAnalysisController.php` (147 lines)
- Public methods: **1**
- Tables touched: `advafter`, `orderm`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-profit-analysis` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderRateFixController`

- Source: `app/Http/Controllers/OrderRateFixController.php` (95 lines)
- Public methods: **3**
- Tables touched: `orderm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-rate-fix` | GET|HEAD | `MDI_ORDER_RATE_FIX` | Migrate to API |
| `search()` | `/api/order-rate-fix/search` | GET|HEAD | `MDI_ORDER_RATE_FIX` | Migrate to API |
| `apply()` | `/api/order-rate-fix/apply` | POST | `MDI_ORDER_RATE_FIX` | Migrate to API |

## `OrderReprintController`

- Source: `app/Http/Controllers/OrderReprintController.php` (137 lines)
- Public methods: **3**
- Tables touched: `orderm`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-reprint` | GET|HEAD | `MDI_ORDER_REPRINT` | Migrate to API |
| `search()` | `/api/order-reprint/search` | GET|HEAD | `MDI_ORDER_REPRINT` | Migrate to API |
| `resolve()` | `/api/order-reprint/resolve` | GET|HEAD | `MDI_ORDER_REPRINT` | Migrate to API |

## `OrderReturnsController`

- Source: `app/Http/Controllers/OrderReturnsController.php` (175 lines)
- Public methods: **1**
- Tables touched: `advafter`, `items`, `orderdga`, `orderm`, `salesd`, `salesm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-returns` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderSaleController`

- Source: `app/Http/Controllers/OrderSaleController.php` (3,008 lines)
- Public methods: **14**
- Tables touched: `accountm`, `advafter`, `barcode`, `barcodedmd`, `clients`, `clients_kuridet`, `counter`, `daybook`, `daybookpart`, `daybookratewgt`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `orderd`, `orderdga`, `orderm`, `pdclist`, `purchased`, `purchasem`, `salesd`, `salesm`, `salesrd`, `salesrm`, `salestype`, `sman`, `spdmddet`, `stkandprofit`, `userd`, `userm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-sale/{mode?}` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `loadOrder()` | `/api/order-sale/load-order` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `customerDetails()` | `/api/order-sale/customer-details` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `orderSearch()` | `/api/order-sale/order-search` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `itemLookup()` | `/api/order-sale/item-lookup` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `itemSearch()` | `/api/order-sale/item-search` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `recalc()` | `/api/order-sale/recalc` | POST | `MDI_ORDER_SALE` | Migrate to API |
| `save()` | `/api/order-sale/save` | POST | `MDI_ORDER_SALE` | Migrate to API |
| `get()` | `/api/order-sale/get` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `search()` | `/api/order-sale/search` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `prevBill()` | `/api/order-sale/prev` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `nextBill()` | `/api/order-sale/next` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |
| `cancelBill()` | `/api/order-sale/cancel` | POST | `MDI_ORDER_SALE` | Migrate to API |
| `peekBillNo()` | `/api/order-sale/peek-billno` | GET|HEAD | `MDI_ORDER_SALE` | Migrate to API |

## `OrderSampleStockController`

- Source: `app/Http/Controllers/OrderSampleStockController.php` (76 lines)
- Public methods: **1**
- Tables touched: `items`, `orderdmodel`, `orderm`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-sample-stock` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderSendMailController`

- Source: `app/Http/Controllers/OrderSendMailController.php` (172 lines)
- Public methods: **2**
- Tables touched: `items`, `orderd`, `orderm`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-send-mail` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |
| `exportCsv()` | `/order-send-mail/export` | GET|HEAD | `MDI_ORDER_ANALYTICS` | Migrate to API |

## `OrderUpdateController`

- Source: `app/Http/Controllers/OrderUpdateController.php` (460 lines)
- Public methods: **6**
- Tables touched: `generald`, `generali`, `generals`, `orderd`, `orderm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/order-update` | GET|HEAD | `MDI_ORDER_UPDATE` | Migrate to API |
| `listOrders()` | `/api/order-update/list` | GET|HEAD | `MDI_ORDER_UPDATE` | Migrate to API |
| `importCsv()` | `/api/order-update/import-csv` | POST | `MDI_ORDER_UPDATE` | Migrate to API |
| `saveImport()` | `/api/order-update/save-import` | POST | `MDI_ORDER_UPDATE` | Migrate to API |
| `saveManual()` | `/api/order-update/save-manual` | POST | `MDI_ORDER_UPDATE` | Migrate to API |
| `deleteOrder()` | `/api/order-update/delete` | POST | `MDI_ORDER_UPDATE` | Migrate to API |

## `OtherItemReportController`

- Source: `app/Http/Controllers/OtherItemReportController.php` (416 lines)
- Public methods: **13**
- Tables touched: `itemsothers`, `oitemtrand`, `oitemtranm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `salesBook()` | `/other-item-reports/sales-book` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `salesRegister()` | `/other-item-reports/sales-register` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `purchaseBook()` | `/other-item-reports/purchase-book` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `purchaseRegister()` | `/other-item-reports/purchase-register` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `stockLedger()` | `/other-item-reports/stock-ledger` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `stockList()` | `/other-item-reports/stock-list` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `salesBookData()` | `/api/other-item-reports/sales-book/data` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `salesRegisterData()` | `/api/other-item-reports/sales-register/data` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `purchaseBookData()` | `/api/other-item-reports/purchase-book/data` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `purchaseRegisterData()` | `/api/other-item-reports/purchase-register/data` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `stockLedgerData()` | `/api/other-item-reports/stock-ledger/data` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `stockListData()` | `/api/other-item-reports/stock-list/data` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |
| `itemsLookup()` | `/api/other-item-reports/items-lookup` | GET|HEAD | `MDI_OTHER_ITEM_REPORTS` | Migrate to API |

## `OtherItemTransController`

- Source: `app/Http/Controllers/OtherItemTransController.php` (619 lines)
- Public methods: **3**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `delpart`, `generali`, `itemsothers`, `oitemtrand`, `oitemtranm`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/other-item-trans` | GET|HEAD | `MDI_OTHER_ITEM_TRANS` | Migrate to API |
| `picker()` | `/other-item-trans/picker` | GET|HEAD | `MDI_OTHER_ITEM_TRANS` | Migrate to API |
| `api()` | `/api/other-item-trans` | POST | `MDI_OTHER_ITEM_TRANS` | Migrate to API |

## `OtherItemsController`

- Source: `app/Http/Controllers/OtherItemsController.php` (212 lines)
- Public methods: **6**
- Tables touched: `itemgroups`, `itemsothers`, `otheritemtrans`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/other-items` | GET|HEAD | `MDI_OTHER_ITEMS` | Migrate to API |
| `help()` | `/other-items/help` | GET|HEAD | `MDI_OTHER_ITEMS` | Migrate to API |
| `lookup()` | `/other-items/lookup` | POST | `MDI_OTHER_ITEMS` | Migrate to API |
| `add()` | `/other-items/add` | POST | `MDI_OTHER_ITEMS` | Migrate to API |
| `edit()` | `/other-items/edit` | POST | `MDI_OTHER_ITEMS` | Migrate to API |
| `delete()` | `/other-items/delete` | POST | `MDI_OTHER_ITEMS` | Migrate to API |

## `OutstandingTaxReportController`

- Source: `app/Http/Controllers/OutstandingTaxReportController.php` (215 lines)
- Public methods: **2**
- Tables touched: `purchasem`, `purchaserm`, `salesm`, `salesrm`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/outstanding-tax` | GET|HEAD | `MDI_OUTSTANDING_TAX` | Migrate to API |
| `data()` | `/api/outstanding-tax/data` | GET|HEAD | `MDI_OUTSTANDING_TAX` | Migrate to API |

## `OwnerAppApiController`

- Source: `app/Http/Controllers/OwnerAppApiController.php` (1,881 lines)
- Public methods: **21**
- Tables touched: `accountg`, `accountm`, `advafter`, `cancelled_bill_audits`, `clients`, `daybook`, `delpart`, `generals`, `goldsmithtransm`, `itemgrp`, `items`, `orderd`, `orderm`, `owner_app_sessions`, `owner_branches`, `purchased`, `purchasem`, `ratehistory`, `saas_tenants`, `salesd`, `salesm`, `salesrd`, `salesrm`, `salestype`, `sman`, `smithd`, `smithm`, `user_company_access`, `userhist`, `userm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `login()` | `/api/owner/login` | POST | _none_ | Migrate to API |
| `tenantInfo()` | `/api/owner/tenant` | GET|HEAD | _none_ | Migrate to API |
| `logout()` | `/api/owner/logout` | POST | _none_ | Migrate to API |
| `users()` | `/api/owner/users` | GET|HEAD | _none_ | Migrate to API |
| `shopInfo()` | `/api/owner/shop-info` | GET|HEAD | _none_ | Migrate to API |
| `companies()` | `/api/owner/companies` | GET|HEAD | _none_ | Migrate to API |
| `dashboard()` | `/api/owner/dashboard` | GET|HEAD | _none_ | Migrate to API |
| `receivablePayable()` | `/api/owner/receivable-payable` | GET|HEAD | _none_ | Migrate to API |
| `stockSummary()` | `/api/owner/stock-summary` | GET|HEAD | _none_ | Migrate to API |
| `goldsmithSummary()` | `/api/owner/goldsmith-summary` | GET|HEAD | _none_ | Migrate to API |
| `itemMovement()` | `/api/owner/item-movement` | GET|HEAD | _none_ | Migrate to API |
| `staffSales()` | `/api/owner/staff-sales` | GET|HEAD | _none_ | Migrate to API |
| `financialReport()` | `/api/owner/financial-report` | GET|HEAD | _none_ | Migrate to API |
| `termSummary()` | `/api/owner/term-summary` | GET|HEAD | _none_ | Migrate to API |
| `pendingAdvances()` | `/api/owner/pending-advances` | GET|HEAD | _none_ | Migrate to API |
| `logReport()` | `/api/owner/log-report` | GET|HEAD | _none_ | Migrate to API |
| `branchList()` | `/api/owner/admin/branches` | GET|HEAD, POST | _none_ | Migrate to API |
| `branchCreate()` | `/api/owner/admin/branches` | GET|HEAD, POST | _none_ | Migrate to API |
| `branchUpdate()` | `/api/owner/admin/branches/{id}` | PUT, DELETE | _none_ | Migrate to API |
| `branchDelete()` | `/api/owner/admin/branches/{id}` | PUT, DELETE | _none_ | Migrate to API |
| `branchTestConnection()` | `/api/owner/admin/branches/test-connection` | GET|HEAD | _none_ | Migrate to API |

## `PartyCodeMergeController`

- Source: `app/Http/Controllers/PartyCodeMergeController.php` (731 lines)
- Public methods: **5**
- Tables touched: `accountm`, `clients`, `clientsgs`, `daybook`, `daybookpart`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/party-code-merge` | GET|HEAD | `MDI_ACCOUNTS_PARTY_CODE_MERGE` | Migrate to API |
| `preview()` | `/api/accounts/party-code-merge/preview` | POST | `MDI_ACCOUNTS_PARTY_CODE_MERGE` | Migrate to API |
| `merge()` | `/api/accounts/party-code-merge/merge` | POST | `MDI_ACCOUNTS_PARTY_CODE_MERGE` | Migrate to API |
| `saleBillsPreview()` | `/api/accounts/party-code-merge/sale-bills-preview` | POST | `MDI_ACCOUNTS_PARTY_CODE_MERGE` | Migrate to API |
| `saleBillsLink()` | `/api/accounts/party-code-merge/sale-bills-link` | POST | `MDI_ACCOUNTS_PARTY_CODE_MERGE` | Migrate to API |

## `PartyMCTableController`

- Source: `app/Http/Controllers/PartyMCTableController.php` (229 lines)
- Public methods: **8**
- Tables touched: `clients`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/partymctable` | GET|HEAD | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `getParty()` | `/partymctable/get-party` | POST | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `getMCTable()` | `/partymctable/get-mctable` | POST | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `getItems()` | `/partymctable/items` | GET|HEAD | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `getModels()` | `/partymctable/models` | GET|HEAD | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `save()` | `/partymctable/save` | POST | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `deleteEntry()` | `/partymctable/delete-entry` | POST | `MDI_PARTY_MC_TABLE` | Migrate to API |
| `getParties()` | `/partymctable/parties` | GET|HEAD | `MDI_PARTY_MC_TABLE` | Migrate to API |

## `PartyOpWeightController`

- Source: `app/Http/Controllers/PartyOpWeightController.php` (139 lines)
- Public methods: **2**
- Tables touched: `accountm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/party-op-weight` | GET|HEAD | `MDI_PARTY_OP_WEIGHT` | Migrate to API |
| `api()` | `/api/party-op-weight` | POST | `MDI_PARTY_OP_WEIGHT` | Migrate to API |

## `PassbookPrintController`

- Source: `app/Http/Controllers/PassbookPrintController.php` (364 lines)
- Public methods: **6**
- Tables touched: `clients`, `clients_kuridet`, `kuricolln`, `kuritype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/passbook-print` | GET|HEAD | `MDI_SCHEME_PASSBOOK` | Migrate to API |
| `init()` | `/api/passbook-print/init` | POST | `MDI_SCHEME_PASSBOOK` | Migrate to API |
| `partySearch()` | `/api/passbook-print/party-search` | POST | `MDI_SCHEME_PASSBOOK` | Migrate to API |
| `partyLookup()` | `/api/passbook-print/party-lookup` | POST | `MDI_SCHEME_PASSBOOK` | Migrate to API |
| `build()` | `/api/passbook-print/build` | POST | `MDI_SCHEME_PASSBOOK` | Migrate to API |
| `address()` | `/api/passbook-print/address` | POST | `MDI_SCHEME_PASSBOOK` | Migrate to API |

## `PaymentConfirmationController`

- Source: `app/Http/Controllers/PaymentConfirmationController.php` (207 lines)
- Public methods: **4**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `delpart`, `pdclist`, `userd`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/payment-confirmation` | GET|HEAD | `MDI_ACCOUNTS_PAYMENT_CONFIRMATION` | Migrate to API |
| `load()` | `/api/payment-confirmation/load` | GET|HEAD | _none_ | Migrate to API |
| `confirm()` | `/api/payment-confirmation/confirm` | POST | _none_ | Migrate to API |
| `cancel()` | `/api/payment-confirmation/cancel` | POST | _none_ | Migrate to API |

## `PaymentController`

- Source: `app/Http/Controllers/PaymentController.php` (1,016 lines)
- Public methods: **3**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `daybookratewgt`, `generali`, `generals`, `pdclist`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/payment` | GET|HEAD | `MDI_ACCOUNTS_PAYMENT` | Migrate to API |
| `print()` | `/accounts/payment-print` | GET|HEAD | `MDI_ACCOUNTS_PAYMENT` | Migrate to API |
| `api()` | `/api/accounts/payment` | POST | `MDI_ACCOUNTS_PAYMENT` | Migrate to API |

## `PdcCollectionController`

- Source: `app/Http/Controllers/PdcCollectionController.php` (397 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clients`, `collection`, `daybook`, `daybookpart`, `generali`, `pdclist`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/pdc-collection` | GET|HEAD | `MDI_ACCOUNTS_PDC_COLLECTION` | Migrate to API |
| `api()` | `/api/accounts/pdc-collection` | POST | `MDI_ACCOUNTS_PDC_COLLECTION` | Migrate to API |

## `PdcReportController`

- Source: `app/Http/Controllers/PdcReportController.php` (211 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clients`, `pdclist`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/pdc-report` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |
| `destroy()` | `/accounts/pdc-report/delete/{slno}` | POST | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `PhoneBookController`

- Source: `app/Http/Controllers/PhoneBookController.php` (259 lines)
- Public methods: **3**
- Tables touched: `clients`, `clients_advanced`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/phone-book` | GET|HEAD | `MDI_PHONE_BOOK` | Migrate to API |
| `contacts()` | `/api/phone-book/contacts` | GET|HEAD | `MDI_PHONE_BOOK` | Migrate to API |
| `quickLookup()` | `/api/phone-book/quick-lookup` | GET|HEAD | `MDI_PHONE_BOOK` | Migrate to API |

## `PointCardController`

- Source: `app/Http/Controllers/PointCardController.php` (167 lines)
- Public methods: **3**
- Tables touched: `pcardtable`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/point-card` | GET|HEAD | `MDI_POINT_CARD` | Migrate to API |
| `retrieve()` | `/point-card/retrieve` | POST | `MDI_POINT_CARD` | Migrate to API |
| `save()` | `/point-card/save` | POST | `MDI_POINT_CARD` | Migrate to API |

## `PointCardPointsReportController`

- Source: `app/Http/Controllers/PointCardPointsReportController.php` (237 lines)
- Public methods: **3**
- Tables touched: `clients`, `items`, `pcard`, `pcardtable`, `salesd`, `salesm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/point-card-points` | GET|HEAD | `MDI_POINT_CARD_POINTS_REPORT` | Migrate to API |
| `lookups()` | `/api/point-card-points/lookups` | GET|HEAD | `MDI_POINT_CARD_POINTS_REPORT` | Migrate to API |
| `data()` | `/api/point-card-points/data` | GET|HEAD | `MDI_POINT_CARD_POINTS_REPORT` | Migrate to API |

## `PurchaseBillConfirmationController`

- Source: `app/Http/Controllers/PurchaseBillConfirmationController.php` (170 lines)
- Public methods: **5**
- Tables touched: _none directly_
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-bill-confirmation` | GET|HEAD | `MDI_PURCHASE_BILL_CONFIRMATION` | Migrate to API |
| `load()` | `/purchase-bill-confirmation/load` | GET|HEAD | `MDI_PURCHASE_BILL_CONFIRMATION` | Migrate to API |
| `confirm()` | `/purchase-bill-confirmation/confirm` | POST | `MDI_PURCHASE_BILL_CONFIRMATION` | Migrate to API |
| `delete()` | `/purchase-bill-confirmation/delete` | POST | `MDI_PURCHASE_BILL_CONFIRMATION` | Migrate to API |
| `view()` | `/purchase-bill-confirmation/view` | GET|HEAD | `MDI_PURCHASE_BILL_CONFIRMATION` | Migrate to API |

## `PurchaseBillController`

- Source: `app/Http/Controllers/PurchaseBillController.php` (2,088 lines)
- Public methods: **19**
- Tables touched: `accountm`, `clients`, `counter`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `mctable`, `purchased`, `purchasem`, `purchaserd`, `purchaserm`, `salestype`, `sman`, `state`, `statestate`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-bill/{mode?}` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `picker()` | `/purchase-bill/picker/{action?}` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `pickerSearch()` | `/api/purchase-bill/picker-search` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `pickerResolve()` | `/api/purchase-bill/picker-resolve` | POST | `MDI_PURCHASE_BILL` | Migrate to API |
| `nextBillNo()` | `/api/purchase-bill/next-number` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `supplierSearch()` | `/api/purchase-bill/supplier-search` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `createSupplier()` | `/api/purchase-bill/create-supplier` | POST | `MDI_PURCHASE_BILL` | Migrate to API |
| `supplierDetails()` | `/api/purchase-bill/supplier-details` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `itemSearch()` | `/api/purchase-bill/item-search` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `itemLookup()` | `/api/purchase-bill/item-lookup` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `recalc()` | `/api/purchase-bill/recalc` | POST | `MDI_PURCHASE_BILL` | Migrate to API |
| `save()` | `/api/purchase-bill/save` | POST | `MDI_PURCHASE_BILL` | Migrate to API |
| `get()` | `/api/purchase-bill/get` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `prevBill()` | `/api/purchase-bill/prev` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `nextBill()` | `/api/purchase-bill/next` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `search()` | `/api/purchase-bill/search` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |
| `rebuildAllDaybook()` | `/api/purchase-bill/rebuild-daybook` | POST | `MDI_PURCHASE_BILL` | Migrate to API |
| `cancelBill()` | `/api/purchase-bill/cancel` | POST | `MDI_PURCHASE_BILL` | Migrate to API |
| `reprint()` | `/api/purchase-bill/reprint` | POST | `MDI_PURCHASE_BILL` | Migrate to API |

## `PurchaseBillPrintController`

- Source: `app/Http/Controllers/PurchaseBillPrintController.php` (204 lines)
- Public methods: **1**
- Tables touched: `clients`, `generals`, `items`, `purchased`, `purchasem`, `purchaserd`, `sman`, `state`, `statestate`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `show()` | `/purchase-bill-print` | GET|HEAD | `MDI_PURCHASE_BILL` | Migrate to API |

## `PurchaseBookController`

- Source: `app/Http/Controllers/PurchaseBookController.php` (310 lines)
- Public methods: **3**
- Tables touched: `counter`, `incharge`, `items`, `purchased`, `purchasem`, `salestype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-book` | GET|HEAD | `MDI_PURCHASE_BOOK` | Migrate to API |
| `lookups()` | `/api/purchase-book/lookups` | GET|HEAD | `MDI_PURCHASE_BOOK` | Migrate to API |
| `data()` | `/api/purchase-book/data` | GET|HEAD | `MDI_PURCHASE_BOOK` | Migrate to API |

## `PurchaseCheckListController`

- Source: `app/Http/Controllers/PurchaseCheckListController.php` (168 lines)
- Public methods: **2**
- Tables touched: `purchasem`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-check-list` | GET|HEAD | `MDI_PURCHASE_CHECK_LIST` | Migrate to API |
| `data()` | `/api/purchase-check-list/data` | GET|HEAD | `MDI_PURCHASE_CHECK_LIST` | Migrate to API |

## `PurchaseRegisterController`

- Source: `app/Http/Controllers/PurchaseRegisterController.php` (347 lines)
- Public methods: **3**
- Tables touched: `counter`, `incharge`, `items`, `purchased`, `purchasem`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-register` | GET|HEAD | `MDI_PURCHASE_REGISTER` | Migrate to API |
| `lookups()` | `/api/purchase-register/lookups` | GET|HEAD | `MDI_PURCHASE_REGISTER` | Migrate to API |
| `data()` | `/api/purchase-register/data` | GET|HEAD | `MDI_PURCHASE_REGISTER` | Migrate to API |

## `PurchaseReturnController`

- Source: `app/Http/Controllers/PurchaseReturnController.php` (1,226 lines)
- Public methods: **17**
- Tables touched: `accountm`, `clients`, `counter`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `purchaserd`, `purchaserm`, `salestype`, `sman`, `state`, `statestate`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-return/{mode?}` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `picker()` | `/purchase-return/picker/{action?}` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `pickerSearch()` | `/api/purchase-return/picker-search` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `pickerResolve()` | `/api/purchase-return/picker-resolve` | POST | `MDI_PURCHASE_RETURN` | Migrate to API |
| `nextBillNo()` | `/api/purchase-return/next-number` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `supplierSearch()` | `/api/purchase-return/supplier-search` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `supplierDetails()` | `/api/purchase-return/supplier-details` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `itemSearch()` | `/api/purchase-return/item-search` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `itemLookup()` | `/api/purchase-return/item-lookup` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `recalc()` | `/api/purchase-return/recalc` | POST | `MDI_PURCHASE_RETURN` | Migrate to API |
| `save()` | `/api/purchase-return/save` | POST | `MDI_PURCHASE_RETURN` | Migrate to API |
| `get()` | `/api/purchase-return/get` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `prevBill()` | `/api/purchase-return/prev` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `nextBill()` | `/api/purchase-return/next` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `search()` | `/api/purchase-return/search` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |
| `cancelBill()` | `/api/purchase-return/cancel` | POST | `MDI_PURCHASE_RETURN` | Migrate to API |
| `reprint()` | `/api/purchase-return/reprint` | POST | `MDI_PURCHASE_RETURN` | Migrate to API |

## `PurchaseReturnPrintController`

- Source: `app/Http/Controllers/PurchaseReturnPrintController.php` (290 lines)
- Public methods: **1**
- Tables touched: `clients`, `generals`, `purchaserm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `show()` | `/purchase-return-print` | GET|HEAD | `MDI_PURCHASE_RETURN` | Migrate to API |

## `PurchaseReturnRegisterController`

- Source: `app/Http/Controllers/PurchaseReturnRegisterController.php` (158 lines)
- Public methods: **2**
- Tables touched: `items`, `purchaserd`, `purchaserm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purchase-return-register` | GET|HEAD | `MDI_PURCHASE_RETURN_REGISTER` | Migrate to API |
| `data()` | `/api/purchase-return-register/data` | GET|HEAD | `MDI_PURCHASE_RETURN_REGISTER` | Migrate to API |

## `PurityCertificateController`

- Source: `app/Http/Controllers/PurityCertificateController.php` (79 lines)
- Public methods: **2**
- Tables touched: `generali`, `items`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purity-certificate` | GET|HEAD | `MDI_PURITY_CERTIFICATE` | Migrate to API |
| `api()` | `/api/purity-certificate` | POST | `MDI_PURITY_CERTIFICATE` | Migrate to API |

## `PurityTestingController`

- Source: `app/Http/Controllers/PurityTestingController.php` (285 lines)
- Public methods: **3**
- Tables touched: `delpart`, `generali`, `testdet`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/purity-testing` | GET|HEAD | `MDI_PURITY_TESTING` | Migrate to API |
| `picker()` | `/purity-testing/picker` | GET|HEAD | `MDI_PURITY_TESTING` | Migrate to API |
| `api()` | `/api/purity-testing` | POST | `MDI_PURITY_TESTING` | Migrate to API |

## `RateController`

- Source: `app/Http/Controllers/RateController.php` (245 lines)
- Public methods: **4**
- Tables touched: `generald`, `ratehistory`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/rate/update` | GET|HEAD | `MDI_RATE_UPDATE` | Migrate to API |
| `save()` | `/api/rate/save` | POST | _none_ | Migrate to API |
| `history()` | `/rate/history` | GET|HEAD | `MDI_RATE_HISTORY` | Migrate to API |
| `current()` | `/api/rate/current` | GET|HEAD | _none_ | Migrate to API |

## `RateDiffAdjustmentController`

- Source: `app/Http/Controllers/RateDiffAdjustmentController.php` (311 lines)
- Public methods: **6**
- Tables touched: `clients`, `collection`, `daybook`, `daybookpart`, `daybookratewgt`, `generald`, `generali`, `salesd`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/rate-diff-adjustment` | GET|HEAD | `MDI_ACCOUNTS_RATE_DIFF_ADJUSTMENT` | Migrate to API |
| `init()` | `/api/rate-diff-adjustment/init` | GET|HEAD | _none_ | Migrate to API |
| `loadParty()` | `/api/rate-diff-adjustment/load-party` | GET|HEAD | _none_ | Migrate to API |
| `searchParty()` | `/api/rate-diff-adjustment/search-party` | GET|HEAD | _none_ | Migrate to API |
| `loadBill()` | `/api/rate-diff-adjustment/load-bill` | GET|HEAD | _none_ | Migrate to API |
| `save()` | `/api/rate-diff-adjustment/save` | POST | _none_ | Migrate to API |

## `ReceiptController`

- Source: `app/Http/Controllers/ReceiptController.php` (1,112 lines)
- Public methods: **3**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `daybookratewgt`, `generali`, `generals`, `pdclist`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/receipt` | GET|HEAD | `MDI_ACCOUNTS_RECEIPT` | Migrate to API |
| `print()` | `/accounts/receipt-print` | GET|HEAD | `MDI_ACCOUNTS_RECEIPT` | Migrate to API |
| `api()` | `/api/accounts/receipt` | POST | `MDI_ACCOUNTS_RECEIPT` | Migrate to API |

## `ReceiptPaymentReportController`

- Source: `app/Http/Controllers/ReceiptPaymentReportController.php` (364 lines)
- Public methods: **1**
- Tables touched: `accountg`, `accountm`, `clients_kuridet`, `daybook`, `daybookpart`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/rcpt-pmnt-report` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `RefineryBillController`

- Source: `app/Http/Controllers/RefineryBillController.php` (1,860 lines)
- Public methods: **23**
- Tables touched: `clients`, `daybook`, `daybookpart`, `generali`, `items`, `itemsstk`, `refineryd`, `refinerym`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/refinery-bill/{mode?}` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `picker()` | `/refinery-bill/picker/{action?}` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `allInOne()` | `/refinery-bill/all-in-one` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `pickerSearch()` | `/api/refinery-bill/picker-search` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `pickerResolve()` | `/api/refinery-bill/picker-resolve` | POST | `MDI_REFINERY_BILL` | Migrate to API |
| `refinerLookup()` | `/api/refinery-bill/refiner-lookup` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `refinerSearch()` | `/api/refinery-bill/refiner-search` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `itemLookup()` | `/api/refinery-bill/item-lookup` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `itemSearch()` | `/api/refinery-bill/item-search` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `save()` | `/api/refinery-bill/save` | POST | `MDI_REFINERY_BILL` | Migrate to API |
| `get()` | `/api/refinery-bill/get` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `search()` | `/api/refinery-bill/search` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `prevBill()` | `/api/refinery-bill/prev` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `nextBill()` | `/api/refinery-bill/next` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `cancelBill()` | `/api/refinery-bill/cancel` | POST | `MDI_REFINERY_BILL` | Migrate to API |
| `returnIndex()` | `/refinery-return/{mode?}` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `loadForReturn()` | `/api/refinery-return/load` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `saveReturn()` | `/api/refinery-return/save` | POST | `MDI_REFINERY_BILL` | Migrate to API |
| `getReturn()` | `/api/refinery-return/get` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `searchForReturn()` | `/api/refinery-return/search` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `searchReturn()` | `/api/refinery-return/search-returns` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `prevReturn()` | `/api/refinery-return/prev` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |
| `nextReturn()` | `/api/refinery-return/next` | GET|HEAD | `MDI_REFINERY_BILL` | Migrate to API |

## `RefineryReportController`

- Source: `app/Http/Controllers/RefineryReportController.php` (421 lines)
- Public methods: **10**
- Tables touched: `clients`, `items`, `refineryd`, `refinerym`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `entryReport()` | `/refinery-reports/entry-report` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `entryReportData()` | `/api/refinery-reports/entry-report/data` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `refinersSummary()` | `/refinery-reports/refiners-summary` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `refinersSummaryData()` | `/api/refinery-reports/refiners-summary/data` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `analysis()` | `/refinery-reports/analysis` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `analysisData()` | `/api/refinery-reports/analysis/data` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `acSummary()` | `/refinery-reports/ac-summary` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `acSummaryData()` | `/api/refinery-reports/ac-summary/data` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `lessComparison()` | `/refinery-reports/less-comparison` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |
| `lessComparisonData()` | `/api/refinery-reports/less-comparison/data` | GET|HEAD | `MDI_REFINERY_ANALYTICS` | Migrate to API |

## `RegionalHelpController`

- Source: `app/Http/Controllers/RegionalHelpController.php` (28 lines)
- Public methods: **1**
- Tables touched: _none directly_
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/regional-help` | GET|HEAD | `MDI_REGIONAL_HELP` | Migrate to API |

## `RemakeIssueMemoPartyController`

- Source: `app/Http/Controllers/RemakeIssueMemoPartyController.php` (527 lines)
- Public methods: **11**
- Tables touched: `clients`, `generali`, `generals`, `items`, `sman`, `smithd`, `smithm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/remake-issue-memo-party/{mode?}` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `nextDoc()` | `/api/remake-issue-memo-party/next` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `search()` | `/api/remake-issue-memo-party/search` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `navigate()` | `/api/remake-issue-memo-party/nav` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `get()` | `/api/remake-issue-memo-party/get` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `save()` | `/api/remake-issue-memo-party/save` | POST | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `cancel()` | `/api/remake-issue-memo-party/cancel` | POST | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `lookupItem()` | `/api/remake-issue-memo-party/item` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `searchItems()` | `/api/remake-issue-memo-party/items` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `lookupCustomer()` | `/api/remake-issue-memo-party/customer` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |
| `searchCustomers()` | `/api/remake-issue-memo-party/customers` | GET|HEAD | `MDI_REPAIR_ISSUE_MEMO_PARTY` | Migrate to API |

## `RemakeReportController`

- Source: `app/Http/Controllers/RemakeReportController.php` (432 lines)
- Public methods: **6**
- Tables touched: `clients`, `repaird`, `repairm`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `remakeReports()` | `/remake-reports/remake-reports` | GET|HEAD | `MDI_REPAIR_ANALYTICS` | Migrate to API |
| `remakePending()` | `/remake-reports/remake-pending` | GET|HEAD | `MDI_REPAIR_ANALYTICS` | Migrate to API |
| `remakeReturns()` | `/remake-reports/remake-returns` | GET|HEAD | `MDI_REPAIR_ANALYTICS` | Migrate to API |
| `remakeReportsData()` | `/api/remake-reports/remake-reports/data` | GET|HEAD | `MDI_REPAIR_ANALYTICS` | Migrate to API |
| `remakePendingData()` | `/api/remake-reports/remake-pending/data` | GET|HEAD | `MDI_REPAIR_ANALYTICS` | Migrate to API |
| `remakeReturnsData()` | `/api/remake-reports/remake-returns/data` | GET|HEAD | `MDI_REPAIR_ANALYTICS` | Migrate to API |

## `ReminderController`

- Source: `app/Http/Controllers/ReminderController.php` (499 lines)
- Public methods: **7**
- Tables touched: `clients`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/reminders` | GET|HEAD | `MDI_TASK_REMINDERS` | Migrate to API |
| `list()` | `/api/reminders` | GET|HEAD, POST | `MDI_TASK_REMINDERS` | Migrate to API |
| `store()` | `/api/reminders` | GET|HEAD, POST | `MDI_TASK_REMINDERS` | Migrate to API |
| `customers()` | `/api/reminders/customers` | GET|HEAD | `MDI_TASK_REMINDERS` | Migrate to API |
| `bills()` | `/api/reminders/bills` | GET|HEAD | `MDI_TASK_REMINDERS` | Migrate to API |
| `toggle()` | `/api/reminders/{id}/toggle` | PATCH | `MDI_TASK_REMINDERS` | Migrate to API |
| `destroy()` | `/api/reminders/{id}` | DELETE | `MDI_TASK_REMINDERS` | Migrate to API |

## `ReorderController`

- Source: `app/Http/Controllers/ReorderController.php` (139 lines)
- Public methods: **5**
- Tables touched: _none directly_
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/reorder` | GET|HEAD | `MDI_REORDER` | Migrate to API |
| `getItem()` | `/reorder/get-item` | POST | `MDI_REORDER` | Migrate to API |
| `save()` | `/reorder/save` | POST | `MDI_REORDER` | Migrate to API |
| `deleteAll()` | `/reorder/delete-all` | POST | `MDI_REORDER` | Migrate to API |
| `searchItems()` | `/reorder/search-items` | GET|HEAD | `MDI_REORDER` | Migrate to API |

## `RepairComplaintsController`

- Source: `app/Http/Controllers/RepairComplaintsController.php` (172 lines)
- Public methods: **5**
- Tables touched: `items`, `repcompl`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/repair-complaints` | GET|HEAD | `MDI_REPAIR_COMPLAINTS` | Migrate to API |
| `retrieve()` | `/repair-complaints/retrieve` | POST | `MDI_REPAIR_COMPLAINTS` | Migrate to API |
| `save()` | `/repair-complaints/save` | POST | `MDI_REPAIR_COMPLAINTS` | Migrate to API |
| `lookupItem()` | `/repair-complaints/lookup-item` | POST | `MDI_REPAIR_COMPLAINTS` | Migrate to API |
| `helpList()` | `/repair-complaints/help-list` | POST | `MDI_REPAIR_COMPLAINTS` | Migrate to API |

## `RepairReceiptMemoPartyController`

- Source: `app/Http/Controllers/RepairReceiptMemoPartyController.php` (853 lines)
- Public methods: **13**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `generali`, `generals`, `items`, `itemsstk`, `repaird`, `repairm`, `sman`, `smithd`, `smithm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/remake-rcpt-memo-to-party/{mode?}` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `nextDoc()` | `/api/remake-rcpt-memo-to-party/next` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `search()` | `/api/remake-rcpt-memo-to-party/search` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `navigate()` | `/api/remake-rcpt-memo-to-party/nav` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `get()` | `/api/remake-rcpt-memo-to-party/get` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `save()` | `/api/remake-rcpt-memo-to-party/save` | POST | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `cancel()` | `/api/remake-rcpt-memo-to-party/cancel` | POST | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `lookupItem()` | `/api/remake-rcpt-memo-to-party/item` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `searchItems()` | `/api/remake-rcpt-memo-to-party/items` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `lookupCustomer()` | `/api/remake-rcpt-memo-to-party/customer` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `searchCustomers()` | `/api/remake-rcpt-memo-to-party/customers` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `cashBanks()` | `/api/remake-rcpt-memo-to-party/cash-banks` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |
| `loadIssueBill()` | `/api/remake-rcpt-memo-to-party/load-issue` | GET|HEAD | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Migrate to API |

## `RepairReturnController`

- Source: `app/Http/Controllers/RepairReturnController.php` (1,093 lines)
- Public methods: **13**
- Tables touched: `accountm`, `clients`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `itemsstk`, `repaird`, `repairm`, `sman`, `stktype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/repair-return/{mode?}` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `picker()` | `/repair-return/picker/{action?}` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `pickerSearch()` | `/api/repair-return/picker-search` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `pickerResolve()` | `/api/repair-return/picker-resolve` | POST | `MDI_REPAIR_RETURN` | Migrate to API |
| `nextDoc()` | `/api/repair-return/next` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `navigate()` | `/api/repair-return/navigate` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `search()` | `/api/repair-return/search` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `get()` | `/api/repair-return/get` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `loadReceipt()` | `/api/repair-return/load-receipt` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `searchReceipts()` | `/api/repair-return/search-receipts` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |
| `save()` | `/api/repair-return/save` | POST | `MDI_REPAIR_RETURN` | Migrate to API |
| `cancel()` | `/api/repair-return/cancel` | POST | `MDI_REPAIR_RETURN` | Migrate to API |
| `lookupCustomer()` | `/api/repair-return/customer` | GET|HEAD | `MDI_REPAIR_RETURN` | Migrate to API |

## `RuffWorkController`

- Source: `app/Http/Controllers/RuffWorkController.php` (203 lines)
- Public methods: **2**
- Tables touched: `accountm`, `items`, `ruffwrk`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/ruff-work` | GET|HEAD | `MDI_RUFF_WORK` | Migrate to API |
| `api()` | `/api/ruff-work` | POST | `MDI_RUFF_WORK` | Migrate to API |

## `SaasTenantAdminController`

- Source: `app/Http/Controllers/SaasTenantAdminController.php` (179 lines)
- Public methods: **4**
- Tables touched: `saas_tenants`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/goldplus-admin` | GET|HEAD | _none_ | Migrate to API |
| `unlock()` | `/goldplus-admin/unlock` | POST | _none_ | Migrate to API |
| `save()` | `/goldplus-admin/tenants` | POST | _none_ | Migrate to API |
| `delete()` | `/goldplus-admin/tenants/{id}/delete` | POST | _none_ | Migrate to API |

## `SalesBillConfirmationController`

- Source: `app/Http/Controllers/SalesBillConfirmationController.php` (562 lines)
- Public methods: **5**
- Tables touched: _none directly_
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sales-bill-confirmation` | GET|HEAD | `MDI_SALES_BILL_CONFIRMATION` | Migrate to API |
| `load()` | `/sales-bill-confirmation/load` | GET|HEAD | `MDI_SALES_BILL_CONFIRMATION` | Migrate to API |
| `confirm()` | `/sales-bill-confirmation/confirm` | POST | `MDI_SALES_BILL_CONFIRMATION` | Migrate to API |
| `delete()` | `/sales-bill-confirmation/delete` | POST | `MDI_SALES_BILL_CONFIRMATION` | Migrate to API |
| `view()` | `/sales-bill-confirmation/view` | GET|HEAD | `MDI_SALES_BILL_CONFIRMATION` | Migrate to API |

## `SalesBillController`

- Source: `app/Http/Controllers/SalesBillController.php` (5,892 lines)
- Public methods: **25**
- Tables touched: `accountm`, `barcode`, `barcodedmd`, `cancelled_bill_audits`, `clients`, `clients_kuridet`, `counter`, `daybook`, `daybookpart`, `daybookratewgt`, `e_invoices`, `generald`, `generali`, `generals`, `itemgrp`, `items`, `itemsqtype`, `itemsstk`, `kuricolln`, `mctable`, `pdclist`, `purchased`, `purchasem`, `sales_bills`, `salesd`, `salesm`, `salesrd`, `salesrm`, `salestype`, `sman`, `spdmddet`, `stkandprofit`, `userd`, `userm`, `wstgtable`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `editPicker()` | `/sales-bill/edit-picker` | GET|HEAD | `MDI_SALES_BILL_EDIT` | Migrate to API |
| `reprintPicker()` | `/sales-bill/reprint-picker` | GET|HEAD | `MDI_SALES_BILL_PRINT` | Migrate to API |
| `cancelPicker()` | `/sales-bill/cancel-picker` | GET|HEAD | `MDI_SALES_BILL_CANCEL` | Migrate to API |
| `index()` | `/sales-bill/{mode?}` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `searchEditBills()` | `/api/sales-bill/edit-search` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `resolveEditBill()` | `/api/sales-bill/edit-resolve` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `resolveBillAction()` | `/api/sales-bill/action-resolve` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `nextBillNo()` | `/api/sales-bill/next-number` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `checkBillNo()` | `/api/sales-bill/check-bill-no` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `get()` | `/api/sales-bill/get` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `customerSearch()` | `/api/sales-bill/customer-search` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `customerDetails()` | `/api/sales-bill/customer-details` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `customerByMobile()` | `/api/sales-bill/customer-by-mobile` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `search()` | `/api/sales-bill/search` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `quotationList()` | `/api/sales-bill/quotation-list` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `prevBill()` | `/api/sales-bill/prev` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `nextBill()` | `/api/sales-bill/next` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |
| `save()` | `/api/sales-bill/save` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `cancelBill()` | `/api/sales-bill/cancel` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `confirmBill()` | `/api/sales-bill/confirm` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `reprint()` | `/api/sales-bill/reprint` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `generateEInvoice()` | `/api/sales-bill/einvoice` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `generateEWayBill()` | `/api/sales-bill/ewaybill` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `recalc()` | `/api/sales-bill/recalc` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |
| `itemLookup()` | `/api/sales-bill/item-lookup` | GET|HEAD | `MDI_SALES_BILL_NEW` | Migrate to API |

## `SalesBillPrintController`

- Source: `app/Http/Controllers/SalesBillPrintController.php` (684 lines)
- Public methods: **2**
- Tables touched: `accountm`, `advafter`, `barcode`, `clients`, `daybook`, `generals`, `items`, `orderm`, `purchased`, `salesd`, `salesm`, `salesrd`, `sman`, `spdmddet`, `state`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `show()` | `/sales-bill-print` | GET|HEAD | `MDI_SALES_BILL_PRINT` | Migrate to API |
| `saveSetting()` | `/api/sales-bill/save-setting` | POST | `MDI_SALES_BILL_NEW` | Migrate to API |

## `SalesBookReportController`

- Source: `app/Http/Controllers/SalesBookReportController.php` (1,182 lines)
- Public methods: **6**
- Tables touched: `counter`, `daybookpart`, `generali`, `generals`, `incharge`, `items`, `purchasem`, `salesd`, `salesm`, `salesman`, `salesrm`, `salestype`, `sman`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sales-book-report` | GET|HEAD | `MDI_SALES_BOOK_REPORT` | Migrate to API |
| `lookups()` | `/api/sales-book-report/lookups` | GET|HEAD | `MDI_SALES_BOOK_REPORT` | Migrate to API |
| `data()` | `/api/sales-book-report/data` | GET|HEAD | `MDI_SALES_BOOK_REPORT` | Migrate to API |
| `bulkEInvoiceJson()` | `/api/sales-book-report/einvoice-json-bulk` | POST | `MDI_SALES_BOOK_REPORT` | Migrate to API |
| `downloadEInvoiceArchive()` | `/sales-book-report/einvoice-download/{file}` | GET|HEAD | `MDI_SALES_BOOK_REPORT` | Migrate to API |
| `rearrangeBillNos()` | `/api/sales-book-report/rearrange` | POST | `MDI_SALES_BOOK_REPORT` | Migrate to API |

## `SalesCheckListController`

- Source: `app/Http/Controllers/SalesCheckListController.php` (165 lines)
- Public methods: **2**
- Tables touched: `items`, `salesd`, `salesm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sales-check-list` | GET|HEAD | `MDI_SALES_CHECK_LIST` | Migrate to API |
| `data()` | `/api/sales-check-list/data` | GET|HEAD | `MDI_SALES_CHECK_LIST` | Migrate to API |

## `SalesRegisterController`

- Source: `app/Http/Controllers/SalesRegisterController.php` (502 lines)
- Public methods: **3**
- Tables touched: `counter`, `incharge`, `itemgrp`, `items`, `itemsubgrp`, `salesd`, `salesm`, `salestype`, `sman`, `stktype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sales-register` | GET|HEAD | `MDI_SALES_REGISTER` | Migrate to API |
| `lookups()` | `/api/sales-register/lookups` | GET|HEAD | `MDI_SALES_REGISTER` | Migrate to API |
| `data()` | `/api/sales-register/data` | GET|HEAD | `MDI_SALES_REGISTER` | Migrate to API |

## `SalesReturnController`

- Source: `app/Http/Controllers/SalesReturnController.php` (887 lines)
- Public methods: **19**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `generald`, `generali`, `generals`, `items`, `rates`, `salesm`, `salesrd`, `salesrm`, `salestype`, `sman`, `spdmddet`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sales-return/{mode?}` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `picker()` | `/sales-return/picker/{action?}` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `pickerSearch()` | `/api/sales-return/picker-search` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `pickerResolve()` | `/api/sales-return/picker-resolve` | POST | `MDI_SALES_RETURN` | Migrate to API |
| `customers()` | `/api/sales-return/customers` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `salesmen()` | `/api/sales-return/salesmen` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `cashBanks()` | `/api/sales-return/cash-banks` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `items()` | `/api/sales-return/items` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `billTypes()` | `/api/sales-return/bill-types` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `goldRate()` | `/api/sales-return/gold-rate` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `nextNumber()` | `/api/sales-return/next-number` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `getList()` | `/api/sales-return/list` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `get()` | `/api/sales-return/get` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `searchSaleBill()` | `/api/sales-return/search-sale-bill` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `searchSaleBills()` | `/api/sales-return/search-sale-bills` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `itemDetails()` | `/api/sales-return/item-details` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `customerBalance()` | `/api/sales-return/customer-balance` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |
| `save()` | `/api/sales-return/save` | POST | `MDI_SALES_RETURN` | Migrate to API |
| `delete()` | `/api/sales-return/delete` | POST | `MDI_SALES_RETURN` | Migrate to API |

## `SalesReturnPrintController`

- Source: `app/Http/Controllers/SalesReturnPrintController.php` (334 lines)
- Public methods: **1**
- Tables touched: `clients`, `generals`, `salesrm`, `sman`, `state`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `show()` | `/sales-return-print` | GET|HEAD | `MDI_SALES_RETURN` | Migrate to API |

## `SalesReturnRegisterController`

- Source: `app/Http/Controllers/SalesReturnRegisterController.php` (203 lines)
- Public methods: **2**
- Tables touched: `items`, `salesrd`, `salesrm`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/sales-return-register` | GET|HEAD | `MDI_SALES_RETURN_REGISTER` | Migrate to API |
| `data()` | `/api/sales-return-register/data` | GET|HEAD | `MDI_SALES_RETURN_REGISTER` | Migrate to API |

## `SalesmanCategoryReportController`

- Source: `app/Http/Controllers/SalesmanCategoryReportController.php` (373 lines)
- Public methods: **3**
- Tables touched: `items`, `salesd`, `salesm`, `salesrd`, `salesrm`, `salestype`, `sman`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/salesman-category-report` | GET|HEAD | `MDI_SALESMAN_CATEGORY_REPORT` | Migrate to API |
| `lookups()` | `/api/salesman-category-report/lookups` | GET|HEAD | `MDI_SALESMAN_CATEGORY_REPORT` | Migrate to API |
| `data()` | `/api/salesman-category-report/data` | GET|HEAD | `MDI_SALESMAN_CATEGORY_REPORT` | Migrate to API |

## `ScaleController`

- Source: `app/Http/Controllers/ScaleController.php` (87 lines)
- Public methods: **3**
- Tables touched: `generals`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `settings()` | `/scale-settings` | GET|HEAD | `MDI_SCALE_SETTINGS` | Migrate to API |
| `saveSettings()` | `/api/scale/save-settings` | POST | `MDI_SCALE_SETTINGS` | Migrate to API |
| `getSettings()` | `/api/scale/get-settings` | GET|HEAD | `MDI_SCALE_SETTINGS` | Migrate to API |

## `SmithAgeingReportController`

- Source: `app/Http/Controllers/SmithAgeingReportController.php` (289 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgrp`, `clientsgs`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-ageing-report` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-ageing-report/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `SmithBookController`

- Source: `app/Http/Controllers/SmithBookController.php` (122 lines)
- Public methods: **2**
- Tables touched: `clients`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-book` | GET|HEAD | `MDI_SMITH_BOOK` | Migrate to API |
| `data()` | `/api/smith-book/data` | GET|HEAD | `MDI_SMITH_BOOK` | Migrate to API |

## `SmithController`

- Source: `app/Http/Controllers/SmithController.php` (563 lines)
- Public methods: **9**
- Tables touched: `accountm`, `clients`, `clientsgs`, `clientspict`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/api/smith` | GET|HEAD, POST | _none_ | Migrate to API |
| `show()` | `/api/smith/{code}` | GET|HEAD, PUT, DELETE | _none_ | Migrate to API |
| `store()` | `/api/smith` | GET|HEAD, POST | _none_ | Migrate to API |
| `update()` | `/api/smith/{code}` | GET|HEAD, PUT, DELETE | _none_ | Migrate to API |
| `destroy()` | `/api/smith/{code}` | GET|HEAD, PUT, DELETE | _none_ | Migrate to API |
| `photo()` | `/api/smith/photo` | GET|HEAD | _none_ | Migrate to API |
| `groups()` | `/api/smith/groups` | GET|HEAD | _none_ | Migrate to API |
| `states()` | `/api/smith/states` | GET|HEAD | _none_ | Migrate to API |
| `search()` | `/api/smith/search` | GET|HEAD | _none_ | Migrate to API |

## `SmithFixUnfixReportController`

- Source: `app/Http/Controllers/SmithFixUnfixReportController.php` (141 lines)
- Public methods: **2**
- Tables touched: `clients`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-fixunfix-report` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-fixunfix-report/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `SmithListController`

- Source: `app/Http/Controllers/SmithListController.php` (172 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgrp`, `clientsgs`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-list` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-list/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `SmithLotReportController`

- Source: `app/Http/Controllers/SmithLotReportController.php` (147 lines)
- Public methods: **2**
- Tables touched: `clients`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-lot-report` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-lot-report/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `SmithTransSummaryController`

- Source: `app/Http/Controllers/SmithTransSummaryController.php` (183 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgs`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-trans-summary` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-trans-summary/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `SmithWaAnalysisController`

- Source: `app/Http/Controllers/SmithWaAnalysisController.php` (202 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgrp`, `clientsgs`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-wa-analysis` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-wa-analysis/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `SmithWaSummaryController`

- Source: `app/Http/Controllers/SmithWaSummaryController.php` (269 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgrp`, `clientsgs`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/smith-wa-summary` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |
| `data()` | `/api/smith-wa-summary/data` | GET|HEAD | `MDI_GOLDSMITH_ANALYTICS` | Migrate to API |

## `StaffLeaveEntryController`

- Source: `app/Http/Controllers/StaffLeaveEntryController.php` (107 lines)
- Public methods: **3**
- Tables touched: `clients`, `staffleave`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/staff-leave-entry` | GET|HEAD | `MDI_STAFF_LEAVE_ENTRY` | Migrate to API |
| `loadData()` | `/api/staff-leave-entry/load` | GET|HEAD | `MDI_STAFF_LEAVE_ENTRY` | Migrate to API |
| `save()` | `/api/staff-leave-entry/save` | POST | `MDI_STAFF_LEAVE_ENTRY` | Migrate to API |

## `StaffLogUpdateController`

- Source: `app/Http/Controllers/StaffLogUpdateController.php` (400 lines)
- Public methods: **10**
- Tables touched: `clients`, `staff_log`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/staff-log-update` | GET|HEAD | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `connectDevice()` | `/api/staff-log-update/connect` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `downloadUsers()` | `/api/staff-log-update/download-users` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `downloadLogs()` | `/api/staff-log-update/download-logs` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `clearDeviceLogs()` | `/api/staff-log-update/clear-device` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `loadUsers()` | `/api/staff-log-update/users` | GET|HEAD | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `loadLogs()` | `/api/staff-log-update/logs` | GET|HEAD | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `updateLogs()` | `/api/staff-log-update/update` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `deleteLog()` | `/api/staff-log-update/delete` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |
| `clearLogs()` | `/api/staff-log-update/clear` | POST | `MDI_STAFF_LOG_UPDATE` | Migrate to API |

## `StaffPayrollController`

- Source: `app/Http/Controllers/StaffPayrollController.php` (344 lines)
- Public methods: **9**
- Tables touched: `generals`, `salary_register`, `salary_structure`, `staff`, `stafftrans`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/staff-payroll` | GET|HEAD | `MDI_STAFF_PAYROLL` | Migrate to API |
| `salarySlip()` | `/staff-payroll/salary-slip` | GET|HEAD | `MDI_STAFF_PAYROLL` | Migrate to API |
| `staffList()` | `/api/payroll/staff-list` | GET|HEAD | `MDI_STAFF_PAYROLL` | Migrate to API |
| `getStructure()` | `/api/payroll/structure` | GET|HEAD | `MDI_STAFF_PAYROLL` | Migrate to API |
| `saveStructure()` | `/api/payroll/save-structure` | POST | `MDI_STAFF_PAYROLL` | Migrate to API |
| `calculateSalary()` | `/api/payroll/calculate` | POST | `MDI_STAFF_PAYROLL` | Migrate to API |
| `saveSalary()` | `/api/payroll/save-salary` | POST | `MDI_STAFF_PAYROLL` | Migrate to API |
| `monthlyRegister()` | `/api/payroll/monthly-register` | GET|HEAD | `MDI_STAFF_PAYROLL` | Migrate to API |
| `slipData()` | `/api/payroll/slip-data` | GET|HEAD | `MDI_STAFF_PAYROLL` | Migrate to API |

## `StaffReportsController`

- Source: `app/Http/Controllers/StaffReportsController.php` (765 lines)
- Public methods: **13**
- Tables touched: `counter`, `incharge`, `items`, `salesm`, `sman`, `staff_log`, `staffcheckin`, `staffleave`, `staffwgtd`, `staffwgtm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/staff-reports` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `salesmanBook()` | `/api/staff-reports/salesman-book` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `salesmanSummary()` | `/api/staff-reports/salesman-summary` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `counterSales()` | `/api/staff-reports/counter-sales` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `inchargeReport()` | `/api/staff-reports/incharge-report` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `commissionReport()` | `/api/staff-reports/commission-report` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `performance()` | `/api/staff-reports/performance` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `termSummary()` | `/api/staff-reports/term-summary` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `attendanceReport()` | `/api/staff-reports/attendance` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `leaveReport()` | `/api/staff-reports/leave` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `staffLog()` | `/api/staff-reports/staff-log` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `ledger()` | `/api/staff-reports/ledger` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `wgtTrans()` | `/api/staff-reports/wgt-trans` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |

## `StaffTransactionController`

- Source: `app/Http/Controllers/StaffTransactionController.php` (485 lines)
- Public methods: **6**
- Tables touched: `clients`, `daybook`, `daybookpart`, `generali`, `staff_log`, `staffleave`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/staff-transaction` | GET|HEAD | `MDI_STAFF_TRANSACTION` | Migrate to API |
| `loadStaff()` | `/api/staff-transaction/load` | GET|HEAD | `MDI_STAFF_TRANSACTION` | Migrate to API |
| `calcSalary()` | `/api/staff-transaction/calc-salary` | POST | `MDI_STAFF_TRANSACTION` | Migrate to API |
| `logBasedCalc()` | `/api/staff-transaction/log-based` | POST | `MDI_STAFF_TRANSACTION` | Migrate to API |
| `save()` | `/api/staff-transaction/save` | POST | `MDI_STAFF_TRANSACTION` | Migrate to API |
| `lookupAccount()` | `/api/staff-transaction/lookup-account` | GET|HEAD | `MDI_STAFF_TRANSACTION` | Migrate to API |

## `StaffWgtTransactionController`

- Source: `app/Http/Controllers/StaffWgtTransactionController.php` (308 lines)
- Public methods: **9**
- Tables touched: `generali`, `items`, `sman`, `staffwgtd`, `staffwgtm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/staff-wgt-transaction` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `nextDoc()` | `/api/staff-wgt-transaction/next-doc` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `loadSman()` | `/api/staff-wgt-transaction/sman` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `lookupItem()` | `/api/staff-wgt-transaction/lookup-item` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `searchItems()` | `/api/staff-wgt-transaction/search-items` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `save()` | `/api/staff-wgt-transaction/save` | POST | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `get()` | `/api/staff-wgt-transaction/get` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `search()` | `/api/staff-wgt-transaction/search` | GET|HEAD | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |
| `cancel()` | `/api/staff-wgt-transaction/cancel` | POST | `MDI_STAFF_WGT_TRANSACTION` | Migrate to API |

## `StockController`

- Source: `app/Http/Controllers/StockController.php` (975 lines)
- Public methods: **6**
- Tables touched: `itemgrp`, `items`, `itemsstk`, `itemsubgrp`, `stktype`, `stocktypes`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock/opening-stock` | GET|HEAD | `MDI_STOCK_OPENING_STOCK` | Migrate to API |
| `update()` | `/stock/opening-stock/update` | POST | `MDI_STOCK_OPENING_STOCK` | Migrate to API |
| `ledger()` | `/stock/ledger` | GET|HEAD | `MDI_STOCK_LEDGER` | Migrate to API |
| `stockList()` | `/stock/list` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |
| `stockListData()` | `/api/stock/list/data` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |
| `ledgerExport()` | `/stock/ledger/export` | GET|HEAD | `MDI_STOCK_LEDGER` | Migrate to API |

## `StockPeriodLedgerController`

- Source: `app/Http/Controllers/StockPeriodLedgerController.php` (993 lines)
- Public methods: **3**
- Tables touched: `clients`, `items`, `stktype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock/period-ledger` | GET|HEAD | `MDI_STOCK_PERIOD_LEDGER` | Migrate to API |
| `itemHistory()` | `/stock/item-history` | GET|HEAD | `MDI_STOCK_ITEM_HISTORY` | Migrate to API |
| `itemSearch()` | `/api/stock/item-search` | GET|HEAD | _none_ | Migrate to API |

## `StockRegisterController`

- Source: `app/Http/Controllers/StockRegisterController.php` (915 lines)
- Public methods: **5**
- Tables touched: `clients`, `itemadj`, `itemgrp`, `items`, `itemsubgrp`, `orderdga`, `purchased`, `purchasem`, `purchaserd`, `purchaserm`, `refineryd`, `refinerym`, `salesd`, `salesm`, `salesrd`, `salesrm`, `smithd`, `smithm`, `stktype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock-register` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |
| `summaryIndex()` | `/stock-register-summary` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |
| `lookups()` | `/api/stock-register/lookups` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |
| `data()` | `/api/stock-register/data` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |
| `summaryData()` | `/api/stock-register-summary/data` | GET|HEAD | `MDI_STOCK_REGISTER` | Migrate to API |

## `StockSummaryCostWiseController`

- Source: `app/Http/Controllers/StockSummaryCostWiseController.php` (588 lines)
- Public methods: **2**
- Tables touched: _none directly_
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock-summary-cost-wise` | GET|HEAD | `MDI_STOCK_SUMMARY_COST_WISE` | Migrate to API |
| `show()` | `/stock-summary-cost-wise/show` | GET|HEAD | `MDI_STOCK_SUMMARY_COST_WISE` | Migrate to API |

## `StockSummaryRateWiseController`

- Source: `app/Http/Controllers/StockSummaryRateWiseController.php` (635 lines)
- Public methods: **2**
- Tables touched: _none directly_
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock-summary-rate-wise` | GET|HEAD | `MDI_STOCK_SUMMARY_RATE_WISE` | Migrate to API |
| `show()` | `/stock-summary-rate-wise/show` | GET|HEAD | `MDI_STOCK_SUMMARY_RATE_WISE` | Migrate to API |

## `StockSuspenseEntryController`

- Source: `app/Http/Controllers/StockSuspenseEntryController.php` (607 lines)
- Public methods: **3**
- Tables touched: `barcode`, `clients`, `delpart`, `generali`, `itemadj`, `items`, `itemsstk`, `modelm`, `sman`, `stktype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock-suspense-entry` | GET|HEAD | `MDI_STOCK_SUSPENSE_ENTRY` | Migrate to API |
| `picker()` | `/stock-suspense-entry/picker` | GET|HEAD | `MDI_STOCK_SUSPENSE_ENTRY` | Migrate to API |
| `api()` | `/api/stock-suspense-entry` | POST | `MDI_STOCK_SUSPENSE_ENTRY` | Migrate to API |

## `StockTypeController`

- Source: `app/Http/Controllers/StockTypeController.php` (254 lines)
- Public methods: **10**
- Tables touched: _none directly_
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stocktype` | GET|HEAD, POST | `MDI_STOCK_TYPE` | Migrate to API |
| `getByCode()` | `/stocktype/get-by-code` | POST | `MDI_STOCK_TYPE` | Migrate to API |
| `getList()` | `/stocktype/list` | GET|HEAD | `MDI_STOCK_TYPE` | Migrate to API |
| `checkCode()` | `/stocktype/check-code` | POST | `MDI_STOCK_TYPE` | Migrate to API |
| `store()` | `/stocktype` | GET|HEAD, POST | `MDI_STOCK_TYPE` | Migrate to API |
| `update()` | `/stocktype/{code}` | PUT, DELETE | `MDI_STOCK_TYPE` | Migrate to API |
| `checkUsage()` | `/stocktype/check-usage/{code}` | GET|HEAD | `MDI_STOCK_TYPE` | Migrate to API |
| `destroy()` | `/stocktype/{code}` | PUT, DELETE | `MDI_STOCK_TYPE` | Migrate to API |
| `getDefault()` | `/stocktype/default` | GET|HEAD | `MDI_STOCK_TYPE` | Migrate to API |
| `moduleSettings()` | `/stocktype/module-settings` | GET|HEAD | `MDI_STOCK_TYPE` | Migrate to API |

## `StockVerificationController`

- Source: `app/Http/Controllers/StockVerificationController.php` (420 lines)
- Public methods: **8**
- Tables touched: `barcode`, `barcode_dmddet`, `barcodedmd`, `counter`, `itemgrp`, `items`, `itemsubgrp`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/stock-verification` | GET|HEAD | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `lookupBarcode()` | `/api/stock-verification/lookup` | GET|HEAD | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `deleteItem()` | `/api/stock-verification/delete` | POST | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `freshMark()` | `/api/stock-verification/fresh-mark` | POST | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `finished()` | `/api/stock-verification/finished` | POST | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `updateAsCorrect()` | `/api/stock-verification/update-correct` | POST | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `summary()` | `/api/stock-verification/summary` | POST | `MDI_STOCK_VERIFICATION` | Migrate to API |
| `importFile()` | `/api/stock-verification/import-file` | POST | `MDI_STOCK_VERIFICATION` | Migrate to API |

## `SupplierBillwisePaymentController`

- Source: `app/Http/Controllers/SupplierBillwisePaymentController.php` (498 lines)
- Public methods: **2**
- Tables touched: `accountm`, `clients`, `collection`, `daybook`, `daybookpart`, `generald`, `generali`, `purchasem`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/supplier-billwise-payment` | GET|HEAD | `MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT` | Migrate to API |
| `api()` | `/api/accounts/supplier-billwise-payment` | POST | `MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT` | Migrate to API |

## `SupplierReportsController`

- Source: `app/Http/Controllers/SupplierReportsController.php` (266 lines)
- Public methods: **4**
- Tables touched: `accountm`, `clients`, `clientsgrp`, `daybook`, `purchasem`, `route`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `duedateIndex()` | `/suppliers/duedate-report` | GET|HEAD | `MDI_SUPPLIER_ANALYTICS` | Migrate to API |
| `duedateData()` | `/api/suppliers/duedate-report` | GET|HEAD | `MDI_SUPPLIER_ANALYTICS` | Migrate to API |
| `supplierListIndex()` | `/suppliers/list` | GET|HEAD | `MDI_SUPPLIER_ANALYTICS` | Migrate to API |
| `supplierListData()` | `/api/suppliers/list` | GET|HEAD | `MDI_SUPPLIER_ANALYTICS` | Migrate to API |

## `SuspenseEntryController`

- Source: `app/Http/Controllers/SuspenseEntryController.php` (443 lines)
- Public methods: **2**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `generald`, `generali`, `sman`, `software`, `suspentry`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/suspense-entry` | GET|HEAD | `MDI_ACCOUNTS_SUSPENSE_ENTRY` | Migrate to API |
| `api()` | `/api/accounts/suspense-entry` | POST | `MDI_ACCOUNTS_SUSPENSE_ENTRY` | Migrate to API |

## `SuspenseLedgerController`

- Source: `app/Http/Controllers/SuspenseLedgerController.php` (347 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `suspac`, `suspentry`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/suspense-ac-ledger` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

## `SuspenseMasterController`

- Source: `app/Http/Controllers/SuspenseMasterController.php` (144 lines)
- Public methods: **2**
- Tables touched: `generali`, `suspac`, `suspentry`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/suspense-master` | GET|HEAD | `MDI_ACCOUNTS_SUSPENSE_MASTER` | Migrate to API |
| `api()` | `/api/accounts/suspense-master` | POST | `MDI_ACCOUNTS_SUSPENSE_MASTER` | Migrate to API |

## `TallyExportController`

- Source: `app/Http/Controllers/TallyExportController.php` (213 lines)
- Public methods: **2**
- Tables touched: `accountm`, `daybook`, `daybookpart`, `items`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/tally-export` | GET|HEAD | `MDI_TALLY_EXPORT` | Migrate to API |
| `export()` | `/api/tally-export/export` | POST | `MDI_TALLY_EXPORT` | Migrate to API |

## `TaxPurchaseBookController`

- Source: `app/Http/Controllers/TaxPurchaseBookController.php` (475 lines)
- Public methods: **5**
- Tables touched: `clients`, `purchased`, `purchasem`, `salestype`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/tax-purchase-book` | GET|HEAD | `MDI_TAX_PURCHASE_BOOK` | Migrate to API |
| `lookups()` | `/api/tax-purchase-book/lookups` | GET|HEAD | `MDI_TAX_PURCHASE_BOOK` | Migrate to API |
| `data()` | `/api/tax-purchase-book/data` | GET|HEAD | `MDI_TAX_PURCHASE_BOOK` | Migrate to API |
| `billCorrectPreview()` | `/api/tax-purchase-book/bill-correct/preview` | POST | `MDI_TAX_PURCHASE_BOOK` | Migrate to API |
| `billCorrectApply()` | `/api/tax-purchase-book/bill-correct/apply` | POST | `MDI_TAX_PURCHASE_BOOK` | Migrate to API |

## `TdsReportController`

- Source: `app/Http/Controllers/TdsReportController.php` (145 lines)
- Public methods: **2**
- Tables touched: `clients`, `clientsgs`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/tds-report` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |
| `data()` | `/api/tds-report/data` | GET|HEAD | `MDI_JEWELLERY_ANALYTICS` | Migrate to API |

## `TermSummaryController`

- Source: `app/Http/Controllers/TermSummaryController.php` (825 lines)
- Public methods: **2**
- Tables touched: `accountm`, `advafter`, `clients`, `clients_kuridet`, `clientsgs`, `daybook`, `itemadj`, `items`, `orderdga`, `orderm`, `purchased`, `purchasem`, `purchaserd`, `purchaserm`, `refineryd`, `refinerym`, `salesd`, `salesm`, `salesrd`, `salesrm`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/term-summary` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |
| `data()` | `/api/term-summary` | GET|HEAD | `MDI_STAFF_ANALYTICS` | Migrate to API |

## `UserAccessController`

- Source: `app/Http/Controllers/UserAccessController.php` (284 lines)
- Public methods: **5**
- Tables touched: `owner_branches`, `user_company_access`, `userd`, `userhist`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/user-access` | GET|HEAD | `MDI_USER_ACCESS` | Migrate to API |
| `getUsers()` | `/api/user-access/users` | GET|HEAD | `MDI_USER_ACCESS` | Migrate to API |
| `getUser()` | `/api/user-access/user` | GET|HEAD | `MDI_USER_ACCESS` | Migrate to API |
| `saveUser()` | `/api/user-access/save` | POST | `MDI_USER_ACCESS` | Migrate to API |
| `deleteUser()` | `/api/user-access/delete` | POST | `MDI_USER_ACCESS` | Migrate to API |

## `VACheckListController`

- Source: `app/Http/Controllers/VACheckListController.php` (160 lines)
- Public methods: **2**
- Tables touched: `items`, `salesd`, `salesm`, `salesrd`, `salesrm`, `smithd`, `smithm`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/va-check-list` | GET|HEAD | `MDI_VA_CHECK_LIST` | Migrate to API |
| `data()` | `/api/va-check-list/data` | GET|HEAD | `MDI_VA_CHECK_LIST` | Migrate to API |

## `VACheckReportController`

- Source: `app/Http/Controllers/VACheckReportController.php` (164 lines)
- Public methods: **3**
- Tables touched: `salesm`, `salestype`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/va-check-report` | GET|HEAD | `MDI_VA_CHECK_REPORT` | Migrate to API |
| `lookups()` | `/api/va-check-report/lookups` | GET|HEAD | `MDI_VA_CHECK_REPORT` | Migrate to API |
| `data()` | `/api/va-check-report/data` | GET|HEAD | `MDI_VA_CHECK_REPORT` | Migrate to API |

## `WastageTableController`

- Source: `app/Http/Controllers/WastageTableController.php` (189 lines)
- Public methods: **4**
- Tables touched: `items`, `wstgtable`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/wastage-table` | GET|HEAD | `MDI_WASTAGE_TABLE` | Migrate to API |
| `validateItem()` | `/wastage-table/validate-item` | POST | `MDI_WASTAGE_TABLE` | Migrate to API |
| `showRows()` | `/wastage-table/show` | POST | `MDI_WASTAGE_TABLE` | Migrate to API |
| `save()` | `/wastage-table/save` | POST | `MDI_WASTAGE_TABLE` | Migrate to API |

## `WgtRcptPmntController`

- Source: `app/Http/Controllers/WgtRcptPmntController.php` (757 lines)
- Public methods: **2**
- Tables touched: `accountm`, `delpart`, `generald`, `generali`, `itemadj`, `items`, `itemsstk`, `sman`, `stktype`, `wgtrcptpmnt`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/wgt-rcpt-pmnt` | GET|HEAD | `MDI_WGT_RCPT_PMNT` | Migrate to API |
| `api()` | `/api/wgt-rcpt-pmnt` | POST | `MDI_WGT_RCPT_PMNT` | Migrate to API |

## `WhatsAppGatewayController`

- Source: `app/Http/Controllers/WhatsAppGatewayController.php` (166 lines)
- Public methods: **6**
- Tables touched: `generals`, `message_log`
- DB transactions: no
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `settings()` | `/whatsapp-gateway/settings` | GET|HEAD | `MDI_WHATSAPP_GATEWAY` | Migrate to API |
| `log()` | `/whatsapp-gateway/log` | GET|HEAD | `MDI_WHATSAPP_GATEWAY` | Migrate to API |
| `saveSettings()` | `/api/whatsapp/save-settings` | POST | `MDI_WHATSAPP_GATEWAY` | Migrate to API |
| `testSend()` | `/api/whatsapp/test-send` | POST | `MDI_WHATSAPP_GATEWAY` | Migrate to API |
| `logData()` | `/api/whatsapp/log` | GET|HEAD | `MDI_WHATSAPP_GATEWAY` | Migrate to API |
| `bulkSend()` | `/api/whatsapp/bulk-send` | POST | `MDI_WHATSAPP_GATEWAY` | Migrate to API |

## `YearEndAccountCloseController`

- Source: `app/Http/Controllers/YearEndAccountCloseController.php` (1,332 lines)
- Public methods: **3**
- Tables touched: `accountm`, `advafter`, `barcode`, `barcodedmd`, `clients`, `clientsgs`, `collection`, `daybook`, `daybookpart`, `daybookratewgt`, `generali`, `items`, `itemsothers`, `itemsstk`, `kuricolln`, `modelm`, `oitemtrand`, `oitemtranm`, `orderm`, `purchasem`, `salesm`
- DB transactions: **yes** — must be preserved in the API layer
- File download / CSV: no

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/year-end-account-close` | GET|HEAD | `MDI_YEAR_END_ACCOUNT_CLOSE` | Migrate to API |
| `initDocNos()` | `/api/year-end-account-close/init-doc-nos` | POST | `MDI_YEAR_END_ACCOUNT_CLOSE` | Migrate to API |
| `closeAccounts()` | `/api/year-end-account-close/close` | POST | `MDI_YEAR_END_ACCOUNT_CLOSE` | Migrate to API |

## `YearlyCashBalanceController`

- Source: `app/Http/Controllers/YearlyCashBalanceController.php` (150 lines)
- Public methods: **1**
- Tables touched: `accountm`, `daybook`
- DB transactions: no
- File download / CSV: **yes**

| Method | Routed at | HTTP | Permission | Disposition |
|---|---|---|---|---|
| `index()` | `/accounts/yearly-cash-balance` | GET|HEAD | `MDI_FINANCIAL_REPORTS` | Migrate to API |

