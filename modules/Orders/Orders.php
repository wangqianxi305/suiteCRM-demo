<?php
/**
 * Orders Module - Custom SuiteCRM Module
 * Main Bean Class
 */

if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class Orders extends SugarBean
{
    public $table_name = "orders";
    public $module_dir = 'Orders';
    public $object_name = 'Orders';
    public $module_name = 'Orders';
    
    public $new_schema = true;
    public $disable_row_level_security = false;
    public $importable = true;
    public $tracker_visibility = true;
    
    // Audit
    public $audited = true;
    
    // Field definitions (from vardefs.php)
    public $id;
    public $name;
    public $order_number;
    public $order_date;
    public $status;
    public $account_id;
    public $account_name;
    public $contact_id;
    public $contact_name;
    public $quote_id;
    public $currency_id;
    public $exchange_rate;
    public $subtotal;
    public $discount_amount;
    public $discount_percent;
    public $tax_amount;
    public $shipping_cost;
    public $total_amount;
    public $paid_amount;
    public $balance_due;
    public $payment_terms;
    public $payment_status;
    public $shipping_method;
    public $delivery_address;
    public $billing_address;
    public $expected_delivery_date;
    public $actual_delivery_date;
    public $customer_po;
    public $sales_rep;
    public $department;
    public $notes;
    public $internal_notes;
    public $date_entered;
    public $date_modified;
    public $created_by;
    public $modified_user_id;
    public $assigned_user_id;
    public $assigned_user_name;
    public $deleted;
    
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Override save to auto-generate order number
     */
    public function save($check_notify = false)
    {
        if (empty($this->order_number)) {
            $this->order_number = $this->generateOrderNumber();
        }
        
        // Recalculate totals
        $this->recalculateTotals();
        
        return parent::save($check_notify);
    }
    
    /**
     * Generate sequential order number
     */
    protected function generateOrderNumber()
    {
        global $db;
        
        $query = "SELECT MAX(CAST(SUBSTRING(order_number, 5) AS UNSIGNED)) as max_num 
                  FROM {$this->table_name} 
                  WHERE order_number LIKE 'ORD-%' 
                  AND deleted = 0";
        
        $result = $db->query($query);
        $row = $db->fetchByAssoc($result);
        
        $next_num = ($row && $row['max_num']) ? intval($row['max_num']) + 1 : 1;
        
        return 'ORD-' . str_pad($next_num, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Recalculate order totals from line items
     */
    public function recalculateTotals()
    {
        global $db;
        
        if (empty($this->id)) {
            return;
        }
        
        $query = "SELECT 
                    SUM(quantity * unit_price) as subtotal,
                    SUM((quantity * unit_price) * (discount_percent / 100)) as total_discount,
                    SUM(((quantity * unit_price) - ((quantity * unit_price) * (discount_percent / 100))) * (tax_percent / 100)) as total_tax
                  FROM orders_line_items
                  WHERE order_id = '{$this->id}' AND deleted = 0";
        
        $result = $db->query($query);
        $row = $db->fetchByAssoc($result);
        
        if ($row) {
            $this->subtotal = floatval($row['subtotal']);
            $this->discount_amount = floatval($row['total_discount']);
            $this->tax_amount = floatval($row['total_tax']);
            $this->shipping_cost = floatval($this->shipping_cost);
            
            $this->total_amount = $this->subtotal - $this->discount_amount + $this->tax_amount + $this->shipping_cost;
            $this->balance_due = $this->total_amount - floatval($this->paid_amount);
        }
    }
    
    /**
     * Convert quote to order
     */
    public function convertFromQuote($quote_id)
    {
        if (empty($quote_id)) {
            return false;
        }
        
        $quote = BeanFactory::retrieveBean('Quotes', $quote_id);
        if (empty($quote)) {
            return false;
        }
        
        // Copy quote data
        $this->account_id = $quote->billing_account_id;
        $this->contact_id = $quote->billing_contact_id;
        $this->quote_id = $quote_id;
        $this->payment_terms = $quote->payment_terms;
        $this->sales_rep = $quote->assigned_user_name;
        $this->status = 'Draft';
        $this->order_date = date('Y-m-d');
        $this->name = 'Order from ' . $quote->name;
        $this->notes = 'Converted from Quote: ' . $quote->name;
        
        // Save order first
        $this->save();
        
        // Copy line items
        $this->copyLineItems($quote_id);
        
        // Update quote status
        $quote->quote_stage = 'Converted';
        $quote->save();
        
        return true;
    }
    
    /**
     * Copy line items from quote
     */
    protected function copyLineItems($quote_id)
    {
        global $db;
        
        $query = "SELECT * FROM products_quotes 
                  WHERE quote_id = '{$quote_id}' AND deleted = 0";
        
        $result = $db->query($query);
        
        while ($row = $db->fetchByAssoc($result)) {
            $line = BeanFactory::newBean('OrdersLineItems');
            $line->order_id = $this->id;
            $line->product_name = $row['name'];
            $line->description = $row['description'];
            $line->quantity = $row['quantity'];
            $line->unit_price = $row['cost_price'];
            $line->discount_percent = $row['discount'];
            $line->tax_percent = $row['tax'];
            $line->save();
        }
        
        // Recalculate totals after adding line items
        $this->recalculateTotals();
        $this->save();
    }
    
    /**
     * Get line items
     */
    public function getLineItems()
    {
        global $db;
        
        $query = "SELECT * FROM orders_line_items 
                  WHERE order_id = '{$this->id}' AND deleted = 0
                  ORDER BY line_number";
        
        $result = $db->query($query);
        $items = array();
        
        while ($row = $db->fetchByAssoc($result)) {
            $items[] = $row;
        }
        
        return $items;
    }
}
?>
