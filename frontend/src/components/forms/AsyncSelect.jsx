import clsx from 'clsx';
import { useCallback, useEffect, useId, useRef, useState } from 'react';
import { useDebouncedValue } from '@/hooks/useDebouncedValue';

/**
 * Server-backed autocomplete for the large lookups — customers (10,388 rows),
 * items, accounts (11,086), barcodes (32,422).
 *
 * The list is never loaded into the browser: the component searches on the server
 * with a debounce and the endpoint caps the result count (§97). Keyboard use is
 * first-class because the transaction screens are driven almost entirely from the
 * keyboard (§14).
 */
export function AsyncSelect({
  label,
  value,
  displayValue,
  onSelect,
  search,
  placeholder = 'Type to search…',
  minChars = 1,
  error,
  hint,
  required,
  disabled,
  className,
  inline,
  renderOption,
  emptyText = 'No matches',
  autoFocus,
}) {
  const id = useId();
  const [term, setTerm] = useState('');
  const [open, setOpen] = useState(false);
  const [options, setOptions] = useState([]);
  const [loading, setLoading] = useState(false);
  const [highlight, setHighlight] = useState(0);
  const [searchError, setSearchError] = useState(null);

  const debounced = useDebouncedValue(term, 250);
  const containerRef = useRef(null);
  const inputRef = useRef(null);
  const requestId = useRef(0);

  useEffect(() => {
    if (!open || debounced.trim().length < minChars) {
      setOptions([]);
      return undefined;
    }

    const id = ++requestId.current;
    const controller = new AbortController();
    setLoading(true);
    setSearchError(null);

    search(debounced.trim(), controller.signal)
      .then((results) => {
        // Ignore a slow response that a newer keystroke has superseded.
        if (id !== requestId.current) return;
        setOptions(Array.isArray(results) ? results : []);
        setHighlight(0);
      })
      .catch((err) => {
        if (id !== requestId.current || err?.isAborted) return;
        setSearchError(err);
        setOptions([]);
      })
      .finally(() => {
        if (id === requestId.current) setLoading(false);
      });

    return () => controller.abort();
  }, [debounced, open, minChars, search]);

  useEffect(() => {
    function onPointerDown(event) {
      if (containerRef.current && !containerRef.current.contains(event.target)) {
        setOpen(false);
      }
    }
    document.addEventListener('pointerdown', onPointerDown);
    return () => document.removeEventListener('pointerdown', onPointerDown);
  }, []);

  const choose = useCallback(
    (option) => {
      onSelect?.(option);
      setOpen(false);
      setTerm('');
    },
    [onSelect],
  );

  const onKeyDown = (event) => {
    if (!open && ['ArrowDown', 'Enter'].includes(event.key)) {
      setOpen(true);
      return;
    }
    if (!open) return;

    if (event.key === 'ArrowDown') {
      event.preventDefault();
      setHighlight((h) => Math.min(options.length - 1, h + 1));
    } else if (event.key === 'ArrowUp') {
      event.preventDefault();
      setHighlight((h) => Math.max(0, h - 1));
    } else if (event.key === 'Enter') {
      event.preventDefault();
      if (options[highlight]) choose(options[highlight]);
    } else if (event.key === 'Escape') {
      setOpen(false);
    } else if (event.key === 'Tab' && options[highlight]) {
      choose(options[highlight]);
    }
  };

  const shown = open && term.trim().length >= minChars;

  return (
    <div className={clsx(inline ? 'flex items-center gap-2' : 'space-y-1', className)} ref={containerRef}>
      {label && (
        <label htmlFor={id} className={clsx('field-label', inline && 'w-32 shrink-0')}>
          {label}
          {required && <span className="ml-0.5 text-danger-text">*</span>}
        </label>
      )}

      <div className="relative min-w-0 flex-1">
        <input
          ref={inputRef}
          id={id}
          type="text"
          role="combobox"
          aria-expanded={shown}
          aria-autocomplete="list"
          aria-controls={`${id}-listbox`}
          aria-invalid={error ? 'true' : undefined}
          autoComplete="off"
          autoFocus={autoFocus}
          disabled={disabled}
          placeholder={value ? undefined : placeholder}
          value={open ? term : (displayValue ?? '')}
          onFocus={() => setOpen(true)}
          onChange={(event) => {
            setTerm(event.target.value);
            setOpen(true);
          }}
          onKeyDown={onKeyDown}
          className={clsx('field-control pr-7', error && 'border-danger-border')}
        />

        <span className="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-brand-300">
          <i className={clsx('fas text-[11px]', loading ? 'fa-circle-notch fa-spin' : 'fa-magnifying-glass')} aria-hidden="true" />
        </span>

        {shown && (
          <ul
            id={`${id}-listbox`}
            role="listbox"
            className="absolute z-30 mt-1 max-h-72 w-full overflow-auto rounded-md border border-line-strong bg-white shadow-pop"
          >
            {searchError && <li className="px-3 py-2 text-xs text-danger-text">{searchError.message}</li>}

            {!searchError && !loading && options.length === 0 && (
              <li className="px-3 py-2 text-xs text-brand-400">{emptyText}</li>
            )}

            {options.map((option, index) => (
              <li
                key={option.code ?? option.id ?? index}
                role="option"
                aria-selected={index === highlight}
                onPointerDown={(event) => {
                  event.preventDefault();
                  choose(option);
                }}
                onMouseEnter={() => setHighlight(index)}
                className={clsx(
                  'cursor-pointer px-3 py-1.5 text-xs',
                  index === highlight ? 'bg-brand-100' : 'hover:bg-brand-50',
                )}
              >
                {renderOption ? (
                  renderOption(option)
                ) : (
                  <span className="flex items-baseline justify-between gap-3">
                    <span className="font-semibold text-brand-800">{option.name ?? option.label}</span>
                    <span className="font-mono text-2xs text-brand-500">{option.code}</span>
                  </span>
                )}
              </li>
            ))}
          </ul>
        )}
      </div>

      {error && (
        <p className="field-error" role="alert">
          {error}
        </p>
      )}
      {!error && hint && <p className="mt-1 text-2xs text-brand-400">{hint}</p>}
    </div>
  );
}
