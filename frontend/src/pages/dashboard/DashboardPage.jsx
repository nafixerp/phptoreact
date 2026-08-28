import { useQuery } from '@tanstack/react-query';
import { Link } from 'react-router-dom';
import clsx from 'clsx';
import { api } from '@/api/client';
import { useAuth } from '@/store/AuthContext';
import { PageHeader } from '@/components/common/PageHeader';
import { Loader } from '@/components/common/Loader';
import { Alert, ErrorState } from '@/components/common/States';
import { displayDate, money, todayIso, weight } from '@/utils/format';

/**
 * Dashboard.
 *
 * Every figure is fetched from the API — there is no placeholder data anywhere on
 * this screen (§18). Where a card's underlying endpoint is unavailable in the
 * selected company (a table the legacy schema does not carry), the card says so
 * rather than showing a zero, because a zero here reads as "no sales today".
 */
export default function DashboardPage() {
  const { user, config } = useAuth();

  const summary = useQuery({
    queryKey: ['dashboard-summary'],
    queryFn: () => api.get('/dashboard/summary'),
  });

  const rates = config?.rates;

  return (
    <>
      <PageHeader
        title={`Welcome, ${user?.name || user?.code}`}
        subtitle={`${config?.shop?.shop_name || user?.company_name || ''} · ${displayDate(todayIso())}`}
      />

      {user?.readonly && (
        <Alert tone="warning" title="Read-only account" className="mb-3">
          You can open every screen you have been granted, but saving is disabled. The server
          rejects write requests from this account regardless of what the interface offers.
        </Alert>
      )}

      {rates?.rates?.length > 0 && (
        <section className="mb-4">
          <h2 className="mb-2 text-xs font-bold uppercase tracking-wide text-brand-500">
            Metal rates{rates.date ? ` · ${displayDate(rates.date)}` : ''}
          </h2>
          <div className="grid grid-cols-2 gap-2 sm:grid-cols-4">
            {rates.rates.map((rate, index) => (
              <RateCard key={rate.key} label={rate.label} value={rate.value} accent={index === 0} />
            ))}
          </div>
        </section>
      )}

      <section className="mb-4">
        <h2 className="mb-2 text-xs font-bold uppercase tracking-wide text-brand-500">Today</h2>

        {summary.isLoading && <Loader label="Loading today's figures…" />}

        {summary.isError && (
          <ErrorState
            error={summary.error}
            onRetry={summary.refetch}
            className="panel"
          />
        )}

        {summary.data && <SummaryCards data={summary.data} />}
      </section>

      <section>
        <h2 className="mb-2 text-xs font-bold uppercase tracking-wide text-brand-500">Go to</h2>
        <div className="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-6">
          <QuickLink to="/sales-bill" icon="fa-cart-shopping" label="Sales" permission="MDI_SALES_BILL_NEW" />
          <QuickLink to="/purchase-bill" icon="fa-bag-shopping" label="Purchase" permission="MDI_PURCHASE_BILL" />
          <QuickLink to="/accounts/receipt" icon="fa-hand-holding-dollar" label="Receipt" permission="MDI_ACCOUNTS_RECEIPT" />
          <QuickLink to="/accounts/payment" icon="fa-money-bill-transfer" label="Payment" permission="MDI_ACCOUNTS_PAYMENT" />
          <QuickLink to="/customer?type=C" icon="fa-users" label="Customers" permission="MDI_CUSTOMER" />
          <QuickLink to="/reports" icon="fa-chart-line" label="Reports" />
        </div>
      </section>
    </>
  );
}

function RateCard({ label, value, accent }) {
  if (!value) return null;

  return (
    <div className={clsx('panel p-3', accent && 'border-brand-300 bg-brand-50')}>
      <p className="text-2xs uppercase tracking-wide text-brand-500">{label}</p>
      <p className="num text-lg font-bold text-brand-800">{money(value)}</p>
    </div>
  );
}

/**
 * Today's figures.
 *
 * Each card is computed server-side from the ledger and the registers, and carries an
 * `available` flag. A card whose source table is missing from the company database says
 * so rather than showing 0 — on a dashboard a zero reads as "no sales today", which is a
 * materially different claim (§18: no fake dashboard values).
 */
function SummaryCards({ data }) {
  const cards = data?.cards ?? [];

  if (cards.length === 0) {
    return <Alert tone="info">No dashboard figures are available for this company.</Alert>;
  }

  return (
    <div className="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-6">
      {cards.map((card) => {
        const body = (
          <>
            <p className="text-2xs uppercase tracking-wide text-brand-500">{card.label}</p>
            {card.available ? (
              <>
                <p className="num text-base font-bold text-brand-800">{money(card.value)}</p>
                {card.count !== null && card.count !== undefined && (
                  <p className="text-2xs text-brand-400">{card.count.toLocaleString()}</p>
                )}
              </>
            ) : (
              <p className="text-xs text-brand-400" title={card.reason}>
                Not available
              </p>
            )}
          </>
        );

        return card.available && card.link ? (
          <Link
            key={card.key}
            to={card.link}
            className="panel p-3 transition-colors hover:border-brand-400 hover:bg-brand-50"
          >
            {body}
          </Link>
        ) : (
          <div key={card.key} className="panel p-3">
            {body}
          </div>
        );
      })}
    </div>
  );
}

function QuickLink({ to, icon, label, permission }) {
  const { can } = useAuth();
  if (permission && !can(permission)) return null;

  return (
    <Link
      to={to}
      className="panel flex flex-col items-center gap-1.5 p-3 transition-colors hover:border-brand-400 hover:bg-brand-50"
    >
      <i className={clsx('fas text-lg text-brand-500', icon)} aria-hidden="true" />
      <span className="text-xs font-semibold text-brand-700">{label}</span>
    </Link>
  );
}
