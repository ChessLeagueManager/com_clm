<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Pagination\Pagination;

class CLMModelzpsuserMain extends JModelLegacy {

	var $_pagination = null;
	var $_total = null;


	// benötigt für Pagination
	function __construct()
	{
		parent::__construct();

		global $mainframe, $option;
		//Joomla 1.6 compatibility
		if (empty($mainframe)) {
			$mainframe = Factory::getApplication();
			$option = $mainframe->scope;
		}

		// get ZPS data
		$this->_getZPSuser();

		// get parameters
		$this->_getParameters();
	}




	function _getZPSuser() {
		
		$asid = clm_core::$access->getSeason(); // aktuelle Saison
		$query = 'SELECT a.*'
			. ' FROM #__clm_dwz_vereine AS a'
			. " WHERE a.sid = $asid AND a.kind = 'USER'";
//echo "<br>dmquery"; var_dump($query);
		
		$this->_db->setQuery($query);
		$this->ZPSuser = $this->_db->loadObjectList();
//echo "<br>mmzpsuser"; var_dump($this->zpsuser);
	}

	// alle vorhandenen Parameter auslesen
	function _getParameters() {
	
		//CLM parameter auslesen
		$clm_config = clm_core::$db->config();
		if ($clm_config->field_search == 1) $field_search = "js-example-basic-single";
		else $field_search = "inputbox";
	
		$mainframe =Factory::getApplication();
		global $option;
	
		if (!isset($this->param) OR is_null($this->param)) $this->param = array();	// seit J 4.2 nötig um notice zu vermeiden
	
		// Order
		$this->param['order'] = $mainframe->getUserStateFromRequest( "$option.filter_order", 'filter_order', 'c.id', 'cmd' );
		$this->param['order_Dir'] = $mainframe->getUserStateFromRequest( "$option.filter_order_Dir",'filter_order_Dir','','word' );
	
	}
	

}

?>
