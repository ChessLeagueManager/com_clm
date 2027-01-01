<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
// no direct access
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Language\Text;
use Joomla\CMS\Session\Session;

/**
 * Liste der Vorlagen für Ligen und Mannschaftsturniere
 */
class CLMControllerLigavorlagen extends JControllerLegacy
{
	function display($cachable = false, $urlparams = array()) {
		require_once(JPATH_COMPONENT.DS.'views'.DS.'ligavorlagen.php');
		CLMViewLigavorlagen::display(clm_class_league_template::all());
	}

	function remove() {
		Session::checkToken() or die('Invalid Token');
		$cid = clm_core::$load->request_array_int('cid');
		$count = 0;
		foreach ((array) $cid as $id) {
			if (clm_class_league_template::delete($id)) $count++;
		}
		$this->setRedirect('index.php?option=com_clm&section=ligavorlagen', Text::sprintf('LEAGUE_TEMPLATE_DELETED', $count));
	}

	function cancel() {
		$this->setRedirect('index.php?option=com_clm&view=view_tournament_group');
	}
}
?>
