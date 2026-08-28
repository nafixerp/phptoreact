import clsx from 'clsx';

const PER_PAGE_OPTIONS = [25, 50, 100, 200];

/**
 * Server-side pagination controls.
 *
 * Shows the true total from the API rather than a count of loaded rows, because
 * these lists never hold the full result set in the browser (§26).
 */
export function Pagination({ meta, onPageChange, onPerPageChange }) {
  const page = meta?.current_page ?? 1;
  const lastPage = Math.max(1, meta?.last_page ?? 1);
  const total = meta?.total ?? 0;

  const go = (target) => {
    const next = Math.min(lastPage, Math.max(1, target));
    if (next !== page) onPageChange(next);
  };

  return (
    <div className="flex flex-wrap items-center justify-between gap-3 border-t border-line bg-surface-muted px-3 py-2 text-xs text-brand-600">
      <div>
        {total > 0 ? (
          <>
            Showing <strong>{meta.from ?? 0}</strong>–<strong>{meta.to ?? 0}</strong> of{' '}
            <strong>{total.toLocaleString()}</strong>
          </>
        ) : (
          'No records'
        )}
      </div>

      <div className="flex items-center gap-3">
        {onPerPageChange && (
          <label className="flex items-center gap-1.5">
            <span className="hidden sm:inline">Rows</span>
            <select
              value={meta?.per_page ?? 25}
              onChange={(event) => onPerPageChange(Number(event.target.value))}
              className="h-7 rounded border border-line-strong bg-white px-1.5 text-xs"
            >
              {PER_PAGE_OPTIONS.map((n) => (
                <option key={n} value={n}>
                  {n}
                </option>
              ))}
            </select>
          </label>
        )}

        <div className="flex items-center gap-1">
          <PageButton icon="fa-angles-left" label="First page" disabled={page <= 1} onClick={() => go(1)} />
          <PageButton icon="fa-angle-left" label="Previous page" disabled={page <= 1} onClick={() => go(page - 1)} />
          <span className="px-2 font-semibold text-brand-700">
            {page} / {lastPage}
          </span>
          <PageButton
            icon="fa-angle-right"
            label="Next page"
            disabled={page >= lastPage}
            onClick={() => go(page + 1)}
          />
          <PageButton
            icon="fa-angles-right"
            label="Last page"
            disabled={page >= lastPage}
            onClick={() => go(lastPage)}
          />
        </div>
      </div>
    </div>
  );
}

function PageButton({ icon, label, disabled, onClick }) {
  return (
    <button
      type="button"
      aria-label={label}
      disabled={disabled}
      onClick={onClick}
      className={clsx(
        'flex h-7 w-7 items-center justify-center rounded border border-line-strong bg-white',
        disabled ? 'cursor-not-allowed opacity-40' : 'hover:bg-brand-50',
      )}
    >
      <i className={clsx('fas text-[10px]', icon)} aria-hidden="true" />
    </button>
  );
}
