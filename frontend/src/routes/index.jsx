import { lazy, Suspense } from 'react';
import { Navigate, Route, Routes, useLocation } from 'react-router-dom';
import { useAuth } from '@/store/AuthContext';
import { AppLayout, BootScreen } from '@/layouts/AppLayout';
import { LoginPage } from '@/pages/auth/LoginPage';
import { Loader } from '@/components/common/Loader';
import { EmptyState } from '@/components/common/States';
import { PermissionScreen } from '@/components/common/PermissionGuard';

/*
 * Screens are code-split (§46). The bundle for a shop-floor till should not carry
 * the accounting reports, and the reports screen should not be paid for by someone
 * who only ever opens the sales bill.
 */
const DashboardPage = lazy(() => import('@/pages/dashboard/DashboardPage'));
const ItemGroupsPage = lazy(() => import('@/pages/masters/ItemGroupsPage'));
const ItemSubGroupsPage = lazy(() => import('@/pages/masters/ItemSubGroupsPage'));
const PurityTypesPage = lazy(() => import('@/pages/masters/PurityTypesPage'));
const CountersPage = lazy(() => import('@/pages/masters/CountersPage'));
const StockTypesPage = lazy(() => import('@/pages/masters/StockTypesPage'));
const SalesmenPage = lazy(() => import('@/pages/masters/SalesmenPage'));
const StatesPage = lazy(() => import('@/pages/masters/StatesPage'));
const ItemsPage = lazy(() => import('@/pages/masters/ItemsPage'));
const PartiesPage = lazy(() => import('@/pages/masters/PartiesPage'));
const AccountsPage = lazy(() => import('@/pages/masters/AccountsPage'));
const SalesBillsPage = lazy(() => import('@/pages/transactions/SalesBillsPage'));
const PurchaseBillsPage = lazy(() => import('@/pages/transactions/PurchaseBillsPage'));
const VouchersPage = lazy(() => import('@/pages/transactions/VouchersPage'));
const ReportsIndexPage = lazy(() => import('@/pages/reports/ReportsIndexPage'));
const ReportViewerPage = lazy(() => import('@/pages/reports/ReportViewerPage'));
const ChangePasswordPage = lazy(() => import('@/pages/settings/ChangePasswordPage'));
const LegacyScreenPage = lazy(() => import('@/pages/LegacyScreenPage'));

function RequireAuth({ children }) {
  const { isAuthenticated, isChecking } = useAuth();
  const location = useLocation();

  if (isChecking) return <BootScreen />;
  if (!isAuthenticated) {
    return <Navigate to="/login" replace state={{ from: location.pathname + location.search }} />;
  }
  return children;
}

/**
 * Route table.
 *
 * The paths deliberately match the legacy URLs (`/groups`, `/sales-bill`,
 * `/accounts/ac-ledger`), because those are the paths the API's navigation tree
 * serves and the ones staff have bookmarked. `04-ROUTE-MAPPING.md` records the
 * correspondence for every one of the 1,075 original routes.
 */
export function AppRoutes() {
  return (
    <Routes>
      <Route path="/login" element={<LoginPage />} />

      <Route
        element={
          <RequireAuth>
            <AppLayout />
          </RequireAuth>
        }
      >
        <Route index element={<Navigate to="/dashboard" replace />} />
        <Route path="/dashboard" element={<Screen permission="MDI_DASHBOARD"><DashboardPage /></Screen>} />

        {/* ── Masters ─────────────────────────────────────────────────── */}
        <Route path="/groups" element={<Screen permission="MDI_GROUPS"><ItemGroupsPage /></Screen>} />
        <Route path="/sub-groups" element={<Screen permission="MDI_SUB_GROUPS"><ItemSubGroupsPage /></Screen>} />
        <Route path="/purity-type" element={<Screen permission="MDI_PURITY_TYPE"><PurityTypesPage /></Screen>} />
        <Route path="/counters" element={<Screen permission="MDI_COUNTERS"><CountersPage /></Screen>} />
        <Route path="/stocktype" element={<Screen permission="MDI_STOCK_TYPE"><StockTypesPage /></Screen>} />
        <Route path="/sales-man" element={<Screen permission="MDI_SALESMAN_MASTER"><SalesmenPage /></Screen>} />
        <Route path="/states-adding" element={<Screen permission="MDI_STATES_ADDING"><StatesPage /></Screen>} />
        <Route path="/item-master" element={<Screen permission="MDI_ITEM_MASTER"><ItemsPage /></Screen>} />
        <Route path="/customer" element={<PartiesPage />} />
        <Route path="/accounts/master/account" element={<Screen permission="MDI_ACCOUNTS_MASTER"><AccountsPage /></Screen>} />

        {/* ── Transactions ────────────────────────────────────────────── */}
        <Route path="/sales-bill" element={<Screen permission="MDI_SALES_BILL_NEW"><SalesBillsPage /></Screen>} />
        <Route path="/purchase-bill" element={<Screen permission="MDI_PURCHASE_BILL"><PurchaseBillsPage /></Screen>} />
        <Route path="/accounts/receipt" element={<Screen permission="MDI_ACCOUNTS_RECEIPT"><VouchersPage type="receipt" /></Screen>} />
        <Route path="/accounts/payment" element={<Screen permission="MDI_ACCOUNTS_PAYMENT"><VouchersPage type="payment" /></Screen>} />
        <Route path="/accounts/journal" element={<Screen permission="MDI_ACCOUNTS_JOURNAL"><VouchersPage type="journal" /></Screen>} />

        {/* ── Reports ─────────────────────────────────────────────────── */}
        <Route path="/reports" element={<ReportsIndexPage />} />
        <Route path="/reports/view/:key" element={<ReportViewerPage />} />

        {/* ── Settings ────────────────────────────────────────────────── */}
        <Route path="/settings/change-password" element={<ChangePasswordPage />} />

        {/*
          Catch-all for the screens still served by the original application.
          The menu links to every one of the 373 legacy paths; those not yet
          rebuilt in React open here, inside the shell, rather than 404-ing.
          Each is removed from this fallback as its React page lands — the
          progress is tracked in MIGRATION_STATUS.md.
        */}
        <Route path="*" element={<LegacyScreenPage />} />
      </Route>
    </Routes>
  );
}

function Screen({ permission, children }) {
  return (
    <PermissionScreen permission={permission}>
      <Suspense fallback={<Loader label="Loading screen…" />}>{children}</Suspense>
    </PermissionScreen>
  );
}

export function NotFound() {
  return <EmptyState icon="fa-map-signs" title="Screen not found" description="Check the address, or pick a module from the menu." />;
}
