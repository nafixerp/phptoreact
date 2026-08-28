import { useState } from 'react';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { MasterCrudPage } from './MasterCrudPage';
import { NumberInput, TextInput } from '@/components/forms/Fields';
import { Modal } from '@/components/modals/Modal';
import { Button } from '@/components/common/Button';
import { Alert } from '@/components/common/States';
import { api } from '@/api/client';
import { useToast } from '@/hooks/useToast';

/**
 * Purity / quality type master — `itemsqtype`. Permission MDI_PURITY_TYPE.
 *
 * `touch` is the purity value (916 for 22K, 75 for 18K) and drives every metal
 * valuation in the system, so changing it is not a cosmetic edit.
 *
 * Renaming a code cascades into `items`, `barcode`, `mctable`, `wstgtable` and
 * `pmctable` inside one transaction. The dialog shows how many records will move
 * before the rename runs.
 */
export default function PurityTypesPage() {
  const [renaming, setRenaming] = useState(null);

  return (
    <>
      <MasterCrudPage
        title="Purity Type"
        subtitle="Purity (touch) values. These drive every metal valuation."
        permission="MDI_PURITY_TYPE"
        resource="/masters/purity-types"
        queryKey="purity-types"
        defaultSort="code"
        searchPlaceholder="Search code…"
        columns={[
          { key: 'code', header: 'Code', sortKey: 'code', width: '10rem', className: 'font-mono font-semibold' },
          { key: 'touch', header: 'Touch', sortKey: 'touch', align: 'right', width: '9rem' },
          { key: 'rate', header: 'Rate', sortKey: 'rate', align: 'right', width: '9rem' },
          { key: 'convrate', header: 'Conversion rate', align: 'right', width: '11rem' },
          {
            key: '__rename',
            header: '',
            align: 'center',
            width: '5rem',
            render: (row) => (
              <button
                type="button"
                title="Rename code"
                aria-label={`Rename ${row.code}`}
                onClick={(event) => {
                  event.stopPropagation();
                  setRenaming(row);
                }}
                className="h-6 w-6 rounded text-brand-500 hover:bg-brand-100"
              >
                <i className="fas fa-tag text-[10px]" aria-hidden="true" />
              </button>
            ),
          },
        ]}
        toFormValues={(record) => ({
          code: record.code,
          touch: record.touch ?? 0,
          rate: record.rate ?? '',
          convrate: record.convrate ?? '',
        })}
        newRecordDefaults={{ touch: 0 }}
        toPayload={(values) => ({
          code: values.code,
          touch: Number(values.touch || 0),
          rate: values.rate === '' ? null : Number(values.rate),
          convrate: values.convrate === '' ? null : Number(values.convrate),
        })}
        renderForm={(values, setValue, errors, mode) => (
          <>
            {mode === 'edit' && (
              <Alert tone="warning" title="This changes valuations">
                Touch is used to value stock and price sales. Changing it does not restate
                documents already posted.
              </Alert>
            )}
            <TextInput
              label="Code"
              required
              maxLength={10}
              disabled={mode === 'edit'}
              hint={mode === 'edit' ? 'Use Rename to change a code — it must cascade into the tables that reference it.' : undefined}
              value={values.code ?? ''}
              error={errors.code}
              onChange={(event) => setValue('code', event.target.value)}
            />
            <NumberInput
              label="Touch"
              required
              decimals={3}
              hint="e.g. 916 for 22K, 75 for 18K."
              value={values.touch ?? 0}
              error={errors.touch}
              onChange={(event) => setValue('touch', event.target.value)}
            />
            <NumberInput
              label="Rate"
              decimals={3}
              value={values.rate ?? ''}
              error={errors.rate}
              onChange={(event) => setValue('rate', event.target.value)}
            />
            <NumberInput
              label="Conversion rate"
              decimals={4}
              value={values.convrate ?? ''}
              error={errors.convrate}
              onChange={(event) => setValue('convrate', event.target.value)}
            />
          </>
        )}
        deleteConfirm={(record) =>
          `Delete purity type "${record.code}"? This is refused while any item, barcode or rate table uses it.`
        }
      />

      <RenameDialog record={renaming} onClose={() => setRenaming(null)} />
    </>
  );
}

function RenameDialog({ record, onClose }) {
  const [newCode, setNewCode] = useState('');
  const [error, setError] = useState(null);
  const toast = useToast();
  const queryClient = useQueryClient();

  const rename = useMutation({
    mutationFn: () => api.post(`/masters/purity-types/${encodeURIComponent(record.code)}/rename`, { new_code: newCode }),
    onSuccess: (data) => {
      const moved = Object.values(data?.cascaded ?? {}).reduce((sum, n) => sum + n, 0);
      toast.success(`Renamed to ${data?.code}. ${moved} referencing record(s) updated.`);
      queryClient.invalidateQueries({ queryKey: ['purity-types'] });
      onClose();
      setNewCode('');
    },
    onError: (err) => setError(err.message),
  });

  return (
    <Modal
      open={Boolean(record)}
      onClose={onClose}
      busy={rename.isPending}
      title={`Rename purity code — ${record?.code ?? ''}`}
      size="sm"
      footer={
        <>
          <Button variant="secondary" onClick={onClose} disabled={rename.isPending}>
            Cancel
          </Button>
          <Button variant="primary" icon="fa-tag" loading={rename.isPending} onClick={() => rename.mutate()}>
            Rename
          </Button>
        </>
      }
    >
      {error && (
        <Alert tone="danger" className="mb-3">
          {error}
        </Alert>
      )}

      <Alert tone="warning" title="This updates other tables" className="mb-3">
        The new code is written into <code>items</code>, <code>barcode</code>, <code>mctable</code>,{' '}
        <code>wstgtable</code> and <code>pmctable</code> in one transaction. Nothing is left half-renamed.
      </Alert>

      <TextInput
        label="New code"
        required
        maxLength={10}
        value={newCode}
        onChange={(event) => {
          setNewCode(event.target.value);
          setError(null);
        }}
      />
    </Modal>
  );
}
