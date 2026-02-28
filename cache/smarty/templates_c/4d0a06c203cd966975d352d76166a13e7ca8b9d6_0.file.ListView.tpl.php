<?php
/* Smarty version 4.5.6, created on 2026-02-27 03:57:45
  from 'C:\xampp\htdocs\suitecrm\include\SugarFields\Fields\Base\ListView.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_69a10829b58fe8_03556846',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4d0a06c203cd966975d352d76166a13e7ca8b9d6' => 
    array (
      0 => 'C:\\xampp\\htdocs\\suitecrm\\include\\SugarFields\\Fields\\Base\\ListView.tpl',
      1 => 1766054345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a10829b58fe8_03556846 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'C:\\xampp\\htdocs\\suitecrm\\include\\Smarty\\plugins\\function.sugar_fetch.php','function'=>'smarty_function_sugar_fetch',),));
?>

<?php echo smarty_function_sugar_fetch(array('object'=>$_smarty_tpl->tpl_vars['parentFieldArray']->value,'key'=>$_smarty_tpl->tpl_vars['col']->value),$_smarty_tpl);?>

<?php }
}
