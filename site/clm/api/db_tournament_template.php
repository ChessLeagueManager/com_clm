<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
// Liga oder Mannschaftsturnier als Vorlage speichern
function clm_api_db_tournament_template($id, $group=true) {
	$id = clm_core::$load->make_valid($id, 0, -1);
	if (!$group || !clm_class_league_template::saveFromLeague($id)) {
		return array(false, "e_noRights");
	}
	return array(true, "");
}
?>
