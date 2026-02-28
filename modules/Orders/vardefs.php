<?php
/**
 * Orders Module - Vardefs (Variable Definitions)
 * Defines database schema, fields, relationships, and indexes
 */

if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

$dictionary['Orders'] = array(
    'table' => 'orders',
    'audited' => true,
    'duplicate_merge' => true,
    'unified_search' => true,
    'comment' => 'Custom Orders Module for Order Management',
    'fields' => array(
        'id' => array(
            'name' => 'id',
            'vname' => 'LBL_ID',
            'type' => 'id',
            'required' => true,
            'reportable' => true,
            'comment' => 'Unique identifier'
        ),
        'name' => array(
            'name' => 'name',
            'vname' => 'LBL_NAME',
            'type' => 'name',
            'dbType' => 'varchar',
            'len' => 255,
            'unified_search' => true,
            'full_text_search' => array('boost' => 3),
            'required' => true,
            'importable' => 'required',
            'comment' => 'Order name/title'
        ),
        'order_number' => array(
            'name' => 'order_number',
            'vname' => 'LBL_ORDER_NUMBER',
            'type' => 'varchar',
            'len' => 50,
            'required' => true,
            'importable' => 'required',
            'duplicate_merge' => 'disabled',
            'comment' => 'Auto-generated order number (ORD-000001)',
            'unified_search' => true
        ),
        'order_date' => array(
            'name' => 'order_date',
            'vname' => 'LBL_ORDER_DATE',
            'type' => 'date',
            'required' => true,
            'importable' => 'required',
            'comment' => 'Date when order was placed'
        ),
        'status' => array(
            'name' => 'status',
            'vname' => 'LBL_STATUS',
            'type' => 'enum',
            'options' => 'order_status_list',
            'len' => 100,
            'default' => 'Draft',
            'audited' => true,
            'required' => true,
            'comment' => 'Order status (Draft, Confirmed, Processing, Shipped, Completed, Cancelled)'
        ),
        // Account relationship
        'account_id' => array(
            'name' => 'account_id',
            'vname' => 'LBL_ACCOUNT_ID',
            'type' => 'id',
            'required' => true,
            'reportable' => false,
            'comment' => 'Foreign key to Accounts'
        ),
        'account_name' => array(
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
            'required' => true
        ),
        'accounts' => array(
            'name' => 'accounts',
            'type' => 'link',
            'relationship' => 'accounts_orders',
            'source' => 'non-db',
            'vname' => 'LBL_ACCOUNT',
        ),
        // Contact relationship
        'contact_id' => array(
            'name' => 'contact_id',
            'vname' => 'LBL_CONTACT_ID',
            'type' => 'id',
            'reportable' => false,
            'comment' => 'Foreign key to Contacts'
        ),
        'contact_name' => array(
            'name' => 'contact_name',
            'rname' => 'name',
            'id_name' => 'contact_id',
            'vname' => 'LBL_CONTACT_NAME',
            'type' => 'relate',
            'link' => 'contacts',
            'table' => 'contacts',
            'module' => 'Contacts',
            'source' => 'non-db',
            'len' => 255
        ),
        'contacts' => array(
            'name' => 'contacts',
            'type' => 'link',
            'relationship' => 'contacts_orders',
            'source' => 'non-db',
            'vname' => 'LBL_CONTACT',
        ),
        // Quote relationship
        'quote_id' => array(
            'name' => 'quote_id',
            'vname' => 'LBL_QUOTE_ID',
            'type' => 'id',
            'reportable' => false,
            'comment' => 'Foreign key to Quotes (if converted from quote)'
        ),
        'quote_name' => array(
            'name' => 'quote_name',
            'rname' => 'name',
            'id_name' => 'quote_id',
            'vname' => 'LBL_QUOTE_NAME',
            'type' => 'relate',
            'link' => 'quotes',
            'table' => 'quotes',
            'module' => 'Quotes',
            'source' => 'non-db',
            'len' => 255
        ),
        'quotes' => array(
            'name' => 'quotes',
            'type' => 'link',
            'relationship' => 'quotes_orders',
            'source' => 'non-db',
            'vname' => 'LBL_QUOTE',
        ),
        // Financial Fields
        'currency_id' => array(
            'name' => 'currency_id',
            'vname' => 'LBL_CURRENCY',
            'type' => 'id',
            'dbType' => 'id',
            'required' => false,
            'comment' => 'Currency ID'
        ),
        'exchange_rate' => array(
            'name' => 'exchange_rate',
            'vname' => 'LBL_EXCHANGE_RATE',
            'type' => 'decimal',
            'len' => '10,4',
            'default' => '1.0000',
            'comment' => 'Exchange rate for currency conversion'
        ),
        'subtotal' => array(
            'name' => 'subtotal',
            'vname' => 'LBL_SUBTOTAL',
            'type' => 'currency',
            'len' => '26,6',
            'default' => '0.00',
            'comment' => 'Sum of all line items before discounts and taxes'
        ),
        'discount_amount' => array(
            'name' => 'discount_amount',
            'vname' => 'LBL_DISCOUNT_AMOUNT',
            'type' => 'currency',
            'len' => '26,6',
            'default' => '0.00',
            'comment' => 'Total discount amount'
        ),
        'discount_percent' => array(
            'name' => 'discount_percent',
            'vname' => 'LBL_DISCOUNT_PERCENT',
            'type' => 'decimal',
            'len' => '5,2',
            'default' => '0.00',
            'comment' => 'Discount percentage (if applicable)'
        ),
        'tax_amount' => array(
            'name' => 'tax_amount',
            'vname' => 'LBL_TAX_AMOUNT',
            'type' => 'currency',
            'len' => '26,6',
            'default' => '0.00',
            'comment' => 'Total tax amount'
        ),
        'shipping_cost' => array(
            'name' => 'shipping_cost',
            'vname' => 'LBL_SHIPPING_COST',
            'type' => 'currency',
            'len' => '26,6',
            'default' => '0.00',
            'comment' => 'Shipping and handling costs'
        ),
        'total_amount' => array(
            'name' => 'total_amount',
            'vname' => 'LBL_TOTAL_AMOUNT',
            'type' => 'currency',
            'len' => '26,6',
            'required' => true,
            'default' => '0.00',
            'comment' => 'Total order amount (subtotal - discount + tax + shipping)'
        ),
        'paid_amount' => array(
            'name' => 'paid_amount',
            'vname' => 'LBL_PAID_AMOUNT',
            'type' => 'currency',
            'len' => '26,6',
            'default' => '0.00',
            'comment' => 'Amount already paid'
        ),
        'balance_due' => array(
            'name' => 'balance_due',
            'vname' => 'LBL_BALANCE_DUE',
            'type' => 'currency',
            'len' => '26,6',
            'default' => '0.00',
            'comment' => 'Remaining balance to be paid'
        ),
        // Payment & Shipping
        'payment_terms' => array(
            'name' => 'payment_terms',
            'vname' => 'LBL_PAYMENT_TERMS',
            'type' => 'enum',
            'options' => 'payment_terms_list',
            'len' => 100,
            'default' => 'Net 30',
            'comment' => 'Payment terms (Net 30, Net 60, etc.)'
        ),
        'payment_status' => array(
            'name' => 'payment_status',
            'vname' => 'LBL_PAYMENT_STATUS',
            'type' => 'enum',
            'options' => 'payment_status_list',
            'len' => 100,
            'default' => 'Unpaid',
            'audited' => true,
            'comment' => 'Payment status (Unpaid, Partially Paid, Paid)'
        ),
        'shipping_method' => array(
            'name' => 'shipping_method',
            'vname' => 'LBL_SHIPPING_METHOD',
            'type' => 'enum',
            'options' => 'shipping_method_list',
            'len' => 100,
            'comment' => 'Shipping method'
        ),
        'delivery_address' => array(
            'name' => 'delivery_address',
            'vname' => 'LBL_DELIVERY_ADDRESS',
            'type' => 'text',
            'comment' => 'Delivery address'
        ),
        'billing_address' => array(
            'name' => 'billing_address',
            'vname' => 'LBL_BILLING_ADDRESS',
            'type' => 'text',
            'comment' => 'Billing address'
        ),
        // Dates
        'expected_delivery_date' => array(
            'name' => 'expected_delivery_date',
            'vname' => 'LBL_EXPECTED_DELIVERY_DATE',
            'type' => 'date',
            'comment' => 'Expected delivery date'
        ),
        'actual_delivery_date' => array(
            'name' => 'actual_delivery_date',
            'vname' => 'LBL_ACTUAL_DELIVERY_DATE',
            'type' => 'date',
            'audited' => true,
            'comment' => 'Actual delivery date'
        ),
        // Additional Fields
        'customer_po' => array(
            'name' => 'customer_po',
            'vname' => 'LBL_CUSTOMER_PO',
            'type' => 'varchar',
            'len' => 100,
            'comment' => 'Customer Purchase Order number'
        ),
        'sales_rep' => array(
            'name' => 'sales_rep',
            'vname' => 'LBL_SALES_REP',
            'type' => 'varchar',
            'len' => 100,
            'comment' => 'Sales representative name'
        ),
        'department' => array(
            'name' => 'department',
            'vname' => 'LBL_DEPARTMENT',
            'type' => 'enum',
            'options' => 'department_list',
            'len' => 100,
            'comment' => 'Department (FA, ME, etc.)'
        ),
        'notes' => array(
            'name' => 'notes',
            'vname' => 'LBL_NOTES',
            'type' => 'text',
            'comment' => 'Customer-visible notes'
        ),
        'internal_notes' => array(
            'name' => 'internal_notes',
            'vname' => 'LBL_INTERNAL_NOTES',
            'type' => 'text',
            'comment' => 'Internal notes (not visible to customer)'
        ),
        // Standard Fields
        'date_entered' => array(
            'name' => 'date_entered',
            'vname' => 'LBL_DATE_ENTERED',
            'type' => 'datetime',
            'required' => true,
            'comment' => 'Date record created'
        ),
        'date_modified' => array(
            'name' => 'date_modified',
            'vname' => 'LBL_DATE_MODIFIED',
            'type' => 'datetime',
            'required' => true,
            'comment' => 'Date record last modified'
        ),
        'created_by' => array(
            'name' => 'created_by',
            'vname' => 'LBL_CREATED',
            'type' => 'assigned_user_name',
            'table' => 'users',
            'isnull' => 'false',
            'dbType' => 'id',
            'comment' => 'User who created record'
        ),
        'modified_user_id' => array(
            'name' => 'modified_user_id',
            'rname' => 'user_name',
            'id_name' => 'modified_user_id',
            'vname' => 'LBL_MODIFIED',
            'type' => 'assigned_user_name',
            'table' => 'users',
            'isnull' => 'false',
            'dbType' => 'id',
            'comment' => 'User who last modified record'
        ),
        'assigned_user_id' => array(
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
            'duplicate_merge' => 'disabled'
        ),
        'assigned_user_name' => array(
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
            'duplicate_merge' => 'disabled'
        ),
        'assigned_user_link' => array(
            'name' => 'assigned_user_link',
            'type' => 'link',
            'relationship' => 'orders_assigned_user',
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
        'deleted' => array(
            'name' => 'deleted',
            'vname' => 'LBL_DELETED',
            'type' => 'bool',
            'default' => '0',
            'reportable' => false,
            'comment' => 'Record deletion indicator'
        ),
        // Line Items Subpanel
        'line_items' => array(
            'name' => 'line_items',
            'type' => 'link',
            'relationship' => 'orders_line_items',
            'module' => 'OrdersLineItems',
            'bean_name' => 'OrdersLineItems',
            'source' => 'non-db',
            'vname' => 'LBL_LINE_ITEMS',
        ),
    ),
    'indices' => array(
        array(
            'name' => 'idx_orders_pk',
            'type' => 'primary',
            'fields' => array('id')
        ),
        array(
            'name' => 'idx_orders_number',
            'type' => 'index',
            'fields' => array('order_number')
        ),
        array(
            'name' => 'idx_orders_status',
            'type' => 'index',
            'fields' => array('status')
        ),
        array(
            'name' => 'idx_orders_account',
            'type' => 'index',
            'fields' => array('account_id')
        ),
        array(
            'name' => 'idx_orders_date',
            'type' => 'index',
            'fields' => array('order_date')
        ),
        array(
            'name' => 'idx_orders_deleted',
            'type' => 'index',
            'fields' => array('deleted')
        ),
    ),
    'relationships' => array(
        'orders_assigned_user' => array(
            'lhs_module' => 'Users',
            'lhs_table' => 'users',
            'lhs_key' => 'id',
            'rhs_module' => 'Orders',
            'rhs_table' => 'orders',
            'rhs_key' => 'assigned_user_id',
            'relationship_type' => 'one-to-many'
        ),
    ),
);

VardefManager::createVardef('Orders', 'Orders');
?>
