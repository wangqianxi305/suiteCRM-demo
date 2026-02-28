<?php 
 //WARNING: The contents of this file are auto-generated


// 告诉系统：这是一个自定义函数渲染的字段
$dictionary['SAL_Orders']['fields']['line_items'] = array(
    'name' => 'line_items',
    'vname' => 'LBL_LINE_ITEMS',
    'type' => 'function', // 关键点：这是一个函数类型的字段
    'source' => 'non-db', // 不存入主表数据库
    'function' => array(
        'name' => 'display_order_line_items', // 将要调用的函数名
        'returns' => 'html',
        'include' => 'custom/modules/SAL_Orders/Line_Items.php' // 函数所在的文件路径
    ),
);

// created: 2026-02-24 09:49:41
$dictionary["SAL_Orders"]["fields"]["sal_orders_accounts"] = array (
  'name' => 'sal_orders_accounts',
  'type' => 'link',
  'relationship' => 'sal_orders_accounts',
  'source' => 'non-db',
  'module' => 'Accounts',
  'bean_name' => 'Account',
  'side' => 'right',
  'vname' => 'LBL_SAL_ORDERS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
);


// created: 2026-02-24 09:49:41
$dictionary["SAL_Orders"]["fields"]["sal_orders_contacts"] = array (
  'name' => 'sal_orders_contacts',
  'type' => 'link',
  'relationship' => 'sal_orders_contacts',
  'source' => 'non-db',
  'module' => 'Contacts',
  'bean_name' => 'Contact',
  'side' => 'right',
  'vname' => 'LBL_SAL_ORDERS_CONTACTS_FROM_CONTACTS_TITLE',
);

?>