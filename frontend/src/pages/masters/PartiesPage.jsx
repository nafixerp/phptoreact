import { useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useListQuery } from '@/hooks/useListQuery';
import { useAuth } from '@/store/AuthContext';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { DataTable } from '@/components/tables/DataTable';
import { Modal } from '@/components/modals/Modal';
import { Loader } from '@/components/common/Loader';
import { EmptyState } from '@/components/common/States';
import { money, displayDate, weight } from '@/utils/format';
import clsx from 'clsx';

/**
 * Party master — `clients`.
 *
 * One table serves seven roles, discriminated by `ctype`, and each role carries its
 * own permission. The `?type=` parameter selects the role, matching the legacy URL
 * (`/customer?type=S`) so existing bookmarks and the menu's own links keep working.
 *
 * Depositors are a quirk carried over deliberately: they are stored as `ctype = 'C'`
 * with `grp = 'DEP'`, not as their own type. The API filters accordingly (§59).
 */
const TYPE_PERMISSIONS = {
  C: 'MDI_CUSTOMER',
  S: 'MDI_SUPPLIER_MASTER',
  G: 'MDI_GOLDSMITH_MASTER',
  R: 'MDI_REFINER_MASTER',
  J: 'MDI_JEWELLERY_MASTER',
  D: 'MDI_DEPOSITOR_MASTER',
  F: 'MDI_STAFF_MASTER',
};

export default function PartiesPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const { can, user } = useAuth();
  const [selected, setSelected] = useState(null);

  const type = (searchParams.get('type') || 'C').toUpperCase();

  const types = useQuery({
    queryKey: ['party-types'],
    queryFn: () => api.get('/masters/parties/types'),
    staleTime: Infinity,
  });

  const meta = types.data?.[type];
  const permission = TYPE_PERMISSIONS[type];
  const allowed = can(permission);

  const list = useListQuery({
    key: `parties-${type}`,
    url: `/masters/parties/${type}`,
    defaultSort: 'name',
    defaultFilters: { city: '', include_removed: '' },
    searchParams,
    setSearchParams,
    enabled: allowed,
  });

  const tabs = useMemo(
    () =>
      Object.entries(types.data ?? {})
        .filter(([code]) => can(TYPE_PERMISSIONS[code]))
        .map(([code, info]) => ({ code, ...info })),
    [types.data, can],
  );

  if (!allowed) {
    return (
      <EmptyState
        icon="fa-lock"
        title="Access denied"
        description={`Viewing this party type requires the "${permission}" permission.`}
      />
    );
  }

  return (
    <>
      <PageHeader
        title={meta?.plural ?? 'Parties'}
        subtitle={`Stored in \`clients\` with ctype = ${type}${type === 'D' ? " and group 'DEP'" : ''}.`}
        breadcrumbs={[{ label: 'Masters' }, { label: meta?.plural ?? 'Parties' }]}
      />

      {/* Role tabs — only the roles this user may see. */}
      <div className="mb-3 flex flex-wrap gap-1 border-b border-line no-print">
        {tabs.map((tab) => (
          <button
            key={tab.code}
            type="button"
            onClick={() => setSearchParams({ type: tab.code }, { replace: true })}
            className={clsx(
              '-mb-px border-b-2 px-3 py-1.5 text-xs font-semibold transition-colors',
              tab.code === type
                ? 'border-brand-600 text-brand-800'
                : 'border-transparent text-brand-500 hover:text-brand-700',
            )}
          >
            {tab.plural}
          </button>
        ))}
      </div>

      <div className="mb-3 flex flex-wrap items-center gap-2 no-print">
        <SearchBox
          value={list.state.search}
          onChange={list.setSearch}
          placeholder="Search name, code, mobile or city…"
          className="w-full sm:w-80"
        />
      </div>

      <DataTable
        columns={[
          { key: 'code', header: 'Code', sortKey: 'code', width: '8rem', className: 'font-mono font-semibold' },
          { key: 'name', header: 'Name', sortKey: 'name' },
          { key: 'mobile', header: 'Mobile', width: '10rem', className: 'font-mono' },
          { key: 'city', header: 'City', sortKey: 'city', width: '10rem' },
          { key: 'group', header: 'Group', width: '6rem' },
          { key: 'state', header: 'State', width: '6rem' },
          {
            key: 'opening_balance',
            header: 'Opening',
            sortKey: 'balance',
            align: 'right',
            width: '9rem',
            render: (row) => money(row.opening_balance, { blankOnZero: true }),
          },
          {
            key: 'opening_weight',
            header: 'Op. weight',
            align: 'right',
            width: '9rem',
            render: (row) => weight(row.opening_weight, { blankOnZero: true }),
          },
          {
            key: 'added_on',
            header: 'Added',
            sortKey: 'added',
            width: '7rem',
            render: (row) => displayDate(row.added_on),
          },
        ]}
        rows={list.rows}
        rowKey="code"
        loading={list.isLoading}
        error={list.error}
        onRetry={list.refetch}
        sort={list.state.sort}
        direction={list.state.direction}
        onSortChange={list.setSort}
        meta={list.meta}
        onPageChange={list.setPage}
        onPerPageChange={list.setPerPage}
        onRowClick={(row) => setSelected(row.code)}
        selectedKey={selected}
        emptyTitle={`No ${meta?.plural?.toLowerCase() ?? 'parties'} found`}
        caption={`${meta?.plural ?? 'Party'} list`}
        dense
      />

      <PartyDetailDialog type={type} code={selected} onClose={() => setSelected(null)} controlLevel={user?.control_level} />
    </>
  );
}

function PartyDetailDialog({ type, code, onClose }) {
  const detail = useQuery({
    queryKey: ['party', type, code],
    queryFn: () => api.get(`/masters/parties/${type}/${encodeURIComponent(code)}`),
    enabled: Boolean(code),
  });

  const party = detail.data?.customer ?? detail.data?.data ?? detail.data;

  return (
    <Modal open={Boolean(code)} onClose={onClose} title={`Party — ${code ?? ''}`} size="lg">
      {detail.isLoading && <Loader label="Loading party…" />}
      {detail.isError && <p className="text-xs text-danger-text">{detail.error.message}</p>}

      {party && (
        <dl className="grid grid-cols-2 gap-x-4 gap-y-1 sm:grid-cols-3">
          {Object.entries(party)
            .filter(([, value]) => value !== null && value !== '' && typeof value !== 'object')
            .map(([key, value]) => (
              <div key={key} className="flex items-baseline justify-between gap-2 border-b border-line/40 py-0.5">
                <dt className="text-2xs text-brand-500">{key}</dt>
                <dd className="truncate font-mono text-xs text-brand-800">{String(value)}</dd>
              </div>
            ))}
        </dl>
      )}
    </Modal>
  );
}
