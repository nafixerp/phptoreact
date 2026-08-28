import clsx from 'clsx';
import { forwardRef } from 'react';

const VARIANTS = {
  primary: 'btn-primary',
  secondary: 'btn-secondary',
  danger: 'btn-danger',
  ghost: 'btn-ghost',
};

/**
 * Buttons that cannot be double-submitted.
 *
 * `loading` disables the control and shows a spinner, which is half of the
 * duplicate-submission protection in §64 — the other half is the idempotency key
 * the API accepts, because a disabled button does not help if the request is
 * retried by the browser or the user reloads.
 */
export const Button = forwardRef(function Button(
  { variant = 'secondary', icon, loading = false, disabled, children, className, type = 'button', ...rest },
  ref,
) {
  return (
    <button
      ref={ref}
      type={type}
      disabled={disabled || loading}
      aria-busy={loading || undefined}
      className={clsx(VARIANTS[variant] ?? VARIANTS.secondary, className)}
      {...rest}
    >
      {loading ? (
        <i className="fas fa-circle-notch fa-spin" aria-hidden="true" />
      ) : (
        icon && <i className={clsx('fas', icon)} aria-hidden="true" />
      )}
      {children}
    </button>
  );
});
