import { useEffect, useState } from 'react';
import { Outlet } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useAuth } from '@/store/AuthContext';
import { Sidebar } from './Sidebar';
import { TopBar } from './TopBar';
import { Loader } from '@/components/common/Loader';
import { ErrorState } from '@/components/common/States';

/**
 * Application shell: sidebar, top bar, and the routed page.
 *
 * The sidebar is not hard-coded. It comes from `GET /auth/menu`, which serves
 * `config/navigation.php` — generated from the legacy dashboard's own menu — filtered
 * to the caller's grants (§44). Adding a module to the backend's navigation config
 * puts it in the sidebar with no front-end change.
 */
export function AppLayout() {
  const { user } = useAuth();
  const [sidebarOpen, setSidebarOpen] = useState(false);

  const menu = useQuery({
    queryKey: ['menu', user?.code, user?.company_db],
    queryFn: () => api.get('/auth/menu'),
    staleTime: 10 * 60 * 1000,   // grants change rarely; a stale menu is harmless
  });

  // Close the drawer whenever the viewport grows past the breakpoint, so a
  // rotated tablet does not end up with an invisible overlay swallowing clicks.
  useEffect(() => {
    const query = window.matchMedia('(min-width: 1024px)');
    const onChange = (event) => event.matches && setSidebarOpen(false);
    query.addEventListener('change', onChange);
    return () => query.removeEventListener('change', onChange);
  }, []);

  return (
    <div className="flex min-h-screen bg-surface-sunken">
      <Sidebar
        menu={menu.data?.menu ?? []}
        loading={menu.isLoading}
        open={sidebarOpen}
        onClose={() => setSidebarOpen(false)}
      />

      <div className="flex min-w-0 flex-1 flex-col">
        <TopBar onToggleSidebar={() => setSidebarOpen((open) => !open)} />

        <main className="min-w-0 flex-1 p-3 sm:p-4">
          {menu.isError ? (
            <ErrorState error={menu.error} onRetry={menu.refetch} />
          ) : (
            <Outlet />
          )}
        </main>

        <footer className="border-t border-line bg-surface px-4 py-2 text-2xs text-brand-400 no-print">
          {user?.company_name || user?.company_db} · signed in as {user?.name || user?.code}
          {user?.readonly && <span className="ml-2 font-bold text-warn-text">Read-only</span>}
          {user?.control_level > 1 && <span className="ml-2">Control level {user.control_level}</span>}
        </footer>
      </div>
    </div>
  );
}

/** Shown while the stored token is being revalidated on a cold load. */
export function BootScreen() {
  return (
    <div className="flex min-h-screen items-center justify-center bg-surface-sunken">
      <Loader label="Restoring your session…" />
    </div>
  );
}
