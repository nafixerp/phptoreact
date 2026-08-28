/**
 * Number, weight and date formatting.
 *
 * The rule that matters here is §66: never let display formatting change a stored
 * value. Every function takes a value and returns a *string* for display; nothing
 * in this file is used to compute a figure that is sent back to the server.
 *
 * Precision comes from the API (`/meta/config` → `precision`), which reports the
 * actual column scales: amounts 2, weights 3.
 */

const DEFAULT_PRECISION = { amount: 2, weight: 3, rate: 2, percent: 2, touch: 3 };

let precision = { ...DEFAULT_PRECISION };
let locale = 'en-IN';
let currencySymbol = '₹';
let numberFormat = 'indian';

/** Applied once from /meta/config when the session starts. */
export function configureFormatting(config) {
  if (!config) return;
  precision = { ...DEFAULT_PRECISION, ...(config.precision ?? {}) };
  currencySymbol = config.currency?.currency_symbol ?? currencySymbol;
  numberFormat = config.currency?.number_format ?? numberFormat;
  locale = numberFormat === 'indian' ? 'en-IN' : 'en-US';
}

export function getPrecision() {
  return precision;
}

function toNumber(value) {
  if (value === null || value === undefined || value === '') return null;
  const n = typeof value === 'number' ? value : Number(String(value).replace(/,/g, ''));
  return Number.isFinite(n) ? n : null;
}

/** Money, grouped in the configured convention (Indian lakh/crore by default). */
export function money(value, { blankOnZero = false, sign = false } = {}) {
  const n = toNumber(value);
  if (n === null) return '';
  if (blankOnZero && n === 0) return '';
  const text = n.toLocaleString(locale, {
    minimumFractionDigits: precision.amount,
    maximumFractionDigits: precision.amount,
  });
  return sign && n > 0 ? `+${text}` : text;
}

export function currency(value, options) {
  const text = money(value, options);
  return text === '' ? '' : `${currencySymbol} ${text}`;
}

/** Metal weight — three decimals, matching DECIMAL(10,3). */
export function weight(value, { blankOnZero = false } = {}) {
  const n = toNumber(value);
  if (n === null) return '';
  if (blankOnZero && n === 0) return '';
  return n.toLocaleString(locale, {
    minimumFractionDigits: precision.weight,
    maximumFractionDigits: precision.weight,
  });
}

export function quantity(value, { blankOnZero = false } = {}) {
  const n = toNumber(value);
  if (n === null) return '';
  if (blankOnZero && n === 0) return '';
  return n.toLocaleString(locale, { maximumFractionDigits: 3 });
}

export function percent(value) {
  const n = toNumber(value);
  if (n === null) return '';
  return `${n.toLocaleString(locale, {
    minimumFractionDigits: 0,
    maximumFractionDigits: precision.percent,
  })}%`;
}

/**
 * Ledger amounts carry their side in the sign: negative is debit, positive is
 * credit (docs/accounting-posting-logic.md). Displaying a bare negative number
 * would misread as "minus"; accountants read Dr/Cr.
 */
export function ledgerAmount(value) {
  const n = toNumber(value);
  if (n === null) return { text: '', side: '', value: 0 };
  return {
    text: money(Math.abs(n)),
    side: n < 0 ? 'Dr' : n > 0 ? 'Cr' : '',
    value: n,
  };
}

/**
 * Dates.
 *
 * The API always exchanges `YYYY-MM-DD`. Display uses `DD/MM/YYYY`, the format the
 * existing screens use and the one Indian users read. Parsing is done by splitting
 * the ISO string rather than `new Date(...)`, because that constructor applies the
 * browser's timezone and can shift a transaction date across midnight (§65).
 */
export function displayDate(iso) {
  if (!iso) return '';
  const [datePart] = String(iso).split(/[T ]/);
  const [y, m, d] = datePart.split('-');
  if (!y || !m || !d) return String(iso);
  return `${d}/${m}/${y}`;
}

export function displayDateTime(iso) {
  if (!iso) return '';
  const [datePart, timePart = ''] = String(iso).split(/[T ]/);
  const date = displayDate(datePart);
  const time = timePart.slice(0, 5);
  return time ? `${date} ${time}` : date;
}

/** `DD/MM/YYYY` → `YYYY-MM-DD`, for values typed by hand. */
export function toIsoDate(text) {
  if (!text) return '';
  const value = String(text).trim();
  if (/^\d{4}-\d{2}-\d{2}$/.test(value)) return value;
  const m = value.match(/^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$/);
  if (!m) return '';
  const [, d, mo, y] = m;
  return `${y}-${mo.padStart(2, '0')}-${d.padStart(2, '0')}`;
}

/** Today, in the local calendar — not UTC (§65). */
export function todayIso() {
  const now = new Date();
  const pad = (n) => String(n).padStart(2, '0');
  return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
}

export function firstOfMonthIso() {
  const now = new Date();
  const pad = (n) => String(n).padStart(2, '0');
  return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-01`;
}

/**
 * Round the way PHP's `round()` does, which is what the server will do before storing.
 *
 * Two traps, both of which this avoids:
 *
 *   `Math.round(x * 100) / 100` — 1.005 * 100 is 100.49999999999999 in binary floating
 *   point, so this returns 1.00.
 *
 *   `Number(x.toFixed(2))` — no better: (1.005).toFixed(2) is also "1.00", because 1.005
 *   is stored as 1.00499999999999989.
 *
 * Shifting through exponential notation operates on the *decimal* representation, so
 * `Number('1.005e2')` is exactly 100.5. Rounding is half-away-from-zero to match PHP;
 * `Math.round` alone rounds -2.5 to -2, which would disagree with the server on a
 * negative amount — and in this schema a negative amount is a debit.
 */
export function roundTo(value, places = 2) {
  const n = toNumber(value);
  if (n === null) return 0;
  if (!Number.isFinite(n)) return 0;

  const shifted = Number(`${n}e${places}`);
  if (!Number.isFinite(shifted)) return n;

  const rounded = shifted < 0 ? -Math.round(-shifted) : Math.round(shifted);

  return Number(`${rounded}e-${places}`);
}

export function roundAmount(value) {
  return roundTo(value, precision.amount);
}

export function roundWeight(value) {
  return roundTo(value, precision.weight);
}
