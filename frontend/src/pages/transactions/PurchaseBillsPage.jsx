import { useSearchParams } from 'react-router-dom';
import { useListQuery } from '@/hooks/useListQuery';
import { useAuth } from '@/store/AuthContext';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { Button } from '@/components/common/Button';
import { DataTable } from '@/components/tables/DataTable';
import { CheckboxInput, DateInput } from '@/components/forms/Fields';
import { displayDate, firstOfMonthIso, money, todayIso } from '@/utils/format';

/**
 * Purchase register — `purchasem` / `purchased`. Permission MDI_PURCHASE_BILL.
 *
 * `docno` is the internal document number and `billno` the supplier's own — both
 * are shown, because reconciling against a supplier statement needs theirs.
 */
export default function PurchaseBillsPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const { canWrite } = useAuth();

  const list = useListQuery({
    key: 'purchase-bills',
    url: '/transactions/purchase-bills',
    defaultSort: 'date',
    defaultDirection: 'desc',
    defaultFilters: { from: firstOfMonthIso(), to: todayIso(), include_cancelled: '' },
    searchParams,
    setSearchParams,
  });

  return (
    <>
      <PageHeader
        title="Purchase Register"
        subtitle="Purchase invoices posted to purchasem / purchased."
        breadcrumbs={[{ label: 'Transactions' }, { label: 'Purchase' }]}
        actions={
          <Button
            variant="primary"
            icon="fa-plus"
            disabled={!canWrite}
            onClick={() => window.location.assign('/purchase-bill?module=purchase-bill-new')}
          >
            New purchase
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
          placeholder="Document number, supplier bill or supplier…"
          className="w-full sm:w-80"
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
          { key: 'doc_no', header: 'Doc no.', sortKey: 'doc_no', width: '10rem', className: 'font-mono font-semibold' },
          { key: 'supplier_bill_no', header: 'Supplier bill', width: '10rem', className: 'font-mono' },
          { key: 'date', header: 'Date', sortKey: 'date', width: '7rem', render: (r) => displayDate(r.date) },
          { key: 'supplier_name', header: 'Supplier', sortKey: 'supplier' },
          {
            key: 'bill_amount',
            header: 'Gross',
            align: 'right',
            width: '10rem',
            render: (r) => money(r.bill_amount, { blankOnZero: true }),
          },
          {
            key: 'tax_amount',
            header: 'Tax',
            align: 'right',
            width: '9rem',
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
              row.is_cancelled ? <span className="badge bg-danger-bg text-danger-text">Cancelled</span> : null,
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
        emptyTitle="No purchases in this period"
        caption="Purchase register"
        dense
      />
    </>
  );
}
