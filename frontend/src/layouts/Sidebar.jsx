import { useEffect, useMemo, useState } from 'react';
import clsx from 'clsx';
import { NavLink, useLocation } from 'react-router-dom';
import { Loader } from '@/components/common/Loader';
import { SearchBox } from '@/components/common/SearchBox';

/**
 * Navigation built from the API's menu tree.
 *
 * The tree is deep — 8 top menus, nested groups, 373 leaves — so it carries its
 * own filter. Typing in it searches every level, which is how anyone actually
 * finds "Smith Ageing Report" without knowing which submenu it lives under.
 *
 * Items the legacy application never implemented arrive with `available: false`.
 * They are rendered disabled rather than hidden, so a module never disappears
 * without explanation (§111).
 */
export function Sidebar({ menu, loading, open, onClose }) {
  const location = useLocation();
  const [filter, setFilter] = useState('');
  const [expanded, setExpanded] = useState(() => new Set());

  useEffect(() => {
    onClose?.();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [location.pathname]);

  /*
   * Open the branch containing the current page, and the top-level menus, as soon as
   * the tree arrives. With everything collapsed the sidebar shows eight headings and
   * nothing to click, which is a poor first impression of a system whose whole value
   * is the 373 screens underneath.
   */
  useEffect(() => {
    if (!menu || menu.length === 0) return;

    const next = new Set(menu.map((top) => top.label));

    const findActive = (nodes, trail) => {
      for (const node of nodes) {
        const children = node.items ?? node.children;
        if (children) {
          findActive(children, [...trail, node.label]);
        } else if (node.path && location.pathname === node.path.split('?')[0]) {
          let path = '';
          for (const label of trail) {
            path = path ? `${path}/${label}` : label;
            next.add(path);
          }
        }
      }
    };

    for (const top of menu) findActive(top.items ?? [], [top.label]);

    setExpanded((current) => (current.size > 0 ? current : next));
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [menu]);

  const filtered = useMemo(() => filterMenu(menu, filter), [menu, filter]);
  const searching = filter.trim().length > 0;

  const toggle = (key) =>
    setExpanded((current) => {
      const next = new Set(current);
      next.has(key) ? next.delete(key) : next.add(key);
      return next;
    });

  return (
    <>
      {open && (
        <button
          type="button"
          aria-label="Close navigation"
          onClick={onClose}
          className="fixed inset-0 z-30 bg-brand-900/40 lg:hidden"
        />
      )}

      <aside
        className={clsx(
          'fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-line bg-brand-900 text-brand-100 transition-transform lg:static lg:translate-x-0 no-print',
          open ? 'translate-x-0' : '-translate-x-full',
        )}
      >
        <div className="flex h-12 shrink-0 items-center gap-2 border-b border-brand-800 px-3">
          <i className="fas fa-gem text-yellow-400" aria-hidden="true" />
          <span className="truncate text-sm font-bold text-white">Jewellery ERP</span>
        </div>

        <div className="shrink-0 border-b border-brand-800 p-2">
          <SearchBox
            value={filter}
            onChange={setFilter}
            delay={150}
            placeholder="Find a screen…"
            className="[&_input]:h-8 [&_input]:border-brand-700 [&_input]:bg-brand-800 [&_input]:text-xs [&_input]:text-white [&_input]:placeholder:text-brand-400"
          />
        </div>

        <nav className="flex-1 overflow-y-auto px-1.5 py-2" aria-label="Main">
          {loading && <Loader label="Loading menu…" className="text-brand-300" />}

          {!loading && filtered.length === 0 && (
            <p className="px-3 py-6 text-center text-xs text-brand-400">
              {searching ? 'No screen matches that.' : 'No modules are available to your account.'}
            </p>
          )}

          {filtered.map((top) => (
            <MenuSection
              key={top.label}
              node={top}
              depth={0}
              path={top.label}
              expanded={expanded}
              forceOpen={searching}
              onToggle={toggle}
            />
          ))}
        </nav>
      </aside>
    </>
  );
}

function MenuSection({ node, depth, path, expanded, forceOpen, onToggle }) {
  const isOpen = forceOpen || expanded.has(path);
  const children = node.items ?? node.children ?? [];

  return (
    <div className={clsx(depth === 0 && 'mb-0.5')}>
      <button
        type="button"
        onClick={() => onToggle(path)}
        aria-expanded={isOpen}
        className={clsx(
          'flex w-full items-center gap-2 rounded px-2 py-1.5 text-left transition-colors hover:bg-brand-800',
          depth === 0 ? 'text-2xs font-bold uppercase tracking-wide text-brand-300' : 'text-xs text-brand-100',
        )}
        style={depth > 0 ? { paddingLeft: `${8 + depth * 10}px` } : undefined}
      >
        {node.icon && <i className={clsx('fas w-4 text-[11px] opacity-70', node.icon)} aria-hidden="true" />}
        <span className="flex-1 truncate">{node.label}</span>
        <i
          className={clsx('fas text-[9px] opacity-60 transition-transform', isOpen ? 'fa-chevron-down' : 'fa-chevron-right')}
          aria-hidden="true"
        />
      </button>

      {isOpen && (
        <div>
          {children.map((child) =>
            child.children || child.items ? (
              <MenuSection
                key={`${path}/${child.label}`}
                node={child}
                depth={depth + 1}
                path={`${path}/${child.label}`}
                expanded={expanded}
                forceOpen={forceOpen}
                onToggle={onToggle}
              />
            ) : (
              <MenuLeaf key={`${path}/${child.label}`} node={child} depth={depth + 1} />
            ),
          )}
        </div>
      )}
    </div>
  );
}

function MenuLeaf({ node, depth }) {
  const padding = { paddingLeft: `${8 + depth * 10}px` };

  if (!node.available || !node.path) {
    return (
      <span
        title="This screen was never implemented in the system being replaced."
        style={padding}
        className="flex cursor-not-allowed items-center gap-2 rounded px-2 py-1 text-xs text-brand-500/60"
      >
        {node.icon && <i className={clsx('fas w-4 text-[10px]', node.icon)} aria-hidden="true" />}
        <span className="flex-1 truncate">{node.label}</span>
        <i className="fas fa-ban text-[9px]" aria-hidden="true" />
      </span>
    );
  }

  return (
    <NavLink
      to={node.path}
      style={padding}
      className={({ isActive }) =>
        clsx(
          'flex items-center gap-2 rounded px-2 py-1 text-xs transition-colors',
          isActive ? 'bg-brand-600 font-semibold text-white' : 'text-brand-100 hover:bg-brand-800',
        )
      }
    >
      {node.icon && <i className={clsx('fas w-4 text-[10px] opacity-70', node.icon)} aria-hidden="true" />}
      <span className="flex-1 truncate">{node.label}</span>
      {node.shortcut && <kbd className="rounded bg-brand-800 px-1 text-[9px] text-brand-300">{node.shortcut}</kbd>}
    </NavLink>
  );
}

/** Keeps a branch when it matches, or when anything beneath it does. */
function filterMenu(menu, term) {
  const needle = term.trim().toLowerCase();
  if (!needle) return menu;

  const walk = (nodes) =>
    nodes
      .map((node) => {
        const children = node.items ?? node.children;
        if (children) {
          const kept = walk(children);
          if (kept.length > 0) return { ...node, [node.items ? 'items' : 'children']: kept };
          return node.label.toLowerCase().includes(needle) ? node : null;
        }
        return node.label.toLowerCase().includes(needle) ? node : null;
      })
      .filter(Boolean);

  return walk(menu);
}
