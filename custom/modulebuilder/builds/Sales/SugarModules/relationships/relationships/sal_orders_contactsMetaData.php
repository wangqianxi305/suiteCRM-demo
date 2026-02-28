<?php
// created: 2026-02-24 09:49:41
$dictionary["sal_orders_contacts"] = array (
  'true_relationship_type' => 'one-to-many',
  'relationships' => 
  array (
    'sal_orders_contacts' => 
    array (
      'lhs_module' => 'SAL_Orders',
      'lhs_table' => 'sal_orders',
      'lhs_key' => 'id',
      'rhs_module' => 'Contacts',
      'rhs_table' => 'contacts',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'sal_orders_contacts_c',
      'join_key_lhs' => 'sal_orders_contactssal_orders_ida',
      'join_key_rhs' => 'sal_orders_contactscontacts_idb',
    ),
  ),
  'table' => 'sal_orders_contacts_c',
  'fields' => 
  array (
    0 => 
    array (
      'name' => 'id',
      'type' => 'varchar',
      'len' => 36,
    ),
    1 => 
    array (
      'name' => 'date_modified',
      'type' => 'datetime',
    ),
    2 => 
    array (
      'name' => 'deleted',
      'type' => 'bool',
      'len' => '1',
      'default' => '0',
      'required' => true,
    ),
    3 => 
    array (
      'name' => 'sal_orders_contactssal_orders_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'sal_orders_contactscontacts_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'sal_orders_contactsspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'sal_orders_contacts_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'sal_orders_contactssal_orders_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'sal_orders_contacts_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'sal_orders_contactscontacts_idb',
      ),
    ),
  ),
);