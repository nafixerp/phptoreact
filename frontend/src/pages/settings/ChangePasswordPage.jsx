import { useState } from 'react';
import { useMutation } from '@tanstack/react-query';
import { api } from '@/api/client';
import { useAuth } from '@/store/AuthContext';
import { useToast } from '@/hooks/useToast';
import { PageHeader } from '@/components/common/PageHeader';
import { Button } from '@/components/common/Button';
import { TextInput } from '@/components/forms/Fields';
import { Alert } from '@/components/common/States';

/**
 * Change password.
 *
 * Changing the password revokes every *other* session for the account, server-side.
 * The current session keeps working, so the user is not signed out of the machine
 * they are standing at.
 */
export default function ChangePasswordPage() {
  const { user } = useAuth();
  const toast = useToast();
  const [values, setValues] = useState({ current_password: '', new_password: '', new_password_confirmation: '' });
  const [errors, setErrors] = useState({});
  const [formError, setFormError] = useState(null);

  const change = useMutation({
    mutationFn: () => api.post('/auth/change-password', values),
    onSuccess: () => {
      toast.success('Password changed. Other sessions for this account have been signed out.');
      setValues({ current_password: '', new_password: '', new_password_confirmation: '' });
      setErrors({});
      setFormError(null);
    },
    onError: (error) => {
      if (error.isValidation) {
        setErrors(Object.fromEntries(Object.entries(error.errors).map(([field, list]) => [field, list[0]])));
        setFormError(null);
      } else {
        setFormError(error.message);
      }
    },
  });

  const set = (name) => (event) => {
    setValues((current) => ({ ...current, [name]: event.target.value }));
    setErrors((current) => {
      const next = { ...current };
      delete next[name];
      return next;
    });
  };

  return (
    <>
      <PageHeader title="Change password" subtitle={`Signed in as ${user?.name} (${user?.code}).`} />

      <form
        className="panel max-w-md space-y-3 p-4"
        onSubmit={(event) => {
          event.preventDefault();
          change.mutate();
        }}
      >
        {formError && (
          <Alert tone="danger" title="Could not change the password">
            {formError}
          </Alert>
        )}

        <TextInput
          label="Current password"
          type="password"
          required
          autoComplete="current-password"
          value={values.current_password}
          error={errors.current_password}
          onChange={set('current_password')}
        />

        <TextInput
          label="New password"
          type="password"
          required
          autoComplete="new-password"
          value={values.new_password}
          error={errors.new_password}
          onChange={set('new_password')}
          hint="At least 4 characters — the limit the existing user table allows."
        />

        <TextInput
          label="Confirm new password"
          type="password"
          required
          autoComplete="new-password"
          value={values.new_password_confirmation}
          error={errors.new_password_confirmation}
          onChange={set('new_password_confirmation')}
        />

        <Button type="submit" variant="primary" icon="fa-key" loading={change.isPending}>
          Change password
        </Button>
      </form>
    </>
  );
}
