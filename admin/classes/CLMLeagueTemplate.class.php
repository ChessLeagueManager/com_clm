<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Toolbar\ToolbarHelper;

/**
 * Vorlagen in den Formularen für Ligen und Mannschaftsturniere
 * Neuanlage aus einer Vorlage:  &template=ID
 * Vorlage selbst bearbeiten:    &template=ID&template_edit=1
 */
class CLMLeagueTemplate {

	// neue Liga mit den Werten der gewählten Vorlage füllen
	public static function load($row, &$lists, $liga_mt) {
		$lists['templates'] = clm_class_league_template::all($liga_mt);
		$template = clm_class_league_template::get(clm_core::$load->request_int('template'));
		if (is_null($template) || $template->liga_mt != $liga_mt) return;
		clm_class_league_template::apply($template, $row);
		$lists['template'] = $template;
		$lists['template_edit'] = (clm_core::$load->request_int('template_edit') == 1);
		if ($lists['template_edit']) $row->name = htmlspecialchars($template->name, ENT_QUOTES, 'UTF-8'); // die Formulare geben den Namen unverändert aus
	}

	public static function isEdit($lists) {
		return !empty($lists['template_edit']);
	}

	public static function toolbar($liga_mt) {
		clm_core::$load->load_css("icons_images");
		ToolbarHelper::title(Text::_('LEAGUE_TEMPLATE').': [ '.Text::_('Edit').' ]', $liga_mt == 1 ? 'clm_headmenu_mturnier.png' : 'clm_headmenu_liga.png');
		ToolbarHelper::save('save');
		ToolbarHelper::cancel();
	}

	// Kopf des Formulars: Auswahl der Vorlage oder Hinweis beim Bearbeiten einer Vorlage
	public static function head($lists, $section) {
		if (self::isEdit($lists)) {
			echo '<div class="alert alert-info">'.Text::_('LEAGUE_TEMPLATE_EDIT_HINT').'</div>';
			echo '<input type="hidden" name="template_edit" value="'.(int) $lists['template']->id.'" />';
			Factory::getDocument()->addScript(CLM_PATH_JAVASCRIPT.'league_template.js');
			return;
		}
		if (empty($lists['templates'])) return;
		$selected = isset($lists['template']) ? $lists['template']->id : 0;
		$url = 'index.php?option=com_clm&section='.$section.'&template=';
		echo '<div style="margin-bottom:10px"><label for="league_template" style="display:inline"><b>'.Text::_('LEAGUE_TEMPLATE_FROM').'</b></label> ';
		echo '<select id="league_template" data-selected="'.(int) $selected.'" onchange="'
			."if (this.form.name.value == '' || confirm('".htmlspecialchars(Text::_('LEAGUE_TEMPLATE_CONFIRM', true), ENT_COMPAT, 'UTF-8')."')) window.location = '".$url."' + this.value; else this.value = this.dataset.selected;".'">';
		echo '<option value="0">'.Text::_('LEAGUE_TEMPLATE_NONE').'</option>';
		foreach ($lists['templates'] as $template) {
			echo '<option value="'.(int) $template->id.'"'.($template->id == $selected ? ' selected="selected"' : '').'>'.htmlspecialchars($template->name, ENT_QUOTES, 'UTF-8').'</option>';
		}
		echo '</select></div>';
		if ($selected > 0) echo '<div class="alert alert-info">'.Text::_('LEAGUE_TEMPLATE_USED_HINT').'</div>';
	}

	// Formular als Vorlage speichern; false, wenn es um eine Liga und nicht um eine Vorlage geht
	public static function saveForm($liga_mt) {
		$id = clm_core::$load->request_int('template_edit');
		if ($id < 1) return false;
		Session::checkToken() or die('Invalid Token');
		$params = isset($_POST['params']) && is_array($_POST['params']) ? $_POST['params'] : array();
		$params['anz_sgp'] = clm_core::$load->request_string('anz_sgp');
		$name = isset($_POST['name']) ? mb_substr($_POST['name'], 0, 100, 'UTF-8') : '';
		$saved = clm_class_league_template::save($id, $name, $liga_mt, $_POST, $params);
		self::back($saved ? 'LEAGUE_TEMPLATE_SAVED' : 'LEAGUE_TEMPLATE_FAILED', $saved ? 'message' : 'warning');
		return true;
	}

	public static function cancelForm() {
		if (clm_core::$load->request_int('template_edit') < 1) return false;
		self::back('LIGEN_AKTION', 'message');
		return true;
	}

	private static function back($msg, $type) {
		$app = Factory::getApplication();
		$app->enqueueMessage(Text::_($msg), $type);
		$app->redirect('index.php?option=com_clm&section=ligavorlagen');
	}
}
?>
