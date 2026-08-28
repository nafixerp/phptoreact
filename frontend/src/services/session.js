/**
 * Where the bearer token lives.
 *
 * `sessionStorage`, not `localStorage`: the token grants access to a company's
 * complete books, and shop-floor machines are shared. Closing the tab ends the
 * session, which matches how staff use the till. `remember me` (below) opts into
 * `localStorage` explicitly, and only when the user asks for it.
 *
 * Reads and writes are wrapped because storage throws outright in some privacy
 * modes; the application must still work, just without persistence across reloads.
 */
const TOKEN_KEY = 'erp.token';
const USER_KEY = 'erp.user';
const REMEMBER_KEY = 'erp.remember';

let memoryToken = null;
let memoryUser = null;

function stores() {
  const out = [];
  try {
    out.push(window.sessionStorage);
  } catch {
    /* unavailable */
  }
  try {
    out.push(window.localStorage);
  } catch {
    /* unavailable */
  }
  return out;
}

function readFirst(key) {
  for (const store of stores()) {
    try {
      const value = store.getItem(key);
      if (value !== null) return value;
    } catch {
      /* ignore */
    }
  }
  return null;
}

function writeTo(store, key, value) {
  try {
    store.setItem(key, value);
    return true;
  } catch {
    return false;
  }
}

export function getToken() {
  if (memoryToken !== null) return memoryToken;
  memoryToken = readFirst(TOKEN_KEY);
  return memoryToken;
}

export function getUser() {
  if (memoryUser !== null) return memoryUser;
  const raw = readFirst(USER_KEY);
  if (!raw) return null;
  try {
    memoryUser = JSON.parse(raw);
  } catch {
    memoryUser = null;
  }
  return memoryUser;
}

export function isRemembered() {
  return readFirst(REMEMBER_KEY) === '1';
}

export function setSession({ token, user, remember = false }) {
  memoryToken = token ?? null;
  memoryUser = user ?? null;

  clearStorage();

  const [session, local] = [
    (() => { try { return window.sessionStorage; } catch { return null; } })(),
    (() => { try { return window.localStorage; } catch { return null; } })(),
  ];

  const target = remember ? local : session;
  if (target) {
    writeTo(target, TOKEN_KEY, token ?? '');
    writeTo(target, USER_KEY, JSON.stringify(user ?? null));
    if (remember) writeTo(target, REMEMBER_KEY, '1');
  }
}

/** Update the cached user without touching the token (e.g. after a company switch). */
export function updateUser(user) {
  memoryUser = user ?? null;
  const target = isRemembered()
    ? (() => { try { return window.localStorage; } catch { return null; } })()
    : (() => { try { return window.sessionStorage; } catch { return null; } })();
  if (target) writeTo(target, USER_KEY, JSON.stringify(user ?? null));
}

function clearStorage() {
  for (const store of stores()) {
    for (const key of [TOKEN_KEY, USER_KEY, REMEMBER_KEY]) {
      try {
        store.removeItem(key);
      } catch {
        /* ignore */
      }
    }
  }
}

export function clearSession() {
  memoryToken = null;
  memoryUser = null;
  clearStorage();
}
