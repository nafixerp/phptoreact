# Remaining Work

What is left to take this from *working end to end* to *fully migrated and verified*, in
the order it should be tackled. Estimates are rough and assume familiarity with the domain.

The scale is the point: the application being migrated is **~225,000 lines** — 220
controllers (105,609 lines), 315 Blade views (117,997 lines), 1,075 routes, 125 tables,
373 screens, 122 reports. What exists today is a complete, guarded API over all of it plus
a React application covering the foundation and the highest-traffic screens.

---

## 1. Operational blockers — do these before any rollout

These are not migration tasks; they are conditions the existing system is already in.
Full detail in [`docs/migration/11-KNOWN-DEFECTS.md`](docs/migration/11-KNOWN-DEFECTS.md).

| # | Task | Why it blocks |
|---|---|---|
| 1.0 | **Rotate the leaked SSH key** (D16) | A private key was committed to this repository and is in its history and on the remote. It has been removed from the working tree, which does **not** end the exposure. Rotate it, audit where it was authorised, then purge the history. Do this first — it is the only item here that is actively exploitable by anyone who has ever cloned the repository. |
| 1.1 | **Populate `userd` with `MDI_*` grants** (D3) | The production `userd` holds obsolete PowerBuilder codes. Until it is translated, every non-superuser gets 403 on every screen — in the old system as much as the new one. A `m_*` → `MDI_*` mapping is in `docs/migration/10-DATA-MIGRATION-PLAN.md`. |
| 1.2 | **Decide on `API_REQUIRE_USER_CODE`** (D1) | Login currently accepts a password with no user code. Turning this on is a one-line change and a communication exercise. |
| 1.3 | **Plan the password re-hash** (D2) | Passwords are reversibly encrypted. The transparent-upgrade path is designed but needs a column widening and a rollout window. |
| 1.4 | **Confirm the maintenance scripts stay out of the document root** (D4) | They were moved to `legacy-maintenance-scripts/`. Any deployment script that copies the repository wholesale into a served directory would undo that. |
| 1.5 | **Tidy blank sales bills** | The production data holds one bill with a number, no amount and no lines. Harmless, but each one consumes a number in a sequence expected to be gapless. `AccountingPostingTest` reports the rate. |

## 2. Reconcile the remaining modules

The pattern is established by Day Book and Account Ledger: run the original, run the new
one, compare the rendered figures, and commit the comparison as a test.

| Module | What to reconcile |
|---|---|
| Trial balance, P&L, balance sheet | Total debit = total credit, and each equals the pre-migration figure |
| Stock valuation | Closing stock by item and by counter, against the stock register |
| Customer and supplier ledgers | Closing balance per party |
| GST returns | Taxable value, CGST/SGST/IGST per rate slab, per period |
| Sales / purchase registers | Row count, quantity, taxable value, tax, discount, net — per month |
| Chit (kuri) schemes | Collection totals and maturity liability |

Roughly a day per module, most of it in agreeing what "the same" means at the edges.

## 3. React pages for the remaining screens

154 screens still open the original inside the shell. They work, and they are
permission-guarded, but they are not React.

Priority order, by how much they are used:

1. **Sales bill entry** — the busiest screen in the business. 5,891 lines in the original
   controller; the master-detail grid, old-gold exchange, barcode scanning, payment split
   and the recalculation sequence all have to behave identically. The API already exposes
   `POST /transactions/sales-bills/recalculate` precisely so the React grid can show the
   *server's* arithmetic rather than a second implementation of it (§14).
2. **Purchase bill entry**, then sales/purchase returns.
3. **Receipt / payment / journal entry forms** — smaller, and the posting rules are
   documented in `docs/accounting-posting-logic.md`.
4. **Item and party create/edit forms** — the list views exist; the forms are the work.
   `items` has 73 columns and a 50-field payload map.
5. **Order management** (12 screens), **goldsmith** (7), **barcode** (6).
6. The long tail: repair, refinery, chit, gold loan, staff, branch.

## 4. Report-specific pages

The generic viewer renders all 122 reports from the data their own SQL produces, which is
correct but plain. Reports whose layout carries meaning deserve their own component:

- Day Book — five distinct forms, each a different shape
- Ledgers — running balance, Dr/Cr columns, opening and closing lines
- Financial statements — grouped, indented, with subtotals
- Stock register — weight and quantity columns side by side

## 5. Printing and PDF

The original prints through the browser from dedicated Blade templates; there is no PDF
library. Preserved as-is. Still to do:

- React print views for invoice, receipt, payment voucher, delivery note and statement,
  matching the existing layouts field for field
- Thermal (80 mm) variants where the original has them
- Optionally, server-side PDF — additive, not a replacement, since the browser path is what
  users know

## 6. Import / export

CSV export works for every report. Still to do: the Excel exports and the CSV *imports*
(template download, preview, per-row error reporting, success/failure counts) that §22
calls for. The original's import paths are in `NativeCustomerController::importCsv` and
`AdministrationController`.

## 7. Tests

Present: **106 tests, 3,077 assertions** — authorization coverage over all 820 routes,
master CRUD guards, the accounting invariants, Day Book and Account Ledger equivalence, and
the front-end formatting and permission logic.

To add:
- **Write-path posting tests.** The current accounting tests assert invariants over
  existing data. What is missing is creating a sale, a purchase, a receipt and a payment
  through the API and asserting the resulting `slno` group has the expected accounts,
  signs and round-off leg. That needs a disposable database seeded with a minimal chart of
  accounts — the fixture work is most of the effort.
- **Cancellation tests.** A cancelled bill must reverse stock, ledger, tax and loyalty
  atomically, and write the audit rows.
- **Idempotency test.** The same `X-Idempotency-Key` posted twice must produce one voucher.
- **Component tests.** `DataTable` sorting and paging callbacks, `AsyncSelect` keyboard
  navigation, `Modal` focus trap, and the unsaved-changes guard.

## 8. Performance

Two reports were batched, with output proven identical. Others were not profiled. The known
outstanding item is **D8**: the `TRIM()`-on-both-sides join to `accountm` in the Account
Ledger, worth roughly 10 seconds on a one-month ledger. Fixing it requires giving the
opposite-leg query an explicit order, which changes narration text and so needs a decision
rather than a patch.

## 9. Not started

Deliberately, and listed so nothing is assumed:

- **Queues** — configured but unused; there are no Job classes to migrate
- **Scheduled tasks** — only `backup:auto-run` exists; it is unchanged and still runs
- **Email** — the original never sends any (two screens prepare a report and show a
  recipient address); nothing was added
- **Payment gateway, SMS** — no integration exists in the original
