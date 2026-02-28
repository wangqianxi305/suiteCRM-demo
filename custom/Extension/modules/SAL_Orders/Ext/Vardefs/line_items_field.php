<?php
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