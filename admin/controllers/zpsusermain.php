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

class CLMControllerzpsuserMain extends JControllerLegacy {
	
	// Konstruktor
	function __construct( $config = array() ) {
		
		parent::__construct( $config );
		
		$this->app	= Factory::getApplication();
		
		// Register Extra tasks
		$this->registerTask( 'apply','save' );
		$this->registerTask( 'unpublish','publish' );
	
	}

	// Weiterleitung!
	function add() {
		
		$adminLink = new AdminLink();
		$adminLink->view = "zpsuserform";
//		$adminLink->more = array('lid' => $lid, 'tid' => $tid, 'returnview' => $returnview);
		$adminLink->makeURL();
		
		$this->app->redirect( $adminLink->url );
	
	}


	// Weiterleitung!
	function edit() {
		
		$cid	= clm_core::$load->request_array_int('cid');
		
		$adminLink = new AdminLink();
		$adminLink->view = "zpsuserform";
		$adminLink->more = array('task' => 'edit', 'id' => $cid[0]);
		$adminLink->makeURL();
		
		$this->app->redirect( $adminLink->url );
	
	}



	
	
	/**
	* Container für Löschung
	*
	*/
	function delete() {

		$this->_deleteDo();

		$adminLink = new AdminLink();
		$adminLink->view = "zpsusermain";
//		$adminLink->more = array('lid' => $lid, 'tid' => $tid, 'returnview' => $returnview);
		$adminLink->makeURL();
		$this->app->redirect( $adminLink->url );

	}
	
	
	/* eigentliche Lösch-Funktion
	*
	*/
	function _deleteDo() {
		
		// Check for request forgeries
		defined('_JEXEC') or die( 'Invalid Token' );

		$lang = clm_core::$lang->zpsuser;

		$task		= clm_core::$load->request_string( 'task' );
		$cid = clm_core::$load->request_array_int('cid');
		// vorerst nur eine markiertes  übernehmen // später über foreach mehrere?
		$zpsuserid = $cid[0];
		
		
		// Daten laden
		$row =Table::getInstance( 'dwzvereine', 'TableCLM' );
		$row->load( $zpsuserid );
		
		// löschen
		$query = " DELETE FROM #__clm_dwz_vereine "
			." WHERE id = ".$zpsuserid
			;
		if (!clm_core::$db->query($query)) { 
			$this->app->enqueueMessage( $this->_db->getErrorMsg(),'error' );
			return false;
		}	
		
		
		// Log schreiben
		$clmLog = new CLMLog();
		$clmLog->aktion = "ZPS gelöscht : ".$row->Vereinname;
		$clmLog->params = array('ZPS' => $row->ZPS, 'dwzvereine' => $row->id);
		$clmLog->write();
		
		
		// Message
		$this->app->enqueueMessage( $lang->zpsuser_deleted." - ".$lang->ZPS.": ".$row->ZPS );
		
		return true;
		
	}
	

	// zurük
	function back() {
		
		
		$adminLink = new AdminLink();
//		$adminLink->section = 'vereine';
//		$adminLink->more = array('lid' => $lid, 'tid' => $tid, 'returnview' => $returnview);
		$adminLink->more = array('section' => 'vereine');
		$adminLink->makeURL();
		
		$this->app->redirect( $adminLink->url );
	
	}

function copy_saison()
	{
	$mainframe	= Factory::getApplication();
	// Check for request forgeries
	defined('clm') or die( 'Invalid Token' );
	$db		= Factory::getDBO();
	$option 	= clm_core::$load->request_string('option');
	$user		= Factory::getUser();
	$jid		= $user->get('id');

	if (clm_core::$access->getType() != 'admin') {
		$mainframe->enqueueMessage( Text::_( 'VEREINE_ADMIN' ), 'warning' );
		$mainframe->redirect( 'index.php?option='. $option.'&view=zpsusermain' );
	}
	// id Vorsaison bestimmen
	$sql = " SELECT id FROM #__clm_saison "
		." WHERE archiv = 1 "
		." ORDER BY id DESC LIMIT 1"
		;
	$db->setQuery($sql);
	$check = $db->loadResult();

	// keine Vorsaison existent !
	if(!$check ) {
		$mainframe->enqueueMessage( Text::_( 'VEREINE_NO_VORSAISON' ), 'warning' );
		$mainframe->redirect( 'index.php?option='.$option.'&view=zpsusermain' );
	}

	// id aktuelle Saison bestimmen
	$asid = clm_core::$access->getSeason(); // aktuelle Saison

	// Anzahl Vereine bestimmen
	$sql = " SELECT COUNT(id) FROM #__clm_dwz_vereine WHERE sid = ".$check." AND kind = 'USER' " ;
	$db->setQuery($sql);
	$count	= $db->loadResult();

	// keine zusätzlichen ZPS gefunden
	if(!$count) {
		$mainframe->enqueueMessage( Text::_( 'keine zus. ZPS in Vorsaison' ), 'warning' );
		$mainframe->redirect( 'index.php?option='.$option.'&view=zpsusermain' );
	}

	// schon vorhandenen zus. ZPS in aktueller Saison bestimmen und in Array
	$sql = " SELECT zps FROM #__clm_dwz_vereine "
		." WHERE sid =".$asid." AND kind = 'USER' "
		." ORDER BY zps ASC "
		;
	$db->setQuery($sql);
	$akt_ZPS	= $db->loadObjectList();
	if (!isset($akt_ZPS[0]->zps)) $akt_ZPS = array();
	
	$arr_ZPS = array();
	foreach ($akt_ZPS as $jid_ZPS) {
		$arr_ZPS[] = "'".$jid_ZPS->zps."'";
		}
	$str_ZPS = implode( ',', $arr_ZPS );

	// Alle Vereine aus Vorsaison laden die noch nicht kopiert wurden
	$sql = " SELECT id FROM #__clm_dwz_vereine "
		." WHERE sid = ".$check." AND kind = 'USER'";
	if (count($akt_ZPS) !="0") { 
		$sql = $sql.' AND zps NOT IN ('.$str_ZPS.') ';}
	$sql = $sql." ORDER BY id ASC "
		;
	$db->setQuery($sql);
	$a_ZPS	= $db->loadObjectList();
	if (!isset($a_ZPS[0]->id)) $_ZPS = array();

	// keine Vereine zu kopieren
	if (count($a_ZPS) == "0") {
		$mainframe->enqueueMessage( Text::_( 'VEREINE_VORSAISON_IST' ), 'warning' );
		$mainframe->redirect( 'index.php?option='.$option.'&view=zpsusermain' );
	}

	// Vereine laden und mit neuer Saison speichern
	$row =Table::getInstance( 'dwzvereine', 'TableCLM' );

	for($x=0; $x < count($a_ZPS); $x++) {
		$row->load( ($a_ZPS[$x]->id));
		$row->id	= "0";
		$row->sid	= $asid;
		if (!$row->store()) {	
			$mainframe->enqueueMessage( $row->getError(), 'error' );
			$mainframe->redirect( 'index.php?option='.$option.'&view=zpsusermain' );
		}
	}
	
	// Log schreiben
	$clmLog = new CLMLog();
	$clmLog->aktion = "zus. ZPS Vorsaison kopiert";
	$clmLog->params = array('ZPS' => $a_ZPS);
	$clmLog->write();
	
	$msg = count($a_ZPS).' zusätzliche ZPS aus Vorsaison kopiert';
	$mainframe->enqueueMessage( $msg ,'message' );
	$mainframe->redirect( 'index.php?option='. $option.'&view=zpsusermain' );
	}

}