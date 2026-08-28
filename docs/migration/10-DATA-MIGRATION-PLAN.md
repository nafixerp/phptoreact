# 10 — Data Migration Plan

## The short version

**No data migration is required to run this system.** The API reads and writes the existing
production schema unchanged: same 125 tables, same columns, same keys, same sign
conventions. The 33 Laravel migrations in `backend/database/migrations` are the ones that
already shipped with the application, plus three added here — all additive.

What follows is the procedure for the things that *do* need a change, and the verification
that proves nothing moved when it should not have.

---

## 1. What this migration adds to the schema

| Migration | Change | Reversible |
|---|---|---|
| `2026_08_28_000001_create_personal_access_tokens_table` | New table. API bearer tokens, on the primary database only. | Yes — drop it |
| `2026_08_28_000002_create_audit_log_table` | New table. Structured before/after audit alongside the existing `delpart`. | Yes — drop it |
| `2026_08_28_000003_add_report_indexes_to_legacy_tables` | Four indexes: `daybook(tdate,accode)`, `daybook(tdate,control)`, `salesm(tdate,control)`, `purchasem(tdate,control)`. | Yes — drop them |

Nothing is renamed, dropped, retyped or moved. Two pre-existing migrations were made
*safer* (`hasTable` guard, NULL normalisation) so they can run at all — see defects D10, D11.

## 2. Procedure

### Stage 1 — Back up

```bash
mysqldump --single-transaction --routines --triggers --events \
  --databases goldapp > backup-$(date +%Y%m%d-%H%M%S).sql
```

Verify the dump before going further:

```bash
grep -c '^CREATE TABLE' backup-*.sql     # expect 125
tail -1 backup-*.sql                      # expect "Dump completed"
```

Take the same dump for every company database. `SELECT SCHEMA_NAME FROM
information_schema.SCHEMATA` lists them; a company database is one containing `userm`.

### Stage 2 — Record the before state

Run `tools/reconcile.php --before` (see §4). It writes a JSON snapshot of row counts,
control totals and financial balances. Keep it — it is the baseline every later check
compares against.

### Stage 3 — Apply

```bash
cd backend
cp .env.example .env && php artisan key:generate
# set DB_DATABASE to the PRIMARY company database
php artisan migrate --force
```

Repeat per company database, changing `DB_DATABASE`. `personal_access_tokens` is only
needed on the primary, but creating it everywhere is harmless.

### Stage 4 — Verify

```bash
php tools/reconcile.php --after --baseline before.json
```

It fails loudly on any difference. What it checks is in §4.

### Stage 5 — Roll back, if needed

```sql
DROP TABLE IF EXISTS personal_access_tokens;
DROP TABLE IF EXISTS audit_log;
DROP INDEX idx_daybook_tdate_accode   ON daybook;
DROP INDEX idx_daybook_tdate_control  ON daybook;
DROP INDEX idx_salesm_tdate_control   ON salesm;
DROP INDEX idx_purchasem_tdate_control ON purchasem;
DELETE FROM migrations WHERE migration LIKE '2026_08_28_%';
```

Or `php artisan migrate:rollback --step=3`. Because every change is additive, rollback needs
no data restore — the backup is insurance, not the plan.

## 3. Permission data — the one migration that *is* required

Defect **D3**: production `userd` holds PowerBuilder menu identifiers, not the `MDI_*` codes
this application checks. Until that is translated, every non-superuser gets 403 — in the old
system as much as the new one.

Two ways forward:

**A. Re-grant through the UI.** Open Provide Access, tick each user's screens, save. Correct,
and slow for a user with many grants.

**B. Translate the existing grants.** The obsolete identifiers are structured, so the mapping
is mechanical. The ones present in the supplied dump:

| Legacy identifier | `MDI_*` equivalent |
|---|---|
| `m_tran_purch_edit`, `m_tran_purch_cancel` | `MDI_PURCHASE_BILL` |
| `m_tran_sale_cancel` | `MDI_SALES_BILL_CANCEL` |
| `m_tran_sret_edit`, `m_tran_sret_cancel` | `MDI_SALES_RETURN` |
| `m_tran_pret_edit`, `m_tran_pret_cancel` | `MDI_PURCHASE_RETURN` |
| `m_tran_acct_edit` | `MDI_ACCOUNTS_EDIT_ENTRY` |
| `m_tran_order_cancel`, `m_tran_order_editordersale` | `MDI_ORDER_BILL`, `MDI_ORDER_SALE` |
| `m_tran_itemadj_*` | `MDI_ITEM_ADJUSTMENT` |
| `m_tran_loan_edit`, `m_tran_loan_cancel` | `MDI_GOLD_LOAN` |
| `m_tran_smith_edit` | `MDI_GOLDSMITH_TRANSACTIONS` |
| `m_tran_refinry_edit` | `MDI_REFINERY_BILL` |
| `m_tran_purity_edit`, `m_tran_purity_cancel` | `MDI_PURITY_TESTING` |
| `m_tran_deposit_edit`, `m_tran_deposit_cancel` | `MDI_PARTY_WGT_DEPOSIT` |
| `m_trn_jewl_edit` | `MDI_JEWELLERY_TRANSACTIONS` |
| `m_trn_remk_*` | `MDI_REPAIR_SMITH_MEMO`, `MDI_REPAIR_ISSUE_MEMO_PARTY` |
| `m_trn_fin_edit`, `m_trn_fin_cancel` | `MDI_KURI_FINISH` |
| `m_trn_partydep_*` | `MDI_PARTY_WGT_DEPOSIT` |
| `m_trans_dmdpuredit`, `m_trans_dmdpret_edit` | `MDI_DIAMOND_PURCHASE_BILL`, `MDI_DIAMOND_PURCHASE_RETURN` |
| `m_trans_oip_*`, `m_trans_ois_*` | `MDI_OTHER_ITEM_TRANS` |
| `m_tran_modltran_cancel` | `MDI_MODEL_MASTER` |
| `m_reprt_stkledger_*` | `MDI_STOCK_PERIOD_LEDGER` |
| `m_mast_users_provideaccess` | `MDI_USER_ACCESS` |
| `m_daylock` | *no equivalent* — `daylock` is unused (defect D15) |

**Behavioural flags are already correct and must be left alone**: `AFTERDATE`, `CREDIT`,
`ADMINBUTTON`, `READONLY`, `ALLOWBCDETEDITINSALES`, `BCSTATUSEDIT`, `BCDETAILSEDIT`,
`BCDETAILSDELETE`, `ITEMADJDIFFTYPE`, `ITEMADJUSTMENTINSALES`, `KURICOLLNEDIT`,
`ALLOWPREVNEXTBUTTONSINSALES`. The Laravel code reads these by name and they work today.

Translate on a copy first, then diff each user's resulting screen list against what they can
actually do today. Getting this wrong locks people out of their job.

## 4. Verification

`tools/reconcile.php` compares a database against a baseline snapshot. Run it before and
after any schema change, and after any data move between systems.

| Check | Assertion |
|---|---|
| **Row counts** | Every one of the 125 tables has the same count as the baseline |
| **Ledger balance** | `SUM(daybook.amount) = 0` overall, and per `slno` group |
| **Trial balance** | Total debit = total credit, and both equal the baseline |
| **Cash balance** | `CASH` opening + movement equals the baseline |
| **Party balances** | Receivable and payable totals, and the party counts behind them |
| **Sales control totals** | Bills, gross, tax, discount and net per month |
| **Purchase control totals** | Same, per month |
| **Stock** | Quantity and weight per item |
| **Orphan postings** | No `daybook.accode` that has no `accountm` row |
| **Orphan documents** | No `salesd` without its `salesm`, and so on for each detail table |

Anything non-zero is reported with the `slno` or code involved, so it can be traced.

## 5. If the schema ever does have to change

Not needed today. If it becomes necessary:

1. Back up, and verify the backup restores.
2. Write the migration additively — add a column, backfill, switch reads, and only then stop
   writing the old one. Never rename in place.
3. Snapshot with `--before`.
4. Apply on a restored copy first, and time it. `daybook`, `barcode` and `clients` are the
   large tables.
5. Reconcile with `--after`.
6. Compare a sample of reports between the two systems — the same periods, the same filters.
7. Only then schedule the production window, with the rollback script already written.
