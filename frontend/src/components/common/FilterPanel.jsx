import clsx from 'clsx';
import { Button } from './Button';
import { DateInput, SelectInput, TextInput } from '@/components/forms/Fields';

/**
 * Report and register filters (§25).
 *
 * Every filter set gets a Reset, because these screens are used repeatedly with
 * different parameters and a half-cleared filter silently changes the figures.
 */
export function FilterPanel({ filters, values, onChange, onApply, onReset, applying = false, className, children }) {
  const set = (name, value) => onChange?.({ ...values, [name]: value });

  return (
    <form
      className={clsx('panel mb-3 no-print', className)}
      onSubmit={(event) => {
        event.preventDefault();
        onApply?.();
      }}
    >
      <div className="grid grid-cols-1 gap-3 p-3 sm:grid-cols-2 lg:grid-cols-4">
        {filters.map((filter) => {
          const value = values?.[filter.name] ?? '';

          // `key` is passed explicitly on each element rather than spread in with the
          // rest of the props — React 18 warns about the latter and will stop reading
          // a spread key entirely in a future version.
          const common = {
            label: filter.label,
            value,
            onChange: (event) => set(filter.name, event.target.value),
          };

          if (filter.type === 'date') {
            return <DateInput key={filter.name} {...common} />;
          }

          if (filter.type === 'select') {
            return (
              <SelectInput
                key={filter.name}
                {...common}
                options={filter.options ?? []}
                placeholder={filter.placeholder}
              />
            );
          }

          if (filter.type === 'boolean') {
            return (
              <SelectInput
                key={filter.name}
                {...common}
                options={[
                  { value: '', label: 'Any' },
                  { value: '1', label: 'Yes' },
                  { value: '0', label: 'No' },
                ]}
                placeholder={null}
              />
            );
          }

          if (filter.render) {
            return <div key={filter.name}>{filter.render(value, (v) => set(filter.name, v))}</div>;
          }

          return <TextInput key={filter.name} {...common} placeholder={filter.placeholder} />;
        })}

        {children}
      </div>

      <div className="flex items-center justify-end gap-2 border-t border-line bg-surface-muted px-3 py-2">
        <Button variant="ghost" icon="fa-eraser" onClick={onReset} type="button">
          Reset
        </Button>
        <Button variant="primary" icon="fa-play" type="submit" loading={applying}>
          Show
        </Button>
      </div>
    </form>
  );
}
