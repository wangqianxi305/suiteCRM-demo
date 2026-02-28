<?php
/* Smarty version 4.5.6, created on 2026-02-27 06:10:35
  from 'C:\xampp\htdocs\suitecrm\modules\ModuleBuilder\tpls\assistantJavascript.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_69a1274b775f69_67676480',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ed7ce8c65cefeb0d0f9018e39277d83ace05ca60' => 
    array (
      0 => 'C:\\xampp\\htdocs\\suitecrm\\modules\\ModuleBuilder\\tpls\\assistantJavascript.tpl',
      1 => 1766054345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a1274b775f69_67676480 (Smarty_Internal_Template $_smarty_tpl) {
echo '<script'; ?>
>

if(typeof(Assistant)!="undefined" && Assistant.mbAssistant){
	//Assistant.mbAssistant.render(document.body);

<?php if ($_smarty_tpl->tpl_vars['userPref']->value) {?>
	Assistant.processUserPref("<?php echo $_smarty_tpl->tpl_vars['userPref']->value;?>
");
<?php }
if ((isset($_smarty_tpl->tpl_vars['assistant']->value['key'])) && (isset($_smarty_tpl->tpl_vars['assistant']->value['group']))) {?>
	Assistant.mbAssistant.setBody(SUGAR.language.get('ModuleBuilder','assistantHelp').<?php echo $_smarty_tpl->tpl_vars['assistant']->value['group'];?>
.<?php echo $_smarty_tpl->tpl_vars['assistant']->value['key'];?>
);
<?php }?>

	if(Assistant.mbAssistant.visible){
		Assistant.mbAssistant.show();
		}
}

<?php echo '</script'; ?>
><?php }
}
