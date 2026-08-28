import { useEffect, useMemo, useRef, useState } from 'react';
import { useLocation } from 'react-router-dom';
import { useAuth } from '@/store/AuthContext';
import { PageHeader } from '@/components/common/PageHeader';
import { Alert, EmptyState } from '@/components/common/States';
import { Loader } from '@/components/common/Loader';
import { Button } from '@/components/common/Button';

/**
 * Bridge for the screens still served by the original application.
 *
 * The menu links to all 373 legacy paths. Those already rebuilt in React are routed
 * normally; the rest land here and are shown inside the shell, so navigation stays
 * whole while modules are migrated one at a time. As each React page lands, its
 * route is added above this catch-all and the module's status changes in
 * MIGRATION_STATUS.md.
 *
 * The frame runs against the Laravel application's own session, which is separate
 * from the API's bearer token. That is stated plainly below rather than papered
 * over — a user who has not signed in to the legacy application will be shown its
 * login screen inside the frame.
 */
export default function LegacyScreenPage() {
  const location = useLocation();
  const { user } = useAuth();
  const [state, setState] = useState('loading');
  const frameRef = useRef(null);

  const target = useMemo(() => {
    const base = import.meta.env.VITE_LEGACY_URL || import.meta.env.VITE_API_PROXY_TARGET || '';
    const path = location.pathname + location.search;
    const separator = location.search ? '&' : '?';
    const company = user?.company_db ? `${separator}company_db=${encodeURIComponent(user.company_db)}` : '';
    return `${base}${path}${company}`;
  }, [location, user?.company_db]);

  useEffect(() => {
    setState('loading');
  }, [target]);

  if (!import.meta.env.VITE_LEGACY_URL && !import.meta.env.VITE_API_PROXY_TARGET) {
    return (
      <EmptyState
        icon="fa-diagram-project"
        title="This screen has not been rebuilt yet"
        description={
          `"${location.pathname}" is still served by the original application. Set VITE_LEGACY_URL ` +
          'in the front-end environment to open it here, or use the original interface directly.'
        }
      />
    );
  }

  return (
    <>
      <PageHeader
        title="Original screen"
        subtitle={location.pathname}
        actions={
          <Button variant="secondary" icon="fa-arrow-up-right-from-square" onClick={() => window.open(target, '_blank', 'noopener')}>
            Open in a new tab
          </Button>
        }
      />

      <Alert tone="info" className="mb-3 no-print">
        This module has not been rebuilt in the new interface yet, so the original screen is shown here.
        It uses the original application&apos;s own sign-in, which is separate from this one — if it asks
        you to sign in, do so in the frame.
      </Alert>

      <div className="panel relative overflow-hidden" style={{ height: 'calc(100vh - 16rem)' }}>
        {state === 'loading' && (
          <div className="absolute inset-0 flex items-center justify-center bg-white/80">
            <Loader label="Loading the original screen…" />
          </div>
        )}

        <iframe
          ref={frameRef}
          title={`Original screen: ${location.pathname}`}
          src={target}
          onLoad={() => setState('ready')}
          onError={() => setState('error')}
          className="h-full w-full border-0"
        />
      </div>
    </>
  );
}
