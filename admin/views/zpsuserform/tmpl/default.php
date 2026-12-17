<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

//echo "<br>dzpsuser"; var_dump($this->zpsuser->id);
	$lang = clm_core::$lang->zpsuser;
?>

	<script language="javascript" type="text/javascript">

	Joomla.submitbutton = function submitbutton(pressbutton) {
		var form = document.adminForm;
		if (pressbutton == 'cancel') {
			Joomla.submitform( pressbutton );
			return;
		}
		
		// do field validation
		if (form.fideid.value == 0) {
			alert( jserror['enter_fideid'] );
		} elseif (form.name.value == "") {
			alert( jserror['enter_name'] );
		} else {
			Joomla.submitform( pressbutton );
		}
	}
	
	</script>


<form action="index.php" method="post" name="adminForm" id="adminForm">

	<div class="width-50 fltlft">
		<fieldset class="adminform">
		<legend><?php echo Text::_( 'JDETAILS' ); ?></legend>
			<table class="paramlist admintable">
	
			<tr>
				<td width="40%" class="paramlist_key">
					<label for="ZPS"><?php echo $lang->ZPS; ?>:</label>
				</td>
				<td class="paramlist_value">
					<input class="inputbox" type="text" name="ZPS" id="ZPS" size="5" maxlength="5" value="<?php echo $this->zpsuser->ZPS; ?>" />
				</td>
			</tr>

			<tr>
				<td width="40%" class="paramlist_key">
					<label for="LV"><?php echo $lang->LV; ?>:</label>
				</td>
				<td class="paramlist_value">
					<input class="inputbox" type="text" name="LV" id="LV" size="1" maxlength="1" value="<?php echo $this->zpsuser->LV; ?>" />
				</td>
			</tr>

			<tr>
				<td width="40%" class="paramlist_key">
					<label for="Verband"><?php echo $lang->Verband; ?>:</label>
				</td>
				<td class="paramlist_value">
					<input class="inputbox" type="text" name="Verband" id="Verband" size="3" maxlength="3" value="<?php echo $this->zpsuser->Verband; ?>" />
				</td>
			</tr>

			<tr>
				<td width="40%" class="paramlist_key">
					<label for="Vereinname"><?php echo $lang->Vereinname; ?>:</label>
				</td>
				<td class="paramlist_value">
					<input class="inputbox" type="text" name="Vereinname" id="Vereinname" size="60" maxlength="100" value="<?php echo $this->zpsuser->Vereinname; ?>" />
				</td>
			</tr>
			
			
			</table>
	  </fieldset>
		
  </div>
  
  



<div class="clr"></div>


	<input type="hidden" name="option" value="com_clm" />
	<input type="hidden" name="view" value="zpsuserform" />
	<input type="hidden" name="id" value="<?php echo $this->zpsuser->id; ?>" />
	<input type="hidden" name="controller" value="zpsuserform" />
	<input type="hidden" name="task" value="" />
	<?php echo HTMLHelper::_( 'form.token' ); ?>

</form>
