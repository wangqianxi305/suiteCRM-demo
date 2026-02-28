<?php
/**
 * Orders Module - Dropdown Lists
 */

if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

// Order Status
$app_list_strings['order_status_list'] = array(
    '' => '',
    'Draft' => 'Draft',
    'Confirmed' => 'Confirmed',
    'Processing' => 'Processing',
    'Shipped' => 'Shipped',
    'Completed' => 'Completed',
    'Cancelled' => 'Cancelled',
);

// Payment Status
$app_list_strings['payment_status_list'] = array(
    '' => '',
    'Unpaid' => 'Unpaid',
    'Partially Paid' => 'Partially Paid',
    'Paid' => 'Paid',
    'Refunded' => 'Refunded',
);

// Payment Terms
$app_list_strings['payment_terms_list'] = array(
    '' => '',
    'Net 30' => 'Net 30',
    'Net 60' => 'Net 60',
    'Net 90' => 'Net 90',
    'Due on Receipt' => 'Due on Receipt',
    'Cash on Delivery' => 'Cash on Delivery',
    '2/10 Net 30' => '2/10 Net 30',
    'Prepaid' => 'Prepaid',
);

// Shipping Method
$app_list_strings['shipping_method_list'] = array(
    '' => '',
    'Ground' => 'Ground',
    'Express' => 'Express',
    'Next Day' => 'Next Day',
    '2-Day' => '2-Day',
    'International' => 'International',
    'Pickup' => 'Pickup',
    'Freight' => 'Freight',
);

// Department
$app_list_strings['department_list'] = array(
    '' => '',
    'FA' => 'FA',
    'ME' => 'ME',
    'MV' => 'MV',
    'CT' => 'CT',
);

// Module Menu Entry
$app_list_strings['moduleList']['Orders'] = 'Orders';
$app_list_strings['moduleListSingular']['Orders'] = 'Order';
?>
