<?php

/*
|--------------------------------------------------------------------------
| Report catalogue
|--------------------------------------------------------------------------
|
| Consumed by App\Http\Controllers\Api\Reports\ReportController, which runs the
| named controller method and returns the data its Blade view would have rendered.
| The report's SQL is therefore never re-implemented — the figures React shows are
| produced by the same query the business already reconciles against (§93, §55).
|
| Each entry:
|   title            label shown in the UI (from the legacy menu)
|   group            menu section it belongs to
|   permission       MDI_* code required; enforced by ApiPermissionGuard
|   controller       legacy controller that owns the query
|   method           method to call
|   legacy_path      the pre-migration URL, for tracing and comparison
|   query_defaults   parameters baked into the menu link (e.g. ?tab=trial)
|   filters          request parameters the controller actually reads, discovered
|                    by scanning its source for query()/input()/has()/boolean()
|
| Regenerate with: php tools/gen_reports_config.php
*/

return array (
  'ac-summary' => 
  array (
    'title' => 'Account Summary',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\AcSummaryController',
    'method' => 'index',
    'legacy_path' => '/ac-summary?module=customers-reports-ac-summary',
    'query_defaults' => 
    array (
      'module' => 'customers-reports-ac-summary',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-ac-ledger' => 
  array (
    'title' => 'Account Ledger',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_ACCOUNTS_AC_LEDGER',
    'controller' => 'App\\Http\\Controllers\\AccountLedgerController',
    'method' => 'index',
    'legacy_path' => '/accounts/ac-ledger',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'accode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'amount',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'limit',
        'type' => 'number',
      ),
      5 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      9 => 
      array (
        'name' => 'susp_only',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-ac-receivable-payable-summary' => 
  array (
    'title' => 'Receivables',
    'group' => 'Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\AcReceivablePayableSummaryController',
    'method' => 'index',
    'legacy_path' => '/accounts/ac-receivable-payable-summary?mode=C',
    'query_defaults' => 
    array (
      'mode' => 'C',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'area',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'based_on_duedate',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'cocode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'duedate',
        'type' => 'date',
      ),
      6 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'max_amt',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'min_amt',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'name_search',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'party_type',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'selected',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'selected_only',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      16 => 
      array (
        'name' => 'show_wgt',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'sort',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-all-trans-report' => 
  array (
    'title' => 'All Transactions',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\AllTransReportController',
    'method' => 'index',
    'legacy_path' => '/accounts/all-trans-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'billtype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'rtype',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-bank-book' => 
  array (
    'title' => 'Bank Statement',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BankBookController',
    'method' => 'index',
    'legacy_path' => '/accounts/bank-book',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bankcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'chqdate1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'chqdate2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'without_op',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-cash-book' => 
  array (
    'title' => 'Cash Book',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\CashBookController',
    'method' => 'index',
    'legacy_path' => '/accounts/cash-book',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'breakday',
        'type' => 'boolean',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      5 => 
      array (
        'name' => 'use_ic',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-chart-of-accounts' => 
  array (
    'title' => 'Chart of Accounts',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ChartOfAccountsController',
    'method' => 'index',
    'legacy_path' => '/accounts/chart-of-accounts',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bshead',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'grcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'removed_only',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      5 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'with_balance',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-customer-billwise-rcpt' => 
  array (
    'title' => 'Billwise Receivables',
    'group' => 'Reports',
    'permission' => 'MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT',
    'controller' => 'App\\Http\\Controllers\\CustomerBillwiseRcptController',
    'method' => 'index',
    'legacy_path' => '/accounts/customer-billwise-rcpt',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'grate',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'items',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'part',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'showwgt',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'tdate',
        'type' => 'date',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-group-ac-summary' => 
  array (
    'title' => 'Group Summary',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\GroupAccountSummaryController',
    'method' => 'index',
    'legacy_path' => '/accounts/group-ac-summary',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'relative_to_ob',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      6 => 
      array (
        'name' => 'sort',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-group-ledger' => 
  array (
    'title' => 'Group Ledger',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\GroupLedgerController',
    'method' => 'index',
    'legacy_path' => '/accounts/group-ledger',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'grcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'summary',
        'type' => 'boolean',
      ),
      5 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-groupwise-expanded-list' => 
  array (
    'title' => 'Detailed Group List',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\GroupwiseExpandedListController',
    'method' => 'index',
    'legacy_path' => '/accounts/groupwise-expanded-list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'grp_only',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      6 => 
      array (
        'name' => 'term',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'with_balance_only',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-journal-report' => 
  array (
    'title' => 'Journal Report',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_ACCOUNTS_JOURNAL',
    'controller' => 'App\\Http\\Controllers\\JournalReportController',
    'method' => 'index',
    'legacy_path' => '/accounts/journal-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-non-transactional-days-report' => 
  array (
    'title' => 'Inactive Days',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\NonTransactionalDaysReportController',
    'method' => 'index',
    'legacy_path' => '/accounts/non-transactional-days-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-payment-confirmation' => 
  array (
    'title' => 'Payment Approval',
    'group' => 'Reports',
    'permission' => 'MDI_ACCOUNTS_PAYMENT_CONFIRMATION',
    'controller' => 'App\\Http\\Controllers\\PaymentConfirmationController',
    'method' => 'index',
    'legacy_path' => '/accounts/payment-confirmation?module=payment-analytics-payment-approval',
    'query_defaults' => 
    array (
      'module' => 'payment-analytics-payment-approval',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'vchno',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-pdc-report' => 
  array (
    'title' => 'Post Dated Cheque',
    'group' => 'Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\PdcReportController',
    'method' => 'index',
    'legacy_path' => '/accounts/pdc-report?module=receipt-analytics-pdc-report',
    'query_defaults' => 
    array (
      'module' => 'receipt-analytics-pdc-report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'chqno',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'party_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'pend',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'rptype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      8 => 
      array (
        'name' => 'use_chqdate',
        'type' => 'date',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-rcpt-pmnt-report' => 
  array (
    'title' => 'Receipts & Payments',
    'group' => 'Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ReceiptPaymentReportController',
    'method' => 'index',
    'legacy_path' => '/accounts/rcpt-pmnt-report?module=receipt-analytics-rcpt-pmnt-report',
    'query_defaults' => 
    array (
      'module' => 'receipt-analytics-rcpt-pmnt-report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'actype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'grcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      5 => 
      array (
        'name' => 'sort_name',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'summary',
        'type' => 'boolean',
      ),
      7 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'use_group',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-supplier-billwise-payment' => 
  array (
    'title' => 'Supplier Payment',
    'group' => 'Reports',
    'permission' => 'MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT',
    'controller' => 'App\\Http\\Controllers\\SupplierBillwisePaymentController',
    'method' => 'index',
    'legacy_path' => '/accounts/supplier-billwise-payment?module=payment-analytics-supplier-payment',
    'query_defaults' => 
    array (
      'module' => 'payment-analytics-supplier-payment',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'cbcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'grate',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'items',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'part',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'suppcode',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'tdate',
        'type' => 'date',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-suspense-ac-ledger' => 
  array (
    'title' => 'Suspense Ledger',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\SuspenseLedgerController',
    'method' => 'index',
    'legacy_path' => '/accounts/suspense-ac-ledger',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'accode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'pending_only',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'scode',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      6 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'use_scode',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'accounts-yearly-cash-balance' => 
  array (
    'title' => 'Yearly Cash Balance',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\YearlyCashBalanceController',
    'method' => 'index',
    'legacy_path' => '/accounts/yearly-cash-balance',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'export',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'year',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-entry-comparison' => 
  array (
    'title' => 'Comparison Report',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BarcodeEntryComparisonController',
    'method' => 'index',
    'legacy_path' => '/barcode-entry-comparison',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-history' => 
  array (
    'title' => 'Barcode History',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BarcodeHistoryController',
    'method' => 'index',
    'legacy_path' => '/barcode-history',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-list' => 
  array (
    'title' => 'Barcode List',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BarcodeListController',
    'method' => 'index',
    'legacy_path' => '/barcode-list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bcno',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'docno',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'item_code',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'model',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      9 => 
      array (
        'name' => 'stk_type',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'subgrp',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-profit' => 
  array (
    'title' => 'Barcode Profit Analysis',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_PROFIT',
    'controller' => 'App\\Http\\Controllers\\BarcodeProfitReportController',
    'method' => 'index',
    'legacy_path' => '/barcode-profit',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grpon',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'subgrp',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'subgrpon',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-register' => 
  array (
    'title' => 'Barcode Sales Register',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REGISTER',
    'controller' => 'App\\Http\\Controllers\\BarcodeRegisterController',
    'method' => 'index',
    'legacy_path' => '/barcode-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-samt-list' => 
  array (
    'title' => 'Sales Amount List',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BarcodeSamtListController',
    'method' => 'index',
    'legacy_path' => '/barcode-samt-list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bcno',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'cp_from',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'cp_to',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'docno',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'item_code',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      9 => 
      array (
        'name' => 'stk_type',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'supplier',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-stock-list' => 
  array (
    'title' => 'Stock List',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BarcodeStockListController',
    'method' => 'index',
    'legacy_path' => '/barcode-stock-list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ason',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'counter_filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'item',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'model',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'report',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      8 => 
      array (
        'name' => 'size',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'stk',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'subgrp',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'wgt_from',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'wgt_to',
        'type' => 'text',
      ),
    ),
  ),
  'barcode-stock-verify' => 
  array (
    'title' => 'Verification Report',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\BarcodeStockVerifyController',
    'method' => 'index',
    'legacy_path' => '/barcode-stock-verify',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter_filter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'branch-transfer-report' => 
  array (
    'title' => 'Transfer Report',
    'group' => 'Reports',
    'permission' => 'MDI_BRANCH_MANAGEMENT',
    'controller' => 'App\\Http\\Controllers\\BranchController',
    'method' => 'report',
    'legacy_path' => '/branch-transfer-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'address',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'city',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'db_host',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'db_name',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'db_pass',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'db_user',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'email',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'from_branch',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'gstin',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'ids',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'is_active',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'is_head_office',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'items',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'phone',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'to_branch',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'transfer_date',
        'type' => 'date',
      ),
    ),
  ),
  'cash-balance' => 
  array (
    'title' => 'Cash Balance',
    'group' => 'Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\CashBalanceController',
    'method' => 'index',
    'legacy_path' => '/cash-balance',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'semi',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'cash-flow-report' => 
  array (
    'title' => 'Cash Flow Statement',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\CashFlowReportController',
    'method' => 'index',
    'legacy_path' => '/cash-flow-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-bill-collection-details' => 
  array (
    'title' => 'Collection Report',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'billCollectionIndex',
    'legacy_path' => '/customers/bill-collection-details',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-billwise-details' => 
  array (
    'title' => 'Invoice Details',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'billwiseDetailsIndex',
    'legacy_path' => '/customers/billwise-details',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-credit-bill-details' => 
  array (
    'title' => 'Credit Details',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'creditBillIndex',
    'legacy_path' => '/customers/credit-bill-details',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-data-check' => 
  array (
    'title' => 'Data Check',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerDataCheckController',
    'method' => 'index',
    'legacy_path' => '/customers/data-check',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'check',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'sno',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'sort',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-duedate-report' => 
  array (
    'title' => 'Due Date Report',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'duedateIndex',
    'legacy_path' => '/customers/duedate-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-list' => 
  array (
    'title' => 'Customer List',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'customerListIndex',
    'legacy_path' => '/customers/list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-party-history' => 
  array (
    'title' => 'Customer History',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'partyHistoryIndex',
    'legacy_path' => '/customers/party-history',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-payment-details' => 
  array (
    'title' => 'Payment History',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'paymentIndex',
    'legacy_path' => '/customers/payment-details',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-received-details' => 
  array (
    'title' => 'Received Payments',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'receivedIndex',
    'legacy_path' => '/customers/received-details',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-sales-summary' => 
  array (
    'title' => 'Sales Summary',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'salesSummaryIndex',
    'legacy_path' => '/customers/sales-summary',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-summary' => 
  array (
    'title' => 'Customer Summary',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'summaryIndex',
    'legacy_path' => '/customers/summary',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'customers-visit-report' => 
  array (
    'title' => 'Visit Tracking',
    'group' => 'Reports',
    'permission' => 'MDI_CUSTOMER',
    'controller' => 'App\\Http\\Controllers\\CustomerReportsController',
    'method' => 'visitReportIndex',
    'legacy_path' => '/customers/visit-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'daybook' => 
  array (
    'title' => 'Daybook',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_DAYBOOK',
    'controller' => 'App\\Http\\Controllers\\DayBookController',
    'method' => 'index',
    'legacy_path' => '/daybook',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'breakday',
        'type' => 'boolean',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'form',
        'type' => 'number',
      ),
      4 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      5 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'withdiff',
        'type' => 'boolean',
      ),
    ),
  ),
  'deposit-reports-depositer-ledger' => 
  array (
    'title' => 'Deposit Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_DEPOSIT_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\DepositReportController',
    'method' => 'depositerLedger',
    'legacy_path' => '/deposit-reports/depositer-ledger?title=Depositer%20Ledger&module=party-wgt-deposit-reports-depositer-ledger',
    'query_defaults' => 
    array (
      'title' => 'Depositer Ledger',
      'module' => 'party-wgt-deposit-reports-depositer-ledger',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'givrec',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'ttype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'deposit-reports-transactions' => 
  array (
    'title' => 'Deposit Transactions',
    'group' => 'Reports',
    'permission' => 'MDI_DEPOSIT_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\DepositReportController',
    'method' => 'transactions',
    'legacy_path' => '/deposit-reports/transactions?title=Party%20Wgt%20Deposit%20-%20Transactions&module=party-wgt-deposit-reports-transactions',
    'query_defaults' => 
    array (
      'title' => 'Party Wgt Deposit - Transactions',
      'module' => 'party-wgt-deposit-reports-transactions',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'givrec',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'ttype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'deposit-reports-wgt-amt-summary' => 
  array (
    'title' => 'Deposit Summary',
    'group' => 'Reports',
    'permission' => 'MDI_DEPOSIT_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\DepositReportController',
    'method' => 'wgtAmtSummary',
    'legacy_path' => '/deposit-reports/wgt-amt-summary?title=Wgt%2FAmt%20Summary&module=party-wgt-deposit-reports-wgt-amt-summary',
    'query_defaults' => 
    array (
      'title' => 'Wgt/Amt Summary',
      'module' => 'party-wgt-deposit-reports-wgt-amt-summary',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'givrec',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'ttype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'diamond-stone-stock' => 
  array (
    'title' => 'Diamond Stock',
    'group' => 'Reports',
    'permission' => 'MDI_BARCODE_REPORTS',
    'controller' => 'App\\Http\\Controllers\\DiamondStoneStockController',
    'method' => 'index',
    'legacy_path' => '/diamond-stone-stock',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp_filter',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'item',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'report',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      7 => 
      array (
        'name' => 'st_item',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'stk_only',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'with_pres',
        'type' => 'text',
      ),
    ),
  ),
  'e-invoice-register' => 
  array (
    'title' => 'E-Invoice Register',
    'group' => 'Reports',
    'permission' => 'MDI_EINVOICE_REGISTER',
    'controller' => 'App\\Http\\Controllers\\EInvoiceRegisterController',
    'method' => 'index',
    'legacy_path' => '/e-invoice-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bill_no',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'inline',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'irn',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'goldsmith-transactions-report' => 
  array (
    'title' => 'Goldsmith Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
    'controller' => 'App\\Http\\Controllers\\GoldsmithTransactionsController',
    'method' => 'index',
    'legacy_path' => '/goldsmith-transactions-report?ctype=G',
    'query_defaults' => 
    array (
      'ctype' => 'G',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'itemcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'lotno',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'smithcode',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'gstr-reports' => 
  array (
    'title' => 'GSTR-1 / GSTR-3B / HSN',
    'group' => 'Reports',
    'permission' => 'MDI_GSTR_REPORTS',
    'controller' => 'App\\Http\\Controllers\\GstrReportController',
    'method' => 'index',
    'legacy_path' => '/gstr-reports',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'integrity-checking' => 
  array (
    'title' => 'Data Validation',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\IntegrityCheckingController',
    'method' => 'index',
    'legacy_path' => '/integrity-checking',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'item-add-less-report' => 
  array (
    'title' => 'Stock Change Report',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemAdjustmentController',
    'method' => 'addLessReport',
    'legacy_path' => '/item-add-less-report?module=item-reports-item-add-less-report&title=Item%20Add%20Less%20Report',
    'query_defaults' => 
    array (
      'module' => 'item-reports-item-add-less-report',
      'title' => 'Item Add Less Report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'anycode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'bcode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date_from',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'date_to',
        'type' => 'date',
      ),
      6 => 
      array (
        'name' => 'docno',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'frombclist',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'frombcode',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'fromcode',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'fromcost',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'fromitem',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'fromqty',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'fromstamt',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'fromstktouch',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'fromstktype',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'fromstwgt',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'fromwgt',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'ichange',
        'type' => 'text',
      ),
    ),
  ),
  'item-adjustment-report' => 
  array (
    'title' => 'Stock Adjustment',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemAdjustmentController',
    'method' => 'report',
    'legacy_path' => '/item-adjustment-report?module=item-reports-item-adjustment&title=Item%20Adjustment',
    'query_defaults' => 
    array (
      'module' => 'item-reports-item-adjustment',
      'title' => 'Item Adjustment',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'anycode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'bcode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date_from',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'date_to',
        'type' => 'date',
      ),
      6 => 
      array (
        'name' => 'docno',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'frombclist',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'frombcode',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'fromcode',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'fromcost',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'fromitem',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'fromqty',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'fromstamt',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'fromstktouch',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'fromstktype',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'fromstwgt',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'fromwgt',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'ichange',
        'type' => 'text',
      ),
    ),
  ),
  'item-movement' => 
  array (
    'title' => 'Stock Movement',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemMovementController',
    'method' => 'index',
    'legacy_path' => '/item-movement?module=item-reports-item-movement&title=Item%20Movement',
    'query_defaults' => 
    array (
      'module' => 'item-reports-item-movement',
      'title' => 'Item Movement',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'graph_type',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'item_code',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'item_type',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'value_type',
        'type' => 'text',
      ),
    ),
  ),
  'item-rate-report' => 
  array (
    'title' => 'Rate Report',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemReportsController',
    'method' => 'itemRate',
    'legacy_path' => '/item-rate-report?module=item-reports-item-rate-report&title=Item%20Rate%20Report',
    'query_defaults' => 
    array (
      'module' => 'item-reports-item-rate-report',
      'title' => 'Item Rate Report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'pend',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'item-stock-party-wgt-report' => 
  array (
    'title' => 'Stock & Weight',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemReportsController',
    'method' => 'itemStockPartyWgt',
    'legacy_path' => '/item-stock-party-wgt-report?module=item-reports-item-stock-party-wgt-report&title=Item%20Stock%2C%20Party%20Wgt%20Report',
    'query_defaults' => 
    array (
      'module' => 'item-reports-item-stock-party-wgt-report',
      'title' => 'Item Stock, Party Wgt Report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'pend',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'itemwise-profit' => 
  array (
    'title' => 'Item Profit',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemwiseProfitController',
    'method' => 'index',
    'legacy_path' => '/itemwise-profit?module=item-reports-itemwise-profit&title=Itemwise%20Profit',
    'query_defaults' => 
    array (
      'module' => 'item-reports-itemwise-profit',
      'title' => 'Itemwise Profit',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'item_code',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'jewllery-book' => 
  array (
    'title' => 'Jewellery Tax Report',
    'group' => 'Reports',
    'permission' => 'MDI_JEWLLERY_BOOK',
    'controller' => 'App\\Http\\Controllers\\JewlleryBookController',
    'method' => 'index',
    'legacy_path' => '/jewllery-book',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'billtype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'kuri-collection' => 
  array (
    'title' => 'Collection Entry',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_SCHEME_COLLECTION',
    'controller' => 'App\\Http\\Controllers\\KuriCollectionController',
    'method' => 'index',
    'legacy_path' => '/kuri-collection?mode=kuri',
    'query_defaults' => 
    array (
      'mode' => 'kuri',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'auto_receipt',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'cash_account',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'exclude_slno',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'gold_rate',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'note',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'rows',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'sort_on_receipt',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'kuri-details' => 
  array (
    'title' => 'Add Members',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_KURI_DETAILS',
    'controller' => 'App\\Http\\Controllers\\KuriDetailsController',
    'method' => 'index',
    'legacy_path' => '/kuri-details?mode=kuri',
    'query_defaults' => 
    array (
      'mode' => 'kuri',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'addr1',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'addr2',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'addr3',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'bal_type',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'bal_type_b',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'bankacno',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'bankifsc',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'bankname',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'bdate',
        'type' => 'date',
      ),
      9 => 
      array (
        'name' => 'bonus',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'city',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'cocode',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'collnmaxamt',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'collnminamt',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'collnopbal',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'colnagent',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'colntype',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'custlinkac',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'display',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
    ),
  ),
  'kuri-finish-close-scheme' => 
  array (
    'title' => 'Close Scheme',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_SCHEME_CLOSE',
    'controller' => 'App\\Http\\Controllers\\KuriFinishController',
    'method' => 'closeScheme',
    'legacy_path' => '/kuri-finish/close-scheme?mode=kuri',
    'query_defaults' => 
    array (
      'mode' => 'kuri',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bonus',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'control',
        'type' => 'number',
      ),
      2 => 
      array (
        'name' => 'damt',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grate',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'refundamt',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'rows',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'tdate',
        'type' => 'date',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'kuri-finish-draw' => 
  array (
    'title' => 'Draw Process',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_SCHEME_CLOSE',
    'controller' => 'App\\Http\\Controllers\\KuriFinishController',
    'method' => 'draw',
    'legacy_path' => '/kuri-finish/draw?mode=kuri',
    'query_defaults' => 
    array (
      'mode' => 'kuri',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bonus',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'control',
        'type' => 'number',
      ),
      2 => 
      array (
        'name' => 'damt',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grate',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'refundamt',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'rows',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'tdate',
        'type' => 'date',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'kuri-finish-refund' => 
  array (
    'title' => 'Refund',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_SCHEME_REFUND',
    'controller' => 'App\\Http\\Controllers\\KuriFinishController',
    'method' => 'refund',
    'legacy_path' => '/kuri-finish/refund?mode=scheme',
    'query_defaults' => 
    array (
      'mode' => 'scheme',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'bonus',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'control',
        'type' => 'number',
      ),
      2 => 
      array (
        'name' => 'damt',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grate',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'refundamt',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'rows',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'tdate',
        'type' => 'date',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'kuri-int-post' => 
  array (
    'title' => 'Interest Calculation',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_SCHEME_INTEREST',
    'controller' => 'App\\Http\\Controllers\\KuriIntPostController',
    'method' => 'index',
    'legacy_path' => '/kuri-int-post?mode=kuri',
    'query_defaults' => 
    array (
      'mode' => 'kuri',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'control',
        'type' => 'number',
      ),
      1 => 
      array (
        'name' => 'rows',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'tdate',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'with_zero',
        'type' => 'text',
      ),
    ),
  ),
  'mc-profit' => 
  array (
    'title' => 'Making Charge Profit',
    'group' => 'Reports',
    'permission' => 'MDI_MC_PROFIT',
    'controller' => 'App\\Http\\Controllers\\MCProfitReportController',
    'method' => 'index',
    'legacy_path' => '/mc-profit',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'cashonly',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'icon',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'itemcode',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'mctype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'zerodisc',
        'type' => 'text',
      ),
    ),
  ),
  'monthly-sales-report' => 
  array (
    'title' => 'Monthly Sales Report',
    'group' => 'Reports',
    'permission' => 'MDI_MONTHLY_SALES_REPORT',
    'controller' => 'App\\Http\\Controllers\\MonthlySalesReportController',
    'method' => 'index',
    'legacy_path' => '/monthly-sales-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-advance-report' => 
  array (
    'title' => 'Advance Report',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderAdvanceReportController',
    'method' => 'index',
    'legacy_path' => '/order-advance-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter_filter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      6 => 
      array (
        'name' => 'sm_filter',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-enquiry' => 
  array (
    'title' => 'Order Search',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderEnquiryController',
    'method' => 'index',
    'legacy_path' => '/order-enquiry',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ordno',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      2 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-entry-report' => 
  array (
    'title' => 'Order Entries',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderEntryReportController',
    'method' => 'index',
    'legacy_path' => '/order-entry-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'ordno',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      5 => 
      array (
        'name' => 'sm_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-nos-list' => 
  array (
    'title' => 'Order Numbers',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderNosListController',
    'method' => 'index',
    'legacy_path' => '/order-nos-list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-pending-details' => 
  array (
    'title' => 'Pending Details',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderPendingDetailsController',
    'method' => 'index',
    'legacy_path' => '/order-pending-details',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'ddate1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'ddate2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'ordno',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      6 => 
      array (
        'name' => 'show_all',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-pending-register' => 
  array (
    'title' => 'Pending Orders',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderPendingRegisterController',
    'method' => 'index',
    'legacy_path' => '/order-pending-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter_filter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'duedate_based',
        'type' => 'date',
      ),
      6 => 
      array (
        'name' => 'item_code',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'item_type',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      9 => 
      array (
        'name' => 'sm_filter',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'sm_wise',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'sort',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-process-report' => 
  array (
    'title' => 'Order Processing',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderProcessController',
    'method' => 'index',
    'legacy_path' => '/order-process-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      1 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-profit-analysis' => 
  array (
    'title' => 'Order Profit',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderProfitAnalysisController',
    'method' => 'index',
    'legacy_path' => '/order-profit-analysis',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'order-returns' => 
  array (
    'title' => 'Returned Orders',
    'group' => 'Reports',
    'permission' => 'MDI_ORDER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\OrderReturnsController',
    'method' => 'index',
    'legacy_path' => '/order-returns',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'other-item-reports-purchase-book' => 
  array (
    'title' => 'Purchase Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_OTHER_ITEM_REPORTS',
    'controller' => 'App\\Http\\Controllers\\OtherItemReportController',
    'method' => 'purchaseBook',
    'legacy_path' => '/other-item-reports/purchase-book?module=other-item-reports-purchase-book',
    'query_defaults' => 
    array (
      'module' => 'other-item-reports-purchase-book',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'zero',
        'type' => 'text',
      ),
    ),
  ),
  'other-item-reports-purchase-register' => 
  array (
    'title' => 'Purchase Register',
    'group' => 'Reports',
    'permission' => 'MDI_OTHER_ITEM_REPORTS',
    'controller' => 'App\\Http\\Controllers\\OtherItemReportController',
    'method' => 'purchaseRegister',
    'legacy_path' => '/other-item-reports/purchase-register?module=other-item-reports-purchase-register',
    'query_defaults' => 
    array (
      'module' => 'other-item-reports-purchase-register',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'zero',
        'type' => 'text',
      ),
    ),
  ),
  'other-item-reports-sales-book' => 
  array (
    'title' => 'Sales Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_OTHER_ITEM_REPORTS',
    'controller' => 'App\\Http\\Controllers\\OtherItemReportController',
    'method' => 'salesBook',
    'legacy_path' => '/other-item-reports/sales-book?module=other-item-reports-sales-book',
    'query_defaults' => 
    array (
      'module' => 'other-item-reports-sales-book',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'zero',
        'type' => 'text',
      ),
    ),
  ),
  'other-item-reports-sales-register' => 
  array (
    'title' => 'Sales Register',
    'group' => 'Reports',
    'permission' => 'MDI_OTHER_ITEM_REPORTS',
    'controller' => 'App\\Http\\Controllers\\OtherItemReportController',
    'method' => 'salesRegister',
    'legacy_path' => '/other-item-reports/sales-register?module=other-item-reports-sales-register',
    'query_defaults' => 
    array (
      'module' => 'other-item-reports-sales-register',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'zero',
        'type' => 'text',
      ),
    ),
  ),
  'other-item-reports-stock-ledger' => 
  array (
    'title' => 'Stock Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_OTHER_ITEM_REPORTS',
    'controller' => 'App\\Http\\Controllers\\OtherItemReportController',
    'method' => 'stockLedger',
    'legacy_path' => '/other-item-reports/stock-ledger?module=other-item-reports-stock-ledger',
    'query_defaults' => 
    array (
      'module' => 'other-item-reports-stock-ledger',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'zero',
        'type' => 'text',
      ),
    ),
  ),
  'other-item-reports-stock-list' => 
  array (
    'title' => 'Stock List',
    'group' => 'Reports',
    'permission' => 'MDI_OTHER_ITEM_REPORTS',
    'controller' => 'App\\Http\\Controllers\\OtherItemReportController',
    'method' => 'stockList',
    'legacy_path' => '/other-item-reports/stock-list?module=other-item-reports-stock-list',
    'query_defaults' => 
    array (
      'module' => 'other-item-reports-stock-list',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'pcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'zero',
        'type' => 'text',
      ),
    ),
  ),
  'outstanding-tax' => 
  array (
    'title' => 'Pending Tax Report',
    'group' => 'Reports',
    'permission' => 'MDI_OUTSTANDING_TAX',
    'controller' => 'App\\Http\\Controllers\\OutstandingTaxReportController',
    'method' => 'index',
    'legacy_path' => '/outstanding-tax',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'passbook-print' => 
  array (
    'title' => 'Passbook Print',
    'group' => 'Sheme/Chitty',
    'permission' => 'MDI_SCHEME_PASSBOOK',
    'controller' => 'App\\Http\\Controllers\\PassbookPrintController',
    'method' => 'index',
    'legacy_path' => '/passbook-print?mode=scheme',
    'query_defaults' => 
    array (
      'mode' => 'scheme',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'lines_half_page',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'lines_per_page',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'reset',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'skip_middle',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'start_docno',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'start_line',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'start_slno',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'point-card-points' => 
  array (
    'title' => 'Loyalty History',
    'group' => 'Reports',
    'permission' => 'MDI_POINT_CARD_POINTS_REPORT',
    'controller' => 'App\\Http\\Controllers\\PointCardPointsReportController',
    'method' => 'index',
    'legacy_path' => '/point-card-points',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'pcard',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'purchase-book' => 
  array (
    'title' => 'Purchase Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_PURCHASE_BOOK',
    'controller' => 'App\\Http\\Controllers\\PurchaseBookController',
    'method' => 'index',
    'legacy_path' => '/purchase-book',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'billtype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'counteron',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'icon',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'pe',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'purchase-register' => 
  array (
    'title' => 'Purchase Register',
    'group' => 'Reports',
    'permission' => 'MDI_PURCHASE_REGISTER',
    'controller' => 'App\\Http\\Controllers\\PurchaseRegisterController',
    'method' => 'index',
    'legacy_path' => '/purchase-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counteron',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'icon',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'itemcode',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'pe',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'reptype',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'suppcode',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'type2',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'purchase-return-register' => 
  array (
    'title' => 'Purchase Return Register',
    'group' => 'Reports',
    'permission' => 'MDI_PURCHASE_RETURN_REGISTER',
    'controller' => 'App\\Http\\Controllers\\PurchaseReturnRegisterController',
    'method' => 'index',
    'legacy_path' => '/purchase-return-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'suppcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'rate-history' => 
  array (
    'title' => 'Rate History',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemReportsController',
    'method' => 'rateHistory',
    'legacy_path' => '/rate-history?module=item-reports-rate-history&title=Rate%20History',
    'query_defaults' => 
    array (
      'module' => 'item-reports-rate-history',
      'title' => 'Rate History',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'pend',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'refinery-reports-ac-summary' => 
  array (
    'title' => 'Account Summary',
    'group' => 'Reports',
    'permission' => 'MDI_REFINERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RefineryReportController',
    'method' => 'acSummary',
    'legacy_path' => '/refinery-reports/ac-summary?title=Refinery%20A%2Fc%20Summary&module=refinery-reports-ac-summary',
    'query_defaults' => 
    array (
      'title' => 'Refinery A/c Summary',
      'module' => 'refinery-reports-ac-summary',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'refcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'refinery-reports-analysis' => 
  array (
    'title' => 'Refinery Analysis',
    'group' => 'Reports',
    'permission' => 'MDI_REFINERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RefineryReportController',
    'method' => 'analysis',
    'legacy_path' => '/refinery-reports/analysis?title=Refinery%20Analysis&module=refinery-reports-analysis',
    'query_defaults' => 
    array (
      'title' => 'Refinery Analysis',
      'module' => 'refinery-reports-analysis',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'refcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'refinery-reports-entry-report' => 
  array (
    'title' => 'Refinery Transactions',
    'group' => 'Reports',
    'permission' => 'MDI_REFINERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RefineryReportController',
    'method' => 'entryReport',
    'legacy_path' => '/refinery-reports/entry-report?title=Refinery%20Entry%20Report&module=refinery-reports-entry-report',
    'query_defaults' => 
    array (
      'title' => 'Refinery Entry Report',
      'module' => 'refinery-reports-entry-report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'refcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'refinery-reports-less-comparison' => 
  array (
    'title' => 'Loss Comparison Report',
    'group' => 'Reports',
    'permission' => 'MDI_REFINERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RefineryReportController',
    'method' => 'lessComparison',
    'legacy_path' => '/refinery-reports/less-comparison?title=Less%20Comparison%20Report&module=refinery-reports-less-comparison-report',
    'query_defaults' => 
    array (
      'title' => 'Less Comparison Report',
      'module' => 'refinery-reports-less-comparison-report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'refcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'refinery-reports-refiners-summary' => 
  array (
    'title' => 'Refinery Summary',
    'group' => 'Reports',
    'permission' => 'MDI_REFINERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RefineryReportController',
    'method' => 'refinersSummary',
    'legacy_path' => '/refinery-reports/refiners-summary?title=Refiner%27s%20Summary&module=refinery-reports-refiners-summary',
    'query_defaults' => 
    array (
      'title' => 'Refiner\'s Summary',
      'module' => 'refinery-reports-refiners-summary',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'refcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'status',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'remake-reports-remake-pending' => 
  array (
    'title' => 'Pending Repairs',
    'group' => 'Reports',
    'permission' => 'MDI_REPAIR_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RemakeReportController',
    'method' => 'remakePending',
    'legacy_path' => '/remake-reports/remake-pending?module=remake-reports-remake-pending',
    'query_defaults' => 
    array (
      'module' => 'remake-reports-remake-pending',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'remake-reports-remake-reports' => 
  array (
    'title' => 'Repair Reports',
    'group' => 'Reports',
    'permission' => 'MDI_REPAIR_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RemakeReportController',
    'method' => 'remakeReports',
    'legacy_path' => '/remake-reports/remake-reports?module=remake-reports-remake-reports',
    'query_defaults' => 
    array (
      'module' => 'remake-reports-remake-reports',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'remake-reports-remake-returns' => 
  array (
    'title' => 'Returned Repairs',
    'group' => 'Reports',
    'permission' => 'MDI_REPAIR_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\RemakeReportController',
    'method' => 'remakeReturns',
    'legacy_path' => '/remake-reports/remake-returns?module=remake-reports-remake-returns',
    'query_defaults' => 
    array (
      'module' => 'remake-reports-remake-returns',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'type',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'reports-avg-rate-profit' => 
  array (
    'title' => 'Average Profit',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_REPORTS',
    'controller' => 'App\\Http\\Controllers\\AvgRateProfitController',
    'method' => 'index',
    'legacy_path' => '/reports/avg-rate-profit',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'reports-financial-statements' => 
  array (
    'title' => 'Upto a date',
    'group' => 'Accounts Reports',
    'permission' => 'MDI_FINANCIAL_STATEMENTS',
    'controller' => 'App\\Http\\Controllers\\FinancialStatementController',
    'method' => 'index',
    'legacy_path' => '/reports/financial-statements?tab=trial',
    'query_defaults' => 
    array (
      'tab' => 'trial',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'period',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'tab',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'years',
        'type' => 'text',
      ),
    ),
  ),
  'sales-book-report' => 
  array (
    'title' => 'Sales Tax Report',
    'group' => 'Reports',
    'permission' => 'MDI_SALES_BOOK_REPORT',
    'controller' => 'App\\Http\\Controllers\\SalesBookReportController',
    'method' => 'index',
    'legacy_path' => '/sales-book-report?module=tax-reports-sales-book&issr=S&view=tax',
    'query_defaults' => 
    array (
      'module' => 'tax-reports-sales-book',
      'issr' => 'S',
      'view' => 'tax',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'billtype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'issr',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'sale_status',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'view',
        'type' => 'text',
      ),
    ),
  ),
  'sales-register' => 
  array (
    'title' => 'Sales Register',
    'group' => 'Reports',
    'permission' => 'MDI_SALES_REGISTER',
    'controller' => 'App\\Http\\Controllers\\SalesRegisterController',
    'method' => 'index',
    'legacy_path' => '/sales-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'billtype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'counter',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'custcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      5 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'ic',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'itemcode',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'reptype',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'stkcounter',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'subgrp',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'type1',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'type2',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'type3',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'sales-return-register' => 
  array (
    'title' => 'Sales Return Register',
    'group' => 'Reports',
    'permission' => 'MDI_SALES_RETURN_REGISTER',
    'controller' => 'App\\Http\\Controllers\\SalesReturnRegisterController',
    'method' => 'index',
    'legacy_path' => '/sales-return-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'itemcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'itemwise',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'type1',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'type2',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'type3',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'salesman-category-report' => 
  array (
    'title' => 'Salesman Category Report',
    'group' => 'Reports',
    'permission' => 'MDI_SALESMAN_CATEGORY_REPORT',
    'controller' => 'App\\Http\\Controllers\\SalesmanCategoryReportController',
    'method' => 'index',
    'legacy_path' => '/salesman-category-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'smith-ageing-report' => 
  array (
    'title' => 'Pending Work Ageing',
    'group' => 'Reports',
    'permission' => 'MDI_GOLDSMITH_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SmithAgeingReportController',
    'method' => 'index',
    'legacy_path' => '/smith-ageing-report?ctype=G',
    'query_defaults' => 
    array (
      'ctype' => 'G',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'rtype',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'smith-book' => 
  array (
    'title' => 'Goldsmith Tax Report',
    'group' => 'Reports',
    'permission' => 'MDI_SMITH_BOOK',
    'controller' => 'App\\Http\\Controllers\\SmithBookController',
    'method' => 'index',
    'legacy_path' => '/smith-book',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'smith-list' => 
  array (
    'title' => 'Goldsmith List',
    'group' => 'Reports',
    'permission' => 'MDI_GOLDSMITH_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SmithListController',
    'method' => 'index',
    'legacy_path' => '/smith-list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'metal',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'smith-trans-summary' => 
  array (
    'title' => 'Work Summary',
    'group' => 'Reports',
    'permission' => 'MDI_GOLDSMITH_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SmithTransSummaryController',
    'method' => 'index',
    'legacy_path' => '/smith-trans-summary?ctype=G',
    'query_defaults' => 
    array (
      'ctype' => 'G',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'withtran',
        'type' => 'text',
      ),
    ),
  ),
  'smith-wa-analysis' => 
  array (
    'title' => 'Weight Analysis',
    'group' => 'Reports',
    'permission' => 'MDI_JEWELLERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SmithWaAnalysisController',
    'method' => 'index',
    'legacy_path' => '/smith-wa-analysis?ctype=J',
    'query_defaults' => 
    array (
      'ctype' => 'J',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'method',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'smith-wa-summary' => 
  array (
    'title' => 'Basic View',
    'group' => 'Reports',
    'permission' => 'MDI_GOLDSMITH_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SmithWaSummaryController',
    'method' => 'index',
    'legacy_path' => '/smith-wa-summary?ctype=G',
    'query_defaults' => 
    array (
      'ctype' => 'G',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'balonly',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'group',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'metal',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'rrate',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'rtouch',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'rtype',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'staff-reports' => 
  array (
    'title' => 'Activity Log',
    'group' => 'Reports',
    'permission' => 'MDI_STAFF_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\StaffReportsController',
    'method' => 'index',
    'legacy_path' => '/staff-reports?sub=staff-log',
    'query_defaults' => 
    array (
      'sub' => 'staff-log',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'from',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'smcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'staff',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'sub',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'to',
        'type' => 'date',
      ),
      6 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'stock-item-history' => 
  array (
    'title' => 'Item History',
    'group' => 'Reports',
    'permission' => 'MDI_STOCK_ITEM_HISTORY',
    'controller' => 'App\\Http\\Controllers\\StockPeriodLedgerController',
    'method' => 'itemHistory',
    'legacy_path' => '/stock/item-history',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'clstk_only',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date_from',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date_to',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'gisemi',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'grp_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'metal_type',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'net_wgt_model',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'no_stk_touch_wgt',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'orn_type',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'rpt_type',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      13 => 
      array (
        'name' => 'show_ledger',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'sort_on_code',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'stk_type',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'subgrp_code',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'type1',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'type2',
        'type' => 'text',
      ),
    ),
  ),
  'stock-list' => 
  array (
    'title' => 'Item List',
    'group' => 'Reports',
    'permission' => 'MDI_STOCK_REGISTER',
    'controller' => 'App\\Http\\Controllers\\StockController',
    'method' => 'stockList',
    'legacy_path' => '/stock/list?module=stock-list-items&title=Stock%20List',
    'query_defaults' => 
    array (
      'module' => 'stock-list-items',
      'title' => 'Stock List',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'basis',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'filter_group',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'include_child',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'level',
        'type' => 'number',
      ),
      6 => 
      array (
        'name' => 'metal_type',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'no_weight',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'ornament_filter',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'sort_on_code',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'stock_filter',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'stock_view',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'value_mode',
        'type' => 'text',
      ),
    ),
  ),
  'stock-period-ledger' => 
  array (
    'title' => 'Group Ledger',
    'group' => 'Reports',
    'permission' => 'MDI_STOCK_PERIOD_LEDGER',
    'controller' => 'App\\Http\\Controllers\\StockPeriodLedgerController',
    'method' => 'index',
    'legacy_path' => '/stock/period-ledger?rpt_type=G',
    'query_defaults' => 
    array (
      'rpt_type' => 'G',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'clstk_only',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date_from',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date_to',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'gisemi',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'grp_code',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'metal_type',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'net_wgt_model',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'no_stk_touch_wgt',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'orn_type',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'q',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'rpt_type',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'show',
        'type' => 'boolean',
      ),
      13 => 
      array (
        'name' => 'show_ledger',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'sort_on_code',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'stk_type',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'subgrp_code',
        'type' => 'text',
      ),
      18 => 
      array (
        'name' => 'type1',
        'type' => 'text',
      ),
      19 => 
      array (
        'name' => 'type2',
        'type' => 'text',
      ),
    ),
  ),
  'stock-register' => 
  array (
    'title' => 'Stock Register',
    'group' => 'Reports',
    'permission' => 'MDI_STOCK_REGISTER',
    'controller' => 'App\\Http\\Controllers\\StockRegisterController',
    'method' => 'index',
    'legacy_path' => '/stock-register',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'include_cp',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'reptype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'subgrp',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'with_net',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'zerostock',
        'type' => 'text',
      ),
    ),
  ),
  'stock-register-summary' => 
  array (
    'title' => 'Stock Summary',
    'group' => 'Reports',
    'permission' => 'MDI_STOCK_REGISTER',
    'controller' => 'App\\Http\\Controllers\\StockRegisterController',
    'method' => 'summaryIndex',
    'legacy_path' => '/stock-register-summary?module=item-reports-stock-register-summary&title=Stock%20Register%20Summary',
    'query_defaults' => 
    array (
      'module' => 'item-reports-stock-register-summary',
      'title' => 'Stock Register Summary',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'grpcode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'include_cp',
        'type' => 'boolean',
      ),
      4 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'reptype',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'subgrp',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'with_net',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'zerostock',
        'type' => 'text',
      ),
    ),
  ),
  'stone-trans-analysis' => 
  array (
    'title' => 'Stone Analysis',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemReportsController',
    'method' => 'stoneTransAnalysis',
    'legacy_path' => '/stone-trans-analysis?module=item-reports-stone-trans-analysis&title=Stone%20Trans%20Analysis',
    'query_defaults' => 
    array (
      'module' => 'item-reports-stone-trans-analysis',
      'title' => 'Stone Trans Analysis',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'pend',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'suppliers-duedate-report' => 
  array (
    'title' => 'Due Date Report',
    'group' => 'Reports',
    'permission' => 'MDI_SUPPLIER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SupplierReportsController',
    'method' => 'duedateIndex',
    'legacy_path' => '/suppliers/duedate-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'suppliers-list' => 
  array (
    'title' => 'Supplier List',
    'group' => 'Reports',
    'permission' => 'MDI_SUPPLIER_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\SupplierReportsController',
    'method' => 'supplierListIndex',
    'legacy_path' => '/suppliers/list',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'filter',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'grp',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'name',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'range_filter',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'route',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'tax-purchase-book' => 
  array (
    'title' => 'Purchase Tax Report',
    'group' => 'Reports',
    'permission' => 'MDI_TAX_PURCHASE_BOOK',
    'controller' => 'App\\Http\\Controllers\\TaxPurchaseBookController',
    'method' => 'index',
    'legacy_path' => '/tax-purchase-book',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'billtype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'digits',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'og_codes',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'og_prefix',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'og_types',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'os_codes',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'os_prefix',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'os_types',
        'type' => 'text',
      ),
      10 => 
      array (
        'name' => 'purchase_type',
        'type' => 'text',
      ),
      11 => 
      array (
        'name' => 'registered_purchase',
        'type' => 'text',
      ),
      12 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      13 => 
      array (
        'name' => 'series',
        'type' => 'text',
      ),
      14 => 
      array (
        'name' => 'start_no',
        'type' => 'text',
      ),
      15 => 
      array (
        'name' => 'unregistered_b2b',
        'type' => 'text',
      ),
      16 => 
      array (
        'name' => 'unregistered_purchase',
        'type' => 'text',
      ),
      17 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'tds-report' => 
  array (
    'title' => 'TDS Report',
    'group' => 'Reports',
    'permission' => 'MDI_JEWELLERY_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\TdsReportController',
    'method' => 'index',
    'legacy_path' => '/tds-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'ctype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'term-summary' => 
  array (
    'title' => 'Term Report',
    'group' => 'Reports',
    'permission' => 'MDI_STAFF_ANALYTICS',
    'controller' => 'App\\Http\\Controllers\\TermSummaryController',
    'method' => 'index',
    'legacy_path' => '/term-summary',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date_from',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date_to',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'gilevel',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'trans-ra-report' => 
  array (
    'title' => 'Transaction Analysis',
    'group' => 'Reports',
    'permission' => 'MDI_INVENTORY_REPORTS',
    'controller' => 'App\\Http\\Controllers\\ItemReportsController',
    'method' => 'transRa',
    'legacy_path' => '/trans-ra-report?module=item-reports-trans-ra-report&title=Trans%20RA%20Report',
    'query_defaults' => 
    array (
      'module' => 'item-reports-trans-ra-report',
      'title' => 'Trans RA Report',
    ),
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      1 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      2 => 
      array (
        'name' => 'icode',
        'type' => 'text',
      ),
      3 => 
      array (
        'name' => 'itype',
        'type' => 'text',
      ),
      4 => 
      array (
        'name' => 'module',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'pend',
        'type' => 'text',
      ),
      6 => 
      array (
        'name' => 'search',
        'type' => 'text',
      ),
      7 => 
      array (
        'name' => 'stktype',
        'type' => 'text',
      ),
      8 => 
      array (
        'name' => 'title',
        'type' => 'text',
      ),
      9 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
  'va-check-report' => 
  array (
    'title' => 'VA Report',
    'group' => 'Reports',
    'permission' => 'MDI_VA_CHECK_REPORT',
    'controller' => 'App\\Http\\Controllers\\VACheckReportController',
    'method' => 'index',
    'legacy_path' => '/va-check-report',
    'query_defaults' => 
    [],
    'filters' => 
    array (
      0 => 
      array (
        'name' => 'btype',
        'type' => 'text',
      ),
      1 => 
      array (
        'name' => 'btypeon',
        'type' => 'text',
      ),
      2 => 
      array (
        'name' => 'date1',
        'type' => 'date',
      ),
      3 => 
      array (
        'name' => 'date2',
        'type' => 'date',
      ),
      4 => 
      array (
        'name' => 'rlevel',
        'type' => 'text',
      ),
      5 => 
      array (
        'name' => 'user_code',
        'type' => 'text',
      ),
    ),
  ),
);
