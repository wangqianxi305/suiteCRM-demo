$(document).ready(function() {

    // 1. 【选择产品】按钮弹窗逻辑 (SuiteCRM 原生 Popup 接口)
    $('#lineItemsBody').off('click', '.btnSelectProduct').on('click', '.btnSelectProduct', function() {
        var rowNum = $(this).data('row');
        
        // 配置传递给弹窗的参数
        var popupRequestData = {
            "call_back_function": "setProductReturn", // 选中后回调的系统级函数名
            "form_name": "EditView",
            "field_to_name_array": {
                "id": "product_id_" + rowNum,
                "name": "product_name_" + rowNum,
                "price": "unit_price_" + rowNum // 将产品的 price 赋给我们的 unit_price
            },
            "passthru_data": {
                "row": rowNum // 把行号传进去，等下回调时拿出来用
            }
        };
        // 召唤系统弹窗 (目标模块是 AOS_Products)
        open_popup('AOS_Products', 600, 400, '', true, false, popupRequestData);
    });

    // 2. 接收弹窗返回数据的回调函数 (必须挂在 window 下让系统能找到)
    window.setProductReturn = function(popupReplyData) {
        var name_to_value_array = popupReplyData.name_to_value_array;
        var rowNum = popupReplyData.passthru_data.row;

        // 自动填入 ID、名称、单价
        $('#product_id_' + rowNum).val(name_to_value_array['product_id_' + rowNum]);
        $('#product_name_' + rowNum).val(name_to_value_array['product_name_' + rowNum]);
        $('#unit_price_' + rowNum).val(name_to_value_array['unit_price_' + rowNum]);
        
        // 强行触发一下 change 事件，让系统自动重算金额
        $('#unit_price_' + rowNum).trigger('change');
    };

    // 3. 【+ 添加产品行】按钮更新
    $('#btnAddLine').off('click').on('click', function() {
        var maxRow = -1;
        $('tr[id^="row_"]').each(function() {
            var idNum = parseInt($(this).attr('id').replace('row_', ''));
            if (idNum > maxRow) maxRow = idNum;
        });
        var nextRow = maxRow + 1;

        var html = '<tr id="row_' + nextRow + '">';
        html += '<td>';
        html += '<input type="hidden" name="product_id[' + nextRow + ']" id="product_id_' + nextRow + '" value="">';
        html += '<input type="text" name="product_name[' + nextRow + ']" id="product_name_' + nextRow + '" value="" readonly style="width:150px; background-color:#f5f5f5; border: 1px solid #ccc;"> ';
        html += '<button type="button" class="button btnSelectProduct" data-row="' + nextRow + '">选择产品</button>';
        html += '</td>';
        html += '<td><input type="text" name="quantity[' + nextRow + ']" id="quantity_' + nextRow + '" value="1" class="line_calc" style="width:60px;"></td>';
        html += '<td><input type="text" name="unit_price[' + nextRow + ']" id="unit_price_' + nextRow + '" value="0.00" class="line_calc" style="width:100px;"></td>';
        html += '<td><input type="text" name="tax_percent[' + nextRow + ']" id="tax_percent_' + nextRow + '" value="0" class="line_calc" style="width:60px;"></td>';
        html += '<td><input type="text" name="line_total[' + nextRow + ']" id="line_total_' + nextRow + '" value="0.00" readonly style="width:100px; background-color:#f5f5f5;"></td>';
        html += '<td><button type="button" class="button btnDelLine" data-row="' + nextRow + '">删除</button></td>';
        html += '</tr>';
        
        $('#lineItemsBody').append(html);
    });

    // 4. 删除及计算逻辑保持不变...
    $('#lineItemsBody').off('click', '.btnDelLine').on('click', '.btnDelLine', function() {
        $('#row_' + $(this).data('row')).remove();
        calculateGrandTotals();
    });

    $('#lineItemsBody').off('keyup change', '.line_calc').on('keyup change', '.line_calc', function() {
        var id_parts = $(this).attr('id').split('_');
        calculateLineTotal(id_parts[id_parts.length - 1]);
    });

    function calculateLineTotal(row) {
        var qty = parseFloat($('#quantity_' + row).val()) || 0;
        var price = parseFloat($('#unit_price_' + row).val()) || 0;
        $('#line_total_' + row).val((qty * price).toFixed(2)); 
        calculateGrandTotals(); 
    }

    function calculateGrandTotals() {
        var subtotal = 0; var taxTotal = 0;
        $('input[id^="line_total_"]').each(function() { subtotal += parseFloat($(this).val()) || 0; });
        $('input[id^="tax_percent_"]').each(function() {
            var row = $(this).attr('id').split('_')[2];
            taxTotal += (parseFloat($('#line_total_' + row).val()) || 0) * ((parseFloat($(this).val()) || 0) / 100);
        });
        var discount = parseFloat($('#discount_amount').val()) || 0;
        $('#subtotal').val(subtotal.toFixed(2));
        $('#tax_amount').val(taxTotal.toFixed(2));
        $('#total_amount').val((subtotal - discount + taxTotal).toFixed(2));
    }
});