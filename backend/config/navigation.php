<?php

/*
|--------------------------------------------------------------------------
| Application navigation
|--------------------------------------------------------------------------
|
| Generated from the legacy dashboard's own definitions so the React sidebar is
| identical to the one users know today:
|
|   • structure + labels + icons + keyboard shortcuts
|       ← `menuSpec` in resources/views/native/dashboard.blade.php
|   • target path for each item
|       ← `moduleConfigMap` in the same file
|   • permission code for each item
|       ← App\Enums\Permission::matchPermissionForRequest() applied to that path,
|         so the menu and the API guard can never disagree
|
| Items with `path => null` exist on the legacy menu but have no target registered in
| `moduleConfigMap`; they are placeholders in the original application. They are kept
| here (rather than dropped) so nothing disappears silently — the API marks them
| unavailable and the React sidebar renders them disabled.
|
| Regenerate with: php tools/generate-navigation.php  (from the repository root)
*/

return array (
    0 => 
    array (
      'label' => 'File',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'Printer Setup',
          'id' => 'printer-setup',
          'icon' => 'fa-print',
        ),
        1 => 
        array (
          'label' => 'Exit',
          'icon' => 'fa-right-from-bracket',
        ),
      ),
    ),
    1 => 
    array (
      'label' => 'Registration',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'System Settings',
          'icon' => 'fa-gear',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Update',
              'icon' => 'fa-rotate',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'Rate',
                  'id' => 'rate-update',
                  'icon' => 'fa-coins',
                  'path' => '/rate/update',
                  'permission' => 'MDI_RATE_UPDATE',
                ),
                1 => 
                array (
                  'label' => 'Application',
                  'id' => 'application-settings',
                  'icon' => 'fa-sliders',
                  'path' => '/application-settings',
                  'permission' => 'MDI_APPLICATION_SETTINGS',
                ),
              ),
            ),
            1 => 
            array (
              'label' => 'Country, Currency & Religion',
              'id' => 'country-currency',
              'icon' => 'fa-globe',
              'path' => '/country-currency',
              'permission' => 'MDI_APPLICATION_SETTINGS',
            ),
          ),
        ),
        1 => 
        array (
          'label' => 'Item Master',
          'icon' => 'fa-box',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Item Add/Edit',
              'id' => 'item-add-edit',
              'icon' => 'fa-gem',
              'path' => '/item-master',
              'permission' => 'MDI_ITEM_MASTER',
            ),
            1 => 
            array (
              'label' => 'Item Types',
              'id' => 'item-types',
              'icon' => 'fa-tags',
            ),
            2 => 
            array (
              'label' => 'Display Categories',
              'id' => 'display-categories',
              'icon' => 'fa-table-cells-large',
            ),
            3 => 
            array (
              'label' => 'Other Items',
              'id' => 'other-items',
              'icon' => 'fa-boxes-stacked',
              'path' => '/other-items',
              'permission' => 'MDI_OTHER_ITEMS',
            ),
            4 => 
            array (
              'label' => 'Groups',
              'id' => 'groups',
              'icon' => 'fa-layer-group',
              'path' => '/groups',
              'permission' => 'MDI_GROUPS',
            ),
            5 => 
            array (
              'label' => 'Sub Groups',
              'id' => 'sub-groups',
              'icon' => 'fa-sitemap',
              'path' => '/sub-groups',
              'permission' => 'MDI_SUB_GROUPS',
            ),
            6 => 
            array (
              'label' => 'Purity Type',
              'id' => 'purity-type',
              'icon' => 'fa-star',
              'path' => '/purity-type',
              'permission' => 'MDI_PURITY_TYPE',
            ),
            7 => 
            array (
              'label' => 'Models',
              'id' => 'models',
              'icon' => 'fa-shapes',
              'path' => '/models?type=M',
              'permission' => 'MDI_MODEL_MASTER',
            ),
            8 => 
            array (
              'label' => 'Opening Stock Entry',
              'id' => 'opening-stock-entry',
              'icon' => 'fa-file-invoice',
              'path' => '/stock/opening-stock',
              'permission' => 'MDI_STOCK_OPENING_STOCK',
            ),
          ),
        ),
        2 => 
        array (
          'label' => 'Customer Master',
          'id' => 'customer',
          'icon' => 'fa-users',
          'shortcut' => 'Shift+Alt+C',
          'path' => '/customer?type=C',
          'permission' => 'MDI_CUSTOMER',
        ),
        3 => 
        array (
          'label' => 'Supplier Master',
          'id' => 'supplier',
          'icon' => 'fa-truck',
          'shortcut' => 'Shift+Alt+U',
          'path' => '/customer?type=S',
          'permission' => 'MDI_SUPPLIER_MASTER',
        ),
        4 => 
        array (
          'label' => 'Goldsmith Master',
          'id' => 'goldsmith-add',
          'icon' => 'fa-hammer',
          'path' => '/customer?type=G',
          'permission' => 'MDI_GOLDSMITH_MASTER',
        ),
        5 => 
        array (
          'label' => 'Refiner Master',
          'id' => 'refiner-add',
          'icon' => 'fa-fire',
          'path' => '/customer?type=R',
          'permission' => 'MDI_REFINER_MASTER',
        ),
        6 => 
        array (
          'label' => 'Jewellery Master',
          'id' => 'jewellery-add',
          'icon' => 'fa-ring',
          'path' => '/customer?type=J',
          'permission' => 'MDI_JEWELLERY_MASTER',
        ),
        7 => 
        array (
          'label' => 'Depositor Weight',
          'id' => 'depositors-wgt',
          'icon' => 'fa-weight-scale',
          'path' => '/customer?type=D',
          'permission' => 'MDI_DEPOSITOR_MASTER',
        ),
        8 => 
        array (
          'label' => 'Account Master',
          'icon' => 'fa-book',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Account',
              'id' => 'accounts-master-account',
              'icon' => 'fa-book-open',
              'shortcut' => 'Shift+Alt+A',
              'path' => '/accounts/master/account',
              'permission' => 'MDI_ACCOUNTS_MASTER',
            ),
            1 => 
            array (
              'label' => 'Position Settings',
              'id' => 'accounts-master-position-settings',
              'icon' => 'fa-sliders',
              'path' => '/accounts/master/positions',
              'permission' => 'MDI_ACCOUNTS_MASTER',
            ),
            2 => 
            array (
              'label' => 'Book Stock',
              'id' => 'accounts-master-book-stock',
              'icon' => 'fa-box',
              'path' => '/accounts/master/book-stock',
              'permission' => 'MDI_ACCOUNTS_MASTER',
            ),
            3 => 
            array (
              'label' => 'Op.Stock Value Set',
              'id' => 'accounts-master-op-stock-value-set',
              'icon' => 'fa-calculator',
              'path' => '/accounts/master/op-stock-value-set',
              'permission' => 'MDI_ACCOUNTS_MASTER',
            ),
          ),
        ),
        9 => 
        array (
          'label' => 'Staff Master',
          'id' => 'staff-adding',
          'icon' => 'fa-user-tie',
          'shortcut' => 'Shift+Alt+M',
          'path' => '/customer?type=F',
          'permission' => 'MDI_STAFF_MASTER',
        ),
        10 => 
        array (
          'label' => 'Salesman Master',
          'id' => 'sales-man',
          'icon' => 'fa-user-tag',
          'path' => '/accounts/master/sales-man',
          'permission' => 'MDI_SALESMAN_MASTER',
        ),
        11 => 
        array (
          'label' => 'Scheme Master',
          'id' => 'scheme-type-master',
          'icon' => 'fa-list-check',
          'path' => '/kuri-type-master',
          'permission' => 'MDI_KURI_TYPE_MASTER',
        ),
        12 => 
        array (
          'label' => 'Invoice Settings',
          'id' => 'bill-prefix',
          'icon' => 'fa-hashtag',
          'path' => '/bill-prefix',
          'permission' => 'MDI_BILL_PREFIX',
        ),
        13 => 
        array (
          'label' => 'State Master',
          'id' => 'states-adding',
          'icon' => 'fa-map',
          'path' => '/states-adding',
          'permission' => 'MDI_STATES_ADDING',
        ),
        14 => 
        array (
          'label' => 'Loyalty Program',
          'id' => 'point-card',
          'icon' => 'fa-credit-card',
          'path' => '/point-card',
          'permission' => 'MDI_POINT_CARD',
        ),
        15 => 
        array (
          'label' => 'User Management',
          'icon' => 'fa-user-shield',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Change Password',
              'id' => 'change-password',
              'icon' => 'fa-key',
              'path' => '{{ url("/admin/users/" . $userCode . "/edit") }}',
            ),
            1 => 
            array (
              'label' => 'Provide Access',
              'id' => 'provide-access',
              'icon' => 'fa-lock',
              'path' => '/user-access',
              'permission' => 'MDI_USER_ACCESS',
            ),
            2 => 
            array (
              'label' => 'Users History',
              'id' => 'users-history',
              'icon' => 'fa-clock-rotate-left',
              'path' => '{{ url("/admin/users/" . $userCode . "/history") }}',
            ),
          ),
        ),
        16 => 
        array (
          'label' => 'Branch Management',
          'icon' => 'fa-building',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Branch Master',
              'id' => 'branch-master',
              'icon' => 'fa-building',
              'path' => '/branch-master',
              'permission' => 'MDI_BRANCH_MANAGEMENT',
            ),
            1 => 
            array (
              'label' => 'Inter-Branch Transfer',
              'id' => 'branch-transfer',
              'icon' => 'fa-truck',
              'path' => '/branch-transfer',
              'permission' => 'MDI_BRANCH_MANAGEMENT',
            ),
          ),
        ),
        17 => 
        array (
          'label' => 'Product Catalogue',
          'icon' => 'fa-images',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Image Manager',
              'id' => 'catalogue',
              'icon' => 'fa-images',
              'path' => '/catalogue',
              'permission' => 'MDI_CATALOGUE',
            ),
            1 => 
            array (
              'label' => 'Product Gallery',
              'id' => 'catalogue/gallery',
              'icon' => 'fa-photo-film',
              'path' => '/catalogue/gallery',
              'permission' => 'MDI_CATALOGUE',
            ),
          ),
        ),
      ),
    ),
    2 => 
    array (
      'label' => 'Transactions',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'Accounts Transactions',
          'icon' => 'fa-file-invoice-dollar',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Account Restart',
              'id' => 'accounts-restart-date',
              'icon' => 'fa-calendar-plus',
              'path' => '/accounts/restart-date',
              'permission' => 'MDI_ACCOUNTS_RESTART_DATE',
            ),
            1 => 
            array (
              'label' => 'Amount/Weight Transfer',
              'id' => 'accounts-amt-wgt-transfer-entry',
              'icon' => 'fa-right-left',
              'path' => '/accounts/amt-wgt-transfer-entry',
              'permission' => 'MDI_ACCOUNTS_AMT_WGT_TRANSFER',
            ),
            2 => 
            array (
              'label' => 'Cash Denomination',
              'id' => 'accounts-denomination-entry',
              'icon' => 'fa-money-bill',
              'path' => '/accounts/denomination-entry',
              'permission' => 'MDI_ACCOUNTS_DENOMINATION_ENTRY',
            ),
            3 => 
            array (
              'label' => 'Cheque Processing',
              'id' => 'accounts-cheque-clearance',
              'icon' => 'fa-money-check',
              'path' => '/accounts/pdc-collection?module=cheque-clearance',
              'permission' => 'MDI_ACCOUNTS_PDC_COLLECTION',
            ),
            4 => 
            array (
              'label' => 'Customer Receipt',
              'id' => 'accounts-customer-billwise-rcpt',
              'icon' => 'fa-file-invoice',
              'shortcut' => 'Shift+Alt+2',
              'path' => '/accounts/customer-billwise-rcpt',
              'permission' => 'MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT',
            ),
            5 => 
            array (
              'label' => 'Daily Entry',
              'id' => 'accounts-daily-statement-entry',
              'icon' => 'fa-calendar-day',
              'shortcut' => 'Ctrl+Alt+F2',
              'path' => '/accounts/daily-statement',
              'permission' => 'MDI_ACCOUNTS_DAILY_STATEMENT',
            ),
            6 => 
            array (
              'label' => 'Discount Entry',
              'id' => 'accounts-discount-allocation',
              'icon' => 'fa-percent',
              'shortcut' => 'Shift+Alt+D',
              'path' => '/accounts/pdc-collection?module=discount-allocation',
              'permission' => 'MDI_ACCOUNTS_PDC_COLLECTION',
            ),
            7 => 
            array (
              'label' => 'Adjustments',
              'id' => 'accounts-debit-credit-note',
              'icon' => 'fa-note-sticky',
              'path' => '/accounts/debit-credit-note',
              'permission' => 'MDI_ACCOUNTS_DEBIT_CREDIT_NOTE',
            ),
            8 => 
            array (
              'label' => 'Due Date Update',
              'id' => 'accounts-change-duedate',
              'icon' => 'fa-calendar-check',
              'path' => '/accounts/change-duedate',
              'permission' => 'MDI_ACCOUNTS_CHANGE_DUEDATE',
            ),
            9 => 
            array (
              'label' => 'Expense Entry',
              'id' => 'accounts-expense-voucher-entry',
              'icon' => 'fa-receipt',
              'path' => '/accounts/expense-voucher-entry',
              'permission' => 'MDI_ACCOUNTS_EXPENSE_VOUCHER_ENTRY',
            ),
            10 => 
            array (
              'label' => 'Group Allocation',
              'id' => 'accounts-group-amt-allocation',
              'icon' => 'fa-object-group',
              'path' => '/accounts/group-amt-allocation',
              'permission' => 'MDI_ACCOUNTS_GROUP_AMT_ALLOCATION',
            ),
            11 => 
            array (
              'label' => 'Journal Entry',
              'id' => 'accounts-journal',
              'icon' => 'fa-book',
              'shortcut' => 'Shift+Alt+J',
              'path' => '/accounts/journal',
              'permission' => 'MDI_ACCOUNTS_JOURNAL',
            ),
            12 => 
            array (
              'label' => 'Multi Bill To One Account',
              'id' => 'accounts-party-code-merge',
              'icon' => 'fa-code-branch',
              'path' => '/accounts/party-code-merge',
              'permission' => 'MDI_ACCOUNTS_PARTY_CODE_MERGE',
            ),
            13 => 
            array (
              'label' => 'Make Payment',
              'id' => 'accounts-payment',
              'icon' => 'fa-money-check-dollar',
              'shortcut' => 'Shift+Alt+3',
              'path' => '/accounts/payment',
              'permission' => 'MDI_ACCOUNTS_PAYMENT',
            ),
            14 => 
            array (
              'label' => 'Edit Payment',
              'id' => 'accounts-payment-edit',
              'icon' => 'fa-pen-to-square',
              'path' => '/accounts/edit-entry?type=payment&mode=edit',
              'permission' => 'MDI_ACCOUNTS_EDIT_ENTRY',
            ),
            15 => 
            array (
              'label' => 'Reprint Payment',
              'id' => 'accounts-payment-reprint',
              'icon' => 'fa-print',
              'path' => '/accounts/edit-entry?type=payment&mode=reprint',
              'permission' => 'MDI_ACCOUNTS_EDIT_ENTRY',
            ),
            16 => 
            array (
              'label' => 'Payment Approval',
              'id' => 'accounts-payment-confirmation',
              'icon' => 'fa-circle-check',
              'path' => '/accounts/payment-confirmation',
              'permission' => 'MDI_ACCOUNTS_PAYMENT_CONFIRMATION',
            ),
            17 => 
            array (
              'label' => 'Rate Adjustment',
              'id' => 'accounts-rate-diff-adjustment',
              'icon' => 'fa-scale-balanced',
              'path' => '/accounts/rate-diff-adjustment',
              'permission' => 'MDI_ACCOUNTS_RATE_DIFF_ADJUSTMENT',
            ),
            18 => 
            array (
              'label' => 'Receive Payment',
              'id' => 'accounts-receipt',
              'icon' => 'fa-money-bill-wave',
              'shortcut' => 'Shift+Alt+1',
              'path' => '/accounts/receipt',
              'permission' => 'MDI_ACCOUNTS_RECEIPT',
            ),
            19 => 
            array (
              'label' => 'Edit Receipt',
              'id' => 'accounts-receipt-edit',
              'icon' => 'fa-pen-to-square',
              'path' => '/accounts/edit-entry?type=receipt&mode=edit',
              'permission' => 'MDI_ACCOUNTS_EDIT_ENTRY',
            ),
            20 => 
            array (
              'label' => 'Reprint Receipt',
              'id' => 'accounts-receipt-reprint',
              'icon' => 'fa-print',
              'path' => '/accounts/edit-entry?type=receipt&mode=reprint',
              'permission' => 'MDI_ACCOUNTS_EDIT_ENTRY',
            ),
            21 => 
            array (
              'label' => 'Supplier Payment',
              'id' => 'accounts-supplier-billwise-payment',
              'icon' => 'fa-file-invoice-dollar',
              'path' => '/accounts/supplier-billwise-payment',
              'permission' => 'MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT',
            ),
            22 => 
            array (
              'label' => 'Suspense Entry',
              'id' => 'accounts-suspense-entry',
              'icon' => 'fa-circle-question',
              'shortcut' => 'Ctrl+Shift+S',
              'path' => '/accounts/suspense-entry',
              'permission' => 'MDI_ACCOUNTS_SUSPENSE_ENTRY',
            ),
            23 => 
            array (
              'label' => 'Edit Transactions',
              'id' => 'accounts-edit-rcpt-pmnt-entry',
              'icon' => 'fa-pen',
              'path' => '/accounts/edit-entry',
              'permission' => 'MDI_ACCOUNTS_EDIT_ENTRY',
            ),
          ),
        ),
        1 => 
        array (
          'label' => 'Barcode Management',
          'icon' => 'fa-barcode',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Single Barcode',
              'id' => 'barcode-single-entry',
              'icon' => 'fa-barcode',
              'shortcut' => 'Shift+Alt+B',
              'path' => '/barcode-single-entry',
              'permission' => 'MDI_BARCODE_SINGLE_ENTRY',
            ),
            1 => 
            array (
              'label' => 'Stock Check',
              'id' => 'stock-verification',
              'icon' => 'fa-clipboard-check',
              'path' => '/stock-verification',
              'permission' => 'MDI_STOCK_VERIFICATION',
            ),
          ),
        ),
        2 => 
        array (
          'label' => 'Customer Greetings',
          'id' => 'crm-greetings-campaigns',
          'icon' => 'fa-bullhorn',
          'path' => '/customer-campaign',
          'permission' => 'MDI_CUSTOMER_CAMPAIGN',
        ),
        3 => 
        array (
          'label' => 'Customer Weight Deposit',
          'icon' => 'fa-scale-balanced',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Deposit Entry',
              'id' => 'party-wgt-deposit-bill',
              'icon' => 'fa-right-left',
              'path' => '/goldsmith-transactions?module=party-wgt-deposit-bill&title=Party%20Wgt%20Deposit%20Bill%20-%20Transaction&type=C&mode=transaction',
              'permission' => 'MDI_PARTY_WGT_DEPOSIT',
            ),
            1 => 
            array (
              'label' => 'Edit Deposit',
              'id' => 'party-wgt-deposit-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/goldsmith-transactions-picker/edit?module=party-wgt-deposit-bill-edit&title=Party%20Wgt%20Deposit%20Bill%20-%20Edit&type=C',
              'permission' => 'MDI_PARTY_WGT_DEPOSIT',
            ),
            2 => 
            array (
              'label' => 'Cancel Deposit',
              'id' => 'party-wgt-deposit-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/goldsmith-transactions-picker/cancel?module=party-wgt-deposit-bill-cancel&title=Party%20Wgt%20Deposit%20Bill%20-%20Cancel&type=C',
              'permission' => 'MDI_PARTY_WGT_DEPOSIT',
            ),
            3 => 
            array (
              'label' => 'Interest Calculation',
              'id' => 'party-wgt-deposit-bill-interest-posting',
              'icon' => 'fa-percent',
              'path' => '/goldsmith-transactions?module=party-wgt-deposit-bill-interest-posting&title=Party%20Wgt%20Deposit%20Bill%20-%20Interest%20Posting&type=C&mode=interest-posting',
              'permission' => 'MDI_PARTY_WGT_DEPOSIT',
            ),
            4 => 
            array (
              'label' => 'Print Deposit',
              'id' => 'party-wgt-deposit-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/goldsmith-transactions-picker/reprint?module=party-wgt-deposit-bill-reprint&title=Party%20Wgt%20Deposit%20Bill%20-%20Reprint&type=C',
              'permission' => 'MDI_PARTY_WGT_DEPOSIT',
            ),
          ),
        ),
        4 => 
        array (
          'label' => 'Diamond & Stone Entry',
          'icon' => 'fa-gem',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'New Purchase',
              'icon' => 'fa-cart-plus',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'New',
                  'id' => 'diamonds-pres-stone-purchase-new',
                  'icon' => 'fa-file-circle-plus',
                  'path' => '/diamond-purchase/bill',
                  'permission' => 'MDI_DIAMOND_PURCHASE_BILL',
                ),
                1 => 
                array (
                  'label' => 'Edit',
                  'id' => 'diamonds-pres-stone-purchase-edit',
                  'icon' => 'fa-pen',
                  'path' => '/diamond-purchase/picker/edit?title=Diamond%20Purchase%20-%20Edit',
                  'permission' => 'MDI_DIAMOND_PURCHASE_BILL',
                ),
                2 => 
                array (
                  'label' => 'Cancel',
                  'id' => 'diamonds-pres-stone-purchase-cancel',
                  'icon' => 'fa-ban',
                  'path' => '/diamond-purchase/picker/cancel?title=Diamond%20Purchase%20-%20Cancel',
                  'permission' => 'MDI_DIAMOND_PURCHASE_BILL',
                ),
                3 => 
                array (
                  'label' => 'Print',
                  'id' => 'diamonds-pres-stone-purchase-reprint',
                  'icon' => 'fa-print',
                  'path' => '/diamond-purchase/picker/reprint?title=Diamond%20Purchase%20-%20Reprint',
                  'permission' => 'MDI_DIAMOND_PURCHASE_BILL',
                ),
              ),
            ),
            1 => 
            array (
              'label' => 'Return Entry',
              'icon' => 'fa-rotate-left',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'New',
                  'id' => 'diamonds-pres-stone-purchase-return-new',
                  'icon' => 'fa-file-circle-plus',
                  'path' => '/diamond-purchase-return/bill',
                  'permission' => 'MDI_DIAMOND_PURCHASE_RETURN',
                ),
                1 => 
                array (
                  'label' => 'Edit',
                  'id' => 'diamonds-pres-stone-purchase-return-edit',
                  'icon' => 'fa-pen',
                  'path' => '/diamond-purchase-return/picker/edit?title=Diamond%20Purchase%20Return%20-%20Edit',
                  'permission' => 'MDI_DIAMOND_PURCHASE_RETURN',
                ),
                2 => 
                array (
                  'label' => 'Cancel',
                  'id' => 'diamonds-pres-stone-purchase-return-cancel',
                  'icon' => 'fa-ban',
                  'path' => '/diamond-purchase-return/picker/cancel?title=Diamond%20Purchase%20Return%20-%20Cancel',
                  'permission' => 'MDI_DIAMOND_PURCHASE_RETURN',
                ),
                3 => 
                array (
                  'label' => 'Print',
                  'id' => 'diamonds-pres-stone-purchase-return-reprint',
                  'icon' => 'fa-print',
                  'path' => '/diamond-purchase-return/picker/reprint?title=Diamond%20Purchase%20Return%20-%20Reprint',
                  'permission' => 'MDI_DIAMOND_PURCHASE_RETURN',
                ),
              ),
            ),
          ),
        ),
        5 => 
        array (
          'label' => 'Goldsmith Work',
          'icon' => 'fa-hammer',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Cancel Work',
              'id' => 'goldsmith-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/goldsmith-transactions-picker/cancel?module=goldsmith-bill-cancel&title=Goldsmith%20Bill%20-%20Cancel&type=G',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            1 => 
            array (
              'label' => 'Create Work Note',
              'id' => 'goldsmith-bill-new-work-note',
              'icon' => 'fa-file-signature',
              'shortcut' => 'Shift+Alt+W',
              'path' => '/goldsmith-transactions?module=goldsmith-bill-new-work-note&title=Goldsmith%20Bill%20-%20New%20Work%20Note&type=G&mode=new-work-note',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            2 => 
            array (
              'label' => 'Edit Work',
              'id' => 'goldsmith-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/goldsmith-transactions-picker/edit?module=goldsmith-bill-edit&title=Goldsmith%20Bill%20-%20Edit&type=G',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            3 => 
            array (
              'label' => 'Print Work',
              'id' => 'goldsmith-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/goldsmith-transactions-picker/reprint?module=goldsmith-bill-reprint&title=Goldsmith%20Bill%20-%20Reprint&type=G',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            4 => 
            array (
              'label' => 'Work Entry',
              'id' => 'goldsmith-bill',
              'icon' => 'fa-right-left',
              'shortcut' => 'Shift+Alt+G',
              'path' => '/goldsmith-transactions?module=goldsmith-bill&title=Goldsmith%20Bill%20-%20Transaction&type=G&mode=transaction',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
          ),
        ),
        6 => 
        array (
          'label' => 'Jewellery Processing',
          'icon' => 'fa-ring',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Cancel Entry',
              'id' => 'jewellery-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/goldsmith-transactions-picker/cancel?module=jewellery-bill-cancel&title=Jewellery%20Bill%20-%20Cancel&type=J',
              'permission' => 'MDI_JEWELLERY_TRANSACTIONS',
            ),
            1 => 
            array (
              'label' => 'Edit Entry',
              'id' => 'jewellery-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/goldsmith-transactions-picker/edit?module=jewellery-bill-edit&title=Jewellery%20Bill%20-%20Edit&type=J',
              'permission' => 'MDI_JEWELLERY_TRANSACTIONS',
            ),
            2 => 
            array (
              'label' => 'Jewellery Entry',
              'id' => 'jewellery-bill',
              'icon' => 'fa-right-left',
              'shortcut' => 'Ctrl+J',
              'path' => '/goldsmith-transactions?module=jewellery-bill&title=Jewellery%20Bill%20-%20Transaction&type=J&mode=transaction',
              'permission' => 'MDI_JEWELLERY_TRANSACTIONS',
            ),
            3 => 
            array (
              'label' => 'Print Entry',
              'id' => 'jewellery-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/goldsmith-transactions-picker/reprint?module=jewellery-bill-reprint&title=Jewellery%20Bill%20-%20Reprint&type=J',
              'permission' => 'MDI_JEWELLERY_TRANSACTIONS',
            ),
          ),
        ),
        7 => 
        array (
          'label' => 'Order Management',
          'icon' => 'fa-clipboard-list',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Cancel Order',
              'id' => 'order-bill-cancel',
              'icon' => 'fa-ban',
              'shortcut' => 'Shift+Alt+X',
              'path' => '/order-cancel',
              'permission' => 'MDI_ORDER_CANCEL',
            ),
            1 => 
            array (
              'label' => 'Edit Order',
              'id' => 'order-bill-edit-order-entry',
              'icon' => 'fa-pen',
              'path' => '/order-bill/edit-picker',
              'permission' => 'MDI_ORDER_BILL',
            ),
            2 => 
            array (
              'label' => 'New Order',
              'id' => 'order-bill-new-order',
              'icon' => 'fa-file-circle-plus',
              'shortcut' => 'Shift+Alt+O',
              'path' => '/order-bill/bill',
              'permission' => 'MDI_ORDER_BILL',
            ),
            3 => 
            array (
              'label' => 'Reprint Order',
              'id' => 'order-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/order-reprint',
              'permission' => 'MDI_ORDER_REPRINT',
            ),
            4 => 
            array (
              'label' => 'Advance After',
              'id' => 'order-bill-advance-after',
              'icon' => 'fa-money-bill-wave',
              'path' => '/order-advance-after/bill',
              'permission' => 'MDI_ORDER_ADVANCE_AFTER',
            ),
            5 => 
            array (
              'label' => 'Convert to Sale',
              'id' => 'order-bill-order-sale',
              'icon' => 'fa-cart-plus',
              'shortcut' => 'Shift+Alt+V',
              'path' => '/order-sale/bill',
              'permission' => 'MDI_ORDER_SALE',
            ),
            6 => 
            array (
              'label' => 'Edit Sale',
              'id' => 'order-bill-edit-order-sale',
              'icon' => 'fa-pen-to-square',
              'path' => '/order-sale/edit',
              'permission' => 'MDI_ORDER_SALE',
            ),
            7 => 
            array (
              'label' => 'Fix Rate',
              'id' => 'order-bill-order-rate-fix',
              'icon' => 'fa-wrench',
              'path' => '/order-rate-fix',
              'permission' => 'MDI_ORDER_RATE_FIX',
            ),
            8 => 
            array (
              'label' => 'Order Control',
              'id' => 'order-bill-block-unblock',
              'icon' => 'fa-lock-open',
              'path' => '/order-block',
              'permission' => 'MDI_ORDER_BLOCK',
            ),
          ),
        ),
        8 => 
        array (
          'label' => 'Other Item Transactions',
          'icon' => 'fa-right-left',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Other Purchase',
              'icon' => 'fa-bag-shopping',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'New',
                  'id' => 'other-items-trans-purchase-new',
                  'icon' => 'fa-file-circle-plus',
                  'path' => '/other-item-trans?sp=P&mode=new',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
                1 => 
                array (
                  'label' => 'Edit',
                  'id' => 'other-items-trans-purchase-edit',
                  'icon' => 'fa-pen',
                  'path' => '/other-item-trans/picker?sp=P&mode=edit',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
                2 => 
                array (
                  'label' => 'Cancel',
                  'id' => 'other-items-trans-purchase-cancel',
                  'icon' => 'fa-ban',
                  'path' => '/other-item-trans/picker?sp=P&mode=cancel',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
                3 => 
                array (
                  'label' => 'Reprint',
                  'id' => 'other-items-trans-purchase-reprint',
                  'icon' => 'fa-print',
                  'path' => '/other-item-trans/picker?sp=P&mode=reprint',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
              ),
            ),
            1 => 
            array (
              'label' => 'Other Sales',
              'icon' => 'fa-cart-shopping',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'New',
                  'id' => 'other-items-trans-sales-new',
                  'icon' => 'fa-file-circle-plus',
                  'path' => '/other-item-trans?sp=S&mode=new',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
                1 => 
                array (
                  'label' => 'Edit',
                  'id' => 'other-items-trans-sales-edit',
                  'icon' => 'fa-pen',
                  'path' => '/other-item-trans/picker?sp=S&mode=edit',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
                2 => 
                array (
                  'label' => 'Cancel',
                  'id' => 'other-items-trans-sales-cancel',
                  'icon' => 'fa-ban',
                  'path' => '/other-item-trans/picker?sp=S&mode=cancel',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
                3 => 
                array (
                  'label' => 'Reprint',
                  'id' => 'other-items-trans-sales-reprint',
                  'icon' => 'fa-print',
                  'path' => '/other-item-trans/picker?sp=S&mode=reprint',
                  'permission' => 'MDI_OTHER_ITEM_TRANS',
                ),
              ),
            ),
          ),
        ),
        9 => 
        array (
          'label' => 'Purchase Invoice',
          'icon' => 'fa-bag-shopping',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'New Purchase',
              'id' => 'purchase-bill',
              'icon' => 'fa-file-invoice',
              'shortcut' => 'Shift+Alt+P',
              'path' => '/purchase-bill/bill',
              'permission' => 'MDI_PURCHASE_BILL',
            ),
            1 => 
            array (
              'label' => 'Edit Purchase',
              'id' => 'purchase-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/purchase-bill/picker/edit?module=purchase-bill-edit&title=Edit%20Purchase%20Bill',
              'permission' => 'MDI_PURCHASE_BILL',
            ),
            2 => 
            array (
              'label' => 'Print Purchase',
              'id' => 'purchase-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/purchase-bill/picker/reprint?module=purchase-bill-reprint&title=Purchase%20Reprint',
              'permission' => 'MDI_PURCHASE_BILL',
            ),
            3 => 
            array (
              'label' => 'Cancel Purchase',
              'id' => 'purchase-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/purchase-bill/picker/cancel?module=purchase-bill-cancel&title=Purchase%20Cancellation',
              'permission' => 'MDI_PURCHASE_BILL',
            ),
            4 => 
            array (
              'label' => 'Purchase Approval',
              'id' => 'purchase-bill-confirmation',
              'icon' => 'fa-circle-check',
              'shortcut' => 'Ctrl+F8',
              'path' => '/purchase-bill-confirmation',
              'permission' => 'MDI_PURCHASE_BILL_CONFIRMATION',
            ),
          ),
        ),
        10 => 
        array (
          'label' => 'Purchase Return',
          'icon' => 'fa-reply',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'New Return',
              'id' => 'purchase-return-bill',
              'icon' => 'fa-file-invoice',
              'shortcut' => 'Ctrl+F3',
              'path' => '/purchase-return/bill',
              'permission' => 'MDI_PURCHASE_RETURN',
            ),
            1 => 
            array (
              'label' => 'Edit Return',
              'id' => 'purchase-return-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/purchase-return/picker/edit?module=purchase-return-bill-edit&title=Edit%20Purchase%20Return',
              'permission' => 'MDI_PURCHASE_RETURN',
            ),
            2 => 
            array (
              'label' => 'Print Return',
              'id' => 'purchase-return-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/purchase-return/picker/reprint?module=purchase-return-bill-reprint&title=Purchase%20Return%20Reprint',
              'permission' => 'MDI_PURCHASE_RETURN',
            ),
            3 => 
            array (
              'label' => 'Cancel Return',
              'id' => 'purchase-return-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/purchase-return/picker/cancel?module=purchase-return-bill-cancel&title=Cancel%20Purchase%20Return',
              'permission' => 'MDI_PURCHASE_RETURN',
            ),
          ),
        ),
        11 => 
        array (
          'label' => 'Refinery Operations',
          'icon' => 'fa-fire',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Cancel Entry',
              'id' => 'refinery-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/refinery-bill/picker/cancel?title=Refinery%20Bill%20-%20Cancel',
              'permission' => 'MDI_REFINERY_BILL',
            ),
            1 => 
            array (
              'label' => 'Edit Entry',
              'id' => 'refinery-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/refinery-bill/picker/edit?title=Refinery%20Bill%20-%20Edit',
              'permission' => 'MDI_REFINERY_BILL',
            ),
            2 => 
            array (
              'label' => 'New Refinery Entry',
              'id' => 'refinery-bill-new-entry',
              'icon' => 'fa-file-circle-plus',
              'shortcut' => 'Shift+Alt+Y',
              'path' => '/refinery-bill/bill',
              'permission' => 'MDI_REFINERY_BILL',
            ),
            3 => 
            array (
              'label' => 'Refinery Return',
              'id' => 'refinery-bill-returns',
              'icon' => 'fa-rotate-left',
              'shortcut' => 'Ctrl+Shift+Y',
              'path' => '/refinery-return/bill',
              'permission' => 'MDI_REFINERY_BILL',
            ),
            4 => 
            array (
              'label' => 'Edit Return',
              'id' => 'refinery-bill-returns-edit',
              'icon' => 'fa-pen-to-square',
              'path' => '/refinery-return/edit',
              'permission' => 'MDI_REFINERY_BILL',
            ),
          ),
        ),
        12 => 
        array (
          'label' => 'Repair & Remake',
          'icon' => 'fa-recycle',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Receive from Customer',
              'icon' => 'fa-file-import',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'New',
                  'id' => 'repair-slip-receive-customer',
                  'icon' => 'fa-file-circle-plus',
                  'path' => '/remake-rcpt-memo-to-party/new?module=repair-slip-receive-customer&title=Repair%20Slip%20-%20Receive%20from%20Customer',
                  'permission' => 'MDI_REPAIR_RECEIPT_MEMO_PARTY',
                ),
                1 => 
                array (
                  'label' => 'Edit',
                  'id' => 'repair-slip-receive-customer-edit',
                  'icon' => 'fa-pen',
                  'path' => '/remake-rcpt-memo-to-party/edit?module=repair-slip-receive-customer-edit&title=Repair%20Slip%20-%20Receive%20from%20Customer%20Edit',
                  'permission' => 'MDI_REPAIR_RECEIPT_MEMO_PARTY',
                ),
                2 => 
                array (
                  'label' => 'Cancel',
                  'id' => 'repair-slip-receive-customer-cancel',
                  'icon' => 'fa-ban',
                  'path' => '/remake-rcpt-memo-to-party/cancel?module=repair-slip-receive-customer-cancel&title=Repair%20Slip%20-%20Receive%20from%20Customer%20Cancel',
                  'permission' => 'MDI_REPAIR_RECEIPT_MEMO_PARTY',
                ),
                3 => 
                array (
                  'label' => 'Reprint',
                  'id' => 'repair-slip-receive-customer-reprint',
                  'icon' => 'fa-print',
                  'path' => '/remake-rcpt-memo-to-party/reprint?module=repair-slip-receive-customer-reprint&title=Repair%20Slip%20-%20Receive%20from%20Customer%20Reprint',
                  'permission' => 'MDI_REPAIR_RECEIPT_MEMO_PARTY',
                ),
              ),
            ),
            1 => 
            array (
              'label' => 'Return to Customer',
              'icon' => 'fa-file-export',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'New',
                  'id' => 'repair-slip-return-customer',
                  'icon' => 'fa-file-circle-plus',
                  'path' => '/goldsmith-transactions?module=repair-slip-return-customer&title=Repair%20Slip%20-%20Return%20to%20Customer&type=R&mode=new',
                  'permission' => 'MDI_REPAIR_SMITH_MEMO',
                ),
                1 => 
                array (
                  'label' => 'Edit',
                  'id' => 'repair-slip-return-customer-edit',
                  'icon' => 'fa-pen',
                  'path' => '/goldsmith-transactions-picker/edit?module=repair-slip-return-customer-edit&title=Repair%20Slip%20-%20Return%20to%20Customer%20Edit&type=R',
                  'permission' => 'MDI_REPAIR_SMITH_MEMO',
                ),
                2 => 
                array (
                  'label' => 'Cancel',
                  'id' => 'repair-slip-return-customer-cancel',
                  'icon' => 'fa-ban',
                  'path' => '/goldsmith-transactions-picker/cancel?module=repair-slip-return-customer-cancel&title=Repair%20Slip%20-%20Return%20to%20Customer%20Cancel&type=R',
                  'permission' => 'MDI_REPAIR_SMITH_MEMO',
                ),
                3 => 
                array (
                  'label' => 'Reprint',
                  'id' => 'repair-slip-return-customer-reprint',
                  'icon' => 'fa-print',
                  'path' => '/goldsmith-transactions-picker/reprint?module=repair-slip-return-customer-reprint&title=Repair%20Slip%20-%20Return%20to%20Customer%20Reprint&type=R',
                  'permission' => 'MDI_REPAIR_SMITH_MEMO',
                ),
              ),
            ),
          ),
        ),
        13 => 
        array (
          'label' => 'Sales Invoice',
          'icon' => 'fa-cart-shopping',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'New Invoice',
              'id' => 'sales-bill',
              'icon' => 'fa-file-invoice',
              'shortcut' => 'Shift+Alt+S',
              'path' => '/sales-bill/bill',
              'permission' => 'MDI_SALES_BILL_NEW',
            ),
            1 => 
            array (
              'label' => 'Edit Invoice',
              'id' => 'sales-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/sales-bill/edit-picker?module=sales-bill-edit&title=Sales%20Edit',
              'permission' => 'MDI_SALES_BILL_EDIT',
            ),
            2 => 
            array (
              'label' => 'Quotation',
              'id' => 'sales-bill-quotation',
              'icon' => 'fa-file-lines',
              'path' => '/sales-bill/bill?qtn=1',
              'permission' => 'MDI_SALES_QUOTATION',
            ),
            3 => 
            array (
              'label' => 'Quotation Edit',
              'id' => 'sales-bill-quotation-edit',
              'icon' => 'fa-pen-to-square',
              'path' => '/sales-bill/edit-picker?module=sales-bill-quotation-edit&title=Quotation%20Edit&qtn=1',
              'permission' => 'MDI_SALES_QUOTATION_EDIT',
            ),
            4 => 
            array (
              'label' => 'Quotation Cancel',
              'id' => 'sales-bill-quotation-cancel',
              'icon' => 'fa-trash-can',
              'path' => '/sales-bill/cancel-picker?module=sales-bill-quotation-cancel&title=Quotation%20Cancellation&qtn=1',
              'permission' => 'MDI_SALES_QUOTATION_CANCEL',
            ),
            5 => 
            array (
              'label' => 'Print Invoice',
              'id' => 'sales-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/sales-bill/reprint-picker?module=sales-bill-reprint&title=Sales%20Reprint',
              'permission' => 'MDI_SALES_BILL_PRINT',
            ),
            6 => 
            array (
              'label' => 'Edit Order Sale',
              'id' => 'order-bill-edit-order-sale',
              'icon' => 'fa-pen-to-square',
              'path' => '/order-sale/edit',
              'permission' => 'MDI_ORDER_SALE',
            ),
            7 => 
            array (
              'label' => 'Reprint Order Sale',
              'id' => 'order-bill-reprint-order-sale',
              'icon' => 'fa-print',
              'path' => '/order-reprint?mode=order-sale&title=Order%20Sale%20Reprint',
              'permission' => 'MDI_ORDER_REPRINT',
            ),
            8 => 
            array (
              'label' => 'Cancel Invoice',
              'id' => 'sales-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/sales-bill/cancel-picker?module=sales-bill-cancel&title=Sales%20Cancellation',
              'permission' => 'MDI_SALES_BILL_CANCEL',
            ),
            9 => 
            array (
              'label' => 'Invoice Approval',
              'id' => 'sales-bill-confirmation',
              'icon' => 'fa-circle-check',
              'shortcut' => 'Alt+F8',
              'path' => '/sales-bill-confirmation',
              'permission' => 'MDI_SALES_BILL_CONFIRMATION',
            ),
            10 => 
            array (
              'label' => 'E-Invoice Register',
              'id' => 'einvoice-register',
              'icon' => 'fa-file-circle-check',
              'path' => '/e-invoice-register',
              'permission' => 'MDI_EINVOICE_REGISTER',
            ),
          ),
        ),
        14 => 
        array (
          'label' => 'Sales Return',
          'icon' => 'fa-rotate-left',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'New Return',
              'id' => 'sales-return-bill',
              'icon' => 'fa-file-invoice',
              'shortcut' => 'Ctrl+F2',
              'path' => '/sales-return/bill',
              'permission' => 'MDI_SALES_RETURN',
            ),
            1 => 
            array (
              'label' => 'Edit Return',
              'id' => 'sales-return-bill-edit',
              'icon' => 'fa-pen',
              'path' => '/sales-return/picker/edit?title=Sales%20Return%20-%20Edit',
              'permission' => 'MDI_SALES_RETURN',
            ),
            2 => 
            array (
              'label' => 'Print Return',
              'id' => 'sales-return-bill-reprint',
              'icon' => 'fa-print',
              'path' => '/sales-return/picker/reprint?title=Sales%20Return%20-%20Reprint',
              'permission' => 'MDI_SALES_RETURN',
            ),
            3 => 
            array (
              'label' => 'Cancel Return',
              'id' => 'sales-return-bill-cancel',
              'icon' => 'fa-ban',
              'path' => '/sales-return/picker/cancel?title=Sales%20Return%20-%20Cancel',
              'permission' => 'MDI_SALES_RETURN',
            ),
          ),
        ),
        15 => 
        array (
          'label' => 'Staff Management',
          'icon' => 'fa-user-tie',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Staff Master',
              'id' => 'staff-adding',
              'icon' => 'fa-user-plus',
              'path' => '/customer?type=F',
              'permission' => 'MDI_STAFF_MASTER',
            ),
            1 => 
            array (
              'label' => 'Attendance Log',
              'id' => 'staff-log-update',
              'icon' => 'fa-clipboard-check',
              'path' => '/staff-log-update',
              'permission' => 'MDI_STAFF_LOG_UPDATE',
            ),
            2 => 
            array (
              'label' => 'Leave Management',
              'id' => 'staff-leave-entry',
              'icon' => 'fa-calendar-minus',
              'path' => '/staff-leave-entry',
              'permission' => 'MDI_STAFF_LEAVE_ENTRY',
            ),
            3 => 
            array (
              'label' => 'Staff Entry',
              'id' => 'staff-transaction',
              'icon' => 'fa-right-left',
              'path' => '/staff-transaction',
              'permission' => 'MDI_STAFF_TRANSACTION',
            ),
            4 => 
            array (
              'label' => 'Weight Handling',
              'id' => 'staff-wgt-transaction',
              'icon' => 'fa-weight-scale',
              'path' => '/staff-wgt-transaction',
              'permission' => 'MDI_STAFF_WGT_TRANSACTION',
            ),
            5 => 
            array (
              'label' => 'Staff Payroll',
              'id' => 'staff-payroll',
              'icon' => 'fa-money-check-dollar',
              'path' => '/staff-payroll',
              'permission' => 'MDI_STAFF_PAYROLL',
            ),
            6 => 
            array (
              'label' => 'HR & Recruitment',
              'icon' => 'fa-address-card',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'Candidate Register',
                  'id' => 'hr-candidates',
                  'icon' => 'fa-users',
                ),
                1 => 
                array (
                  'label' => 'Offer Letter',
                  'id' => 'hr-offer-letter',
                  'icon' => 'fa-envelope-open-text',
                ),
                2 => 
                array (
                  'label' => 'Appointment Letter',
                  'id' => 'hr-appointment-letter',
                  'icon' => 'fa-file-signature',
                ),
                3 => 
                array (
                  'label' => 'Resignation Letter',
                  'id' => 'hr-resignation-letter',
                  'icon' => 'fa-person-walking-arrow-right',
                ),
                4 => 
                array (
                  'label' => 'Relieving Letter',
                  'id' => 'hr-relieving-letter',
                  'icon' => 'fa-file-circle-check',
                ),
                5 => 
                array (
                  'label' => 'Experience Letter',
                  'id' => 'hr-experience-letter',
                  'icon' => 'fa-certificate',
                ),
              ),
            ),
            7 => 
            array (
              'label' => 'Staff Reports',
              'id' => 'staff-reports',
              'icon' => 'fa-chart-column',
              'path' => '/staff-reports',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
          ),
        ),
        16 => 
        array (
          'label' => 'Stock Management',
          'icon' => 'fa-arrows-rotate',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Barcode Transfer',
              'id' => 'item-stock-adjustment-stock-transfer-barcode',
              'icon' => 'fa-barcode',
              'shortcut' => 'Ctrl+Alt+A',
              'path' => '/item-stock-adjustment?module=item-stock-adjustment-stock-transfer-barcode&title=Stock%20Transfer%20(Barcode)&barcode=1',
              'permission' => 'MDI_ITEM_STOCK_ADJUSTMENT',
            ),
            1 => 
            array (
              'label' => 'Cancel Adjustment',
              'id' => 'item-stock-adjustment-cancel',
              'icon' => 'fa-ban',
              'path' => '/item-stock-adjustment-edit-cancel?module=item-stock-adjustment-cancel&title=Adjustment%20Cancel',
              'permission' => 'MDI_ITEM_STOCK_ADJUSTMENT',
            ),
            2 => 
            array (
              'label' => 'Edit Adjustment',
              'id' => 'item-stock-adjustment-edit',
              'icon' => 'fa-pen-to-square',
              'path' => '/item-stock-adjustment-edit-cancel?module=item-stock-adjustment-edit&title=Adjustment%20Edit',
              'permission' => 'MDI_ITEM_STOCK_ADJUSTMENT',
            ),
            3 => 
            array (
              'label' => 'Stock Adjustment',
              'id' => 'item-stock-adjustment-stock-add-less',
              'icon' => 'fa-plus-minus',
              'shortcut' => 'Shift+Alt+K',
              'path' => '/item-stock-add-less?module=item-stock-adjustment-stock-add-less&title=Stock%20Add%20-%20Less',
              'permission' => 'MDI_ITEM_STOCK_ADD_LESS',
            ),
            4 => 
            array (
              'label' => 'Transfer Stock',
              'id' => 'item-stock-adjustment-stock-transfer',
              'icon' => 'fa-right-left',
              'shortcut' => 'Ctrl+A',
              'path' => '/item-stock-adjustment?module=item-stock-adjustment-stock-transfer&title=Stock%20Transfer',
              'permission' => 'MDI_ITEM_STOCK_ADJUSTMENT',
            ),
          ),
        ),
      ),
    ),
    3 => 
    array (
      'label' => 'Reports',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'Barcode Reports',
          'icon' => 'fa-barcode',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Barcode History',
              'id' => 'barcode-reports-barcode-history',
              'icon' => 'fa-clock-rotate-left',
              'path' => '/barcode-history',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
            1 => 
            array (
              'label' => 'Barcode List',
              'id' => 'barcode-reports-barcode-list',
              'icon' => 'fa-list',
              'path' => '/barcode-list',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
            2 => 
            array (
              'label' => 'Comparison Report',
              'id' => 'barcode-reports-barcode-entry-comparison',
              'icon' => 'fa-code-compare',
              'path' => '/barcode-entry-comparison',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
            3 => 
            array (
              'label' => 'Diamond Stock',
              'id' => 'barcode-reports-diamond-pres-stone-stock-list',
              'icon' => 'fa-gem',
              'path' => '/diamond-stone-stock',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
            4 => 
            array (
              'label' => 'Sales Amount List',
              'id' => 'barcode-reports-barcode-samt-list',
              'icon' => 'fa-list-ul',
              'path' => '/barcode-samt-list',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
            5 => 
            array (
              'label' => 'Stock List',
              'id' => 'barcode-reports-barcode-stock-list',
              'icon' => 'fa-boxes-stacked',
              'path' => '/barcode-stock-list',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
            6 => 
            array (
              'label' => 'Verification Report',
              'id' => 'barcode-reports-stock-verification-report',
              'icon' => 'fa-clipboard-check',
              'path' => '/barcode-stock-verify',
              'permission' => 'MDI_BARCODE_REPORTS',
            ),
          ),
        ),
        1 => 
        array (
          'label' => 'Cash Balance',
          'id' => 'cash-balance',
          'icon' => 'fa-money-bill-wave',
          'shortcut' => 'Ctrl+H',
          'path' => '/cash-balance',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        2 => 
        array (
          'label' => 'Customer Analytics',
          'icon' => 'fa-users',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Account Summary',
              'id' => 'customers-reports-ac-summary',
              'icon' => 'fa-book',
              'path' => '/ac-summary?module=customers-reports-ac-summary',
              'permission' => 'MDI_CUSTOMER_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Billwise Receivables',
              'id' => 'customers-reports-billwise-receivable',
              'icon' => 'fa-file-circle-dollar',
              'path' => '/accounts/customer-billwise-rcpt',
              'permission' => 'MDI_ACCOUNTS_CUSTOMER_BILLWISE_RCPT',
            ),
            2 => 
            array (
              'label' => 'Collection Report',
              'id' => 'customers-reports-bill-collection-details',
              'icon' => 'fa-receipt',
              'path' => '/customers/bill-collection-details',
              'permission' => 'MDI_CUSTOMER',
            ),
            3 => 
            array (
              'label' => 'Credit Details',
              'id' => 'customers-reports-credit-bill-details',
              'icon' => 'fa-file-invoice',
              'path' => '/customers/credit-bill-details',
              'permission' => 'MDI_CUSTOMER',
            ),
            4 => 
            array (
              'label' => 'Data Check',
              'id' => 'customers-data-check',
              'icon' => 'fa-database',
              'path' => '/customers/data-check',
              'permission' => 'MDI_CUSTOMER',
            ),
            5 => 
            array (
              'label' => 'Customer History',
              'id' => 'customers-reports-party-history',
              'icon' => 'fa-clock-rotate-left',
              'path' => '/customers/party-history',
              'permission' => 'MDI_CUSTOMER',
            ),
            6 => 
            array (
              'label' => 'Customer List',
              'id' => 'customers-reports-customer-list',
              'icon' => 'fa-list',
              'path' => '/customers/list',
              'permission' => 'MDI_CUSTOMER',
            ),
            7 => 
            array (
              'label' => 'Customer Summary',
              'id' => 'customers-reports-customer-summary',
              'icon' => 'fa-chart-pie',
              'path' => '/customers/summary',
              'permission' => 'MDI_CUSTOMER',
            ),
            8 => 
            array (
              'label' => 'Due Date Report',
              'id' => 'customers-reports-duedate-report',
              'icon' => 'fa-calendar-check',
              'path' => '/customers/duedate-report',
              'permission' => 'MDI_CUSTOMER',
            ),
            9 => 
            array (
              'label' => 'Invoice Details',
              'id' => 'customers-reports-billwise-details',
              'icon' => 'fa-list-ul',
              'path' => '/customers/billwise-details',
              'permission' => 'MDI_CUSTOMER',
            ),
            10 => 
            array (
              'label' => 'Loyalty History',
              'id' => 'customers-reports-prev-card-point-report',
              'icon' => 'fa-credit-card',
              'path' => '/point-card-points',
              'permission' => 'MDI_POINT_CARD_POINTS_REPORT',
            ),
            11 => 
            array (
              'label' => 'Payment History',
              'id' => 'customers-reports-payment-details',
              'icon' => 'fa-money-check-dollar',
              'path' => '/customers/payment-details',
              'permission' => 'MDI_CUSTOMER',
            ),
            12 => 
            array (
              'label' => 'Received Payments',
              'id' => 'customers-reports-received-details',
              'icon' => 'fa-list-check',
              'path' => '/customers/received-details',
              'permission' => 'MDI_CUSTOMER',
            ),
            13 => 
            array (
              'label' => 'Receivables',
              'id' => 'customers-reports-ac-receivable',
              'icon' => 'fa-money-bill-wave',
              'path' => '/accounts/ac-receivable-payable-summary?mode=C',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
            14 => 
            array (
              'label' => 'Sales Summary',
              'id' => 'customers-reports-customer-sales-summary',
              'icon' => 'fa-chart-line',
              'path' => '/customers/sales-summary',
              'permission' => 'MDI_CUSTOMER',
            ),
            15 => 
            array (
              'label' => 'Visit Tracking',
              'id' => 'customers-reports-visit-report',
              'icon' => 'fa-route',
              'path' => '/customers/visit-report',
              'permission' => 'MDI_CUSTOMER',
            ),
          ),
        ),
        3 => 
        array (
          'label' => 'Deposit Analytics',
          'icon' => 'fa-scale-balanced',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Deposit Ledger',
              'id' => 'party-wgt-deposit-reports-depositer-ledger',
              'icon' => 'fa-book',
              'path' => '/deposit-reports/depositer-ledger?title=Depositer%20Ledger&module=party-wgt-deposit-reports-depositer-ledger',
              'permission' => 'MDI_DEPOSIT_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Deposit Summary',
              'id' => 'party-wgt-deposit-reports-wgt-amt-summary',
              'icon' => 'fa-chart-column',
              'path' => '/deposit-reports/wgt-amt-summary?title=Wgt%2FAmt%20Summary&module=party-wgt-deposit-reports-wgt-amt-summary',
              'permission' => 'MDI_DEPOSIT_ANALYTICS',
            ),
            2 => 
            array (
              'label' => 'Deposit Transactions',
              'id' => 'party-wgt-deposit-reports-transactions',
              'icon' => 'fa-right-left',
              'path' => '/deposit-reports/transactions?title=Party%20Wgt%20Deposit%20-%20Transactions&module=party-wgt-deposit-reports-transactions',
              'permission' => 'MDI_DEPOSIT_ANALYTICS',
            ),
          ),
        ),
        4 => 
        array (
          'label' => 'Goldsmith Analytics',
          'icon' => 'fa-hammer',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Goldsmith Ledger',
              'id' => 'goldsmith-reports-smith-ledger',
              'icon' => 'fa-book',
              'path' => '/goldsmith-transactions-report?ctype=G',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            1 => 
            array (
              'label' => 'Goldsmith List',
              'id' => 'goldsmith-reports-smith-list',
              'icon' => 'fa-users',
              'path' => '/smith-list',
              'permission' => 'MDI_GOLDSMITH_ANALYTICS',
            ),
            2 => 
            array (
              'label' => 'Pending Work Ageing',
              'id' => 'goldsmith-reports-ageing-report',
              'icon' => 'fa-hourglass-half',
              'path' => '/smith-ageing-report?ctype=G',
              'permission' => 'MDI_GOLDSMITH_ANALYTICS',
            ),
            3 => 
            array (
              'label' => 'Work Summary',
              'id' => 'goldsmith-reports-smith-trans-summary',
              'icon' => 'fa-chart-simple',
              'path' => '/smith-trans-summary?ctype=G',
              'permission' => 'MDI_GOLDSMITH_ANALYTICS',
            ),
            4 => 
            array (
              'label' => 'Work Transactions',
              'id' => 'goldsmith-reports-transactions',
              'icon' => 'fa-right-left',
              'path' => '/goldsmith-transactions-report',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            5 => 
            array (
              'label' => 'Weight & Amount Summary',
              'icon' => 'fa-scale-balanced',
              'children' => 
              array (
                0 => 
                array (
                  'label' => 'Basic View',
                  'id' => 'goldsmith-reports-wgt-amt-summary-simple',
                  'icon' => 'fa-list',
                  'path' => '/smith-wa-summary?ctype=G',
                  'permission' => 'MDI_GOLDSMITH_ANALYTICS',
                ),
                1 => 
                array (
                  'label' => 'Detailed View',
                  'id' => 'goldsmith-reports-wgt-amt-summary-details',
                  'icon' => 'fa-list-ul',
                  'path' => '/smith-wa-summary?ctype=G',
                  'permission' => 'MDI_GOLDSMITH_ANALYTICS',
                ),
              ),
            ),
          ),
        ),
        5 => 
        array (
          'label' => 'GST & Tax Reports',
          'icon' => 'fa-file-invoice',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'E-Invoice Register',
              'id' => 'einvoice-register',
              'icon' => 'fa-file-circle-check',
              'path' => '/e-invoice-register',
              'permission' => 'MDI_EINVOICE_REGISTER',
            ),
            1 => 
            array (
              'label' => 'Goldsmith Tax Report',
              'id' => 'tax-reports-smith-book',
              'icon' => 'fa-hammer',
              'path' => '/smith-book',
              'permission' => 'MDI_SMITH_BOOK',
            ),
            2 => 
            array (
              'label' => 'Jewellery Tax Report',
              'id' => 'tax-reports-jewllery-book',
              'icon' => 'fa-ring',
              'path' => '/jewllery-book',
              'permission' => 'MDI_JEWLLERY_BOOK',
            ),
            3 => 
            array (
              'label' => 'Pending Tax Report',
              'id' => 'tax-reports-outstanding-tax-report',
              'icon' => 'fa-file-circle-exclamation',
              'path' => '/outstanding-tax',
              'permission' => 'MDI_OUTSTANDING_TAX',
            ),
            4 => 
            array (
              'label' => 'Purchase Tax Report',
              'id' => 'tax-reports-purchase-book',
              'icon' => 'fa-book-open',
              'path' => '/tax-purchase-book',
              'permission' => 'MDI_TAX_PURCHASE_BOOK',
            ),
            5 => 
            array (
              'label' => 'Sales Tax Report',
              'id' => 'tax-reports-sales-book',
              'icon' => 'fa-book',
              'path' => '/sales-book-report?module=tax-reports-sales-book&issr=S&view=tax',
              'permission' => 'MDI_SALES_BOOK_REPORT',
            ),
            6 => 
            array (
              'label' => 'Sales Return Tax Report',
              'id' => 'tax-reports-sales-return-book',
              'icon' => 'fa-rotate-left',
              'path' => '/sales-book-report?module=tax-reports-sales-return-book&issr=R&view=tax',
              'permission' => 'MDI_SALES_BOOK_REPORT',
            ),
            7 => 
            array (
              'label' => 'Stock Register',
              'id' => 'tax-reports-stock-register',
              'icon' => 'fa-boxes-stacked',
              'path' => '/stock-register',
              'permission' => 'MDI_STOCK_REGISTER',
            ),
          ),
        ),
        6 => 
        array (
          'label' => 'Inventory Reports',
          'icon' => 'fa-box',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Item History',
              'id' => 'stock-item-history',
              'icon' => 'fa-clock-rotate-left',
              'path' => '/stock/item-history',
              'permission' => 'MDI_STOCK_ITEM_HISTORY',
            ),
            1 => 
            array (
              'label' => 'Item Profit',
              'id' => 'item-reports-itemwise-profit',
              'icon' => 'fa-chart-pie',
              'path' => '/itemwise-profit?module=item-reports-itemwise-profit&title=Itemwise%20Profit',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            2 => 
            array (
              'label' => 'Rate History',
              'id' => 'item-reports-rate-history',
              'icon' => 'fa-timeline',
              'path' => '/rate-history?module=item-reports-rate-history&title=Rate%20History',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            3 => 
            array (
              'label' => 'Rate Report',
              'id' => 'item-reports-item-rate-report',
              'icon' => 'fa-indian-rupee-sign',
              'path' => '/item-rate-report?module=item-reports-item-rate-report&title=Item%20Rate%20Report',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            4 => 
            array (
              'label' => 'Stock & Weight',
              'id' => 'item-reports-item-stock-party-wgt-report',
              'icon' => 'fa-scale-balanced',
              'path' => '/item-stock-party-wgt-report?module=item-reports-item-stock-party-wgt-report&title=Item%20Stock%2C%20Party%20Wgt%20Report',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            5 => 
            array (
              'label' => 'Stock Adjustment',
              'id' => 'item-reports-item-adjustment',
              'icon' => 'fa-sliders',
              'path' => '/item-adjustment-report?module=item-reports-item-adjustment&title=Item%20Adjustment',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            6 => 
            array (
              'label' => 'Stock Change Report',
              'id' => 'item-reports-item-add-less-report',
              'icon' => 'fa-plus-minus',
              'path' => '/item-add-less-report?module=item-reports-item-add-less-report&title=Item%20Add%20Less%20Report',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            7 => 
            array (
              'label' => 'Stock Movement',
              'id' => 'item-reports-item-movement',
              'icon' => 'fa-right-left',
              'path' => '/item-movement?module=item-reports-item-movement&title=Item%20Movement',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            8 => 
            array (
              'label' => 'Stock Register',
              'id' => 'item-reports-stock-reg',
              'icon' => 'fa-boxes-stacked',
              'path' => '/stock-register?module=item-reports-stock-reg&title=Stock%20Register',
              'permission' => 'MDI_STOCK_REGISTER',
            ),
            9 => 
            array (
              'label' => 'Stock Summary',
              'id' => 'item-reports-stock-register-summary',
              'icon' => 'fa-clipboard-list',
              'path' => '/stock-register-summary?module=item-reports-stock-register-summary&title=Stock%20Register%20Summary',
              'permission' => 'MDI_STOCK_REGISTER',
            ),
            10 => 
            array (
              'label' => 'Stone Analysis',
              'id' => 'item-reports-stone-trans-analysis',
              'icon' => 'fa-gem',
              'path' => '/stone-trans-analysis?module=item-reports-stone-trans-analysis&title=Stone%20Trans%20Analysis',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
            11 => 
            array (
              'label' => 'Transaction Analysis',
              'id' => 'item-reports-trans-ra-report',
              'icon' => 'fa-file-lines',
              'path' => '/trans-ra-report?module=item-reports-trans-ra-report&title=Trans%20RA%20Report',
              'permission' => 'MDI_INVENTORY_REPORTS',
            ),
          ),
        ),
        7 => 
        array (
          'label' => 'Jewellery Analytics',
          'icon' => 'fa-ring',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Account Summary',
              'id' => 'jewellery-reports-ac-summary',
              'icon' => 'fa-book',
              'path' => '/ac-summary?module=jewellery-reports-ac-summary',
              'permission' => 'MDI_JEWELLERY_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Jewellery Ledger',
              'id' => 'jewellery-reports-jewellery-ledger',
              'icon' => 'fa-book',
              'path' => '/goldsmith-transactions-report?ctype=J',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            2 => 
            array (
              'label' => 'Jewellery Summary',
              'id' => 'jewellery-reports-jewl-trans-summary',
              'icon' => 'fa-chart-simple',
              'path' => '/smith-trans-summary?ctype=J',
              'permission' => 'MDI_JEWELLERY_ANALYTICS',
            ),
            3 => 
            array (
              'label' => 'Jewellery Transactions',
              'id' => 'jewellery-reports-transactions',
              'icon' => 'fa-right-left',
              'path' => '/goldsmith-transactions-report?ctype=J',
              'permission' => 'MDI_GOLDSMITH_TRANSACTIONS',
            ),
            4 => 
            array (
              'label' => 'TDS Report',
              'id' => 'jewellery-reports-tds-report',
              'icon' => 'fa-file-circle-check',
              'path' => '/tds-report',
              'permission' => 'MDI_JEWELLERY_ANALYTICS',
            ),
            5 => 
            array (
              'label' => 'Weight Analysis',
              'id' => 'jewellery-reports-wgt-amt-analysis',
              'icon' => 'fa-chart-line',
              'path' => '/smith-wa-analysis?ctype=J',
              'permission' => 'MDI_JEWELLERY_ANALYTICS',
            ),
            6 => 
            array (
              'label' => 'Weight Summary',
              'id' => 'jewellery-reports-wgt-amt-summary',
              'icon' => 'fa-scale-balanced',
              'path' => '/smith-wa-summary?ctype=J',
              'permission' => 'MDI_JEWELLERY_ANALYTICS',
            ),
          ),
        ),
        8 => 
        array (
          'label' => 'Order Analytics',
          'icon' => 'fa-clipboard-list',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Advance Report',
              'id' => 'order-reports-order-advance-report',
              'icon' => 'fa-money-bill-wave',
              'path' => '/order-advance-report',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Order Entries',
              'id' => 'order-reports-order-entries',
              'icon' => 'fa-list',
              'path' => '/order-entry-report',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            2 => 
            array (
              'label' => 'Order Numbers',
              'id' => 'order-reports-order-nos-list',
              'icon' => 'fa-hashtag',
              'path' => '/order-nos-list',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            3 => 
            array (
              'label' => 'Order Processing',
              'id' => 'order-reports-order-process',
              'icon' => 'fa-gears',
              'shortcut' => 'Ctrl+P',
              'path' => '/order-process-report',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            4 => 
            array (
              'label' => 'Order Profit',
              'id' => 'order-reports-order-sale-prof-analysis',
              'icon' => 'fa-chart-line',
              'path' => '/order-profit-analysis',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            5 => 
            array (
              'label' => 'Order Search',
              'id' => 'order-reports-order-enquiry',
              'icon' => 'fa-magnifying-glass',
              'path' => '/order-enquiry',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            6 => 
            array (
              'label' => 'Pending Details',
              'id' => 'order-reports-pending-details',
              'icon' => 'fa-list-ul',
              'path' => '/order-pending-details',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            7 => 
            array (
              'label' => 'Pending Orders',
              'id' => 'order-reports-pending-register',
              'icon' => 'fa-clock',
              'path' => '/order-pending-register',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
            8 => 
            array (
              'label' => 'Returned Orders',
              'id' => 'order-reports-order-returns',
              'icon' => 'fa-rotate-left',
              'path' => '/order-returns',
              'permission' => 'MDI_ORDER_ANALYTICS',
            ),
          ),
        ),
        9 => 
        array (
          'label' => 'Other Item Reports',
          'icon' => 'fa-folder-open',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Purchase Ledger',
              'id' => 'other-item-reports-purchase-book',
              'icon' => 'fa-book-open',
              'path' => '/other-item-reports/purchase-book?module=other-item-reports-purchase-book',
              'permission' => 'MDI_OTHER_ITEM_REPORTS',
            ),
            1 => 
            array (
              'label' => 'Purchase Register',
              'id' => 'other-item-reports-purchase-register',
              'icon' => 'fa-clipboard-check',
              'path' => '/other-item-reports/purchase-register?module=other-item-reports-purchase-register',
              'permission' => 'MDI_OTHER_ITEM_REPORTS',
            ),
            2 => 
            array (
              'label' => 'Sales Ledger',
              'id' => 'other-item-reports-sales-book',
              'icon' => 'fa-book',
              'path' => '/other-item-reports/sales-book?module=other-item-reports-sales-book',
              'permission' => 'MDI_OTHER_ITEM_REPORTS',
            ),
            3 => 
            array (
              'label' => 'Sales Register',
              'id' => 'other-item-reports-sales-register',
              'icon' => 'fa-clipboard-list',
              'path' => '/other-item-reports/sales-register?module=other-item-reports-sales-register',
              'permission' => 'MDI_OTHER_ITEM_REPORTS',
            ),
            4 => 
            array (
              'label' => 'Stock Ledger',
              'id' => 'other-item-reports-stock-ledger',
              'icon' => 'fa-book',
              'path' => '/other-item-reports/stock-ledger?module=other-item-reports-stock-ledger',
              'permission' => 'MDI_OTHER_ITEM_REPORTS',
            ),
            5 => 
            array (
              'label' => 'Stock List',
              'id' => 'other-item-reports-stock-list',
              'icon' => 'fa-list',
              'path' => '/other-item-reports/stock-list?module=other-item-reports-stock-list',
              'permission' => 'MDI_OTHER_ITEM_REPORTS',
            ),
          ),
        ),
        10 => 
        array (
          'label' => 'Other Reports',
          'icon' => 'fa-file-lines',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Daily Cash Book',
              'id' => 'other-reports-day-cash-book-report',
              'icon' => 'fa-book',
            ),
            1 => 
            array (
              'label' => 'Daily History',
              'id' => 'other-reports-day-history',
              'icon' => 'fa-clock-rotate-left',
            ),
            2 => 
            array (
              'label' => 'Daily Report',
              'id' => 'other-reports-day-report',
              'icon' => 'fa-calendar-day',
            ),
            3 => 
            array (
              'label' => 'Daily Summary',
              'id' => 'other-reports-daily-all-report',
              'icon' => 'fa-print',
              'shortcut' => 'Ctrl+F12',
            ),
            4 => 
            array (
              'label' => 'Financial Summary',
              'id' => 'other-reports-stock-asset-liablity-expense-report',
              'icon' => 'fa-scale-balanced',
            ),
            5 => 
            array (
              'label' => 'Detailed Balance Sheet',
              'id' => 'other-reports-detailed-balance-sheet',
              'icon' => 'fa-scale-balanced',
            ),
            6 => 
            array (
              'label' => 'Malayalam Report',
              'id' => 'other-reports-daysummary-malayalam',
              'icon' => 'fa-language',
            ),
            7 => 
            array (
              'label' => 'Month End Report',
              'id' => 'other-reports-month-end-report',
              'icon' => 'fa-calendar-check',
            ),
            8 => 
            array (
              'label' => 'Print All Reports',
              'id' => 'other-reports-all-report-print',
              'icon' => 'fa-print',
            ),
            9 => 
            array (
              'label' => 'Stock Value Report',
              'id' => 'other-reports-stockvalue-profit-report',
              'icon' => 'fa-chart-column',
            ),
            10 => 
            array (
              'label' => 'Term Report',
              'id' => 'other-reports-term-summary-malayalam',
              'icon' => 'fa-language',
            ),
          ),
        ),
        11 => 
        array (
          'label' => 'Purchase Analytics',
          'icon' => 'fa-chart-column',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Purchase Register',
              'id' => 'purchase-reports-purchase-register',
              'icon' => 'fa-clipboard-list',
              'path' => '/purchase-register',
              'permission' => 'MDI_PURCHASE_REGISTER',
            ),
            1 => 
            array (
              'label' => 'Purchase Ledger',
              'id' => 'purchase-reports-purchase-book',
              'icon' => 'fa-book',
              'path' => '/purchase-book',
              'permission' => 'MDI_PURCHASE_BOOK',
            ),
            2 => 
            array (
              'label' => 'Purchase Return Register',
              'id' => 'purchase-reports-purchase-return-register',
              'icon' => 'fa-clipboard-check',
              'path' => '/purchase-return-register',
              'permission' => 'MDI_PURCHASE_RETURN_REGISTER',
            ),
            3 => 
            array (
              'label' => 'Credit Purchase Balance',
              'id' => 'supplier-reports-ac-payable',
              'icon' => 'fa-money-bill-transfer',
              'path' => '/accounts/ac-receivable-payable-summary?mode=S',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
          ),
        ),
        12 => 
        array (
          'label' => 'Receipt Analytics',
          'icon' => 'fa-hand-holding-dollar',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Receipts & Payments',
              'id' => 'receipt-analytics-rcpt-pmnt-report',
              'icon' => 'fa-receipt',
              'path' => '/accounts/rcpt-pmnt-report?module=receipt-analytics-rcpt-pmnt-report',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
            1 => 
            array (
              'label' => 'Received Payments',
              'id' => 'receipt-analytics-received-details',
              'icon' => 'fa-list-check',
              'path' => '/customers/received-details?module=receipt-analytics-received-details',
              'permission' => 'MDI_CUSTOMER',
            ),
            2 => 
            array (
              'label' => 'Collection Report',
              'id' => 'receipt-analytics-collection-report',
              'icon' => 'fa-money-bill-wave',
              'path' => '/customers/bill-collection-details?module=receipt-analytics-collection-report',
              'permission' => 'MDI_CUSTOMER',
            ),
            3 => 
            array (
              'label' => 'Payment History',
              'id' => 'receipt-analytics-payment-history',
              'icon' => 'fa-clock-rotate-left',
              'path' => '/customers/payment-details?module=receipt-analytics-payment-history',
              'permission' => 'MDI_CUSTOMER',
            ),
            4 => 
            array (
              'label' => 'Post Dated Cheque',
              'id' => 'receipt-analytics-pdc-report',
              'icon' => 'fa-money-check',
              'path' => '/accounts/pdc-report?module=receipt-analytics-pdc-report',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
          ),
        ),
        13 => 
        array (
          'label' => 'Payment Analytics',
          'icon' => 'fa-money-check-dollar',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Receipts & Payments',
              'id' => 'payment-analytics-rcpt-pmnt-report',
              'icon' => 'fa-receipt',
              'path' => '/accounts/rcpt-pmnt-report?module=payment-analytics-rcpt-pmnt-report',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
            1 => 
            array (
              'label' => 'Supplier Payment',
              'id' => 'payment-analytics-supplier-payment',
              'icon' => 'fa-file-invoice-dollar',
              'path' => '/accounts/supplier-billwise-payment?module=payment-analytics-supplier-payment',
              'permission' => 'MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT',
            ),
            2 => 
            array (
              'label' => 'Payment Approval',
              'id' => 'payment-analytics-payment-approval',
              'icon' => 'fa-circle-check',
              'path' => '/accounts/payment-confirmation?module=payment-analytics-payment-approval',
              'permission' => 'MDI_ACCOUNTS_PAYMENT_CONFIRMATION',
            ),
            3 => 
            array (
              'label' => 'Payables',
              'id' => 'payment-analytics-payables',
              'icon' => 'fa-scale-balanced',
              'path' => '/accounts/ac-receivable-payable-summary?mode=S&module=payment-analytics-payables',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
            4 => 
            array (
              'label' => 'Post Dated Cheque',
              'id' => 'payment-analytics-pdc-report',
              'icon' => 'fa-money-check',
              'path' => '/accounts/pdc-report?module=payment-analytics-pdc-report',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
          ),
        ),
        14 => 
        array (
          'label' => 'Refinery Analytics',
          'icon' => 'fa-fire',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Account Summary',
              'id' => 'refinery-reports-ac-summary',
              'icon' => 'fa-book',
              'path' => '/refinery-reports/ac-summary?title=Refinery%20A%2Fc%20Summary&module=refinery-reports-ac-summary',
              'permission' => 'MDI_REFINERY_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Loss Comparison Report',
              'id' => 'refinery-reports-less-comparison-report',
              'icon' => 'fa-scale-balanced',
              'path' => '/refinery-reports/less-comparison?title=Less%20Comparison%20Report&module=refinery-reports-less-comparison-report',
              'permission' => 'MDI_REFINERY_ANALYTICS',
            ),
            2 => 
            array (
              'label' => 'Refinery Profit Report',
              'id' => 'refinery-reports-profit-report',
              'icon' => 'fa-chart-line',
            ),
            3 => 
            array (
              'label' => 'Refinery Analysis',
              'id' => 'refinery-reports-analysis',
              'icon' => 'fa-magnifying-glass-chart',
              'path' => '/refinery-reports/analysis?title=Refinery%20Analysis&module=refinery-reports-analysis',
              'permission' => 'MDI_REFINERY_ANALYTICS',
            ),
            4 => 
            array (
              'label' => 'Refinery Summary',
              'id' => 'refinery-reports-refiners-summary',
              'icon' => 'fa-chart-pie',
              'path' => '/refinery-reports/refiners-summary?title=Refiner%27s%20Summary&module=refinery-reports-refiners-summary',
              'permission' => 'MDI_REFINERY_ANALYTICS',
            ),
            5 => 
            array (
              'label' => 'Refinery Transactions',
              'id' => 'refinery-reports-entry-report',
              'icon' => 'fa-file-lines',
              'path' => '/refinery-reports/entry-report?title=Refinery%20Entry%20Report&module=refinery-reports-entry-report',
              'permission' => 'MDI_REFINERY_ANALYTICS',
            ),
          ),
        ),
        15 => 
        array (
          'label' => 'Repair Analytics',
          'icon' => 'fa-recycle',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Pending Repairs',
              'id' => 'remake-reports-remake-pending',
              'icon' => 'fa-hourglass-half',
              'path' => '/remake-reports/remake-pending?module=remake-reports-remake-pending',
              'permission' => 'MDI_REPAIR_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Repair Reports',
              'id' => 'remake-reports-remake-reports',
              'icon' => 'fa-file-lines',
              'path' => '/remake-reports/remake-reports?module=remake-reports-remake-reports',
              'permission' => 'MDI_REPAIR_ANALYTICS',
            ),
            2 => 
            array (
              'label' => 'Returned Repairs',
              'id' => 'remake-reports-remake-returns',
              'icon' => 'fa-rotate-left',
              'path' => '/remake-reports/remake-returns?module=remake-reports-remake-returns',
              'permission' => 'MDI_REPAIR_ANALYTICS',
            ),
          ),
        ),
        16 => 
        array (
          'label' => 'Sales Analytics',
          'icon' => 'fa-chart-line',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Sales Register',
              'id' => 'sales-reports-sales-register',
              'icon' => 'fa-clipboard-list',
              'path' => '/sales-register',
              'permission' => 'MDI_SALES_REGISTER',
            ),
            1 => 
            array (
              'label' => 'Sales Ledger',
              'id' => 'sales-reports-sales-book',
              'icon' => 'fa-book',
              'shortcut' => 'Shift+Alt+R',
              'path' => '/sales-book-report?module=sales-reports-sales-book&issr=S&view=book',
              'permission' => 'MDI_SALES_BOOK_REPORT',
            ),
            2 => 
            array (
              'label' => 'Sales Return Register',
              'id' => 'sales-reports-sales-return-register',
              'icon' => 'fa-clipboard-check',
              'path' => '/sales-return-register',
              'permission' => 'MDI_SALES_RETURN_REGISTER',
            ),
            3 => 
            array (
              'label' => 'Sales Return Ledger',
              'id' => 'sales-reports-sales-return-book',
              'icon' => 'fa-rotate-left',
              'path' => '/sales-book-report?module=sales-reports-sales-return-book&issr=R&view=book',
              'permission' => 'MDI_SALES_BOOK_REPORT',
            ),
            4 => 
            array (
              'label' => 'Barcode Profit Analysis',
              'id' => 'sales-reports-barcode-profit-report',
              'icon' => 'fa-chart-pie',
              'path' => '/barcode-profit',
              'permission' => 'MDI_BARCODE_PROFIT',
            ),
            5 => 
            array (
              'label' => 'Barcode Sales Register',
              'id' => 'sales-reports-barcode-register',
              'icon' => 'fa-barcode',
              'path' => '/barcode-register',
              'permission' => 'MDI_BARCODE_REGISTER',
            ),
            6 => 
            array (
              'label' => 'Making Charge Profit',
              'id' => 'sales-reports-mc-profit-report',
              'icon' => 'fa-percent',
              'path' => '/mc-profit',
              'permission' => 'MDI_MC_PROFIT',
            ),
            7 => 
            array (
              'label' => 'MC Percentage Report',
              'id' => 'sales-reports-mc-percentage-report',
              'icon' => 'fa-percent',
            ),
            8 => 
            array (
              'label' => 'Monthly Sales Report',
              'id' => 'sales-reports-monthly-sales',
              'icon' => 'fa-calendar-days',
              'path' => '/monthly-sales-report',
              'permission' => 'MDI_MONTHLY_SALES_REPORT',
            ),
            9 => 
            array (
              'label' => 'Salesman Category Report',
              'id' => 'sales-reports-salesman-category',
              'icon' => 'fa-user-tag',
              'path' => '/salesman-category-report',
              'permission' => 'MDI_SALESMAN_CATEGORY_REPORT',
            ),
            10 => 
            array (
              'label' => 'VA Report',
              'id' => 'sales-reports-va-check-report',
              'icon' => 'fa-file-lines',
              'path' => '/va-check-report',
              'permission' => 'MDI_VA_CHECK_REPORT',
            ),
          ),
        ),
        17 => 
        array (
          'label' => 'Staff Analytics',
          'icon' => 'fa-user-tie',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Activity Log',
              'id' => 'staff-reports-staff-log-report',
              'icon' => 'fa-clipboard-check',
              'path' => '/staff-reports?sub=staff-log',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Attendance Report',
              'id' => 'staff-reports-attendance-report',
              'icon' => 'fa-user-check',
              'path' => '/staff-reports?sub=attendance',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            2 => 
            array (
              'label' => 'Leave Report',
              'id' => 'staff-reports-leave-report',
              'icon' => 'fa-calendar-minus',
              'path' => '/staff-reports?sub=leave',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            3 => 
            array (
              'label' => 'Salesman Report',
              'id' => 'staff-reports-sales-man-report',
              'icon' => 'fa-user-tag',
              'path' => '/staff-reports?sub=salesman-book',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            4 => 
            array (
              'label' => 'Staff Ledger',
              'id' => 'staff-reports-ledger',
              'icon' => 'fa-book',
              'path' => '/staff-reports?sub=ledger',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            5 => 
            array (
              'label' => 'Staff Summary',
              'id' => 'staff-reports-summary',
              'icon' => 'fa-chart-pie',
              'path' => '/staff-reports?sub=salesman-summary',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            6 => 
            array (
              'label' => 'Term Summary',
              'id' => 'staff-reports-term-summary',
              'icon' => 'fa-calendar-days',
              'path' => '/staff-reports?sub=term-summary',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
            7 => 
            array (
              'label' => 'Weight Transactions',
              'id' => 'staff-reports-wgt-trans-report',
              'icon' => 'fa-weight-scale',
              'path' => '/staff-reports?sub=wgt-trans',
              'permission' => 'MDI_STAFF_ANALYTICS',
            ),
          ),
        ),
        18 => 
        array (
          'label' => 'Stock Ledger',
          'icon' => 'fa-book-open',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Group Ledger',
              'id' => 'stock-period-group',
              'icon' => 'fa-layer-group',
              'path' => '/stock/period-ledger?rpt_type=G',
              'permission' => 'MDI_STOCK_PERIOD_LEDGER',
            ),
            1 => 
            array (
              'label' => 'Item Ledger',
              'id' => 'stock-period-item',
              'icon' => 'fa-list',
              'shortcut' => 'Shift+Alt+L',
              'path' => '/stock/period-ledger',
              'permission' => 'MDI_STOCK_PERIOD_LEDGER',
            ),
            2 => 
            array (
              'label' => 'Subgroup Ledger',
              'id' => 'stock-period-subgroup',
              'icon' => 'fa-sitemap',
              'path' => '/stock/period-ledger?rpt_type=SG',
              'permission' => 'MDI_STOCK_PERIOD_LEDGER',
            ),
          ),
        ),
        19 => 
        array (
          'label' => 'Stock List',
          'icon' => 'fa-list',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Group List',
              'id' => 'stock-list-group',
              'icon' => 'fa-layer-group',
            ),
            1 => 
            array (
              'label' => 'Item List',
              'id' => 'stock-list-items',
              'icon' => 'fa-box',
              'shortcut' => 'Shift+Alt+T',
              'path' => '/stock/list?module=stock-list-items&title=Stock%20List',
              'permission' => 'MDI_STOCK_REGISTER',
            ),
          ),
        ),
        20 => 
        array (
          'label' => 'Supplier Analytics',
          'icon' => 'fa-truck',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Account Summary',
              'id' => 'supplier-reports-ac-summary',
              'icon' => 'fa-book',
              'path' => '/ac-summary?module=supplier-reports-ac-summary',
              'permission' => 'MDI_SUPPLIER_ANALYTICS',
            ),
            1 => 
            array (
              'label' => 'Billwise Payables',
              'id' => 'supplier-reports-billwise-payable',
              'icon' => 'fa-file-circle-dollar',
              'path' => '/accounts/supplier-billwise-payment',
              'permission' => 'MDI_ACCOUNTS_SUPPLIER_BILLWISE_PAYMENT',
            ),
            2 => 
            array (
              'label' => 'Due Date Report',
              'id' => 'supplier-reports-duedate-report',
              'icon' => 'fa-calendar-check',
              'path' => '/suppliers/duedate-report',
              'permission' => 'MDI_SUPPLIER_ANALYTICS',
            ),
            3 => 
            array (
              'label' => 'Payables',
              'id' => 'supplier-reports-ac-payable',
              'icon' => 'fa-money-bill-transfer',
              'path' => '/accounts/ac-receivable-payable-summary?mode=S',
              'permission' => 'MDI_FINANCIAL_REPORTS',
            ),
            4 => 
            array (
              'label' => 'Supplier List',
              'id' => 'supplier-reports-supplier-list',
              'icon' => 'fa-list',
              'path' => '/suppliers/list',
              'permission' => 'MDI_SUPPLIER_ANALYTICS',
            ),
          ),
        ),
        21 => 
        array (
          'label' => 'CRM',
          'icon' => 'fa-users-gear',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'AI-powered Customer Persona Creation',
              'id' => 'crm-customer-personas',
              'icon' => 'fa-user-tag',
            ),
            1 => 
            array (
              'label' => 'AI-enabled Campaigns',
              'id' => 'crm-campaigns',
              'icon' => 'fa-bullhorn',
            ),
            2 => 
            array (
              'label' => 'Lead & Data Management',
              'id' => 'crm-lead-data',
              'icon' => 'fa-database',
            ),
            3 => 
            array (
              'label' => 'Visitor & Caller Insights',
              'id' => 'crm-visitor-caller-insights',
              'icon' => 'fa-phone-volume',
            ),
            4 => 
            array (
              'label' => 'Sales & Vendor Performance Analysis',
              'id' => 'crm-performance',
              'icon' => 'fa-chart-line',
            ),
            5 => 
            array (
              'label' => 'Multi-platform Chatbot',
              'id' => 'crm-chatbot',
              'icon' => 'fa-comments',
            ),
          ),
        ),
        22 => 
        array (
          'label' => 'Inventory Optimization',
          'icon' => 'fa-boxes-stacked',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Optimization Dashboard',
              'id' => 'inventory-optimization-dashboard',
              'icon' => 'fa-gauge-high',
            ),
            1 => 
            array (
              'label' => 'Identify & Liquidate Non-moving Stock',
              'id' => 'inventory-dead-stock',
              'icon' => 'fa-box-open',
            ),
            2 => 
            array (
              'label' => 'Replace Slow-moving with High-performing Items',
              'id' => 'inventory-fast-movers',
              'icon' => 'fa-arrow-trend-up',
            ),
            3 => 
            array (
              'label' => 'Stock Turnover & Cash Flow',
              'id' => 'inventory-stock-turnover',
              'icon' => 'fa-coins',
            ),
            4 => 
            array (
              'label' => 'Automatic Task Creation & Assignment',
              'id' => 'inventory-auto-tasks',
              'icon' => 'fa-list-check',
            ),
            5 => 
            array (
              'label' => 'Department Task Tracking',
              'id' => 'inventory-task-tracking',
              'icon' => 'fa-diagram-project',
            ),
            6 => 
            array (
              'label' => 'Real-time Updates & Alerts',
              'id' => 'inventory-alerts',
              'icon' => 'fa-bell',
            ),
            7 => 
            array (
              'label' => 'Vendor Performance Management',
              'id' => 'inventory-vendor-performance',
              'icon' => 'fa-truck-fast',
            ),
            8 => 
            array (
              'label' => 'Owner / Manager Dashboard',
              'id' => 'inventory-owner-dashboard',
              'icon' => 'fa-chart-pie',
            ),
          ),
        ),
        23 => 
        array (
          'label' => 'Term Report',
          'id' => 'term-summary',
          'icon' => 'fa-calendar-days',
          'shortcut' => 'Ctrl+T',
          'path' => '/term-summary',
          'permission' => 'MDI_STAFF_ANALYTICS',
        ),
        24 => 
        array (
          'label' => 'GST Reports',
          'icon' => 'fa-file-invoice-dollar',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'GSTR-1 / GSTR-3B / HSN',
              'id' => 'gstr-reports',
              'icon' => 'fa-file-invoice-dollar',
              'path' => '/gstr-reports',
              'permission' => 'MDI_GSTR_REPORTS',
            ),
          ),
        ),
        25 => 
        array (
          'label' => 'Branch Reports',
          'icon' => 'fa-building',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Transfer Report',
              'id' => 'branch-transfer-report',
              'icon' => 'fa-chart-bar',
              'path' => '/branch-transfer-report',
              'permission' => 'MDI_BRANCH_MANAGEMENT',
            ),
          ),
        ),
      ),
    ),
    4 => 
    array (
      'label' => 'Accounts Reports',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'Cash Book',
          'id' => 'accounts-reports-cash-book',
          'icon' => 'fa-money-bill-wave',
          'shortcut' => 'Alt+H',
          'path' => '/accounts/cash-book',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        1 => 
        array (
          'label' => 'Bank Statement',
          'id' => 'accounts-reports-bank-book',
          'icon' => 'fa-building-columns',
          'path' => '/accounts/bank-book',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        2 => 
        array (
          'label' => 'Account Ledger',
          'id' => 'accounts-reports-ac-ledger',
          'icon' => 'fa-book-open',
          'path' => '/accounts/ac-ledger',
          'permission' => 'MDI_ACCOUNTS_AC_LEDGER',
        ),
        3 => 
        array (
          'label' => 'Daybook',
          'id' => 'day-book',
          'icon' => 'fa-calendar-day',
          'path' => '/daybook',
          'permission' => 'MDI_DAYBOOK',
        ),
        4 => 
        array (
          'label' => 'All Transactions',
          'id' => 'accounts-reports-all-trans-report',
          'icon' => 'fa-file-lines',
          'path' => '/accounts/all-trans-report',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        5 => 
        array (
          'label' => 'Journal Report',
          'id' => 'accounts-reports-journal',
          'icon' => 'fa-bookmark',
          'path' => '/accounts/journal-report',
          'permission' => 'MDI_ACCOUNTS_JOURNAL',
        ),
        6 => 
        array (
          'label' => 'Post Dated Cheque',
          'id' => 'accounts-reports-pdc-report',
          'icon' => 'fa-money-check',
          'path' => '/accounts/pdc-report',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        7 => 
        array (
          'label' => 'Trial Balance',
          'icon' => 'fa-scale-balanced',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Upto a date',
              'id' => 'accounts-reports-trial-balance-upto-date',
              'icon' => 'fa-calendar-check',
              'path' => '/reports/financial-statements?tab=trial',
              'permission' => 'MDI_FINANCIAL_STATEMENTS',
            ),
            1 => 
            array (
              'label' => 'Between two dates',
              'id' => 'accounts-reports-trial-balance-between-dates',
              'icon' => 'fa-calendar-week',
              'path' => '/reports/financial-statements?tab=trial',
              'permission' => 'MDI_FINANCIAL_STATEMENTS',
            ),
          ),
        ),
        8 => 
        array (
          'label' => 'Profit & Loss',
          'icon' => 'fa-chart-pie',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Upto a Date',
              'id' => 'accounts-reports-profit-loss-upto-date',
              'icon' => 'fa-calendar-check',
              'path' => '/reports/financial-statements?tab=income',
              'permission' => 'MDI_FINANCIAL_STATEMENTS',
            ),
            1 => 
            array (
              'label' => 'For a Period',
              'id' => 'accounts-reports-profit-loss-for-period',
              'icon' => 'fa-calendar-week',
              'path' => '/reports/financial-statements?tab=income',
              'permission' => 'MDI_FINANCIAL_STATEMENTS',
            ),
          ),
        ),
        9 => 
        array (
          'label' => 'Balance Sheet',
          'id' => 'accounts-reports-balance-sheet',
          'icon' => 'fa-file-invoice-dollar',
          'path' => '/reports/financial-statements?tab=balance',
          'permission' => 'MDI_FINANCIAL_STATEMENTS',
        ),
        10 => 
        array (
          'label' => 'Customer Balance',
          'id' => 'accounts-reports-ac-receivable-payable-summary',
          'icon' => 'fa-scale-balanced',
          'shortcut' => 'Alt+F5',
          'path' => '/accounts/ac-receivable-payable-summary',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        11 => 
        array (
          'label' => 'Receipts & Payments',
          'id' => 'accounts-reports-rcpt-pmnt-report',
          'icon' => 'fa-receipt',
          'shortcut' => 'Alt+P',
          'path' => '/accounts/rcpt-pmnt-report',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        12 => 
        array (
          'label' => 'Yearly Cash Balance',
          'id' => 'accounts-reports-yearly-cash-balance',
          'icon' => 'fa-calendar-days',
          'path' => '/accounts/yearly-cash-balance',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        13 => 
        array (
          'label' => 'Cash Flow Statement',
          'id' => 'accounts-reports-cash-flow-statement',
          'icon' => 'fa-chart-line',
          'path' => '/cash-flow-report',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        14 => 
        array (
          'label' => 'Average Profit',
          'id' => 'accounts-reports-avg-rate-profit',
          'icon' => 'fa-chart-pie',
          'path' => '/reports/avg-rate-profit',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        15 => 
        array (
          'label' => 'Chart of Accounts',
          'id' => 'accounts-reports-chart-of-accounts',
          'icon' => 'fa-chart-bar',
          'path' => '/accounts/chart-of-accounts',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        16 => 
        array (
          'label' => 'Group Ledger',
          'id' => 'accounts-reports-group-ledger',
          'icon' => 'fa-layer-group',
          'path' => '/accounts/group-ledger',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        17 => 
        array (
          'label' => 'Group Summary',
          'id' => 'accounts-reports-group-ac-summary',
          'icon' => 'fa-object-group',
          'shortcut' => 'Alt+F9',
          'path' => '/accounts/group-ac-summary',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        18 => 
        array (
          'label' => 'Detailed Group List',
          'id' => 'accounts-reports-groupwise-expanded-list',
          'icon' => 'fa-list',
          'path' => '/accounts/groupwise-expanded-list',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        19 => 
        array (
          'label' => 'Suspense Ledger',
          'id' => 'accounts-reports-suspense-ac-ledger',
          'icon' => 'fa-circle-question',
          'path' => '/accounts/suspense-ac-ledger',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        20 => 
        array (
          'label' => 'Inactive Days',
          'id' => 'accounts-reports-non-transactional-days-report',
          'icon' => 'fa-calendar-xmark',
          'path' => '/accounts/non-transactional-days-report',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
        21 => 
        array (
          'label' => 'Data Validation',
          'id' => 'accounts-reports-integrity-checking',
          'icon' => 'fa-shield-halved',
          'path' => '/integrity-checking',
          'permission' => 'MDI_FINANCIAL_REPORTS',
        ),
      ),
    ),
    5 => 
    array (
      'label' => 'Sheme/Chitty',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'Chit Scheme',
          'icon' => 'fa-list-check',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Add Members',
              'id' => 'kuri-details-enter-customers',
              'icon' => 'fa-users',
              'path' => '/kuri-details?mode=kuri',
              'permission' => 'MDI_KURI_DETAILS',
            ),
            1 => 
            array (
              'label' => 'Collection Entry',
              'id' => 'kuri-details-kuri-collection',
              'icon' => 'fa-money-bill-wave',
              'shortcut' => 'Alt+K',
              'path' => '/kuri-collection?mode=kuri',
              'permission' => 'MDI_SCHEME_COLLECTION',
            ),
            2 => 
            array (
              'label' => 'Close Scheme',
              'id' => 'kuri-details-kuri-finish',
              'icon' => 'fa-flag-checkered',
              'path' => '/kuri-finish/close-scheme?mode=kuri',
              'permission' => 'MDI_SCHEME_CLOSE',
            ),
            3 => 
            array (
              'label' => 'Draw Process',
              'id' => 'kuri-details-kuri-draw',
              'icon' => 'fa-ticket',
              'path' => '/kuri-finish/draw?mode=kuri',
              'permission' => 'MDI_SCHEME_CLOSE',
            ),
            4 => 
            array (
              'label' => 'Interest Calculation',
              'id' => 'kuri-details-interest-posting',
              'icon' => 'fa-percent',
              'path' => '/kuri-int-post?mode=kuri',
              'permission' => 'MDI_SCHEME_INTEREST',
            ),
          ),
        ),
        1 => 
        array (
          'label' => 'Chitty Weight Management',
          'icon' => 'fa-list',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Close Scheme',
              'id' => 'scheme-details-scheme-finished',
              'icon' => 'fa-check-double',
              'path' => '/kuri-finish/close-scheme?mode=scheme',
              'permission' => 'MDI_SCHEME_CLOSE',
            ),
            1 => 
            array (
              'label' => 'Collection',
              'id' => 'scheme-details-scheme-collection',
              'icon' => 'fa-money-bill-wave',
              'shortcut' => 'Ctrl+L',
              'path' => '/kuri-collection?mode=scheme',
              'permission' => 'MDI_SCHEME_COLLECTION',
            ),
            2 => 
            array (
              'label' => 'Interest',
              'id' => 'scheme-details-interest-posting',
              'icon' => 'fa-percent',
              'path' => '/kuri-int-post?mode=scheme',
              'permission' => 'MDI_SCHEME_INTEREST',
            ),
            3 => 
            array (
              'label' => 'POS Sync',
              'id' => 'scheme-details-pos-upload',
              'icon' => 'fa-upload',
            ),
            4 => 
            array (
              'label' => 'Passbook Print',
              'id' => 'scheme-details-pass-book-print',
              'icon' => 'fa-book-open',
              'path' => '/passbook-print?mode=scheme',
              'permission' => 'MDI_SCHEME_PASSBOOK',
            ),
            5 => 
            array (
              'label' => 'Refund',
              'id' => 'scheme-details-scheme-part-refund',
              'icon' => 'fa-money-bill-transfer',
              'path' => '/kuri-finish/refund?mode=scheme',
              'permission' => 'MDI_SCHEME_REFUND',
            ),
            6 => 
            array (
              'label' => 'Register Customer',
              'id' => 'scheme-details-customer-registration',
              'icon' => 'fa-user-plus',
              'shortcut' => 'Ctrl+M',
              'path' => '/kuri-details?mode=scheme',
              'permission' => 'MDI_KURI_DETAILS',
            ),
          ),
        ),
        2 => 
        array (
          'label' => 'Scheme Analytics',
          'icon' => 'fa-diagram-project',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Collection Report',
              'id' => 'scheme-reports-scheme-collection',
              'icon' => 'fa-money-bill-wave',
            ),
            1 => 
            array (
              'label' => 'Commission Report',
              'id' => 'scheme-reports-colln-commision-report',
              'icon' => 'fa-percent',
            ),
            2 => 
            array (
              'label' => 'Maturity Report',
              'id' => 'scheme-reports-scheme-maturity',
              'icon' => 'fa-calendar-check',
            ),
            3 => 
            array (
              'label' => 'Scheme Details',
              'id' => 'scheme-reports-scheme-details',
              'icon' => 'fa-list-ul',
            ),
            4 => 
            array (
              'label' => 'Scheme Ledger',
              'id' => 'scheme-reports-scheme-book',
              'icon' => 'fa-book',
            ),
          ),
        ),
        3 => 
        array (
          'label' => 'Chit Reports',
          'icon' => 'fa-list-ul',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Collection Chart',
              'id' => 'kuri-reports-chart',
              'icon' => 'fa-chart-line',
            ),
            1 => 
            array (
              'label' => 'Collection Summary',
              'id' => 'kuri-reports-collection-report',
              'icon' => 'fa-money-bill-wave',
            ),
          ),
        ),
      ),
    ),
    6 => 
    array (
      'label' => 'Sales Reports',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'Daily Sales',
          'id' => 'daily-sales',
          'icon' => 'fa-calendar-day',
        ),
        1 => 
        array (
          'label' => 'Monthly Sales',
          'id' => 'monthly-sales',
          'icon' => 'fa-calendar-days',
        ),
        2 => 
        array (
          'label' => 'Sales Register',
          'id' => 'sales-register',
          'icon' => 'fa-list-check',
        ),
      ),
    ),
    7 => 
    array (
      'label' => 'Tools',
      'items' => 
      array (
        0 => 
        array (
          'label' => 'AI Analytics',
          'id' => 'ai-insights',
          'icon' => 'fa-robot',
          'path' => '/ai-insights',
          'permission' => 'MDI_AI_INSIGHTS',
        ),
        1 => 
        array (
          'label' => 'Contact Directory',
          'id' => 'phone-book',
          'icon' => 'fa-address-book',
          'path' => '/phone-book',
          'permission' => 'MDI_PHONE_BOOK',
        ),
        2 => 
        array (
          'label' => 'Data Backup & Restore',
          'id' => 'backup',
          'icon' => 'fa-database',
          'path' => '/backup',
          'permission' => 'MDI_BACKUP',
        ),
        3 => 
        array (
          'label' => 'Local Backup',
          'id' => 'local-backup',
          'icon' => 'fa-hard-drive',
          'path' => '/backup?mode=local',
          'permission' => 'MDI_BACKUP',
        ),
        4 => 
        array (
          'label' => 'Data Transfer',
          'id' => 'data-transfer',
          'icon' => 'fa-right-left',
          'path' => '/administration/data-transfer',
          'permission' => 'MDI_ADMINISTRATION',
        ),
        5 => 
        array (
          'label' => 'Financial Year Closing',
          'id' => 'year-end-account-close',
          'icon' => 'fa-calendar-check',
          'path' => '/year-end-account-close',
          'permission' => 'MDI_YEAR_END_ACCOUNT_CLOSE',
        ),
        6 => 
        array (
          'label' => 'System Administration',
          'id' => 'administration',
          'icon' => 'fa-user-gear',
          'path' => '/administration',
          'permission' => 'MDI_ADMINISTRATION',
        ),
        7 => 
        array (
          'label' => 'Task Reminders',
          'id' => 'reminder',
          'icon' => 'fa-bell',
          'path' => '/reminders',
          'permission' => 'MDI_TASK_REMINDERS',
        ),
        8 => 
        array (
          'label' => 'WhatsApp / SMS',
          'icon' => 'fa-comment-dots',
          'children' => 
          array (
            0 => 
            array (
              'label' => 'Gateway Settings',
              'id' => 'whatsapp-gateway/settings',
              'icon' => 'fa-gear',
              'path' => '/whatsapp-gateway/settings',
              'permission' => 'MDI_WHATSAPP_GATEWAY',
            ),
            1 => 
            array (
              'label' => 'Message Log',
              'id' => 'whatsapp-gateway/log',
              'icon' => 'fa-inbox',
              'path' => '/whatsapp-gateway/log',
              'permission' => 'MDI_WHATSAPP_GATEWAY',
            ),
          ),
        ),
        9 => 
        array (
          'label' => 'Tally Export',
          'id' => 'tally-export',
          'icon' => 'fa-file-export',
          'path' => '/tally-export',
          'permission' => 'MDI_TALLY_EXPORT',
        ),
        10 => 
        array (
          'label' => 'Scale Settings',
          'id' => 'scale-settings',
          'icon' => 'fa-weight-scale',
          'path' => '/scale-settings',
          'permission' => 'MDI_SCALE_SETTINGS',
        ),
      ),
    ),
);
