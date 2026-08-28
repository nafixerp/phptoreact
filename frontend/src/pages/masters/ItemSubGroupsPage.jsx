import { MasterCrudPage } from './MasterCrudPage';
import { TextInput } from '@/components/forms/Fields';

/**
 * Item Sub-Group master — `itemsubgrp`. Permission MDI_SUB_GROUPS.
 *
 * The delete guard is inherited from the original controller and is deliberately
 * unusual: it blocks the delete when the code appears in `barcode.counter`, not
 * in an item sub-group column. That is what the running system does, so it is
 * what the API enforces (§59) — the wording below reflects it honestly.
 */
export default function ItemSubGroupsPage() {
  return (
    <MasterCrudPage
      title="Item Sub Group"
      subtitle="Second-level grouping beneath item groups."
      permission="MDI_SUB_GROUPS"
      resource="/masters/item-sub-groups"
      queryKey="item-sub-groups"
      searchPlaceholder="Search code or name…"
      columns={[
        { key: 'code', header: 'Code', sortKey: 'code', width: '10rem', className: 'font-mono font-semibold' },
        { key: 'name', header: 'Name', sortKey: 'name' },
      ]}
      toFormValues={(record) => ({ code: record.code, name: record.name })}
      renderForm={(values, setValue, errors, mode) => (
        <>
          <TextInput
            label="Code"
            required
            uppercase
            maxLength={10}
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
        </>
      )}
      deleteConfirm={(record) =>
        `Delete sub group "${record.name}" (${record.code})? This is refused if the code is in use in the barcode table.`
      }
    />
  );
}
