import { useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useListQuery } from '@/hooks/useListQuery';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { Button } from '@/components/common/Button';
import { DataTable } from '@/components/tables/DataTable';
import { Modal } from '@/components/modals/Modal';
import { SelectInput, CheckboxInput } from '@/components/forms/Fields';
import { Loader } from '@/components/common/Loader';
import { money, percent, quantity, weight } from '@/utils/format';

/**
 * Item master — `items`. Permission MDI_ITEM_MASTER.
 *
 * `items` has 73 columns. The list here shows the dozen that identify an item and
 * its stock position; the detail dialog shows the full record grouped the way the
 * legacy form arranges it, so someone who knows that screen can find a field.
 */
export default function ItemsPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const [selected, setSelected] = useState(null);

  const options = useQuery({
    queryKey: ['item-options'],
    queryFn: () => api.get('/masters/items/options'),
    staleTime: 10 * 60 * 1000,
  });

  const list = useListQuery({
    key: 'items',
    url: '/masters/items',
    defaultSort: 'name',
    defaultFilters: { group: '', purity: '', type: '', include_disabled: '' },
    searchParams,
    setSearchParams,
  });

  const groups = options.data?.groups ?? options.data?.itemGroups ?? [];
  const purities = options.data?.qtypes ?? options.data?.purities ?? [];

  return (
    <>
      <PageHeader
        title="Item Master"
        subtitle="Items, their group, purity, wastage and making charge, and current stock."
        breadcrumbs={[{ label: 'Masters' }, { label: 'Item Master' }]}
      />

      <div className="mb-3 flex flex-wrap items-end gap-2 no-print">
        <SearchBox
          value={list.state.search}
          onChange={list.setSearch}
          placeholder="Search item code or name…"
          className="w-full sm:w-72"
        />

        <SelectInput
          label="Group"
          className="w-44"
          placeholder="All groups"
          value={list.state.filters.group}
          options={groups.map((g) => ({ value: g.code ?? g.value, label: g.name ?? g.label }))}
          onChange={(event) => list.setFilters({ ...list.state.filters, group: event.target.value })}
        />

        <SelectInput
          label="Purity"
          className="w-36"
          placeholder="All purities"
          value={list.state.filters.purity}
          options={purities.map((p) => ({ value: p.code ?? p.value, label: p.code ?? p.label }))}
          onChange={(event) => list.setFilters({ ...list.state.filters, purity: event.target.value })}
        />

        <CheckboxInput
          label="Include disabled"
          className="pb-2"
          checked={list.state.filters.include_disabled === '1'}
          onChange={(event) =>
            list.setFilters({ ...list.state.filters, include_disabled: event.target.checked ? '1' : '' })
          }
        />

        <Button variant="ghost" icon="fa-eraser" onClick={list.reset} className="mb-0.5">
          Clear
        </Button>
      </div>

      <DataTable
        columns={[
          { key: 'code', header: 'Code', sortKey: 'code', width: '8rem', className: 'font-mono font-semibold' },
          { key: 'name', header: 'Name', sortKey: 'name' },
          { key: 'group_name', header: 'Group', sortKey: 'group', width: '11rem' },
          { key: 'purity_type', header: 'Purity', width: '6rem', className: 'font-mono' },
          { key: 'touch', header: 'Touch', align: 'right', width: '6rem', render: (r) => (r.touch ? r.touch : '') },
          { key: 'wastage', header: 'Wastage', align: 'right', width: '7rem', render: (r) => percent(r.wastage) },
          { key: 'making_charge', header: 'MC', align: 'right', width: '7rem', render: (r) => money(r.making_charge, { blankOnZero: true }) },
          { key: 'qty', header: 'Qty', align: 'right', width: '6rem', sortKey: 'qty', render: (r) => quantity(r.qty, { blankOnZero: true }) },
          { key: 'weight', header: 'Weight', align: 'right', width: '8rem', sortKey: 'weight', render: (r) => weight(r.weight, { blankOnZero: true }) },
          {
            key: 'flags',
            header: '',
            width: '6rem',
            render: (row) => (
              <span className="flex gap-1">
                {row.disabled && <span className="badge bg-surface-sunken text-brand-500">Disabled</span>}
                {row.reserved && <span className="badge bg-warn-bg text-warn-text">Reserved</span>}
              </span>
            ),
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
        emptyTitle="No items found"
        emptyDescription="Adjust the filters, or clear the search."
        caption="Item master list"
        dense
      />

      <ItemDetailDialog code={selected} onClose={() => setSelected(null)} />
    </>
  );
}

/**
 * Full record view.
 *
 * Read-only for now: item *creation* runs through the legacy screen, which owns a
 * 50-field payload map, enum clamping and the opening-stock zeroing rules. The API
 * exposes those writes (`POST/PUT /masters/items`), but presenting 73 fields as a
 * React form without reproducing that screen's field interdependencies exactly
 * would be the easiest place in this migration to introduce a silent difference.
 * MIGRATION_STATUS.md records this as the remaining work for the module.
 */
function ItemDetailDialog({ code, onClose }) {
  const detail = useQuery({
    queryKey: ['item', code],
    queryFn: () => api.get(`/masters/items/${encodeURIComponent(code)}`),
    enabled: Boolean(code),
  });

  const item = detail.data;

  const SECTIONS = [
    {
      title: 'Identification',
      fields: [
        ['code', 'Code'], ['name', 'Name'], ['regionalname', 'Regional name'],
        ['itype', 'Metal type'], ['grpcode', 'Group'], ['subgrpcode', 'Sub group'],
        ['code2', 'Foreign code'], ['saccode', 'SAC / HSN'],
      ],
    },
    {
      title: 'Purity & valuation',
      fields: [
        ['qtype', 'Purity type'], ['touch', 'Touch'], ['stktouch', 'Stock touch'],
        ['jewltouch', 'Jewellery touch'], ['rate', 'Rate'], ['prate', 'Purchase rate'],
        ['wsrate', 'Wholesale rate'], ['crate', 'Cost rate'],
      ],
    },
    {
      title: 'Charges',
      fields: [
        ['wastage', 'Wastage %'], ['mcharge', 'Making charge'], ['smithmc', 'Smith MC'],
        ['jewlmc', 'Jewellery MC'], ['vaperc', 'VA %'], ['vaperqty', 'VA per qty'],
        ['minvap', 'Minimum VA %'], ['stonemarg', 'Stone margin'],
      ],
    },
    {
      title: 'Stock',
      fields: [
        ['qty', 'Quantity'], ['weight', 'Weight'], ['stonewgt', 'Stone weight'],
        ['opqty', 'Opening qty'], ['opweight', 'Opening weight'], ['opstonewgt', 'Opening stone weight'],
        ['rollower', 'Reorder lower'], ['rolupper', 'Reorder upper'], ['defstktype', 'Default stock type'],
      ],
    },
    {
      title: 'Tax & flags',
      fields: [
        ['taxable', 'Taxable'], ['taxinternal', 'Tax inclusive'], ['cessinternal', 'Cess inclusive'],
        ['vatcode', 'VAT code'], ['bccompulsory', 'Barcode compulsory'], ['stonemust', 'Stone mandatory'],
        ['nodisc', 'No discount'], ['disabled', 'Disabled'], ['reserve', 'Reserved'],
      ],
    },
  ];

  return (
    <Modal open={Boolean(code)} onClose={onClose} title={`Item — ${code ?? ''}`} size="lg">
      {detail.isLoading && <Loader label="Loading item…" />}
      {detail.isError && <p className="text-xs text-danger-text">{detail.error.message}</p>}

      {item && (
        <div className="space-y-4">
          {SECTIONS.map((section) => (
            <section key={section.title}>
              <h3 className="mb-1.5 border-b border-line pb-1 text-xs font-bold uppercase tracking-wide text-brand-600">
                {section.title}
              </h3>
              <dl className="grid grid-cols-2 gap-x-4 gap-y-1 sm:grid-cols-3">
                {section.fields.map(([key, label]) => (
                  <div key={key} className="flex items-baseline justify-between gap-2 border-b border-line/40 py-0.5">
                    <dt className="text-2xs text-brand-500">{label}</dt>
                    <dd className="truncate font-mono text-xs text-brand-800">{renderValue(item[key])}</dd>
                  </div>
                ))}
              </dl>
            </section>
          ))}
        </div>
      )}
    </Modal>
  );
}

function renderValue(value) {
  if (value === null || value === undefined || value === '') return '—';
  if (value === 'Y') return 'Yes';
  if (value === 'N') return 'No';
  return String(value);
}
