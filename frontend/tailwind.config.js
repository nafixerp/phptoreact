/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{js,jsx}'],
  theme: {
    extend: {
      /*
       * The palette is taken from the application being replaced — the blue-grey
       * of the existing Blade screens (#173e67 headings, #eef2f7 page, #d3ddeb
       * borders). Keeping it means staff recognise the software on day one; §43
       * is explicit that ERP efficiency comes before decorative redesign.
       */
      colors: {
        brand: {
          50: '#f2f8ff',
          100: '#dfefff',
          200: '#bfd9f4',
          300: '#93bde6',
          400: '#5f99d1',
          500: '#3d7fb9',
          600: '#2a679f',
          700: '#1f5182',
          800: '#173e67',
          900: '#102c4a',
        },
        surface: {
          DEFAULT: '#ffffff',
          muted: '#f5f9ff',
          sunken: '#eef2f7',
        },
        line: {
          DEFAULT: '#d8e2ef',
          strong: '#bfd0e4',
        },
        ok: { bg: '#e8f8ed', border: '#9fd3af', text: '#12532a' },
        warn: { bg: '#fff7e6', border: '#f0d3a2', text: '#7a4d06' },
        danger: { bg: '#fdeaea', border: '#f0b2b2', text: '#8e2020' },
      },
      fontFamily: {
        sans: ['"Segoe UI"', 'Tahoma', 'system-ui', '-apple-system', 'sans-serif'],
        // Weights, rates and amounts line up in columns only with tabular figures.
        mono: ['"Cascadia Mono"', 'Consolas', '"SF Mono"', 'ui-monospace', 'monospace'],
      },
      fontSize: {
        // A data-entry ERP fits more on screen than a marketing site; these are the
        // sizes the existing screens use.
        '2xs': ['11px', '15px'],
        xs: ['12px', '16px'],
        sm: ['13px', '18px'],
        base: ['14px', '20px'],
      },
      boxShadow: {
        panel: '0 1px 2px rgba(16, 44, 74, 0.06)',
        pop: '0 8px 24px rgba(16, 44, 74, 0.16)',
      },
    },
  },
  plugins: [],
};
