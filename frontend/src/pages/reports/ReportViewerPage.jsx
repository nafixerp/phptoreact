import { useEffect, useMemo, useState } from 'react';
import { useParams, useSearchParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api, API_BASE } from '@/api/client';
import { getToken } from '@/services/session';
import { PageHeader } from '@/components/common/PageHeader';
import { Button } from '@/components/common/Button';
import { FilterPanel } from '@/components/common/FilterPanel';
import { Loader } from '@/components/common/Loader';
import { Alert, EmptyState, ErrorState } from '@/components/common/States';
import { useToast } from '@/hooks/useToast';
import { displayDate, firstOfMonthIso, money, todayIso } from '@/utils/format';

/**
 * Generic report viewer.
 *
 * The API returns the data the legacy Blade view would have rendered, so the
 * figures here are produced by the report's own SQL — the same query the business
 * already reconciles against (§55, §93). This screen renders that payload: every
 * list of rows becomes a table, every scalar becomes a summary figure.
 *
 * A report with a bespoke layout gets its own component; this covers the rest
 * without 122 near-identical files.
 */
export default function ReportViewerPage() {
  const { key } = useParams();
  const [searchParams, setSearchParams] = useSearchParams();
  const toast = useToast();
  const [exporting, setExporting] = useState(false);

  const catalogue = useQuery({
    queryKey: ['reports'],
    queryFn: () => api.get('/reports'),
    staleTime: 5 * 60 * 1000,
  });

  const definition = catalogue.data?.find((report) => report.key === key);

  // Only the filters that read as report parameters are offered; a controller
  // reads plenty of incidental request keys that are not user-facing.
  const filters = useMemo(() => {
    const meaningful = (definition?.filters ?? []).filter((filter) =>
      ['date1', 'date2', 'from', 'to', 'accode', 'code', 'type', 'form', 'group', 'search'].includes(filter.name),
    );
    return meaningful.map((filter) => ({
      ...filter,
      label: LABELS[filter.name] ?? filter.name,
    }));
  }, [definition]);

  const [values, setValues] = useState({});

  useEffect(() => {
    const initial = {};
    for (const filter of filters) {
      const fromUrl = searchParams.get(filter.name);
      initial[filter.name] =
        fromUrl ?? (filter.name === 'date1' || filter.name === 'from' ? firstOfMonthIso()
          : filter.name === 'date2' || filter.name === 'to' ? todayIso()
          : '');
    }
    setValues(initial);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [key, filters.length]);

  const params = useMemo(() => {
    const out = { show: 1 };
    for (const [name, value] of Object.entries(values)) {
      if (value !== '' && value !== null && value !== undefined) out[name] = value;
    }
    return out;
  }, [values]);

  const report = useQuery({
    queryKey: ['report', key, params],
    queryFn: ({ signal }) => api.get(`/reports/${key}`, { params, signal }),
    enabled: Boolean(key),
  });

  const tables = useMemo(() => extractTables(report.data?.result), [report.data]);
  const scalars = useMemo(() => extractScalars(report.data?.result), [report.data]);

  const exportCsv = async (collection) => {
    setExporting(true);
    try {
      // Streamed download: fetched with the bearer token, then handed to the
      // browser as a blob. A plain link cannot carry the Authorization header.
      const response = await api.raw.get(`/reports/${key}/export`, {
        params: { ...params, collection },
        responseType: 'blob',
      });

      const url = URL.createObjectURL(response.data);
      const link = document.createElement('a');
      link.href = url;
      link.download = `${key}-${todayIso()}.csv`;
      document.body.appendChild(link);
      link.click();
      link.remove();
      URL.revokeObjectURL(url);
    } catch (error) {
      toast.error(error.message ?? 'Export failed', 'Could not export');
    } finally {
      setExporting(false);
    }
  };

  if (catalogue.isLoading) return <Loader label="Loading report…" />;

  if (!definition) {
    return (
      <EmptyState
        icon="fa-file-circle-question"
        title="Unknown report"
        description={`No report is registered under the key "${key}".`}
      />
    );
  }

  return (
    <>
      <PageHeader
        title={definition.title}
        subtitle={definition.legacy_path ? `Legacy screen: ${definition.legacy_path}` : undefined}
        breadcrumbs={[{ label: 'Reports', to: '/reports' }, { label: definition.group }, { label: definition.title }]}
        actions={
          <>
            <Button variant="secondary" icon="fa-print" onClick={() => window.print()}>
              Print
            </Button>
            <Button
              variant="secondary"
              icon="fa-file-csv"
              loading={exporting}
              disabled={tables.length === 0}
              onClick={() => exportCsv(tables[0]?.name)}
            >
              Export CSV
            </Button>
          </>
        }
      />

      {filters.length > 0 && (
        <FilterPanel
          filters={filters}
          values={values}
          onChange={setValues}
          applying={report.isFetching}
          onApply={() => {
            setSearchParams(
              Object.fromEntries(Object.entries(values).filter(([, v]) => v !== '' && v != null)),
              { replace: true },
            );
            report.refetch();
          }}
          onReset={() => {
            setValues(Object.fromEntries(filters.map((f) => [f.name, ''])));
            setSearchParams({}, { replace: true });
          }}
        />
      )}

      {report.isLoading && <Loader label="Running the report…" />}
      {report.isError && <ErrorState error={report.error} onRetry={report.refetch} />}

      {report.data && (
        <div className="space-y-4">
          {scalars.length > 0 && (
            <div className="grid grid-cols-2 gap-2 sm:grid-cols-4">
              {scalars.map(({ label, value }) => (
                <div key={label} className="panel p-3">
                  <p className="text-2xs uppercase tracking-wide text-brand-400">{label}</p>
                  <p className="num text-base font-bold text-brand-800">{value}</p>
                </div>
              ))}
            </div>
          )}

          {tables.length === 0 && !report.isFetching && (
            <Alert tone="info">
              This report returned no rows for the selected filters. Adjust the date range and run it again.
            </Alert>
          )}

          {tables.map((table) => (
            <ReportTable key={table.name} table={table} onExport={() => exportCsv(table.name)} />
          ))}
        </div>
      )}
    </>
  );
}

function ReportTable({ table, onExport }) {
  const columns = useMemo(() => Object.keys(table.rows[0] ?? {}), [table.rows]);

  return (
    <section className="panel overflow-hidden">
      <div className="panel-head">
        <span>
          {humanise(table.name)}{' '}
          <span className="font-normal text-brand-400">({table.rows.length.toLocaleString()} rows)</span>
        </span>
        <Button variant="ghost" icon="fa-file-csv" onClick={onExport} className="no-print">
          Export
        </Button>
      </div>

      <div className="max-h-[65vh] overflow-auto">
        <table className="w-full border-collapse text-xs">
          <thead className="sticky top-0">
            <tr className="bg-surface-muted text-left">
              {columns.map((column) => (
                <th key={column} className="whitespace-nowrap border-b border-line px-2 py-1.5 font-bold text-brand-700">
                  {humanise(column)}
                </th>
              ))}
            </tr>
          </thead>
          <tbody>
            {table.rows.map((row, index) => (
              <tr key={index} className="border-b border-line/60 odd:bg-white even:bg-surface-muted/40">
                {columns.map((column) => (
                  <td key={column} className={cellClass(column, row[column])}>
                    {formatCell(column, row[column])}
                  </td>
                ))}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </section>
  );
}

/* ── payload shaping ─────────────────────────────────────────────────────── */

const LABELS = {
  date1: 'From date',
  date2: 'To date',
  from: 'From date',
  to: 'To date',
  accode: 'Account code',
  code: 'Code',
  type: 'Type',
  form: 'Form',
  group: 'Group',
  search: 'Search',
};

/** Every array-of-objects in the payload becomes a table. */
function extractTables(result) {
  if (!result || typeof result !== 'object') return [];

  return Object.entries(result)
    .filter(([, value]) => Array.isArray(value) && value.length > 0 && typeof value[0] === 'object' && value[0] !== null)
    .map(([name, rows]) => ({ name, rows }));
}

/** Numeric and short scalar values become summary tiles. */
function extractScalars(result) {
  if (!result || typeof result !== 'object') return [];

  return Object.entries(result)
    .filter(([name, value]) => {
      if (typeof value === 'number') return true;
      if (typeof value !== 'string') return false;
      return /^-?\d+(\.\d+)?$/.test(value) && !/date|from|to|type|form/i.test(name);
    })
    .slice(0, 8)
    .map(([name, value]) => ({ label: humanise(name), value: money(value) }));
}

function humanise(key) {
  return String(key)
    .replace(/[_.]/g, ' ')
    .replace(/([a-z])([A-Z])/g, '$1 $2')
    .replace(/\b\w/g, (c) => c.toUpperCase());
}

const NUMERIC = /(amount|amt|balance|bal|total|qty|weight|wgt|rate|debit|credit|value|cost|price|opbal|clbal|discount|tax)/i;
const DATE = /(date|tdate|adate|duedate)/i;

function cellClass(column, value) {
  if (NUMERIC.test(column) && value !== null && value !== '' && !Number.isNaN(Number(value))) {
    return 'num px-2 py-1';
  }
  return 'px-2 py-1';
}

function formatCell(column, value) {
  if (value === null || value === undefined || value === '') return '';
  if (typeof value === 'object') return JSON.stringify(value);
  if (DATE.test(column) && /^\d{4}-\d{2}-\d{2}/.test(String(value))) return displayDate(value);
  if (NUMERIC.test(column) && !Number.isNaN(Number(value))) return money(value);
  return String(value);
}
