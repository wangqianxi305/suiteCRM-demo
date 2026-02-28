<?php
 // created: 2026-02-24 09:49:41
$layout_defs["SAL_Orders"]["subpanel_setup"]['sal_orders_accounts'] = array (
  'order' => 100,
  'module' => 'Accounts',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_SAL_ORDERS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'get_subpanel_data' => 'sal_orders_accounts',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);
