/**
 * Browser smoke test.
 *
 * Signs in and walks the migrated screens against a real backend, checking that each
 * renders rows rather than an error state, and reporting any console or network failure.
 *
 *   cd frontend && npm run dev          # front end on :5173
 *   cd backend  && php artisan serve    # API on :8000
 *   npm install playwright && node tools/browser-smoke.mjs
 *
 * Set SMOKE_USER / SMOKE_PASSWORD for the account to sign in with, and
 * PLAYWRIGHT_CHROMIUM for a browser outside Playwright's own download path.
 */
import { chromium } from 'playwright';

const base = process.env.SMOKE_BASE_URL || 'http://127.0.0.1:5173';
const user = process.env.SMOKE_USER || 'ADMIN';
const password = process.env.SMOKE_PASSWORD;
const shots = process.env.SMOKE_SHOTS || '/tmp/erp-smoke';

if (!password) {
  console.error('Set SMOKE_PASSWORD to the password of the account to sign in with.');
  process.exit(2);
}

const SCREENS = [
  ['item-groups', '/groups', 'table'],
  ['items', '/item-master', 'table'],
  ['accounts', '/accounts/master/account', 'table'],
  ['customers', '/customer?type=C', 'table'],
  ['suppliers', '/customer?type=S', 'table'],
  ['sales-register', '/sales-bill', 'table'],
  ['purchase-register', '/purchase-bill', 'table'],
  ['reports', '/reports', 'a[href^="/reports/view"]'],
  ['purity-types', '/purity-type', 'table'],
  ['salesmen', '/sales-man', 'table'],
  ['counters', '/counters', 'table'],
  ['stock-types', '/stocktype', 'table'],
];

const problems = [];
const browser = await chromium.launch(
  process.env.PLAYWRIGHT_CHROMIUM ? { executablePath: process.env.PLAYWRIGHT_CHROMIUM } : {},
);
const page = await browser.newPage({ viewport: { width: 1440, height: 900 } });

page.on('pageerror', (e) => problems.push(`page error: ${e.message}`));
page.on('console', (m) => {
  if (m.type() === 'error' && !m.text().includes('ERR_CONNECTION')) problems.push(`console: ${m.text()}`);
});
page.on('response', (r) => {
  // A 403 is a legitimate answer for a screen the account is not granted.
  if (r.status() >= 500 || r.status() === 404) problems.push(`${r.status()} ${r.url()}`);
});

await page.goto(`${base}/login`, { waitUntil: 'networkidle' });
await page.fill('input[autocomplete="username"]', user);
await page.fill('input[type="password"]', password);
await page.click('button[type="submit"]');
await page.waitForURL('**/dashboard', { timeout: 30000 });
await page.waitForSelector('aside nav button', { timeout: 30000 });
await page.waitForTimeout(2500);
await page.screenshot({ path: `${shots}/dashboard.png` });

const cards = await page.locator('main .panel').count();
console.log(`dashboard: ${cards} cards`);

let failures = 0;
for (const [name, path, selector] of SCREENS) {
  await page.goto(base + path, { waitUntil: 'networkidle' });
  const found = await page.waitForSelector(selector, { timeout: 20000 }).then(() => true).catch(() => false);
  const heading = await page.locator('h1').first().innerText().catch(() => '(no heading)');
  const denied = await page.locator('text=Access denied').count();
  const rows = await page.locator('tbody tr').count();

  await page.screenshot({ path: `${shots}/${name}.png` });

  if (!found && denied === 0) {
    failures++;
    console.log(`FAIL  ${path} — "${heading}" did not render ${selector}`);
  } else {
    console.log(`ok    ${path} — "${heading}" ${denied ? '(access denied)' : `${rows} rows`}`);
  }
}

await browser.close();

const unique = [...new Set(problems)];
if (unique.length > 0) {
  console.log(`\n${unique.length} console/network problem(s):`);
  for (const p of unique.slice(0, 20)) console.log('  ', p);
}

process.exit(failures > 0 || unique.length > 0 ? 1 : 0);
