<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/

// no direct access
defined( '_JEXEC' ) or die( 'Restricted access' );

use Joomla\CMS\Table\Table;

class TableCLMdwzvereine extends Table
{
	var $id			= 0;
	var $sid		= 0;
	var $ZPS		= '';
	var $LV			= '';
	var $Verband	= '';
	var $Vereinname	= '';
	var $kind		= '';

	function __construct( &$_db ) {
		parent::__construct( '#__clm_dwz_vereine', 'id', $_db );
	}

	/**
	 * Overloaded check function
	 *
	 * @access public
	 * @return boolean
	 * @see Table::check
	 * @since 1.5
	 */
	function checkData() {

		// aktuelle Daten laden

		if (trim($this->ZPS) == '') { // Name vorhanden
			$this->setError( CLMText::errorText('ZPS', 'MISSING') );
			return false;
		
		}

		return true;
	
	}


}
