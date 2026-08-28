import { useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useListQuery } from '@/hooks/useListQuery';
import { useToast } from '@/hooks/useToast';
import { useAuth } from '@/store/AuthContext';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { Button } from '@/components/common/Button';
import { DataTable } from '@/components/tables/DataTable';
import { Modal, ConfirmDialog } from '@/components/modals/Modal';
import { Alert } from '@/components/common/States';

/**
 * The list + create/edit/delete screen shared by the code/name masters.
 *
 * The legacy screens used an Add/Edit/Delete *mode* switch with the whole page
 * re-rendering per mode. This keeps the same one-screen shape — list on the left,
 * record on the right — but as a dialog, which is what makes the layout work on a
 * tablet as well as a desktop (§45) without changing how the work flows (§43).
 *
 * Server validation is authoritative: a 422 is unpacked into per-field messages
 * so the same rule the API enforces is what the user sees (§28).
 */
export function MasterCrudPage({
  title,
  subtitle,
  permission,
  resource,                 // '/masters/item-groups'
  queryKey,
  columns,
  rowKey = 'code',
  defaultSort = 'name',
  searchPlaceholder = 'Search…',
  emptyDescription,
  renderForm,               // (values, setValue, errors, mode) => ReactNode
  toFormValues,             // record -> form values
  toPayload = (values) => values,
  newRecordDefaults = {},
  deleteConfirm = (record) => `Delete "${record?.name || record?.code}"? This cannot be undone.`,
  extraFilters,
  headerActions,
}) {
  const [searchParams, setSearchParams] = useSearchParams();
  const queryClient = useQueryClient();
  const toast = useToast();
  const { canWrite } = useAuth();

  const list = useListQuery({
    key: queryKey,
    url: resource,
    defaultSort,
    searchParams,
    setSearchParams,
  });

  const [dialog, setDialog] = useState(null);        // { mode: 'create'|'edit', record }
  const [values, setValues] = useState({});
  const [errors, setErrors] = useState({});
  const [formError, setFormError] = useState(null);
  const [pendingDelete, setPendingDelete] = useState(null);

  useEffect(() => {
    if (!dialog) return;
    setErrors({});
    setFormError(null);
    setValues(dialog.mode === 'edit' ? toFormValues(dialog.record) : { ...newRecordDefaults });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [dialog]);

  const setValue = (name, value) => {
    setValues((current) => ({ ...current, [name]: value }));
    setErrors((current) => {
      if (!current[name]) return current;
      const next = { ...current };
      delete next[name];
      return next;
    });
  };

  const invalidate = () => queryClient.invalidateQueries({ queryKey: [queryKey] });

  const save = useMutation({
    mutationFn: ({ mode, record, payload }) =>
      mode === 'create'
        ? api.post(resource, payload)
        : api.put(`${resource}/${encodeURIComponent(record[rowKey])}`, payload),
    onSuccess: (_data, variables) => {
      toast.success(variables.mode === 'create' ? `${title} added.` : `${title} updated.`);
      setDialog(null);
      invalidate();
    },
    onError: (error) => {
      if (error.isValidation) {
        setErrors(
          Object.fromEntries(Object.entries(error.errors).map(([field, messages]) => [field, messages[0]])),
        );
        setFormError(null);
      } else {
        setFormError(error.message);
      }
    },
  });

  const remove = useMutation({
    mutationFn: (record) => api.delete(`${resource}/${encodeURIComponent(record[rowKey])}`),
    onSuccess: () => {
      toast.success(`${title} deleted.`);
      setPendingDelete(null);
      invalidate();
    },
    onError: (error) => {
      // A 409 here is a referential guard — the record is in use. That is
      // information, not a failure, so it stays on screen until dismissed.
      toast.error(error.message, 'Cannot delete');
      setPendingDelete(null);
    },
  });

  const actionColumn = {
    key: '__actions',
    header: '',
    width: '5rem',
    align: 'center',
    render: (row) => (
      <span className="flex justify-center gap-1 no-print">
        <button
          type="button"
          title="Edit"
          aria-label={`Edit ${row[rowKey]}`}
          disabled={!canWrite}
          onClick={(event) => {
            event.stopPropagation();
            setDialog({ mode: 'edit', record: row });
          }}
          className="h-6 w-6 rounded text-brand-500 hover:bg-brand-100 disabled:opacity-30"
        >
          <i className="fas fa-pen text-[10px]" aria-hidden="true" />
        </button>
        <button
          type="button"
          title="Delete"
          aria-label={`Delete ${row[rowKey]}`}
          disabled={!canWrite}
          onClick={(event) => {
            event.stopPropagation();
            setPendingDelete(row);
          }}
          className="h-6 w-6 rounded text-danger-text hover:bg-danger-bg disabled:opacity-30"
        >
          <i className="fas fa-trash text-[10px]" aria-hidden="true" />
        </button>
      </span>
    ),
  };

  return (
    <>
      <PageHeader
        title={title}
        subtitle={subtitle}
        breadcrumbs={[{ label: 'Masters' }, { label: title }]}
        actions={
          <>
            {headerActions}
            <Button
              variant="primary"
              icon="fa-plus"
              disabled={!canWrite}
              title={canWrite ? undefined : 'Your account is read-only'}
              onClick={() => setDialog({ mode: 'create' })}
            >
              New
            </Button>
          </>
        }
      />

      <div className="mb-3 flex flex-wrap items-center gap-2 no-print">
        <SearchBox
          value={list.state.search}
          onChange={list.setSearch}
          placeholder={searchPlaceholder}
          className="w-full sm:w-72"
        />
        {extraFilters?.(list)}
        {(list.state.search || Object.values(list.state.filters ?? {}).some(Boolean)) && (
          <Button variant="ghost" icon="fa-eraser" onClick={list.reset}>
            Clear
          </Button>
        )}
      </div>

      <DataTable
        columns={[...columns, actionColumn]}
        rows={list.rows}
        rowKey={rowKey}
        loading={list.isLoading}
        error={list.error}
        onRetry={list.refetch}
        sort={list.state.sort}
        direction={list.state.direction}
        onSortChange={list.setSort}
        meta={list.meta}
        onPageChange={list.setPage}
        onPerPageChange={list.setPerPage}
        onRowClick={(row) => canWrite && setDialog({ mode: 'edit', record: row })}
        emptyTitle={`No ${title.toLowerCase()} records`}
        emptyDescription={emptyDescription}
        caption={`${title} list`}
      />

      <Modal
        open={Boolean(dialog)}
        onClose={() => setDialog(null)}
        busy={save.isPending}
        title={dialog?.mode === 'edit' ? `Edit ${title} — ${dialog.record?.[rowKey]}` : `New ${title}`}
        footer={
          <>
            <Button variant="secondary" onClick={() => setDialog(null)} disabled={save.isPending}>
              Cancel
            </Button>
            <Button
              variant="primary"
              icon="fa-floppy-disk"
              loading={save.isPending}
              onClick={() =>
                save.mutate({ mode: dialog.mode, record: dialog.record, payload: toPayload(values) })
              }
            >
              Save
            </Button>
          </>
        }
      >
        {formError && (
          <Alert tone="danger" title="Could not save" className="mb-3">
            {formError}
          </Alert>
        )}

        <form
          onSubmit={(event) => {
            event.preventDefault();
            save.mutate({ mode: dialog.mode, record: dialog.record, payload: toPayload(values) });
          }}
          className="space-y-3"
        >
          {renderForm(values, setValue, errors, dialog?.mode)}
          {/* Submit on Enter without a second visible button. */}
          <button type="submit" className="hidden" aria-hidden="true" tabIndex={-1} />
        </form>
      </Modal>

      <ConfirmDialog
        open={Boolean(pendingDelete)}
        tone="danger"
        title={`Delete ${title}`}
        message={pendingDelete ? deleteConfirm(pendingDelete) : ''}
        confirmLabel="Delete"
        busy={remove.isPending}
        onConfirm={() => remove.mutate(pendingDelete)}
        onCancel={() => setPendingDelete(null)}
      />
    </>
  );
}
