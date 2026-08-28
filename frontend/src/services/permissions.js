/**
 * Front-end permission checks.
 *
 * These decide what is *rendered*. They are not a security boundary — every
 * endpoint is independently guarded by ApiPermissionGuard on the server, and §9
 * of the migration brief is explicit that hiding a button is not enough. Their
 * job is to keep users out of screens that would only return 403.
 */

/** Superusers carry the single wildcard grant issued by the API. */
export function hasPermission(user, code) {
  if (!user) return false;
  if (!code) return true;
  const granted = user.permissions ?? [];
  if (granted.includes('*')) return true;
  return granted.includes(String(code).toUpperCase());
}

export function hasAny(user, codes = []) {
  if (codes.length === 0) return true;
  return codes.some((code) => hasPermission(user, code));
}

/**
 * A read-only user may open anything they are granted but may not write. The
 * server enforces the same rule on every write verb.
 */
export function canWrite(user) {
  return Boolean(user) && !user.readonly;
}

/**
 * Behavioural flags (`ALLOWSALESCANCELLATION`, `AFTERDATE`, `SHOWPARTYBAL`, …) live
 * in the same grant list as the MDI_* screen permissions. Several are phrased as
 * prohibitions — `AFTERDATE` means *don't* allow after-date entry — so they are
 * read through named helpers rather than checked inline, where the negation is
 * easy to get backwards.
 */
export const flag = {
  isDenied: (user, code) => hasPermission(user, code),
  isAllowed: (user, code) => hasPermission(user, code),
};

export const FLAGS = {
  NO_AFTER_DATE: 'AFTERDATE',
  NO_PREVIOUS_DATE: 'PREVIOUSDATE',
  NO_PREVIOUS_OR_AFTER_DATE: 'PREVIOUSANDAFTERDATE',
  NO_CREDIT: 'CREDIT',
  NO_MASTER_EDIT: 'MASTEREDIT',
  NO_MASTER_DELETE: 'MASTERDELETE',
  NO_MASTER_OPENING_EDIT: 'MASTEROBEDIT',
  NO_JOURNAL_ALTER: 'JOURNALALTER',
  ALLOW_SALES_CANCELLATION: 'ALLOWSALESCANCELLATION',
  ALLOW_ESTIMATE_CANCELLATION: 'ALLOWESTIMATECANCELLATION',
  ALLOW_PURCHASE_CONFIRMATION: 'ALLOWPURCHASECONFIRMATION',
  ALLOW_PAYMENT_CONFIRMATION: 'ALLOWPMNTCONFIRMATION',
  SHOW_PARTY_BALANCE: 'SHOWPARTYBAL',
  SHOW_DISCOUNT_IN_RECEIPT: 'SHOWDISCINRCPT',
  SHOW_DISCOUNT_IN_PAYMENT: 'SHOWDISCINPMNT',
  BARCODE_STATUS_EDIT: 'BCSTATUSEDIT',
  BARCODE_DETAILS_EDIT: 'BCDETAILSEDIT',
  BARCODE_DETAILS_DELETE: 'BCDETAILSDELETE',
  ADMIN_BUTTON: 'ADMINBUTTON',
  READ_ONLY: 'READONLY',
};

/**
 * Whether a transaction date is permitted for this user.
 * Mirrors the legacy AFTERDATE / PREVIOUSDATE / PREVIOUSANDAFTERDATE flags, which
 * are *prohibitions*: holding the grant means the entry is blocked.
 */
export function isDateAllowed(user, isoDate, today = new Date()) {
  if (!isoDate) return { allowed: true };

  const value = new Date(`${isoDate}T00:00:00`);
  const start = new Date(today.getFullYear(), today.getMonth(), today.getDate());
  if (Number.isNaN(value.getTime())) return { allowed: true };

  const isFuture = value > start;
  const isPast = value < start;

  const blockBoth = hasPermission(user, FLAGS.NO_PREVIOUS_OR_AFTER_DATE);
  const blockAfter = blockBoth || hasPermission(user, FLAGS.NO_AFTER_DATE);
  const blockPrevious = blockBoth || hasPermission(user, FLAGS.NO_PREVIOUS_DATE);

  if (isFuture && blockAfter) {
    return { allowed: false, reason: 'Your account cannot make entries dated after today.' };
  }
  if (isPast && blockPrevious) {
    return { allowed: false, reason: 'Your account cannot make back-dated entries.' };
  }
  return { allowed: true };
}
