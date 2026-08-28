import clsx from 'clsx';
import { Button } from './Button';

export function EmptyState({ title = 'Nothing to show', description, icon = 'fa-inbox', action, className }) {
  return (
    <div className={clsx('flex flex-col items-center justify-center gap-2 px-4 py-12 text-center', className)}>
      <i className={clsx('fas text-3xl text-brand-200', icon)} aria-hidden="true" />
      <p className="text-sm font-semibold text-brand-700">{title}</p>
      {description && <p className="max-w-md text-xs text-brand-500">{description}</p>}
      {action}
    </div>
  );
}

/**
 * A failed request.
 *
 * The distinction that matters to the user is whether *they* can do something
 * about it: a permission problem needs a different response from a dropped
 * connection, and a validation problem is not an error state at all.
 */
export function ErrorState({ error, onRetry, className }) {
  const status = error?.status ?? 0;

  const { icon, title, hint, retryable } = (() => {
    if (error?.isNetwork) {
      return {
        icon: 'fa-wifi',
        title: 'Cannot reach the server',
        hint: 'Check the network connection and try again. Nothing was saved.',
        retryable: true,
      };
    }
    if (error?.isTimeout) {
      return {
        icon: 'fa-hourglass-half',
        title: 'The server took too long',
        hint: 'Narrow the date range or add a filter, then try again.',
        retryable: true,
      };
    }
    if (status === 403) {
      return {
        icon: 'fa-lock',
        title: 'Access denied',
        hint: error?.message ?? 'Ask an administrator to grant this permission.',
        retryable: false,
      };
    }
    if (status === 404) {
      return { icon: 'fa-circle-question', title: 'Not found', hint: error?.message, retryable: false };
    }
    if (status === 503) {
      return {
        icon: 'fa-database',
        title: 'Unavailable in this company',
        hint: error?.message ?? 'The underlying table does not exist in the selected company database.',
        retryable: false,
      };
    }
    return {
      icon: 'fa-triangle-exclamation',
      title: 'Something went wrong',
      hint: error?.message ?? 'The request failed.',
      retryable: true,
    };
  })();

  return (
    <div className={clsx('flex flex-col items-center justify-center gap-2 px-4 py-12 text-center', className)}>
      <i className={clsx('fas text-3xl text-danger-border', icon)} aria-hidden="true" />
      <p className="text-sm font-semibold text-danger-text">{title}</p>
      {hint && <p className="max-w-md text-xs text-brand-600">{hint}</p>}
      {retryable && onRetry && (
        <Button variant="secondary" icon="fa-rotate-right" onClick={onRetry} className="mt-2">
          Try again
        </Button>
      )}
    </div>
  );
}

export function Alert({ tone = 'info', title, children, onDismiss, className }) {
  const tones = {
    info: 'border-brand-200 bg-brand-50 text-brand-800',
    success: 'border-ok-border bg-ok-bg text-ok-text',
    warning: 'border-warn-border bg-warn-bg text-warn-text',
    danger: 'border-danger-border bg-danger-bg text-danger-text',
  };

  return (
    <div
      role={tone === 'danger' ? 'alert' : 'status'}
      className={clsx('flex items-start gap-2 rounded-md border px-3 py-2 text-xs', tones[tone], className)}
    >
      <div className="flex-1">
        {title && <p className="font-bold">{title}</p>}
        {children}
      </div>
      {onDismiss && (
        <button
          type="button"
          onClick={onDismiss}
          aria-label="Dismiss"
          className="opacity-60 transition-opacity hover:opacity-100"
        >
          <i className="fas fa-xmark" aria-hidden="true" />
        </button>
      )}
    </div>
  );
}
