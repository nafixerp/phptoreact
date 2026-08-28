import { useCallback, useEffect, useRef } from 'react';
import { useBeforeUnload, unstable_usePrompt as usePrompt } from 'react-router-dom';

/**
 * Warns before losing an in-progress document (§63).
 *
 * A sales bill can take several minutes to enter — party, a dozen weighed lines,
 * old-gold exchange, payment split. Losing it to a stray click or a browser back
 * gesture is the kind of thing that stops people trusting a new system.
 *
 * Two guards are needed because they cover different exits: `useBeforeUnload` for
 * closing the tab or reloading, and the router prompt for navigating inside the SPA.
 */
export function useUnsavedChanges(isDirty, message = 'You have unsaved changes. Leave this page and lose them?') {
  const dirtyRef = useRef(isDirty);
  dirtyRef.current = isDirty;

  useBeforeUnload(
    useCallback(
      (event) => {
        if (!dirtyRef.current) return;
        // Browsers ignore the custom text and show their own wording; assigning
        // returnValue is still what triggers the prompt.
        event.preventDefault();
        event.returnValue = message;
      },
      [message],
    ),
  );

  usePrompt({ when: Boolean(isDirty), message });
}

/**
 * Tracks whether a form differs from the values it was loaded with.
 *
 * `react-hook-form`'s own `isDirty` flips on any keystroke, including one that is
 * typed and then undone; comparing against the baseline avoids warning about a
 * form the user has actually put back the way they found it.
 */
export function useDirtyTracker(currentValues, baselineValues) {
  const baseline = useRef(JSON.stringify(baselineValues ?? null));

  useEffect(() => {
    baseline.current = JSON.stringify(baselineValues ?? null);
  }, [baselineValues]);

  return JSON.stringify(currentValues ?? null) !== baseline.current;
}
