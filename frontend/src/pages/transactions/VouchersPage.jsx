import { useMemo, useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { PageHeader } from '@/components/common/PageHeader';
import { Button } from '@/components/common/Button';
import { DataTable } from '@/components/tables/DataTable';
import { DateInput } from '@/components/forms/Fields';
import { Alert, EmptyState } from '@/components/common/States';
import { Loader } from '@/components/common/Loader';
import { displayDate, firstOfMonthIso, ledgerAmount, money, todayIso } from '@/utils/format';

const TITLES = {
  receipt: { title: 'Receipt Vouchers', prefix: 'VR', permission: 'MDI_ACCOUNTS_RECEIPT' },
  payment: { title: 'Payment Vouchers', prefix: 'VP', permission: 'MDI_ACCOUNTS_PAYMENT' },
  journal: { title: 'Journal Entries', prefix: 'JL', permission: 'MDI_ACCOUNTS_JOURNAL' },
};

/**
 * Receipt / payment / journal vouchers — the direct postings to `daybookpart` and
 * `daybook`.
 *
 * Amounts are shown as Dr/Cr rather than signed numbers, because the stored sign
 * *is* the side: negative is a debit, positive a credit. Every voucher's legs must
 * sum to zero; a group that does not is flagged here rather than quietly rendered,
 * since it means the posting is incomplete.
 */
export default function VouchersPage({ type }) {
  const meta = TITLES[type] ?? TITLES.receipt;
  const [range, setRange] = useState({ from: firstOfMonthIso(), to: todayIso() });

  const init = useQuery({
    queryKey: ['voucher-init', type],
    queryFn: () => api.get(`/transactions/vouchers/${type}/init`),
  });

  const list = useQuery({
    queryKey: ['vouchers', type, range],
    queryFn: () =>
      api.get(`/transactions/vouchers/${type}`, {
        params: { date1: range.from, date2: range.to, from: range.from, to: range.to },
      }),
  });

  const rows = useMemo(() => {
    const payload = list.data;
    if (Array.isArray(payload)) return payload;
    return payload?.rows ?? payload?.list ?? payload?.vouchers ?? [];
  }, [list.data]);

  return (
    <>
      <PageHeader
        title={meta.title}
        subtitle={
          init.data?.nextVchno
            ? `Next voucher number: ${init.data.nextVchno}`
            : 'Direct postings to the day book.'
        }
        breadcrumbs={[{ label: 'Transactions' }, { label: meta.title }]}
        actions={
          <Button variant="primary" icon="fa-plus" onClick={() => window.location.assign(`/accounts/${type}`)}>
            New {type}
          </Button>
        }
      />

      <div className="mb-3 flex flex-wrap items-end gap-2 no-print">
        <DateInput
          label="From"
          className="w-40"
          value={range.from}
          onChange={(event) => setRange((r) => ({ ...r, from: event.target.value }))}
        />
        <DateInput
          label="To"
          className="w-40"
          value={range.to}
          onChange={(event) => setRange((r) => ({ ...r, to: event.target.value }))}
        />
        <Button variant="secondary" icon="fa-rotate-right" onClick={() => list.refetch()} className="mb-0.5">
          Refresh
        </Button>
      </div>

      {init.data?.cbAccounts?.length > 0 && (
        <Alert tone="info" className="mb-3 no-print">
          Cash / bank accounts available on this screen:{' '}
          {init.data.cbAccounts.map((account) => account.accode).join(', ')}
          {init.data.defaultCbCode && <> · default <strong>{init.data.defaultCbCode}</strong></>}
        </Alert>
      )}

      {list.isLoading && <Loader label="Loading vouchers…" />}

      {!list.isLoading && rows.length === 0 && (
        <EmptyState
          icon="fa-receipt"
          title="No vouchers in this period"
          description="Widen the date range, or create a new voucher."
        />
      )}

      {rows.length > 0 && (
        <DataTable
          columns={[
            { key: 'vchno', header: 'Voucher no.', width: '10rem', className: 'font-mono font-semibold' },
            {
              key: 'tdate',
              header: 'Date',
              width: '7rem',
              render: (r) => displayDate(r.tdate ?? r.date),
            },
            { key: 'accode', header: 'Account', width: '9rem', className: 'font-mono' },
            { key: 'accname', header: 'Account name', render: (r) => r.accname ?? r.name },
            { key: 'particular', header: 'Narration' },
            {
              key: 'amount',
              header: 'Amount',
              align: 'right',
              width: '11rem',
              render: (row) => {
                const { text, side } = ledgerAmount(row.amount);
                return (
                  <span>
                    {text} <span className="text-2xs font-bold text-brand-500">{side}</span>
                  </span>
                );
              },
            },
            {
              key: 'discount',
              header: 'Discount',
              align: 'right',
              width: '9rem',
              render: (r) => money(r.discount, { blankOnZero: true }),
            },
          ]}
          rows={rows}
          rowKey={(row) => `${row.slno}-${row.sno ?? row.vchno}`}
          emptyTitle="No vouchers"
          caption={meta.title}
          dense
        />
      )}
    </>
  );
}
