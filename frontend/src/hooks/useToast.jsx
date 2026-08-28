import { createContext, useCallback, useContext, useMemo, useState } from 'react';
import clsx from 'clsx';

const ToastContext = createContext(null);

/**
 * Transient confirmations and failures (§62).
 *
 * Errors stay until dismissed — an operator who looks away must not miss the
 * reason a posting was refused.
 */
export function ToastProvider({ children }) {
  const [toasts, setToasts] = useState([]);

  const dismiss = useCallback((id) => {
    setToasts((current) => current.filter((toast) => toast.id !== id));
  }, []);

  const push = useCallback(
    (toast) => {
      const id = `${Date.now()}-${Math.random().toString(36).slice(2)}`;
      const entry = { id, tone: 'info', ...toast };
      setToasts((current) => [...current, entry]);

      if (entry.tone !== 'danger') {
        setTimeout(() => dismiss(id), entry.duration ?? 4000);
      }
      return id;
    },
    [dismiss],
  );

  const value = useMemo(
    () => ({
      push,
      dismiss,
      success: (message, title) => push({ tone: 'success', message, title }),
      error: (message, title = 'Failed') => push({ tone: 'danger', message, title }),
      warning: (message, title) => push({ tone: 'warning', message, title }),
      info: (message, title) => push({ tone: 'info', message, title }),
    }),
    [push, dismiss],
  );

  return (
    <ToastContext.Provider value={value}>
      {children}

      <div
        aria-live="polite"
        aria-atomic="false"
        className="pointer-events-none fixed bottom-4 right-4 z-[60] flex w-80 max-w-[calc(100vw-2rem)] flex-col gap-2 no-print"
      >
        {toasts.map((toast) => (
          <div
            key={toast.id}
            role={toast.tone === 'danger' ? 'alert' : 'status'}
            className={clsx(
              'pointer-events-auto flex items-start gap-2 rounded-md border px-3 py-2 text-xs shadow-pop',
              toast.tone === 'success' && 'border-ok-border bg-ok-bg text-ok-text',
              toast.tone === 'danger' && 'border-danger-border bg-danger-bg text-danger-text',
              toast.tone === 'warning' && 'border-warn-border bg-warn-bg text-warn-text',
              toast.tone === 'info' && 'border-brand-200 bg-white text-brand-800',
            )}
          >
            <div className="flex-1">
              {toast.title && <p className="font-bold">{toast.title}</p>}
              <p className="whitespace-pre-line">{toast.message}</p>
            </div>
            <button
              type="button"
              onClick={() => dismiss(toast.id)}
              aria-label="Dismiss"
              className="opacity-60 hover:opacity-100"
            >
              <i className="fas fa-xmark" aria-hidden="true" />
            </button>
          </div>
        ))}
      </div>
    </ToastContext.Provider>
  );
}

export function useToast() {
  const context = useContext(ToastContext);
  if (!context) throw new Error('useToast must be used inside <ToastProvider>');
  return context;
}
