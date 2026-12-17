<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
defined( '_JEXEC' ) or die( 'Restricted access' );

use Joomla\CMS\Language\Text;
use Joomla\CMS\Toolbar\ToolbarHelper;

class CLMViewzpsuserMain extends JViewLegacy {

	function display($tpl = NULL)
	{
		$lang = clm_core::$lang->zpsuser;

		// Die Toolbar erstellen, die über der Seite angezeigt wird
		ToolBarHelper::title( $lang->zpsuserlist );

		// nur, wenn Admin
		if (clm_core::$access->getType() == 'admin') {
			ToolBarHelper::custom('copy_saison','copy.png','copy_f2.png','zus. Vereinscodes(ZPS) aus Vorsaison importieren',false);
			ToolBarHelper::custom('add','new.png','new_f2.png', Text::_('ADD'), false);
			ToolBarHelper::editList();
		}
		
		if (clm_core::$access->getType() === 'admin') {
			ToolBarHelper::spacer();
			ToolBarHelper::custom('delete','delete.png','delete_f2.png', Text::_('DELETE'),true);
		}
		ToolBarHelper::custom('back', 'back.png', 'back_f2.png', $lang->back, false);
		ToolBarHelper::cancel();
		ToolBarHelper::help( false, false, 'https://wiki.chessleaguemanager.org/index.php/clm/5.2.0/hilfe.clm.zus_vereinscodes' );

		// Das Modell wird instanziert und steht als Objekt in der Variable $model zur Verfügung
		$model =   $this->getModel();

		// Daten an Template übergeben
		$this->ZPSuser = $model->ZPSuser;
		$this->param = $model->param;

		// zusätzliche Funktionalitäten
		require_once (JPATH_COMPONENT_SITE . DS . 'includes' . DS . 'tooltip.php');

		// Auswahlfelder durchsuchbar machen
		clm_core::$load->load_js("suche_liste");

		parent::display();

	}

}
?>
