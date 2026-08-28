import { useAuth } from '@/store/AuthContext';
import { EmptyState } from './States';

/**
 * Renders children only when the user holds the permission.
 *
 * Presentation only. The matching API route is guarded server-side by
 * ApiPermissionGuard, which is what actually protects the data (§9, §114). This
 * exists so users are not shown controls that would only produce a 403.
 */
export function PermissionGuard({ permission, permissions, requireWrite = false, fallback = null, children }) {
  const { can, canAny, canWrite } = useAuth();

  const allowed =
    (permission ? can(permission) : true) &&
    (permissions ? canAny(permissions) : true) &&
    (requireWrite ? canWrite : true);

  if (!allowed) return fallback;
  return children;
}

/** Full-page variant, for a route the user may not open. */
export function PermissionScreen({ permission, children }) {
  const { can } = useAuth();

  if (permission && !can(permission)) {
    return (
      <EmptyState
        icon="fa-lock"
        title="Access denied"
        description={`This screen requires the "${permission}" permission. Ask an administrator to grant it from Registration → User Management → Provide Access.`}
      />
    );
  }

  return children;
}
