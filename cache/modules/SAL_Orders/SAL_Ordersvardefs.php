<?php 
 $GLOBALS["dictionary"]["SAL_Orders"]=array (
  'table' => 'sal_orders',
  'audited' => true,
  'inline_edit' => true,
  'duplicate_merge' => true,
  'fields' => 
  array (
    'id' => 
    array (
      'name' => 'id',
      'vname' => 'LBL_ID',
      'type' => 'id',
      'required' => true,
      'reportable' => true,
      'comment' => 'Unique identifier',
      'inline_edit' => false,
    ),
    'name' => 
    array (
      'name' => 'name',
      'vname' => 'LBL_NAME',
      'type' => 'name',
      'link' => true,
      'dbType' => 'varchar',
      'len' => 255,
      'unified_search' => true,
      'full_text_search' => 
      array (
        'boost' => 3,
      ),
      'required' => true,
      'importable' => 'required',
      'duplicate_merge' => 'enabled',
      'merge_filter' => 'selected',
    ),
    'date_entered' => 
    array (
      'name' => 'date_entered',
      'vname' => 'LBL_DATE_ENTERED',
      'type' => 'datetime',
      'group' => 'created_by_name',
      'comment' => 'Date record created',
      'enable_range_search' => true,
      'options' => 'date_range_search_dom',
      'inline_edit' => false,
    ),
    'date_modified' => 
    array (
      'name' => 'date_modified',
      'vname' => 'LBL_DATE_MODIFIED',
      'type' => 'datetime',
      'group' => 'modified_by_name',
      'comment' => 'Date record last modified',
      'enable_range_search' => true,
      'options' => 'date_range_search_dom',
      'inline_edit' => false,
    ),
    'modified_user_id' => 
    array (
      'name' => 'modified_user_id',
      'rname' => 'user_name',
      'id_name' => 'modified_user_id',
      'vname' => 'LBL_MODIFIED',
      'type' => 'assigned_user_name',
      'table' => 'users',
      'isnull' => 'false',
      'group' => 'modified_by_name',
      'dbType' => 'id',
      'reportable' => true,
      'comment' => 'User who last modified record',
      'massupdate' => false,
      'inline_edit' => false,
    ),
    'modified_by_name' => 
    array (
      'name' => 'modified_by_name',
      'vname' => 'LBL_MODIFIED_NAME',
      'type' => 'relate',
      'reportable' => false,
      'source' => 'non-db',
      'rname' => 'user_name',
      'table' => 'users',
      'id_name' => 'modified_user_id',
      'module' => 'Users',
      'link' => 'modified_user_link',
      'duplicate_merge' => 'disabled',
      'massupdate' => false,
      'inline_edit' => false,
    ),
    'created_by' => 
    array (
      'name' => 'created_by',
      'rname' => 'user_name',
      'id_name' => 'modified_user_id',
      'vname' => 'LBL_CREATED',
      'type' => 'assigned_user_name',
      'table' => 'users',
      'isnull' => 'false',
      'dbType' => 'id',
      'group' => 'created_by_name',
      'comment' => 'User who created record',
      'massupdate' => false,
      'inline_edit' => false,
    ),
    'created_by_name' => 
    array (
      'name' => 'created_by_name',
      'vname' => 'LBL_CREATED',
      'type' => 'relate',
      'reportable' => false,
      'link' => 'created_by_link',
      'rname' => 'user_name',
      'source' => 'non-db',
      'table' => 'users',
      'id_name' => 'created_by',
      'module' => 'Users',
      'duplicate_merge' => 'disabled',
      'importable' => 'false',
      'massupdate' => false,
      'inline_edit' => false,
    ),
    'description' => 
    array (
      'name' => 'description',
      'vname' => 'LBL_DESCRIPTION',
      'type' => 'text',
      'comment' => 'Full text of the note',
      'rows' => 6,
      'cols' => 80,
    ),
    'deleted' => 
    array (
      'name' => 'deleted',
      'vname' => 'LBL_DELETED',
      'type' => 'bool',
      'default' => '0',
      'reportable' => false,
      'comment' => 'Record deletion indicator',
    ),
    'created_by_link' => 
    array (
      'name' => 'created_by_link',
      'type' => 'link',
      'relationship' => 'sal_orders_created_by',
      'vname' => 'LBL_CREATED_USER',
      'link_type' => 'one',
      'module' => 'Users',
      'bean_name' => 'User',
      'source' => 'non-db',
    ),
    'modified_user_link' => 
    array (
      'name' => 'modified_user_link',
      'type' => 'link',
      'relationship' => 'sal_orders_modified_user',
      'vname' => 'LBL_MODIFIED_USER',
      'link_type' => 'one',
      'module' => 'Users',
      'bean_name' => 'User',
      'source' => 'non-db',
    ),
    'assigned_user_id' => 
    array (
      'name' => 'assigned_user_id',
      'rname' => 'user_name',
      'id_name' => 'assigned_user_id',
      'vname' => 'LBL_ASSIGNED_TO_ID',
      'group' => 'assigned_user_name',
      'type' => 'relate',
      'table' => 'users',
      'module' => 'Users',
      'reportable' => true,
      'isnull' => 'false',
      'dbType' => 'id',
      'audited' => true,
      'comment' => 'User ID assigned to record',
      'duplicate_merge' => 'disabled',
    ),
    'assigned_user_name' => 
    array (
      'name' => 'assigned_user_name',
      'link' => 'assigned_user_link',
      'vname' => 'LBL_ASSIGNED_TO_NAME',
      'rname' => 'user_name',
      'type' => 'relate',
      'reportable' => false,
      'source' => 'non-db',
      'table' => 'users',
      'id_name' => 'assigned_user_id',
      'module' => 'Users',
      'duplicate_merge' => 'disabled',
    ),
    'assigned_user_link' => 
    array (
      'name' => 'assigned_user_link',
      'type' => 'link',
      'relationship' => 'sal_orders_assigned_user',
      'vname' => 'LBL_ASSIGNED_TO_USER',
      'link_type' => 'one',
      'module' => 'Users',
      'bean_name' => 'User',
      'source' => 'non-db',
      'duplicate_merge' => 'enabled',
      'rname' => 'user_name',
      'id_name' => 'assigned_user_id',
      'table' => 'users',
    ),
    'SecurityGroups' => 
    array (
      'name' => 'SecurityGroups',
      'type' => 'link',
      'relationship' => 'securitygroups_sal_orders',
      'module' => 'SecurityGroups',
      'bean_name' => 'SecurityGroup',
      'source' => 'non-db',
      'vname' => 'LBL_SECURITYGROUPS',
    ),
    'order_number' => 
    array (
      'required' => true,
      'name' => 'order_number',
      'vname' => 'LBL_ORDER_NUMBER',
      'type' => 'varchar',
      'len' => '50',
      'importable' => 'required',
      'duplicate_merge' => 'disabled',
      'unified_search' => true,
    ),
    'order_date' => 
    array (
      'required' => true,
      'name' => 'order_date',
      'vname' => 'LBL_ORDER_DATE',
      'type' => 'date',
      'importable' => 'required',
    ),
    'status' => 
    array (
      'required' => true,
      'name' => 'status',
      'vname' => 'LBL_STATUS',
      'type' => 'enum',
      'options' => 'order_status_list',
      'len' => 100,
      'default' => 'Draft',
      'audited' => true,
    ),
    'total_amount' => 
    array (
      'required' => true,
      'name' => 'total_amount',
      'vname' => 'LBL_TOTAL_AMOUNT',
      'type' => 'currency',
      'len' => 26,
      'precision' => 6,
    ),
    'currency_id' => 
    array (
      'required' => false,
      'name' => 'currency_id',
      'vname' => 'LBL_CURRENCY',
      'type' => 'currency_id',
      'dbType' => 'id',
      'len' => 36,
      'function' => 
      array (
        'name' => 'getCurrencyDropDown',
        'returns' => 'html',
      ),
    ),
    'account_id' => 
    array (
      'name' => 'account_id',
      'vname' => 'LBL_ACCOUNT_ID',
      'type' => 'id',
      'required' => true,
      'reportable' => false,
    ),
    'account_name' => 
    array (
      'name' => 'account_name',
      'rname' => 'name',
      'id_name' => 'account_id',
      'vname' => 'LBL_ACCOUNT_NAME',
      'type' => 'relate',
      'link' => 'accounts',
      'table' => 'accounts',
      'module' => 'Accounts',
      'source' => 'non-db',
      'len' => 255,
      'required' => true,
    ),
    'accounts' => 
    array (
      'name' => 'accounts',
      'type' => 'link',
      'relationship' => 'accounts_orders',
      'source' => 'non-db',
      'vname' => 'LBL_ACCOUNT',
    ),
    'contact_id' => 
    array (
      'name' => 'contact_id',
      'vname' => 'LBL_CONTACT_ID',
      'type' => 'id',
      'reportable' => false,
    ),
    'contact_name' => 
    array (
      'name' => 'contact_name',
      'rname' => 'name',
      'id_name' => 'contact_id',
      'vname' => 'LBL_CONTACT_NAME',
      'type' => 'relate',
      'link' => 'contacts',
      'table' => 'contacts',
      'module' => 'Contacts',
      'source' => 'non-db',
      'len' => 255,
    ),
    'contacts' => 
    array (
      'name' => 'contacts',
      'type' => 'link',
      'relationship' => 'contacts_orders',
      'source' => 'non-db',
      'vname' => 'LBL_CONTACT',
    ),
    'quote_id' => 
    array (
      'name' => 'quote_id',
      'vname' => 'LBL_QUOTE_ID',
      'type' => 'id',
      'reportable' => false,
    ),
    'quote_name' => 
    array (
      'name' => 'quote_name',
      'rname' => 'name',
      'id_name' => 'quote_id',
      'vname' => 'LBL_QUOTE_NAME',
      'type' => 'relate',
      'link' => 'quotes',
      'table' => 'quotes',
      'module' => 'Quotes',
      'source' => 'non-db',
      'len' => 255,
    ),
    'quotes' => 
    array (
      'name' => 'quotes',
      'type' => 'link',
      'relationship' => 'quotes_orders',
      'source' => 'non-db',
      'vname' => 'LBL_QUOTE',
    ),
    'exchange_rate' => 
    array (
      'name' => 'exchange_rate',
      'vname' => 'LBL_EXCHANGE_RATE',
      'type' => 'decimal',
      'len' => '10,4',
      'default' => '1.0000',
    ),
    'subtotal' => 
    array (
      'name' => 'subtotal',
      'vname' => 'LBL_SUBTOTAL',
      'type' => 'currency',
      'len' => '26,6',
      'default' => '0.00',
    ),
    'discount_amount' => 
    array (
      'name' => 'discount_amount',
      'vname' => 'LBL_DISCOUNT_AMOUNT',
      'type' => 'currency',
      'len' => '26,6',
      'default' => '0.00',
    ),
    'discount_percent' => 
    array (
      'name' => 'discount_percent',
      'vname' => 'LBL_DISCOUNT_PERCENT',
      'type' => 'decimal',
      'len' => '5,2',
      'default' => '0.00',
    ),
    'tax_amount' => 
    array (
      'name' => 'tax_amount',
      'vname' => 'LBL_TAX_AMOUNT',
      'type' => 'currency',
      'len' => '26,6',
      'default' => '0.00',
    ),
    'shipping_cost' => 
    array (
      'name' => 'shipping_cost',
      'vname' => 'LBL_SHIPPING_COST',
      'type' => 'currency',
      'len' => '26,6',
      'default' => '0.00',
    ),
    'paid_amount' => 
    array (
      'name' => 'paid_amount',
      'vname' => 'LBL_PAID_AMOUNT',
      'type' => 'currency',
      'len' => '26,6',
      'default' => '0.00',
    ),
    'balance_due' => 
    array (
      'name' => 'balance_due',
      'vname' => 'LBL_BALANCE_DUE',
      'type' => 'currency',
      'len' => '26,6',
      'default' => '0.00',
    ),
    'payment_terms' => 
    array (
      'name' => 'payment_terms',
      'vname' => 'LBL_PAYMENT_TERMS',
      'type' => 'enum',
      'options' => 'payment_terms_list',
      'len' => 100,
      'default' => 'Net 30',
    ),
    'payment_status' => 
    array (
      'name' => 'payment_status',
      'vname' => 'LBL_PAYMENT_STATUS',
      'type' => 'enum',
      'options' => 'payment_status_list',
      'len' => 100,
      'default' => 'Unpaid',
      'audited' => true,
    ),
    'shipping_method' => 
    array (
      'name' => 'shipping_method',
      'vname' => 'LBL_SHIPPING_METHOD',
      'type' => 'enum',
      'options' => 'shipping_method_list',
      'len' => 100,
    ),
    'delivery_address' => 
    array (
      'name' => 'delivery_address',
      'vname' => 'LBL_DELIVERY_ADDRESS',
      'type' => 'text',
    ),
    'billing_address' => 
    array (
      'name' => 'billing_address',
      'vname' => 'LBL_BILLING_ADDRESS',
      'type' => 'text',
    ),
    'expected_delivery_date' => 
    array (
      'name' => 'expected_delivery_date',
      'vname' => 'LBL_EXPECTED_DELIVERY_DATE',
      'type' => 'date',
    ),
    'actual_delivery_date' => 
    array (
      'name' => 'actual_delivery_date',
      'vname' => 'LBL_ACTUAL_DELIVERY_DATE',
      'type' => 'date',
      'audited' => true,
    ),
    'customer_po' => 
    array (
      'name' => 'customer_po',
      'vname' => 'LBL_CUSTOMER_PO',
      'type' => 'varchar',
      'len' => 100,
    ),
    'sales_rep' => 
    array (
      'name' => 'sales_rep',
      'vname' => 'LBL_SALES_REP',
      'type' => 'varchar',
      'len' => 100,
    ),
    'department' => 
    array (
      'name' => 'department',
      'vname' => 'LBL_DEPARTMENT',
      'type' => 'enum',
      'options' => 'department_list',
      'len' => 100,
    ),
    'notes' => 
    array (
      'name' => 'notes',
      'vname' => 'LBL_NOTES',
      'type' => 'text',
    ),
    'internal_notes' => 
    array (
      'name' => 'internal_notes',
      'vname' => 'LBL_INTERNAL_NOTES',
      'type' => 'text',
    ),
    'line_items' => 
    array (
      'name' => 'line_items',
      'vname' => 'LBL_LINE_ITEMS',
      'type' => 'function',
      'source' => 'non-db',
      'function' => 
      array (
        'name' => 'display_order_line_items',
        'returns' => 'html',
        'include' => 'custom/modules/SAL_Orders/Line_Items.php',
      ),
    ),
    'sal_orders_accounts' => 
    array (
      'name' => 'sal_orders_accounts',
      'type' => 'link',
      'relationship' => 'sal_orders_accounts',
      'source' => 'non-db',
      'module' => 'Accounts',
      'bean_name' => 'Account',
      'side' => 'right',
      'vname' => 'LBL_SAL_ORDERS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
    ),
    'sal_orders_contacts' => 
    array (
      'name' => 'sal_orders_contacts',
      'type' => 'link',
      'relationship' => 'sal_orders_contacts',
      'source' => 'non-db',
      'module' => 'Contacts',
      'bean_name' => 'Contact',
      'side' => 'right',
      'vname' => 'LBL_SAL_ORDERS_CONTACTS_FROM_CONTACTS_TITLE',
    ),
  ),
  'indices' => 
  array (
    'id' => 
    array (
      'name' => 'sal_orderspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    0 => 
    array (
      'name' => 'idx_sal_orders_number',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'order_number',
      ),
    ),
    1 => 
    array (
      'name' => 'idx_sal_orders_status',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'status',
      ),
    ),
    2 => 
    array (
      'name' => 'idx_sal_orders_account',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'account_id',
      ),
    ),
  ),
  'relationships' => 
  array (
    'sal_orders_modified_user' => 
    array (
      'lhs_module' => 'Users',
      'lhs_table' => 'users',
      'lhs_key' => 'id',
      'rhs_module' => 'SAL_Orders',
      'rhs_table' => 'sal_orders',
      'rhs_key' => 'modified_user_id',
      'relationship_type' => 'one-to-many',
    ),
    'sal_orders_created_by' => 
    array (
      'lhs_module' => 'Users',
      'lhs_table' => 'users',
      'lhs_key' => 'id',
      'rhs_module' => 'SAL_Orders',
      'rhs_table' => 'sal_orders',
      'rhs_key' => 'created_by',
      'relationship_type' => 'one-to-many',
    ),
    'sal_orders_assigned_user' => 
    array (
      'lhs_module' => 'Users',
      'lhs_table' => 'users',
      'lhs_key' => 'id',
      'rhs_module' => 'SAL_Orders',
      'rhs_table' => 'sal_orders',
      'rhs_key' => 'assigned_user_id',
      'relationship_type' => 'one-to-many',
    ),
    'securitygroups_sal_orders' => 
    array (
      'lhs_module' => 'SecurityGroups',
      'lhs_table' => 'securitygroups',
      'lhs_key' => 'id',
      'rhs_module' => 'SAL_Orders',
      'rhs_table' => 'sal_orders',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'securitygroups_records',
      'join_key_lhs' => 'securitygroup_id',
      'join_key_rhs' => 'record_id',
      'relationship_role_column' => 'module',
      'relationship_role_column_value' => 'SAL_Orders',
    ),
  ),
  'optimistic_locking' => true,
  'unified_search' => true,
  'templates' => 
  array (
    'security_groups' => 'security_groups',
    'assignable' => 'assignable',
    'basic' => 'basic',
  ),
  'custom_fields' => false,
);