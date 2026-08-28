import { MasterCrudPage } from './MasterCrudPage';
import { CheckboxInput, TextInput } from '@/components/forms/Fields';

/**
 * Stock Type master — `stktype`. Permission MDI_STOCK_TYPE.
 *
 * Exactly one type may be the default; setting a new one clears the previous
 * default server-side, so the list can never show two.
 */
export default function StockTypesPage() {
  return (
    <MasterCrudPage
      title="Stock Type"
      subtitle="Classification applied to barcoded stock and item defaults."
      permission="MDI_STOCK_TYPE"
      resource="/masters/stock-types"
      queryKey="stock-types"
      searchPlaceholder="Search code or name…"
      columns={[
        { key: 'code', header: 'Code', sortKey: 'code', width: '8rem', className: 'font-mono font-semibold' },
        { key: 'name', header: 'Name', sortKey: 'name' },
        {
          key: 'is_default',
          header: 'Default',
          align: 'center',
          width: '7rem',
          render: (row) =>
            row.is_default ? <span className="badge bg-ok-bg text-ok-text">Default</span> : <span className="text-brand-300">—</span>,
        },
        {
          key: 'compare',
          header: 'In comparison',
          align: 'center',
          width: '9rem',
          render: (row) => (row.compare ? <i className="fas fa-check text-ok-text" aria-label="Yes" /> : <span className="text-brand-300">—</span>),
        },
      ]}
      toFormValues={(record) => ({
        code: record.code,
        name: record.name,
        is_default: Boolean(record.is_default),
        compare: Boolean(record.compare),
      })}
      newRecordDefaults={{ is_default: false, compare: false }}
      toPayload={(values) => ({
        code: values.code,
        name: values.name,
        is_default: Boolean(values.is_default),
        compare: Boolean(values.compare),
      })}
      renderForm={(values, setValue, errors, mode) => (
        <>
          <TextInput
            label="Code"
            required
            uppercase
            maxLength={5}
            disabled={mode === 'edit'}
            value={values.code ?? ''}
            error={errors.code}
            onChange={(event) => setValue('code', event.target.value)}
          />
          <TextInput
            label="Name"
            required
            maxLength={20}
            value={values.name ?? ''}
            error={errors.name}
            onChange={(event) => setValue('name', event.target.value)}
          />
          <CheckboxInput
            label="Default stock type"
            hint="Applied to new barcodes that do not name one. Setting this clears the current default."
            checked={Boolean(values.is_default)}
            onChange={(event) => setValue('is_default', event.target.checked)}
          />
          <CheckboxInput
            label="Include in stock comparison reports"
            checked={Boolean(values.compare)}
            onChange={(event) => setValue('compare', event.target.checked)}
          />
        </>
      )}
    />
  );
}
