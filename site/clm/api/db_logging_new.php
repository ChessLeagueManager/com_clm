<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
function clm_api_db_logging_new($ids) {
	$lines = array();
	$lines[] = time();
	$lines[] = "clm: ".clm;
	$lines[] = "php: ".phpversion();
	$lines[] = "mysql: ".clm_core::$db->connection()->server_info;
	$lines[] = "fopen: ".(ini_get('allow_url_fopen') ? "yes" : "no");
	$lines[] = "soap: ".(class_exists("SoapClient") ? "yes" : "no");
	$lines[] = "max_execution_time: ".ini_get('max_execution_time');

	if($ids==null) {
		$ids = clm_core::$db->logging->content();
	}
	if(is_array($ids)) {
		foreach($ids as $id) {
			$element = clm_core::$db->logging->get($id);
			$h_content =  html_entity_decode($element->content);
			if(is_numeric($id) && !$element->isNew()) {
				$lines[] =				
				$id .", ".
				$element->callid .", ".
				$element->userid .", ".
				$element->timestamp .", ".
				$element->type .", ".
//				$element->name .", ".
//				$h_content;
				$element->name;
				$a_content = explode ("|",$h_content);
				if (is_array($a_content)) {
					foreach ($a_content as $s_content) {
						$lines[] = $s_content;
					}
				}
			}
		}
	}
	return array(true, "", $lines);
}
?>
