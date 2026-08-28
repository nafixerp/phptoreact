import { useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useListQuery } from '@/hooks/useListQuery';
import { useAuth } from '@/store/AuthContext';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { Button } from '@/components/common/Button';
import { DataTable } from '@/components/tables/DataTable';
import { DateInput, CheckboxInput } from '@/components/forms/Fields';
import { Modal } from '@/components/modals/Modal';
import { Loader } from '@/components/common/Loader';
import { Alert } from '@/components/common/States';
import { displayDate, firstOfMonthIso, money, todayIso, weight } from '@/utils/format';

/**
 * Sales register — `salesm` / `salesd`. Permission MDI_SALES_BILL_NEW.
 *
 * The footer totals come from the API and cover the whole filtered period, not the
 * visible page — that is what the register is read for, and summing 25 rows in the
 * browser would quietly understate it.
 *
 * A cancellation is a reversal, never a delete: the API reverses stock, ledger, tax
 * and loyalty in one transaction and records the cancellation (§90). The button is
 * gated on MDI_SALES_BILL_CANCEL, and the server checks it again.
 */
export default function SalesBillsPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const { can, canWrite } = useAuth();
  const [selected, setSelected] = useState(null);

  const list = useListQuery({
    key: 'sales-bills',
    url: '/transactions/sales-bills',
    defaultSort: 'date',
    defaultDirection: 'desc',
    defaultFilters: {
      from: firstOfMonthIso(),
      to: todayIso(),
      quotation: '',
      include_cancelled: '',
    },
    searchParams,
    setSearchParams,
  });

  const isQuotation = list.state.filters.quotation === '1';

  return (
    <>
      <PageHeader
        title={isQuotation ? 'Quotations' : 'Sales Register'}
        subtitle="Invoices posted to salesm / salesd, with their ledger and stock effects."
        breadcrumbs={[{ label: 'Transactions' }, { label: isQuotation ? 'Quotations' : 'Sales' }]}
        actions={
          <Button
            variant="primary"
            icon="fa-plus"
            disabled={!canWrite}
            title={canWrite ? undefined : 'Your account is read-only'}
            onClick={() => window.location.assign('/sales-bill?module=sales-bill-new')}
          >
            New invoice
          </Button>
        }
      />

      <div className="mb-3 flex flex-wrap items-end gap-2 no-print">
        <DateInput
          label="From"
          className="w-40"
          value={list.state.filters.from}
          onChange={(event) => list.setFilters({ ...list.state.filters, from: event.target.value })}
        />
        <DateInput
          label="To"
          className="w-40"
          value={list.state.filters.to}
          onChange={(event) => list.setFilters({ ...list.state.filters, to: event.target.value })}
        />
        <SearchBox
          value={list.state.search}
          onChange={list.setSearch}
          placeholder="Bill number, customer or mobile…"
          className="w-full sm:w-72"
        />
        <CheckboxInput
          label="Quotations"
          className="pb-2"
          checked={isQuotation}
          onChange={(event) => list.setFilters({ ...list.state.filters, quotation: event.target.checked ? '1' : '' })}
        />
        <CheckboxInput
          label="Include cancelled"
          className="pb-2"
          checked={list.state.filters.include_cancelled === '1'}
          onChange={(event) =>
            list.setFilters({ ...list.state.filters, include_cancelled: event.target.checked ? '1' : '' })
          }
        />
        <Button variant="ghost" icon="fa-eraser" onClick={list.reset} className="mb-0.5">
          Clear
        </Button>
      </div>

      <DataTable
        columns={[
          { key: 'bill_no', header: 'Bill no.', sortKey: 'bill_no', width: '10rem', className: 'font-mono font-semibold' },
          { key: 'date', header: 'Date', sortKey: 'date', width: '7rem', render: (r) => displayDate(r.date) },
          { key: 'customer_name', header: 'Customer', sortKey: 'customer', render: (r) => r.customer_name || <span className="text-brand-300">Cash sale</span> },
          { key: 'salesman', header: 'Salesman', width: '6rem', className: 'font-mono' },
          { key: 'bill_type', header: 'Type', width: '5rem' },
          {
            key: 'bill_amount',
            header: 'Gross',
            align: 'right',
            width: '9rem',
            render: (r) => money(r.bill_amount, { blankOnZero: true }),
            footer: (t) => money(t.net_amount),
          },
          {
            key: 'discount',
            header: 'Discount',
            align: 'right',
            width: '9rem',
            render: (r) => money(r.discount, { blankOnZero: true }),
            footer: (t) => money(t.discount),
          },
          {
            key: 'tax_amount',
            header: 'Tax',
            align: 'right',
            width: '8rem',
            render: (r) => money(r.tax_amount, { blankOnZero: true }),
            footer: (t) => money(t.tax_amount),
          },
          {
            key: 'net_amount',
            header: 'Net',
            sortKey: 'amount',
            align: 'right',
            width: '10rem',
            render: (r) => <strong>{money(r.net_amount)}</strong>,
            footer: (t) => money(t.net_amount),
          },
          {
            key: 'status',
            header: '',
            width: '6rem',
            render: (row) =>
              row.is_cancelled ? (
                <span className="badge bg-danger-bg text-danger-text">Cancelled</span>
              ) : row.is_quotation ? (
                <span className="badge bg-warn-bg text-warn-text">Quotation</span>
              ) : null,
          },
        ]}
        rows={list.rows}
        rowKey="slno"
        loading={list.isLoading}
        error={list.error}
        onRetry={list.refetch}
        sort={list.state.sort}
        direction={list.state.direction}
        onSortChange={list.setSort}
        meta={list.meta}
        onPageChange={list.setPage}
        onPerPageChange={list.setPerPage}
        totals={list.totals}
        onRowClick={(row) => setSelected(row.bill_no)}
        selectedKey={selected}
        emptyTitle="No bills in this period"
        emptyDescription="Widen the date range, or clear the filters."
        caption="Sales register"
        dense
      />

      {list.totals && (
        <p className="mt-2 text-2xs text-brand-500 no-print">
          Totals cover all {list.totals.bills.toLocaleString()} bill(s) matching the filters, not just this page.
        </p>
      )}

      <BillDetailDialog
        billNo={selected}
        onClose={() => setSelected(null)}
        canCancel={can('MDI_SALES_BILL_CANCEL') && canWrite}
      />
    </>
  );
}

function BillDetailDialog({ billNo, onClose }) {
  const detail = useQuery({
    queryKey: ['sales-bill', billNo],
    queryFn: () => api.get(`/transactions/sales-bills/${encodeURIComponent(billNo)}`),
    enabled: Boolean(billNo),
  });

  const bill = detail.data;
  const lines = bill?.details ?? bill?.items ?? bill?.rows ?? [];
  const header = bill?.header ?? bill?.bill ?? bill;

  return (
    <Modal
      open={Boolean(billNo)}
      onClose={onClose}
      title={`Sales bill — ${billNo ?? ''}`}
      size="xl"
      footer={
        <Button variant="secondary" icon="fa-print" onClick={() => window.print()}>
          Print
        </Button>
      }
    >
      {detail.isLoading && <Loader label="Loading bill…" />}
      {detail.isError && (
        <Alert tone="danger" title="Could not load the bill">
          {detail.error.message}
        </Alert>
      )}

      {header && (
        <>
          <dl className="mb-4 grid grid-cols-2 gap-x-4 gap-y-1 sm:grid-cols-4">
            {[
              ['Bill no.', header.billno ?? billNo],
              ['Date', displayDate(header.tdate)],
              ['Customer', header.custname ?? header.custcode],
              ['Salesman', header.smcode],
              ['Gross', money(header.billamt)],
              ['Discount', money(header.discount)],
              ['Tax', money(header.taxamt)],
              ['Net', money(header.netamt)],
            ].map(([label, value]) => (
              <div key={label} className="border-b border-line/50 py-0.5">
                <dt className="text-2xs text-brand-500">{label}</dt>
                <dd className="truncate text-xs font-semibold text-brand-800">{value ?? '—'}</dd>
              </div>
            ))}
          </dl>

          {Array.isArray(lines) && lines.length > 0 && (
            <div className="overflow-x-auto">
              <table className="w-full border-collapse text-xs">
                <thead>
                  <tr className="bg-surface-muted text-left">
                    {['#', 'Item', 'Qty', 'Gross wt', 'Net wt', 'Rate', 'Making', 'Amount'].map((h) => (
                      <th key={h} className="border-b border-line px-2 py-1.5 font-bold text-brand-700">
                        {h}
                      </th>
                    ))}
                  </tr>
                </thead>
                <tbody>
                  {lines.map((line, index) => (
                    <tr key={line.slno ?? index} className="border-b border-line/60">
                      <td className="px-2 py-1 text-brand-400">{index + 1}</td>
                      <td className="px-2 py-1">
                        <span className="font-mono text-2xs text-brand-500">{line.code}</span>{' '}
                        {line.name ?? line.itemname}
                      </td>
                      <td className="num px-2 py-1">{line.qty}</td>
                      <td className="num px-2 py-1">{weight(line.grosswgt ?? line.weight)}</td>
                      <td className="num px-2 py-1">{weight(line.netwgt ?? line.weight)}</td>
                      <td className="num px-2 py-1">{money(line.rate)}</td>
                      <td className="num px-2 py-1">{money(line.mcamt ?? line.mcharge)}</td>
                      <td className="num px-2 py-1 font-semibold">{money(line.amount ?? line.netamt)}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          )}
        </>
      )}
    </Modal>
  );
}
