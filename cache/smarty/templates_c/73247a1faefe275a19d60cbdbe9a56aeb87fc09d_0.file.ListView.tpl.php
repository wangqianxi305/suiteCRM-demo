<?php
/* Smarty version 4.5.6, created on 2026-02-27 04:18:04
  from 'C:\xampp\htdocs\suitecrm\include\SugarFields\Fields\Currency\ListView.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_69a10ceca81330_94685289',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '73247a1faefe275a19d60cbdbe9a56aeb87fc09d' => 
    array (
      0 => 'C:\\xampp\\htdocs\\suitecrm\\include\\SugarFields\\Fields\\Currency\\ListView.tpl',
      1 => 1766054345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a10ceca81330_94685289 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\suitecrm\\include\\Smarty\\plugins\\function.sugar_currency_format.php','function'=>'smarty_function_sugar_currency_format',),));
?>

<?php echo smarty_function_sugar_currency_format(array('var'=>$_smarty_tpl->tpl_vars['amount']->value,'currency_id'=>$_smarty_tpl->tpl_vars['currency_id']->value,'currency_symbol'=>$_smarty_tpl->tpl_vars['currency_symbol']->value),$_smarty_tpl);
}
}
