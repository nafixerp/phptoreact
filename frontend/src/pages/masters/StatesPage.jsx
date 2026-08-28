import { MasterCrudPage } from './MasterCrudPage';
import { TextInput } from '@/components/forms/Fields';
import { Alert } from '@/components/common/States';

/**
 * State master — `state`. Permission MDI_STATES_ADDING.
 *
 * The code doubles as the GST state code. A party's state is compared against the
 * shop's own to decide CGST + SGST versus IGST on every sale, so the code is
 * immutable after creation and a delete is refused while any party uses it.
 */
export default function StatesPage() {
  return (
    <MasterCrudPage
      title="State"
      subtitle="GST place-of-supply codes. These decide intra-state versus inter-state tax."
      permission="MDI_STATES_ADDING"
      resource="/masters/states"
      queryKey="states"
      searchPlaceholder="Search code or name…"
      columns={[
        { key: 'code', header: 'GST code', sortKey: 'code', width: '10rem', className: 'font-mono font-semibold' },
        { key: 'name', header: 'State', sortKey: 'name' },
      ]}
      toFormValues={(record) => ({ code: record.code, name: record.name })}
      renderForm={(values, setValue, errors, mode) => (
        <>
          {mode === 'create' && (
            <Alert tone="warning" title="This affects tax">
              A party&apos;s state decides whether a sale is taxed as CGST + SGST or as IGST.
              Use the official GST state code.
            </Alert>
          )}
          <TextInput
            label="GST state code"
            required
            uppercase
            maxLength={10}
            disabled={mode === 'edit'}
            hint={mode === 'edit' ? 'The code cannot be changed — existing bills are taxed against it.' : undefined}
            value={values.code ?? ''}
            error={errors.code}
            onChange={(event) => setValue('code', event.target.value)}
          />
          <TextInput
            label="State name"
            required
            maxLength={20}
            value={values.name ?? ''}
            error={errors.name}
            onChange={(event) => setValue('name', event.target.value)}
          />
        </>
      )}
      deleteConfirm={(record) =>
        `Delete state "${record.name}"? This is refused while any party is registered in it.`
      }
    />
  );
}
