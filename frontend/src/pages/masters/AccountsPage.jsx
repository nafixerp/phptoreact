import { useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useListQuery } from '@/hooks/useListQuery';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { Button } from '@/components/common/Button';
import { DataTable } from '@/components/tables/DataTable';
import { SelectInput, CheckboxInput } from '@/components/forms/Fields';
import { Alert } from '@/components/common/States';
import { money, weight } from '@/utils/format';

/**
 * Chart of accounts — `accountm`. Permission MDI_ACCOUNTS_MASTER.
 *
 * The opening balance carries its side in the sign: stored negative is a debit,
 * positive a credit (docs/accounting-posting-logic.md). The list shows the amount
 * with an explicit Dr/Cr rather than a bare negative number, which accountants
 * would read as a subtraction.
 *
 * The active opening column depends on the control level — `opbal` at level 1,
 * `opbalb` above it — so the level in force is shown alongside the figures.
 */
const CLASSES = [
  { value: 'A', label: 'Asset' },
  { value: 'L', label: 'Liability' },
  { value: 'R', label: 'Revenue' },
  { value: 'E', label: 'Expense' },
];

export default function AccountsPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const [selected, setSelected] = useState(null);

  const groups = useQuery({
    queryKey: ['account-groups'],
    queryFn: () => api.get('/masters/accounts/groups'),
    staleTime: 10 * 60 * 1000,
  });

  const list = useListQuery({
    key: 'accounts',
    url: '/masters/accounts',
    defaultSort: 'name',
    defaultFilters: { class: '', group: '', include_party_accounts: '' },
    searchParams,
    setSearchParams,
  });

  return (
    <>
      <PageHeader
        title="Chart of Accounts"
        subtitle={
          list.context
            ? `Control level ${list.context.control_level} — opening balances read from \`${list.context.opening_column}\`.`
            : 'Ledger accounts, their group and balance-sheet head.'
        }
        breadcrumbs={[{ label: 'Masters' }, { label: 'Chart of Accounts' }]}
      />

      <div className="mb-3 flex flex-wrap items-end gap-2 no-print">
        <SearchBox
          value={list.state.search}
          onChange={list.setSearch}
          placeholder="Search account code or name…"
          className="w-full sm:w-72"
        />

        <SelectInput
          label="Class"
          className="w-40"
          placeholder="All classes"
          value={list.state.filters.class}
          options={CLASSES}
          onChange={(event) => list.setFilters({ ...list.state.filters, class: event.target.value })}
        />

        <SelectInput
          label="Group"
          className="w-52"
          placeholder="All groups"
          value={list.state.filters.group}
          options={(groups.data ?? []).map((g) => ({ value: g.grcode, label: g.name }))}
          onChange={(event) => list.setFilters({ ...list.state.filters, group: event.target.value })}
        />

        <CheckboxInput
          label="Include party accounts"
          className="pb-2"
          checked={list.state.filters.include_party_accounts === '1'}
          onChange={(event) =>
            list.setFilters({
              ...list.state.filters,
              include_party_accounts: event.target.checked ? '1' : '',
            })
          }
        />

        <Button variant="ghost" icon="fa-eraser" onClick={list.reset} className="mb-0.5">
          Clear
        </Button>
      </div>

      <Alert tone="info" className="mb-3 no-print">
        Customer, supplier, goldsmith, refiner and jewellery accounts are created and maintained on their
        own party screens, so they are hidden here unless you tick <strong>Include party accounts</strong>.
      </Alert>

      <DataTable
        columns={[
          { key: 'accode', header: 'Code', sortKey: 'code', width: '8rem', className: 'font-mono font-semibold' },
          { key: 'name', header: 'Name', sortKey: 'name' },
          { key: 'class_label', header: 'Class', width: '7rem' },
          { key: 'group_name', header: 'Group', sortKey: 'group', width: '12rem' },
          { key: 'bs_head', header: 'B/S head', width: '6rem', className: 'font-mono' },
          {
            key: 'opening_balance',
            header: 'Opening',
            sortKey: 'balance',
            align: 'right',
            width: '11rem',
            render: (row) =>
              row.opening_balance === 0 ? (
                <span className="text-brand-300">—</span>
              ) : (
                <span>
                  {money(row.opening_balance)}{' '}
                  <span className="text-2xs font-bold text-brand-500">{row.opening_side}</span>
                </span>
              ),
          },
          {
            key: 'opening_weight',
            header: 'Op. weight',
            align: 'right',
            width: '9rem',
            render: (row) => weight(row.opening_weight, { blankOnZero: true }),
          },
          {
            key: 'flags',
            header: '',
            width: '7rem',
            render: (row) => (
              <span className="flex gap-1">
                {row.reserved && <span className="badge bg-warn-bg text-warn-text">Reserved</span>}
                {row.blocked && <span className="badge bg-danger-bg text-danger-text">Blocked</span>}
              </span>
            ),
          },
        ]}
        rows={list.rows}
        rowKey="accode"
        loading={list.isLoading}
        error={list.error}
        onRetry={list.refetch}
        sort={list.state.sort}
        direction={list.state.direction}
        onSortChange={list.setSort}
        meta={list.meta}
        onPageChange={list.setPage}
        onPerPageChange={list.setPerPage}
        onRowClick={(row) => setSelected(row.accode)}
        selectedKey={selected}
        emptyTitle="No accounts found"
        caption="Chart of accounts"
        dense
      />
    </>
  );
}
