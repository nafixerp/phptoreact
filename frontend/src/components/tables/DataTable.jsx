import clsx from 'clsx';
import { useCallback } from 'react';
import { TableSkeleton } from '@/components/common/Loader';
import { EmptyState, ErrorState } from '@/components/common/States';
import { Pagination } from './Pagination';

/**
 * The list view every register and master screen uses.
 *
 * Deliberately server-driven: sorting and paging emit callbacks and never reorder
 * or slice in the browser. Several of these tables sit on tables with tens of
 * thousands of rows (§26, §27), and the totals shown in the footer are period
 * totals from the server, not a sum of the visible page.
 *
 * Column definition:
 *   { key, header, sortKey?, align?, width?, className?, render?(row), footer? }
 */
export function DataTable({
  columns,
  rows,
  rowKey,
  loading = false,
  error = null,
  onRetry,
  sort,
  direction = 'asc',
  onSortChange,
  meta,
  onPageChange,
  onPerPageChange,
  onRowClick,
  selectedKey,
  emptyTitle = 'No records found',
  emptyDescription,
  emptyAction,
  totals,
  dense = false,
  stickyHeader = true,
  caption,
  className,
}) {
  const keyOf = useCallback(
    (row, index) => (typeof rowKey === 'function' ? rowKey(row) : (row?.[rowKey] ?? index)),
    [rowKey],
  );

  const handleSort = (column) => {
    if (!column.sortKey || !onSortChange) return;
    const nextDirection = sort === column.sortKey && direction === 'asc' ? 'desc' : 'asc';
    onSortChange(column.sortKey, nextDirection);
  };

  if (error) {
    return (
      <div className="panel">
        <ErrorState error={error} onRetry={onRetry} />
      </div>
    );
  }

  const showEmpty = !loading && (!rows || rows.length === 0);

  return (
    <div className={clsx('panel overflow-hidden', className)}>
      <div className="overflow-x-auto">
        <table className="w-full border-collapse text-sm">
          {caption && <caption className="sr-only">{caption}</caption>}

          <thead className={clsx(stickyHeader && 'sticky top-0 z-10')}>
            <tr className="bg-surface-muted text-left">
              {columns.map((column) => {
                const sortable = Boolean(column.sortKey && onSortChange);
                const active = sort === column.sortKey;
                return (
                  <th
                    key={column.key}
                    scope="col"
                    style={column.width ? { width: column.width } : undefined}
                    aria-sort={active ? (direction === 'asc' ? 'ascending' : 'descending') : undefined}
                    className={clsx(
                      'whitespace-nowrap border-b border-line px-2.5 py-2 text-xs font-bold text-brand-700',
                      column.align === 'right' && 'text-right',
                      column.align === 'center' && 'text-center',
                      sortable && 'cursor-pointer select-none hover:bg-brand-50',
                    )}
                    onClick={sortable ? () => handleSort(column) : undefined}
                  >
                    <span className="inline-flex items-center gap-1">
                      {column.header}
                      {sortable && (
                        <i
                          aria-hidden="true"
                          className={clsx(
                            'fas text-[9px]',
                            active
                              ? direction === 'asc'
                                ? 'fa-arrow-up-short-wide text-brand-600'
                                : 'fa-arrow-down-wide-short text-brand-600'
                              : 'fa-sort text-brand-200',
                          )}
                        />
                      )}
                    </span>
                  </th>
                );
              })}
            </tr>
          </thead>

          {loading ? (
            <TableSkeleton columns={columns.length} rows={dense ? 12 : 8} />
          ) : (
            <tbody>
              {rows?.map((row, index) => {
                const key = keyOf(row, index);
                const selected = selectedKey !== undefined && String(selectedKey) === String(key);
                return (
                  <tr
                    key={key}
                    onClick={onRowClick ? () => onRowClick(row) : undefined}
                    className={clsx(
                      'border-b border-line/70',
                      onRowClick && 'cursor-pointer',
                      selected ? 'bg-brand-100' : 'odd:bg-white even:bg-surface-muted/40 hover:bg-brand-50',
                    )}
                  >
                    {columns.map((column) => (
                      <td
                        key={column.key}
                        className={clsx(
                          dense ? 'px-2 py-1' : 'px-2.5 py-1.5',
                          column.align === 'right' && 'num',
                          column.align === 'center' && 'text-center',
                          column.className,
                        )}
                      >
                        {column.render ? column.render(row) : row?.[column.key]}
                      </td>
                    ))}
                  </tr>
                );
              })}
            </tbody>
          )}

          {totals && !loading && rows?.length > 0 && (
            <tfoot>
              <tr className="border-t-2 border-line-strong bg-surface-muted font-bold">
                {columns.map((column) => (
                  <td
                    key={column.key}
                    className={clsx(
                      'px-2.5 py-2 text-xs',
                      column.align === 'right' && 'num',
                      column.align === 'center' && 'text-center',
                    )}
                  >
                    {column.footer ? column.footer(totals) : null}
                  </td>
                ))}
              </tr>
            </tfoot>
          )}
        </table>
      </div>

      {showEmpty && <EmptyState title={emptyTitle} description={emptyDescription} action={emptyAction} />}

      {meta && onPageChange && (
        <Pagination meta={meta} onPageChange={onPageChange} onPerPageChange={onPerPageChange} />
      )}
    </div>
  );
}
