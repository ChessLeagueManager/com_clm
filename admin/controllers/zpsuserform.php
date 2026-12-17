<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Table\Table;

class CLMControllerzpsuserForm extends JControllerLegacy {
	

	// Konstruktor
	function __construct( $config = array() ) {
		
		parent::__construct( $config );
		
		$this->app =Factory::getApplication();
					
		// Register Extra tasks
		$this->registerTask( 'apply', 'save' );
	
	}


	function save() {
	
		$lang = clm_core::$lang->zpsuser;

		$result = $this->_saveDo();

		if ($result[0]) { // erfolgreich?
			
			if ($result[1]) { // neue Kategorie?
				$this->app->enqueueMessage( $lang->zpsuser_created );
			} else {
				$this->app->enqueueMessage( $lang->zpsuser_edited );
			}		
		}
		// sonst Fehlermeldung schon geschrieben

		$task = clm_core::$load->request_string('task');

		$adminLink = new AdminLink();
		// wenn 'apply', weiterleiten in form
		if ($task == 'save' OR !$result[0]) {
			// Weiterleitung in Liste
			$adminLink->view = "zpsusermain"; // WL in Liste
		} else {
			// Weiterleitung bleibt im Formular
			$adminLink->view = "zpsuserform"; // WL in Liste
			$adminLink->more = array('task' => 'edit', 'id' => $result[2]);
		}
		$adminLink->makeURL();
		$this->app->redirect( $adminLink->url );
	
	}


	function _saveDo() {
	
		// Check for request forgeries
		defined('_JEXEC') or die( 'Invalid Token' );
	
		if (clm_core::$access->getType() != 'admin') {
			$this->app->enqueueMessage( Text::_('SECTION_NO_ACCESS'),'warning' );
			return array(false);
		}
	
		// Task
		$task = clm_core::$load->request_string('task');
		$lang = clm_core::$lang->zpsuser;
		
		// Instanz der Tabelle
		$row = Table::getInstance( 'dwzvereine', 'TableCLM' );
		$asid = clm_core::$access->getSeason(); // aktuelle Saison
		
		$post = $_POST; 
		if (!$row->bind($post)) {
			$this->app->enqueueMessage( $row->getError(),'error' );
			return array(false);
		}
		
		if (!$row->checkData()) {
			// pre-save checks
			$this->app->enqueueMessage( $row->getError(),'warning' );
			// Weiterleitung bleibt im Formular !!
//			$this->adminLink->more = array('task' => $task, 'id' => $row->id);
			return array(false,false,$row->id);
		
		}
		
		// if new item, order last in appropriate group
		if (!$row->id) {
			$neu = true; // Flag für neue Kategorie
			$stringAktion = $lang->zpsuser_created;
		} else {
			$neu = false;
//			$stringAktion = $lang->zpsuser_edited;
			$stringAktion = 'ZPS geändert';
		}

		if ($neu) {
			$sql = " SELECT * FROM #__clm_dwz_vereine WHERE sid = ".$asid." AND ZPS = '".$row->ZPS."'";
			$verein = clm_core::$db->loadObjectList($sql);	
			if (isset($verein[0]->ZPS) AND $verein[0]->kind != 'USER') {
				$this->app->enqueueMessage( 'ZPS existiert als DSB-Verein','error' );
				return array(false,false,$row->id);
			}
		}
		
		// save the changes
		$row->kind = 'USER';
		if ($row->sid == 0) $row->sid = $asid;
		if (!$row->store()) {
			$this->app->enqueueMessage( $row->getError(),'error' );
			return array(false,$neu,$row->id);
		}
		

		// Log schreiben
		$clmLog = new CLMLog();
		$clmLog->aktion = $stringAktion.": ".$row->Vereinname;
		$clmLog->params = array('ZPS' => $row->ZPS, 'dwzvereine' => $row->id); 
		$clmLog->write();
		
		return array(true,$neu,$row->id);
	
	}


	function cancel() {
		

		$adminLink = new AdminLink();
		$adminLink->view = "zpsusermain";
//		$adminLink->more = array('lid' => $lid, 'tid' => $tid, 'returnview' => $returnview);
		$adminLink->makeURL();
		$this->app->redirect( $adminLink->url );
		
	}

}