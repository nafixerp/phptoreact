import { useEffect, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { api, ApiError } from '@/api/client';
import { useAuth } from '@/store/AuthContext';
import { Button } from '@/components/common/Button';
import { Alert } from '@/components/common/States';
import { CheckboxInput, SelectInput, TextInput } from '@/components/forms/Fields';

export function LoginPage() {
  const { login, isAuthenticated, expiredNotice, dismissExpiredNotice } = useAuth();
  const navigate = useNavigate();
  const location = useLocation();

  const [form, setForm] = useState({ code: '', password: '', companyDb: '', remember: false });
  const [error, setError] = useState(null);
  const [busy, setBusy] = useState(false);

  const bootstrap = useQuery({
    queryKey: ['auth-bootstrap'],
    queryFn: () => api.get('/auth/bootstrap'),
    retry: 1,
  });

  useEffect(() => {
    if (isAuthenticated) {
      navigate(location.state?.from ?? '/dashboard', { replace: true });
    }
  }, [isAuthenticated, navigate, location.state]);

  const companies = bootstrap.data?.companies ?? [];
  const requireCode = bootstrap.data?.require_user_code ?? false;
  const shop = bootstrap.data?.shop;

  const submit = async (event) => {
    event.preventDefault();
    setError(null);
    setBusy(true);
    dismissExpiredNotice();

    try {
      await login({
        code: form.code.trim(),
        password: form.password,
        companyDb: form.companyDb || undefined,
        remember: form.remember,
      });
      navigate(location.state?.from ?? '/dashboard', { replace: true });
    } catch (err) {
      setError(err instanceof ApiError ? err : new ApiError({ message: 'Sign-in failed', status: 0 }));
    } finally {
      setBusy(false);
    }
  };

  return (
    <div className="flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 p-4">
      <div className="w-full max-w-sm">
        <div className="mb-4 text-center text-white">
          {shop?.logo_url ? (
            <img src={shop.logo_url} alt="" className="mx-auto mb-2 h-14 object-contain" />
          ) : (
            <i className="fas fa-gem mb-2 text-3xl text-yellow-400" aria-hidden="true" />
          )}
          <h1 className="text-lg font-bold">{shop?.name || import.meta.env.VITE_APP_NAME || 'Jewellery ERP'}</h1>
          {bootstrap.data?.greeting && <p className="text-xs text-brand-200">{bootstrap.data.greeting}</p>}
        </div>

        <form onSubmit={submit} className="space-y-3 rounded-lg bg-white p-5 shadow-pop">
          {expiredNotice && (
            <Alert tone="warning" onDismiss={dismissExpiredNotice}>
              {expiredNotice}
            </Alert>
          )}

          {error && (
            <Alert tone="danger" title="Could not sign in">
              {error.message}
            </Alert>
          )}

          {bootstrap.isError && (
            <Alert tone="danger" title="Cannot reach the server">
              {bootstrap.error.message}
            </Alert>
          )}

          {companies.length > 1 && (
            <SelectInput
              label="Company"
              value={form.companyDb}
              onChange={(event) => setForm((f) => ({ ...f, companyDb: event.target.value }))}
              placeholder="Default company"
              options={companies.map((company) => ({ value: company.database, label: company.name }))}
            />
          )}

          <TextInput
            label={requireCode ? 'User code' : 'User code (optional)'}
            value={form.code}
            uppercase
            autoComplete="username"
            required={requireCode}
            autoFocus
            onChange={(event) => setForm((f) => ({ ...f, code: event.target.value }))}
            hint={
              requireCode
                ? undefined
                : 'Leave blank to sign in with the password alone, as the previous system did.'
            }
            onInput={(event) => setForm((f) => ({ ...f, code: event.target.value }))}
          />

          <TextInput
            label="Password"
            type="password"
            value={form.password}
            required
            autoComplete="current-password"
            onChange={(event) => setForm((f) => ({ ...f, password: event.target.value }))}
          />

          <CheckboxInput
            label="Keep me signed in on this device"
            hint="Leave off on a shared shop-floor machine."
            checked={form.remember}
            onChange={(event) => setForm((f) => ({ ...f, remember: event.target.checked }))}
          />

          <Button type="submit" variant="primary" icon="fa-right-to-bracket" loading={busy} className="w-full">
            Sign in
          </Button>
        </form>

        <p className="mt-3 text-center text-2xs text-brand-300">
          {shop?.gstin && <>GSTIN {shop.gstin} · </>}
          {shop?.database}
        </p>
      </div>
    </div>
  );
}
