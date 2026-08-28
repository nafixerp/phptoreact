import { useCallback, useMemo, useState } from 'react';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { api } from '@/api/client';

/**
 * The list-screen contract: search, filters, sort and paging, all resolved on the
 * server, with the parameters mirrored into the URL.
 *
 * The URL matters operationally — staff share links to a filtered register, and a
 * page reload has to come back to the same view rather than page 1 of everything.
 *
 * `keepPreviousData` holds the current rows while the next page loads, so the
 * table does not blank out and shift under the cursor between pages.
 */
export function useListQuery({
  key,
  url,
  defaultSort,
  defaultDirection = 'asc',
  defaultPerPage = 25,
  defaultFilters = {},
  searchParams,
  setSearchParams,
  enabled = true,
}) {
  const [localState, setLocalState] = useState({
    page: 1,
    perPage: defaultPerPage,
    search: '',
    sort: defaultSort,
    direction: defaultDirection,
    filters: defaultFilters,
  });

  const usingUrl = Boolean(searchParams && setSearchParams);

  const state = useMemo(() => {
    if (!usingUrl) return localState;

    const filters = { ...defaultFilters };
    for (const name of Object.keys(defaultFilters)) {
      const value = searchParams.get(name);
      if (value !== null) filters[name] = value;
    }

    return {
      page: Number(searchParams.get('page') || 1),
      perPage: Number(searchParams.get('per_page') || defaultPerPage),
      search: searchParams.get('search') || '',
      sort: searchParams.get('sort') || defaultSort,
      direction: searchParams.get('direction') || defaultDirection,
      filters,
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [usingUrl, searchParams, localState, defaultPerPage, defaultSort, defaultDirection]);

  const update = useCallback(
    (patch, { resetPage = true } = {}) => {
      const next = {
        ...state,
        ...patch,
        filters: patch.filters ?? state.filters,
        page: resetPage ? 1 : (patch.page ?? state.page),
      };

      if (!usingUrl) {
        setLocalState(next);
        return;
      }

      const params = new URLSearchParams();
      if (next.page > 1) params.set('page', String(next.page));
      if (next.perPage !== defaultPerPage) params.set('per_page', String(next.perPage));
      if (next.search) params.set('search', next.search);
      if (next.sort && next.sort !== defaultSort) params.set('sort', next.sort);
      if (next.direction && next.direction !== defaultDirection) params.set('direction', next.direction);
      for (const [name, value] of Object.entries(next.filters ?? {})) {
        if (value !== '' && value !== null && value !== undefined) params.set(name, String(value));
      }
      setSearchParams(params, { replace: true });
    },
    [state, usingUrl, setSearchParams, defaultPerPage, defaultSort, defaultDirection],
  );

  const params = useMemo(
    () => ({
      page: state.page,
      per_page: state.perPage,
      search: state.search || undefined,
      sort: state.sort || undefined,
      direction: state.direction || undefined,
      ...Object.fromEntries(
        Object.entries(state.filters ?? {}).filter(([, v]) => v !== '' && v !== null && v !== undefined),
      ),
    }),
    [state],
  );

  const query = useQuery({
    queryKey: [key, params],
    queryFn: ({ signal }) => api.getPage(url, { params, signal }),
    placeholderData: keepPreviousData,
    enabled,
  });

  return {
    ...query,
    rows: query.data?.rows ?? [],
    meta: query.data?.meta,
    totals: query.data?.totals,
    context: query.data?.context,
    state,
    setSearch: (search) => update({ search }),
    setFilters: (filters) => update({ filters }),
    setSort: (sort, direction) => update({ sort, direction }),
    setPage: (page) => update({ page }, { resetPage: false }),
    setPerPage: (perPage) => update({ perPage }),
    reset: () => update({ search: '', filters: defaultFilters, sort: defaultSort, direction: defaultDirection }),
  };
}
