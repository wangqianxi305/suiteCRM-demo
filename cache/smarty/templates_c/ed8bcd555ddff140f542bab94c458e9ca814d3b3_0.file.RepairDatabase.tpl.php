<?php
/* Smarty version 4.5.6, created on 2026-02-27 03:57:32
  from 'C:\xampp\htdocs\suitecrm\modules\Administration\templates\RepairDatabase.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.6',
  'unifunc' => 'content_69a1081c70b053_08361138',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ed8bcd555ddff140f542bab94c458e9ca814d3b3' => 
    array (
      0 => 'C:\\xampp\\htdocs\\suitecrm\\modules\\Administration\\templates\\RepairDatabase.tpl',
      1 => 1766054345,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a1081c70b053_08361138 (Smarty_Internal_Template $_smarty_tpl) {
?>
<h3 class="error" style="width:100%"><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_DIFFERENCES'];?>
</h3>
<p><?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_TEXT'];?>
</p>
<form name="RepairDatabaseForm" method="post">
<input type="hidden" name="module" value="Administration"/>
<input type="hidden" name="action" value="repairDatabase"/>
<input type="hidden" name="raction" value="execute"/>
<textarea name="sql" rows="14" cols="150" id="repairsql"><?php echo $_smarty_tpl->tpl_vars['qry_str']->value;?>
</textarea>
<br/>
<input type="button" class="button" value="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_EXECUTE'];?>
" onClick="document.RepairDatabaseForm.submit();"/> 
<input type="button" class="button" value="<?php echo $_smarty_tpl->tpl_vars['MOD']->value['LBL_REPAIR_DATABASE_EXPORT'];?>
" onClick="document.RepairDatabaseForm.raction.value='export'; document.RepairDatabaseForm.submit();"/>
<?php echo '<script'; ?>
>document.getElementById('repairsql').scrollIntoView(false);<?php echo '</script'; ?>
>
<?php }
}
