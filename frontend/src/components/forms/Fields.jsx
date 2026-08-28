import clsx from 'clsx';
import { forwardRef, useId } from 'react';

function FieldShell({ id, label, error, hint, required, className, children, inline = false }) {
  return (
    <div className={clsx(inline ? 'flex items-center gap-2' : 'space-y-1', className)}>
      {label && (
        <label htmlFor={id} className={clsx('field-label', inline && 'w-32 shrink-0')}>
          {label}
          {required && <span className="ml-0.5 text-danger-text">*</span>}
        </label>
      )}
      <div className="min-w-0 flex-1">
        {children}
        {error && (
          <p className="field-error" role="alert">
            {error}
          </p>
        )}
        {!error && hint && <p className="mt-1 text-2xs text-brand-400">{hint}</p>}
      </div>
    </div>
  );
}

export const TextInput = forwardRef(function TextInput(
  { label, error, hint, required, className, inline, uppercase = false, onChange, ...rest },
  ref,
) {
  const generatedId = useId();
  const id = rest.id ?? generatedId;

  return (
    <FieldShell id={id} label={label} error={error} hint={hint} required={required} className={className} inline={inline}>
      <input
        ref={ref}
        id={id}
        type="text"
        aria-invalid={error ? 'true' : undefined}
        className={clsx('field-control', uppercase && 'uppercase', error && 'border-danger-border')}
        onChange={
          // Legacy key columns are stored upper-case; normalising on entry stops a
          // lower-case code silently creating a "new" record the joins never find.
          uppercase
            ? (event) => {
                event.target.value = event.target.value.toUpperCase();
                onChange?.(event);
              }
            : onChange
        }
        {...rest}
      />
    </FieldShell>
  );
});

/**
 * A number input that keeps its own text while being typed.
 *
 * Coercing on every keystroke makes "1." or "-" impossible to type and silently
 * rewrites what the user is entering. The value is parsed on blur and on submit.
 */
export const NumberInput = forwardRef(function NumberInput(
  { label, error, hint, required, className, inline, decimals = 2, min, max, align = 'right', ...rest },
  ref,
) {
  const generatedId = useId();
  const id = rest.id ?? generatedId;

  return (
    <FieldShell id={id} label={label} error={error} hint={hint} required={required} className={className} inline={inline}>
      <input
        ref={ref}
        id={id}
        type="text"
        inputMode="decimal"
        autoComplete="off"
        aria-invalid={error ? 'true' : undefined}
        data-decimals={decimals}
        min={min}
        max={max}
        className={clsx(
          'field-control font-mono',
          align === 'right' && 'text-right',
          error && 'border-danger-border',
        )}
        {...rest}
      />
    </FieldShell>
  );
});

/** Money — two decimals, matching the DECIMAL(x,2) columns. */
export const CurrencyInput = forwardRef(function CurrencyInput(props, ref) {
  return <NumberInput ref={ref} decimals={2} {...props} />;
});

/** Metal weight — three decimals, matching DECIMAL(10,3). */
export const WeightInput = forwardRef(function WeightInput(props, ref) {
  return <NumberInput ref={ref} decimals={3} {...props} />;
});

export const SelectInput = forwardRef(function SelectInput(
  { label, error, hint, required, className, inline, options = [], placeholder = '— select —', ...rest },
  ref,
) {
  const generatedId = useId();
  const id = rest.id ?? generatedId;

  return (
    <FieldShell id={id} label={label} error={error} hint={hint} required={required} className={className} inline={inline}>
      <select
        ref={ref}
        id={id}
        aria-invalid={error ? 'true' : undefined}
        className={clsx('field-control', error && 'border-danger-border')}
        {...rest}
      >
        {placeholder !== null && <option value="">{placeholder}</option>}
        {options.map((option) => {
          const value = option.value ?? option.code ?? option;
          const text = option.label ?? option.name ?? String(value);
          return (
            <option key={value} value={value}>
              {text}
            </option>
          );
        })}
      </select>
    </FieldShell>
  );
});

export const DateInput = forwardRef(function DateInput(
  { label, error, hint, required, className, inline, ...rest },
  ref,
) {
  const generatedId = useId();
  const id = rest.id ?? generatedId;

  return (
    <FieldShell id={id} label={label} error={error} hint={hint} required={required} className={className} inline={inline}>
      {/*
        A native date input exchanges YYYY-MM-DD, which is exactly what the API
        expects. Formatting for display happens on output only, so a transaction
        date can never shift through a locale or timezone conversion (§65).
      */}
      <input
        ref={ref}
        id={id}
        type="date"
        aria-invalid={error ? 'true' : undefined}
        className={clsx('field-control', error && 'border-danger-border')}
        {...rest}
      />
    </FieldShell>
  );
});

export const TextArea = forwardRef(function TextArea(
  { label, error, hint, required, className, rows = 3, ...rest },
  ref,
) {
  const generatedId = useId();
  const id = rest.id ?? generatedId;

  return (
    <FieldShell id={id} label={label} error={error} hint={hint} required={required} className={className}>
      <textarea
        ref={ref}
        id={id}
        rows={rows}
        aria-invalid={error ? 'true' : undefined}
        className={clsx('field-control h-auto py-1.5', error && 'border-danger-border')}
        {...rest}
      />
    </FieldShell>
  );
});

export const CheckboxInput = forwardRef(function CheckboxInput({ label, hint, className, ...rest }, ref) {
  const generatedId = useId();
  const id = rest.id ?? generatedId;

  return (
    <div className={clsx('flex items-start gap-2', className)}>
      <input
        ref={ref}
        id={id}
        type="checkbox"
        className="mt-0.5 h-4 w-4 rounded border-line-strong text-brand-600 focus:ring-brand-400"
        {...rest}
      />
      <label htmlFor={id} className="text-xs text-brand-700">
        {label}
        {hint && <span className="block text-2xs text-brand-400">{hint}</span>}
      </label>
    </div>
  );
});
