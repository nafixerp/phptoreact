import { MasterCrudPage } from './MasterCrudPage';
import { CheckboxInput, NumberInput, TextInput } from '@/components/forms/Fields';
import { AccountPicker } from '@/components/forms/pickers';
import { money, percent } from '@/utils/format';

/**
 * Salesman master — `sman`. Permission MDI_SALESMAN_MASTER.
 *
 * `totsale` is a running total maintained by the sales posting code and is shown
 * read-only, exactly as the legacy screen does — editing it here would put the
 * figure out of step with the bills that produced it.
 */
export default function SalesmenPage() {
  return (
    <MasterCrudPage
      title="Salesman"
      subtitle="Sales staff, their commission rate and the ledger account commission posts to."
      permission="MDI_SALESMAN_MASTER"
      resource="/masters/salesmen"
      queryKey="salesmen"
      searchPlaceholder="Search code or name…"
      columns={[
        { key: 'code', header: 'Code', sortKey: 'code', width: '8rem', className: 'font-mono font-semibold' },
        { key: 'name', header: 'Name', sortKey: 'name' },
        { key: 'cat', header: 'Category', sortKey: 'category', width: '7rem' },
        {
          key: 'comn',
          header: 'Commission',
          sortKey: 'commission',
          align: 'right',
          width: '8rem',
          render: (row) => percent(row.comn),
        },
        { key: 'accode', header: 'Account', width: '9rem', className: 'font-mono' },
        {
          key: 'totsale',
          header: 'Total sales',
          align: 'right',
          width: '10rem',
          render: (row) => money(row.totsale, { blankOnZero: true }),
        },
        {
          key: 'active',
          header: 'Active',
          align: 'center',
          width: '6rem',
          render: (row) =>
            row.active ? (
              <span className="badge bg-ok-bg text-ok-text">Active</span>
            ) : (
              <span className="badge bg-surface-sunken text-brand-500">Inactive</span>
            ),
        },
      ]}
      toFormValues={(record) => ({
        code: record.code,
        name: record.name,
        cat: record.cat ?? '',
        comn: record.comn ?? 0,
        accode: record.accode ?? '',
        active: record.active !== false,
      })}
      newRecordDefaults={{ comn: 0, active: true }}
      toPayload={(values) => ({
        code: values.code,
        name: values.name,
        cat: values.cat || '',
        comn: Number(values.comn || 0),
        accode: values.accode || '',
        active: Boolean(values.active),
      })}
      renderForm={(values, setValue, errors, mode) => (
        <>
          <TextInput
            label="Code"
            required
            uppercase
            maxLength={8}
            disabled={mode === 'edit'}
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
            label="Category"
            maxLength={5}
            uppercase
            hint="Used to group salesmen in the category-wise sales report."
            value={values.cat ?? ''}
            error={errors.cat}
            onChange={(event) => setValue('cat', event.target.value)}
          />
          <NumberInput
            label="Commission %"
            decimals={2}
            value={values.comn ?? 0}
            error={errors.comn}
            onChange={(event) => setValue('comn', event.target.value)}
          />
          <AccountPicker
            label="Commission account"
            value={values.accode}
            onChange={(account) => setValue('accode', account?.accode ?? '')}
            error={errors.accode}
            hint="Ledger account commission is posted to."
          />
          <CheckboxInput
            label="Active"
            hint="Inactive salesmen are hidden from the transaction screens but keep their history."
            checked={Boolean(values.active)}
            onChange={(event) => setValue('active', event.target.checked)}
          />
        </>
      )}
      deleteConfirm={(record) =>
        `Delete salesman "${record.name}" (${record.code})? This is refused while sales bills are attributed to them.`
      }
    />
  );
}
