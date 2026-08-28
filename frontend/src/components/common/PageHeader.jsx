import clsx from 'clsx';
import { Link } from 'react-router-dom';

export function PageHeader({ title, subtitle, breadcrumbs = [], actions, className }) {
  return (
    <header className={clsx('mb-3 flex flex-wrap items-end justify-between gap-3', className)}>
      <div className="min-w-0">
        {breadcrumbs.length > 0 && (
          <nav aria-label="Breadcrumb" className="mb-0.5">
            <ol className="flex flex-wrap items-center gap-1 text-2xs text-brand-500">
              {breadcrumbs.map((crumb, index) => (
                <li key={`${crumb.label}-${index}`} className="flex items-center gap-1">
                  {crumb.to ? (
                    <Link to={crumb.to} className="hover:text-brand-700 hover:underline">
                      {crumb.label}
                    </Link>
                  ) : (
                    <span>{crumb.label}</span>
                  )}
                  {index < breadcrumbs.length - 1 && <i className="fas fa-angle-right text-[8px] opacity-50" aria-hidden="true" />}
                </li>
              ))}
            </ol>
          </nav>
        )}
        <h1 className="truncate text-lg font-bold text-brand-800">{title}</h1>
        {subtitle && <p className="text-xs text-brand-500">{subtitle}</p>}
      </div>

      {actions && <div className="flex flex-wrap items-center gap-2 no-print">{actions}</div>}
    </header>
  );
}
