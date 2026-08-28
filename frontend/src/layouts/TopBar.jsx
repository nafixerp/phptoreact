import { useEffect, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import clsx from 'clsx';
import { api } from '@/api/client';
import { useAuth } from '@/store/AuthContext';
import { useToast } from '@/hooks/useToast';
import { Modal } from '@/components/modals/Modal';
import { Button } from '@/components/common/Button';
import { money, displayDate } from '@/utils/format';

export function TopBar({ onToggleSidebar }) {
  const { user, config, logout } = useAuth();
  const [menuOpen, setMenuOpen] = useState(false);
  const [companyOpen, setCompanyOpen] = useState(false);
  const menuRef = useRef(null);
  const navigate = useNavigate();

  useEffect(() => {
    function onPointerDown(event) {
      if (menuRef.current && !menuRef.current.contains(event.target)) setMenuOpen(false);
    }
    document.addEventListener('pointerdown', onPointerDown);
    return () => document.removeEventListener('pointerdown', onPointerDown);
  }, []);

  const rates = config?.rates;

  return (
    <header className="app-header sticky top-0 z-20 flex h-12 shrink-0 items-center gap-2 border-b border-line bg-surface px-3 no-print">
      <button
        type="button"
        onClick={onToggleSidebar}
        aria-label="Toggle navigation"
        className="flex h-8 w-8 items-center justify-center rounded text-brand-600 hover:bg-brand-50 lg:hidden"
      >
        <i className="fas fa-bars" aria-hidden="true" />
      </button>

      <Link to="/dashboard" className="min-w-0 truncate text-sm font-bold text-brand-800">
        {config?.shop?.shop_name || user?.company_name || 'Jewellery ERP'}
      </Link>

      {/*
        Today's metal rates. Every sale is priced off them, so they belong in the
        chrome rather than behind a menu — the legacy dashboard shows them the
        same way. Labels come from the API, which mirrors the Rate History screen's
        own column definitions.
      */}
      {rates?.rates?.length > 0 && (
        <div className="ml-3 hidden items-center gap-2 text-2xs text-brand-600 md:flex">
          {rates.rates.slice(0, 4).map((rate) => (
            <RateChip key={rate.key} label={rate.label} value={rate.value} />
          ))}
          {rates.date && <span className="text-brand-400">as of {displayDate(rates.date)}</span>}
        </div>
      )}

      <div className="flex-1" />

      {user?.readonly && (
        <span className="badge border border-warn-border bg-warn-bg text-warn-text">
          <i className="fas fa-eye mr-1" aria-hidden="true" /> Read-only
        </span>
      )}

      <div className="relative" ref={menuRef}>
        <button
          type="button"
          onClick={() => setMenuOpen((open) => !open)}
          aria-expanded={menuOpen}
          aria-haspopup="menu"
          className="flex h-8 items-center gap-2 rounded border border-line px-2 text-xs text-brand-700 hover:bg-brand-50"
        >
          <i className="fas fa-user-circle text-brand-500" aria-hidden="true" />
          <span className="hidden max-w-[10rem] truncate sm:inline">{user?.name || user?.code}</span>
          <i className="fas fa-chevron-down text-[9px] opacity-60" aria-hidden="true" />
        </button>

        {menuOpen && (
          <div
            role="menu"
            className="absolute right-0 z-40 mt-1 w-60 overflow-hidden rounded-md border border-line bg-white shadow-pop"
          >
            <div className="border-b border-line bg-surface-muted px-3 py-2">
              <p className="truncate text-xs font-bold text-brand-800">{user?.name}</p>
              <p className="truncate text-2xs text-brand-500">
                {user?.code} · {user?.company_name || user?.company_db}
              </p>
            </div>

            <MenuItem icon="fa-building" onClick={() => { setMenuOpen(false); setCompanyOpen(true); }}>
              Switch company
            </MenuItem>
            <MenuItem icon="fa-key" onClick={() => { setMenuOpen(false); navigate('/settings/change-password'); }}>
              Change password
            </MenuItem>
            <MenuItem
              icon="fa-right-from-bracket"
              tone="danger"
              onClick={async () => {
                setMenuOpen(false);
                await logout();
                navigate('/login', { replace: true });
              }}
            >
              Sign out
            </MenuItem>
          </div>
        )}
      </div>

      <CompanySwitcher open={companyOpen} onClose={() => setCompanyOpen(false)} />
    </header>
  );
}

function RateChip({ label, value }) {
  return (
    <span className="rounded bg-surface-muted px-1.5 py-0.5">
      <span className="font-semibold text-brand-700">{label}</span>{' '}
      <span className="font-mono">{money(value)}</span>
    </span>
  );
}

function MenuItem({ icon, children, onClick, tone }) {
  return (
    <button
      type="button"
      role="menuitem"
      onClick={onClick}
      className={clsx(
        'flex w-full items-center gap-2 px-3 py-2 text-left text-xs hover:bg-brand-50',
        tone === 'danger' ? 'text-danger-text' : 'text-brand-700',
      )}
    >
      <i className={clsx('fas w-4', icon)} aria-hidden="true" />
      {children}
    </button>
  );
}

/**
 * Company switching.
 *
 * Each company is a separate MySQL database. Switching issues a new token and
 * discards the old one, so a request in flight cannot land against the wrong
 * company's books (§10).
 */
function CompanySwitcher({ open, onClose }) {
  const { user, switchCompany } = useAuth();
  const toast = useToast();
  const [busy, setBusy] = useState(null);

  const companies = useQuery({
    queryKey: ['companies'],
    queryFn: () => api.get('/auth/companies'),
    enabled: open,
  });

  const choose = async (database) => {
    if (database === user?.company_db) {
      onClose();
      return;
    }

    setBusy(database);
    try {
      const next = await switchCompany(database, user?.control_level);
      toast.success(`Now working in ${next.company_name || next.company_db}.`);
      onClose();
      // A full reload clears every cached query; carrying one company's cached
      // rows into another company's screens would be worse than a slow switch.
      window.location.assign('/dashboard');
    } catch (error) {
      toast.error(error.message, 'Could not switch company');
    } finally {
      setBusy(null);
    }
  };

  return (
    <Modal open={open} onClose={onClose} title="Switch company" size="sm">
      {companies.isLoading && <p className="text-xs text-brand-500">Loading companies…</p>}
      {companies.isError && <p className="text-xs text-danger-text">{companies.error.message}</p>}

      <ul className="divide-y divide-line">
        {(companies.data?.companies ?? []).map((company) => {
          const current = company.database === user?.company_db;
          return (
            <li key={company.database} className="flex items-center justify-between gap-3 py-2">
              <div className="min-w-0">
                <p className="truncate text-sm font-semibold text-brand-800">{company.name}</p>
                <p className="truncate font-mono text-2xs text-brand-400">{company.database}</p>
              </div>
              {current ? (
                <span className="badge bg-ok-bg text-ok-text">Current</span>
              ) : (
                <Button
                  variant="secondary"
                  loading={busy === company.database}
                  onClick={() => choose(company.database)}
                >
                  Open
                </Button>
              )}
            </li>
          );
        })}
      </ul>
    </Modal>
  );
}
