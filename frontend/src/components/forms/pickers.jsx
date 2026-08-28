import { useCallback } from 'react';
import { api } from '@/api/client';
import { AsyncSelect } from './AsyncSelect';
import { money, weight } from '@/utils/format';

/**
 * Ready-made async pickers for the four lookups the transaction screens use
 * constantly. Each hits a capped, server-side search endpoint (§97) rather than
 * loading its table into the browser.
 */

export function AccountPicker({ value, onChange, ...rest }) {
  const search = useCallback(
    (term, signal) => api.get('/masters/accounts/search', { params: { q: term, limit: 25 }, signal }),
    [],
  );

  return (
    <AsyncSelect
      search={search}
      value={value}
      displayValue={value ?? ''}
      onSelect={onChange}
      placeholder="Search account code or name…"
      renderOption={(option) => (
        <span className="flex items-baseline justify-between gap-3">
          <span className="truncate font-semibold text-brand-800">{option.name}</span>
          <span className="shrink-0 font-mono text-2xs text-brand-500">{option.accode}</span>
        </span>
      )}
      {...rest}
    />
  );
}

export function PartyPicker({ type = 'C', value, displayValue, onChange, ...rest }) {
  const search = useCallback(
    (term, signal) =>
      api.get(`/masters/parties/${type}/search`, { params: { q: term, limit: 25 }, signal }),
    [type],
  );

  return (
    <AsyncSelect
      search={search}
      value={value}
      displayValue={displayValue ?? value ?? ''}
      onSelect={onChange}
      placeholder="Search name, code or mobile…"
      renderOption={(option) => (
        <span className="block">
          <span className="flex items-baseline justify-between gap-3">
            <span className="truncate font-semibold text-brand-800">{option.name}</span>
            <span className="shrink-0 font-mono text-2xs text-brand-500">{option.code}</span>
          </span>
          <span className="flex items-baseline justify-between gap-3 text-2xs text-brand-400">
            <span className="truncate">
              {option.mobile}
              {option.city ? ` · ${option.city}` : ''}
            </span>
            {Number(option.opening_balance) !== 0 && (
              <span className="shrink-0 font-mono">Op. {money(option.opening_balance)}</span>
            )}
          </span>
        </span>
      )}
      {...rest}
    />
  );
}

export function ItemPicker({ value, displayValue, onChange, ...rest }) {
  const search = useCallback(
    (term, signal) => api.get('/masters/items/search', { params: { q: term }, signal }),
    [],
  );

  return (
    <AsyncSelect
      search={(term, signal) =>
        search(term, signal).then((result) => (Array.isArray(result) ? result : (result?.items ?? result?.data ?? [])))
      }
      value={value}
      displayValue={displayValue ?? value ?? ''}
      onSelect={onChange}
      placeholder="Search item code or name…"
      renderOption={(option) => (
        <span className="block">
          <span className="flex items-baseline justify-between gap-3">
            <span className="truncate font-semibold text-brand-800">{option.name}</span>
            <span className="shrink-0 font-mono text-2xs text-brand-500">{option.code}</span>
          </span>
          {(option.weight || option.qty) && (
            <span className="flex gap-3 text-2xs text-brand-400">
              {option.weight ? <span>Wt {weight(option.weight)}</span> : null}
              {option.qty ? <span>Qty {option.qty}</span> : null}
            </span>
          )}
        </span>
      )}
      {...rest}
    />
  );
}
