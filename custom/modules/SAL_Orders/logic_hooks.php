<?php
$hook_version = 1;
$hook_array = Array();

// 定义 after_save (保存后) 触发的钩子
$hook_array['after_save'] = Array();
$hook_array['after_save'][] = Array(
    1, // 执行优先级
    'Save Order Line Items', // 钩子描述
    'custom/modules/SAL_Orders/OrdersLineItemsHook.php', // 要引入的文件路径
    'OrdersLineItemsHook', // 类名
    'saveLineItems' // 方法名
);