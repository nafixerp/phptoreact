import { useEffect, useState } from 'react';

/**
 * Delays a value until it stops changing.
 *
 * Used for every search box (§24). Without it, typing a six-character customer
 * code fires six queries against a 10,000-row table.
 */
export function useDebouncedValue(value, delay = 300) {
  const [debounced, setDebounced] = useState(value);

  useEffect(() => {
    const timer = setTimeout(() => setDebounced(value), delay);
    return () => clearTimeout(timer);
  }, [value, delay]);

  return debounced;
}
