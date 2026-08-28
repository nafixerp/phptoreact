import { describe, expect, it } from 'vitest';
import { canWrite, FLAGS, hasAny, hasPermission, isDateAllowed } from './permissions';

/**
 * Permission logic.
 *
 * These checks decide what is *rendered*; the server decides what is *allowed*. The tests
 * that matter here are the ones where getting it backwards would be invisible: the
 * behavioural flags are phrased as prohibitions, so holding `AFTERDATE` means the user may
 * **not** post an after-dated entry.
 */
const user = (permissions, extra = {}) => ({ code: '03', permissions, readonly: false, ...extra });

describe('hasPermission', () => {
  it('grants what the user holds', () => {
    expect(hasPermission(user(['MDI_GROUPS']), 'MDI_GROUPS')).toBe(true);
  });

  it('denies what the user does not hold', () => {
    expect(hasPermission(user(['MDI_GROUPS']), 'MDI_ITEM_MASTER')).toBe(false);
  });

  it('grants everything to a superuser, who carries a single wildcard', () => {
    expect(hasPermission(user(['*']), 'MDI_ANYTHING_AT_ALL')).toBe(true);
  });

  it('denies everyone when there is no user', () => {
    expect(hasPermission(null, 'MDI_GROUPS')).toBe(false);
    expect(hasPermission(undefined, 'MDI_GROUPS')).toBe(false);
  });

  it('treats a screen with no permission as open to any signed-in user', () => {
    expect(hasPermission(user([]), null)).toBe(true);
    expect(hasPermission(user([]), undefined)).toBe(true);
  });

  it('matches case-insensitively, because userd values arrive padded and mixed-case', () => {
    expect(hasPermission(user(['MDI_GROUPS']), 'mdi_groups')).toBe(true);
  });

  it('does not grant a permission that merely shares a prefix', () => {
    // MDI_SALES_BILL_NEW must not imply MDI_SALES_BILL_CANCEL.
    expect(hasPermission(user(['MDI_SALES_BILL_NEW']), 'MDI_SALES_BILL_CANCEL')).toBe(false);
  });
});

describe('hasAny', () => {
  it('is true when one of the codes is held', () => {
    expect(hasAny(user(['MDI_CUSTOMER']), ['MDI_SUPPLIER_MASTER', 'MDI_CUSTOMER'])).toBe(true);
  });

  it('is false when none is held', () => {
    expect(hasAny(user(['MDI_GROUPS']), ['MDI_SUPPLIER_MASTER', 'MDI_CUSTOMER'])).toBe(false);
  });

  it('treats an empty requirement as satisfied', () => {
    expect(hasAny(user([]), [])).toBe(true);
  });
});

describe('canWrite', () => {
  it('allows an ordinary account', () => {
    expect(canWrite(user(['MDI_GROUPS']))).toBe(true);
  });

  it('refuses a read-only account', () => {
    expect(canWrite(user(['MDI_GROUPS'], { readonly: true }))).toBe(false);
  });

  it('refuses when there is no user', () => {
    expect(canWrite(null)).toBe(false);
  });
});

describe('isDateAllowed', () => {
  /*
   * These flags are prohibitions. Holding AFTERDATE means the user may NOT make an entry
   * dated after today — the opposite of how the name reads.
   */
  const today = new Date(2026, 5, 15);           // 15 June 2026, local
  const yesterday = '2026-06-14';
  const tomorrow = '2026-06-16';
  const now = '2026-06-15';

  it('allows any date when the user holds no date flags', () => {
    const u = user(['MDI_SALES_BILL_NEW']);
    expect(isDateAllowed(u, yesterday, today).allowed).toBe(true);
    expect(isDateAllowed(u, now, today).allowed).toBe(true);
    expect(isDateAllowed(u, tomorrow, today).allowed).toBe(true);
  });

  it('blocks an after-dated entry for a user holding AFTERDATE', () => {
    const u = user([FLAGS.NO_AFTER_DATE]);
    expect(isDateAllowed(u, tomorrow, today).allowed).toBe(false);
    expect(isDateAllowed(u, tomorrow, today).reason).toMatch(/after today/i);
    // …but not today's own date, and not a back-dated one.
    expect(isDateAllowed(u, now, today).allowed).toBe(true);
    expect(isDateAllowed(u, yesterday, today).allowed).toBe(true);
  });

  it('blocks a back-dated entry for a user holding PREVIOUSDATE', () => {
    const u = user([FLAGS.NO_PREVIOUS_DATE]);
    expect(isDateAllowed(u, yesterday, today).allowed).toBe(false);
    expect(isDateAllowed(u, tomorrow, today).allowed).toBe(true);
  });

  it('blocks both directions for PREVIOUSANDAFTERDATE', () => {
    const u = user([FLAGS.NO_PREVIOUS_OR_AFTER_DATE]);
    expect(isDateAllowed(u, yesterday, today).allowed).toBe(false);
    expect(isDateAllowed(u, tomorrow, today).allowed).toBe(false);
    expect(isDateAllowed(u, now, today).allowed).toBe(true);
  });

  it('allows anything when no date is supplied yet', () => {
    expect(isDateAllowed(user([FLAGS.NO_AFTER_DATE]), '', today).allowed).toBe(true);
    expect(isDateAllowed(user([FLAGS.NO_AFTER_DATE]), null, today).allowed).toBe(true);
  });

  it('does not block on an unparseable date — the server will reject it', () => {
    expect(isDateAllowed(user([FLAGS.NO_AFTER_DATE]), 'not-a-date', today).allowed).toBe(true);
  });

  it('compares against the local calendar day, not UTC', () => {
    // A user in IST posting at 09:00 on the 15th must not have "today" read as the 14th.
    const lateEvening = new Date(2026, 5, 15, 23, 30);
    expect(isDateAllowed(user([FLAGS.NO_AFTER_DATE]), '2026-06-15', lateEvening).allowed).toBe(true);
  });
});
