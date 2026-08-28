import { MasterCrudPage } from './MasterCrudPage';
import { CheckboxInput, NumberInput, SelectInput, TextInput } from '@/components/forms/Fields';

/**
 * Item Group master — `itemgrp`. Permission MDI_GROUPS.
 *
 * `itype` is clamped server-side to G/S/P/O; the same four options are offered
 * here so the form cannot produce a value the API will silently rewrite.
 * Deleting is refused by the API while any item references the group, and that
 * refusal surfaces as a 409 with the count.
 */
const TYPES = [
  { value: 'G', label: 'G — Gold' },
  { value: 'S', label: 'S — Silver' },
  { value: 'P', label: 'P — Platinum' },
  { value: 'O', label: 'O — Others' },
];

export default function ItemGroupsPage() {
  return (
    <MasterCrudPage
      title="Item Group"
      subtitle="Top-level grouping for the item master. Used by stock and sales reports."
      permission="MDI_GROUPS"
      resource="/masters/item-groups"
      queryKey="item-groups"
      searchPlaceholder="Search code, name or regional name…"
      emptyDescription="Item groups organise the item master. Add one to get started."
      columns={[
        { key: 'code', header: 'Code', sortKey: 'code', width: '9rem', className: 'font-mono font-semibold' },
        { key: 'name', header: 'Name', sortKey: 'name' },
        { key: 'mname', header: 'Regional name' },
        {
          key: 'itype',
          header: 'Type',
          sortKey: 'type',
          width: '6rem',
          render: (row) => TYPES.find((t) => t.value === row.itype)?.label.split(' — ')[1] ?? row.itype,
        },
        {
          key: 'ornament',
          header: 'Ornament',
          align: 'center',
          width: '6rem',
          render: (row) => <BoolMark on={row.ornament} />,
        },
        {
          key: 'show_in_stock',
          header: 'In stock report',
          align: 'center',
          width: '8rem',
          render: (row) => <BoolMark on={row.show_in_stock} />,
        },
        { key: 'position', header: 'Position', sortKey: 'position', align: 'right', width: '6rem' },
      ]}
      toFormValues={(record) => ({
        code: record.code,
        name: record.name,
        mname: record.mname ?? '',
        itype: record.itype || 'G',
        ornament: Boolean(record.ornament),
        show_in_stock: Boolean(record.show_in_stock),
        position: record.position ?? 0,
      })}
      newRecordDefaults={{ itype: 'G', ornament: false, show_in_stock: true, position: 0 }}
      toPayload={(values) => ({
        code: values.code,
        name: values.name,
        mname: values.mname || '',
        itype: values.itype || 'G',
        ornament: Boolean(values.ornament),
        show_in_stock: Boolean(values.show_in_stock),
        position: Number(values.position || 0),
      })}
      renderForm={(values, setValue, errors, mode) => (
        <>
          <TextInput
            label="Code"
            required
            uppercase
            maxLength={10}
            disabled={mode === 'edit'}
            hint={mode === 'edit' ? 'The code cannot be changed once the group exists.' : 'Up to 10 characters.'}
            value={values.code ?? ''}
            error={errors.code}
            onChange={(event) => setValue('code', event.target.value)}
          />
          <TextInput
            label="Name"
            required
            maxLength={30}
            value={values.name ?? ''}
            error={errors.name}
            onChange={(event) => setValue('name', event.target.value)}
          />
          <TextInput
            label="Regional name"
            maxLength={30}
            hint="Printed on documents in the local language."
            value={values.mname ?? ''}
            error={errors.mname}
            onChange={(event) => setValue('mname', event.target.value)}
          />
          <SelectInput
            label="Metal type"
            options={TYPES}
            placeholder={null}
            value={values.itype ?? 'G'}
            error={errors.itype}
            onChange={(event) => setValue('itype', event.target.value)}
          />
          <NumberInput
            label="Report position"
            decimals={0}
            hint="Controls the order this group appears in stock reports."
            value={values.position ?? 0}
            error={errors.position}
            onChange={(event) => setValue('position', event.target.value)}
          />
          <div className="space-y-2 pt-1">
            <CheckboxInput
              label="Ornament group"
              hint="Ornament groups are valued by weight and carry making charges."
              checked={Boolean(values.ornament)}
              onChange={(event) => setValue('ornament', event.target.checked)}
            />
            <CheckboxInput
              label="Show in stock report"
              checked={Boolean(values.show_in_stock)}
              onChange={(event) => setValue('show_in_stock', event.target.checked)}
            />
          </div>
        </>
      )}
      deleteConfirm={(record) =>
        `Delete item group "${record.name}" (${record.code})? This is refused if any item still belongs to it.`
      }
    />
  );
}

function BoolMark({ on }) {
  return on ? (
    <i className="fas fa-check text-ok-text" aria-label="Yes" />
  ) : (
    <span className="text-brand-300" aria-label="No">
      —
    </span>
  );
}
