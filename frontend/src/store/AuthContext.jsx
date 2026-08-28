import { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { api, ApiError } from '@/api/client';
import { clearSession, getToken, getUser, setSession, updateUser } from '@/services/session';
import { canWrite, hasAny, hasPermission } from '@/services/permissions';
import { configureFormatting } from '@/utils/format';

const AuthContext = createContext(null);

/**
 * Session state for the whole app: who is signed in, which company's books are
 * open, what they may see, and the settings every screen formats against.
 *
 * On mount it revalidates the stored token against `/auth/me` rather than trusting
 * it, so a token revoked elsewhere (a password change, or `logout-all`) does not
 * leave a stale shell rendering.
 */
export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => getUser());
  const [config, setConfig] = useState(null);
  const [status, setStatus] = useState(getToken() ? 'checking' : 'anonymous');
  const [expiredNotice, setExpiredNotice] = useState(null);

  const loadSessionContext = useCallback(async () => {
    const [me, meta] = await Promise.all([
      api.get('/auth/me'),
      api.get('/meta/config').catch(() => null),
    ]);

    setUser(me.user);
    updateUser(me.user);

    const merged = { ...(meta ?? {}), currency: meta?.currency ?? me.currency, shop: meta?.shop ?? me.shop };
    setConfig(merged);
    configureFormatting(merged);

    return me.user;
  }, []);

  useEffect(() => {
    if (!getToken()) {
      setStatus('anonymous');
      return;
    }

    let cancelled = false;
    (async () => {
      try {
        await loadSessionContext();
        if (!cancelled) setStatus('authenticated');
      } catch (error) {
        if (cancelled) return;
        clearSession();
        setUser(null);
        setStatus('anonymous');
        if (error instanceof ApiError && !error.isUnauthenticated) {
          setExpiredNotice(error.message);
        }
      }
    })();

    return () => {
      cancelled = true;
    };
  }, [loadSessionContext]);

  // The API client dispatches this when any request comes back 401.
  useEffect(() => {
    function onExpired() {
      setUser(null);
      setStatus('anonymous');
      setExpiredNotice('Your session has ended. Please sign in again.');
    }
    window.addEventListener('session:expired', onExpired);
    return () => window.removeEventListener('session:expired', onExpired);
  }, []);

  const login = useCallback(
    async ({ code, password, companyDb, controlLevel, remember }) => {
      const result = await api.post('/auth/login', {
        code: code || undefined,
        password,
        company_db: companyDb || undefined,
        control_level: controlLevel || undefined,
      });

      setSession({ token: result.token, user: result.user, remember: Boolean(remember) });
      setUser(result.user);
      setExpiredNotice(null);

      try {
        await loadSessionContext();
      } catch {
        // /meta/config is a convenience; a failure here must not block sign-in.
        const fallback = { currency: result.currency, shop: result.shop };
        setConfig(fallback);
        configureFormatting(fallback);
      }

      setStatus('authenticated');
      return result.user;
    },
    [loadSessionContext],
  );

  const logout = useCallback(async () => {
    try {
      await api.post('/auth/logout');
    } catch {
      // Signing out locally must succeed even if the server is unreachable.
    }
    clearSession();
    setUser(null);
    setConfig(null);
    setStatus('anonymous');
  }, []);

  /**
   * Switching company issues a *new* token and discards the old one, so an
   * in-flight request cannot straddle two companies' books.
   */
  const switchCompany = useCallback(
    async (companyDb, controlLevel) => {
      const result = await api.post('/auth/switch-company', {
        company_db: companyDb,
        control_level: controlLevel,
      });

      setSession({ token: result.token, user: result.user, remember: false });
      setUser(result.user);
      await loadSessionContext();
      return result.user;
    },
    [loadSessionContext],
  );

  const value = useMemo(
    () => ({
      user,
      config,
      status,
      isAuthenticated: status === 'authenticated' && Boolean(user),
      isChecking: status === 'checking',
      expiredNotice,
      dismissExpiredNotice: () => setExpiredNotice(null),
      login,
      logout,
      switchCompany,
      can: (code) => hasPermission(user, code),
      canAny: (codes) => hasAny(user, codes),
      canWrite: canWrite(user),
      controlLevel: user?.control_level ?? 1,
    }),
    [user, config, status, expiredNotice, login, logout, switchCompany],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth must be used inside <AuthProvider>');
  }
  return context;
}
