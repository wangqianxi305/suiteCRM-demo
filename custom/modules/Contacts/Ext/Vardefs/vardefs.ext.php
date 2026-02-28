<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2026-02-24 09:49:41
$dictionary["Contact"]["fields"]["sal_orders_contacts"] = array (
  'name' => 'sal_orders_contacts',
  'type' => 'link',
  'relationship' => 'sal_orders_contacts',
  'source' => 'non-db',
  'module' => 'SAL_Orders',
  'bean_name' => false,
  'vname' => 'LBL_SAL_ORDERS_CONTACTS_FROM_SAL_ORDERS_TITLE',
  'id_name' => 'sal_orders_contactssal_orders_ida',
);
$dictionary["Contact"]["fields"]["sal_orders_contacts_name"] = array (
  'name' => 'sal_orders_contacts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_SAL_ORDERS_CONTACTS_FROM_SAL_ORDERS_TITLE',
  'save' => true,
  'id_name' => 'sal_orders_contactssal_orders_ida',
  'link' => 'sal_orders_contacts',
  'table' => 'sal_orders',
  'module' => 'SAL_Orders',
  'rname' => 'name',
);
$dictionary["Contact"]["fields"]["sal_orders_contactssal_orders_ida"] = array (
  'name' => 'sal_orders_contactssal_orders_ida',
  'type' => 'link',
  'relationship' => 'sal_orders_contacts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_SAL_ORDERS_CONTACTS_FROM_CONTACTS_TITLE',
);


 // created: 2026-02-24 07:57:05
$dictionary['Contact']['fields']['jjwg_maps_address_c']['inline_edit']=1;

 

 // created: 2026-02-24 07:57:05
$dictionary['Contact']['fields']['jjwg_maps_geocode_status_c']['inline_edit']=1;

 

 // created: 2026-02-24 07:57:05
$dictionary['Contact']['fields']['jjwg_maps_lat_c']['inline_edit']=1;

 

 // created: 2026-02-24 07:57:04
$dictionary['Contact']['fields']['jjwg_maps_lng_c']['inline_edit']=1;

 
?>