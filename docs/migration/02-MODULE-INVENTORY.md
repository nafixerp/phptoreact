# 02 — Module & Sub-module Inventory

The complete, **discovered** module list. Nothing here is assumed: it is the legacy dashboard's own
`menuSpec` tree (labels, icons, keyboard shortcuts) joined to its `moduleConfigMap` (target paths),
with the permission for each item resolved by running its path through
`App\Enums\Permission::matchPermissionForRequest()`.

- Top-level menus: **8**
- Navigable screens (leaves): **373**
- Screens with a registered target: **323**
- Screens with no target — placeholders in the legacy app: **50**
- Screens gated by a permission: **321**

Screens with no registered target are kept in `backend/config/navigation.php` with `path => null`.
The API marks them unavailable and React renders them disabled, so nothing disappears silently (§111).

## File

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Printer Setup | `printer-setup` | **no target** | _none_ | 0 | _—_ |
| Exit | `—` | **no target** | _none_ | 0 | _—_ |

## Registration

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Customer Master | `customer` | `/customer?type=C` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Supplier Master | `supplier` | `/customer?type=S` | `MDI_SUPPLIER_MASTER` | 0 | _—_ |
| Goldsmith Master | `goldsmith-add` | `/customer?type=G` | `MDI_GOLDSMITH_MASTER` | 0 | _—_ |
| Refiner Master | `refiner-add` | `/customer?type=R` | `MDI_REFINER_MASTER` | 0 | _—_ |
| Jewellery Master | `jewellery-add` | `/customer?type=J` | `MDI_JEWELLERY_MASTER` | 0 | _—_ |
| Depositor Weight | `depositors-wgt` | `/customer?type=D` | `MDI_DEPOSITOR_MASTER` | 0 | _—_ |
| Staff Master | `staff-adding` | `/customer?type=F` | `MDI_STAFF_MASTER` | 0 | _—_ |
| Salesman Master | `sales-man` | `/accounts/master/sales-man` | `MDI_SALESMAN_MASTER` | 2 | `AccountMasterController` |
| Scheme Master | `scheme-type-master` | `/kuri-type-master` | `MDI_KURI_TYPE_MASTER` | 5 | `KuriTypeMasterController` |
| Invoice Settings | `bill-prefix` | `/bill-prefix` | `MDI_BILL_PREFIX` | 4 | `BillPrefixController` |
| State Master | `states-adding` | `/states-adding` | `MDI_STATES_ADDING` | 2 | `NativeStatesController` |
| Loyalty Program | `point-card` | `/point-card` | `MDI_POINT_CARD` | 3 | `PointCardController` |

### System Settings

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Country, Currency & Religion | `country-currency` | `/country-currency` | `MDI_APPLICATION_SETTINGS` | 9 | `ApplicationSettingsController`, `CountryCurrencyController` |

#### Update

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Rate | `rate-update` | `/rate/update` | `MDI_RATE_UPDATE` | 1 | `RateController` |
| Application | `application-settings` | `/application-settings` | `MDI_APPLICATION_SETTINGS` | 9 | `ApplicationSettingsController`, `CountryCurrencyController` |

### Item Master

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Item Add/Edit | `item-add-edit` | `/item-master` | `MDI_ITEM_MASTER` | 8 | `ItemMasterController` |
| Item Types | `item-types` | **no target** | _none_ | 0 | _—_ |
| Display Categories | `display-categories` | **no target** | _none_ | 0 | _—_ |
| Other Items | `other-items` | `/other-items` | `MDI_OTHER_ITEMS` | 6 | `OtherItemsController` |
| Groups | `groups` | `/groups` | `MDI_GROUPS` | 2 | `ItemGroupController` |
| Sub Groups | `sub-groups` | `/sub-groups` | `MDI_SUB_GROUPS` | 3 | `ItemSubGroupController` |
| Purity Type | `purity-type` | `/purity-type` | `MDI_PURITY_TYPE` | 3 | `ItemPurityTypeController` |
| Models | `models` | `/models?type=M` | `MDI_MODEL_MASTER` | 5 | `ModelMasterController` |
| Opening Stock Entry | `opening-stock-entry` | `/stock/opening-stock` | `MDI_STOCK_OPENING_STOCK` | 2 | `StockController` |

### Account Master

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Account | `accounts-master-account` | `/accounts/master/account` | `MDI_ACCOUNTS_MASTER` | 12 | `AccountMasterController` |
| Position Settings | `accounts-master-position-settings` | `/accounts/master/positions` | `MDI_ACCOUNTS_MASTER` | 12 | `AccountMasterController` |
| Book Stock | `accounts-master-book-stock` | `/accounts/master/book-stock` | `MDI_ACCOUNTS_MASTER` | 12 | `AccountMasterController` |
| Op.Stock Value Set | `accounts-master-op-stock-value-set` | `/accounts/master/op-stock-value-set` | `MDI_ACCOUNTS_MASTER` | 12 | `AccountMasterController` |

### User Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Change Password | `change-password` | `{{ url("/admin/users/" . $userCode . "/edit") }}` | _none_ | 0 | _—_ |
| Provide Access | `provide-access` | `/user-access` | `MDI_USER_ACCESS` | 5 | `UserAccessController` |
| Users History | `users-history` | `{{ url("/admin/users/" . $userCode . "/history") }}` | _none_ | 0 | _—_ |

### Branch Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Branch Master | `branch-master` | `/branch-master` | `MDI_BRANCH_MANAGEMENT` | 9 | `BranchController` |
| Inter-Branch Transfer | `branch-transfer` | `/branch-transfer` | `MDI_BRANCH_MANAGEMENT` | 9 | `BranchController` |

### Product Catalogue

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Image Manager | `catalogue` | `/catalogue` | `MDI_CATALOGUE` | 6 | `ItemCatalogueController` |
| Product Gallery | `catalogue/gallery` | `/catalogue/gallery` | `MDI_CATALOGUE` | 6 | `ItemCatalogueController` |

## Transactions

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Customer Greetings | `crm-greetings-campaigns` | `/customer-campaign` | `MDI_CUSTOMER_CAMPAIGN` | 2 | `CustomerCampaignController` |

### Accounts Transactions

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Account Restart | `accounts-restart-date` | `/accounts/restart-date` | `MDI_ACCOUNTS_RESTART_DATE` | 1 | `AccountRestartDateController` |
| Amount/Weight Transfer | `accounts-amt-wgt-transfer-entry` | `/accounts/amt-wgt-transfer-entry` | `MDI_ACCOUNTS_AMT_WGT_TRANSFER` | 1 | `AmtWgtTransferController` |
| Cash Denomination | `accounts-denomination-entry` | `/accounts/denomination-entry` | `MDI_ACCOUNTS_DENOMINATION_ENTRY` | 1 | `DenominationEntryController` |
| Cheque Processing | `accounts-cheque-clearance` | `/accounts/pdc-collection?module=cheque-clearance` | `MDI_ACCOUNTS_PDC_COLLECTION` | 2 | `PdcCollectionController` |
| Customer Receipt | `accounts-customer-billwise-rcpt` | `/accounts/customer-billwise-rcpt` | `MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT` | 2 | `CustomerBillwiseRcptController` |
| Daily Entry | `accounts-daily-statement-entry` | `/accounts/daily-statement` | `MDI_ACCOUNTS_DAILY_STATEMENT` | 2 | `DailyStatementController` |
| Discount Entry | `accounts-discount-allocation` | `/accounts/pdc-collection?module=discount-allocation` | `MDI_ACCOUNTS_PDC_COLLECTION` | 2 | `PdcCollectionController` |
| Adjustments | `accounts-debit-credit-note` | `/accounts/debit-credit-note` | `MDI_ACCOUNTS_DEBIT_CREDIT_NOTE` | 2 | `DebitCreditNoteController` |
| Due Date Update | `accounts-change-duedate` | `/accounts/change-duedate` | `MDI_ACCOUNTS_CHANGE_DUEDATE` | 1 | `ChangeDuedateController` |
| Expense Entry | `accounts-expense-voucher-entry` | `/accounts/expense-voucher-entry` | `MDI_ACCOUNTS_EXPENSE_VOUCHER_ENTRY` | 1 | `ExpenseVoucherEntryController` |
| Group Allocation | `accounts-group-amt-allocation` | `/accounts/group-amt-allocation` | `MDI_ACCOUNTS_GROUP_AMT_ALLOCATION` | 1 | `GroupAmtAllocationController` |
| Journal Entry | `accounts-journal` | `/accounts/journal` | `MDI_ACCOUNTS_JOURNAL` | 3 | `JournalController`, `JournalReportController` |
| Multi Bill To One Account | `accounts-party-code-merge` | `/accounts/party-code-merge` | `MDI_ACCOUNTS_PARTY_CODE_MERGE` | 5 | `PartyCodeMergeController` |
| Make Payment | `accounts-payment` | `/accounts/payment` | `MDI_ACCOUNTS_PAYMENT` | 3 | `PaymentController` |
| Edit Payment | `accounts-payment-edit` | `/accounts/edit-entry?type=payment&mode=edit` | `MDI_ACCOUNTS_EDIT_ENTRY` | 2 | `AccountEditEntryController` |
| Reprint Payment | `accounts-payment-reprint` | `/accounts/edit-entry?type=payment&mode=reprint` | `MDI_ACCOUNTS_EDIT_ENTRY` | 2 | `AccountEditEntryController` |
| Payment Approval | `accounts-payment-confirmation` | `/accounts/payment-confirmation` | `MDI_ACCOUNTS_PAYMENT_CONFIRMATION` | 1 | `PaymentConfirmationController` |
| Rate Adjustment | `accounts-rate-diff-adjustment` | `/accounts/rate-diff-adjustment` | `MDI_ACCOUNTS_RATE_DIFF_ADJUSTMENT` | 1 | `RateDiffAdjustmentController` |
| Receive Payment | `accounts-receipt` | `/accounts/receipt` | `MDI_ACCOUNTS_RECEIPT` | 3 | `ReceiptController` |
| Edit Receipt | `accounts-receipt-edit` | `/accounts/edit-entry?type=receipt&mode=edit` | `MDI_ACCOUNTS_EDIT_ENTRY` | 2 | `AccountEditEntryController` |
| Reprint Receipt | `accounts-receipt-reprint` | `/accounts/edit-entry?type=receipt&mode=reprint` | `MDI_ACCOUNTS_EDIT_ENTRY` | 2 | `AccountEditEntryController` |
| Supplier Payment | `accounts-supplier-billwise-payment` | `/accounts/supplier-billwise-payment` | `MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT` | 2 | `SupplierBillwisePaymentController` |
| Suspense Entry | `accounts-suspense-entry` | `/accounts/suspense-entry` | `MDI_ACCOUNTS_SUSPENSE_ENTRY` | 2 | `SuspenseEntryController` |
| Edit Transactions | `accounts-edit-rcpt-pmnt-entry` | `/accounts/edit-entry` | `MDI_ACCOUNTS_EDIT_ENTRY` | 2 | `AccountEditEntryController` |

### Barcode Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Single Barcode | `barcode-single-entry` | `/barcode-single-entry` | `MDI_BARCODE_SINGLE_ENTRY` | 8 | `BarcodeEntryController`, `BarcodeSettingsController` |
| Stock Check | `stock-verification` | `/stock-verification` | `MDI_STOCK_VERIFICATION` | 8 | `StockVerificationController` |

### Customer Weight Deposit

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Deposit Entry | `party-wgt-deposit-bill` | `/goldsmith-transactions?module=party-wgt-deposit-bill&title=Party%20Wgt%20Deposit%20Bill%20-%20Transaction&type=C&mode=transaction` | `MDI_PARTY_WGT_DEPOSIT` | 0 | _—_ |
| Edit Deposit | `party-wgt-deposit-bill-edit` | `/goldsmith-transactions-picker/edit?module=party-wgt-deposit-bill-edit&title=Party%20Wgt%20Deposit%20Bill%20-%20Edit&type=C` | `MDI_PARTY_WGT_DEPOSIT` | 0 | _—_ |
| Cancel Deposit | `party-wgt-deposit-bill-cancel` | `/goldsmith-transactions-picker/cancel?module=party-wgt-deposit-bill-cancel&title=Party%20Wgt%20Deposit%20Bill%20-%20Cancel&type=C` | `MDI_PARTY_WGT_DEPOSIT` | 0 | _—_ |
| Interest Calculation | `party-wgt-deposit-bill-interest-posting` | `/goldsmith-transactions?module=party-wgt-deposit-bill-interest-posting&title=Party%20Wgt%20Deposit%20Bill%20-%20Interest%20Posting&type=C&mode=interest-posting` | `MDI_PARTY_WGT_DEPOSIT` | 0 | _—_ |
| Print Deposit | `party-wgt-deposit-bill-reprint` | `/goldsmith-transactions-picker/reprint?module=party-wgt-deposit-bill-reprint&title=Party%20Wgt%20Deposit%20Bill%20-%20Reprint&type=C` | `MDI_PARTY_WGT_DEPOSIT` | 0 | _—_ |

### Diamond & Stone Entry

#### New Purchase

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New | `diamonds-pres-stone-purchase-new` | `/diamond-purchase/bill` | `MDI_DIAMOND_PURCHASE_BILL` | 21 | `DiamondPurchaseBillController` |
| Edit | `diamonds-pres-stone-purchase-edit` | `/diamond-purchase/picker/edit?title=Diamond%20Purchase%20-%20Edit` | `MDI_DIAMOND_PURCHASE_BILL` | 21 | `DiamondPurchaseBillController` |
| Cancel | `diamonds-pres-stone-purchase-cancel` | `/diamond-purchase/picker/cancel?title=Diamond%20Purchase%20-%20Cancel` | `MDI_DIAMOND_PURCHASE_BILL` | 21 | `DiamondPurchaseBillController` |
| Print | `diamonds-pres-stone-purchase-reprint` | `/diamond-purchase/picker/reprint?title=Diamond%20Purchase%20-%20Reprint` | `MDI_DIAMOND_PURCHASE_BILL` | 21 | `DiamondPurchaseBillController` |

#### Return Entry

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New | `diamonds-pres-stone-purchase-return-new` | `/diamond-purchase-return/bill` | `MDI_DIAMOND_PURCHASE_RETURN` | 17 | `DiamondPurchaseReturnController` |
| Edit | `diamonds-pres-stone-purchase-return-edit` | `/diamond-purchase-return/picker/edit?title=Diamond%20Purchase%20Return%20-%20Edit` | `MDI_DIAMOND_PURCHASE_RETURN` | 17 | `DiamondPurchaseReturnController` |
| Cancel | `diamonds-pres-stone-purchase-return-cancel` | `/diamond-purchase-return/picker/cancel?title=Diamond%20Purchase%20Return%20-%20Cancel` | `MDI_DIAMOND_PURCHASE_RETURN` | 17 | `DiamondPurchaseReturnController` |
| Print | `diamonds-pres-stone-purchase-return-reprint` | `/diamond-purchase-return/picker/reprint?title=Diamond%20Purchase%20Return%20-%20Reprint` | `MDI_DIAMOND_PURCHASE_RETURN` | 17 | `DiamondPurchaseReturnController` |

### Goldsmith Work

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Cancel Work | `goldsmith-bill-cancel` | `/goldsmith-transactions-picker/cancel?module=goldsmith-bill-cancel&title=Goldsmith%20Bill%20-%20Cancel&type=G` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| Create Work Note | `goldsmith-bill-new-work-note` | `/goldsmith-transactions?module=goldsmith-bill-new-work-note&title=Goldsmith%20Bill%20-%20New%20Work%20Note&type=G&mode=new-work-note` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| Edit Work | `goldsmith-bill-edit` | `/goldsmith-transactions-picker/edit?module=goldsmith-bill-edit&title=Goldsmith%20Bill%20-%20Edit&type=G` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| Print Work | `goldsmith-bill-reprint` | `/goldsmith-transactions-picker/reprint?module=goldsmith-bill-reprint&title=Goldsmith%20Bill%20-%20Reprint&type=G` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| Work Entry | `goldsmith-bill` | `/goldsmith-transactions?module=goldsmith-bill&title=Goldsmith%20Bill%20-%20Transaction&type=G&mode=transaction` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |

### Jewellery Processing

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Cancel Entry | `jewellery-bill-cancel` | `/goldsmith-transactions-picker/cancel?module=jewellery-bill-cancel&title=Jewellery%20Bill%20-%20Cancel&type=J` | `MDI_JEWELLERY_TRANSACTIONS` | 0 | _—_ |
| Edit Entry | `jewellery-bill-edit` | `/goldsmith-transactions-picker/edit?module=jewellery-bill-edit&title=Jewellery%20Bill%20-%20Edit&type=J` | `MDI_JEWELLERY_TRANSACTIONS` | 0 | _—_ |
| Jewellery Entry | `jewellery-bill` | `/goldsmith-transactions?module=jewellery-bill&title=Jewellery%20Bill%20-%20Transaction&type=J&mode=transaction` | `MDI_JEWELLERY_TRANSACTIONS` | 0 | _—_ |
| Print Entry | `jewellery-bill-reprint` | `/goldsmith-transactions-picker/reprint?module=jewellery-bill-reprint&title=Jewellery%20Bill%20-%20Reprint&type=J` | `MDI_JEWELLERY_TRANSACTIONS` | 0 | _—_ |

### Order Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Cancel Order | `order-bill-cancel` | `/order-cancel` | `MDI_ORDER_CANCEL` | 3 | `OrderCancelController` |
| Edit Order | `order-bill-edit-order-entry` | `/order-bill/edit-picker` | `MDI_ORDER_BILL` | 17 | `OrderBillController` |
| New Order | `order-bill-new-order` | `/order-bill/bill` | `MDI_ORDER_BILL` | 17 | `OrderBillController` |
| Reprint Order | `order-bill-reprint` | `/order-reprint` | `MDI_ORDER_REPRINT` | 3 | `OrderReprintController` |
| Advance After | `order-bill-advance-after` | `/order-advance-after/bill` | `MDI_ORDER_ADVANCE_AFTER` | 12 | `OrderAdvanceAfterController` |
| Convert to Sale | `order-bill-order-sale` | `/order-sale/bill` | `MDI_ORDER_SALE` | 14 | `OrderSaleController` |
| Edit Sale | `order-bill-edit-order-sale` | `/order-sale/edit` | `MDI_ORDER_SALE` | 14 | `OrderSaleController` |
| Fix Rate | `order-bill-order-rate-fix` | `/order-rate-fix` | `MDI_ORDER_RATE_FIX` | 3 | `OrderRateFixController` |
| Order Control | `order-bill-block-unblock` | `/order-block` | `MDI_ORDER_BLOCK` | 4 | `OrderBlockController` |

### Other Item Transactions

#### Other Purchase

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New | `other-items-trans-purchase-new` | `/other-item-trans?sp=P&mode=new` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |
| Edit | `other-items-trans-purchase-edit` | `/other-item-trans/picker?sp=P&mode=edit` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |
| Cancel | `other-items-trans-purchase-cancel` | `/other-item-trans/picker?sp=P&mode=cancel` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |
| Reprint | `other-items-trans-purchase-reprint` | `/other-item-trans/picker?sp=P&mode=reprint` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |

#### Other Sales

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New | `other-items-trans-sales-new` | `/other-item-trans?sp=S&mode=new` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |
| Edit | `other-items-trans-sales-edit` | `/other-item-trans/picker?sp=S&mode=edit` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |
| Cancel | `other-items-trans-sales-cancel` | `/other-item-trans/picker?sp=S&mode=cancel` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |
| Reprint | `other-items-trans-sales-reprint` | `/other-item-trans/picker?sp=S&mode=reprint` | `MDI_OTHER_ITEM_TRANS` | 3 | `OtherItemTransController` |

### Purchase Invoice

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New Purchase | `purchase-bill` | `/purchase-bill/bill` | `MDI_PURCHASE_BILL` | 20 | `PurchaseBillController`, `PurchaseBillPrintController` |
| Edit Purchase | `purchase-bill-edit` | `/purchase-bill/picker/edit?module=purchase-bill-edit&title=Edit%20Purchase%20Bill` | `MDI_PURCHASE_BILL` | 20 | `PurchaseBillController`, `PurchaseBillPrintController` |
| Print Purchase | `purchase-bill-reprint` | `/purchase-bill/picker/reprint?module=purchase-bill-reprint&title=Purchase%20Reprint` | `MDI_PURCHASE_BILL` | 20 | `PurchaseBillController`, `PurchaseBillPrintController` |
| Cancel Purchase | `purchase-bill-cancel` | `/purchase-bill/picker/cancel?module=purchase-bill-cancel&title=Purchase%20Cancellation` | `MDI_PURCHASE_BILL` | 20 | `PurchaseBillController`, `PurchaseBillPrintController` |
| Purchase Approval | `purchase-bill-confirmation` | `/purchase-bill-confirmation` | `MDI_PURCHASE_BILL_CONFIRMATION` | 5 | `PurchaseBillConfirmationController` |

### Purchase Return

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New Return | `purchase-return-bill` | `/purchase-return/bill` | `MDI_PURCHASE_RETURN` | 18 | `PurchaseReturnController`, `PurchaseReturnPrintController` |
| Edit Return | `purchase-return-bill-edit` | `/purchase-return/picker/edit?module=purchase-return-bill-edit&title=Edit%20Purchase%20Return` | `MDI_PURCHASE_RETURN` | 18 | `PurchaseReturnController`, `PurchaseReturnPrintController` |
| Print Return | `purchase-return-bill-reprint` | `/purchase-return/picker/reprint?module=purchase-return-bill-reprint&title=Purchase%20Return%20Reprint` | `MDI_PURCHASE_RETURN` | 18 | `PurchaseReturnController`, `PurchaseReturnPrintController` |
| Cancel Return | `purchase-return-bill-cancel` | `/purchase-return/picker/cancel?module=purchase-return-bill-cancel&title=Cancel%20Purchase%20Return` | `MDI_PURCHASE_RETURN` | 18 | `PurchaseReturnController`, `PurchaseReturnPrintController` |

### Refinery Operations

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Cancel Entry | `refinery-bill-cancel` | `/refinery-bill/picker/cancel?title=Refinery%20Bill%20-%20Cancel` | `MDI_REFINERY_BILL` | 23 | `RefineryBillController` |
| Edit Entry | `refinery-bill-edit` | `/refinery-bill/picker/edit?title=Refinery%20Bill%20-%20Edit` | `MDI_REFINERY_BILL` | 23 | `RefineryBillController` |
| New Refinery Entry | `refinery-bill-new-entry` | `/refinery-bill/bill` | `MDI_REFINERY_BILL` | 23 | `RefineryBillController` |
| Refinery Return | `refinery-bill-returns` | `/refinery-return/bill` | `MDI_REFINERY_BILL` | 23 | `RefineryBillController` |
| Edit Return | `refinery-bill-returns-edit` | `/refinery-return/edit` | `MDI_REFINERY_BILL` | 23 | `RefineryBillController` |

### Repair & Remake

#### Receive from Customer

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New | `repair-slip-receive-customer` | `/remake-rcpt-memo-to-party/new?module=repair-slip-receive-customer&title=Repair%20Slip%20-%20Receive%20from%20Customer` | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | 13 | `RepairReceiptMemoPartyController` |
| Edit | `repair-slip-receive-customer-edit` | `/remake-rcpt-memo-to-party/edit?module=repair-slip-receive-customer-edit&title=Repair%20Slip%20-%20Receive%20from%20Customer%20Edit` | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | 13 | `RepairReceiptMemoPartyController` |
| Cancel | `repair-slip-receive-customer-cancel` | `/remake-rcpt-memo-to-party/cancel?module=repair-slip-receive-customer-cancel&title=Repair%20Slip%20-%20Receive%20from%20Customer%20Cancel` | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | 13 | `RepairReceiptMemoPartyController` |
| Reprint | `repair-slip-receive-customer-reprint` | `/remake-rcpt-memo-to-party/reprint?module=repair-slip-receive-customer-reprint&title=Repair%20Slip%20-%20Receive%20from%20Customer%20Reprint` | `MDI_REPAIR_RECEIPT_MEMO_PARTY` | 13 | `RepairReceiptMemoPartyController` |

#### Return to Customer

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New | `repair-slip-return-customer` | `/goldsmith-transactions?module=repair-slip-return-customer&title=Repair%20Slip%20-%20Return%20to%20Customer&type=R&mode=new` | `MDI_REPAIR_SMITH_MEMO` | 0 | _—_ |
| Edit | `repair-slip-return-customer-edit` | `/goldsmith-transactions-picker/edit?module=repair-slip-return-customer-edit&title=Repair%20Slip%20-%20Return%20to%20Customer%20Edit&type=R` | `MDI_REPAIR_SMITH_MEMO` | 0 | _—_ |
| Cancel | `repair-slip-return-customer-cancel` | `/goldsmith-transactions-picker/cancel?module=repair-slip-return-customer-cancel&title=Repair%20Slip%20-%20Return%20to%20Customer%20Cancel&type=R` | `MDI_REPAIR_SMITH_MEMO` | 0 | _—_ |
| Reprint | `repair-slip-return-customer-reprint` | `/goldsmith-transactions-picker/reprint?module=repair-slip-return-customer-reprint&title=Repair%20Slip%20-%20Return%20to%20Customer%20Reprint&type=R` | `MDI_REPAIR_SMITH_MEMO` | 0 | _—_ |

### Sales Invoice

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New Invoice | `sales-bill` | `/sales-bill/bill` | `MDI_SALES_BILL_NEW` | 23 | `SalesBillController`, `SalesBillPrintController` |
| Edit Invoice | `sales-bill-edit` | `/sales-bill/edit-picker?module=sales-bill-edit&title=Sales%20Edit` | `MDI_SALES_BILL_EDIT` | 1 | `SalesBillController` |
| Quotation | `sales-bill-quotation` | `/sales-bill/bill?qtn=1` | `MDI_SALES_QUOTATION` | 0 | _—_ |
| Quotation Edit | `sales-bill-quotation-edit` | `/sales-bill/edit-picker?module=sales-bill-quotation-edit&title=Quotation%20Edit&qtn=1` | `MDI_SALES_QUOTATION_EDIT` | 0 | _—_ |
| Quotation Cancel | `sales-bill-quotation-cancel` | `/sales-bill/cancel-picker?module=sales-bill-quotation-cancel&title=Quotation%20Cancellation&qtn=1` | `MDI_SALES_QUOTATION_CANCEL` | 0 | _—_ |
| Print Invoice | `sales-bill-reprint` | `/sales-bill/reprint-picker?module=sales-bill-reprint&title=Sales%20Reprint` | `MDI_SALES_BILL_PRINT` | 2 | `SalesBillPrintController`, `SalesBillController` |
| Edit Order Sale | `order-bill-edit-order-sale` | `/order-sale/edit` | `MDI_ORDER_SALE` | 14 | `OrderSaleController` |
| Reprint Order Sale | `order-bill-reprint-order-sale` | `/order-reprint?mode=order-sale&title=Order%20Sale%20Reprint` | `MDI_ORDER_REPRINT` | 3 | `OrderReprintController` |
| Cancel Invoice | `sales-bill-cancel` | `/sales-bill/cancel-picker?module=sales-bill-cancel&title=Sales%20Cancellation` | `MDI_SALES_BILL_CANCEL` | 1 | `SalesBillController` |
| Invoice Approval | `sales-bill-confirmation` | `/sales-bill-confirmation` | `MDI_SALES_BILL_CONFIRMATION` | 5 | `SalesBillConfirmationController` |
| E-Invoice Register | `einvoice-register` | `/e-invoice-register` | `MDI_EINVOICE_REGISTER` | 8 | `EInvoiceRegisterController` |

### Sales Return

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| New Return | `sales-return-bill` | `/sales-return/bill` | `MDI_SALES_RETURN` | 20 | `SalesReturnController`, `SalesReturnPrintController` |
| Edit Return | `sales-return-bill-edit` | `/sales-return/picker/edit?title=Sales%20Return%20-%20Edit` | `MDI_SALES_RETURN` | 20 | `SalesReturnController`, `SalesReturnPrintController` |
| Print Return | `sales-return-bill-reprint` | `/sales-return/picker/reprint?title=Sales%20Return%20-%20Reprint` | `MDI_SALES_RETURN` | 20 | `SalesReturnController`, `SalesReturnPrintController` |
| Cancel Return | `sales-return-bill-cancel` | `/sales-return/picker/cancel?title=Sales%20Return%20-%20Cancel` | `MDI_SALES_RETURN` | 20 | `SalesReturnController`, `SalesReturnPrintController` |

### Staff Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Staff Master | `staff-adding` | `/customer?type=F` | `MDI_STAFF_MASTER` | 0 | _—_ |
| Attendance Log | `staff-log-update` | `/staff-log-update` | `MDI_STAFF_LOG_UPDATE` | 10 | `StaffLogUpdateController` |
| Leave Management | `staff-leave-entry` | `/staff-leave-entry` | `MDI_STAFF_LEAVE_ENTRY` | 3 | `StaffLeaveEntryController` |
| Staff Entry | `staff-transaction` | `/staff-transaction` | `MDI_STAFF_TRANSACTION` | 6 | `StaffTransactionController` |
| Weight Handling | `staff-wgt-transaction` | `/staff-wgt-transaction` | `MDI_STAFF_WGT_TRANSACTION` | 9 | `StaffWgtTransactionController` |
| Staff Payroll | `staff-payroll` | `/staff-payroll` | `MDI_STAFF_PAYROLL` | 9 | `StaffPayrollController` |
| Staff Reports | `staff-reports` | `/staff-reports` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |

#### HR & Recruitment

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Candidate Register | `hr-candidates` | **no target** | _none_ | 0 | _—_ |
| Offer Letter | `hr-offer-letter` | **no target** | _none_ | 0 | _—_ |
| Appointment Letter | `hr-appointment-letter` | **no target** | _none_ | 0 | _—_ |
| Resignation Letter | `hr-resignation-letter` | **no target** | _none_ | 0 | _—_ |
| Relieving Letter | `hr-relieving-letter` | **no target** | _none_ | 0 | _—_ |
| Experience Letter | `hr-experience-letter` | **no target** | _none_ | 0 | _—_ |

### Stock Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Barcode Transfer | `item-stock-adjustment-stock-transfer-barcode` | `/item-stock-adjustment?module=item-stock-adjustment-stock-transfer-barcode&title=Stock%20Transfer%20(Barcode)&barcode=1` | `MDI_ITEM_STOCK_ADJUSTMENT` | 15 | `ItemAdjustmentController` |
| Cancel Adjustment | `item-stock-adjustment-cancel` | `/item-stock-adjustment-edit-cancel?module=item-stock-adjustment-cancel&title=Adjustment%20Cancel` | `MDI_ITEM_STOCK_ADJUSTMENT` | 15 | `ItemAdjustmentController` |
| Edit Adjustment | `item-stock-adjustment-edit` | `/item-stock-adjustment-edit-cancel?module=item-stock-adjustment-edit&title=Adjustment%20Edit` | `MDI_ITEM_STOCK_ADJUSTMENT` | 15 | `ItemAdjustmentController` |
| Stock Adjustment | `item-stock-adjustment-stock-add-less` | `/item-stock-add-less?module=item-stock-adjustment-stock-add-less&title=Stock%20Add%20-%20Less` | `MDI_ITEM_STOCK_ADD_LESS` | 2 | `ItemAdjustmentController` |
| Transfer Stock | `item-stock-adjustment-stock-transfer` | `/item-stock-adjustment?module=item-stock-adjustment-stock-transfer&title=Stock%20Transfer` | `MDI_ITEM_STOCK_ADJUSTMENT` | 15 | `ItemAdjustmentController` |

## Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Cash Balance | `cash-balance` | `/cash-balance` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Term Report | `term-summary` | `/term-summary` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |

### Barcode Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Barcode History | `barcode-reports-barcode-history` | `/barcode-history` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |
| Barcode List | `barcode-reports-barcode-list` | `/barcode-list` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |
| Comparison Report | `barcode-reports-barcode-entry-comparison` | `/barcode-entry-comparison` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |
| Diamond Stock | `barcode-reports-diamond-pres-stone-stock-list` | `/diamond-stone-stock` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |
| Sales Amount List | `barcode-reports-barcode-samt-list` | `/barcode-samt-list` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |
| Stock List | `barcode-reports-barcode-stock-list` | `/barcode-stock-list` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |
| Verification Report | `barcode-reports-stock-verification-report` | `/barcode-stock-verify` | `MDI_BARCODE_REPORTS` | 7 | `BarcodeEntryComparisonController`, `BarcodeHistoryController`, `BarcodeListController` |

### Customer Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Account Summary | `customers-reports-ac-summary` | `/ac-summary?module=customers-reports-ac-summary` | `MDI_CUSTOMER_ANALYTICS` | 0 | _—_ |
| Billwise Receivables | `customers-reports-billwise-receivable` | `/accounts/customer-billwise-rcpt` | `MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT` | 2 | `CustomerBillwiseRcptController` |
| Collection Report | `customers-reports-bill-collection-details` | `/customers/bill-collection-details` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Credit Details | `customers-reports-credit-bill-details` | `/customers/credit-bill-details` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Data Check | `customers-data-check` | `/customers/data-check` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Customer History | `customers-reports-party-history` | `/customers/party-history` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Customer List | `customers-reports-customer-list` | `/customers/list` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Customer Summary | `customers-reports-customer-summary` | `/customers/summary` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Due Date Report | `customers-reports-duedate-report` | `/customers/duedate-report` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Invoice Details | `customers-reports-billwise-details` | `/customers/billwise-details` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Loyalty History | `customers-reports-prev-card-point-report` | `/point-card-points` | `MDI_POINT_CARD_POINTS_REPORT` | 3 | `PointCardPointsReportController` |
| Payment History | `customers-reports-payment-details` | `/customers/payment-details` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Received Payments | `customers-reports-received-details` | `/customers/received-details` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Receivables | `customers-reports-ac-receivable` | `/accounts/ac-receivable-payable-summary?mode=C` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Sales Summary | `customers-reports-customer-sales-summary` | `/customers/sales-summary` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Visit Tracking | `customers-reports-visit-report` | `/customers/visit-report` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |

### Deposit Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Deposit Ledger | `party-wgt-deposit-reports-depositer-ledger` | `/deposit-reports/depositer-ledger?title=Depositer%20Ledger&module=party-wgt-deposit-reports-depositer-ledger` | `MDI_DEPOSIT_ANALYTICS` | 10 | `DepositReportController` |
| Deposit Summary | `party-wgt-deposit-reports-wgt-amt-summary` | `/deposit-reports/wgt-amt-summary?title=Wgt%2FAmt%20Summary&module=party-wgt-deposit-reports-wgt-amt-summary` | `MDI_DEPOSIT_ANALYTICS` | 10 | `DepositReportController` |
| Deposit Transactions | `party-wgt-deposit-reports-transactions` | `/deposit-reports/transactions?title=Party%20Wgt%20Deposit%20-%20Transactions&module=party-wgt-deposit-reports-transactions` | `MDI_DEPOSIT_ANALYTICS` | 10 | `DepositReportController` |

### Goldsmith Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Goldsmith Ledger | `goldsmith-reports-smith-ledger` | `/goldsmith-transactions-report?ctype=G` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| Goldsmith List | `goldsmith-reports-smith-list` | `/smith-list` | `MDI_GOLDSMITH_ANALYTICS` | 14 | `SmithAgeingReportController`, `SmithFixUnfixReportController`, `SmithListController` |
| Pending Work Ageing | `goldsmith-reports-ageing-report` | `/smith-ageing-report?ctype=G` | `MDI_GOLDSMITH_ANALYTICS` | 14 | `SmithAgeingReportController`, `SmithFixUnfixReportController`, `SmithListController` |
| Work Summary | `goldsmith-reports-smith-trans-summary` | `/smith-trans-summary?ctype=G` | `MDI_GOLDSMITH_ANALYTICS` | 14 | `SmithAgeingReportController`, `SmithFixUnfixReportController`, `SmithListController` |
| Work Transactions | `goldsmith-reports-transactions` | `/goldsmith-transactions-report` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |

#### Weight & Amount Summary

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Basic View | `goldsmith-reports-wgt-amt-summary-simple` | `/smith-wa-summary?ctype=G` | `MDI_GOLDSMITH_ANALYTICS` | 14 | `SmithAgeingReportController`, `SmithFixUnfixReportController`, `SmithListController` |
| Detailed View | `goldsmith-reports-wgt-amt-summary-details` | `/smith-wa-summary?ctype=G` | `MDI_GOLDSMITH_ANALYTICS` | 14 | `SmithAgeingReportController`, `SmithFixUnfixReportController`, `SmithListController` |

### GST & Tax Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| E-Invoice Register | `einvoice-register` | `/e-invoice-register` | `MDI_EINVOICE_REGISTER` | 8 | `EInvoiceRegisterController` |
| Goldsmith Tax Report | `tax-reports-smith-book` | `/smith-book` | `MDI_SMITH_BOOK` | 2 | `SmithBookController` |
| Jewellery Tax Report | `tax-reports-jewllery-book` | `/jewllery-book` | `MDI_JEWLLERY_BOOK` | 3 | `JewlleryBookController` |
| Pending Tax Report | `tax-reports-outstanding-tax-report` | `/outstanding-tax` | `MDI_OUTSTANDING_TAX` | 2 | `OutstandingTaxReportController` |
| Purchase Tax Report | `tax-reports-purchase-book` | `/tax-purchase-book` | `MDI_TAX_PURCHASE_BOOK` | 5 | `TaxPurchaseBookController` |
| Sales Tax Report | `tax-reports-sales-book` | `/sales-book-report?module=tax-reports-sales-book&issr=S&view=tax` | `MDI_SALES_BOOK_REPORT` | 6 | `SalesBookReportController` |
| Sales Return Tax Report | `tax-reports-sales-return-book` | `/sales-book-report?module=tax-reports-sales-return-book&issr=R&view=tax` | `MDI_SALES_BOOK_REPORT` | 6 | `SalesBookReportController` |
| Stock Register | `tax-reports-stock-register` | `/stock-register` | `MDI_STOCK_REGISTER` | 7 | `StockRegisterController`, `StockController` |

### Inventory Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Item History | `stock-item-history` | `/stock/item-history` | `MDI_STOCK_ITEM_HISTORY` | 1 | `StockPeriodLedgerController` |
| Item Profit | `item-reports-itemwise-profit` | `/itemwise-profit?module=item-reports-itemwise-profit&title=Itemwise%20Profit` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Rate History | `item-reports-rate-history` | `/rate-history?module=item-reports-rate-history&title=Rate%20History` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Rate Report | `item-reports-item-rate-report` | `/item-rate-report?module=item-reports-item-rate-report&title=Item%20Rate%20Report` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Stock & Weight | `item-reports-item-stock-party-wgt-report` | `/item-stock-party-wgt-report?module=item-reports-item-stock-party-wgt-report&title=Item%20Stock%2C%20Party%20Wgt%20Report` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Stock Adjustment | `item-reports-item-adjustment` | `/item-adjustment-report?module=item-reports-item-adjustment&title=Item%20Adjustment` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Stock Change Report | `item-reports-item-add-less-report` | `/item-add-less-report?module=item-reports-item-add-less-report&title=Item%20Add%20Less%20Report` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Stock Movement | `item-reports-item-movement` | `/item-movement?module=item-reports-item-movement&title=Item%20Movement` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Stock Register | `item-reports-stock-reg` | `/stock-register?module=item-reports-stock-reg&title=Stock%20Register` | `MDI_STOCK_REGISTER` | 7 | `StockRegisterController`, `StockController` |
| Stock Summary | `item-reports-stock-register-summary` | `/stock-register-summary?module=item-reports-stock-register-summary&title=Stock%20Register%20Summary` | `MDI_STOCK_REGISTER` | 7 | `StockRegisterController`, `StockController` |
| Stone Analysis | `item-reports-stone-trans-analysis` | `/stone-trans-analysis?module=item-reports-stone-trans-analysis&title=Stone%20Trans%20Analysis` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |
| Transaction Analysis | `item-reports-trans-ra-report` | `/trans-ra-report?module=item-reports-trans-ra-report&title=Trans%20RA%20Report` | `MDI_INVENTORY_REPORTS` | 21 | `ItemReportsController`, `ItemAdjustmentController`, `ItemMovementController` |

### Jewellery Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Account Summary | `jewellery-reports-ac-summary` | `/ac-summary?module=jewellery-reports-ac-summary` | `MDI_JEWELLERY_ANALYTICS` | 11 | `ExtraAmtReportController`, `JewelSummaryController`, `JewlProfitReportController` |
| Jewellery Ledger | `jewellery-reports-jewellery-ledger` | `/goldsmith-transactions-report?ctype=J` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| Jewellery Summary | `jewellery-reports-jewl-trans-summary` | `/smith-trans-summary?ctype=J` | `MDI_JEWELLERY_ANALYTICS` | 11 | `ExtraAmtReportController`, `JewelSummaryController`, `JewlProfitReportController` |
| Jewellery Transactions | `jewellery-reports-transactions` | `/goldsmith-transactions-report?ctype=J` | `MDI_GOLDSMITH_TRANSACTIONS` | 22 | `GoldsmithTransactionController`, `GoldsmithTransactionsController` |
| TDS Report | `jewellery-reports-tds-report` | `/tds-report` | `MDI_JEWELLERY_ANALYTICS` | 11 | `ExtraAmtReportController`, `JewelSummaryController`, `JewlProfitReportController` |
| Weight Analysis | `jewellery-reports-wgt-amt-analysis` | `/smith-wa-analysis?ctype=J` | `MDI_JEWELLERY_ANALYTICS` | 11 | `ExtraAmtReportController`, `JewelSummaryController`, `JewlProfitReportController` |
| Weight Summary | `jewellery-reports-wgt-amt-summary` | `/smith-wa-summary?ctype=J` | `MDI_JEWELLERY_ANALYTICS` | 11 | `ExtraAmtReportController`, `JewelSummaryController`, `JewlProfitReportController` |

### Order Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Advance Report | `order-reports-order-advance-report` | `/order-advance-report` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Order Entries | `order-reports-order-entries` | `/order-entry-report` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Order Numbers | `order-reports-order-nos-list` | `/order-nos-list` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Order Processing | `order-reports-order-process` | `/order-process-report` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Order Profit | `order-reports-order-sale-prof-analysis` | `/order-profit-analysis` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Order Search | `order-reports-order-enquiry` | `/order-enquiry` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Pending Details | `order-reports-pending-details` | `/order-pending-details` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Pending Orders | `order-reports-pending-register` | `/order-pending-register` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |
| Returned Orders | `order-reports-order-returns` | `/order-returns` | `MDI_ORDER_ANALYTICS` | 12 | `OrderAdvanceReportController`, `OrderEnquiryController`, `OrderEntryReportController` |

### Other Item Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Purchase Ledger | `other-item-reports-purchase-book` | `/other-item-reports/purchase-book?module=other-item-reports-purchase-book` | `MDI_OTHER_ITEM_REPORTS` | 13 | `OtherItemReportController` |
| Purchase Register | `other-item-reports-purchase-register` | `/other-item-reports/purchase-register?module=other-item-reports-purchase-register` | `MDI_OTHER_ITEM_REPORTS` | 13 | `OtherItemReportController` |
| Sales Ledger | `other-item-reports-sales-book` | `/other-item-reports/sales-book?module=other-item-reports-sales-book` | `MDI_OTHER_ITEM_REPORTS` | 13 | `OtherItemReportController` |
| Sales Register | `other-item-reports-sales-register` | `/other-item-reports/sales-register?module=other-item-reports-sales-register` | `MDI_OTHER_ITEM_REPORTS` | 13 | `OtherItemReportController` |
| Stock Ledger | `other-item-reports-stock-ledger` | `/other-item-reports/stock-ledger?module=other-item-reports-stock-ledger` | `MDI_OTHER_ITEM_REPORTS` | 13 | `OtherItemReportController` |
| Stock List | `other-item-reports-stock-list` | `/other-item-reports/stock-list?module=other-item-reports-stock-list` | `MDI_OTHER_ITEM_REPORTS` | 13 | `OtherItemReportController` |

### Other Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Daily Cash Book | `other-reports-day-cash-book-report` | **no target** | _none_ | 0 | _—_ |
| Daily History | `other-reports-day-history` | **no target** | _none_ | 0 | _—_ |
| Daily Report | `other-reports-day-report` | **no target** | _none_ | 0 | _—_ |
| Daily Summary | `other-reports-daily-all-report` | **no target** | _none_ | 0 | _—_ |
| Financial Summary | `other-reports-stock-asset-liablity-expense-report` | **no target** | _none_ | 0 | _—_ |
| Detailed Balance Sheet | `other-reports-detailed-balance-sheet` | **no target** | _none_ | 0 | _—_ |
| Malayalam Report | `other-reports-daysummary-malayalam` | **no target** | _none_ | 0 | _—_ |
| Month End Report | `other-reports-month-end-report` | **no target** | _none_ | 0 | _—_ |
| Print All Reports | `other-reports-all-report-print` | **no target** | _none_ | 0 | _—_ |
| Stock Value Report | `other-reports-stockvalue-profit-report` | **no target** | _none_ | 0 | _—_ |
| Term Report | `other-reports-term-summary-malayalam` | **no target** | _none_ | 0 | _—_ |

### Purchase Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Purchase Register | `purchase-reports-purchase-register` | `/purchase-register` | `MDI_PURCHASE_REGISTER` | 3 | `PurchaseRegisterController` |
| Purchase Ledger | `purchase-reports-purchase-book` | `/purchase-book` | `MDI_PURCHASE_BOOK` | 3 | `PurchaseBookController` |
| Purchase Return Register | `purchase-reports-purchase-return-register` | `/purchase-return-register` | `MDI_PURCHASE_RETURN_REGISTER` | 2 | `PurchaseReturnRegisterController` |
| Credit Purchase Balance | `supplier-reports-ac-payable` | `/accounts/ac-receivable-payable-summary?mode=S` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |

### Receipt Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Receipts & Payments | `receipt-analytics-rcpt-pmnt-report` | `/accounts/rcpt-pmnt-report?module=receipt-analytics-rcpt-pmnt-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Received Payments | `receipt-analytics-received-details` | `/customers/received-details?module=receipt-analytics-received-details` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Collection Report | `receipt-analytics-collection-report` | `/customers/bill-collection-details?module=receipt-analytics-collection-report` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Payment History | `receipt-analytics-payment-history` | `/customers/payment-details?module=receipt-analytics-payment-history` | `MDI_CUSTOMER` | 38 | `NativeCustomerController`, `CustomerReportsController`, `CustomerDataCheckController` |
| Post Dated Cheque | `receipt-analytics-pdc-report` | `/accounts/pdc-report?module=receipt-analytics-pdc-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |

### Payment Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Receipts & Payments | `payment-analytics-rcpt-pmnt-report` | `/accounts/rcpt-pmnt-report?module=payment-analytics-rcpt-pmnt-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Supplier Payment | `payment-analytics-supplier-payment` | `/accounts/supplier-billwise-payment?module=payment-analytics-supplier-payment` | `MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT` | 2 | `SupplierBillwisePaymentController` |
| Payment Approval | `payment-analytics-payment-approval` | `/accounts/payment-confirmation?module=payment-analytics-payment-approval` | `MDI_ACCOUNTS_PAYMENT_CONFIRMATION` | 1 | `PaymentConfirmationController` |
| Payables | `payment-analytics-payables` | `/accounts/ac-receivable-payable-summary?mode=S&module=payment-analytics-payables` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Post Dated Cheque | `payment-analytics-pdc-report` | `/accounts/pdc-report?module=payment-analytics-pdc-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |

### Refinery Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Account Summary | `refinery-reports-ac-summary` | `/refinery-reports/ac-summary?title=Refinery%20A%2Fc%20Summary&module=refinery-reports-ac-summary` | `MDI_REFINERY_ANALYTICS` | 10 | `RefineryReportController` |
| Loss Comparison Report | `refinery-reports-less-comparison-report` | `/refinery-reports/less-comparison?title=Less%20Comparison%20Report&module=refinery-reports-less-comparison-report` | `MDI_REFINERY_ANALYTICS` | 10 | `RefineryReportController` |
| Refinery Profit Report | `refinery-reports-profit-report` | **no target** | _none_ | 0 | _—_ |
| Refinery Analysis | `refinery-reports-analysis` | `/refinery-reports/analysis?title=Refinery%20Analysis&module=refinery-reports-analysis` | `MDI_REFINERY_ANALYTICS` | 10 | `RefineryReportController` |
| Refinery Summary | `refinery-reports-refiners-summary` | `/refinery-reports/refiners-summary?title=Refiner%27s%20Summary&module=refinery-reports-refiners-summary` | `MDI_REFINERY_ANALYTICS` | 10 | `RefineryReportController` |
| Refinery Transactions | `refinery-reports-entry-report` | `/refinery-reports/entry-report?title=Refinery%20Entry%20Report&module=refinery-reports-entry-report` | `MDI_REFINERY_ANALYTICS` | 10 | `RefineryReportController` |

### Repair Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Pending Repairs | `remake-reports-remake-pending` | `/remake-reports/remake-pending?module=remake-reports-remake-pending` | `MDI_REPAIR_ANALYTICS` | 6 | `RemakeReportController` |
| Repair Reports | `remake-reports-remake-reports` | `/remake-reports/remake-reports?module=remake-reports-remake-reports` | `MDI_REPAIR_ANALYTICS` | 6 | `RemakeReportController` |
| Returned Repairs | `remake-reports-remake-returns` | `/remake-reports/remake-returns?module=remake-reports-remake-returns` | `MDI_REPAIR_ANALYTICS` | 6 | `RemakeReportController` |

### Sales Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Sales Register | `sales-reports-sales-register` | `/sales-register` | `MDI_SALES_REGISTER` | 3 | `SalesRegisterController` |
| Sales Ledger | `sales-reports-sales-book` | `/sales-book-report?module=sales-reports-sales-book&issr=S&view=book` | `MDI_SALES_BOOK_REPORT` | 6 | `SalesBookReportController` |
| Sales Return Register | `sales-reports-sales-return-register` | `/sales-return-register` | `MDI_SALES_RETURN_REGISTER` | 2 | `SalesReturnRegisterController` |
| Sales Return Ledger | `sales-reports-sales-return-book` | `/sales-book-report?module=sales-reports-sales-return-book&issr=R&view=book` | `MDI_SALES_BOOK_REPORT` | 6 | `SalesBookReportController` |
| Barcode Profit Analysis | `sales-reports-barcode-profit-report` | `/barcode-profit` | `MDI_BARCODE_PROFIT` | 3 | `BarcodeProfitReportController` |
| Barcode Sales Register | `sales-reports-barcode-register` | `/barcode-register` | `MDI_BARCODE_REGISTER` | 2 | `BarcodeRegisterController` |
| Making Charge Profit | `sales-reports-mc-profit-report` | `/mc-profit` | `MDI_MC_PROFIT` | 3 | `MCProfitReportController` |
| MC Percentage Report | `sales-reports-mc-percentage-report` | **no target** | _none_ | 0 | _—_ |
| Monthly Sales Report | `sales-reports-monthly-sales` | `/monthly-sales-report` | `MDI_MONTHLY_SALES_REPORT` | 2 | `MonthlySalesReportController` |
| Salesman Category Report | `sales-reports-salesman-category` | `/salesman-category-report` | `MDI_SALESMAN_CATEGORY_REPORT` | 3 | `SalesmanCategoryReportController` |
| VA Report | `sales-reports-va-check-report` | `/va-check-report` | `MDI_VA_CHECK_REPORT` | 3 | `VACheckReportController` |

### Staff Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Activity Log | `staff-reports-staff-log-report` | `/staff-reports?sub=staff-log` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Attendance Report | `staff-reports-attendance-report` | `/staff-reports?sub=attendance` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Leave Report | `staff-reports-leave-report` | `/staff-reports?sub=leave` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Salesman Report | `staff-reports-sales-man-report` | `/staff-reports?sub=salesman-book` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Staff Ledger | `staff-reports-ledger` | `/staff-reports?sub=ledger` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Staff Summary | `staff-reports-summary` | `/staff-reports?sub=salesman-summary` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Term Summary | `staff-reports-term-summary` | `/staff-reports?sub=term-summary` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |
| Weight Transactions | `staff-reports-wgt-trans-report` | `/staff-reports?sub=wgt-trans` | `MDI_STAFF_ANALYTICS` | 15 | `StaffReportsController`, `TermSummaryController` |

### Stock Ledger

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Group Ledger | `stock-period-group` | `/stock/period-ledger?rpt_type=G` | `MDI_STOCK_PERIOD_LEDGER` | 1 | `StockPeriodLedgerController` |
| Item Ledger | `stock-period-item` | `/stock/period-ledger` | `MDI_STOCK_PERIOD_LEDGER` | 1 | `StockPeriodLedgerController` |
| Subgroup Ledger | `stock-period-subgroup` | `/stock/period-ledger?rpt_type=SG` | `MDI_STOCK_PERIOD_LEDGER` | 1 | `StockPeriodLedgerController` |

### Stock List

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Group List | `stock-list-group` | **no target** | _none_ | 0 | _—_ |
| Item List | `stock-list-items` | `/stock/list?module=stock-list-items&title=Stock%20List` | `MDI_STOCK_REGISTER` | 7 | `StockRegisterController`, `StockController` |

### Supplier Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Account Summary | `supplier-reports-ac-summary` | `/ac-summary?module=supplier-reports-ac-summary` | `MDI_SUPPLIER_ANALYTICS` | 4 | `SupplierReportsController` |
| Billwise Payables | `supplier-reports-billwise-payable` | `/accounts/supplier-billwise-payment` | `MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT` | 2 | `SupplierBillwisePaymentController` |
| Due Date Report | `supplier-reports-duedate-report` | `/suppliers/duedate-report` | `MDI_SUPPLIER_ANALYTICS` | 4 | `SupplierReportsController` |
| Payables | `supplier-reports-ac-payable` | `/accounts/ac-receivable-payable-summary?mode=S` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Supplier List | `supplier-reports-supplier-list` | `/suppliers/list` | `MDI_SUPPLIER_ANALYTICS` | 4 | `SupplierReportsController` |

### CRM

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| AI-powered Customer Persona Creation | `crm-customer-personas` | **no target** | _none_ | 0 | _—_ |
| AI-enabled Campaigns | `crm-campaigns` | **no target** | _none_ | 0 | _—_ |
| Lead & Data Management | `crm-lead-data` | **no target** | _none_ | 0 | _—_ |
| Visitor & Caller Insights | `crm-visitor-caller-insights` | **no target** | _none_ | 0 | _—_ |
| Sales & Vendor Performance Analysis | `crm-performance` | **no target** | _none_ | 0 | _—_ |
| Multi-platform Chatbot | `crm-chatbot` | **no target** | _none_ | 0 | _—_ |

### Inventory Optimization

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Optimization Dashboard | `inventory-optimization-dashboard` | **no target** | _none_ | 0 | _—_ |
| Identify & Liquidate Non-moving Stock | `inventory-dead-stock` | **no target** | _none_ | 0 | _—_ |
| Replace Slow-moving with High-performing Items | `inventory-fast-movers` | **no target** | _none_ | 0 | _—_ |
| Stock Turnover & Cash Flow | `inventory-stock-turnover` | **no target** | _none_ | 0 | _—_ |
| Automatic Task Creation & Assignment | `inventory-auto-tasks` | **no target** | _none_ | 0 | _—_ |
| Department Task Tracking | `inventory-task-tracking` | **no target** | _none_ | 0 | _—_ |
| Real-time Updates & Alerts | `inventory-alerts` | **no target** | _none_ | 0 | _—_ |
| Vendor Performance Management | `inventory-vendor-performance` | **no target** | _none_ | 0 | _—_ |
| Owner / Manager Dashboard | `inventory-owner-dashboard` | **no target** | _none_ | 0 | _—_ |

### GST Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| GSTR-1 / GSTR-3B / HSN | `gstr-reports` | `/gstr-reports` | `MDI_GSTR_REPORTS` | 2 | `GstrReportController` |

### Branch Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Transfer Report | `branch-transfer-report` | `/branch-transfer-report` | `MDI_BRANCH_MANAGEMENT` | 9 | `BranchController` |

## Accounts Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Cash Book | `accounts-reports-cash-book` | `/accounts/cash-book` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Bank Statement | `accounts-reports-bank-book` | `/accounts/bank-book` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Account Ledger | `accounts-reports-ac-ledger` | `/accounts/ac-ledger` | `MDI_ACCOUNTS_AC_LEDGER` | 4 | `AccountLedgerController` |
| Daybook | `day-book` | `/daybook` | `MDI_DAYBOOK` | 1 | `DayBookController` |
| All Transactions | `accounts-reports-all-trans-report` | `/accounts/all-trans-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Journal Report | `accounts-reports-journal` | `/accounts/journal-report` | `MDI_ACCOUNTS_JOURNAL` | 3 | `JournalController`, `JournalReportController` |
| Post Dated Cheque | `accounts-reports-pdc-report` | `/accounts/pdc-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Balance Sheet | `accounts-reports-balance-sheet` | `/reports/financial-statements?tab=balance` | `MDI_FINANCIAL_STATEMENTS` | 2 | `FinancialStatementController` |
| Customer Balance | `accounts-reports-ac-receivable-payable-summary` | `/accounts/ac-receivable-payable-summary` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Receipts & Payments | `accounts-reports-rcpt-pmnt-report` | `/accounts/rcpt-pmnt-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Yearly Cash Balance | `accounts-reports-yearly-cash-balance` | `/accounts/yearly-cash-balance` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Cash Flow Statement | `accounts-reports-cash-flow-statement` | `/cash-flow-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Average Profit | `accounts-reports-avg-rate-profit` | `/reports/avg-rate-profit` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Chart of Accounts | `accounts-reports-chart-of-accounts` | `/accounts/chart-of-accounts` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Group Ledger | `accounts-reports-group-ledger` | `/accounts/group-ledger` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Group Summary | `accounts-reports-group-ac-summary` | `/accounts/group-ac-summary` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Detailed Group List | `accounts-reports-groupwise-expanded-list` | `/accounts/groupwise-expanded-list` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Suspense Ledger | `accounts-reports-suspense-ac-ledger` | `/accounts/suspense-ac-ledger` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Inactive Days | `accounts-reports-non-transactional-days-report` | `/accounts/non-transactional-days-report` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |
| Data Validation | `accounts-reports-integrity-checking` | `/integrity-checking` | `MDI_FINANCIAL_REPORTS` | 23 | `AcSummaryController`, `AcReceivablePayableSummaryController`, `AllTransReportController` |

### Trial Balance

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Upto a date | `accounts-reports-trial-balance-upto-date` | `/reports/financial-statements?tab=trial` | `MDI_FINANCIAL_STATEMENTS` | 2 | `FinancialStatementController` |
| Between two dates | `accounts-reports-trial-balance-between-dates` | `/reports/financial-statements?tab=trial` | `MDI_FINANCIAL_STATEMENTS` | 2 | `FinancialStatementController` |

### Profit & Loss

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Upto a Date | `accounts-reports-profit-loss-upto-date` | `/reports/financial-statements?tab=income` | `MDI_FINANCIAL_STATEMENTS` | 2 | `FinancialStatementController` |
| For a Period | `accounts-reports-profit-loss-for-period` | `/reports/financial-statements?tab=income` | `MDI_FINANCIAL_STATEMENTS` | 2 | `FinancialStatementController` |

## Sheme/Chitty

### Chit Scheme

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Add Members | `kuri-details-enter-customers` | `/kuri-details?mode=kuri` | `MDI_KURI_DETAILS` | 6 | `KuriDetailsController` |
| Collection Entry | `kuri-details-kuri-collection` | `/kuri-collection?mode=kuri` | `MDI_SCHEME_COLLECTION` | 7 | `KuriCollectionController` |
| Close Scheme | `kuri-details-kuri-finish` | `/kuri-finish/close-scheme?mode=kuri` | `MDI_SCHEME_CLOSE` | 2 | `KuriFinishController` |
| Draw Process | `kuri-details-kuri-draw` | `/kuri-finish/draw?mode=kuri` | `MDI_SCHEME_CLOSE` | 2 | `KuriFinishController` |
| Interest Calculation | `kuri-details-interest-posting` | `/kuri-int-post?mode=kuri` | `MDI_SCHEME_INTEREST` | 2 | `KuriIntPostController` |

### Chitty Weight Management

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Close Scheme | `scheme-details-scheme-finished` | `/kuri-finish/close-scheme?mode=scheme` | `MDI_SCHEME_CLOSE` | 2 | `KuriFinishController` |
| Collection | `scheme-details-scheme-collection` | `/kuri-collection?mode=scheme` | `MDI_SCHEME_COLLECTION` | 7 | `KuriCollectionController` |
| Interest | `scheme-details-interest-posting` | `/kuri-int-post?mode=scheme` | `MDI_SCHEME_INTEREST` | 2 | `KuriIntPostController` |
| POS Sync | `scheme-details-pos-upload` | **no target** | _none_ | 0 | _—_ |
| Passbook Print | `scheme-details-pass-book-print` | `/passbook-print?mode=scheme` | `MDI_SCHEME_PASSBOOK` | 6 | `PassbookPrintController` |
| Refund | `scheme-details-scheme-part-refund` | `/kuri-finish/refund?mode=scheme` | `MDI_SCHEME_REFUND` | 1 | `KuriFinishController` |
| Register Customer | `scheme-details-customer-registration` | `/kuri-details?mode=scheme` | `MDI_KURI_DETAILS` | 6 | `KuriDetailsController` |

### Scheme Analytics

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Collection Report | `scheme-reports-scheme-collection` | **no target** | _none_ | 0 | _—_ |
| Commission Report | `scheme-reports-colln-commision-report` | **no target** | _none_ | 0 | _—_ |
| Maturity Report | `scheme-reports-scheme-maturity` | **no target** | _none_ | 0 | _—_ |
| Scheme Details | `scheme-reports-scheme-details` | **no target** | _none_ | 0 | _—_ |
| Scheme Ledger | `scheme-reports-scheme-book` | **no target** | _none_ | 0 | _—_ |

### Chit Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Collection Chart | `kuri-reports-chart` | **no target** | _none_ | 0 | _—_ |
| Collection Summary | `kuri-reports-collection-report` | **no target** | _none_ | 0 | _—_ |

## Sales Reports

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Daily Sales | `daily-sales` | **no target** | _none_ | 0 | _—_ |
| Monthly Sales | `monthly-sales` | **no target** | _none_ | 0 | _—_ |
| Sales Register | `sales-register` | **no target** | _none_ | 0 | _—_ |

## Tools

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| AI Analytics | `ai-insights` | `/ai-insights` | `MDI_AI_INSIGHTS` | 1 | `AiInsightsController` |
| Contact Directory | `phone-book` | `/phone-book` | `MDI_PHONE_BOOK` | 3 | `PhoneBookController` |
| Data Backup & Restore | `backup` | `/backup` | `MDI_BACKUP` | 9 | `BackupController` |
| Local Backup | `local-backup` | `/backup?mode=local` | `MDI_BACKUP` | 9 | `BackupController` |
| Data Transfer | `data-transfer` | `/administration/data-transfer` | `MDI_ADMINISTRATION` | 20 | `AdministrationController` |
| Financial Year Closing | `year-end-account-close` | `/year-end-account-close` | `MDI_YEAR_END_ACCOUNT_CLOSE` | 3 | `YearEndAccountCloseController` |
| System Administration | `administration` | `/administration` | `MDI_ADMINISTRATION` | 20 | `AdministrationController` |
| Task Reminders | `reminder` | `/reminders` | `MDI_TASK_REMINDERS` | 6 | `ReminderController` |
| Tally Export | `tally-export` | `/tally-export` | `MDI_TALLY_EXPORT` | 2 | `TallyExportController` |
| Scale Settings | `scale-settings` | `/scale-settings` | `MDI_SCALE_SETTINGS` | 3 | `ScaleController` |

### WhatsApp / SMS

| Screen | Module id | Legacy path | Permission | Routes | Handler |
|---|---|---|---|---|---|
| Gateway Settings | `whatsapp-gateway/settings` | `/whatsapp-gateway/settings` | `MDI_WHATSAPP_GATEWAY` | 6 | `WhatsAppGatewayController` |
| Message Log | `whatsapp-gateway/log` | `/whatsapp-gateway/log` | `MDI_WHATSAPP_GATEWAY` | 6 | `WhatsAppGatewayController` |

