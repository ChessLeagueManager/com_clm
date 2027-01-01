<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
/**
 * Vorlagen für Ligen und Mannschaftsturniere (Tabelle clm_liga_template)
 * Spalten fields und params: je Zeile schluessel=wert, wie clm_liga.params
 */
class clm_class_league_template {
	// Spalten aus clm_liga, die eine Vorlage enthält. Nicht enthalten sind Angaben zur einzelnen
	// Liga: Name, Saison, Termine, Leitung, Ort, Kategorien, Ranglistengruppe, Bemerkungen
	private static $fields = array('teil', 'stamm', 'ersatz', 'runden', 'durchgang', 'heim', 'runden_modus', 'ersatz_regel',
		'sieg', 'remis', 'nieder', 'antritt', 'man_sieg', 'man_remis', 'man_nieder', 'man_antritt', 'sieg_bed', 'b_wertung',
		'tiebr1', 'tiebr2', 'tiebr3', 'auf', 'auf_evtl', 'ab', 'ab_evtl', 'anzeige_ma', 'mail', 'sl_mail', 'order', 'FIDEcco');
	// Parameter, die nicht in eine Vorlage gehören
	private static $skipParams = array('deadline_roster', 'dwz_date', 'import_date', 'inofDWZ', 'pgnlname', 'addCatToName', 'noOrgReference', 'noBoardResults');

	// Darf der Benutzer Vorlagen dieser Art verwenden und ändern? 0 = Liga, 1 = Mannschaftsturnier
	public static function allowed($liga_mt) {
		return clm_core::$access->access($liga_mt == 1 ? 'BE_teamtournament_create' : 'BE_league_create') !== false;
	}

	// Alle Vorlagen, auf die der Benutzer Zugriff hat
	public static function all($liga_mt = null) {
		$types = array();
		foreach (array(0, 1) as $type) {
			if ((is_null($liga_mt) || $liga_mt == $type) && self::allowed($type)) $types[] = $type;
		}
		if (count($types) == 0) return array();
		$list = clm_core::$db->loadObjectList("SELECT * FROM #__clm_liga_template WHERE liga_mt IN (".implode(',', $types).") ORDER BY liga_mt, name, id");
		foreach ($list as $template) self::unpack($template);
		return $list;
	}

	public static function get($id) {
		$list = clm_core::$db->loadObjectList("SELECT * FROM #__clm_liga_template WHERE id = ".(int) $id);
		if (count($list) == 0 || !self::allowed($list[0]->liga_mt)) return null;
		self::unpack($list[0]);
		return $list[0];
	}

	// $values und $params: schluessel => wert, Überflüssiges wird verworfen. Ohne $id entsteht eine neue Vorlage.
	public static function save($id, $name, $liga_mt, $values, $params) {
		$name = trim($name);
		if ($name == '' || !self::allowed($liga_mt)) return false;
		if ($id > 0) {
			$old = self::get($id);
			if (is_null($old) || $old->liga_mt != $liga_mt) return false;
		}
		$values = array_intersect_key($values, array_flip(self::$fields));
		$params = array_diff_key($params, array_flip(self::$skipParams));
		$set = "`name` = '".clm_core::$db->escape($name)."'"
			.", `liga_mt` = ".(int) $liga_mt
			.", `fields` = '".clm_core::$db->escape(self::pack($values))."'"
			.", `params` = '".clm_core::$db->escape(self::pack($params))."'";
		if ($id > 0) {
			clm_core::$db->query("UPDATE #__clm_liga_template SET ".$set." WHERE id = ".(int) $id);
		} else {
			clm_core::$db->query("INSERT INTO #__clm_liga_template SET ".$set);
		}
		return true;
	}

	public static function saveFromLeague($id) {
		$league = clm_core::$db->loadAssocList("SELECT * FROM #__clm_liga WHERE id = ".(int) $id);
		if (count($league) == 0) return false;
		$league = $league[0];
		// gleiche Namen durchzählen
		$names = array();
		foreach (self::all($league['liga_mt']) as $template) $names[] = $template->name;
		$name = $league['name'];
		for ($i = 2; in_array($name, $names); $i++) $name = mb_substr($league['name'], 0, 94, 'UTF-8').' ('.$i.')';
		return self::save(0, $name, $league['liga_mt'], $league, self::lines($league['params']));
	}

	public static function delete($id) {
		if (is_null(self::get($id))) return false;
		clm_core::$db->query("DELETE FROM #__clm_liga_template WHERE id = ".(int) $id);
		return true;
	}

	// Werte der Vorlage in eine (neue) Liga übernehmen
	public static function apply($template, $row) {
		foreach ($template->fields as $key => $value) {
			if (in_array($key, self::$fields)) $row->$key = $value;
		}
		$row->liga_mt = $template->liga_mt;
		$row->params = self::pack($template->params);
	}

	private static function unpack($template) {
		$template->fields = self::lines($template->fields);
		$template->params = self::lines($template->params);
	}

	private static function lines($text) {
		$result = array();
		foreach (explode("\n", (string) $text) as $line) {
			$line = explode('=', trim($line), 2);
			if (count($line) == 2) $result[$line[0]] = $line[1];
		}
		return $result;
	}

	private static function pack($values) {
		$lines = array();
		foreach ($values as $key => $value) {
			if (is_null($value) || is_array($value)) continue;
			$lines[] = $key.'='.trim(str_replace(array("\r", "\n"), ' ', $value));
		}
		return implode("\n", $lines);
	}
}
?>
