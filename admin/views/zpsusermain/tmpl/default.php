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

	$lang = clm_core::$lang->zpsuser;
?>
<form action="index.php" method="post" name="adminForm" id="adminForm">

	Hinweis: Hier können zusätzliche Vereinscodes angelegt werden. Details siehe Hilfetext
	<table class="adminlist">
		<thead>
		<tr>
		<th width="2%">
			#
		</th>
		<th width="2%">
			<?php echo $GLOBALS["clm"]["grid.checkall"]; ?>
		</th>
		<th width="8%" class="title">
			<?php echo HTMLHelper::_('grid.sort',   $lang->ZPS, 'ZPS', $this->param['order_Dir'], $this->param['order'] ); ?>
		</th>
		<th width="12%" class="title">
			<?php echo HTMLHelper::_('grid.sort',   $lang->LV, 'LV', $this->param['order_Dir'], $this->param['order'] ); ?>
		</th>

		<th width="12%" class="title">
			<?php echo HTMLHelper::_('grid.sort',   $lang->Verband, 'Verband', $this->param['order_Dir'], $this->param['order'] ); ?>
		</th>

		<th width="50%" class="title">
			<?php echo HTMLHelper::_('grid.sort',   $lang->Vereinname, 'Vereinname', $this->param['order_Dir'], $this->param['order'] ); ?>
		</th>

		</tr>
		</thead>

		<tbody>
		<?php
		$k = 0;

//echo "<br>ZPSuser"; var_dump($this->ZPSuser);
//die();
		if (isset($this->ZPSuser[0]->ZPS)) {
		  $ki = 0;									//$n=count( $this->ZPSuser );
		  foreach ($this->ZPSuser as $i => $value) {
			$ki++;
			$row = $value;
			$checked 	= HTMLHelper::_('grid.checkedout',   $row, $i );
			?>
			<tr class="<?php echo 'row'. $k; ?>">
			<td align="center">
				<?php echo $ki; ?>
			</td>

			<td align="center">
				<?php echo $checked; ?>
			</td>

			<td align="center">
				<?php
					$adminLink = new AdminLink();
					$adminLink->view = "zpsuserform";
					$adminLink->more = array('task' => 'edit', 'id' => $row->id );
					$adminLink->makeURL();
				
					?>
					<span class="editlinktip hasTip" title="<?php echo $lang->zpsuser_edit; ?>: <?php echo $row->ZPS; ?>">
						<a href="<?php echo $adminLink->url; ?>">
							<?php echo $row->ZPS; ?>
						</a>
					</span>
			</td>
			<td align="center">
				<?php echo $row->LV; ?>
			</td>

			<td align="center">
				<?php echo $row->Verband; ?>
			</td>

			<td>
				<?php echo $row->Vereinname; ?>
			</td>

		</tr>
				<?php
				$k = 1 - $k;
		}	}
			?>
			</tbody>
			</table>


	<input type="hidden" name="option" value="com_clm" />
	<input type="hidden" name="view" value="zpsusermain" />
	<input type="hidden" name="boxchecked" value="0" />
	<input type="hidden" name="filter_order" value="<?php echo $this->param['order']; ?>" />
	<input type="hidden" name="filter_order_Dir" value="<?php echo $this->param['order_Dir']; ?>" />
	<input type="hidden" name="controller" value="zpsusermain" />
	<input type="hidden" name="task" value="" />
	<?php echo HTMLHelper::_( 'form.token' ); ?>

</form>
