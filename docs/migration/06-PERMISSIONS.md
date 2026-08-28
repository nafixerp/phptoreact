# 06 — Permission & Authorization Map

## 1. How authorization works in the Laravel source

| Layer | Mechanism |
|---|---|
| Storage | Table `userd` — one row per (`code`, `menuitem`). An **allow-list**: the user must hold the row. |
| Enforcement | `App\Http\Middleware\CheckMenuAccess`, appended to the `web` group in `bootstrap/app.php`. |
| Route → permission | `App\Enums\Permission::matchPermissionForRequest()` — 922 lines of path + query-parameter regexes. |
| Catalogue | `App\Enums\Permission::all()` — **231 codes** in 18 groups. |
| Superuser bypass | User codes `ADMIN`, `MGR`, `DEVELOPER` skip every check. |
| Read-only | `userd.menuitem = 'READONLY'` → session `readonly = Y`; write controls hidden in Blade. |
| Menu | `MDI_MENU_LAYOUT` (`resources/views/user-access/index.blade.php`) is the permission tree shown on the Provide Access screen. |
| Fallback | If table `userd` does not exist, **all** access is granted. |

## 2. Two kinds of permission

| Kind | Count | Meaning | Example |
|---|---:|---|---|
| `MDI_*` — **menu access** | 190 | Gates a whole screen. Returned by `matchPermissionForRequest()`; checked by `CheckMenuAccess`. | `MDI_SALES_BILL_NEW` |
| **Behavioural flags** | 41 | Not route-gated. Read individually by controllers and views to allow/deny an *action within* a screen, or to hide a figure. Several are **negative** (`AFTERDATE` = *don't* allow after-date entry). | `ALLOWSALESCANCELLATION`, `AFTERDATE`, `READONLY` |

Both kinds live in the same `userd.menuitem` column. The migrated API keeps that single store —
no new permission tables — so existing grants continue to work unchanged.

### ⚠ Finding: the production database uses a *third*, obsolete vocabulary

The supplied production dump (`complete_database_export.sql`) contains **109 `userd` rows across 4 users**,
and **not one of them is an `MDI_*` code**. The values are PowerBuilder menu identifiers from the
system this application replaced — `m_tran_purch_edit`, `m_reprt_stkledger_itembased`,
`m_mast_users_provideaccess` — mixed with behavioural flags the Laravel code *does* recognise
(`AFTERDATE`, `CREDIT`, `ADMINBUTTON`, `ALLOWBCDETEDITINSALES`, `KURICOLLNEDIT`, …).

Consequences in the **existing** application, verified against the dump:

1. No user in the dump is `ADMIN`, `MGR` or `DEVELOPER`, so nobody gets the superuser bypass.
2. `CheckMenuAccess` therefore finds no matching `MDI_*` grant for any user and returns **403** for
   every screen except the dashboard shell.
3. The behavioural flags **do** work, because controllers read them by name rather than through the matcher.

This is reported, not silently corrected (§59, §108). The migrated system behaves identically —
same matcher, same table, same result — and the operational fix is a data task: grant `MDI_*` codes
through the Provide Access screen, or create an `ADMIN` user. `docs/migration/10-DATA-MIGRATION-PLAN.md`
carries a mapping from the obsolete `m_*` identifiers to their `MDI_*` equivalents so existing grants
can be translated rather than re-entered by hand.

## 3. Migration decisions

1. `userd` remains the single source of truth. No new tables, no re-grant.
2. `Permission::matchPermissionForRequest()` is reused **verbatim** by `ApiPermissionGuard`, so a
   route's required permission is byte-identical in both systems.
3. The React sidebar comes from `GET /api/v1/auth/menu`, which filters `config/navigation.php` by the
   caller's grants. **That filtering is cosmetic** — every endpoint is independently guarded (§9).
4. `READONLY` is enforced server-side: `ApiPermissionGuard` rejects `POST`/`PUT`/`PATCH`/`DELETE`
   for a read-only user before the controller runs.
5. The company database comes from the bearer token, never from the request (audit finding R4).

## 4. Permission catalogue (231)

### MDI System & Admin (13)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_DASHBOARD` | Dashboard (/dashboard) | _not on the menu_ | 1 |
| `MDI_APPLICATION_SETTINGS` | Application Settings (/application-settings) | Registration › System Settings › Update › Application<br>Registration › System Settings › Country, Currency & Religion | 9 |
| `MDI_ADMINISTRATION` | Administration (/administration) | Tools › Data Transfer<br>Tools › System Administration | 20 |
| `MDI_COMPANY_SELECT` | Company Select (/company-select) | _not on the menu_ | 6 |
| `MDI_CUSTOMER_CAMPAIGN` | Customer Campaign (/customer-campaign) | Transactions › Customer Greetings | 2 |
| `MDI_USER_ACCESS` | User Access (/user-access) | Registration › User Management › Provide Access | 5 |
| `MDI_ADMIN_USERS` | Admin Users (/admin/users) | _not on the menu_ | 6 |
| `MDI_STATES_ADDING` | States Adding (/states-adding) | Registration › State Master | 2 |
| `MDI_AI_INSIGHTS` | AI Analytics (/ai-insights) | Tools › AI Analytics | 1 |
| `MDI_PHONE_BOOK` | Contact Directory (/phone-book) | Tools › Contact Directory | 3 |
| `MDI_TASK_REMINDERS` | Task Reminders (/reminders) | Tools › Task Reminders | 6 |
| `MDI_BACKUP` | Data Backup & Restore (/backup) | Tools › Data Backup & Restore<br>Tools › Local Backup | 9 |
| `MDI_YEAR_END_ACCOUNT_CLOSE` | Financial Year Closing (/year-end-account-close) | Tools › Financial Year Closing | 3 |

### MDI Accounts (22)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_ACCOUNTS_AC_LEDGER` | A/c Ledger (/accounts/ac-ledger) | Accounts Reports › Account Ledger | 4 |
| `MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT` | Customer Billwise Receipt (/accounts/customer-billwise-rcpt) | Transactions › Accounts Transactions › Customer Receipt<br>Reports › Customer Analytics › Billwise Receivables | 2 |
| `MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT` | Supplier Billwise Payment (/accounts/supplier-billwise-payment) | Transactions › Accounts Transactions › Supplier Payment<br>Reports › Payment Analytics › Supplier Payment<br>Reports › Supplier Analytics › Billwise Payables | 2 |
| `MDI_ACCOUNTS_DEBIT_CREDIT_NOTE` | Debit / Credit Note (/accounts/debit-credit-note) | Transactions › Accounts Transactions › Adjustments | 2 |
| `MDI_ACCOUNTS_RATE_DIFF_ADJUSTMENT` | Rate Diff Adjustment (/accounts/rate-diff-adjustment) | Transactions › Accounts Transactions › Rate Adjustment | 1 |
| `MDI_ACCOUNTS_GROUP_AMT_ALLOCATION` | Group Amount Allocation (/accounts/group-amt-allocation) | Transactions › Accounts Transactions › Group Allocation | 1 |
| `MDI_ACCOUNTS_CHANGE_DUEDATE` | Change Due Date (/accounts/change-duedate) | Transactions › Accounts Transactions › Due Date Update | 1 |
| `MDI_ACCOUNTS_RESTART_DATE` | Account Restart Date (/accounts/restart-date) | Transactions › Accounts Transactions › Account Restart | 1 |
| `MDI_ACCOUNTS_AMT_WGT_TRANSFER` | Amt/Wgt Transfer Entry (/accounts/amt-wgt-transfer-entry) | Transactions › Accounts Transactions › Amount/Weight Transfer | 1 |
| `MDI_ACCOUNTS_PAYMENT_CONFIRMATION` | Payment Confirmation (/accounts/payment-confirmation) | Transactions › Accounts Transactions › Payment Approval<br>Reports › Payment Analytics › Payment Approval | 1 |
| `MDI_ACCOUNTS_DENOMINATION_ENTRY` | Denomination Entry (/accounts/denomination-entry) | Transactions › Accounts Transactions › Cash Denomination | 1 |
| `MDI_ACCOUNTS_EXPENSE_VOUCHER_ENTRY` | Expense Voucher Entry (/accounts/expense-voucher-entry) | Transactions › Accounts Transactions › Expense Entry | 1 |
| `MDI_ACCOUNTS_PARTY_CODE_MERGE` | Multi Bill To One Account (/accounts/party-code-merge) | Transactions › Accounts Transactions › Multi Bill To One Account | 5 |
| `MDI_ACCOUNTS_MASTER` | Account Master (/accounts/master/account) | Registration › Account Master › Account<br>Registration › Account Master › Position Settings<br>Registration › Account Master › Book Stock | 12 |
| `MDI_ACCOUNTS_RECEIPT` | Receipt (/accounts/receipt) | Transactions › Accounts Transactions › Receive Payment | 3 |
| `MDI_ACCOUNTS_PAYMENT` | Payment (/accounts/payment) | Transactions › Accounts Transactions › Make Payment | 3 |
| `MDI_ACCOUNTS_SUSPENSE_ENTRY` | Suspense Entry (/accounts/suspense-entry) | Transactions › Accounts Transactions › Suspense Entry | 2 |
| `MDI_ACCOUNTS_SUSPENSE_MASTER` | Suspense Master (/accounts/suspense-master) | _not on the menu_ | 2 |
| `MDI_ACCOUNTS_EDIT_ENTRY` | Account Edit Entry (/accounts/edit-entry) | Transactions › Accounts Transactions › Edit Payment<br>Transactions › Accounts Transactions › Reprint Payment<br>Transactions › Accounts Transactions › Edit Receipt | 2 |
| `MDI_ACCOUNTS_JOURNAL` | Journal (/accounts/journal) | Transactions › Accounts Transactions › Journal Entry<br>Accounts Reports › Journal Report | 3 |
| `MDI_ACCOUNTS_PDC_COLLECTION` | PDC Collection (/accounts/pdc-collection) | Transactions › Accounts Transactions › Cheque Processing<br>Transactions › Accounts Transactions › Discount Entry | 2 |
| `MDI_ACCOUNTS_DAILY_STATEMENT` | Daily Statement (/accounts/daily-statement) | Transactions › Accounts Transactions › Daily Entry | 2 |

### MDI Sales (19)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_SALES_BILL` | Sales Bill (/sales-bill) | _not on the menu_ | 0 |
| `MDI_SALES_BILL_NEW` | Sales Invoice - New (/sales-bill/bill) | Transactions › Sales Invoice › New Invoice | 23 |
| `MDI_SALES_BILL_EDIT` | Sales Invoice - Edit (/sales-bill/edit-picker) | Transactions › Sales Invoice › Edit Invoice | 1 |
| `MDI_SALES_BILL_CANCEL` | Sales Invoice - Cancel (/sales-bill/cancel-picker) | Transactions › Sales Invoice › Cancel Invoice | 1 |
| `MDI_SALES_BILL_PRINT` | Sales Bill Print (/sales-bill-print) | Transactions › Sales Invoice › Print Invoice | 2 |
| `MDI_SALES_QUOTATION` | Sales Quotation (/sales-bill/bill?qtn=1) | Transactions › Sales Invoice › Quotation | 0 |
| `MDI_SALES_QUOTATION_EDIT` | Sales Quotation - Edit (/sales-bill/edit-picker?qtn=1) | Transactions › Sales Invoice › Quotation Edit | 0 |
| `MDI_SALES_QUOTATION_CANCEL` | Sales Quotation - Cancel (/sales-bill/cancel-picker?qtn=1) | Transactions › Sales Invoice › Quotation Cancel | 0 |
| `MDI_SALES_BILL_CONFIRMATION` | Sales Bill Confirmation (/sales-bill-confirmation) | Transactions › Sales Invoice › Invoice Approval | 5 |
| `MDI_SALES_BOOK_REPORT` | Sales Book Report (/sales-book-report) | Reports › GST & Tax Reports › Sales Tax Report<br>Reports › GST & Tax Reports › Sales Return Tax Report<br>Reports › Sales Analytics › Sales Ledger | 6 |
| `MDI_MONTHLY_SALES_REPORT` | Monthly Sales Report (/monthly-sales-report) | Reports › Sales Analytics › Monthly Sales Report | 2 |
| `MDI_SALES_REGISTER` | Sales Register (/sales-register) | Reports › Sales Analytics › Sales Register | 3 |
| `MDI_SALESMAN_CATEGORY_REPORT` | Salesman Category Report (/salesman-category-report) | Reports › Sales Analytics › Salesman Category Report | 3 |
| `MDI_SALES_CHECK_LIST` | Sales Check List (/sales-check-list) | _not on the menu_ | 2 |
| `MDI_SALES_RETURN` | Sales Return (/sales-return) | Transactions › Sales Return › New Return<br>Transactions › Sales Return › Edit Return<br>Transactions › Sales Return › Print Return | 20 |
| `MDI_SALES_RETURN_REGISTER` | Sales Return Register (/sales-return-register) | Reports › Sales Analytics › Sales Return Register | 2 |
| `MDI_NET_SALES_REPORT` | Net Sales Report (/net-sales) | _not on the menu_ | 3 |
| `MDI_DELIVERY_STATUS_REPORT` | Delivery Status Report (/delivery-status) | _not on the menu_ | 4 |
| `MDI_POINT_CARD_POINTS_REPORT` | Point Card Points Report (/point-card-points) | Reports › Customer Analytics › Loyalty History | 3 |

### MDI Purchase (9)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_PURCHASE_BILL` | Purchase Bill (/purchase-bill) | Transactions › Purchase Invoice › New Purchase<br>Transactions › Purchase Invoice › Edit Purchase<br>Transactions › Purchase Invoice › Print Purchase | 20 |
| `MDI_PURCHASE_BILL_CONFIRMATION` | Purchase Bill Confirmation (/purchase-bill-confirmation) | Transactions › Purchase Invoice › Purchase Approval | 5 |
| `MDI_PURCHASE_RETURN` | Purchase Return (/purchase-return) | Transactions › Purchase Return › New Return<br>Transactions › Purchase Return › Edit Return<br>Transactions › Purchase Return › Print Return | 18 |
| `MDI_PURCHASE_CHECK_LIST` | Purchase Check List (/purchase-check-list) | _not on the menu_ | 2 |
| `MDI_PURCHASE_BOOK` | Purchase Book (/purchase-book) | Reports › Purchase Analytics › Purchase Ledger | 3 |
| `MDI_PURCHASE_REGISTER` | Purchase Register (/purchase-register) | Reports › Purchase Analytics › Purchase Register | 3 |
| `MDI_PURCHASE_RETURN_REGISTER` | Purchase Return Register (/purchase-return-register) | Reports › Purchase Analytics › Purchase Return Register | 2 |
| `MDI_DIAMOND_PURCHASE_BILL` | Diamond Purchase Bill (/diamond-purchase-bill) | Transactions › Diamond & Stone Entry › New Purchase › New<br>Transactions › Diamond & Stone Entry › New Purchase › Edit<br>Transactions › Diamond & Stone Entry › New Purchase › Cancel | 21 |
| `MDI_DIAMOND_PURCHASE_RETURN` | Diamond Purchase Return (/diamond-purchase-return) | Transactions › Diamond & Stone Entry › Return Entry › New<br>Transactions › Diamond & Stone Entry › Return Entry › Edit<br>Transactions › Diamond & Stone Entry › Return Entry › Cancel | 17 |

### MDI Stock & Barcode (18)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_STOCK_OPENING_STOCK` | Stock Opening Stock (/stock/opening-stock) | Registration › Item Master › Opening Stock Entry | 2 |
| `MDI_STOCK_LEDGER` | Stock Ledger (/stock/ledger) | _not on the menu_ | 2 |
| `MDI_STOCK_PERIOD_LEDGER` | Stock Period Ledger (/stock/period-ledger) | Reports › Stock Ledger › Group Ledger<br>Reports › Stock Ledger › Item Ledger<br>Reports › Stock Ledger › Subgroup Ledger | 1 |
| `MDI_STOCK_ITEM_HISTORY` | Stock Item History (/stock/item-history) | Reports › Inventory Reports › Item History | 1 |
| `MDI_STOCK_REGISTER` | Stock Register (/stock-register) | Reports › GST & Tax Reports › Stock Register<br>Reports › Inventory Reports › Stock Register<br>Reports › Inventory Reports › Stock Summary | 7 |
| `MDI_STOCK_VERIFICATION` | Stock Verification (/stock-verification) | Transactions › Barcode Management › Stock Check | 8 |
| `MDI_STOCK_SUMMARY_COST_WISE` | Stock Summary Cost Wise (/stock-summary-cost-wise) | _not on the menu_ | 2 |
| `MDI_STOCK_SUMMARY_RATE_WISE` | Stock Summary Rate Wise (/stock-summary-rate-wise) | _not on the menu_ | 2 |
| `MDI_STOCK_SUSPENSE_ENTRY` | Stock Suspense Entry (/stock-suspense-entry) | _not on the menu_ | 3 |
| `MDI_ITEM_STOCK_ADJUSTMENT` | Item Stock Adjustment (/item-stock-adjustment) | Transactions › Stock Management › Barcode Transfer<br>Transactions › Stock Management › Cancel Adjustment<br>Transactions › Stock Management › Edit Adjustment | 15 |
| `MDI_ITEM_STOCK_ADJUSTMENT_MULTI` | Item Stock Adjustment Multi (/item-stock-adjustment-multi) | _not on the menu_ | 0 |
| `MDI_ITEM_STOCK_ADD_LESS` | Item Stock Add/Less (/item-stock-add-less) | Transactions › Stock Management › Stock Adjustment | 2 |
| `MDI_ITEM_STOCK_ADJUSTMENT_COMPARE` | Item Stock Adjustment Compare (/item-stock-adjustment-compare) | _not on the menu_ | 0 |
| `MDI_BARCODE_SINGLE_ENTRY` | Barcode Single Entry (/barcode-single-entry) | Transactions › Barcode Management › Single Barcode | 8 |
| `MDI_BARCODE_MULTI_ENTRY` | Barcode Multi Entry (/barcode-multi-entry) | _not on the menu_ | 1 |
| `MDI_BARCODE_REGISTER` | Barcode Register (/barcode-register) | Reports › Sales Analytics › Barcode Sales Register | 2 |
| `MDI_BARCODE_PROFIT` | Barcode Profit Report (/barcode-profit) | Reports › Sales Analytics › Barcode Profit Analysis | 3 |
| `MDI_COUNTER_ISSUE` | Counter Issue (/counter-issue) | _not on the menu_ | 5 |

### MDI Orders & Goldsmith (26)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_ORDER_BILL` | Order Bill (/order-bill) | Transactions › Order Management › Edit Order<br>Transactions › Order Management › New Order | 17 |
| `MDI_ORDER_UPDATE` | Order Update (/order-update) | _not on the menu_ | 6 |
| `MDI_ORDER_BLOCK` | Order Block (/order-block) | Transactions › Order Management › Order Control | 4 |
| `MDI_ORDER_SALE` | Order Sale (/order-sale) | Transactions › Order Management › Convert to Sale<br>Transactions › Order Management › Edit Sale<br>Transactions › Sales Invoice › Edit Order Sale | 14 |
| `MDI_ORDER_ADVANCE_AFTER` | Order Advance After (/order-advance-after) | Transactions › Order Management › Advance After | 12 |
| `MDI_ORDER_RATE_FIX` | Order Rate Fix (/order-rate-fix) | Transactions › Order Management › Fix Rate | 3 |
| `MDI_ORDER_REPRINT` | Order Reprint (/order-reprint) | Transactions › Order Management › Reprint Order<br>Transactions › Sales Invoice › Reprint Order Sale | 3 |
| `MDI_ORDER_CANCEL` | Order Cancel (/order-cancel) | Transactions › Order Management › Cancel Order | 3 |
| `MDI_GOLDSMITH_TRANSACTIONS` | Goldsmith Transactions (/goldsmith-transactions) | Transactions › Goldsmith Work › Cancel Work<br>Transactions › Goldsmith Work › Create Work Note<br>Transactions › Goldsmith Work › Edit Work | 22 |
| `MDI_JEWELLERY_TRANSACTIONS` | Jewellery Processing (/goldsmith-transactions?type=J) | Transactions › Jewellery Processing › Cancel Entry<br>Transactions › Jewellery Processing › Edit Entry<br>Transactions › Jewellery Processing › Jewellery Entry | 0 |
| `MDI_PARTY_WGT_DEPOSIT` | Customer Weight Deposit (/goldsmith-transactions?type=C) | Transactions › Customer Weight Deposit › Deposit Entry<br>Transactions › Customer Weight Deposit › Edit Deposit<br>Transactions › Customer Weight Deposit › Cancel Deposit | 0 |
| `MDI_GOLD_RATE_STORY` | Gold Rate Story (/gold-rate-story) | _not on the menu_ | 2 |
| `MDI_WGT_RCPT_PMNT` | Weight Receipt / Payment (/wgt-rcpt-pmnt) | _not on the menu_ | 2 |
| `MDI_PARTY_OP_WEIGHT` | Party Opening Weight (/party-op-weight) | _not on the menu_ | 2 |
| `MDI_DEPOSITORS_INT_POST` | Depositors Interest Posting (/depositors-int-post) | _not on the menu_ | 2 |
| `MDI_PURITY_TESTING` | Purity Testing (/purity-testing) | _not on the menu_ | 3 |
| `MDI_PURITY_CERTIFICATE` | Purity Certificate (/purity-certificate) | _not on the menu_ | 2 |
| `MDI_REFINERY_BILL` | Refinery Bill & Return (/refinery-bill, /refinery-return) | Transactions › Refinery Operations › Cancel Entry<br>Transactions › Refinery Operations › Edit Entry<br>Transactions › Refinery Operations › New Refinery Entry | 23 |
| `MDI_RUFF_WORK` | Ruff Work (/ruff-work) | _not on the menu_ | 2 |
| `MDI_OTHER_ITEM_TRANS` | Other Item Transaction (/other-item-trans) | Transactions › Other Item Transactions › Other Purchase › New<br>Transactions › Other Item Transactions › Other Purchase › Edit<br>Transactions › Other Item Transactions › Other Purchase › Cancel | 3 |
| `MDI_EINVOICE_REGISTER` | E-Invoice Register (/e-invoice-register) | Transactions › Sales Invoice › E-Invoice Register<br>Reports › GST & Tax Reports › E-Invoice Register | 8 |
| `MDI_SCHEME_COLLECTION` | Scheme / Kuri Collection (/kuri-collection) | Sheme/Chitty › Chit Scheme › Collection Entry<br>Sheme/Chitty › Chitty Weight Management › Collection | 7 |
| `MDI_SCHEME_CLOSE` | Close Scheme / Kuri (/kuri-finish/close-scheme) | Sheme/Chitty › Chit Scheme › Close Scheme<br>Sheme/Chitty › Chit Scheme › Draw Process<br>Sheme/Chitty › Chitty Weight Management › Close Scheme | 2 |
| `MDI_SCHEME_INTEREST` | Scheme / Kuri Interest Posting (/kuri-int-post) | Sheme/Chitty › Chit Scheme › Interest Calculation<br>Sheme/Chitty › Chitty Weight Management › Interest | 2 |
| `MDI_SCHEME_PASSBOOK` | Passbook Print (/passbook-print) | Sheme/Chitty › Chitty Weight Management › Passbook Print | 6 |
| `MDI_SCHEME_REFUND` | Scheme / Kuri Refund (/kuri-finish/refund) | Sheme/Chitty › Chitty Weight Management › Refund | 1 |

### MDI Customers & Masters (38)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_CUSTOMER` | Customer (/customer) | Registration › Customer Master<br>Reports › Customer Analytics › Collection Report<br>Reports › Customer Analytics › Credit Details | 38 |
| `MDI_SUPPLIER_MASTER` | Supplier Master (/customer?type=S) | Registration › Supplier Master | 0 |
| `MDI_GOLDSMITH_MASTER` | Goldsmith Master (/customer?type=G) | Registration › Goldsmith Master | 0 |
| `MDI_REFINER_MASTER` | Refiner Master (/customer?type=R) | Registration › Refiner Master | 0 |
| `MDI_JEWELLERY_MASTER` | Jewellery Master (/customer?type=J) | Registration › Jewellery Master | 0 |
| `MDI_DEPOSITOR_MASTER` | Depositor Weight (/customer?type=D) | Registration › Depositor Weight | 0 |
| `MDI_STAFF_MASTER` | Staff Master (/customer?type=F) | Registration › Staff Master<br>Transactions › Staff Management › Staff Master | 0 |
| `MDI_SALESMAN_MASTER` | Salesman Master (/accounts/master/sales-man) | Registration › Salesman Master | 2 |
| `MDI_CUSTOMER_POPUP` | Customer Popup Routes (/customer/popup/routes) | _not on the menu_ | 10 |
| `MDI_SEARCH_ITEMS` | Search Items (/search-items) | _not on the menu_ | 0 |
| `MDI_GROUPS` | Groups (/groups) | Registration › Item Master › Groups | 2 |
| `MDI_SUB_GROUPS` | Sub Groups (/sub-groups) | Registration › Item Master › Sub Groups | 3 |
| `MDI_PURITY_TYPE` | Purity Type (/purity-type) | Registration › Item Master › Purity Type | 3 |
| `MDI_REGIONAL_HELP` | Regional Help (/regional-help) | _not on the menu_ | 1 |
| `MDI_ITEM_TEMP` | Item Temp (/item-temp) | _not on the menu_ | 6 |
| `MDI_ITEM_HELP` | Item Help (/item-help) | _not on the menu_ | 1 |
| `MDI_OTHER_ITEMS` | Other Items (/other-items) | Registration › Item Master › Other Items | 6 |
| `MDI_COUNTERS` | Counters (/counters) | _not on the menu_ | 3 |
| `MDI_WASTAGE_TABLE` | Wastage Table (/wastage-table) | _not on the menu_ | 4 |
| `MDI_BILL_PREFIX` | Bill Prefix (/bill-prefix) | Registration › Invoice Settings | 4 |
| `MDI_PARTY_MC_TABLE` | Party MC Table (/partymctable) | _not on the menu_ | 8 |
| `MDI_MC_TABLE` | MC Table (/mctable) | _not on the menu_ | 8 |
| `MDI_GIFT_TABLE` | Gift Table (/gift-table) | _not on the menu_ | 2 |
| `MDI_POINT_CARD` | Point Card (/point-card) | Registration › Loyalty Program | 3 |
| `MDI_DENOMINATION_MASTER` | Denomination Master (/denomination-master) | _not on the menu_ | 4 |
| `MDI_OP_BILL_CREATION_CUSTOMERS` | Opening Bill Creation Customers (/op-bill-creation/customers) | _not on the menu_ | 5 |
| `MDI_ITEM_MASTER` | Item Master (/item-master) | Registration › Item Master › Item Add/Edit | 8 |
| `MDI_STOCK_TYPE` | Stock Type (/stocktype) | _not on the menu_ | 8 |
| `MDI_MODEL_MASTER` | Model Master (/models) | Registration › Item Master › Models | 5 |
| `MDI_REORDER` | Reorder (/reorder) | _not on the menu_ | 5 |
| `MDI_RATE_UPDATE` | Rate Update (/rate/update) | Registration › System Settings › Update › Rate | 1 |
| `MDI_RATE_HISTORY` | Rate History (/rate/history) | _not on the menu_ | 1 |
| `MDI_KURI_DETAILS` | Kuri Details (/kuri-details) | Sheme/Chitty › Chit Scheme › Add Members<br>Sheme/Chitty › Chitty Weight Management › Register Customer | 6 |
| `MDI_KURI_TYPE_MASTER` | Kuri Type Master (/kuri-type-master) | Registration › Scheme Master | 5 |
| `MDI_ALLOYS` | Alloys (/master/alloys) | _not on the menu_ | 0 |
| `MDI_FASHION` | Fashion (/master/fashion) | _not on the menu_ | 0 |
| `MDI_AREA` | Area (/master/area) | _not on the menu_ | 0 |
| `MDI_ROUTE` | Route (/master/route) | _not on the menu_ | 0 |

### MDI Reports & Books (27)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_DAYBOOK` | Day Book (/daybook) | Accounts Reports › Daybook | 1 |
| `MDI_DAY_SUMMARY` | Day Summary (/day-summary) | _not on the menu_ | 2 |
| `MDI_MARKED_LIST` | Marked List (/marked-list) | _not on the menu_ | 3 |
| `MDI_MC_PROFIT` | MC Profit (/mc-profit) | Reports › Sales Analytics › Making Charge Profit | 3 |
| `MDI_VA_CHECK_LIST` | VA Check List (/va-check-list) | _not on the menu_ | 2 |
| `MDI_VA_CHECK_REPORT` | VA Check Report (/va-check-report) | Reports › Sales Analytics › VA Report | 3 |
| `MDI_FINANCIAL_STATEMENTS` | Financial Statements (/reports/financial-statements) | Accounts Reports › Trial Balance › Upto a date<br>Accounts Reports › Trial Balance › Between two dates<br>Accounts Reports › Profit & Loss › Upto a Date | 2 |
| `MDI_SMITH_BOOK` | Smith Book (/smith-book) | Reports › GST & Tax Reports › Goldsmith Tax Report | 2 |
| `MDI_TAX_PURCHASE_BOOK` | Tax Purchase Book (/tax-purchase-book) | Reports › GST & Tax Reports › Purchase Tax Report | 5 |
| `MDI_JEWLLERY_BOOK` | Jewllery Book (/jewllery-book) | Reports › GST & Tax Reports › Jewellery Tax Report | 3 |
| `MDI_OUTSTANDING_TAX` | Outstanding Tax (/outstanding-tax) | Reports › GST & Tax Reports › Pending Tax Report | 2 |
| `MDI_FINANCIAL_REPORTS` | Financial Reports (Advanced Reports Menu) | Reports › Cash Balance<br>Reports › Customer Analytics › Receivables<br>Reports › Purchase Analytics › Credit Purchase Balance | 23 |
| `MDI_BARCODE_REPORTS` | Barcode Reports (Advanced Reports Menu) | Reports › Barcode Reports › Barcode History<br>Reports › Barcode Reports › Barcode List<br>Reports › Barcode Reports › Comparison Report | 7 |
| `MDI_CUSTOMER_ANALYTICS` | Customer Analytics (Advanced Reports Menu) | Reports › Customer Analytics › Account Summary | 0 |
| `MDI_DEPOSIT_ANALYTICS` | Deposit Analytics (Advanced Reports Menu) | Reports › Deposit Analytics › Deposit Ledger<br>Reports › Deposit Analytics › Deposit Summary<br>Reports › Deposit Analytics › Deposit Transactions | 10 |
| `MDI_GOLDSMITH_ANALYTICS` | Goldsmith Analytics (Advanced Reports Menu) | Reports › Goldsmith Analytics › Goldsmith List<br>Reports › Goldsmith Analytics › Pending Work Ageing<br>Reports › Goldsmith Analytics › Work Summary | 14 |
| `MDI_GST_TAX_REPORTS` | GST & Tax Reports (Advanced Reports Menu) | _not on the menu_ | 0 |
| `MDI_INVENTORY_REPORTS` | Inventory Reports (Advanced Reports Menu) | Reports › Inventory Reports › Item Profit<br>Reports › Inventory Reports › Rate History<br>Reports › Inventory Reports › Rate Report | 21 |
| `MDI_JEWELLERY_ANALYTICS` | Jewellery Analytics (Advanced Reports Menu) | Reports › Jewellery Analytics › Account Summary<br>Reports › Jewellery Analytics › Jewellery Summary<br>Reports › Jewellery Analytics › TDS Report | 11 |
| `MDI_ORDER_ANALYTICS` | Order Analytics (Advanced Reports Menu) | Reports › Order Analytics › Advance Report<br>Reports › Order Analytics › Order Entries<br>Reports › Order Analytics › Order Numbers | 12 |
| `MDI_OTHER_ITEM_REPORTS` | Other Item Reports (Advanced Reports Menu) | Reports › Other Item Reports › Purchase Ledger<br>Reports › Other Item Reports › Purchase Register<br>Reports › Other Item Reports › Sales Ledger | 13 |
| `MDI_OTHER_REPORTS` | Other Reports (Advanced Reports Menu) | _not on the menu_ | 0 |
| `MDI_CHITTY_ANALYTICS` | Chitty Management Analytics (Advanced Reports Menu) | _not on the menu_ | 0 |
| `MDI_STAFF_ANALYTICS` | Staff Analytics (Advanced Reports Menu) | Transactions › Staff Management › Staff Reports<br>Reports › Staff Analytics › Activity Log<br>Reports › Staff Analytics › Attendance Report | 15 |
| `MDI_SUPPLIER_ANALYTICS` | Supplier Analytics (Advanced Reports Menu) | Reports › Supplier Analytics › Account Summary<br>Reports › Supplier Analytics › Due Date Report<br>Reports › Supplier Analytics › Supplier List | 4 |
| `MDI_REFINERY_ANALYTICS` | Refinery Analytics (Advanced Reports Menu) | Reports › Refinery Analytics › Account Summary<br>Reports › Refinery Analytics › Loss Comparison Report<br>Reports › Refinery Analytics › Refinery Analysis | 10 |
| `MDI_REPAIR_ANALYTICS` | Repair Analytics (Advanced Reports Menu) | Reports › Repair Analytics › Pending Repairs<br>Reports › Repair Analytics › Repair Reports<br>Reports › Repair Analytics › Returned Repairs | 6 |

### MDI New Modules (9)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_WHATSAPP_GATEWAY` | WhatsApp / SMS Gateway (/whatsapp-gateway) | Tools › WhatsApp / SMS › Gateway Settings<br>Tools › WhatsApp / SMS › Message Log | 6 |
| `MDI_GSTR_REPORTS` | GST Reports - GSTR-1 / GSTR-3B / HSN (/gstr-reports) | Reports › GST Reports › GSTR-1 / GSTR-3B / HSN | 2 |
| `MDI_GOLD_LOAN` | Gold Loan (/gold-loan) | _not on the menu_ | 7 |
| `MDI_CATALOGUE` | Product Image Catalogue (/catalogue) | Registration › Product Catalogue › Image Manager<br>Registration › Product Catalogue › Product Gallery | 6 |
| `MDI_TALLY_EXPORT` | Tally Export (/tally-export) | Tools › Tally Export | 2 |
| `MDI_HALLMARK` | Hallmarking Records - BIS (/hallmark) | _not on the menu_ | 6 |
| `MDI_STAFF_PAYROLL` | Staff Payroll (/staff-payroll) | Transactions › Staff Management › Staff Payroll | 9 |
| `MDI_BRANCH_MANAGEMENT` | Branch Management (/branch-master, /branch-transfer) | Registration › Branch Management › Branch Master<br>Registration › Branch Management › Inter-Branch Transfer<br>Reports › Branch Reports › Transfer Report | 9 |
| `MDI_SCALE_SETTINGS` | Digital Weighing Scale Settings (/scale-settings) | Tools › Scale Settings | 3 |

### MDI Staff & Repair (9)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MDI_STAFF_TRANSACTION` | Staff Transaction (/staff-transaction) | Transactions › Staff Management › Staff Entry | 6 |
| `MDI_STAFF_LOG_UPDATE` | Staff Log Update (/staff-log-update) | Transactions › Staff Management › Attendance Log | 10 |
| `MDI_STAFF_LEAVE_ENTRY` | Staff Leave Entry (/staff-leave-entry) | Transactions › Staff Management › Leave Management | 3 |
| `MDI_STAFF_WGT_TRANSACTION` | Staff Weight Transaction (/staff-wgt-transaction) | Transactions › Staff Management › Weight Handling | 9 |
| `MDI_REPAIR_COMPLAINTS` | Repair Complaints (/repair-complaints) | _not on the menu_ | 5 |
| `MDI_REPAIR_RECEIPT_MEMO_PARTY` | Repair Receipt Memo To Party (/remake-rcpt-memo-to-party) | Transactions › Repair & Remake › Receive from Customer › New<br>Transactions › Repair & Remake › Receive from Customer › Edit<br>Transactions › Repair & Remake › Receive from Customer › Cancel | 13 |
| `MDI_REPAIR_SMITH_MEMO` | Repair / Remake Smith Memo (/goldsmith-transactions?type=R) | Transactions › Repair & Remake › Return to Customer › New<br>Transactions › Repair & Remake › Return to Customer › Edit<br>Transactions › Repair & Remake › Return to Customer › Cancel | 0 |
| `MDI_REPAIR_ISSUE_MEMO_PARTY` | Repair Issue Memo To Party (/remake-issue-memo-party) | _not on the menu_ | 11 |
| `MDI_REPAIR_RETURN` | Repair Return (/repair-return) | _not on the menu_ | 13 |

### Barcode Management (6)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `BCSTATUSEDIT` | Allow Barcode Status Edit | _not on the menu_ | 0 |
| `BCDETAILSEDIT` | Allow Barcode Details Edit | _not on the menu_ | 0 |
| `BCDETAILSDELETE` | Allow Barcode Details Delete | _not on the menu_ | 0 |
| `BCCOMPULSORY` | BC Compulsory | _not on the menu_ | 0 |
| `ALLOWBCDETEDITINSALES` | Allow Edit BC Details in Sales | _not on the menu_ | 0 |
| `ALLOWBCCREATIONINSMITHJEWLENTRY` | Allow Barcode Creation in Jewl Entry | _not on the menu_ | 0 |

### Sales & Orders (6)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `ALLOWSALESCANCELLATION` | Allow Sales Cancellation | _not on the menu_ | 0 |
| `ALLOWESTIMATECANCELLATION` | Allow Sales Estimate Cancellation | _not on the menu_ | 0 |
| `ALLOWPREVNEXTBUTTONSINSALES` | Allow Prev / Next Buttons in Sales | _not on the menu_ | 0 |
| `ITEMADJUSTMENTINSALES` | Allow Item Adjustment in Sales | _not on the menu_ | 0 |
| `ITEMADJDIFFTYPE` | Allow Item Adjustment Different Types | _not on the menu_ | 0 |
| `ALLOWORDERBLOCKOPN` | Allow Order Block Open | _not on the menu_ | 0 |

### Purchase & Payment (3)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `ALLOWPURCHASECONFIRMATION` | Allow Purchase Confirmation | _not on the menu_ | 0 |
| `ALLOWPMNTCONFIRMATION` | Allow Payment Confirmation | _not on the menu_ | 0 |
| `KURICOLLNEDIT` | Allow Kuri/Scheme Collection Edit | _not on the menu_ | 0 |

### Jewellery / Smith (1)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `ALLOWJEWLSMITHMANUALDOCNO` | Allow Jewl/Smith Manual Doc No | _not on the menu_ | 0 |

### Master Data (6)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `MASTEREDIT` | Don't Allow Master Edit | _not on the menu_ | 0 |
| `MASTERDELETE` | Don't Allow Master Delete | _not on the menu_ | 0 |
| `MASTEROBEDIT` | Don't Allow Master Opening Balance Edit | _not on the menu_ | 0 |
| `JOURNALALTER` | Don't Allow Journal Alter | _not on the menu_ | 0 |
| `ONLINEEDIT` | Don't Allow Online Edit | _not on the menu_ | 0 |
| `RATESETUP` | Allow Rate Setup | _not on the menu_ | 0 |

### Transactions (4)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `PREVIOUSDATE` | Don't Allow Previous Date Entry | _not on the menu_ | 0 |
| `AFTERDATE` | Don't Allow After Date Entry | _not on the menu_ | 0 |
| `PREVIOUSANDAFTERDATE` | Don't Allow Previous and After Date Entry | _not on the menu_ | 0 |
| `CREDIT` | Don't Allow Credit | _not on the menu_ | 0 |

### Display Options (12)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `SHOWPARTYBAL` | Show Party Balance in Transactions | _not on the menu_ | 0 |
| `SHOWDISCINRCPT` | Show Discount in Receipt | _not on the menu_ | 0 |
| `SHOWDISCINPMNT` | Show Discount in Payment | _not on the menu_ | 0 |
| `SHOWEDITUPDATEINBILLCONFIRMATION` | Show Edit/Update in Confirmation | _not on the menu_ | 0 |
| `SHOWAVGPCOSTANDVAINSALES` | Show Avg Cost / VA% in Sales | _not on the menu_ | 0 |
| `SHOWCOSTDETAILSINBCLIST` | Show Cost Details in BC List | _not on the menu_ | 0 |
| `NOSUPPBALINSEMI` | Don't Show Supplier Balance in Semi | _not on the menu_ | 0 |
| `NOPARTYBALINSEMI` | Don't Show Party Balance in Semi | _not on the menu_ | 0 |
| `NOSMITHBALINSEMI` | Don't Show Smith Balance in Semi | _not on the menu_ | 0 |
| `NOSTAFFBAL` | Don't Show Staff Balance | _not on the menu_ | 0 |
| `NOITEMWGT` | Don't Show Item Weight | _not on the menu_ | 0 |
| `NOTOTSTOCK` | Don't Show Total Stock | _not on the menu_ | 0 |

### Access Control (3)

| Code | Description | Menu location | Routes guarded |
|---|---|---|---|
| `ADMINBUTTON` | Show Admin Button | _not on the menu_ | 0 |
| `ALLOWSECONDARYDBSYNC` | Allow Secondary Save | _not on the menu_ | 0 |
| `READONLY` | Read Only | _not on the menu_ | 0 |

## 5. Routes that resolve to no permission (107)

`matchPermissionForRequest()` returns `null` for these, so any authenticated user may call them.
They are enumerated here so none is overlooked (§57, §110, §114).

| Route | Handler | Classification |
|---|---|---|
| `/` | `Closure` | **Public** (pre-authentication) |
| `/api/accounts/customer-ledger` | `AccountLedgerController@customerLedgerApi` | Shared helper — authenticated only |
| `/api/ai/business-insights` | `AiInsightsController@businessInsights` | Shared helper — authenticated only |
| `/api/ai/chatbot` | `AiInsightsController@chatbot` | Shared helper — authenticated only |
| `/api/ai/customer-analytics` | `AiInsightsController@customerAnalytics` | Shared helper — authenticated only |
| `/api/ai/customer-followup` | `AiInsightsController@customerFollowup` | Shared helper — authenticated only |
| `/api/ai/fraud-alerts` | `AiInsightsController@fraudAlerts` | Shared helper — authenticated only |
| `/api/ai/inventory-prediction` | `AiInsightsController@inventoryPrediction` | Shared helper — authenticated only |
| `/api/ai/order-predictions` | `AiInsightsController@orderPredictions` | Shared helper — authenticated only |
| `/api/ai/report-assistant` | `AiInsightsController@reportAssistant` | Shared helper — authenticated only |
| `/api/ai/sales-assistant` | `AiInsightsController@salesAssistant` | Shared helper — authenticated only |
| `/api/ai/sales-cashflow-forecast` | `AiInsightsController@salesCashFlowForecast` | Shared helper — authenticated only |
| `/api/ai/stock-recommendations` | `AiInsightsController@stockRecommendations` | Shared helper — authenticated only |
| `/api/amt-wgt-transfer/init` | `AmtWgtTransferController@init` | Shared helper — authenticated only |
| `/api/amt-wgt-transfer/load-party` | `AmtWgtTransferController@loadParty` | Shared helper — authenticated only |
| `/api/amt-wgt-transfer/save` | `AmtWgtTransferController@save` | Shared helper — authenticated only |
| `/api/amt-wgt-transfer/search-party` | `AmtWgtTransferController@searchParty` | Lookup / autocomplete — authenticated only |
| `/api/barcode-entry/action` | `BarcodeEntryController@action` | Shared helper — authenticated only |
| `/api/barcode-entry/delete` | `BarcodeEntryController@delete` | Shared helper — authenticated only |
| `/api/barcode-entry/get` | `BarcodeEntryController@get` | Shared helper — authenticated only |
| `/api/barcode-entry/load-document` | `BarcodeEntryController@loadDocument` | Shared helper — authenticated only |
| `/api/barcode-entry/load-item` | `BarcodeEntryController@loadItem` | Shared helper — authenticated only |
| `/api/barcode-entry/lookups` | `BarcodeEntryController@lookups` | Lookup / autocomplete — authenticated only |
| `/api/barcode-entry/next-barcode` | `BarcodeEntryController@nextBarcode` | Shared helper — authenticated only |
| `/api/barcode-entry/next-docno` | `BarcodeEntryController@nextDocNo` | Shared helper — authenticated only |
| `/api/barcode-entry/print` | `BarcodeEntryController@printBarcode` | Print view — authenticated only |
| `/api/barcode-entry/print-pair` | `BarcodeEntryController@printBarcodePair` | Print view — authenticated only |
| `/api/barcode-entry/print-sample` | `BarcodeEntryController@printSample` | Print view — authenticated only |
| `/api/barcode-entry/save` | `BarcodeEntryController@save` | Shared helper — authenticated only |
| `/api/barcode-entry/search` | `BarcodeEntryController@search` | Lookup / autocomplete — authenticated only |
| `/api/barcode-multi/delete` | `BarcodeMultiEntryController@deleteBarcode` | Shared helper — authenticated only |
| `/api/barcode-multi/load-document` | `BarcodeMultiEntryController@loadDocument` | Shared helper — authenticated only |
| `/api/barcode-multi/load-item` | `BarcodeMultiEntryController@loadItem` | Shared helper — authenticated only |
| `/api/barcode-multi/next-barcode` | `BarcodeMultiEntryController@nextBarcode` | Shared helper — authenticated only |
| `/api/barcode-multi/next-docno` | `BarcodeMultiEntryController@nextDocNo` | Shared helper — authenticated only |
| `/api/barcode-multi/save` | `BarcodeMultiEntryController@save` | Shared helper — authenticated only |
| `/api/change-duedate/load-party` | `ChangeDuedateController@loadParty` | Shared helper — authenticated only |
| `/api/change-duedate/save` | `ChangeDuedateController@save` | Shared helper — authenticated only |
| `/api/change-duedate/search-party` | `ChangeDuedateController@searchParty` | Lookup / autocomplete — authenticated only |
| `/api/denomination-entry/load` | `DenominationEntryController@load` | Shared helper — authenticated only |
| `/api/denomination-entry/save` | `DenominationEntryController@save` | Shared helper — authenticated only |
| `/api/expense-voucher/bill-types` | `ExpenseVoucherEntryController@loadBillTypes` | Shared helper — authenticated only |
| `/api/expense-voucher/defaults` | `ExpenseVoucherEntryController@defaults` | Shared helper — authenticated only |
| `/api/expense-voucher/get` | `ExpenseVoucherEntryController@get` | Shared helper — authenticated only |
| `/api/expense-voucher/lookup-party` | `ExpenseVoucherEntryController@lookupParty` | Lookup / autocomplete — authenticated only |
| `/api/expense-voucher/next-doc` | `ExpenseVoucherEntryController@nextDoc` | Shared helper — authenticated only |
| `/api/expense-voucher/save` | `ExpenseVoucherEntryController@save` | Shared helper — authenticated only |
| `/api/expense-voucher/search` | `ExpenseVoucherEntryController@search` | Lookup / autocomplete — authenticated only |
| `/api/expense-voucher/search-account` | `ExpenseVoucherEntryController@searchAccount` | Lookup / autocomplete — authenticated only |
| `/api/expense-voucher/search-party` | `ExpenseVoucherEntryController@searchParty` | Lookup / autocomplete — authenticated only |
| `/api/goldsmith-new-work-note/delete` | `GoldsmithNewWorkNoteController@delete` | Shared helper — authenticated only |
| `/api/goldsmith-new-work-note/list` | `GoldsmithNewWorkNoteController@list` | Shared helper — authenticated only |
| `/api/goldsmith-new-work-note/save` | `GoldsmithNewWorkNoteController@save` | Shared helper — authenticated only |
| `/api/group-amt-allocation/groups` | `GroupAmtAllocationController@groups` | Shared helper — authenticated only |
| `/api/group-amt-allocation/save` | `GroupAmtAllocationController@save` | Shared helper — authenticated only |
| `/api/group-amt-allocation/search-account` | `GroupAmtAllocationController@searchAccount` | Lookup / autocomplete — authenticated only |
| `/api/group-amt-allocation/set-def` | `GroupAmtAllocationController@setDef` | Shared helper — authenticated only |
| `/api/group-amt-allocation/show` | `GroupAmtAllocationController@show` | Shared helper — authenticated only |
| `/api/kuri-finish` | `KuriFinishController@api` | Shared helper — authenticated only |
| `/api/owner/admin/branches` | `OwnerAppApiController@branchCreate` | Shared helper — authenticated only |
| `/api/owner/admin/branches/test-connection` | `OwnerAppApiController@branchTestConnection` | Shared helper — authenticated only |
| `/api/owner/admin/branches/{id}` | `OwnerAppApiController@branchDelete` | Shared helper — authenticated only |
| `/api/owner/companies` | `OwnerAppApiController@companies` | Shared helper — authenticated only |
| `/api/owner/dashboard` | `OwnerAppApiController@dashboard` | Shared helper — authenticated only |
| `/api/owner/financial-report` | `OwnerAppApiController@financialReport` | Shared helper — authenticated only |
| `/api/owner/goldsmith-summary` | `OwnerAppApiController@goldsmithSummary` | Shared helper — authenticated only |
| `/api/owner/item-movement` | `OwnerAppApiController@itemMovement` | Shared helper — authenticated only |
| `/api/owner/log-report` | `OwnerAppApiController@logReport` | Shared helper — authenticated only |
| `/api/owner/login` | `OwnerAppApiController@login` | Shared helper — authenticated only |
| `/api/owner/logout` | `OwnerAppApiController@logout` | Shared helper — authenticated only |
| `/api/owner/pending-advances` | `OwnerAppApiController@pendingAdvances` | Shared helper — authenticated only |
| `/api/owner/receivable-payable` | `OwnerAppApiController@receivablePayable` | Shared helper — authenticated only |
| `/api/owner/shop-info` | `OwnerAppApiController@shopInfo` | Shared helper — authenticated only |
| `/api/owner/staff-sales` | `OwnerAppApiController@staffSales` | Shared helper — authenticated only |
| `/api/owner/stock-summary` | `OwnerAppApiController@stockSummary` | Shared helper — authenticated only |
| `/api/owner/tenant` | `OwnerAppApiController@tenantInfo` | Shared helper — authenticated only |
| `/api/owner/term-summary` | `OwnerAppApiController@termSummary` | Shared helper — authenticated only |
| `/api/owner/users` | `OwnerAppApiController@users` | Shared helper — authenticated only |
| `/api/payment-confirmation/cancel` | `PaymentConfirmationController@cancel` | Shared helper — authenticated only |
| `/api/payment-confirmation/confirm` | `PaymentConfirmationController@confirm` | Shared helper — authenticated only |
| `/api/payment-confirmation/load` | `PaymentConfirmationController@load` | Shared helper — authenticated only |
| `/api/rate-diff-adjustment/init` | `RateDiffAdjustmentController@init` | Shared helper — authenticated only |
| `/api/rate-diff-adjustment/load-bill` | `RateDiffAdjustmentController@loadBill` | Shared helper — authenticated only |
| `/api/rate-diff-adjustment/load-party` | `RateDiffAdjustmentController@loadParty` | Shared helper — authenticated only |
| `/api/rate-diff-adjustment/save` | `RateDiffAdjustmentController@save` | Shared helper — authenticated only |
| `/api/rate-diff-adjustment/search-party` | `RateDiffAdjustmentController@searchParty` | Lookup / autocomplete — authenticated only |
| `/api/rate-history/data` | `ItemReportsController@rateHistoryData` | Shared helper — authenticated only |
| `/api/rate/current` | `RateController@current` | Shared helper — authenticated only |
| `/api/rate/save` | `RateController@save` | Shared helper — authenticated only |
| `/api/restart-date/load-account` | `AccountRestartDateController@loadAccount` | Shared helper — authenticated only |
| `/api/restart-date/save` | `AccountRestartDateController@save` | Shared helper — authenticated only |
| `/api/restart-date/search-account` | `AccountRestartDateController@searchAccount` | Lookup / autocomplete — authenticated only |
| `/api/smith` | `SmithController@store` | Shared helper — authenticated only |
| `/api/smith/groups` | `SmithController@groups` | Shared helper — authenticated only |
| `/api/smith/photo` | `SmithController@photo` | Shared helper — authenticated only |
| `/api/smith/search` | `SmithController@search` | Lookup / autocomplete — authenticated only |
| `/api/smith/states` | `SmithController@states` | Shared helper — authenticated only |
| `/api/smith/{code}` | `SmithController@destroy` | Shared helper — authenticated only |
| `/api/stock/item-search` | `StockPeriodLedgerController@itemSearch` | Lookup / autocomplete — authenticated only |
| `/goldplus-admin` | `SaasTenantAdminController@index` | Shared helper — authenticated only |
| `/goldplus-admin/tenants` | `SaasTenantAdminController@save` | Shared helper — authenticated only |
| `/goldplus-admin/tenants/{id}/delete` | `SaasTenantAdminController@delete` | Shared helper — authenticated only |
| `/goldplus-admin/unlock` | `SaasTenantAdminController@unlock` | Shared helper — authenticated only |
| `/login` | `NativeAuthController@login` | **Public** (pre-authentication) |
| `/logout` | `NativeAuthController@logout` | **Public** (pre-authentication) |
| `/storage/{path}` | `Closure` | Shared helper — authenticated only |
| `/up` | `Closure` | **Public** (pre-authentication) |
