# 09 — API Design

Base URL: `/api/v1`. Every response is JSON; every error is JSON.

## 1. Response envelope

Success:

```json
{ "success": true, "message": "Saved successfully", "data": { } }
```

Paginated (§98):

```json
{
  "success": true,
  "message": "Sales bill list",
  "data": [ ],
  "meta": { "current_page": 1, "last_page": 41, "per_page": 25, "total": 1016, "from": 1, "to": 25 },
  "totals": { "bills": 1016, "net_amount": 73069087, "tax_amount": 0, "discount": 23442052.5 }
}
```

`totals` covers the **whole filtered set**, not the visible page — that is what a register
footer means.

Validation failure (422):

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": { "code": ["Item Group code \"ZTEST\" already exists."] }
}
```

Other failures:

```json
{ "success": false, "message": "Access denied: you do not have the \"MDI_GROUPS\" permission." }
```

Defined once, in `App\Support\ApiResponse`.

**Exception:** the 625 mirrored endpoints under `/api/v1/legacy/` predate the envelope and
return their payload bare. The front-end client passes a response through unchanged when it
has no `success` key, so both shapes work. As each module is promoted to a first-class
resource its endpoints move out of `legacy/` and into the envelope.

## 2. Status codes

| Code | Used for |
|---|---|
| 200 | Success |
| 201 | Resource created |
| 401 | Missing, invalid or expired token |
| 403 | Authenticated but not permitted, or a read-only account attempting a write |
| 404 | Unknown endpoint or record |
| 409 | Conflict — a referential delete guard, or a duplicate idempotency key in flight |
| 422 | Validation failure |
| 429 | Rate limit (login: 10/min; password change: 6/min) |
| 500 | Unexpected error. The message is generic unless `APP_DEBUG` is on. |
| 503 | The underlying table does not exist in the selected company database |

503 is distinct from 500 on purpose: this application runs against company databases whose
schemas differ, and "this company has no `stktype` table" is not a server fault.

## 3. Authentication

Bearer tokens, issued by `POST /auth/login`, stored hashed (SHA-256) in
`personal_access_tokens`.

```
Authorization: Bearer 12|dbIHiiZRIx1gEW9FKMeuaiuffnEhavfy863uSYOBqSy4veTx
```

Three things make this fit the legacy schema:

1. **Tokens live on a pinned connection.** Each company is a separate MySQL database and the
   `mysql` connection is re-pointed per request; tokens are stored on `mysql_primary`, which
   never moves. Otherwise a token would vanish the moment a user switched company.
2. **Resolution order is token → company database → user.** `userm` lives *inside* each
   company database, so the user cannot be resolved until the database is selected.
3. **The company is a token claim, not a request parameter.** The legacy middleware took the
   database name from a query string, a Referer header or a cookie. Switching company issues
   a *new* token and revokes the old one, so an in-flight request cannot straddle two
   companies' books.

| Endpoint | Purpose |
|---|---|
| `GET /auth/bootstrap` | Public. Shop branding and company list for the login screen. |
| `POST /auth/login` | `{ code?, password, company_db?, control_level? }` → token + user + settings |
| `GET /auth/me` | Revalidate the token; returns the user, shop and currency configuration |
| `GET /auth/menu` | The navigation tree, filtered by the caller's grants |
| `GET /auth/companies` | Company databases visible to this installation |
| `POST /auth/switch-company` | New token for another company; the old one is revoked |
| `POST /auth/change-password` | Revokes every *other* session for the account |
| `POST /auth/logout` / `logout-all` | |

## 4. Authorization

Two layers, both server-side:

- **`api.auth`** resolves the token, selects the company database, and binds the user.
- **`api.permission`** resolves the required permission and checks it against `userd`.

The permission comes either from the route (`->middleware('api.permission:MDI_GROUPS')`) or,
for the mirrored endpoints, from `App\Enums\Permission::matchPermissionForRequest()` — the
same function the web middleware uses, applied to the same path. `ApiRouteGuardTest` asserts
that every mirrored route requires exactly what its web twin requires.

Read-only accounts (`userd.menuitem = 'READONLY'`) are refused every `POST`/`PUT`/`PATCH`/
`DELETE` before the controller runs.

## 5. Resource conventions

```
GET    /masters/item-groups                 list    — search, sort, paginate
GET    /masters/item-groups/options         dropdown data, capped
GET    /masters/item-groups/{code}          one record
POST   /masters/item-groups                 create
PUT    /masters/item-groups/{code}          update (full replace)
DELETE /masters/item-groups/{code}          delete, subject to referential guards
```

Parties carry the type in the path, because each type is a different permission:

```
GET /masters/parties/C     MDI_CUSTOMER
GET /masters/parties/S     MDI_SUPPLIER_MASTER
GET /masters/parties/G     MDI_GOLDSMITH_MASTER      … R, J, D, F
```

Transactions add the actions that are not CRUD:

```
GET  /transactions/sales-bills                     register, with period totals
GET  /transactions/sales-bills/{billNo}            full document
POST /transactions/sales-bills/recalculate         totals for the current lines, unsaved
POST /transactions/sales-bills                     create
PUT  /transactions/sales-bills/{billNo}            edit
POST /transactions/sales-bills/{billNo}/cancel     reverse — never a delete
POST /transactions/sales-bills/{billNo}/e-invoice  IRP JSON
```

`recalculate` exists so the React grid displays the *server's* arithmetic. A second
implementation of the wastage / making-charge / tax / round-off sequence in JavaScript is
the most likely way to introduce a silent difference (§14).

## 6. List parameters

| Parameter | Meaning |
|---|---|
| `page`, `per_page` | Paging. `per_page` is capped at 200. |
| `search` | Case-insensitive match across the resource's search columns |
| `sort`, `direction` | Sort. `sort` is resolved against a per-resource allow-list, never interpolated. |
| `from`, `to` | Date range, `YYYY-MM-DD` |
| resource-specific | `customer`, `salesman`, `group`, `purity`, `include_cancelled`, … |

Sorting and paging are always resolved in SQL. Some of these tables hold tens of thousands
of rows (`clients` 10,388; `accountm` 11,086; `barcode` 32,422).

## 7. Reports

```
GET /reports                    catalogue, filtered to the caller's grants
GET /reports/{key}              run it — filters as query parameters
GET /reports/{key}/export       the same data as CSV
```

The proxy calls the legacy controller and returns the data its Blade view would have
rendered, so the figures come from the report's own SQL. Each report's permission is
enforced per request against `config/reports.php`; the export goes through the same check,
so it is never a way around a report permission (§88).

## 8. Idempotency

Financial postings accept an idempotency key:

```
X-Idempotency-Key: 7f3c1e9a-...
```

The first request with a key runs; a repeat within 15 minutes returns the first response
with `Idempotent-Replay: true`, without touching the ledger. A key is claimed *before* the
operation and released if it throws, so a genuine failure stays retryable while a success
cannot be duplicated. A disabled Save button does not cover a retried request or a reload;
this does.

## 9. Rate limiting

`POST /auth/login` — 10/minute per IP. `POST /auth/change-password` — 6/minute.

## 10. CORS

Origins come from `FRONTEND_URLS`, comma-separated. No wildcard. In development the Vite
dev server proxies `/api`, so requests are same-origin and CORS does not apply.
