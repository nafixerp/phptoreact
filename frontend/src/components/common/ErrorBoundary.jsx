import { Component } from 'react';
import { Button } from './Button';

/**
 * Last line of defence: a rendering error must not leave a blank page mid-shift.
 *
 * The stack is shown only in development; §29 is explicit that a production user
 * must never see one.
 */
export class ErrorBoundary extends Component {
  constructor(props) {
    super(props);
    this.state = { error: null };
  }

  static getDerivedStateFromError(error) {
    return { error };
  }

  componentDidCatch(error, info) {
    // eslint-disable-next-line no-console
    console.error('Unhandled UI error', error, info);
  }

  render() {
    if (!this.state.error) return this.props.children;

    return (
      <div className="flex min-h-screen items-center justify-center bg-surface-sunken p-6">
        <div className="panel max-w-lg p-6 text-center">
          <i className="fas fa-triangle-exclamation mb-3 text-3xl text-danger-border" aria-hidden="true" />
          <h1 className="mb-1 text-base font-bold text-brand-800">Something went wrong on this screen</h1>
          <p className="mb-4 text-xs text-brand-600">
            Nothing was saved. Reload the page, or go back to the dashboard and try again.
          </p>

          {import.meta.env.DEV && (
            <pre className="mb-4 max-h-52 overflow-auto rounded bg-surface-sunken p-2 text-left text-2xs text-danger-text">
              {this.state.error?.stack ?? String(this.state.error)}
            </pre>
          )}

          <div className="flex justify-center gap-2">
            <Button variant="secondary" icon="fa-rotate-right" onClick={() => window.location.reload()}>
              Reload
            </Button>
            <Button variant="primary" icon="fa-house" onClick={() => window.location.assign('/dashboard')}>
              Dashboard
            </Button>
          </div>
        </div>
      </div>
    );
  }
}
