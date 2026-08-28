import { MasterCrudPage } from './MasterCrudPage';
import { NumberInput, TextInput } from '@/components/forms/Fields';

/** Sales Counter master — `counter`. Permission MDI_COUNTERS. */
export default function CountersPage() {
  return (
    <MasterCrudPage
      title="Counter"
      subtitle="Sales counters. Each carries its own bill-number seed and holds its own stock."
      permission="MDI_COUNTERS"
      resource="/masters/counters"
      queryKey="counters"
      searchPlaceholder="Search code or name…"
      columns={[
        { key: 'code', header: 'Code', sortKey: 'code', width: '8rem', className: 'font-mono font-semibold' },
        { key: 'name', header: 'Name', sortKey: 'name' },
        { key: 'startbillno', header: 'Start bill no.', align: 'right', width: '10rem' },
      ]}
      toFormValues={(record) => ({ code: record.code, name: record.name, startbillno: record.startbillno ?? 0 })}
      newRecordDefaults={{ startbillno: 0 }}
      toPayload={(values) => ({
        code: values.code,
        name: values.name,
        startbillno: Number(values.startbillno || 0),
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
            maxLength={15}
            value={values.name ?? ''}
            error={errors.name}
            onChange={(event) => setValue('name', event.target.value)}
          />
          <NumberInput
            label="Start bill number"
            decimals={0}
            hint="Seed for this counter's own invoice sequence. Changing it on a live counter can create duplicate bill numbers."
            value={values.startbillno ?? 0}
            error={errors.startbillno}
            onChange={(event) => setValue('startbillno', event.target.value)}
          />
        </>
      )}
      deleteConfirm={(record) =>
        `Delete counter "${record.name}" (${record.code})? This is refused while barcodes or stock balances reference it.`
      }
    />
  );
}
