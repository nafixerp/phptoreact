import clsx from 'clsx';

export function Loader({ label = 'Loading…', className, inline = false }) {
  return (
    <div
      role="status"
      aria-live="polite"
      className={clsx(
        'flex items-center gap-2 text-sm text-brand-600',
        inline ? '' : 'justify-center py-10',
        className,
      )}
    >
      <i className="fas fa-circle-notch fa-spin" aria-hidden="true" />
      <span>{label}</span>
    </div>
  );
}

/**
 * Placeholder rows for a table that is loading.
 *
 * Shown instead of a single spinner so the page does not collapse and reflow when
 * the data lands — on a slow shop-floor connection that jump is what makes people
 * click the wrong row.
 */
export function TableSkeleton({ columns = 5, rows = 8 }) {
  return (
    <tbody aria-hidden="true">
      {Array.from({ length: rows }).map((_, r) => (
        <tr key={r} className="border-b border-line/70">
          {Array.from({ length: columns }).map((__, c) => (
            <td key={c} className="px-2.5 py-2">
              <div className="h-3 animate-pulse rounded bg-surface-sunken" />
            </td>
          ))}
        </tr>
      ))}
    </tbody>
  );
}
