<?php
if(!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

function display_order_line_items($focus, $field, $value, $view) {
    // 只有在“编辑”或“新建”视图下才显示输入框
   if ($view == 'EditView') {
        global $db;
        $order_id = $focus->id; // 获取当前订单ID（如果是新建，这里是空的）

        $html = '<div style="width:100%; overflow-x:auto;">';
        $html .= '<table id="lineItemsTable" class="list view" style="width:100%; text-align:left;">';
        $html .= '<thead><tr style="background-color:#eee;">';
        $html .= '<th>产品名称</th>';
        $html .= '<th>数量</th>';
        $html .= '<th>单价</th>';
        $html .= '<th>税率(%)</th>';
        $html .= '<th>行总价</th>';
        $html .= '<th>操作</th>';
        $html .= '</tr></thead>';
        
        $html .= '<tbody id="lineItemsBody">';
        
        $row_count = 0; // 记录当前渲染了多少行

        // 如果 order_id 存在，说明是在“编辑”旧订单，去数据库查数据
        if (!empty($order_id)) {
            $query = "SELECT * FROM sal_orders_line_items WHERE order_id = '{$order_id}' AND deleted = 0 ORDER BY line_number ASC";
            $result = $db->query($query);
            
            while ($row = $db->fetchByAssoc($result)) {
                $pid = htmlspecialchars($row['product_id'] ?? '');
                $pname = htmlspecialchars($row['product_name'] ?? '');
                $qty = sprintf("%.2f", $row['quantity']);
                $price = sprintf("%.2f", $row['unit_price']);
                $tax = sprintf("%.2f", $row['tax_percent']);
                $total = sprintf("%.2f", $row['line_total']);
                
                $html .= '<tr id="row_' . $row_count . '">';
                $html .= '<td>';
                $html .= '<input type="hidden" name="product_id[' . $row_count . ']" id="product_id_' . $row_count . '" value="' . $pid . '">';
                $html .= '<input type="text" name="product_name[' . $row_count . ']" id="product_name_' . $row_count . '" value="' . $pname . '" readonly style="width:150px; background-color:#f5f5f5; border: 1px solid #ccc;"> ';
                $html .= '<button type="button" class="button btnSelectProduct" data-row="' . $row_count . '">选择产品</button>';
                $html .= '</td>';
                $html .= '<td><input type="text" name="quantity[' . $row_count . ']" id="quantity_' . $row_count . '" value="' . $qty . '" class="line_calc" style="width:60px;"></td>';
                $html .= '<td><input type="text" name="unit_price[' . $row_count . ']" id="unit_price_' . $row_count . '" value="' . $price . '" class="line_calc" style="width:100px;"></td>';
                $html .= '<td><input type="text" name="tax_percent[' . $row_count . ']" id="tax_percent_' . $row_count . '" value="' . $tax . '" class="line_calc" style="width:60px;"></td>';
                $html .= '<td><input type="text" name="line_total[' . $row_count . ']" id="line_total_' . $row_count . '" value="' . $total . '" readonly style="width:100px; background-color:#f5f5f5;"></td>';
                $html .= '<td><button type="button" class="button btnDelLine" data-row="' . $row_count . '">删除</button></td>';
                $html .= '</tr>';
                
                $row_count++;
            }
        }

        // 如果是“新建”订单，或者旧订单里一行产品都没有，就默认给一个空行
        if ($row_count == 0) {
            $html .= '<tr id="row_0">';
            $html .= '<td>';
            $html .= '<input type="hidden" name="product_id[0]" id="product_id_0" value="">';
            $html .= '<input type="text" name="product_name[0]" id="product_name_0" value="" readonly style="width:150px; background-color:#f5f5f5; border: 1px solid #ccc;"> ';
            $html .= '<button type="button" class="button btnSelectProduct" data-row="0">选择产品</button>';
            $html .= '</td>';
            $html .= '<td><input type="text" name="quantity[0]" id="quantity_0" value="1" class="line_calc" style="width:60px;"></td>';
            $html .= '<td><input type="text" name="unit_price[0]" id="unit_price_0" value="0.00" class="line_calc" style="width:100px;"></td>';
            $html .= '<td><input type="text" name="tax_percent[0]" id="tax_percent_0" value="0" class="line_calc" style="width:60px;"></td>';
            $html .= '<td><input type="text" name="line_total[0]" id="line_total_0" value="0.00" readonly style="width:100px; background-color:#f5f5f5;"></td>';
            $html .= '<td><button type="button" class="button btnDelLine" data-row="0">删除</button></td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody></table>';
        $html .= '<br><button type="button" class="button" id="btnAddLine">+ 添加产品行</button>';
        $html .= '</div>';
        
        // 记得带上时间戳防止缓存
        $html .= '<script type="text/javascript" src="custom/modules/SAL_Orders/line_items.js?v=' . time() . '"></script>';
        
        return $html;
    } else {
        // --- DetailView (详情视图) 只读展示逻辑 ---
        global $db;
        $order_id = $focus->id; // 获取当前正在查看的订单 ID

        $html = '<div style="width:100%; overflow-x:auto;">';
        $html .= '<table class="list view" style="width:100%; text-align:left;">';
        
        // 表头
        $html .= '<thead><tr style="background-color:#eee;">';
        $html .= '<th>产品名称</th>';
        $html .= '<th>数量</th>';
        $html .= '<th>单价</th>';
        $html .= '<th>税率(%)</th>';
        $html .= '<th>行总价</th>';
        $html .= '</tr></thead>';
        $html .= '<tbody>';

        if (!empty($order_id)) {
            // 去我们建的子表里，把这个订单的所有明细查出来 (排除已删除的)
            $query = "SELECT * FROM sal_orders_line_items WHERE order_id = '{$order_id}' AND deleted = 0 ORDER BY line_number ASC";
            $result = $db->query($query);
            
            $has_items = false;
            // 循环输出每一行数据
            while ($row = $db->fetchByAssoc($result)) {
                $has_items = true;
                $html .= '<tr>';
                $html .= '<td>' . htmlspecialchars($row['product_name']) . '</td>';
                // 格式化为两位小数
                $html .= '<td>' . htmlspecialchars(sprintf("%.2f", $row['quantity'])) . '</td>';
                $html .= '<td>' . htmlspecialchars(sprintf("%.2f", $row['unit_price'])) . '</td>';
                $html .= '<td>' . htmlspecialchars(sprintf("%.2f", $row['tax_percent'])) . '</td>';
                $html .= '<td>' . htmlspecialchars(sprintf("%.2f", $row['line_total'])) . '</td>';
                $html .= '</tr>';
            }
            
            if (!$has_items) {
                $html .= '<tr><td colspan="5" style="text-align:center;">暂无产品明细</td></tr>';
            }
        } else {
             $html .= '<tr><td colspan="5" style="text-align:center;">暂无数据</td></tr>';
        }

        $html .= '</tbody></table></div>';
        
        return $html;
    }
}