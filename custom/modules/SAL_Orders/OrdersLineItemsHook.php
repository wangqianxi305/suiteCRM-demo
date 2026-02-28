<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class OrdersLineItemsHook {
    
    public function saveLineItems($bean, $event, $arguments) {
        if(!isset($_POST['product_name']) || empty($_POST['product_name'])) {
            return;
        }

        global $db;
        $order_id = $bean->id;

        $db->query("UPDATE sal_orders_line_items SET deleted = 1 WHERE order_id = '{$order_id}'");

        $product_ids = isset($_POST['product_id']) ? $_POST['product_id'] : array();
        $product_names = $_POST['product_name'];
        $quantities = isset($_POST['quantity']) ? $_POST['quantity'] : array();
        $unit_prices = isset($_POST['unit_price']) ? $_POST['unit_price'] : array();
        $tax_percents = isset($_POST['tax_percent']) ? $_POST['tax_percent'] : array();
        $line_totals = isset($_POST['line_total']) ? $_POST['line_total'] : array();

        // 🌟 新增：排序序号计数器
        $line_number = 1; 

        foreach($product_names as $key => $name) {
            if(empty($name)) continue; 

            $id = create_guid(); 
            
            $pid = isset($product_ids[$key]) ? $product_ids[$key] : '';
            $qty = isset($quantities[$key]) ? $quantities[$key] : 0;
            $price = isset($unit_prices[$key]) ? $unit_prices[$key] : 0;
            $tax = isset($tax_percents[$key]) ? $tax_percents[$key] : 0;
            $total = isset($line_totals[$key]) ? $line_totals[$key] : 0;

            $safe_pid = empty($pid) ? "NULL" : "'" . $db->quote($pid) . "'";
            $safe_name = "'" . $db->quote($name) . "'";
            $safe_qty = "'" . $db->quote($qty) . "'";
            $safe_price = "'" . $db->quote($price) . "'";
            $safe_tax = "'" . $db->quote($tax) . "'";
            $safe_total = "'" . $db->quote($total) . "'";

            // 🌟 修改：SQL 中加入 line_number 字段
            $sql = "INSERT INTO sal_orders_line_items 
                    (id, order_id, product_id, product_name, quantity, unit_price, tax_percent, line_total, line_number, deleted) 
                    VALUES 
                    ('{$id}', '{$order_id}', {$safe_pid}, {$safe_name}, {$safe_qty}, {$safe_price}, {$safe_tax}, {$safe_total}, {$line_number}, 0)";
            
            $db->query($sql);
            
            // 🌟 新增：每存完一行，序号自动加 1
            $line_number++; 
        }
    }
}