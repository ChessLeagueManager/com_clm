<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
// no direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;

class CLMViewLigavorlagen
{
	public static function display($rows) {
		clm_core::$load->load_css("icons_images");
		ToolbarHelper::title(Text::_('LEAGUE_TEMPLATES'), 'clm_headmenu_liga.png');
		ToolbarHelper::deleteList(Text::_('LEAGUE_TEMPLATE_DELETE_CONFIRM'));
		ToolbarHelper::cancel('cancel', 'JTOOLBAR_CLOSE');
		?>
		<form action="index.php?option=com_clm&section=ligavorlagen" method="post" name="adminForm" id="adminForm">
			<p><?php echo Text::_('LEAGUE_TEMPLATES_HINT'); ?></p>
			<table class="adminlist">
			<thead>
				<tr>
					<th width="10"><?php echo $GLOBALS["clm"]["grid.checkall"]; ?></th>
					<th class="title"><?php echo Text::_('LEAGUE_TEMPLATE'); ?></th>
					<th><?php echo Text::_('LEAGUE_TEMPLATE_TYPE'); ?></th>
					<th><?php echo Text::_('LEAGUE_TEAMS'); ?></th>
					<th><?php echo Text::_('LEAGUE_PLAYERS_1'); ?></th>
					<th><?php echo Text::_('LEAGUE_ROUNDS'); ?></th>
					<th></th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($rows as $i => $row) {
				$section = $row->liga_mt == 1 ? 'mturniere' : 'ligen';
				$link = 'index.php?option=com_clm&amp;section='.$section.'&amp;template='.(int) $row->id; ?>
				<tr class="row<?php echo $i % 2; ?>">
					<td align="center"><?php echo HTMLHelper::_('grid.id', $i, $row->id); ?></td>
					<td><a href="<?php echo $link; ?>&amp;template_edit=1"><?php echo htmlspecialchars($row->name, ENT_QUOTES, 'UTF-8'); ?></a></td>
					<td align="center"><?php echo Text::_($row->liga_mt == 1 ? 'MTURN_BUTTON_7' : 'LEAGUE_BUTTON_7'); ?></td>
					<?php foreach (array('teil', 'stamm', 'runden') as $key) { ?>
					<td align="center"><?php echo isset($row->fields[$key]) ? htmlspecialchars($row->fields[$key], ENT_QUOTES, 'UTF-8') : ''; ?></td>
					<?php } ?>
					<td align="center"><a href="<?php echo $link; ?>"><?php echo Text::_($row->liga_mt == 1 ? 'LEAGUE_TEMPLATE_NEW_MT' : 'LEAGUE_TEMPLATE_NEW_LEAGUE'); ?></a></td>
				</tr>
			<?php } ?>
			</tbody>
			</table>
			<input type="hidden" name="task" value="" />
			<input type="hidden" name="boxchecked" value="0" />
			<?php echo HTMLHelper::_('form.token'); ?>
		</form>
		<?php
	}
}
?>
