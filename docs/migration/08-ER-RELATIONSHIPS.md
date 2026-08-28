# 08 — Entity Relationship Model

The schema declares **zero foreign keys**. Every relationship below was recovered from
**624 join expressions** found across the 220 controllers (see `_joins.json` for the raw counts) plus
the column-naming conventions of the original FoxPro system.

## 1. The universal transaction key: `slno`

`slno` is a **single, application-wide serial number** shared across *every* transaction family.
It is the join key in 9 of the 10 most frequent join patterns.

```
                                 ┌───────────────────────┐
                                 │  generali.SERIALNO    │  ← next-number reservation
                                 └───────────┬───────────┘
                                             │ reconciled against MAX(slno)+1 of every
                                             │ transaction table before use
                                             ▼
              ┌──────────────────────────  slno  ──────────────────────────┐
              │                                                            │
   ┌──────────┴──────────┐                                    ┌────────────┴───────────┐
   │  Document masters   │                                    │   Accounting postings  │
   ├─────────────────────┤                                    ├────────────────────────┤
   │ salesm   (sales)    │                                    │ daybookpart  (1 header)│
   │ salesrm  (sales ret)│                                    │ daybook      (N legs)  │
   │ purchasem           │                                    │ daybookratewgt (0..1)  │
   │ purchaserm          │                                    │ pdclist  (PDC only)    │
   │ orderm   (orders)   │                                    └────────────────────────┘
   │ smithm   (goldsmith)│
   │ refinerym           │
   │ repairm             │
   │ oitemtranm (other)  │
   │ staffwgtm           │
   └─────────────────────┘
```

**Rule:** a document master row, its detail rows, and its ledger postings all carry the *same* `slno`.
Editing a document deletes and re-inserts postings for that `slno` (see `01-PROJECT-AUDIT.md` §5.6).

## 2. Master → detail (one-to-many)

Confirmed by join counts:

| Header | Detail | Key | Extra detail tables |
|---|---|---|---|
| `salesm` | `salesd` | `slno` | `spdmddet` (diamond/stone lines) |
| `salesrm` | `salesrd` | `slno` | |
| `purchasem` | `purchased` | `slno` | `purchased_dmddet` |
| `purchaserm` | `purchaserd` | `slno` | |
| `orderm` | `orderd` | `slno` | `orderdga` (gold/advance allocation), `orderdmodel`, `advafter`, `oglist` |
| `smithm` | `smithd` | `slno` | `smithnewwrk`, `smithsusp` |
| `refinerym` | `refineryd` | `slno` | `wsrefinery` (legacy) |
| `repairm` | `repaird` | `slno` | `repcompl` |
| `oitemtranm` | `oitemtrand` | `slno` | |
| `staffwgtm` | `staffwgtd` | `slno` | |
| `daybookpart` | `daybook` | `slno` | `daybookratewgt` (0..1 per `slno`) |
| `barcodedoc` | `barcode` | `docno` | `barcode_dmddet`, `barcodedmd` |
| `loan` | `loan_items` | loan no | `loan_dates`, `loancolln` |
| `itemadj` | `itemadjverify` | doc no | |
| `modelm` | `models` | model code | |
| `denom_master` | `denom_trans` | denom code | |

## 3. Party model (the single most important relationship)

```
                       ┌────────────────────────────────────┐
                       │             clients                │
                       │  code (PK, CHAR — trailing spaces) │
                       │  ctype  ← discriminator            │
                       │  accode ← link to accountm         │
                       └───────────────┬────────────────────┘
                                       │
   ctype = 'C' Customer   'S' Supplier   'G' Goldsmith   'R' Refiner
           'J' Jewellery  'D' Depositor  'F' Staff
                                       │
        ┌──────────────┬───────────────┼──────────────┬────────────────┐
        ▼              ▼               ▼              ▼                ▼
 clients_advanced  clientsgrp     clientsgs      clientspict    clients_kuridet
 (extended KYC)    (party group)  (gold scheme)  (photo)        (chit enrolment)
```

`clients` is **one table for seven party roles**, discriminated by `ctype`. `App\Enums\Permission`
maps each `ctype` to its own permission code (`MDI_CUSTOMER`, `MDI_SUPPLIER_MASTER`,
`MDI_GOLDSMITH_MASTER`, `MDI_REFINER_MASTER`, `MDI_JEWELLERY_MASTER`, `MDI_DEPOSITOR_MASTER`,
`MDI_STAFF_MASTER`) — so **one table, seven separately-permissioned master screens**.

Join evidence: `clients.code = *.smithcode` (9), `clients.accode = accountm.accode` (8),
`clients.code = *.custcode` (5).

Every party also owns a ledger account: `clients.accode → accountm.accode`.
Deleting a party is blocked while that account has `daybook` rows.

## 4. Chart of accounts (three-level hierarchy)

```
accountgbs  (balance-sheet head)        hcode
      ▲
      │ accountm.bshead → accountgbs.hcode   (asset/liability accounts only)
      │
accountg    (account group)             grcode
      ▲
      │ accountm.grcode → accountg.grcode
      │
accountm    (ledger account)            accode  ← 14 join sites
      ▲
      │ daybook.accode → accountm.accode
      │ daybook.opaccode → accountm.accode   (opposite account, for ledger display)
      │
daybook     (posting leg)               slno + sno
```

`accountm.actype1 ∈ {R, E, A, L}` (revenue, expense, asset, liability) drives P&L vs balance-sheet
placement; `actype2` marks special roles (`H` cash, `B` bank, party categories).

## 5. Item & inventory model

```
itemgrp (code) ──1:N──▶ itemsubgrp ──1:N──▶ items (code)  ← 135 join sites, the busiest table
                                              │
        ┌─────────────────────────────────────┼───────────────────────────────┐
        ▼                                     ▼                               ▼
   itemsstk                              barcode                        itemsqtype
   (aggregate stock:                (one row per physical piece:        (purity / quality)
    qty + weight per                 wgt, purity, MC, stock flag)
    item/purity/counter)                     │
                                             ▼
                                    barcode_dmddet / barcodedmd
                                    (stones set in that piece)

  Slab tables consulted during pricing:
    mctable      item/purity/weight-range → making charge
    pmctable     party-specific making charge   (overrides mctable)
    wastagetable item/purity → wastage %
    rotable      item → reorder level
    stktype      stock classification
    models / modelm  design references
```

Join evidence: `items.code = *.code` (135), `items.code = *.icode` (10), `items.icode = *.code` (8).

**Two parallel inventory systems coexist and must both be preserved:**
1. **Aggregate** — `itemsstk`, keyed by item + purity + counter, carrying quantity *and* weight.
2. **Per-piece** — `barcode`, one row per tagged physical article. Sales of barcoded items flip the
   piece's stock flag rather than decrementing a quantity.

## 6. Relationship classification (§6 of the brief)

### One-to-one
- `daybookpart.slno` ↔ `daybookratewgt.slno`
- `clients.code` ↔ `clients_advanced.code`
- `clients.code` ↔ `clientspict.code`
- `barcode.barcode` ↔ `barcodedmd.barcode`

### One-to-many (master → detail)
All pairs in §2.

### One-to-many (lookup → transaction)
- `accountm` → `daybook`, `pdclist`, `suspentry`
- `clients` → `salesm`, `purchasem`, `orderm`, `smithm`, `refinerym`, `repairm`, `loan`
- `items` → `salesd`, `purchased`, `orderd`, `barcode`, `itemsstk`, `itemadj`
- `sman` → `salesm.smcode` (8 join sites)
- `counter` → `salesm`, `itemsstk`, `barcode`
- `state` → `clients.state` (GST place-of-supply → interstate/intrastate tax)

### Many-to-many (resolved through a junction)
- `clients` ↔ `kuritype` via `clients_kuridet` (a customer joins many chit schemes)
- `clients` ↔ `items` via `pmctable` (party-specific making charges)
- `userm` ↔ permission codes via `userd`
- `clients` ↔ gold schemes via `clientsgs` (15 join sites)

### Table classification

| Class | Tables |
|---|---|
| **Transaction (header)** | `salesm`, `salesrm`, `purchasem`, `purchaserm`, `orderm`, `smithm`, `refinerym`, `repairm`, `oitemtranm`, `staffwgtm`, `daybookpart`, `loan`, `itemadj` |
| **Transaction (detail)** | `salesd`, `salesrd`, `purchased`, `purchaserd`, `orderd`, `orderdga`, `orderdmodel`, `smithd`, `refineryd`, `repaird`, `oitemtrand`, `staffwgtd`, `daybook`, `loan_items`, `spdmddet`, `purchased_dmddet`, `barcode_dmddet` |
| **Master** | `clients`, `items`, `accountm`, `accountg`, `accountgbs`, `sman`, `counter`, `incharge`, `itemgrp`, `itemsubgrp`, `itemsothers`, `stktype`, `kuritype`, `models`, `modelm`, `userm` |
| **Balance / derived** | `itemsstk`, `barcode`, `stkandprofit`, `daybookratewgt`, `cpoints` |
| **Slab / configuration** | `mctable`, `pmctable`, `wastagetable`, `wstgtable`, `rotable`, `gifttable`, `pcardtable`, `comntable`, `denom_master`, `copartylimit`, `ratesetup`, `accountgbs` |
| **Lookup** | `state`, `area`, `route`, `nationality`, `salestype`, `saletype`, `itemsqtype`, `clientsgrp`, `phoneptype`, `alloys`, `fashion` |
| **System / settings** | `generals`, `generali`, `generald`, `gensys`, `onerec`, `possys`, `apidata` |
| **Security / audit** | `userm`, `userd`, `userhist`, `delpart` |
| **History** | `ratehistory`, `staff_log`, `staffcheckin`, `userhist`, `messagetable` |

## 7. Referential rules that replace the missing foreign keys

These are enforced in controller code today and **must** be enforced by the migrated API:

| Parent | Child | Rule |
|---|---|---|
| `itemgrp.code` | `items.grpcode` | Delete blocked while any item references the group (`ItemGroupController::save`) |
| `accountg.grcode` | `accountm.grcode` | Group delete blocked while any account references it |
| `accountgbs.hcode` | `accountm.bshead` | Head delete blocked while any account references it |
| `accountm.accode` | `daybook.accode` | Account delete blocked, and `accode` becomes immutable, once postings exist |
| `clients.accode` | `accountm.accode` | Party account is created with the party; reserved/party accounts cannot be deleted from the account master |
| `daybookpart.slno` | `daybook.slno` | Every voucher header must have legs; every `slno` group must sum to zero |
| `items.code` | `barcode.icode`, `itemsstk.icode` | Item delete blocked while stock or barcodes exist |

## 8. Control level (`gilevel`) — a second dimension on every relationship

Almost every ledger query carries `WHERE control <= :gilevel`, and opening balances live in two
columns (`opbal` for level 1, `opbalb` otherwise). This is a **parallel set of books**, not a branch
system. It must be threaded through every report and posting in the migrated API; dropping it would
silently change every balance.
