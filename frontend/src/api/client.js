import axios from 'axios';
import { getToken, clearSession } from '@/services/session';

export const API_BASE = import.meta.env.VITE_API_URL || '/api/v1';

/**
 * The single axios instance every request goes through.
 *
 * Centralising it (§60) is what makes the cross-cutting rules enforceable in one
 * place: the bearer token, the standard `{ success, message, data }` envelope, and
 * the global error handling in §29.
 */
export const client = axios.create({
  baseURL: API_BASE,
  timeout: 120_000, // some accounting reports legitimately take a while
  headers: { Accept: 'application/json' },
});

client.interceptors.request.use((config) => {
  const token = getToken();
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

/** Raised for any failed request, carrying everything the UI needs to react. */
export class ApiError extends Error {
  constructor({ message, status, errors, code, isNetwork, isTimeout, isAborted }) {
    super(message);
    this.name = 'ApiError';
    this.status = status ?? 0;
    /** @type {Record<string, string[]>} field -> messages, from a 422 */
    this.errors = errors ?? {};
    this.code = code;
    this.isNetwork = Boolean(isNetwork);
    this.isTimeout = Boolean(isTimeout);
    this.isAborted = Boolean(isAborted);
  }

  /** First message for a field, for inline form errors. */
  fieldError(name) {
    const list = this.errors?.[name];
    return Array.isArray(list) ? list[0] : list;
  }

  get isValidation() {
    return this.status === 422;
  }

  get isForbidden() {
    return this.status === 403;
  }

  get isUnauthenticated() {
    return this.status === 401;
  }
}

/**
 * Session expiry is handled once, here.
 *
 * The token is cleared and a `session:expired` event is dispatched; the auth
 * provider listens for it and moves the user to the login screen with a message.
 * Doing this with a hard redirect would lose any unsaved form (§63).
 */
function handleUnauthenticated() {
  clearSession();
  window.dispatchEvent(new CustomEvent('session:expired'));
}

client.interceptors.response.use(
  (response) => response,
  (error) => {
    if (axios.isCancel?.(error) || error.code === 'ERR_CANCELED') {
      return Promise.reject(
        new ApiError({ message: 'Request cancelled', status: 0, isAborted: true }),
      );
    }

    if (error.code === 'ECONNABORTED') {
      return Promise.reject(
        new ApiError({
          message: 'The server took too long to respond. Narrow the date range and try again.',
          status: 0,
          isTimeout: true,
        }),
      );
    }

    if (!error.response) {
      return Promise.reject(
        new ApiError({
          message: 'Cannot reach the server. Check your network connection.',
          status: 0,
          isNetwork: true,
        }),
      );
    }

    const { status, data } = error.response;

    if (status === 401) {
      handleUnauthenticated();
    }

    // The backend always replies in the standard envelope; the fallbacks cover a
    // proxy or web server that errors before the application is reached.
    const message =
      data?.message ||
      (status === 403 && 'You do not have permission to do that.') ||
      (status === 404 && 'Not found.') ||
      (status === 409 && 'That conflicts with existing data.') ||
      (status === 429 && 'Too many requests. Please slow down.') ||
      (status >= 500 && 'The server reported an error. Nothing was saved.') ||
      'The request failed.';

    return Promise.reject(
      new ApiError({ message, status, errors: data?.errors, code: data?.code }),
    );
  },
);

/**
 * Unwrap the standard envelope.
 *
 * The mirrored legacy endpoints under `/legacy/` predate the envelope and return
 * their payload bare, so a response without a `success` key is passed through
 * as-is rather than being treated as malformed.
 */
export function unwrap(response) {
  const body = response?.data;
  if (body && typeof body === 'object' && 'success' in body) {
    return body.data;
  }
  return body;
}

/** Envelope plus pagination metadata, for list endpoints. */
export function unwrapPage(response) {
  const body = response?.data ?? {};
  return {
    rows: body.data ?? [],
    meta: body.meta ?? { current_page: 1, last_page: 1, per_page: 0, total: 0 },
    totals: body.totals ?? null,
    context: body.context ?? null,
    message: body.message,
  };
}

export const api = {
  get: (url, config) => client.get(url, config).then(unwrap),
  getPage: (url, config) => client.get(url, config).then(unwrapPage),
  post: (url, body, config) => client.post(url, body, config).then(unwrap),
  put: (url, body, config) => client.put(url, body, config).then(unwrap),
  patch: (url, body, config) => client.patch(url, body, config).then(unwrap),
  delete: (url, config) => client.delete(url, config).then(unwrap),
  raw: client,
};
