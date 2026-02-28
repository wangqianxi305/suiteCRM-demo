<?php
/**
 * 合并后的 SAL_Orders 模块 Vardefs
 */

$dictionary['SAL_Orders'] = array(
    'table' => 'sal_orders',
    'audited' => true,
    'inline_edit' => true,
    'duplicate_merge' => true,
    'fields' => array (
        // --- 下面是系统之前生成的字段 ---
        'order_number' => array (
            'required' => true, // 改为必填
            'name' => 'order_number',
            'vname' => 'LBL_ORDER_NUMBER',
            'type' => 'varchar',
            'len' => '50',
            'importable' => 'required',
            'duplicate_merge' => 'disabled',
            'unified_search' => true,
        ),
        'order_date' => array (
            'required' => true,
            'name' => 'order_date',
            'vname' => 'LBL_ORDER_DATE',
            'type' => 'date',
            'importable' => 'required',
        ),
        'status' => array (
            'required' => true,
            'name' => 'status',
            'vname' => 'LBL_STATUS',
            'type' => 'enum',
            'options' => 'order_status_list',
            'len' => 100,
            'default' => 'Draft',
            'audited' => true,
        ),
        'total_amount' => array (
            'required' => true,
            'name' => 'total_amount',
            'vname' => 'LBL_TOTAL_AMOUNT',
            'type' => 'currency',
            'len' => 26,
            'precision' => 6,
        ),
        'currency_id' => array (
            'required' => false,
            'name' => 'currency_id',
            'vname' => 'LBL_CURRENCY',
            'type' => 'currency_id',
            'dbType' => 'id',
            'len' => 36,
            'function' => array ('name' => 'getCurrencyDropDown', 'returns' => 'html'),
        ),

        // --- 下面是原版嫁接进来的核心业务字段 ---
        'account_id' => array('name' => 'account_id', 'vname' => 'LBL_ACCOUNT_ID', 'type' => 'id', 'required' => true, 'reportable' => false),
        'account_name' => array('name' => 'account_name', 'rname' => 'name', 'id_name' => 'account_id', 'vname' => 'LBL_ACCOUNT_NAME', 'type' => 'relate', 'link' => 'accounts', 'table' => 'accounts', 'module' => 'Accounts', 'source' => 'non-db', 'len' => 255, 'required' => true),
        'accounts' => array('name' => 'accounts', 'type' => 'link', 'relationship' => 'accounts_orders', 'source' => 'non-db', 'vname' => 'LBL_ACCOUNT'),
        
        'contact_id' => array('name' => 'contact_id', 'vname' => 'LBL_CONTACT_ID', 'type' => 'id', 'reportable' => false),
        'contact_name' => array('name' => 'contact_name', 'rname' => 'name', 'id_name' => 'contact_id', 'vname' => 'LBL_CONTACT_NAME', 'type' => 'relate', 'link' => 'contacts', 'table' => 'contacts', 'module' => 'Contacts', 'source' => 'non-db', 'len' => 255),
        'contacts' => array('name' => 'contacts', 'type' => 'link', 'relationship' => 'contacts_orders', 'source' => 'non-db', 'vname' => 'LBL_CONTACT'),
        
        'quote_id' => array('name' => 'quote_id', 'vname' => 'LBL_QUOTE_ID', 'type' => 'id', 'reportable' => false),
        'quote_name' => array('name' => 'quote_name', 'rname' => 'name', 'id_name' => 'quote_id', 'vname' => 'LBL_QUOTE_NAME', 'type' => 'relate', 'link' => 'quotes', 'table' => 'quotes', 'module' => 'Quotes', 'source' => 'non-db', 'len' => 255),
        'quotes' => array('name' => 'quotes', 'type' => 'link', 'relationship' => 'quotes_orders', 'source' => 'non-db', 'vname' => 'LBL_QUOTE'),

        'exchange_rate' => array('name' => 'exchange_rate', 'vname' => 'LBL_EXCHANGE_RATE', 'type' => 'decimal', 'len' => '10,4', 'default' => '1.0000'),
        'subtotal' => array('name' => 'subtotal', 'vname' => 'LBL_SUBTOTAL', 'type' => 'currency', 'len' => '26,6', 'default' => '0.00'),
        'discount_amount' => array('name' => 'discount_amount', 'vname' => 'LBL_DISCOUNT_AMOUNT', 'type' => 'currency', 'len' => '26,6', 'default' => '0.00'),
        'discount_percent' => array('name' => 'discount_percent', 'vname' => 'LBL_DISCOUNT_PERCENT', 'type' => 'decimal', 'len' => '5,2', 'default' => '0.00'),
        'tax_amount' => array('name' => 'tax_amount', 'vname' => 'LBL_TAX_AMOUNT', 'type' => 'currency', 'len' => '26,6', 'default' => '0.00'),
        'shipping_cost' => array('name' => 'shipping_cost', 'vname' => 'LBL_SHIPPING_COST', 'type' => 'currency', 'len' => '26,6', 'default' => '0.00'),
        'paid_amount' => array('name' => 'paid_amount', 'vname' => 'LBL_PAID_AMOUNT', 'type' => 'currency', 'len' => '26,6', 'default' => '0.00'),
        'balance_due' => array('name' => 'balance_due', 'vname' => 'LBL_BALANCE_DUE', 'type' => 'currency', 'len' => '26,6', 'default' => '0.00'),

        'payment_terms' => array('name' => 'payment_terms', 'vname' => 'LBL_PAYMENT_TERMS', 'type' => 'enum', 'options' => 'payment_terms_list', 'len' => 100, 'default' => 'Net 30'),
        'payment_status' => array('name' => 'payment_status', 'vname' => 'LBL_PAYMENT_STATUS', 'type' => 'enum', 'options' => 'payment_status_list', 'len' => 100, 'default' => 'Unpaid', 'audited' => true),
        'shipping_method' => array('name' => 'shipping_method', 'vname' => 'LBL_SHIPPING_METHOD', 'type' => 'enum', 'options' => 'shipping_method_list', 'len' => 100),
        'delivery_address' => array('name' => 'delivery_address', 'vname' => 'LBL_DELIVERY_ADDRESS', 'type' => 'text'),
        'billing_address' => array('name' => 'billing_address', 'vname' => 'LBL_BILLING_ADDRESS', 'type' => 'text'),
        
        'expected_delivery_date' => array('name' => 'expected_delivery_date', 'vname' => 'LBL_EXPECTED_DELIVERY_DATE', 'type' => 'date'),
        'actual_delivery_date' => array('name' => 'actual_delivery_date', 'vname' => 'LBL_ACTUAL_DELIVERY_DATE', 'type' => 'date', 'audited' => true),
        
        'customer_po' => array('name' => 'customer_po', 'vname' => 'LBL_CUSTOMER_PO', 'type' => 'varchar', 'len' => 100),
        'sales_rep' => array('name' => 'sales_rep', 'vname' => 'LBL_SALES_REP', 'type' => 'varchar', 'len' => 100),
        'department' => array('name' => 'department', 'vname' => 'LBL_DEPARTMENT', 'type' => 'enum', 'options' => 'department_list', 'len' => 100),
        'notes' => array('name' => 'notes', 'vname' => 'LBL_NOTES', 'type' => 'text'),
        'internal_notes' => array('name' => 'internal_notes', 'vname' => 'LBL_INTERNAL_NOTES', 'type' => 'text'),

        // 行项目关联关系 (非常关键！)
'line_items' => array(
    'name' => 'line_items',
    'vname' => 'LBL_LINE_ITEMS',
    'type' => 'function',  // 强制指定为函数生成类型
    'source' => 'non-db',
    'studio' => 'visible', // 关键破局点：强制要求系统在 Studio 工具箱里显示它！
    'function' => array(
        'name' => 'display_order_line_items',
        'returns' => 'html',
        'include' => 'custom/modules/SAL_Orders/Line_Items.php' 
    ),
),    ),
    'indices' => array (
        array('name' => 'idx_sal_orders_number', 'type' => 'index', 'fields' => array('order_number')),
        array('name' => 'idx_sal_orders_status', 'type' => 'index', 'fields' => array('status')),
        array('name' => 'idx_sal_orders_account', 'type' => 'index', 'fields' => array('account_id')),
    ),
    'relationships' => array (
    ),
    'optimistic_locking' => true,
    'unified_search' => true,
);

if (!class_exists('VardefManager')) {
    require_once('include/SugarObjects/VardefManager.php');
}

VardefManager::createVardef('SAL_Orders', 'SAL_Orders', array('basic','assignable','security_groups'));