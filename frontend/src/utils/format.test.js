import { beforeEach, describe, expect, it } from 'vitest';
import {
  configureFormatting,
  currency,
  displayDate,
  displayDateTime,
  firstOfMonthIso,
  ledgerAmount,
  money,
  percent,
  quantity,
  roundAmount,
  roundTo,
  roundWeight,
  toIsoDate,
  todayIso,
  weight,
} from './format';

/**
 * These are the functions that decide what a user sees on a financial document, so the
 * cases below are the ones that would cost money if they were wrong: the debit/credit
 * sign convention, the decimal scales the columns actually have, and date handling that
 * must not shift a transaction across midnight.
 */
describe('format', () => {
  beforeEach(() => {
    configureFormatting({
      precision: { amount: 2, weight: 3, rate: 2, percent: 2, touch: 3 },
      currency: { currency_symbol: '₹', number_format: 'indian' },
    });
  });

  describe('money', () => {
    it('groups in the Indian convention', () => {
      // 28,566,132.99 is 2,85,66,132.99 in lakh/crore grouping — not a cosmetic
      // difference to anyone reading an Indian ledger.
      expect(money(28566132.99)).toBe('2,85,66,132.99');
      expect(money(100000)).toBe('1,00,000.00');
    });

    it('always shows two decimals, matching the DECIMAL(x,2) columns', () => {
      expect(money(1)).toBe('1.00');
      expect(money('1.5')).toBe('1.50');
      expect(money(0.005)).toBe('0.01');
    });

    it('accepts the strings MySQL returns for DECIMAL columns', () => {
      expect(money('5509977.00')).toBe('55,09,977.00');
    });

    it('distinguishes an absent value from zero', () => {
      expect(money(null)).toBe('');
      expect(money(undefined)).toBe('');
      expect(money('')).toBe('');
      expect(money(0)).toBe('0.00');
    });

    it('blanks a zero only when asked', () => {
      expect(money(0, { blankOnZero: true })).toBe('');
      expect(money(0)).toBe('0.00');
    });

    it('switches grouping when the deployment is not Indian', () => {
      configureFormatting({
        precision: { amount: 2, weight: 3 },
        currency: { currency_symbol: '$', number_format: 'international' },
      });
      expect(money(28566132.99)).toBe('28,566,132.99');
      expect(currency(1000)).toBe('$ 1,000.00');
    });
  });

  describe('weight', () => {
    it('shows three decimals, matching DECIMAL(10,3)', () => {
      expect(weight(6.747)).toBe('6.747');
      expect(weight(10)).toBe('10.000');
    });

    it('does not silently round a milligram away', () => {
      expect(weight('1234.5675')).toBe('1,234.568');
    });
  });

  describe('ledgerAmount', () => {
    /*
     * The single most important convention in this system: daybook.amount is negative
     * for a debit and positive for a credit. Rendering a bare negative number would
     * read as a subtraction rather than a debit.
     */
    it('reads a negative amount as a debit', () => {
      expect(ledgerAmount(-2709619.83)).toEqual({
        text: '27,09,619.83',
        side: 'Dr',
        value: -2709619.83,
      });
    });

    it('reads a positive amount as a credit', () => {
      expect(ledgerAmount(5509977)).toEqual({
        text: '55,09,977.00',
        side: 'Cr',
        value: 5509977,
      });
    });

    it('gives zero no side at all', () => {
      expect(ledgerAmount(0).side).toBe('');
    });

    it('handles the string form MySQL returns', () => {
      expect(ledgerAmount('-100.50').side).toBe('Dr');
    });
  });

  describe('dates', () => {
    it('renders ISO as DD/MM/YYYY, the format the original screens use', () => {
      expect(displayDate('2026-04-01')).toBe('01/04/2026');
      expect(displayDateTime('2026-04-01 13:04:01')).toBe('01/04/2026 13:04');
    });

    it('does not shift a date across a timezone boundary', () => {
      // Parsing with `new Date('2026-01-01')` yields UTC midnight, which is the
      // previous day west of Greenwich. Splitting the string avoids that entirely.
      expect(displayDate('2026-01-01')).toBe('01/01/2026');
      expect(displayDate('2026-12-31')).toBe('31/12/2026');
    });

    it('reads a hand-typed DD/MM/YYYY as day-first', () => {
      // 03/04/2026 is 3 April, not 4 March. `Date.parse` would disagree.
      expect(toIsoDate('03/04/2026')).toBe('2026-04-03');
      expect(toIsoDate('3-4-2026')).toBe('2026-04-03');
    });

    it('passes an ISO date through unchanged', () => {
      expect(toIsoDate('2026-04-03')).toBe('2026-04-03');
    });

    it('rejects something that is not a date', () => {
      expect(toIsoDate('not a date')).toBe('');
      expect(toIsoDate('')).toBe('');
    });

    it('uses the local calendar for today, not UTC', () => {
      const now = new Date();
      const expected = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
      expect(todayIso()).toBe(expected);
      expect(firstOfMonthIso().endsWith('-01')).toBe(true);
    });

    it('renders nothing for an absent date', () => {
      expect(displayDate(null)).toBe('');
      expect(displayDate('')).toBe('');
    });
  });

  describe('rounding', () => {
    it('rounds the way the decimal representation implies', () => {
      // Both of the obvious implementations get these wrong:
      //   Math.round(1.005 * 100) / 100  -> 1.00   (100.49999999999999)
      //   Number((1.005).toFixed(2))     -> 1.00   (1.00499999999999989)
      expect(roundTo(1.005, 2)).toBe(1.01);
      expect(roundTo(2.675, 2)).toBe(2.68);
      expect(roundTo(1.015, 2)).toBe(1.02);
    });

    it('rounds a negative half away from zero, as PHP does', () => {
      // Math.round(-2.5) is -2 — it rounds toward +Infinity. PHP's round(-2.5) is -3.
      // A negative amount in this schema is a debit, so disagreeing with the server
      // here would put a ledger out by a paisa.
      expect(roundTo(-2.5, 0)).toBe(-3);
      expect(roundTo(-1.005, 2)).toBe(-1.01);
      expect(roundTo(-0.125, 2)).toBe(-0.13);
    });

    it('leaves an already-rounded value alone', () => {
      expect(roundTo(1.24, 2)).toBe(1.24);
      expect(roundTo(0, 2)).toBe(0);
      expect(roundTo(-0, 2)).toBe(0);
    });

    it('rounds at the scale the column actually has', () => {
      expect(roundAmount(1.239)).toBe(1.24);
      expect(roundWeight(1.23456)).toBe(1.235);
    });

    it('treats an absent value as zero', () => {
      expect(roundAmount(null)).toBe(0);
      expect(roundAmount('')).toBe(0);
    });
  });

  describe('percent and quantity', () => {
    it('formats a percentage without trailing zeros', () => {
      expect(percent(3)).toBe('3%');
      expect(percent(2.5)).toBe('2.5%');
    });

    it('does not force decimals onto a quantity', () => {
      expect(quantity(5)).toBe('5');
      expect(quantity(0, { blankOnZero: true })).toBe('');
    });
  });
});
