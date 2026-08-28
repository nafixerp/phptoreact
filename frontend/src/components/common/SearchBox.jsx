import { useEffect, useState } from 'react';
import clsx from 'clsx';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';

/**
 * Debounced list search (§24). The parent receives the settled value, so typing
 * a code does not fire a query per keystroke.
 */
export function SearchBox({ value = '', onChange, placeholder = 'Search…', delay = 300, className, autoFocus }) {
  const [text, setText] = useState(value);
  const debounced = useDebouncedValue(text, delay);

  useEffect(() => setText(value), [value]);

  useEffect(() => {
    if (debounced !== value) onChange?.(debounced);
    // `value` is intentionally excluded: including it would re-fire on every
    // parent render and defeat the debounce.
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [debounced]);

  return (
    <div className={clsx('relative', className)}>
      <i
        className="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 fas fa-magnifying-glass text-[11px] text-brand-300"
        aria-hidden="true"
      />
      <input
        type="search"
        value={text}
        autoFocus={autoFocus}
        onChange={(event) => setText(event.target.value)}
        placeholder={placeholder}
        aria-label={placeholder}
        className="field-control pl-8 pr-8"
      />
      {text && (
        <button
          type="button"
          onClick={() => setText('')}
          aria-label="Clear search"
          className="absolute right-2 top-1/2 -translate-y-1/2 text-brand-300 hover:text-brand-600"
        >
          <i className="fas fa-circle-xmark text-[11px]" aria-hidden="true" />
        </button>
      )}
    </div>
  );
}
