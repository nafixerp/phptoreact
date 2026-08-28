# Database Dictionary

Source of truth: `complete_database_export.sql` (production dump) — **125 tables**, **1669 columns**.

> **Critical finding:** the schema declares **zero foreign-key constraints**. All relationships are
> implicit and enforced in application code. The migrated backend must therefore keep the same
> referential logic in PHP/SQL — adding FKs to the live schema would reject existing rows.

> **Critical finding:** most legacy key columns are `VARCHAR` with trailing spaces (FoxPro heritage).
> Every join/compare in the existing code uses `TRIM()`/`UPPER()`. The migration keeps that pattern.

## Table index

| # | Table | Module | Rows in dump | Cols | PK | Used by (app/) | Status |
|---|---|---|---|---|---|---|---|
| 1 | `AccountG` | Accounts | 36 | 9 | `grcode` | 13 file(s) | MAPPED |
| 2 | `accountgbs` | Accounts | 9 | 7 | `hcode` | 6 file(s) | MAPPED |
| 3 | `AccountM` | Accounts | 11,086 | 26 | `accode` | 71 file(s) | MAPPED |
| 4 | `advafter` | Orders | 516 | 13 | `slno` | 17 file(s) | MAPPED |
| 5 | `alloys` | Masters | 0 | 2 | `name` | 1 file(s) | MAPPED |
| 6 | `apidata` | System | 0 | 4 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 7 | `appoint` | CRM | 0 | 3 | _none_ | 2 file(s) | MAPPED |
| 8 | `area` | Masters | 0 | 2 | `code` | 6 file(s) | MAPPED |
| 9 | `barcode` | Inventory | 32,422 | 55 | `bcode` | 38 file(s) | MAPPED |
| 10 | `barcode_dmddet` | Inventory | 1,321 | 17 | _none_ | 8 file(s) | MAPPED |
| 11 | `barcodedmd` | Inventory | 4,948 | 9 | `bcode` | 10 file(s) | MAPPED |
| 12 | `barcodedoc` | Inventory | 996 | 5 | `docno` | 5 file(s) | MAPPED |
| 13 | `clients` | Masters | 10,388 | 53 | `code` | 98 file(s) | MAPPED |
| 14 | `clients_advanced` | Masters | 0 | 32 | `code` | 7 file(s) | MAPPED |
| 15 | `clients_kuridet` | Chit/Kuri | 5,041 | 28 | `code` | 15 file(s) | MAPPED |
| 16 | `clientsgrp` | Masters | 0 | 2 | `code` | 9 file(s) | MAPPED |
| 17 | `clientsgs` | Masters | 164 | 20 | `code` | 22 file(s) | MAPPED |
| 18 | `clientspict` | Masters | 0 | 3 | `code` | 5 file(s) | MAPPED |
| 19 | `codehelp` | System | 0 | 1 | `code` | 0 file(s) | **DEPRECATED — unused** |
| 20 | `collection` | Chit/Kuri | 181 | 14 | _none_ | 19 file(s) | MAPPED |
| 21 | `comntable` | Masters | 0 | 4 | `cat` | 0 file(s) | **DEPRECATED — unused** |
| 22 | `copartylimit` | Accounts | 0 | 3 | `code` | 1 file(s) | MAPPED |
| 23 | `counter` | Masters | 0 | 3 | `code` | 36 file(s) | MAPPED |
| 24 | `cpoints` | CRM | 0 | 8 | _none_ | 1 file(s) | MAPPED |
| 25 | `daybook` | Accounts | 27,357 | 8 | _none_ | 89 file(s) | MAPPED |
| 26 | `daybookpart` | Accounts | 16,835 | 19 | _none_ | 64 file(s) | MAPPED |
| 27 | `daybookratewgt` | Accounts | 0 | 7 | `slno` | 14 file(s) | MAPPED |
| 28 | `daylock` | System | 9,190 | 1 | `tdate` | 0 file(s) | **DEPRECATED — unused** |
| 29 | `delpart` | Audit | 2,232 | 10 | _none_ | 13 file(s) | MAPPED |
| 30 | `denom_master` | Accounts | 0 | 3 | `code` | 3 file(s) | MAPPED |
| 31 | `denom_trans` | Accounts | 0 | 4 | `tdate, denom_code` | 1 file(s) | MAPPED |
| 32 | `fashion` | Masters | 2 | 3 | `slno` | 1 file(s) | MAPPED |
| 33 | `followups` | CRM | 0 | 5 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 34 | `generald` | System | 23 | 2 | `code` | 27 file(s) | MAPPED |
| 35 | `generali` | System | 67 | 2 | `code` | 53 file(s) | MAPPED |
| 36 | `generals` | System | 57 | 2 | `code` | 47 file(s) | MAPPED |
| 37 | `gensys` | System | 0 | 7 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 38 | `gifttable` | CRM | 0 | 2 | `points` | 2 file(s) | MAPPED |
| 39 | `incharge` | Masters | 1 | 2 | `code` | 21 file(s) | MAPPED |
| 40 | `itemadj` | Inventory | 544 | 31 | _none_ | 14 file(s) | MAPPED |
| 41 | `itemadjverify` | Inventory | 0 | 11 | `sno` | 2 file(s) | MAPPED |
| 42 | `itemgrp` | Masters | 12 | 7 | _none_ | 10 file(s) | MAPPED |
| 43 | `items` | Masters | 99 | 75 | `code` | 123 file(s) | MAPPED |
| 44 | `itemsothers` | Masters | 1 | 10 | `code` | 6 file(s) | MAPPED |
| 45 | `itemsqtype` | Masters | 4 | 4 | `code` | 5 file(s) | MAPPED |
| 46 | `itemsstk` | Inventory | 0 | 17 | `code, stktype` | 29 file(s) | MAPPED |
| 47 | `itemstmp` | Masters | 14 | 4 | `code, name` | 2 file(s) | MAPPED |
| 48 | `itemsubgrp` | Masters | 0 | 2 | `code` | 9 file(s) | MAPPED |
| 49 | `kuricolln` | Chit/Kuri | 25,312 | 13 | _none_ | 11 file(s) | MAPPED |
| 50 | `kurifinishdet` | Chit/Kuri | 5 | 10 | _none_ | 4 file(s) | MAPPED |
| 51 | `kuriint` | Chit/Kuri | 0 | 6 | _none_ | 3 file(s) | MAPPED |
| 52 | `kuritype` | Chit/Kuri | 0 | 12 | `code` | 5 file(s) | MAPPED |
| 53 | `loan` | Gold Loan | 0 | 25 | `slno` | 8 file(s) | MAPPED |
| 54 | `loan_dates` | Gold Loan | 0 | 5 | _none_ | 1 file(s) | MAPPED |
| 55 | `loan_items` | Gold Loan | 0 | 10 | _none_ | 2 file(s) | MAPPED |
| 56 | `loancolln` | Gold Loan | 0 | 17 | `slno` | 3 file(s) | MAPPED |
| 57 | `mctable` | Masters | 0 | 8 | _none_ | 9 file(s) | MAPPED |
| 58 | `messagetable` | Integrations | 12 | 3 | `code` | 0 file(s) | **DEPRECATED — unused** |
| 59 | `modelm` | Masters | 0 | 17 | `slno` | 4 file(s) | MAPPED |
| 60 | `models` | Masters | 0 | 2 | `mtype, name` | 33 file(s) | MAPPED |
| 61 | `nationality` | Masters | 7 | 1 | `name` | 0 file(s) | **DEPRECATED — unused** |
| 62 | `oglist` | Orders | 0 | 11 | _none_ | 7 file(s) | MAPPED |
| 63 | `oitemtrand` | Other Items | 0 | 8 | _none_ | 4 file(s) | MAPPED |
| 64 | `oitemtranm` | Other Items | 0 | 14 | `slno` | 4 file(s) | MAPPED |
| 65 | `onerec` | System | 1 | 1 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 66 | `orderd` | Orders | 723 | 17 | _none_ | 18 file(s) | MAPPED |
| 67 | `orderdga` | Orders | 0 | 15 | _none_ | 15 file(s) | MAPPED |
| 68 | `orderdmodel` | Orders | 0 | 5 | _none_ | 4 file(s) | MAPPED |
| 69 | `orderm` | Orders | 755 | 53 | `slno` | 72 file(s) | MAPPED |
| 70 | `otptrack` | System | 0 | 6 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 71 | `pcard` | CRM | 0 | 4 | `code` | 5 file(s) | MAPPED |
| 72 | `pcardtable` | CRM | 0 | 7 | `pcard, isubgrp` | 3 file(s) | MAPPED |
| 73 | `pdclist` | Accounts | 1 | 17 | `docno` | 16 file(s) | MAPPED |
| 74 | `phonebook` | CRM | 3,406 | 10 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 75 | `phoneptype` | CRM | 0 | 2 | `code` | 0 file(s) | **DEPRECATED — unused** |
| 76 | `pmctable` | Masters | 0 | 10 | `pcode, icode, model, submodel` | 4 file(s) | MAPPED |
| 77 | `possys` | System | 0 | 2 | `code` | 0 file(s) | **DEPRECATED — unused** |
| 78 | `purchased` | Purchase | 1,636 | 32 | _none_ | 33 file(s) | MAPPED |
| 79 | `purchased_dmddet` | Purchase | 1,557 | 13 | _none_ | 5 file(s) | MAPPED |
| 80 | `purchasem` | Purchase | 1,415 | 61 | `slno` | 75 file(s) | MAPPED |
| 81 | `purchaserd` | Purchase | 17 | 26 | _none_ | 19 file(s) | MAPPED |
| 82 | `purchaserm` | Purchase | 12 | 31 | `slno` | 60 file(s) | MAPPED |
| 83 | `ratehistory` | Masters | 2,300 | 10 | _none_ | 6 file(s) | MAPPED |
| 84 | `ratesetup` | Masters | 50 | 17 | _none_ | 2 file(s) | MAPPED |
| 85 | `refineryd` | Refinery | 208 | 25 | _none_ | 11 file(s) | MAPPED |
| 86 | `refinerym` | Refinery | 207 | 17 | `slno` | 46 file(s) | MAPPED |
| 87 | `repaird` | Repair | 0 | 20 | _none_ | 12 file(s) | MAPPED |
| 88 | `repairm` | Repair | 0 | 20 | `slno` | 47 file(s) | MAPPED |
| 89 | `repcompl` | Repair | 0 | 1 | `part` | 1 file(s) | MAPPED |
| 90 | `rotable` | Masters | 0 | 7 | `code, model, size, weight1, weight2` | 3 file(s) | MAPPED |
| 91 | `route` | Masters | 0 | 2 | `code` | 12 file(s) | MAPPED |
| 92 | `ruffwrk` | Goldsmith | 0 | 14 | `slno` | 2 file(s) | MAPPED |
| 93 | `salesd` | Sales | 2,716 | 36 | _none_ | 53 file(s) | MAPPED |
| 94 | `salesm` | Sales | 2,059 | 99 | `slno` | 101 file(s) | MAPPED |
| 95 | `salesrd` | Sales | 76 | 27 | _none_ | 32 file(s) | MAPPED |
| 96 | `salesrm` | Sales | 68 | 33 | `slno` | 68 file(s) | MAPPED |
| 97 | `salestype` | Masters | 2 | 12 | `code` | 22 file(s) | MAPPED |
| 98 | `saletype` | Masters | 2 | 3 | `code` | 5 file(s) | MAPPED |
| 99 | `sman` | Masters | 46 | 7 | `code` | 58 file(s) | MAPPED |
| 100 | `smithd` | Goldsmith | 1,526 | 41 | _none_ | 34 file(s) | MAPPED |
| 101 | `smithm` | Goldsmith | 522 | 40 | `slno` | 70 file(s) | MAPPED |
| 102 | `smithnewwrk` | Goldsmith | 9 | 12 | `sno` | 4 file(s) | MAPPED |
| 103 | `smithsusp` | Goldsmith | 0 | 10 | `sno` | 3 file(s) | MAPPED |
| 104 | `spdmddet` | Sales | 4,229 | 9 | _none_ | 8 file(s) | MAPPED |
| 105 | `staff_log` | HR | 0 | 5 | _none_ | 3 file(s) | MAPPED |
| 106 | `staffcheckin` | HR | 0 | 4 | _none_ | 2 file(s) | MAPPED |
| 107 | `staffleave` | HR | 0 | 7 | `tdate, staff` | 4 file(s) | MAPPED |
| 108 | `staffwgtd` | HR | 0 | 8 | _none_ | 3 file(s) | MAPPED |
| 109 | `staffwgtm` | HR | 0 | 7 | `slno` | 3 file(s) | MAPPED |
| 110 | `state` | Masters | 0 | 2 | `code` | 16 file(s) | MAPPED |
| 111 | `stkandprofit` | Reports | 1 | 7 | _none_ | 8 file(s) | MAPPED |
| 112 | `stktype` | Masters | 0 | 4 | `code` | 47 file(s) | MAPPED |
| 113 | `suspac` | Accounts | 0 | 2 | `code` | 2 file(s) | MAPPED |
| 114 | `suspentry` | Accounts | 0 | 11 | `slno` | 6 file(s) | MAPPED |
| 115 | `testdet` | Purity | 0 | 12 | `slno` | 2 file(s) | MAPPED |
| 116 | `userd` | Security | 109 | 2 | _none_ | 12 file(s) | MAPPED |
| 117 | `userhist` | Security | 13,557 | 4 | _none_ | 7 file(s) | MAPPED |
| 118 | `userm` | Security | 4 | 8 | `code` | 9 file(s) | MAPPED |
| 119 | `wastage` | Masters | 16 | 4 | `llimit` | 44 file(s) | MAPPED |
| 120 | `wgtrcptpmnt` | Accounts | 0 | 25 | `slno` | 6 file(s) | MAPPED |
| 121 | `wsaled` | Sales | 0 | 21 | _none_ | 1 file(s) | MAPPED |
| 122 | `wsalem` | Sales | 0 | 14 | `slno` | 1 file(s) | MAPPED |
| 123 | `wsrefinery` | Refinery | 0 | 15 | _none_ | 1 file(s) | MAPPED |
| 124 | `wstg` | Masters | 0 | 4 | _none_ | 0 file(s) | **DEPRECATED — unused** |
| 125 | `wstgtable` | Masters | 0 | 6 | _none_ | 5 file(s) | MAPPED |

## Deprecated / unused tables

These tables exist in the production schema but are **never referenced** by any file under `app/`,
`resources/`, `routes/` or `database/`. Evidence: full-text scan of the source tree for the table name.

| Table | Rows in dump | Evidence | Disposition |
|---|---|---|---|
| `apidata` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `codehelp` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `comntable` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `daylock` | 9,190 | No source reference; day-locking is not enforced by the Laravel code | Retain read-only (historical data); not exposed by the new API. |
| `followups` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `gensys` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `messagetable` | 12 | No source reference; superseded by `message_log` (WhatsAppService) | Retain read-only (historical data); not exposed by the new API. |
| `nationality` | 7 | No source reference | Retain read-only (historical data); not exposed by the new API. |
| `onerec` | 1 | No source reference | Retain read-only (historical data); not exposed by the new API. |
| `otptrack` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `phonebook` | 3,406 | No source reference; `PhoneBookController` reads `clients` instead | Retain read-only (historical data); not exposed by the new API. |
| `phoneptype` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `possys` | 0 | No source reference | Retain empty; not exposed by the new API. |
| `wstg` | 0 | No source reference | Retain empty; not exposed by the new API. |

No table is silently ignored: every one of the 125 tables appears in the index above.

## Full column definitions

### `AccountG`

**Module:** Accounts  
**Purpose:** Account groups (chart-of-accounts group master).  
**Rows in dump:** 36  
**Referenced by:** `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/AccountMasterController`, `Http/Controllers/FinancialStatementController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/IntegrityCheckController`, `Http/Controllers/GroupwiseExpandedListController`, `Http/Controllers/GroupAccountSummaryController`, `Http/Controllers/ChartOfAccountsController`, `Http/Controllers/GroupLedgerController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SmithController` … +1 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `grcode` | `CHAR(8)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `reserve` | `CHAR(1)` | YES | — | — |
| `actype1` | `CHAR(1)` | YES | — | — |
| `position` | `INT` | YES | — | — |
| `pos` | `INT` | YES | — | — |
| `grp` | `CHAR(10)` | YES | — | — |
| `bscode` | `CHAR(10)` | YES | — | — |
| `mgrp` | `CHAR(10)` | YES | — | — |

**Primary key:** `grcode`

### `accountgbs`

**Module:** Accounts  
**Purpose:** Account-group → Balance-Sheet / P&L classification map.  
**Rows in dump:** 9  
**Referenced by:** `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/AccountMasterController`, `Http/Controllers/IntegrityCheckController`, `Http/Controllers/ChartOfAccountsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/NativeCustomerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `hcode` | `CHAR(10)` | NO | — | — |
| `hname` | `VARCHAR(30)` | YES | — | — |
| `actype1` | `CHAR(1)` | YES | — | — |
| `pos` | `INT` | YES | — | — |
| `reserve` | `CHAR(1)` | YES | — | — |
| `expand` | `CHAR(1)` | YES | — | — |
| `amount` | `DECIMAL(12,2)` | YES | — | — |

**Primary key:** `hcode`

### `AccountM`

**Module:** Accounts  
**Purpose:** Account master — ledger heads. Master table.  
**Rows in dump:** 11,086  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/CustomerOpBillsController`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/CustomerDataCheckController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/PurchaseBillController` … +59 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `accode` | `CHAR(8)` | NO | — | — |
| `name` | `VARCHAR(45)` | NO | — | — |
| `actype1` | `CHAR(1)` | YES | — | — |
| `actype2` | `CHAR(1)` | YES | `' '` | — |
| `reserve` | `CHAR(1)` | YES | — | — |
| `grcode` | `CHAR(8)` | YES | — | — |
| `opbal` | `DECIMAL(12,2)` | YES | `0` | — |
| `opbalb` | `DECIMAL(12,2)` | YES | `0` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `hlp` | `SMALLINT` | YES | — | — |
| `amount` | `DECIMAL(14,2)` | YES | — | — |
| `tplpos` | `SMALLINT` | YES | — | — |
| `bshead` | `CHAR(10)` | YES | — | — |
| `shepos` | `INT` | YES | — | — |
| `shedgrp` | `CHAR(10)` | YES | — | — |
| `sp` | `SMALLINT` | YES | — | — |
| `amount2` | `DECIMAL(14,2)` | YES | — | — |
| `removed` | `SMALLINT` | YES | — | — |
| `opdate` | `DATE` | YES | — | — |
| `clbal` | `DECIMAL(14,2)` | YES | — | — |
| `aclink` | `CHAR(10)` | YES | — | — |
| `blocked` | `CHAR(1)` | YES | — | — |
| `acperc` | `DECIMAL(8,2)` | YES | — | — |
| `note` | `VARCHAR(150)` | YES | — | — |
| `opwgt` | `DECIMAL(10,3)` | YES | — | — |
| `opwgtb` | `DECIMAL(10,3)` | YES | — | — |

**Primary key:** `accode`

### `advafter`

**Module:** Orders  
**Purpose:** Order advances received after order booking.  
**Rows in dump:** 516  
**Referenced by:** `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderEnquiryController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/OrderProfitAnalysisController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/AccountEditEntryController`, `Http/Controllers/OrderEntryReportController`, `Http/Controllers/OrderReturnsController`, `Http/Controllers/OrderPendingDetailsController`, `Http/Controllers/SalesBillPrintController`, `Http/Controllers/AdministrationController` … +5 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `amount` | `DECIMAL(9,2)` | YES | — | — |
| `ordno` | `CHAR(10)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `ttype` | `CHAR(1)` | YES | — | — |
| `rate` | `DECIMAL(8,2)` | YES | — | — |
| `wgt` | `DECIMAL(9,3)` | YES | — | — |
| `amttowgt` | `CHAR(1)` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |
| `smcode` | `VARCHAR(10)` | YES | — | — |
| `refund` | `CHAR(1)` | YES | — | — |

**Primary key:** `slno`

### `alloys`

**Module:** Masters  
**Purpose:** Alloy composition lookup used in purity/refinery maths.  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `name` | `VARCHAR(10)` | NO | — | — |
| `perc` | `DECIMAL(5,2)` | NO | — | — |

**Primary key:** `name`

### `apidata`

**Module:** System  
**Purpose:** Generic API payload staging table.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `apitype` | `VARCHAR(20)` | NO | — | — |
| `apipath` | `VARCHAR(1000)` | NO | — | — |
| `userid` | `VARCHAR(20)` | NO | — | — |
| `pwd` | `VARCHAR(20)` | NO | — | — |

### `appoint`

**Module:** CRM  
**Purpose:** Customer appointments.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/CustomerReportsController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | YES | — | — |
| `tdatetime` | `TIMESTAMP` | YES | — | — |
| `desc` | `VARCHAR(60)` | YES | — | — |

### `area`

**Module:** Masters  
**Purpose:** Area / locality lookup for customer addressing.  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/CustomerPopupController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/AdministrationController`, `Http/Controllers/NativeCustomerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |

**Primary key:** `code`

### `barcode`

**Module:** Inventory  
**Purpose:** Barcode master — one row per tagged piece (weight, purity, rates, stock status).  
**Rows in dump:** 32,422  
**Referenced by:** `Enums/Permission`, `Support/SecondaryDatabaseSync`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/CounterIssueController`, `Http/Controllers/HallmarkController`, `Http/Controllers/BarcodeSamtListController`, `Http/Controllers/CountersController`, `Http/Controllers/MarkedListController`, `Http/Controllers/BarcodeRegisterController`, `Http/Controllers/ItemSubGroupController`, `Http/Controllers/BarcodeEntryComparisonController` … +26 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `bcode` | `DECIMAL` | NO | — | — |
| `icode` | `CHAR(10)` | NO | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `stweight` | `DECIMAL(10,3)` | YES | — | — |
| `stprice` | `DECIMAL(8,2)` | YES | — | — |
| `wastage` | `DECIMAL(8,3)` | YES | — | — |
| `mc` | `DECIMAL(8,2)` | YES | — | — |
| `dmdwgt` | `DECIMAL(9,3)` | YES | — | — |
| `dmdunit` | `VARCHAR(15)` | YES | — | — |
| `dmdamt` | `DECIMAL(10,2)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `part` | `VARCHAR(30)` | YES | — | — |
| `mcrate` | `DECIMAL(8,2)` | YES | — | — |
| `rslno` | `DECIMAL` | YES | — | — |
| `islno` | `DECIMAL` | YES | — | — |
| `stk` | `CHAR(1)` | YES | — | — |
| `dmdnos` | `INT` | YES | — | — |
| `rate` | `DECIMAL(8,2)` | YES | — | — |
| `taken` | `SMALLINT` | YES | — | — |
| `counter` | `CHAR(5)` | YES | — | — |
| `qtype` | `VARCHAR(6)` | YES | — | — |
| `qunit` | `VARCHAR(6)` | YES | — | — |
| `smithmcrate` | `DECIMAL(8,2)` | YES | — | — |
| `vap` | `DECIMAL(5,2)` | YES | — | — |
| `sdate` | `DATE` | YES | — | — |
| `weight2` | `DECIMAL(10,3)` | YES | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `cost` | `DECIMAL(10,2)` | YES | — | — |
| `tamt` | `DECIMAL(12,2)` | YES | — | — |
| `goldct` | `DECIMAL(5,2)` | YES | — | — |
| `stkinnos` | `CHAR(1)` | YES | — | — |
| `costamt` | `DECIMAL(10,2)` | YES | — | — |
| `note` | `VARCHAR(50)` | YES | — | — |
| `smithcode` | `VARCHAR(10)` | YES | — | — |
| `serialno` | `VARCHAR(30)` | YES | — | — |
| `nodisc` | `CHAR(1)` | YES | — | — |
| `subgrp` | `CHAR(10)` | YES | — | — |
| `costperc` | `DECIMAL(5,2)` | YES | — | — |
| `transtouch` | `DECIMAL(6,3)` | YES | — | — |
| `stktouch` | `DECIMAL(6,3)` | YES | — | — |
| `costmc` | `DECIMAL(8,2)` | YES | — | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `coststone` | `DECIMAL(9,2)` | YES | — | — |
| `pqty` | `INT` | YES | — | — |
| `pwgt` | `DECIMAL(9,3)` | YES | — | — |
| `pstwgt` | `DECIMAL(9,3)` | YES | — | — |
| `sizemodel` | `VARCHAR(10)` | YES | — | — |
| `model` | `VARCHAR(15)` | YES | — | — |
| `minvap` | `DECIMAL(5,2)` | YES | — | — |
| `status` | `CHAR(1)` | YES | — | — |
| `huid` | `VARCHAR(20)` | YES | — | — |
| `mccostperc` | `DECIMAL(5,2)` | YES | — | — |

**Primary key:** `bcode`

### `barcode_dmddet`

**Module:** Inventory  
**Purpose:** Diamond/stone detail rows attached to a barcode piece.  
**Rows in dump:** 1,321  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/StockVerificationController`, `Http/Controllers/BarcodeMultiEntryController`, `Http/Controllers/DiamondStoneStockController`, `Http/Controllers/AdministrationController`, `Http/Controllers/DiamondPurchaseReturnController`, `Http/Controllers/BarcodeEntryController`, `Http/Controllers/BarcodeProfitReportController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `bcode` | `DECIMAL` | NO | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `sttype` | `VARCHAR(10)` | YES | — | — |
| `stsize` | `VARCHAR(10)` | YES | — | — |
| `stcut` | `VARCHAR(10)` | YES | — | — |
| `stsettype` | `VARCHAR(10)` | YES | — | — |
| `pcs` | `SMALLINT` | YES | — | — |
| `carats` | `DECIMAL(6,3)` | YES | — | — |
| `rate` | `DECIMAL(12,2)` | YES | — | — |
| `amount` | `DECIMAL(12,2)` | YES | — | — |
| `mperc` | `DECIMAL(8,2)` | YES | — | — |
| `stcolor` | `VARCHAR(10)` | YES | — | — |
| `stcode` | `CHAR(10)` | YES | — | — |
| `wgt` | `DECIMAL(8,3)` | YES | — | — |
| `prate` | `DECIMAL(12,2)` | YES | — | — |
| `pamt` | `DECIMAL(12,2)` | YES | — | — |

### `barcodedmd`

**Module:** Inventory  
**Purpose:** Barcode diamond summary.  
**Rows in dump:** 4,948  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/CounterIssueController`, `Http/Controllers/StockVerificationController`, `Http/Controllers/BarcodeMultiEntryController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/DiamondPurchaseReturnController`, `Http/Controllers/OrderSaleController`, `Http/Controllers/BarcodeEntryController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `bcode` | `DECIMAL` | NO | — | — |
| `dmdwgt` | `DECIMAL(9,3)` | YES | — | — |
| `dmdnos` | `INT` | YES | — | — |
| `dmdunit` | `VARCHAR(10)` | YES | — | — |
| `dmdamt` | `DECIMAL(9,2)` | YES | — | — |
| `brand` | `VARCHAR(10)` | YES | — | — |
| `purity` | `VARCHAR(10)` | YES | — | — |
| `centrate` | `DECIMAL(9,2)` | YES | — | — |
| `salesamt` | `DECIMAL(11,2)` | YES | — | — |

**Primary key:** `bcode`

### `barcodedoc`

**Module:** Inventory  
**Purpose:** Barcode document/lot header.  
**Rows in dump:** 996  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/BarcodeEntryComparisonController`, `Http/Controllers/BarcodeMultiEntryController`, `Http/Controllers/AdministrationController`, `Http/Controllers/BarcodeEntryController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `docno` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `smith` | `CHAR(10)` | YES | — | — |
| `totwgt` | `DECIMAL(10,3)` | YES | — | — |
| `totnos` | `DECIMAL` | YES | — | — |

**Primary key:** `docno`

### `clients`

**Module:** Masters  
**Purpose:** Party master — customers, suppliers, goldsmiths, refiners, jewellery parties, depositors, staff (discriminated by `ctype`).  
**Rows in dump:** 10,388  
**Referenced by:** `Support/LegacyEInvoiceJsonService`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/CustomerOpBillsController`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/SmithWaSummaryController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/SmithLotReportController` … +86 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(8)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `addr1` | `VARCHAR(30)` | YES | — | — |
| `addr2` | `VARCHAR(30)` | YES | — | — |
| `addr3` | `VARCHAR(30)` | YES | — | — |
| `city` | `VARCHAR(20)` | YES | — | — |
| `telephone` | `VARCHAR(25)` | YES | — | — |
| `ctype` | `CHAR(1)` | YES | — | — |
| `opbalance` | `DECIMAL(12,2)` | YES | `0` | — |
| `opbalanceb` | `DECIMAL(12,2)` | YES | `0` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `salary` | `DECIMAL(9,2)` | YES | — | — |
| `removed` | `SMALLINT` | YES | — | — |
| `cocode` | `CHAR(10)` | YES | — | — |
| `prn` | `SMALLINT` | YES | — | — |
| `grp` | `CHAR(10)` | YES | — | — |
| `adate` | `DATE` | YES | — | — |
| `duedate` | `DATE` | YES | — | — |
| `cutrate` | `DECIMAL(8,2)` | YES | — | — |
| `mobile` | `VARCHAR(25)` | YES | — | — |
| `route` | `CHAR(10)` | YES | — | — |
| `homemobile` | `VARCHAR(15)` | YES | — | — |
| `email` | `VARCHAR(40)` | YES | — | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `colncomn` | `DECIMAL(5,2)` | YES | — | — |
| `opweight` | `DECIMAL(10,3)` | YES | — | — |
| `billdate` | `DATE` | YES | — | — |
| `idno` | `VARCHAR(10)` | YES | — | — |
| `religion` | `VARCHAR(10)` | YES | — | — |
| `note` | `VARCHAR(100)` | YES | — | — |
| `coparty` | `CHAR(1)` | YES | — | — |
| `carea` | `VARCHAR(10)` | YES | — | — |
| `pcard` | `CHAR(10)` | YES | — | — |
| `opdepwgtbal` | `DECIMAL(10,3)` | YES | — | — |
| `tin` | `VARCHAR(20)` | YES | — | — |
| `cst` | `VARCHAR(20)` | YES | — | — |
| `clwgt` | `DECIMAL(10,3)` | YES | — | — |
| `lpline` | `INT` | YES | — | — |
| `lpslno` | `DECIMAL` | YES | — | — |
| `lpsno` | `DECIMAL` | YES | — | — |
| `pospwd` | `VARCHAR(10)` | YES | — | — |
| `agent` | `CHAR(1)` | YES | — | — |
| `state` | `VARCHAR(10)` | YES | — | — |
| `panadhar` | `VARCHAR(20)` | YES | — | — |
| `oppcardpoints` | `DECIMAL(10,2)` | YES | — | — |
| `pcardno` | `VARCHAR(12)` | YES | — | — |
| `approval` | `CHAR(1)` | YES | — | — |
| `pin` | `VARCHAR(10)` | YES | — | — |
| `distance` | `INT` | YES | — | — |
| `ppno` | `VARCHAR(15)` | YES | — | — |
| `nationality` | `VARCHAR(30)` | YES | — | — |
| `resident` | `VARCHAR(2)` | YES | — | — |
| `dob` | `DATE` | YES | — | — |

**Primary key:** `code`

### `clients_advanced`

**Module:** Masters  
**Purpose:** Extended party attributes (KYC, limits, extra contacts).  
**Rows in dump:** 0  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/CustomerPopupController`, `Http/Controllers/PhoneBookController`, `Http/Controllers/AdministrationController`, `Http/Controllers/CustomerCampaignController`, `Http/Controllers/PartyCodeMergeController`, `Http/Controllers/NativeCustomerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `pincode` | `VARCHAR(10)` | YES | — | — |
| `fax` | `VARCHAR(15)` | YES | — | — |
| `mobile` | `VARCHAR(20)` | YES | — | — |
| `email` | `VARCHAR(30)` | YES | — | — |
| `relationperiod` | `VARCHAR(10)` | YES | — | — |
| `relationway` | `VARCHAR(20)` | YES | — | — |
| `relationwayname` | `VARCHAR(40)` | YES | — | — |
| `relationbases` | `VARCHAR(20)` | YES | — | — |
| `relationbasesname` | `VARCHAR(40)` | YES | — | — |
| `purchasepurpose` | `VARCHAR(20)` | YES | — | — |
| `purchasecategory` | `VARCHAR(10)` | YES | — | — |
| `purchasetype` | `VARCHAR(20)` | YES | — | — |
| `working` | `VARCHAR(20)` | YES | — | — |
| `comments` | `VARCHAR(40)` | YES | — | — |
| `promptorder` | `VARCHAR(5)` | YES | — | — |
| `dtmarriage` | `DATE` | YES | — | — |
| `dtengagement` | `DATE` | YES | — | — |
| `dtbirthday` | `DATE` | YES | — | — |
| `grateinform` | `VARCHAR(5)` | YES | — | — |
| `staffperf` | `VARCHAR(10)` | YES | — | — |
| `properf` | `VARCHAR(10)` | YES | — | — |
| `respperf` | `VARCHAR(10)` | YES | — | — |
| `speedperf` | `VARCHAR(10)` | YES | — | — |
| `cleanperf` | `VARCHAR(10)` | YES | — | — |
| `facilityperf` | `VARCHAR(10)` | YES | — | — |
| `parkfacilityperf` | `VARCHAR(10)` | YES | — | — |
| `contshop` | `VARCHAR(5)` | YES | — | — |
| `recommend` | `VARCHAR(5)` | YES | — | — |
| `religion` | `VARCHAR(15)` | YES | — | — |
| `carea` | `VARCHAR(10)` | YES | — | — |
| `marks` | `DECIMAL(6,2)` | YES | — | — |

**Primary key:** `code`

### `clients_kuridet`

**Module:** Chit/Kuri  
**Purpose:** Per-customer chit (kuri) scheme enrolment details.  
**Rows in dump:** 5,041  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/KuriFinishController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/PassbookPrintController`, `Http/Controllers/KuriTypeMasterController`, `Http/Controllers/AdministrationController`, `Http/Controllers/KuriIntPostController`, `Http/Controllers/SalesBillController`, `Http/Controllers/KuriDetailsController`, `Http/Controllers/OrderSaleController` … +3 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `startdate` | `DATE` | NO | — | — |
| `instnos` | `SMALLINT` | YES | — | — |
| `instamt` | `DECIMAL(8,2)` | YES | — | — |
| `totamt` | `DECIMAL(10,2)` | YES | — | — |
| `bonus` | `DECIMAL(8,2)` | YES | — | — |
| `finished` | `CHAR(1)` | YES | — | — |
| `finisheddate` | `DATE` | YES | — | — |
| `kuritype` | `CHAR(10)` | YES | — | — |
| `intrate` | `DECIMAL(5,2)` | YES | — | — |
| `colntype` | `CHAR(2)` | YES | — | — |
| `colnagent` | `CHAR(10)` | YES | — | — |
| `matdate` | `DATE` | YES | — | — |
| `wadate` | `DATE` | YES | — | — |
| `bdate` | `DATE` | YES | — | — |
| `custlinkac` | `VARCHAR(10)` | YES | — | — |
| `collnmaxamt` | `DECIMAL(10,2)` | YES | — | — |
| `collnminamt` | `DECIMAL(10,2)` | YES | — | — |
| `bankacno` | `VARCHAR(20)` | YES | — | — |
| `bankname` | `VARCHAR(60)` | YES | — | — |
| `bankifsc` | `VARCHAR(20)` | YES | — | — |
| `nomname` | `VARCHAR(30)` | YES | — | — |
| `nomaddr` | `VARCHAR(60)` | YES | — | — |
| `nomrelation` | `VARCHAR(10)` | YES | — | — |
| `showwgtdet` | `CHAR(1)` | YES | — | — |
| `opwgt` | `DECIMAL(10,3)` | YES | — | — |
| `opwgtb` | `DECIMAL(10,3)` | YES | — | — |
| `collnopbal` | `DECIMAL(10,2)` | YES | — | — |

**Primary key:** `code`

### `clientsgrp`

**Module:** Masters  
**Purpose:** Party group master.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/SmithWaSummaryController`, `Http/Controllers/CustomerReportsController`, `Http/Controllers/SupplierReportsController`, `Http/Controllers/SmithWaAnalysisController`, `Http/Controllers/SmithController`, `Http/Controllers/SmithListController`, `Http/Controllers/SmithAgeingReportController`, `Http/Controllers/KuriDetailsController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |

**Primary key:** `code`

### `clientsgs`

**Module:** Masters  
**Purpose:** Party gold-scheme linkage.  
**Rows in dump:** 164  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/SmithWaSummaryController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/StockSummaryRateWiseController`, `Http/Controllers/ExtraAmtReportController`, `Http/Controllers/GoldsmithTransactionsController`, `Http/Controllers/SmithWaAnalysisController`, `Http/Controllers/JewlRepEmailController`, `Http/Controllers/AcSummaryController`, `Http/Controllers/DepositorsIntPostController` … +10 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(8)` | NO | — | — |
| `opweight` | `DECIMAL(10,3)` | YES | `0` | — |
| `opweightb` | `DECIMAL(10,3)` | YES | `0` | — |
| `wastage` | `DECIMAL(6,3)` | YES | `0` | — |
| `mcrate` | `DECIMAL(6,2)` | YES | `0` | — |
| `ctype` | `CHAR(1)` | YES | — | — |
| `opwgtamt` | `DECIMAL(10,2)` | YES | — | — |
| `opwgtamtb` | `DECIMAL(10,2)` | YES | — | — |
| `acin24ct` | `SMALLINT` | YES | — | — |
| `deftouch` | `DECIMAL(5,2)` | YES | — | — |
| `convtouch` | `DECIMAL(5,2)` | YES | — | — |
| `email` | `VARCHAR(40)` | YES | — | — |
| `decround` | `SMALLINT` | YES | — | — |
| `roundup` | `DECIMAL(5,3)` | YES | — | — |
| `mcdecround` | `SMALLINT` | YES | — | — |
| `intamt` | `DECIMAL(10,2)` | YES | — | — |
| `intwgt` | `DECIMAL(8,3)` | YES | — | — |
| `silver` | `CHAR(1)` | YES | — | — |
| `stocktouch` | `DECIMAL(5,2)` | YES | — | — |
| `branch` | `CHAR(1)` | YES | — | — |

**Primary key:** `code`

### `clientspict`

**Module:** Masters  
**Purpose:** Party photo/image storage.  
**Rows in dump:** 0  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/AdministrationController`, `Http/Controllers/SmithController`, `Http/Controllers/PartyCodeMergeController`, `Http/Controllers/NativeCustomerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `pict` | `BLOB` | YES | — | — |
| `ptype` | `VARCHAR(10)` | YES | — | — |

**Primary key:** `code`

### `codehelp`

**Module:** System  
**Purpose:** Legacy code-help lookup used by the original desktop UI.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |

**Primary key:** `code`

### `collection`

**Module:** Chit/Kuri  
**Purpose:** Chit collection entries.  
**Rows in dump:** 181  
**Referenced by:** `Enums/Permission`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/CustomerReportsController`, `Http/Controllers/PdcCollectionController`, `Http/Controllers/RateDiffAdjustmentController`, `Http/Controllers/PassbookPrintController`, `Http/Controllers/JournalController`, `Http/Controllers/SupplierBillwisePaymentController`, `Http/Controllers/GroupwiseExpandedListController`, `Http/Controllers/AiInsightsController`, `Http/Controllers/ModelMasterController` … +7 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | NO | — | — |
| `billno` | `CHAR(10)` | YES | — | — |
| `tranamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `control` | `SMALLINT` | YES | — | — |
| `discount` | `DECIMAL(8,2)` | YES | — | — |
| `duedate` | `DATE` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `sno` | `INT` | YES | — | — |
| `islno` | `DECIMAL` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |
| `grate` | `DECIMAL(9,2)` | YES | — | — |
| `grate2` | `DECIMAL(9,2)` | YES | — | — |

### `comntable`

**Module:** Masters  
**Purpose:** Commission slab table.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `cat` | `CHAR(5)` | NO | — | — |
| `minsalewgt` | `DECIMAL(10,3)` | YES | — | — |
| `ratepergm` | `DECIMAL(8,2)` | YES | — | — |
| `perc` | `DECIMAL(5,2)` | YES | — | — |

**Primary key:** `cat`

### `copartylimit`

**Module:** Accounts  
**Purpose:** Party credit-limit configuration.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AccountMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `maxamt` | `DECIMAL(12,2)` | NO | — | — |
| `maxwgt` | `DECIMAL(10,3)` | YES | — | — |

**Primary key:** `code`

### `counter`

**Module:** Masters  
**Purpose:** Sales counter master.  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/OrderPendingRegisterController`, `Http/Controllers/CounterIssueController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/CountersController`, `Http/Controllers/ItemSubGroupController`, `Http/Controllers/DebitCreditNoteController`, `Http/Controllers/BarcodeStockListController`, `Http/Controllers/SalesBookReportController` … +24 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `VARCHAR(5)` | NO | — | — |
| `name` | `VARCHAR(15)` | NO | — | — |
| `startbillno` | `DECIMAL` | YES | — | — |

**Primary key:** `code`

### `cpoints`

**Module:** CRM  
**Purpose:** Customer loyalty point ledger.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `ccode` | `CHAR(10)` | YES | — | — |
| `ttype` | `VARCHAR(5)` | YES | — | — |
| `points` | `INT` | YES | — | — |
| `particulars` | `VARCHAR(10)` | YES | — | — |
| `sid` | `VARCHAR(10)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |

### `daybook`

**Module:** Accounts  
**Purpose:** Day book header — the central financial journal. Every posting writes here.  
**Rows in dump:** 27,357  
**Referenced by:** `Enums/Permission`, `Support/SecondaryDatabaseSync`, `Http/Controllers/NonTransactionalDaysReportController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/SmithWaSummaryController`, `Http/Controllers/OrderAdvanceAfterController` … +77 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `accode` | `CHAR(8)` | YES | — | — |
| `amount` | `DECIMAL(11,2)` | YES | `0` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `sno` | `SMALLINT` | YES | — | — |
| `opaccode` | `VARCHAR(10)` | YES | — | — |
| `note` | `VARCHAR(30)` | YES | — | — |

### `daybookpart`

**Module:** Accounts  
**Purpose:** Day book detail (double-entry legs: account, debit/credit, weight, discount).  
**Rows in dump:** 16,835  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/CustomerDataCheckController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/KuriFinishController` … +52 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `vchno` | `CHAR(10)` | YES | — | — |
| `particular` | `VARCHAR(100)` | YES | — | — |
| `staff` | `VARCHAR(10)` | YES | — | — |
| `chequedate` | `DATE` | YES | — | — |
| `chequeno` | `VARCHAR(15)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `duedate` | `DATE` | YES | — | — |
| `uid` | `VARCHAR(10)` | YES | — | — |
| `refno` | `VARCHAR(10)` | YES | — | — |
| `slno2` | `DECIMAL` | YES | — | — |
| `ttime` | `TIME` | YES | — | — |
| `rate` | `DECIMAL(9,2)` | YES | — | — |
| `taxperc` | `DECIMAL(5,2)` | YES | — | — |
| `taxamt` | `DECIMAL(10,2)` | YES | — | — |
| `interstate` | `CHAR(1)` | YES | — | — |
| `taxreverse` | `CHAR(1)` | YES | — | — |
| `ttype` | `VARCHAR(2)` | YES | — | — |
| `refslno` | `DECIMAL` | YES | — | — |

### `daybookratewgt`

**Module:** Accounts  
**Purpose:** Rate/weight annotations for day book rows (metal-value accounting).  
**Rows in dump:** 0  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/PaymentController`, `Http/Controllers/RateDiffAdjustmentController`, `Http/Controllers/JournalController`, `Http/Controllers/AmtWgtTransferController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/OrderSaleController`, `Http/Controllers/NativeCustomerController` … +2 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `rate` | `DECIMAL(8,2)` | NO | — | — |
| `mcp` | `DECIMAL(5,2)` | NO | — | — |
| `wgt` | `DECIMAL(9,3)` | NO | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |

**Primary key:** `slno`

### `daylock`

**Module:** System  
**Purpose:** Per-day lock flags preventing back-dated posting.  
**Rows in dump:** 9,190  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |

**Primary key:** `tdate`

### `delpart`

**Module:** Audit  
**Purpose:** Deletion / modification audit log (module, doc no, user, timestamp).  
**Rows in dump:** 2,232  
**Referenced by:** `Http/Controllers/OwnerAppApiController`, `Http/Controllers/OtherItemTransController`, `Http/Controllers/WgtRcptPmntController`, `Http/Controllers/StockSuspenseEntryController`, `Http/Controllers/Concerns/LogsDelpartAudit`, `Http/Controllers/PurityTestingController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillConfirmationController`, `Http/Controllers/PurchaseBillConfirmationController`, `Http/Controllers/OrderBillController`, `Http/Controllers/PaymentConfirmationController`, `Http/Controllers/ItemAdjustmentController` … +1 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `part` | `VARCHAR(60)` | YES | — | — |
| `control` | `TINYINT` | YES | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `slno` | `DECIMAL` | YES | — | — |
| `utype` | `CHAR(1)` | YES | — | — |
| `ttype` | `CHAR(2)` | YES | — | — |
| `updtdate` | `DATE` | YES | — | — |
| `updttime` | `TIME` | YES | — | — |
| `uid` | `CHAR(10)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |

### `denom_master`

**Module:** Accounts  
**Purpose:** Currency denomination master.  
**Rows in dump:** 0  
**Referenced by:** `Models/DenominationMaster`, `Http/Controllers/DenominationEntryController`, `Http/Controllers/DenominationMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `VARCHAR(10)` | NO | — | — |
| `name` | `VARCHAR(20)` | NO | — | — |
| `cvalue` | `DECIMAL(8,2)` | YES | — | — |

**Primary key:** `code`

### `denom_trans`

**Module:** Accounts  
**Purpose:** Denomination-wise cash count entries.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/DenominationEntryController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `denom_code` | `VARCHAR(10)` | NO | — | — |
| `nos` | `INT` | NO | — | — |
| `totalvalue` | `DECIMAL(13,2)` | NO | — | — |

**Primary key:** `tdate`, `denom_code`

### `fashion`

**Module:** Masters  
**Purpose:** Fashion/design lookup.  
**Rows in dump:** 2  
**Referenced by:** `Enums/Permission`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `itemcode` | `VARCHAR(10)` | YES | — | — |
| `slno` | `INT` | NO | — | auto_increment |
| `pfile` | `VARCHAR(40)` | YES | — | — |

**Primary key:** `slno`

### `followups`

**Module:** CRM  
**Purpose:** Customer follow-up notes.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `ttime` | `TIME` | NO | — | — |
| `sman` | `VARCHAR(10)` | NO | — | — |
| `party` | `VARCHAR(10)` | NO | — | — |
| `note` | `VARCHAR(500)` | NO | — | — |

### `generald`

**Module:** System  
**Purpose:** General settings detail rows.  
**Rows in dump:** 23  
**Referenced by:** `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/NativeDashboardController`, `Http/Controllers/RateDiffAdjustmentController`, `Http/Controllers/RepairReturnController`, `Http/Controllers/WgtRcptPmntController`, `Http/Controllers/SupplierBillwisePaymentController`, `Http/Controllers/AvgRateProfitController`, `Http/Controllers/RateController` … +15 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `cvalue` | `DECIMAL(10,3)` | NO | — | — |

**Primary key:** `code`

### `generali`

**Module:** System  
**Purpose:** General settings — integer/numeric values.  
**Rows in dump:** 67  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/CustomerOpBillsController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/KuriFinishController`, `Http/Controllers/CountersController` … +41 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `cvalue` | `DECIMAL` | NO | `0` | — |

**Primary key:** `code`

### `generals`

**Module:** System  
**Purpose:** General settings — string values. Primary application configuration store (shop name, GSTIN, print flags, rounding rules).  
**Rows in dump:** 57  
**Referenced by:** `Support/DatabaseBackupManager`, `Support/SecondaryDatabaseSync`, `Services/WhatsAppService`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/AccountMasterController`, `Http/Controllers/OrderBlockController` … +35 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `cvalue` | `VARCHAR(60)` | YES | — | — |

**Primary key:** `code`

### `gensys`

**Module:** System  
**Purpose:** Legacy system-generated settings.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `name` | `VARCHAR(30)` | YES | — | — |
| `nameh` | `VARCHAR(20)` | YES | — | — |
| `namec` | `VARCHAR(20)` | YES | — | — |
| `nameb` | `VARCHAR(20)` | YES | — | — |
| `comp` | `CHAR(1)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `tdate2` | `DATE` | YES | — | — |

### `gifttable`

**Module:** CRM  
**Purpose:** Gift scheme slab table.  
**Rows in dump:** 0  
**Referenced by:** `Models/GiftTable`, `Http/Controllers/GiftTableController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `points` | `INT` | NO | — | auto_increment |
| `particulars` | `VARCHAR(60)` | YES | — | — |

**Primary key:** `points`

### `incharge`

**Module:** Masters  
**Purpose:** Counter in-charge / supervisor master.  
**Rows in dump:** 1  
**Referenced by:** `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/PdcCollectionController`, `Http/Controllers/RateDiffAdjustmentController`, `Http/Controllers/JournalController`, `Http/Controllers/SalesBookReportController`, `Http/Controllers/StaffReportsController`, `Http/Controllers/NetSalesReportController`, `Http/Controllers/AmtWgtTransferController`, `Http/Controllers/JewlleryBookController`, `Http/Controllers/PurchaseBookController`, `Http/Controllers/SalesRegisterController` … +9 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(5)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |

**Primary key:** `code`

### `itemadj`

**Module:** Inventory  
**Purpose:** Stock adjustment entries.  
**Rows in dump:** 544  
**Referenced by:** `Models/StockType`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/BarcodeStockListController`, `Http/Controllers/WgtRcptPmntController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/StockSuspenseEntryController`, `Http/Controllers/AdministrationController`, `Http/Controllers/BarcodeHistoryController`, `Http/Controllers/ItemAdjustmentController` … +2 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `ttime` | `TIME` | YES | — | — |
| `fromcode` | `CHAR(8)` | NO | — | — |
| `fromqty` | `INT` | YES | `0` | — |
| `fromwgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `fromcost` | `DECIMAL(7,2)` | YES | `0` | — |
| `tocode` | `CHAR(8)` | NO | — | — |
| `toqty` | `INT` | YES | `0` | — |
| `towgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `tocost` | `DECIMAL(7,2)` | YES | `0` | — |
| `particular` | `VARCHAR(30)` | YES | — | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `slno` | `DECIMAL` | YES | — | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `fromstwgt` | `DECIMAL(8,3)` | YES | — | — |
| `tostwgt` | `DECIMAL(8,3)` | YES | — | — |
| `al` | `CHAR(1)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `fromstktype` | `CHAR(5)` | YES | — | — |
| `tostktype` | `CHAR(5)` | YES | — | — |
| `ichange` | `SMALLINT` | YES | — | — |
| `fromstamt` | `DECIMAL(9,2)` | YES | — | — |
| `tostamt` | `DECIMAL(9,2)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `fromstktouch` | `DECIMAL(5,2)` | YES | — | — |
| `tostktouch` | `DECIMAL(5,2)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `tobcode` | `DECIMAL` | YES | — | — |
| `tbcode` | `VARCHAR(15)` | YES | — | — |
| `refno` | `VARCHAR(10)` | YES | — | — |

### `itemadjverify`

**Module:** Inventory  
**Purpose:** Stock adjustment verification rows.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/ItemReportsController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `sno` | `INT` | NO | — | auto_increment |
| `code` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `addqty` | `INT` | YES | — | — |
| `addwgt` | `DECIMAL(10,3)` | YES | — | — |
| `addnetwgt` | `DECIMAL(10,3)` | YES | — | — |
| `lessqty` | `INT` | YES | — | — |
| `lesswgt` | `DECIMAL(10,3)` | YES | — | — |
| `lessnetwgt` | `DECIMAL(10,3)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |

**Primary key:** `sno`

### `itemgrp`

**Module:** Masters  
**Purpose:** Item group master.  
**Rows in dump:** 12  
**Referenced by:** `Http/Controllers/StockController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/StockVerificationController`, `Http/Controllers/SalesRegisterController`, `Http/Controllers/SalesBillController`, `Http/Controllers/ItemGroupController`, `Http/Controllers/ItemAdjustmentController`, `Http/Controllers/ItemMasterController`, `Http/Controllers/BarcodeProfitReportController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `mname` | `VARCHAR(30)` | NO | — | — |
| `itype` | `CHAR(1)` | NO | — | — |
| `orn` | `CHAR(1)` | NO | — | — |
| `pos` | `INT` | YES | — | — |
| `showinstkrep` | `CHAR(1)` | YES | — | — |

### `items`

**Module:** Masters  
**Purpose:** Item master — code, group, purity, HSN, wastage, MC, tax.  
**Rows in dump:** 99  
**Referenced by:** `Enums/Permission`, `Models/UserAccess`, `Models/Item`, `Support/LegacyEInvoiceJsonService`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/OrderSendMailController`, `Http/Controllers/YearEndAccountCloseController` … +111 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(8)` | NO | — | — |
| `name` | `VARCHAR(20)` | YES | — | — |
| `regionalname` | `VARCHAR(20)` | YES | — | — |
| `itype` | `CHAR(1)` | YES | — | — |
| `reserve` | `CHAR(1)` | YES | — | — |
| `ornament` | `CHAR(1)` | YES | — | — |
| `display` | `CHAR(1)` | YES | — | — |
| `wastage` | `DECIMAL(6,3)` | YES | `0` | — |
| `mcharge` | `DECIMAL(6,2)` | YES | `0` | — |
| `opqty` | `INT` | YES | `0` | — |
| `opweight` | `DECIMAL(10,3)` | YES | `0` | — |
| `opstonewgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `opcost` | `DECIMAL(8,2)` | YES | `0` | — |
| `opqtyb` | `INT` | YES | `0` | — |
| `opweightb` | `DECIMAL(10,3)` | YES | `0` | — |
| `opstonewgtb` | `DECIMAL(8,3)` | YES | `0` | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(10,3)` | YES | `0` | — |
| `stonewgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `cost` | `DECIMAL(8,2)` | YES | `0` | — |
| `qtyb` | `INT` | YES | `0` | — |
| `weightb` | `DECIMAL(10,3)` | YES | `0` | — |
| `stonewgtb` | `DECIMAL(8,3)` | YES | `0` | — |
| `rollower` | `DECIMAL(10,3)` | YES | — | — |
| `rolupper` | `DECIMAL(10,3)` | YES | — | — |
| `vaperc` | `DECIMAL(5,2)` | YES | — | — |
| `grpcode` | `CHAR(10)` | YES | — | — |
| `patcfrgt` | `DECIMAL(8,2)` | YES | — | — |
| `psecfrgt` | `DECIMAL(8,2)` | YES | — | — |
| `defqty` | `INT` | YES | — | — |
| `stkinnos` | `CHAR(1)` | YES | — | — |
| `code2` | `CHAR(10)` | YES | — | — |
| `touch` | `DECIMAL(6,2)` | YES | — | — |
| `disabled` | `SMALLINT` | YES | — | — |
| `qtype` | `CHAR(10)` | YES | — | — |
| `vatcode` | `VARCHAR(10)` | YES | — | — |
| `shedule` | `VARCHAR(10)` | YES | — | — |
| `defstktype` | `CHAR(5)` | YES | — | — |
| `defquality` | `CHAR(10)` | YES | — | — |
| `defsmith` | `CHAR(10)` | YES | — | — |
| `footer_e` | `VARCHAR(40)` | YES | — | — |
| `footer_m` | `VARCHAR(40)` | YES | — | — |
| `stonemarg` | `DECIMAL(5,2)` | YES | — | — |
| `opstoneamt` | `DECIMAL(10,2)` | YES | — | — |
| `opstoneamtb` | `DECIMAL(10,2)` | YES | — | — |
| `showinstkrep` | `CHAR(1)` | YES | — | — |
| `vaperqty` | `DECIMAL(10,2)` | YES | — | — |
| `rate` | `DECIMAL(9,2)` | YES | — | — |
| `smithmc` | `DECIMAL(9,2)` | YES | — | — |
| `jewlmc` | `DECIMAL(9,2)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `dmdplt` | `CHAR(1)` | YES | — | — |
| `opdmdwgt` | `DECIMAL(9,3)` | YES | — | — |
| `crate` | `DECIMAL(9,2)` | YES | — | — |
| `billtype` | `VARCHAR(10)` | YES | — | — |
| `nodisc` | `CHAR(1)` | YES | — | — |
| `stickerwgt` | `DECIMAL(5,3)` | YES | — | — |
| `stonemust` | `CHAR(1)` | YES | — | — |
| `cessinternal` | `CHAR(1)` | YES | — | — |
| `taxable` | `CHAR(1)` | YES | — | — |
| `printvaamt` | `CHAR(1)` | YES | — | — |
| `subgrpcode` | `CHAR(10)` | YES | — | — |
| `jewltouch` | `DECIMAL(6,2)` | YES | — | — |
| `wsrate` | `DECIMAL(9,2)` | YES | — | — |
| `rollowerqty` | `INT` | YES | — | — |
| `rolupperqty` | `INT` | YES | — | — |
| `clstock` | `DECIMAL(10,3)` | YES | — | — |
| `clqty` | `DECIMAL` | YES | — | — |
| `clstone` | `DECIMAL(10,3)` | YES | — | — |
| `taxinternal` | `CHAR(1)` | YES | — | — |
| `bccompulsory` | `CHAR(1)` | YES | — | — |
| `prate` | `DECIMAL(10,2)` | YES | — | — |
| `saccode` | `VARCHAR(10)` | YES | — | — |
| `minvap` | `DECIMAL` | YES | — | — |
| `vaoffer` | `CHAR(1)` | YES | — | — |

**Primary key:** `code`

### `itemsothers`

**Module:** Masters  
**Purpose:** Other (non-metal) item master.  
**Rows in dump:** 1  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OtherItemReportController`, `Http/Controllers/OtherItemTransController`, `Http/Controllers/OtherItemsController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `opstock` | `INT` | YES | — | — |
| `stock` | `INT` | YES | — | — |
| `srate` | `DECIMAL(10,2)` | YES | — | — |
| `prate` | `DECIMAL(10,2)` | YES | — | — |
| `cost` | `DECIMAL(10,2)` | YES | — | — |
| `opcost` | `DECIMAL(10,2)` | YES | — | — |
| `grp` | `CHAR(10)` | YES | — | — |
| `keepstk` | `SMALLINT` | YES | — | — |

**Primary key:** `code`

### `itemsqtype`

**Module:** Masters  
**Purpose:** Item quality/purity type master.  
**Rows in dump:** 4  
**Referenced by:** `Http/Controllers/SalesBillController`, `Http/Controllers/ItemTempController`, `Http/Controllers/ItemPurityTypeController`, `Http/Controllers/ItemMasterController`, `Http/Controllers/BarcodeEntryController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `VARCHAR(10)` | NO | — | — |
| `touch` | `DECIMAL(8,3)` | YES | — | — |
| `rate` | `DECIMAL(10,3)` | YES | — | — |
| `convrate` | `DECIMAL(10,4)` | YES | — | — |

**Primary key:** `code`

### `itemsstk`

**Module:** Inventory  
**Purpose:** Item stock balances (qty + weight per item/purity/counter).  
**Rows in dump:** 0  
**Referenced by:** `Models/StockType`, `Models/ItemStock`, `Support/SecondaryDatabaseSync`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/StockController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/IntegrityCheckController`, `Http/Controllers/RepairReceiptMemoPartyController`, `Http/Controllers/RepairReturnController` … +17 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `stktype` | `CHAR(5)` | NO | — | — |
| `opqty` | `INT` | YES | — | — |
| `opweight` | `DECIMAL(10,3)` | YES | — | — |
| `opstonewgt` | `DECIMAL(8,3)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `stonewgt` | `DECIMAL(8,3)` | YES | — | — |
| `opqtyb` | `INT` | YES | — | — |
| `opweightb` | `DECIMAL(10,3)` | YES | — | — |
| `opstonewgtb` | `DECIMAL(8,3)` | YES | — | — |
| `qtyb` | `INT` | YES | — | — |
| `weightb` | `DECIMAL(10,3)` | YES | — | — |
| `stonewgtb` | `DECIMAL(8,3)` | YES | — | — |
| `opstoneamt` | `DECIMAL(10,2)` | YES | — | — |
| `opstoneamtb` | `DECIMAL(10,2)` | YES | — | — |
| `opdmdwgt` | `DECIMAL(9,3)` | YES | — | — |

**Primary key:** `code`, `stktype`

### `itemstmp`

**Module:** Masters  
**Purpose:** Temporary/staging item rows before promotion to `items`.  
**Rows in dump:** 14  
**Referenced by:** `Http/Controllers/ItemTempController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `mname` | `VARCHAR(30)` | NO | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |

**Primary key:** `code`, `name`

### `itemsubgrp`

**Module:** Masters  
**Purpose:** Item sub-group master.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StockController`, `Http/Controllers/ItemSubGroupController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/StockVerificationController`, `Http/Controllers/SalesRegisterController`, `Http/Controllers/BarcodeMultiEntryController`, `Http/Controllers/ItemMasterController`, `Http/Controllers/BarcodeEntryController`, `Http/Controllers/BarcodeProfitReportController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |

**Primary key:** `code`

### `kuricolln`

**Module:** Chit/Kuri  
**Purpose:** Chit scheme collection ledger.  
**Rows in dump:** 25,312  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/KuriFinishController`, `Http/Controllers/PassbookPrintController`, `Http/Controllers/JournalController`, `Http/Controllers/AdministrationController`, `Http/Controllers/KuriIntPostController`, `Http/Controllers/SalesBillController`, `Http/Controllers/KuriDetailsController`, `Http/Controllers/PartyCodeMergeController`, `Http/Controllers/KuriCollectionController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `sno` | `INT` | YES | — | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `agent` | `CHAR(10)` | YES | — | — |
| `rcptno` | `VARCHAR(10)` | YES | — | — |
| `closed` | `CHAR(1)` | YES | — | — |
| `wgt` | `DECIMAL(10,3)` | YES | — | — |
| `docno` | `VARCHAR(10)` | YES | — | — |
| `note` | `VARCHAR(60)` | YES | — | — |

### `kurifinishdet`

**Module:** Chit/Kuri  
**Purpose:** Chit maturity/finish detail.  
**Rows in dump:** 5  
**Referenced by:** `Http/Controllers/KuriFinishController`, `Http/Controllers/JournalController`, `Http/Controllers/AdministrationController`, `Http/Controllers/PartyCodeMergeController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `ftype` | `CHAR(1)` | YES | — | — |
| `bonus` | `DECIMAL(8,2)` | YES | — | — |
| `allocamt` | `DECIMAL(9,2)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `netgwgt` | `DECIMAL(10,3)` | YES | — | — |
| `avgrate` | `DECIMAL(9,3)` | YES | — | — |

### `kuriint`

**Module:** Chit/Kuri  
**Purpose:** Chit interest posting.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`, `Http/Controllers/KuriIntPostController`, `Http/Controllers/PartyCodeMergeController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | NO | — | — |
| `code` | `CHAR(10)` | NO | — | — |
| `amount` | `DECIMAL(9,2)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |

### `kuritype`

**Module:** Chit/Kuri  
**Purpose:** Chit scheme type master.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/KuriFinishController`, `Http/Controllers/PassbookPrintController`, `Http/Controllers/KuriTypeMasterController`, `Http/Controllers/KuriDetailsController`, `Http/Controllers/NativeCustomerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(40)` | YES | — | — |
| `instnos` | `SMALLINT` | YES | — | — |
| `instamt` | `DECIMAL(8,2)` | YES | — | — |
| `totamt` | `DECIMAL(10,2)` | YES | — | — |
| `bonus` | `DECIMAL(8,2)` | YES | — | — |
| `colntype` | `CHAR(2)` | YES | — | — |
| `prefix` | `VARCHAR(6)` | YES | — | — |
| `lastno` | `DECIMAL` | YES | — | — |
| `collnlimit` | `DECIMAL(10,2)` | YES | — | — |
| `collnmin` | `DECIMAL(10,2)` | YES | — | — |
| `comnrate` | `DECIMAL(8,2)` | YES | — | — |

**Primary key:** `code`

### `loan`

**Module:** Gold Loan  
**Purpose:** Gold loan header.  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`, `Http/Controllers/SalesBookReportController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/OrderSaleController`, `Http/Controllers/PartyCodeMergeController`, `Http/Controllers/SalesReturnController`, `Http/Controllers/GoldLoanController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `billno` | `VARCHAR(10)` | YES | — | — |
| `ccode` | `CHAR(10)` | YES | — | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `loanamt` | `DECIMAL(10,2)` | YES | — | — |
| `advance` | `DECIMAL(10,2)` | YES | — | — |
| `instnos` | `SMALLINT` | YES | — | — |
| `instamt` | `DECIMAL(10,2)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `collntype` | `VARCHAR(10)` | YES | — | — |
| `collnstart` | `DATE` | YES | — | — |
| `closed` | `CHAR(1)` | YES | — | — |
| `clslno` | `DECIMAL` | YES | — | — |
| `refno` | `VARCHAR(10)` | YES | — | — |
| `disc` | `DECIMAL(8,2)` | YES | — | — |
| `cname` | `VARCHAR(60)` | YES | — | — |
| `interestamt` | `DECIMAL(10,2)` | YES | — | — |
| `totalamt` | `DECIMAL(10,2)` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |
| `paidnow` | `DECIMAL(10,2)` | YES | — | — |
| `staff` | `VARCHAR(10)` | YES | — | — |
| `loantype` | `VARCHAR(2)` | YES | — | — |
| `validity` | `DATE` | YES | — | — |

**Primary key:** `slno`

### `loan_dates`

**Module:** Gold Loan  
**Purpose:** Gold loan interest/date schedule.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `collndate` | `DATE` | YES | — | — |
| `collnamt` | `DECIMAL(9,2)` | YES | — | — |
| `chqno` | `VARCHAR(20)` | YES | — | — |
| `chqdate` | `DATE` | YES | — | — |

### `loan_items`

**Module:** Gold Loan  
**Purpose:** Pledged item detail per loan.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`, `Http/Controllers/GoldLoanController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `item` | `CHAR(10)` | NO | — | — |
| `qty` | `SMALLINT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `stwgt` | `DECIMAL(8,3)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `rate` | `DECIMAL(9,3)` | YES | — | — |
| `mcharge` | `DECIMAL(9,2)` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `purity` | `VARCHAR(10)` | YES | — | — |

### `loancolln`

**Module:** Gold Loan  
**Purpose:** Loan repayment collection.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`, `Http/Controllers/PartyCodeMergeController`, `Http/Controllers/GoldLoanController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `docno` | `CHAR(10)` | NO | — | — |
| `loanno` | `CHAR(10)` | YES | — | — |
| `ccode` | `CHAR(10)` | YES | — | — |
| `ramt` | `DECIMAL(9,2)` | YES | — | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `advadj` | `DECIMAL(9,2)` | YES | — | — |
| `note` | `VARCHAR(15)` | YES | — | — |
| `closed` | `CHAR(1)` | YES | — | — |
| `refno` | `VARCHAR(10)` | YES | — | — |
| `intforamt` | `DECIMAL(9,2)` | YES | — | — |
| `intdays` | `SMALLINT` | YES | — | — |
| `intrate` | `DECIMAL(5,2)` | YES | — | — |
| `intamt` | `DECIMAL(9,2)` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |

**Primary key:** `slno`

### `mctable`

**Module:** Masters  
**Purpose:** Making-charge slab table (item/purity/weight-range → MC).  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`, `Models/MCTable`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/ItemPurityTypeController`, `Http/Controllers/MCTableController`, `Http/Controllers/ItemMasterController`, `Http/Controllers/DiamondPurchaseBillController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `weight1` | `DECIMAL(9,3)` | YES | — | — |
| `weight2` | `DECIMAL(9,3)` | YES | — | — |
| `mc` | `DECIMAL(9,2)` | YES | — | — |
| `mcpergm` | `DECIMAL(9,2)` | YES | — | — |
| `mcperqty` | `DECIMAL(9,2)` | YES | — | — |
| `vaperc` | `DECIMAL(5,2)` | YES | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |

### `messagetable`

**Module:** Integrations  
**Purpose:** Legacy SMS/message template table.  
**Rows in dump:** 12  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `VARCHAR(20)` | NO | — | — |
| `msgtext` | `VARCHAR(500)` | NO | — | — |
| `mobno` | `VARCHAR(30)` | NO | — | — |

**Primary key:** `code`

### `modelm`

**Module:** Masters  
**Purpose:** Model master header.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/StockSuspenseEntryController`, `Http/Controllers/ItemReportsController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `pcode` | `CHAR(10)` | YES | — | — |
| `pname` | `VARCHAR(30)` | YES | — | — |
| `icode` | `CHAR(10)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `qty` | `SMALLINT` | YES | — | — |
| `weight` | `DECIMAL(9,3)` | YES | — | — |
| `stwgt` | `DECIMAL(8,3)` | YES | — | — |
| `ir` | `CHAR(1)` | YES | — | — |
| `pend` | `CHAR(1)` | YES | — | — |
| `islno` | `DECIMAL` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `stktype` | `CHAR(10)` | YES | — | — |
| `note` | `VARCHAR(30)` | YES | — | — |
| `gr` | `CHAR(1)` | YES | — | — |

**Primary key:** `slno`

### `models`

**Module:** Masters  
**Purpose:** Item model master.  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`, `Models/SalesBill`, `Models/PartyMCTable`, `Models/UserM`, `Models/DenominationMaster`, `Models/PointCardTable`, `Models/ProductModel`, `Models/User`, `Models/StockType`, `Models/UserAccess`, `Models/Item`, `Models/ItemStock` … +21 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `mtype` | `CHAR(1)` | NO | — | — |
| `name` | `VARCHAR(15)` | NO | — | — |

**Primary key:** `mtype`, `name`

### `nationality`

**Module:** Masters  
**Purpose:** Nationality lookup.  
**Rows in dump:** 7  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `name` | `VARCHAR(20)` | NO | — | — |

**Primary key:** `name`

### `oglist`

**Module:** Orders  
**Purpose:** Order goldsmith issue list.  
**Rows in dump:** 0  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/SalesBillConfirmationController`, `Http/Controllers/PurchaseBillConfirmationController`, `Http/Controllers/OrderBillController`, `Http/Controllers/NativeCustomerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `batch` | `VARCHAR(10)` | NO | — | — |
| `weight` | `DECIMAL(8,3)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `lesswgt` | `DECIMAL(6,3)` | YES | — | — |
| `amount` | `DECIMAL(9,2)` | YES | — | — |
| `issuedwgt` | `DECIMAL(8,3)` | YES | — | — |
| `pend` | `CHAR(1)` | YES | — | — |
| `docno` | `VARCHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `code` | `VARCHAR(10)` | YES | — | — |

### `oitemtrand`

**Module:** Other Items  
**Purpose:** Other-item transaction detail.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OtherItemReportController`, `Http/Controllers/OtherItemTransController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(20)` | YES | — | — |
| `rate` | `DECIMAL(9,2)` | YES | — | — |
| `qty` | `DECIMAL` | YES | — | — |
| `amount` | `DECIMAL(9,2)` | YES | — | — |
| `cost` | `DECIMAL(9,2)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |

### `oitemtranm`

**Module:** Other Items  
**Purpose:** Other-item transaction header.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OtherItemReportController`, `Http/Controllers/OtherItemTransController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `docno` | `CHAR(10)` | NO | — | — |
| `pcode` | `CHAR(10)` | NO | — | — |
| `pname` | `VARCHAR(30)` | NO | — | — |
| `smcode` | `CHAR(10)` | NO | — | — |
| `billamt` | `DECIMAL(10,2)` | NO | — | — |
| `addamt` | `DECIMAL(8,2)` | NO | — | — |
| `lessamt` | `DECIMAL(8,2)` | NO | — | — |
| `ramt` | `DECIMAL(10,2)` | NO | — | — |
| `control` | `SMALLINT` | NO | — | — |
| `sp` | `CHAR(1)` | NO | — | — |
| `tr` | `CHAR(1)` | NO | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |

**Primary key:** `slno`

### `onerec`

**Module:** System  
**Purpose:** Single-row legacy control record.  
**Rows in dump:** 1  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `field` | `CHAR(1)` | NO | — | — |

### `orderd`

**Module:** Orders  
**Purpose:** Order detail lines.  
**Rows in dump:** 723  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/OrderSendMailController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderEnquiryController`, `Http/Controllers/OrderPendingRegisterController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/OrderEntryReportController`, `Http/Controllers/AiInsightsController`, `Http/Controllers/OrderPendingDetailsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/OrderBillController`, `Http/Controllers/OrderProcessController` … +6 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(8,3)` | YES | `0` | — |
| `wastage` | `DECIMAL(7,3)` | YES | `0` | — |
| `mcharge` | `DECIMAL(8,2)` | YES | `0` | — |
| `stonewgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `stoneprice` | `DECIMAL(8,2)` | YES | `0` | — |
| `amount` | `DECIMAL(10,2)` | YES | `0` | — |
| `cost` | `DECIMAL(8,2)` | YES | `0` | — |
| `part` | `VARCHAR(150)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |
| `smith` | `CHAR(10)` | YES | — | — |
| `stage` | `SMALLINT` | YES | — | — |
| `smithddate` | `DATE` | YES | — | — |

### `orderdga`

**Module:** Orders  
**Purpose:** Order detail — gold/advance allocation.  
**Rows in dump:** 0  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderEnquiryController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/OrderEntryReportController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/OrderReturnsController`, `Http/Controllers/OrderPendingDetailsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/OrderBillController` … +3 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(10,3)` | YES | `0` | — |
| `cost` | `DECIMAL(8,2)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `stonewgt` | `DECIMAL(8,3)` | YES | — | — |
| `lessperc` | `DECIMAL(5,2)` | YES | — | — |
| `lesswgt` | `DECIMAL(6,3)` | YES | — | — |
| `iqtype` | `CHAR(10)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |

### `orderdmodel`

**Module:** Orders  
**Purpose:** Order detail model references.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/OrderSampleStockController`, `Http/Controllers/AdministrationController`, `Http/Controllers/OrderBillController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(9,3)` | YES | — | — |
| `part` | `VARCHAR(30)` | YES | — | — |

### `orderm`

**Module:** Orders  
**Purpose:** Order header (booking, advance, delivery date, status).  
**Rows in dump:** 755  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/OrderSendMailController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderEnquiryController`, `Http/Controllers/OrderPendingRegisterController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/ReceiptPaymentReportController` … +60 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `ordno` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | NO | `CURRENT_DATE` | — |
| `custcode` | `CHAR(8)` | YES | — | — |
| `custname` | `VARCHAR(30)` | YES | — | — |
| `duedate` | `DATE` | YES | — | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `billamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `eamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `advance` | `DECIMAL(10,2)` | YES | `0` | — |
| `status` | `SMALLINT` | YES | `1` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `salebill` | `VARCHAR(10)` | YES | — | — |
| `smcode` | `CHAR(8)` | YES | — | — |
| `gadvance` | `DECIMAL(8,3)` | YES | `0` | — |
| `sretamt` | `DECIMAL(10,2)` | YES | — | — |
| `ichadv` | `SMALLINT` | YES | — | — |
| `iexadv` | `SMALLINT` | YES | — | — |
| `isradv` | `SMALLINT` | YES | — | — |
| `ob` | `DECIMAL(10,2)` | YES | — | — |
| `addr` | `VARCHAR(60)` | YES | — | — |
| `refund` | `DECIMAL(9,2)` | YES | — | — |
| `closed` | `SMALLINT` | YES | — | — |
| `jewlcode` | `CHAR(10)` | YES | — | — |
| `duedate_org` | `DATE` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `phone` | `VARCHAR(20)` | YES | — | — |
| `tax` | `DECIMAL(8,2)` | YES | — | — |
| `note` | `VARCHAR(40)` | YES | — | — |
| `amttowgt` | `CHAR(1)` | YES | — | — |
| `blocked` | `VARCHAR(1)` | YES | — | — |
| `counter` | `VARCHAR(10)` | YES | — | — |
| `taxable` | `CHAR(1)` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |
| `bcharge` | `DECIMAL(8,2)` | YES | — | — |
| `addbcharge` | `CHAR(1)` | YES | — | — |
| `ccamt` | `DECIMAL(10,2)` | YES | — | — |
| `chqno` | `VARCHAR(20)` | YES | — | — |
| `chqdate` | `DATE` | YES | — | — |
| `chqamt` | `DECIMAL(12,2)` | YES | — | — |
| `chqbank` | `VARCHAR(10)` | YES | — | — |
| `chqpdc` | `CHAR(1)` | YES | — | — |
| `cocode` | `VARCHAR(10)` | YES | — | — |
| `cadvslno` | `DECIMAL` | YES | — | — |
| `badvslno` | `DECIMAL` | YES | — | — |
| `pan` | `VARCHAR(20)` | YES | — | — |
| `ppno` | `VARCHAR(15)` | YES | — | — |
| `nationality` | `VARCHAR(20)` | YES | — | — |
| `dob` | `DATE` | YES | — | — |
| `resident` | `VARCHAR(2)` | YES | — | — |
| `tin` | `VARCHAR(15)` | YES | — | — |
| `sdate` | `DATE` | YES | — | — |
| `rate18` | `DECIMAL(8,2)` | YES | — | — |

**Primary key:** `slno`

### `otptrack`

**Module:** System  
**Purpose:** OTP issue/verification tracking.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `ttime` | `TIME` | NO | — | — |
| `reqtype` | `VARCHAR(30)` | NO | — | — |
| `status` | `VARCHAR(10)` | NO | — | — |
| `uid` | `VARCHAR(10)` | NO | — | — |
| `note` | `VARCHAR(60)` | YES | — | — |

### `pcard`

**Module:** CRM  
**Purpose:** Point card issue register.  
**Rows in dump:** 0  
**Referenced by:** `Models/PointCardTable`, `Http/Controllers/CustomerPopupController`, `Http/Controllers/PointCardController`, `Http/Controllers/NativeCustomerController`, `Http/Controllers/PointCardPointsReportController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `vadisc` | `DECIMAL(5,2)` | YES | — | — |
| `totdisc` | `DECIMAL(5,2)` | YES | — | — |

**Primary key:** `code`

### `pcardtable`

**Module:** CRM  
**Purpose:** Point card slab table.  
**Rows in dump:** 0  
**Referenced by:** `Models/PointCardTable`, `Http/Controllers/PointCardController`, `Http/Controllers/PointCardPointsReportController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `pcard` | `VARCHAR(10)` | NO | — | — |
| `isubgrp` | `VARCHAR(10)` | NO | — | — |
| `pointbasedon` | `VARCHAR(10)` | YES | — | — |
| `valuefor1point` | `DECIMAL(8,2)` | YES | — | — |
| `valueperpoint` | `DECIMAL(8,2)` | YES | — | — |
| `minsalesamt` | `DECIMAL(10,2)` | YES | — | — |
| `rounddown` | `DECIMAL(8,3)` | YES | — | — |

**Primary key:** `pcard`, `isubgrp`

### `pdclist`

**Module:** Accounts  
**Purpose:** Post-dated cheque register.  
**Rows in dump:** 1  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/PaymentController`, `Http/Controllers/PdcReportController`, `Http/Controllers/AccountEditEntryController`, `Http/Controllers/PdcCollectionController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/SalesBillConfirmationController`, `Http/Controllers/PurchaseBillConfirmationController`, `Http/Controllers/OrderBillController` … +4 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `bank` | `CHAR(10)` | YES | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `chqno` | `VARCHAR(15)` | YES | — | — |
| `chqdate` | `DATE` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `particulars` | `VARCHAR(30)` | YES | — | — |
| `rp` | `CHAR(1)` | YES | — | — |
| `pend` | `CHAR(1)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `colndate` | `DATE` | YES | — | — |
| `bankexp` | `DECIMAL(9,2)` | YES | — | — |
| `scharge` | `DECIMAL(9,2)` | YES | — | — |
| `slno2` | `DECIMAL` | YES | — | — |
| `bounced` | `CHAR(1)` | YES | — | — |

**Primary key:** `docno`

### `phonebook`

**Module:** CRM  
**Purpose:** Legacy standalone phone book (superseded by `clients`).  
**Rows in dump:** 3,406  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `no` | `VARCHAR(5)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `resaddress` | `VARCHAR(60)` | YES | — | — |
| `resphone` | `VARCHAR(30)` | YES | — | — |
| `offaddress` | `VARCHAR(60)` | YES | — | — |
| `offphone` | `VARCHAR(30)` | YES | — | — |
| `mobile` | `VARCHAR(20)` | YES | — | — |
| `email` | `VARCHAR(30)` | YES | — | — |
| `ptype` | `VARCHAR(10)` | YES | — | — |
| `grp` | `VARCHAR(10)` | YES | — | — |

### `phoneptype`

**Module:** CRM  
**Purpose:** Legacy phone-book party type lookup.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |

**Primary key:** `code`

### `pmctable`

**Module:** Masters  
**Purpose:** Party-specific making-charge table.  
**Rows in dump:** 0  
**Referenced by:** `Models/PartyMCTable`, `Models/ProductModel`, `Http/Controllers/AdministrationController`, `Http/Controllers/PartyMCTableController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `pcode` | `CHAR(10)` | NO | — | — |
| `icode` | `CHAR(10)` | NO | — | — |
| `model` | `VARCHAR(15)` | NO | — | — |
| `submodel` | `VARCHAR(15)` | NO | — | — |
| `wastage` | `DECIMAL(5,2)` | YES | — | — |
| `mc` | `DECIMAL(5,2)` | YES | — | — |
| `mcperc` | `DECIMAL(5,2)` | YES | — | — |
| `mcperqty` | `DECIMAL(5,2)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `formula` | `VARCHAR(15)` | YES | — | — |

**Primary key:** `pcode`, `icode`, `model`, `submodel`

### `possys`

**Module:** System  
**Purpose:** Legacy POS system flags.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(40)` | NO | — | — |

**Primary key:** `code`

### `purchased`

**Module:** Purchase  
**Purpose:** Purchase invoice detail lines.  
**Rows in dump:** 1,636  
**Referenced by:** `Models/StockType`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/JewelSummaryController`, `Http/Controllers/NativeDashboardController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/StockSummaryRateWiseController`, `Http/Controllers/BarcodeStockListController`, `Http/Controllers/StockRegisterController` … +21 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(8,3)` | YES | `0` | — |
| `lesswgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `lessperc` | `DECIMAL(4,2)` | YES | `0` | — |
| `amount` | `DECIMAL(10,2)` | YES | `0` | — |
| `cost` | `DECIMAL(10,2)` | YES | `0` | — |
| `stwgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `stprice` | `DECIMAL(8,2)` | YES | `0` | — |
| `mud` | `DECIMAL(8,3)` | YES | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `fr` | `SMALLINT` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `mcharge` | `DECIMAL(10,2)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `dmdamt` | `DECIMAL(10,2)` | YES | — | — |
| `smcharge` | `DECIMAL(10,2)` | YES | — | — |
| `mperc` | `DECIMAL(5,2)` | YES | — | — |
| `dmdwgt` | `DECIMAL(9,3)` | YES | — | — |
| `sstprice` | `DECIMAL(10,2)` | YES | — | — |
| `purity` | `VARCHAR(10)` | YES | — | — |
| `stkinnos` | `CHAR(1)` | YES | — | — |
| `rate2` | `DECIMAL(8,2)` | YES | — | — |
| `batch` | `VARCHAR(10)` | YES | — | — |
| `wastage` | `DECIMAL(7,3)` | YES | — | — |

### `purchased_dmddet`

**Module:** Purchase  
**Purpose:** Purchase diamond/stone detail.  
**Rows in dump:** 1,557  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/AdministrationController`, `Http/Controllers/DiamondPurchaseReturnController`, `Http/Controllers/DiamondPurchaseBillController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | NO | — | — |
| `prow` | `SMALLINT` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `sttype` | `VARCHAR(10)` | YES | — | — |
| `stcolor` | `VARCHAR(10)` | YES | — | — |
| `stsize` | `VARCHAR(10)` | YES | — | — |
| `stcut` | `VARCHAR(10)` | YES | — | — |
| `stsettype` | `VARCHAR(10)` | YES | — | — |
| `pcs` | `SMALLINT` | YES | — | — |
| `carats` | `DECIMAL(6,3)` | YES | — | — |
| `rate` | `DECIMAL(12,2)` | YES | — | — |
| `amount` | `DECIMAL(12,2)` | YES | — | — |

### `purchasem`

**Module:** Purchase  
**Purpose:** Purchase invoice header.  
**Rows in dump:** 1,415  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/CustomerDataCheckController`, `Http/Controllers/ReceiptPaymentReportController` … +63 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `ttime` | `TIME` | YES | `CURRENT_TIME` | — |
| `billno` | `CHAR(20)` | YES | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `suppcode` | `CHAR(8)` | YES | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `billamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `pamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `addamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `status` | `SMALLINT` | YES | `0` | — |
| `pr` | `CHAR(1)` | YES | — | — |
| `eamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `duedate` | `DATE` | YES | — | — |
| `pamtafter` | `DECIMAL(10,2)` | YES | `0` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `rate` | `DECIMAL(9,2)` | YES | `0` | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `round` | `DECIMAL(5,2)` | YES | — | — |
| `netamt` | `DECIMAL(10,2)` | YES | — | — |
| `taxamt` | `DECIMAL(10,2)` | YES | — | — |
| `ob` | `DECIMAL(10,2)` | YES | — | — |
| `discount` | `DECIMAL(8,2)` | YES | — | — |
| `astamt` | `DECIMAL(8,2)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `alocamt` | `DECIMAL(10,2)` | YES | — | — |
| `discamt` | `DECIMAL(8,2)` | YES | — | — |
| `fr` | `CHAR(1)` | YES | — | — |
| `exchslno` | `DECIMAL` | YES | — | — |
| `taxexternal` | `CHAR(1)` | YES | — | — |
| `dmd` | `CHAR(1)` | YES | — | — |
| `bal` | `DECIMAL(12,2)` | YES | — | — |
| `taxperc` | `DECIMAL(5,2)` | YES | — | — |
| `cst` | `CHAR(1)` | YES | — | — |
| `tcsperc` | `DECIMAL(5,3)` | YES | — | — |
| `tcsamt` | `DECIMAL(10,2)` | YES | — | — |
| `billtype` | `VARCHAR(5)` | YES | — | — |
| `discperc` | `DECIMAL(6,2)` | YES | — | — |
| `addr` | `VARCHAR(60)` | YES | — | — |
| `note` | `VARCHAR(40)` | YES | — | — |
| `chqbank` | `VARCHAR(10)` | YES | — | — |
| `chqamt` | `DECIMAL(12,2)` | YES | — | — |
| `chqno` | `VARCHAR(20)` | YES | — | — |
| `chqdate` | `DATE` | YES | — | — |
| `chqpdc` | `CHAR(1)` | YES | — | — |
| `pan` | `VARCHAR(20)` | YES | — | — |
| `statecode` | `VARCHAR(10)` | YES | — | — |
| `sgst` | `DECIMAL(10,2)` | YES | — | — |
| `cgst` | `DECIMAL(10,2)` | YES | — | — |
| `igst` | `DECIMAL(10,2)` | YES | — | — |
| `mobile` | `VARCHAR(20)` | YES | — | — |
| `counter` | `VARCHAR(10)` | YES | — | — |
| `hmc` | `DECIMAL(10,2)` | YES | — | — |
| `taxonmconly` | `CHAR(1)` | YES | — | — |
| `hmcperc` | `DECIMAL(6,2)` | YES | — | — |
| `tdsperc` | `DECIMAL(6,2)` | YES | — | — |
| `tdsamt` | `DECIMAL(8,2)` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |
| `tin` | `VARCHAR(15)` | YES | — | — |
| `rate24` | `DECIMAL(8,2)` | YES | — | — |
| `rate18` | `DECIMAL(8,2)` | YES | — | — |

**Primary key:** `slno`

### `purchaserd`

**Module:** Purchase  
**Purpose:** Purchase return detail lines.  
**Rows in dump:** 17  
**Referenced by:** `Models/StockType`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/JewelSummaryController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/PurchaseReturnRegisterController`, `Http/Controllers/BarcodeStockListController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/PurchaseReturnPrintController` … +7 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | NO | — | — |
| `rate` | `DECIMAL(8,2)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `lesswgt` | `DECIMAL(7,3)` | YES | — | — |
| `lessperc` | `DECIMAL(5,2)` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `cost` | `DECIMAL(9,2)` | YES | — | — |
| `stwgt` | `DECIMAL(7,3)` | YES | — | — |
| `stprice` | `DECIMAL(8,2)` | YES | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `mud` | `DECIMAL(8,3)` | YES | — | — |
| `fr` | `SMALLINT` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `mcharge` | `DECIMAL(9,2)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `iqtype` | `VARCHAR(5)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `dmdamt` | `DECIMAL(12,2)` | YES | — | — |
| `dmdwgt` | `DECIMAL(8,3)` | YES | — | — |
| `purity` | `VARCHAR(6)` | YES | — | — |
| `stkinnos` | `CHAR(1)` | YES | — | — |

### `purchaserm`

**Module:** Purchase  
**Purpose:** Purchase return header.  
**Rows in dump:** 12  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/CustomerDataCheckController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController` … +48 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | NO | — | — |
| `ttime` | `TIME` | YES | — | — |
| `billno` | `CHAR(10)` | YES | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `suppcode` | `CHAR(10)` | YES | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `billamt` | `DECIMAL(10,2)` | YES | — | — |
| `ramt` | `DECIMAL(10,2)` | YES | — | — |
| `addamt` | `DECIMAL(10,2)` | YES | — | — |
| `lessamt` | `DECIMAL(10,2)` | YES | — | — |
| `pr` | `CHAR(1)` | YES | — | — |
| `status` | `SMALLINT` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `rate` | `DECIMAL(8,2)` | YES | — | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `round` | `DECIMAL(5,2)` | YES | — | — |
| `netamt` | `DECIMAL(10,2)` | YES | — | — |
| `ob` | `DECIMAL(10,2)` | YES | — | — |
| `taxamt` | `DECIMAL(10,2)` | YES | — | — |
| `astamt` | `DECIMAL(8,2)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `billdate` | `DATE` | YES | — | — |
| `sgst` | `DECIMAL(10,2)` | YES | — | — |
| `cgst` | `DECIMAL(10,2)` | YES | — | — |
| `igst` | `DECIMAL(10,2)` | YES | — | — |
| `cst` | `CHAR(1)` | YES | — | — |
| `billtype` | `VARCHAR(10)` | YES | — | — |
| `taxexternal` | `CHAR(1)` | YES | — | — |
| `dmd` | `CHAR(1)` | YES | — | — |
| `taxperc` | `DECIMAL(5,2)` | YES | — | — |

**Primary key:** `slno`

### `ratehistory`

**Module:** Masters  
**Purpose:** Daily metal rate history (gold/silver/platinum, multiple purities).  
**Rows in dump:** 2,300  
**Referenced by:** `Http/Controllers/OwnerAppApiController`, `Http/Controllers/RateController`, `Http/Controllers/GoldRateStoryController`, `Http/Controllers/ItemReportsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/KuriCollectionController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `grate` | `DECIMAL(9,2)` | YES | — | — |
| `srate` | `DECIMAL(9,2)` | YES | — | — |
| `thrate` | `DECIMAL(9,2)` | YES | — | — |
| `ttime` | `TIME` | YES | — | — |
| `ouncerate` | `DECIMAL(10,4)` | YES | — | — |
| `conversion` | `DECIMAL(10,4)` | YES | — | — |
| `bulrate` | `DECIMAL(10,2)` | YES | `0` | — |
| `bultouch` | `DECIMAL(8,2)` | YES | `0` | — |
| `prate` | `DECIMAL(9,2)` | YES | — | — |

### `ratesetup`

**Module:** Masters  
**Purpose:** Rate configuration defaults.  
**Rows in dump:** 50  
**Referenced by:** `Enums/Permission`, `Http/Controllers/RateController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `srate` | `DECIMAL(8,2)` | YES | — | — |
| `gornrate` | `DECIMAL(8,2)` | YES | — | — |
| `ograte` | `DECIMAL(8,2)` | YES | — | — |
| `gothrate` | `DECIMAL(8,2)` | YES | — | — |
| `smithrate` | `DECIMAL(8,2)` | YES | — | — |
| `sornrate` | `DECIMAL(8,2)` | YES | — | — |
| `osrate` | `DECIMAL(8,2)` | YES | — | — |
| `smithrate24` | `DECIMAL(8,2)` | YES | — | — |
| `otheramt` | `DECIMAL(10,2)` | YES | — | — |
| `gostamt` | `DECIMAL(10,2)` | YES | — | — |
| `ogstamt` | `DECIMAL(10,2)` | YES | — | — |
| `gothstamt` | `DECIMAL(10,2)` | YES | — | — |
| `smithsilverrate` | `DECIMAL(8,2)` | YES | — | — |
| `grandrate` | `DECIMAL(8,2)` | YES | — | — |
| `prate` | `DECIMAL(9,2)` | YES | — | — |

### `refineryd`

**Module:** Refinery  
**Purpose:** Refinery bill detail.  
**Rows in dump:** 208  
**Referenced by:** `Models/StockType`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/StockSummaryRateWiseController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/AdministrationController`, `Http/Controllers/RefineryBillController`, `Http/Controllers/StockSummaryCostWiseController`, `Http/Controllers/RefineryReportController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `issuedwgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `issuedqty` | `INT` | YES | `0` | — |
| `rcvdwgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `rcvdqty` | `INT` | YES | `0` | — |
| `bottlestk` | `DECIMAL(7,3)` | YES | `0` | — |
| `testpcs` | `DECIMAL(7,3)` | YES | `0` | — |
| `oissuedwgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `status` | `SMALLINT` | YES | `0` | — |
| `cost` | `DECIMAL(10,2)` | YES | `0` | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `rcvdwgtamt` | `DECIMAL(10,2)` | YES | — | — |
| `issuedwgtamt` | `DECIMAL(10,2)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `mudless` | `DECIMAL(6,3)` | YES | — | — |
| `ao` | `CHAR(1)` | YES | — | — |
| `coper` | `DECIMAL(8,3)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `issuedstwgt` | `DECIMAL(8,3)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `batch` | `VARCHAR(10)` | YES | — | — |
| `rcvdtouch` | `DECIMAL(5,2)` | YES | — | — |

### `refinerym`

**Module:** Refinery  
**Purpose:** Refinery bill header.  
**Rows in dump:** 207  
**Referenced by:** `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/KuriFinishController`, `Http/Controllers/PaymentController` … +34 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `ttime` | `TIME` | YES | `CURRENT_TIME` | — |
| `refcode` | `CHAR(8)` | YES | — | — |
| `tbottlestk` | `DECIMAL(7,3)` | YES | `0` | — |
| `ttestpcs` | `DECIMAL(7,3)` | YES | `0` | — |
| `charge` | `DECIMAL(8,2)` | YES | `0` | — |
| `paidamt` | `DECIMAL(8,2)` | YES | `0` | — |
| `toldissuedwgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `testperc` | `DECIMAL(5,2)` | YES | `0` | — |
| `status` | `SMALLINT` | YES | `0` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `expwgt` | `DECIMAL(8,3)` | YES | — | — |
| `note` | `VARCHAR(30)` | YES | — | — |

**Primary key:** `slno`

### `repaird`

**Module:** Repair  
**Purpose:** Repair job detail.  
**Rows in dump:** 0  
**Referenced by:** `Models/StockType`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/RepairReceiptMemoPartyController`, `Http/Controllers/RepairReturnController`, `Http/Controllers/StockSummaryRateWiseController`, `Http/Controllers/StockRegisterController`, `Http/Controllers/RemakeReportController`, `Http/Controllers/AdministrationController`, `Http/Controllers/StockSummaryCostWiseController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `weight` | `DECIMAL(8,3)` | YES | `0` | — |
| `qty` | `INT` | YES | `0` | — |
| `stonewgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `stoneprice` | `DECIMAL(8,2)` | YES | `0` | — |
| `wastage` | `DECIMAL(8,3)` | YES | `0` | — |
| `mcharge` | `DECIMAL(8,2)` | YES | `0` | — |
| `addwgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `amount` | `DECIMAL(10,2)` | YES | `0` | — |
| `givrec` | `CHAR(1)` | YES | — | — |
| `complaint` | `VARCHAR(30)` | YES | — | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `cost` | `DECIMAL(9,2)` | YES | `0` | — |
| `sno` | `SMALLINT` | YES | — | — |
| `netwgt` | `DECIMAL(9,3)` | YES | — | — |
| `purity` | `VARCHAR(10)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |

### `repairm`

**Module:** Repair  
**Purpose:** Repair job header.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/KuriFinishController`, `Http/Controllers/PaymentController` … +35 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `billno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `duedate` | `DATE` | YES | — | — |
| `custcode` | `CHAR(8)` | YES | — | — |
| `custname` | `VARCHAR(30)` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | `0` | — |
| `discount` | `DECIMAL(8,2)` | YES | `0` | — |
| `rcvd` | `DECIMAL(10,2)` | YES | `0` | — |
| `givrec` | `CHAR(1)` | YES | — | — |
| `status` | `SMALLINT` | YES | `1` | — |
| `rbillno` | `CHAR(10)` | YES | — | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `addr` | `VARCHAR(50)` | YES | — | — |
| `sman` | `CHAR(10)` | YES | — | — |
| `advance` | `DECIMAL(9,2)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `smith` | `CHAR(10)` | YES | — | — |
| `taxperc` | `DECIMAL(5,2)` | YES | — | — |
| `taxamt` | `DECIMAL(9,2)` | YES | — | — |

**Primary key:** `slno`

### `repcompl`

**Module:** Repair  
**Purpose:** Repair complaint register.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/RepairComplaintsController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `part` | `VARCHAR(30)` | NO | — | — |

**Primary key:** `part`

### `rotable`

**Module:** Masters  
**Purpose:** Reorder-level table.  
**Rows in dump:** 0  
**Referenced by:** `Models/Item`, `Models/Rotable`, `Http/Controllers/ReorderController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `model` | `VARCHAR(20)` | NO | — | — |
| `size` | `VARCHAR(20)` | NO | — | — |
| `weight1` | `DECIMAL(10,3)` | NO | — | — |
| `weight2` | `DECIMAL(10,3)` | NO | — | — |
| `minqty` | `INT` | YES | — | — |
| `maxqty` | `INT` | YES | — | — |

**Primary key:** `code`, `model`, `size`, `weight1`, `weight2`

### `route`

**Module:** Masters  
**Purpose:** Delivery route master.  
**Rows in dump:** 0  
**Referenced by:** `Enums/Permission`, `Services/WhatsAppService`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/CustomerPopupController`, `Http/Controllers/PhoneBookController`, `Http/Controllers/CustomerReportsController`, `Http/Controllers/SupplierReportsController`, `Http/Controllers/StaffReportsController`, `Http/Controllers/GiftTableController`, `Http/Controllers/KuriDetailsController`, `Http/Controllers/NativeCustomerController`, `Http/Controllers/StaffWgtTransactionController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(40)` | YES | — | — |

**Primary key:** `code`

### `ruffwrk`

**Module:** Goldsmith  
**Purpose:** Rough-work (ruff work) issue/receipt register.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/RuffWorkController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `party` | `VARCHAR(30)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `item` | `VARCHAR(30)` | YES | — | — |
| `amount` | `VARCHAR(30)` | YES | — | — |
| `part` | `VARCHAR(30)` | YES | — | — |
| `pend` | `SMALLINT` | YES | — | — |
| `number` | `SMALLINT` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `weight` | `VARCHAR(20)` | YES | — | — |
| `qty` | `VARCHAR(20)` | YES | — | — |
| `inexp` | `CHAR(3)` | YES | — | — |
| `sman` | `VARCHAR(30)` | YES | — | — |
| `person` | `VARCHAR(30)` | YES | — | — |

**Primary key:** `slno`

### `salesd`

**Module:** Sales  
**Purpose:** Sales invoice detail lines (item, weight, rate, MC, wastage, tax).  
**Rows in dump:** 2,716  
**Referenced by:** `Models/StockType`, `Support/LegacyEInvoiceJsonService`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/EInvoiceRegisterController`, `Http/Controllers/ItemMovementController`, `Http/Controllers/SalesmanCategoryReportController`, `Http/Controllers/OrderProfitAnalysisController`, `Http/Controllers/BarcodeSamtListController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/DeliveryStatusReportController` … +41 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(8,3)` | YES | `0` | — |
| `rate` | `DECIMAL(10,2)` | YES | `0` | — |
| `stonewgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `stoneprice` | `DECIMAL(10,2)` | YES | `0` | — |
| `lessperc` | `DECIMAL` | YES | `0` | — |
| `lesswgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `mcharge` | `DECIMAL(10,2)` | YES | `0` | — |
| `wastage` | `DECIMAL(8,3)` | YES | `0` | — |
| `amount` | `DECIMAL(10,2)` | YES | `0` | — |
| `jcode` | `CHAR(8)` | YES | — | — |
| `kdm` | `CHAR(1)` | YES | — | — |
| `cost` | `DECIMAL(9,2)` | YES | `0` | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `jrate` | `DECIMAL(8,2)` | YES | — | — |
| `jva` | `DECIMAL(8,2)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `dmdwgt` | `DECIMAL(8,3)` | YES | — | — |
| `dmdunit` | `VARCHAR(10)` | YES | — | — |
| `dmdamt` | `DECIMAL(9,2)` | YES | — | — |
| `dmdnos` | `INT` | YES | — | — |
| `fr` | `SMALLINT` | YES | — | — |
| `rmno` | `VARCHAR(10)` | YES | — | — |
| `stkfd` | `CHAR(1)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `mca` | `SMALLINT` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `vaperc` | `DECIMAL(5,2)` | YES | — | — |
| `model` | `VARCHAR(15)` | YES | — | — |
| `note` | `VARCHAR(20)` | YES | — | — |
| `huid` | `VARCHAR(10)` | YES | — | — |

### `salesm`

**Module:** Sales  
**Purpose:** Sales invoice header (party, totals, GST, round-off, payment split).  
**Rows in dump:** 2,059  
**Referenced by:** `Support/LegacyEInvoiceJsonService`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/IntegrityCheckingController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/CustomerOpBillsController`, `Http/Controllers/AcReceivablePayableSummaryController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/EInvoiceRegisterController` … +89 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `billno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `ttime` | `TIME` | YES | `CURRENT_TIME` | — |
| `custcode` | `CHAR(8)` | YES | — | — |
| `custname` | `VARCHAR(30)` | YES | — | — |
| `billamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `eamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `staxperc` | `DECIMAL(5,2)` | YES | `0` | — |
| `staxamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `discount` | `DECIMAL(8,2)` | YES | `0` | — |
| `ramt` | `DECIMAL(10,2)` | YES | `0` | — |
| `ramtafter` | `DECIMAL(10,3)` | YES | `0` | — |
| `grate` | `DECIMAL(9,2)` | YES | — | — |
| `srate` | `DECIMAL(9,2)` | YES | — | — |
| `sr` | `CHAR(1)` | YES | — | — |
| `status` | `SMALLINT` | YES | `0` | — |
| `duedate` | `DATE` | YES | — | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `sretamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `jrate` | `DECIMAL(9,2)` | YES | — | — |
| `smcode` | `CHAR(8)` | YES | — | — |
| `alocamt` | `DECIMAL(8,2)` | YES | — | — |
| `ob` | `DECIMAL(10,2)` | YES | — | — |
| `discamt` | `DECIMAL(8,2)` | YES | — | — |
| `cocode` | `CHAR(10)` | YES | — | — |
| `round` | `DECIMAL(5,2)` | YES | — | — |
| `opbill` | `SMALLINT` | YES | — | — |
| `prn` | `SMALLINT` | YES | — | — |
| `netamt` | `DECIMAL(10,2)` | YES | — | — |
| `saletype` | `CHAR(2)` | YES | — | — |
| `advance` | `DECIMAL(10,2)` | YES | — | — |
| `marparty` | `CHAR(1)` | YES | — | — |
| `loan` | `CHAR(1)` | YES | — | — |
| `astamt` | `DECIMAL(8,2)` | YES | — | — |
| `orderno` | `CHAR(10)` | YES | — | — |
| `counter` | `CHAR(5)` | YES | — | — |
| `taxdisc` | `DECIMAL(8,2)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `fr` | `CHAR(1)` | YES | — | — |
| `exchslno` | `DECIMAL` | YES | — | — |
| `retnslno` | `DECIMAL` | YES | — | — |
| `bal` | `DECIMAL(12,2)` | YES | — | — |
| `tin` | `VARCHAR(20)` | YES | — | — |
| `astperc` | `DECIMAL(5,2)` | YES | — | — |
| `dstatus` | `VARCHAR(10)` | YES | — | — |
| `secwgt` | `DECIMAL(10,3)` | YES | — | — |
| `secnote` | `VARCHAR(60)` | YES | — | — |
| `tcsperc` | `DECIMAL(5,3)` | YES | — | — |
| `tcsamt` | `DECIMAL(10,2)` | YES | — | — |
| `bultouch` | `DECIMAL(6,2)` | YES | — | — |
| `tva` | `DECIMAL(9,2)` | YES | — | — |
| `balwgt` | `DECIMAL(10,3)` | YES | — | — |
| `billtype` | `VARCHAR(5)` | YES | — | — |
| `cbcode` | `VARCHAR(10)` | YES | — | — |
| `ograte` | `DECIMAL(9,2)` | YES | — | — |
| `addr` | `VARCHAR(60)` | YES | — | — |
| `note` | `VARCHAR(30)` | YES | — | — |
| `bcharge` | `DECIMAL(8,2)` | YES | — | — |
| `addbcharge` | `CHAR(1)` | YES | — | — |
| `ccamt` | `DECIMAL(10,2)` | YES | — | — |
| `hmc` | `DECIMAL(8,2)` | YES | — | — |
| `discperc` | `DECIMAL(6,2)` | YES | — | — |
| `rddisc` | `DECIMAL(9,2)` | YES | — | — |
| `showwgt` | `CHAR(1)` | YES | — | — |
| `ws` | `CHAR(1)` | YES | — | — |
| `gadvrate` | `DECIMAL(8,2)` | YES | — | — |
| `rcamt` | `DECIMAL(8,2)` | YES | — | — |
| `thrate` | `DECIMAL(9,2)` | YES | — | — |
| `cst` | `CHAR(1)` | YES | — | — |
| `printwanda` | `CHAR(1)` | YES | — | — |
| `mobno` | `VARCHAR(25)` | YES | — | — |
| `agcode` | `VARCHAR(10)` | YES | — | — |
| `schmamt` | `DECIMAL(10,2)` | YES | — | — |
| `fancyamt` | `DECIMAL(10,2)` | YES | — | — |
| `chqno` | `VARCHAR(20)` | YES | — | — |
| `chqdate` | `DATE` | YES | — | — |
| `chqamt` | `DECIMAL(12,2)` | YES | — | — |
| `chqbank` | `VARCHAR(10)` | YES | — | — |
| `chqpdc` | `CHAR(1)` | YES | — | — |
| `placeos` | `VARCHAR(40)` | YES | — | — |
| `pan` | `VARCHAR(20)` | YES | — | — |
| `statecode` | `VARCHAR(10)` | YES | — | — |
| `sgst` | `DECIMAL(10,2)` | YES | — | — |
| `cgst` | `DECIMAL(10,2)` | YES | — | — |
| `igst` | `DECIMAL(10,2)` | YES | — | — |
| `redmpoints` | `DECIMAL` | YES | — | — |
| `bcperc` | `DECIMAL(6,2)` | YES | — | — |
| `approvedby` | `VARCHAR(10)` | YES | — | — |
| `ccpdc` | `CHAR(1)` | YES | — | — |
| `vehno` | `VARCHAR(15)` | YES | — | — |
| `distance` | `INT` | YES | — | — |
| `schmwgt` | `DECIMAL(9,3)` | YES | — | — |
| `hmcperc` | `DECIMAL(6,2)` | YES | — | — |
| `ppno` | `VARCHAR(15)` | YES | `''` | — |
| `nationality` | `VARCHAR(20)` | YES | `''` | — |
| `resident` | `VARCHAR(2)` | YES | `''` | — |
| `dob` | `DATE` | YES | — | — |
| `rate18` | `DECIMAL(8,2)` | YES | `0` | — |

**Primary key:** `slno`

### `salesrd`

**Module:** Sales  
**Purpose:** Sales return detail lines.  
**Rows in dump:** 76  
**Referenced by:** `Models/StockType`, `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/SalesmanCategoryReportController`, `Http/Controllers/BarcodeSamtListController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/JewelSummaryController`, `Http/Controllers/VACheckListController`, `Http/Controllers/NativeDashboardController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/StockSummaryRateWiseController` … +20 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(8,3)` | YES | `0` | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `stonewgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `stoneprice` | `DECIMAL(8,2)` | YES | `0` | — |
| `lessperc` | `DECIMAL` | YES | `0` | — |
| `lesswgt` | `DECIMAL(7,3)` | YES | `0` | — |
| `mcharge` | `DECIMAL(8,2)` | YES | `0` | — |
| `wastage` | `DECIMAL(8,3)` | YES | `0` | — |
| `amount` | `DECIMAL(10,2)` | YES | `0` | — |
| `jcode` | `CHAR(8)` | YES | — | — |
| `kdm` | `CHAR(1)` | YES | — | — |
| `cost` | `DECIMAL(9,2)` | YES | `0` | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `fr` | `SMALLINT` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `dmdwgt` | `DECIMAL(8,3)` | YES | — | — |
| `vaperc` | `DECIMAL(8,2)` | YES | — | — |
| `note` | `VARCHAR(20)` | YES | — | — |
| `huid` | `VARCHAR(10)` | YES | — | — |

### `salesrm`

**Module:** Sales  
**Purpose:** Sales return header.  
**Rows in dump:** 68  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/CustomerDataCheckController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/SalesmanCategoryReportController`, `Http/Controllers/PurchaseBillController` … +56 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `billno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `ttime` | `TIME` | YES | `CURRENT_TIME` | — |
| `custcode` | `CHAR(8)` | YES | — | — |
| `custname` | `VARCHAR(30)` | YES | — | — |
| `billamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `eamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `staxperc` | `DECIMAL(5,2)` | YES | `0` | — |
| `staxamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `discount` | `DECIMAL(8,2)` | YES | `0` | — |
| `pamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `pamtafter` | `DECIMAL(10,2)` | YES | `0` | — |
| `grate` | `DECIMAL(8,2)` | YES | `0` | — |
| `srate` | `DECIMAL(8,2)` | YES | `0` | — |
| `sr` | `CHAR(1)` | YES | — | — |
| `status` | `SMALLINT` | YES | `0` | — |
| `duedate` | `DATE` | YES | — | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `ob` | `DECIMAL(10,2)` | YES | — | — |
| `round` | `DECIMAL(5,2)` | YES | — | — |
| `netamt` | `DECIMAL(10,2)` | YES | — | — |
| `astamt` | `DECIMAL(8,2)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `fr` | `CHAR(1)` | YES | — | — |
| `retnslno` | `DECIMAL` | YES | — | — |
| `sbillno` | `VARCHAR(15)` | YES | — | — |
| `sgst` | `DECIMAL(10,2)` | YES | — | — |
| `cgst` | `DECIMAL(10,2)` | YES | — | — |
| `igst` | `DECIMAL(10,2)` | YES | — | — |
| `cst` | `CHAR(1)` | YES | — | — |
| `billtype` | `VARCHAR(10)` | YES | — | — |

**Primary key:** `slno`

### `salestype`

**Module:** Masters  
**Purpose:** Sales type master.  
**Rows in dump:** 2  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/SalesmanCategoryReportController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/SalesBookReportController`, `Http/Controllers/VACheckReportController`, `Http/Controllers/JewlleryBookController`, `Http/Controllers/PurchaseBookController`, `Http/Controllers/SalesRegisterController`, `Http/Controllers/AdministrationController` … +10 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(20)` | YES | — | — |
| `prefix` | `VARCHAR(5)` | YES | — | — |
| `startno` | `INT` | YES | — | — |
| `formno` | `VARCHAR(5)` | YES | — | — |
| `taxperc` | `DECIMAL(6,2)` | YES | — | — |
| `pprefix` | `VARCHAR(5)` | YES | — | — |
| `pstartno` | `INT` | YES | — | — |
| `srprefix` | `VARCHAR(5)` | YES | — | — |
| `srstartno` | `INT` | YES | — | — |
| `prprefix` | `VARCHAR(5)` | YES | — | — |
| `prstartno` | `INT` | YES | — | — |

**Primary key:** `code`

### `saletype`

**Module:** Masters  
**Purpose:** Legacy sale type lookup.  
**Rows in dump:** 2  
**Referenced by:** `Http/Controllers/RepairReceiptMemoPartyController`, `Http/Controllers/SalesBookReportController`, `Http/Controllers/SalesBillController`, `Http/Controllers/DenominationMasterController`, `Http/Controllers/BillPrefixController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(2)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `prefix` | `VARCHAR(3)` | YES | — | — |

**Primary key:** `code`

### `sman`

**Module:** Masters  
**Purpose:** Salesman master.  
**Rows in dump:** 46  
**Referenced by:** `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/OrderEnquiryController`, `Http/Controllers/OrderPendingRegisterController`, `Http/Controllers/SalesmanCategoryReportController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/AccountMasterController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/PaymentController`, `Http/Controllers/DeliveryStatusReportController` … +46 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(8)` | NO | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `totsale` | `DECIMAL(10,3)` | YES | — | — |
| `cat` | `CHAR(5)` | YES | — | — |
| `comn` | `DECIMAL(10,2)` | YES | — | — |
| `accode` | `CHAR(10)` | YES | — | — |
| `active` | `CHAR(1)` | YES | — | — |

**Primary key:** `code`

### `smithd`

**Module:** Goldsmith  
**Purpose:** Goldsmith transaction detail.  
**Rows in dump:** 1,526  
**Referenced by:** `Models/StockType`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/SmithWaSummaryController`, `Http/Controllers/SmithLotReportController`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/VACheckListController`, `Http/Controllers/TermSummaryController`, `Http/Controllers/RepairReceiptMemoPartyController`, `Http/Controllers/StockSummaryRateWiseController`, `Http/Controllers/RemakeIssueMemoPartyController` … +22 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(8)` | NO | — | — |
| `qty` | `INT` | YES | `0` | — |
| `weight` | `DECIMAL(12,3)` | YES | `0` | — |
| `stonewgt` | `DECIMAL(8,3)` | YES | `0` | — |
| `wastage` | `DECIMAL(8,3)` | YES | `0` | — |
| `givrec` | `CHAR(1)` | YES | — | — |
| `mcharge` | `DECIMAL(10,2)` | YES | `0` | — |
| `cost` | `DECIMAL(9,2)` | YES | `0` | — |
| `stoneprice` | `DECIMAL(8,2)` | YES | — | — |
| `wgtamt` | `DECIMAL(10,2)` | YES | — | — |
| `touch` | `DECIMAL(6,3)` | YES | `0` | — |
| `touchwgt` | `DECIMAL(12,3)` | YES | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `ordno` | `VARCHAR(30)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `orditem` | `VARCHAR(10)` | YES | — | — |
| `touchnote` | `VARCHAR(10)` | YES | — | — |
| `netwgt` | `DECIMAL(12,3)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `bcode` | `DECIMAL` | YES | — | — |
| `smithmc` | `DECIMAL(9,2)` | YES | — | — |
| `stktouch` | `DECIMAL(5,2)` | YES | — | — |
| `balwgt` | `DECIMAL(12,3)` | YES | — | — |
| `remark` | `VARCHAR(30)` | YES | — | — |
| `hmc` | `DECIMAL(8,2)` | YES | — | — |
| `prevrate` | `DECIMAL(9,2)` | YES | — | — |
| `model` | `VARCHAR(15)` | YES | — | — |
| `submodel` | `VARCHAR(15)` | YES | — | — |
| `actwgt` | `DECIMAL(12,3)` | YES | — | — |
| `batch` | `VARCHAR(10)` | YES | — | — |
| `mud` | `DECIMAL(6,3)` | YES | — | — |
| `tp` | `DECIMAL(6,3)` | YES | — | — |
| `sva` | `DECIMAL(5,2)` | YES | — | — |
| `sstprice` | `DECIMAL(8,2)` | YES | — | — |
| `goldvalue` | `DECIMAL(10,2)` | YES | — | — |
| `totamt` | `DECIMAL(10,2)` | YES | — | — |
| `rate` | `DECIMAL(8,2)` | YES | `0` | — |
| `grate` | `DECIMAL(8,2)` | YES | — | — |
| `gamount` | `DECIMAL(10,2)` | YES | — | — |

### `smithm`

**Module:** Goldsmith  
**Purpose:** Goldsmith transaction header (issue/receipt of metal to smiths).  
**Rows in dump:** 522  
**Referenced by:** `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/NonTransactionalDaysReportController`, `Http/Controllers/CustomerBillwiseRcptController`, `Http/Controllers/ExpenseVoucherEntryController`, `Http/Controllers/GroupAmtAllocationController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/SmithWaSummaryController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/SmithLotReportController`, `Http/Controllers/ReceiptPaymentReportController`, `Http/Controllers/PurchaseBillController` … +58 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | `CURRENT_DATE` | — |
| `ttime` | `TIME` | YES | `CURRENT_TIME` | — |
| `smithcode` | `CHAR(8)` | YES | — | — |
| `tmcharge` | `DECIMAL(10,2)` | YES | `0` | — |
| `pamt` | `DECIMAL(10,2)` | YES | `0` | — |
| `status` | `SMALLINT` | YES | `0` | — |
| `control` | `SMALLINT` | YES | `1` | — |
| `rate` | `DECIMAL(8,3)` | YES | — | — |
| `rmno` | `VARCHAR(10)` | YES | — | — |
| `smcode` | `VARCHAR(10)` | YES | — | — |
| `person` | `VARCHAR(20)` | YES | — | — |
| `jewlcode` | `CHAR(10)` | YES | — | — |
| `ic` | `VARCHAR(5)` | YES | — | — |
| `opwgt` | `DECIMAL(12,3)` | YES | — | — |
| `opamt` | `DECIMAL(12,2)` | YES | — | — |
| `docno2` | `VARCHAR(10)` | YES | — | — |
| `refno` | `VARCHAR(10)` | YES | — | — |
| `doctype` | `CHAR(2)` | YES | — | — |
| `duedate` | `DATE` | YES | — | — |
| `transportmode` | `VARCHAR(15)` | YES | — | — |
| `vehno` | `VARCHAR(15)` | YES | — | — |
| `purpose` | `VARCHAR(20)` | YES | — | — |
| `note` | `VARCHAR(200)` | YES | — | — |
| `tcsperc` | `DECIMAL(6,3)` | YES | — | — |
| `tcsamt` | `DECIMAL(10,2)` | YES | — | — |
| `tdsperc` | `DECIMAL(5,2)` | YES | — | — |
| `tdsamt` | `DECIMAL(8,2)` | YES | — | — |
| `acidcharge` | `DECIMAL(8,2)` | YES | — | — |
| `discount` | `DECIMAL(8,2)` | YES | — | — |
| `lotno` | `VARCHAR(10)` | YES | — | — |
| `taxperc` | `DECIMAL(5,2)` | YES | — | — |
| `taxamt` | `DECIMAL(8,2)` | YES | — | — |
| `interstate` | `CHAR(1)` | YES | — | — |
| `taxreverse` | `CHAR(1)` | YES | — | — |
| `statecode` | `VARCHAR(10)` | YES | — | — |
| `placeos` | `VARCHAR(40)` | YES | — | — |
| `trantype` | `VARCHAR(5)` | YES | — | — |
| `netamt` | `DECIMAL(12,2)` | YES | `0` | — |

**Primary key:** `slno`

### `smithnewwrk`

**Module:** Goldsmith  
**Purpose:** Goldsmith new work note.  
**Rows in dump:** 9  
**Referenced by:** `Http/Controllers/GoldsmithNewWorkNoteController`, `Http/Controllers/AdministrationController`, `Http/Controllers/OrderBillController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | YES | — | — |
| `smithcode` | `CHAR(10)` | YES | — | — |
| `ordno` | `VARCHAR(10)` | YES | — | — |
| `party` | `VARCHAR(30)` | YES | — | — |
| `part` | `VARCHAR(50)` | YES | — | — |
| `status` | `SMALLINT` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `icode` | `CHAR(10)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(9,3)` | YES | — | — |
| `sno` | `INT` | NO | — | auto_increment |
| `sno2` | `INT` | YES | — | — |

**Primary key:** `sno`

### `smithsusp`

**Module:** Goldsmith  
**Purpose:** Goldsmith suspense entries.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/GoldsmithTransactionsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `smithcode` | `CHAR(10)` | YES | — | — |
| `smithname` | `VARCHAR(30)` | YES | — | — |
| `icode` | `CHAR(10)` | YES | — | — |
| `iname` | `VARCHAR(30)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(9,3)` | YES | — | — |
| `part` | `VARCHAR(50)` | YES | — | — |
| `sno` | `INT` | NO | — | auto_increment |
| `ttype` | `CHAR(1)` | YES | — | — |

**Primary key:** `sno`

### `spdmddet`

**Module:** Sales  
**Purpose:** Sales diamond/stone detail.  
**Rows in dump:** 4,229  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/SalesBookReportController`, `Http/Controllers/SalesBillPrintController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/OrderSaleController`, `Http/Controllers/SalesReturnController`, `Http/Controllers/BarcodeProfitReportController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `dmdwgt` | `DECIMAL(8,3)` | YES | — | — |
| `dmdunit` | `VARCHAR(10)` | YES | — | — |
| `dmdnos` | `INT` | YES | — | — |
| `brand` | `VARCHAR(10)` | YES | — | — |
| `purity` | `VARCHAR(10)` | YES | — | — |
| `centrate` | `DECIMAL(9,2)` | YES | — | — |
| `dmdamt` | `DECIMAL(9,2)` | YES | — | — |

### `staff_log`

**Module:** HR  
**Purpose:** Staff activity log.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StaffReportsController`, `Http/Controllers/StaffTransactionController`, `Http/Controllers/StaffLogUpdateController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `scode` | `CHAR(10)` | NO | — | — |
| `idno` | `VARCHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `ttime` | `TIME` | YES | — | — |
| `status` | `CHAR(1)` | YES | — | — |

### `staffcheckin`

**Module:** HR  
**Purpose:** Biometric / manual attendance check-in records.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StaffReportsController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `ttime` | `TIME` | YES | — | — |
| `stat` | `INT` | YES | — | — |

### `staffleave`

**Module:** HR  
**Purpose:** Staff leave entries.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StaffReportsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/StaffLeaveEntryController`, `Http/Controllers/StaffTransactionController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `tdate` | `DATE` | NO | — | — |
| `staff` | `CHAR(10)` | NO | — | — |
| `leave` | `CHAR(1)` | YES | — | — |
| `ldays` | `DECIMAL(5,2)` | YES | — | — |
| `reason` | `VARCHAR(15)` | YES | — | — |
| `note` | `VARCHAR(15)` | YES | — | — |
| `plusdays` | `DECIMAL(5,2)` | YES | — | — |

**Primary key:** `tdate`, `staff`

### `staffwgtd`

**Module:** HR  
**Purpose:** Staff weight transaction detail.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StaffReportsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/StaffWgtTransactionController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `qty` | `SMALLINT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `stwgt` | `DECIMAL(8,3)` | YES | — | — |
| `rate` | `DECIMAL(9,2)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `rtype` | `VARCHAR(3)` | YES | — | — |

### `staffwgtm`

**Module:** HR  
**Purpose:** Staff weight transaction header.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/StaffReportsController`, `Http/Controllers/AdministrationController`, `Http/Controllers/StaffWgtTransactionController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `staff` | `CHAR(10)` | YES | — | — |
| `route` | `VARCHAR(40)` | YES | — | — |
| `ttype` | `CHAR(1)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |

**Primary key:** `slno`

### `state`

**Module:** Masters  
**Purpose:** State master (GST state codes).  
**Rows in dump:** 0  
**Referenced by:** `Support/LegacyEInvoiceJsonService`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/NativeStatesController`, `Http/Controllers/SalesBillPrintController`, `Http/Controllers/PurchaseReturnPrintController`, `Http/Controllers/SalesBillController`, `Http/Controllers/SmithController`, `Http/Controllers/PurchaseBillPrintController`, `Http/Controllers/SalesReturnPrintController` … +4 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(20)` | NO | — | — |

**Primary key:** `code`

### `stkandprofit`

**Module:** Reports  
**Purpose:** Stock-and-profit snapshot table.  
**Rows in dump:** 1  
**Referenced by:** `Support/SecondaryDatabaseSync`, `Http/Controllers/AccountMasterController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/SalesBillConfirmationController`, `Http/Controllers/PurchaseBillConfirmationController`, `Http/Controllers/OrderBillController`, `Http/Controllers/OrderSaleController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `stkvalue` | `DECIMAL(9,2)` | YES | — | — |
| `profit` | `DECIMAL(9,2)` | YES | — | — |
| `note` | `VARCHAR(10)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `docno` | `VARCHAR(10)` | YES | — | — |

### `stktype`

**Module:** Masters  
**Purpose:** Stock type master.  
**Rows in dump:** 0  
**Referenced by:** `Models/StockType`, `Models/ItemStock`, `Http/Controllers/StockPeriodLedgerController`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/OrderAdvanceAfterController`, `Http/Controllers/StockController`, `Http/Controllers/PurchaseBillController`, `Http/Controllers/PurchaseReturnController`, `Http/Controllers/BarcodeSamtListController`, `Http/Controllers/PurchaseReturnRegisterController`, `Http/Controllers/RepairReceiptMemoPartyController` … +35 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(5)` | NO | — | — |
| `name` | `VARCHAR(20)` | YES | — | — |
| `def` | `SMALLINT` | YES | — | — |
| `compare` | `SMALLINT` | YES | — | — |

**Primary key:** `code`

### `suspac`

**Module:** Accounts  
**Purpose:** Suspense account master.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/SuspenseMasterController`, `Http/Controllers/SuspenseLedgerController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(5)` | NO | — | — |
| `name` | `VARCHAR(40)` | NO | — | — |

**Primary key:** `code`

### `suspentry`

**Module:** Accounts  
**Purpose:** Suspense entries.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AccountEditEntryController`, `Http/Controllers/SuspenseMasterController`, `Http/Controllers/SuspenseLedgerController`, `Http/Controllers/SuspenseEntryController`, `Http/Controllers/AdministrationController`, `Http/Controllers/PartyCodeMergeController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | NO | — | — |
| `accode` | `CHAR(10)` | YES | — | — |
| `scode` | `CHAR(5)` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `note` | `VARCHAR(50)` | YES | — | — |
| `pslno` | `DECIMAL` | YES | — | — |
| `pend` | `CHAR(1)` | YES | — | — |
| `ttype` | `CHAR(1)` | YES | — | — |
| `vchno` | `VARCHAR(10)` | YES | — | — |

**Primary key:** `slno`

### `testdet`

**Module:** Purity  
**Purpose:** Purity testing detail.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/PurityTestingController`, `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `customer` | `VARCHAR(40)` | YES | — | — |
| `purityinperc` | `DECIMAL(5,2)` | YES | — | — |
| `purityinct` | `DECIMAL(5,2)` | YES | — | — |
| `rcvdon` | `DATE` | YES | — | — |
| `testedon` | `DATE` | YES | — | — |
| `otherinfo` | `VARCHAR(30)` | YES | — | — |
| `rcvdwgt` | `DECIMAL(10,3)` | YES | — | — |
| `typeofsample` | `VARCHAR(40)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |

**Primary key:** `slno`

### `userd`

**Module:** Security  
**Purpose:** Per-user granted menu permissions (`code` + `menuitem`).  
**Rows in dump:** 109  
**Referenced by:** `Models/UserM`, `Models/UserPermission`, `Http/Controllers/NativeDashboardController`, `Http/Controllers/CompanySelectController`, `Http/Controllers/UserAccessController`, `Http/Controllers/AdminController`, `Http/Controllers/SalesBillController`, `Http/Controllers/NativeAuthController`, `Http/Controllers/PaymentConfirmationController`, `Http/Controllers/OrderSaleController`, `Http/Controllers/KuriCollectionController`, `Http/Middleware/CheckMenuAccess`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `menuitem` | `VARCHAR(100)` | YES | — | — |

### `userhist`

**Module:** Security  
**Purpose:** User login/logout history (date, time, IP, user agent).  
**Rows in dump:** 13,557  
**Referenced by:** `Models/UserM`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/CustomerReportsController`, `Http/Controllers/CompanySelectController`, `Http/Controllers/UserAccessController`, `Http/Controllers/AdministrationController`, `Http/Controllers/NativeAuthController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `time1` | `TIME` | YES | — | — |
| `time2` | `TIME` | YES | — | — |

### `userm`

**Module:** Security  
**Purpose:** User master (`code`, `name`, `pcode` = legacy FoxPro-encrypted password).  
**Rows in dump:** 4  
**Referenced by:** `Models/UserM`, `Models/UserAccess`, `Http/Controllers/OwnerAppApiController`, `Http/Controllers/CompanySelectController`, `Http/Controllers/AdminController`, `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/NativeAuthController`, `Http/Controllers/OrderSaleController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `name` | `VARCHAR(30)` | NO | — | — |
| `pcode` | `VARCHAR(15)` | NO | — | — |
| `maxcredit` | `DECIMAL(10,2)` | YES | — | — |
| `maxdisc` | `DECIMAL(10,2)` | YES | — | — |
| `minvaperc` | `DECIMAL(8,3)` | YES | — | — |
| `maxadjwgtbc` | `DECIMAL(8,3)` | YES | — | — |
| `maxdiscperc` | `DECIMAL(6,2)` | YES | — | — |

**Primary key:** `code`

### `wastage`

**Module:** Masters  
**Purpose:** Legacy wastage lookup.  
**Rows in dump:** 16  
**Referenced by:** `Enums/Permission`, `Models/PartyMCTable`, `Http/Controllers/GoldsmithTransactionController`, `Http/Controllers/OrderEnquiryController`, `Http/Controllers/VACheckListController`, `Http/Controllers/RepairReturnController`, `Http/Controllers/StockSummaryRateWiseController`, `Http/Controllers/GoldsmithTransactionsController`, `Http/Controllers/OrderEntryReportController`, `Http/Controllers/SalesReturnRegisterController`, `Http/Controllers/SalesBookReportController`, `Http/Controllers/AvgRateProfitController` … +32 more

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `cno` | `INT` | NO | — | — |
| `llimit` | `DECIMAL(7,3)` | NO | — | — |
| `ulimit` | `DECIMAL(7,3)` | NO | — | — |
| `wastage` | `DECIMAL(7,3)` | YES | — | — |

**Primary key:** `llimit`

### `wgtrcptpmnt`

**Module:** Accounts  
**Purpose:** Weight receipt / payment entries.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/YearEndAccountCloseController`, `Http/Controllers/WgtRcptPmntController`, `Http/Controllers/ItemReportsController`, `Http/Controllers/DepositReportController`, `Http/Controllers/AdministrationController`, `Http/Controllers/ItemAdjustmentController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `grate` | `DECIMAL(6,2)` | YES | — | — |
| `pcode` | `CHAR(10)` | YES | — | — |
| `pname` | `VARCHAR(30)` | YES | — | — |
| `icode` | `CHAR(10)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `stwgt` | `DECIMAL(8,3)` | YES | — | — |
| `stktype` | `CHAR(5)` | YES | — | — |
| `ttype` | `CHAR(1)` | YES | — | — |
| `note` | `VARCHAR(20)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `smcode` | `CHAR(10)` | YES | — | — |
| `netwgt` | `DECIMAL(10,3)` | YES | — | — |
| `finamt` | `DECIMAL(12,2)` | YES | — | — |
| `rpamt` | `DECIMAL(12,2)` | YES | — | — |
| `intperc` | `DECIMAL(5,2)` | YES | — | — |
| `intamt` | `DECIMAL(10,2)` | YES | — | — |
| `fin` | `CHAR(1)` | YES | — | — |
| `pend` | `CHAR(1)` | YES | — | — |
| `idocno` | `VARCHAR(10)` | YES | — | — |
| `touch` | `DECIMAL(5,2)` | YES | — | — |
| `ctouch` | `DECIMAL(5,2)` | YES | — | — |

**Primary key:** `slno`

### `wsaled`

**Module:** Sales  
**Purpose:** Legacy wholesale detail.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `code` | `CHAR(10)` | YES | — | — |
| `name` | `VARCHAR(30)` | YES | — | — |
| `qty` | `INT` | YES | — | — |
| `weight` | `DECIMAL(10,3)` | YES | — | — |
| `gr` | `CHAR(1)` | YES | — | — |
| `touchr` | `DECIMAL(5,2)` | YES | — | — |
| `toucha` | `DECIMAL(5,2)` | YES | — | — |
| `touchwgt` | `DECIMAL(8,3)` | YES | — | — |
| `stonewgt` | `DECIMAL(8,3)` | YES | — | — |
| `stoneprice` | `DECIMAL(8,2)` | YES | — | — |
| `wastage` | `DECIMAL(8,3)` | YES | — | — |
| `netwgt` | `DECIMAL(10,3)` | YES | — | — |
| `mcharge` | `DECIMAL(10,2)` | YES | — | — |
| `amount` | `DECIMAL(10,2)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `wgtal` | `DECIMAL(8,3)` | YES | — | — |
| `cost` | `DECIMAL(8,2)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |
| `wastage2` | `DECIMAL(8,3)` | YES | — | — |
| `adjamt` | `DECIMAL(10,2)` | YES | — | — |

### `wsalem`

**Module:** Sales  
**Purpose:** Legacy wholesale header.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `tdate` | `DATE` | YES | — | — |
| `docno` | `VARCHAR(10)` | YES | — | — |
| `ccode` | `CHAR(10)` | YES | — | — |
| `cname` | `VARCHAR(30)` | YES | — | — |
| `amttr` | `DECIMAL(10,2)` | YES | — | — |
| `amttg` | `DECIMAL(10,2)` | YES | — | — |
| `amtpaid` | `DECIMAL(10,2)` | YES | — | — |
| `amtrcvd` | `DECIMAL(10,2)` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `grate` | `DECIMAL(6,2)` | YES | — | — |
| `srate` | `DECIMAL(6,2)` | YES | — | — |
| `pend` | `SMALLINT` | YES | — | — |
| `ttype` | `CHAR(1)` | YES | — | — |

**Primary key:** `slno`

### `wsrefinery`

**Module:** Refinery  
**Purpose:** Legacy refinery worksheet.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `slno` | `DECIMAL` | NO | — | — |
| `docno` | `CHAR(10)` | YES | — | — |
| `tdate` | `DATE` | YES | — | — |
| `icode` | `CHAR(10)` | YES | — | — |
| `touch` | `DECIMAL(6,2)` | YES | — | — |
| `masswgt` | `DECIMAL(10,3)` | YES | — | — |
| `standwgt` | `DECIMAL(10,3)` | YES | — | — |
| `wrktouch` | `DECIMAL(6,2)` | YES | — | — |
| `wrkwgt` | `DECIMAL(10,3)` | YES | — | — |
| `wrkdiff` | `DECIMAL(8,3)` | YES | — | — |
| `actualdiff` | `DECIMAL(8,3)` | YES | — | — |
| `sno` | `SMALLINT` | YES | — | — |
| `control` | `SMALLINT` | YES | — | — |
| `gr` | `CHAR(1)` | YES | — | — |
| `mark` | `CHAR(1)` | YES | — | — |

### `wstg`

**Module:** Masters  
**Purpose:** Legacy wastage table.  
**Rows in dump:** 0  
**Referenced by:** _none_

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `cno` | `INT` | NO | — | — |
| `llimit` | `DECIMAL(7,3)` | YES | — | — |
| `ulimit` | `DECIMAL(7,3)` | YES | — | — |
| `wastage` | `DECIMAL(7,3)` | YES | — | — |

### `wstgtable`

**Module:** Masters  
**Purpose:** Wastage table.  
**Rows in dump:** 0  
**Referenced by:** `Http/Controllers/AdministrationController`, `Http/Controllers/SalesBillController`, `Http/Controllers/WastageTableController`, `Http/Controllers/ItemPurityTypeController`, `Http/Controllers/ItemMasterController`

| Column | Type | Null | Default | Extra |
|---|---|---|---|---|
| `code` | `CHAR(10)` | NO | — | — |
| `weight1` | `DECIMAL(9,3)` | YES | — | — |
| `weight2` | `DECIMAL(9,3)` | YES | — | — |
| `wastage` | `DECIMAL(9,3)` | YES | — | — |
| `perc` | `DECIMAL(5,2)` | YES | — | — |
| `iqtype` | `VARCHAR(10)` | YES | — | — |

