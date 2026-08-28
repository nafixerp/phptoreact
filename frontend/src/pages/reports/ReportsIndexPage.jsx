import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { PageHeader } from '@/components/common/PageHeader';
import { SearchBox } from '@/components/common/SearchBox';
import { Loader } from '@/components/common/Loader';
import { EmptyState, ErrorState } from '@/components/common/States';

/**
 * Report catalogue.
 *
 * Served from `config/reports.php`, already filtered to the caller's grants, so the
 * list never offers a report that would only return 403 (§87).
 */
export default function ReportsIndexPage() {
  const [filter, setFilter] = useState('');

  const catalogue = useQuery({
    queryKey: ['reports'],
    queryFn: () => api.get('/reports'),
    staleTime: 5 * 60 * 1000,
  });

  const grouped = useMemo(() => {
    const needle = filter.trim().toLowerCase();
    const reports = (catalogue.data ?? []).filter(
      (report) => !needle || report.title.toLowerCase().includes(needle) || report.key.includes(needle),
    );

    return reports.reduce((groups, report) => {
      (groups[report.group] ??= []).push(report);
      return groups;
    }, {});
  }, [catalogue.data, filter]);

  if (catalogue.isLoading) return <Loader label="Loading report catalogue…" />;
  if (catalogue.isError) return <ErrorState error={catalogue.error} onRetry={catalogue.refetch} />;

  const total = catalogue.data?.length ?? 0;
  const shown = Object.values(grouped).reduce((sum, list) => sum + list.length, 0);

  return (
    <>
      <PageHeader
        title="Reports"
        subtitle={`${total} report${total === 1 ? '' : 's'} available to your account.`}
        breadcrumbs={[{ label: 'Reports' }]}
      />

      <SearchBox
        value={filter}
        onChange={setFilter}
        placeholder="Find a report…"
        className="mb-4 w-full sm:w-96"
        autoFocus
      />

      {shown === 0 && (
        <EmptyState
          icon="fa-file-lines"
          title="No report matches"
          description="Try a different word, or clear the filter."
        />
      )}

      <div className="space-y-5">
        {Object.entries(grouped).map(([group, reports]) => (
          <section key={group}>
            <h2 className="mb-2 text-xs font-bold uppercase tracking-wide text-brand-500">
              {group} <span className="font-normal text-brand-300">({reports.length})</span>
            </h2>

            <div className="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
              {reports.map((report) => (
                <Link
                  key={report.key}
                  to={`/reports/view/${report.key}`}
                  className="panel flex items-start gap-2 p-3 transition-colors hover:border-brand-400 hover:bg-brand-50"
                >
                  <i className="fas fa-file-lines mt-0.5 text-brand-300" aria-hidden="true" />
                  <span className="min-w-0">
                    <span className="block truncate text-sm font-semibold text-brand-800">{report.title}</span>
                    <span className="block truncate text-2xs text-brand-400">
                      {report.filters?.length ?? 0} filter{report.filters?.length === 1 ? '' : 's'}
                      {report.permission ? ` · ${report.permission}` : ''}
                    </span>
                  </span>
                </Link>
              ))}
            </div>
          </section>
        ))}
      </div>
    </>
  );
}
