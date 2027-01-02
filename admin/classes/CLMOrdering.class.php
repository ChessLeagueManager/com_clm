<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
*/
defined('_JEXEC') or die('Restricted access');

/**
 * Speichern der Reihenfolge aus den Listen des Backends
 */
class CLMOrdering {

	/**
	 * Übernimmt die eingegebenen Ordnungszahlen und nummeriert danach lückenlos ab 1 neu.
	 * Ist eine Zahl schon vergeben, erhält der geänderte Eintrag den Platz, die übrigen rücken auf.
	 *
	 * @param string $table  Tabelle, z.B. '#__clm_vereine'
	 * @param array  $cid    IDs der angezeigten Einträge
	 * @param array  $order  eingegebene Ordnungszahlen in derselben Reihenfolge wie $cid
	 * @param string $group  Spalte, innerhalb derer nummeriert wird, z.B. 'sid'; leer: gesamte Tabelle
	 */
	public static function save($table, $cid, $order, $group = '') {
		$input = array();
		foreach ($cid as $i => $id) {
			if (isset($order[$i])) $input[(int) $id] = (int) $order[$i];
		}
		if (count($input) == 0) return;

		$where = array('');
		if ($group != '') {
			$where = array();
			$query = 'SELECT DISTINCT '.$group.' AS gid FROM '.$table.' WHERE id IN ('.implode(',', array_keys($input)).')';
			foreach (clm_core::$db->loadObjectList($query) as $row) {
				$where[] = is_null($row->gid) ? ' WHERE '.$group.' IS NULL' : ' WHERE '.$group.' = '.(int) $row->gid;
			}
		}

		foreach ($where as $condition) {
			$rows = clm_core::$db->loadObjectList('SELECT id, ordering FROM '.$table.$condition.' ORDER BY ordering, id');
			$sort = array();
			foreach ($rows as $pos => $row) {
				$old = (int) $row->ordering;
				$new = isset($input[$row->id]) ? $input[$row->id] : $old;
				// bei gleicher Zahl: nach vorn verschobene zuerst, nach hinten verschobene zuletzt
				$sort[] = array($new, $new <=> $old, $pos, (int) $row->id, $old);
			}
			sort($sort);
			foreach ($sort as $i => $entry) {
				if ($entry[4] != $i + 1) {
					clm_core::$db->query('UPDATE '.$table.' SET ordering = '.($i + 1).' WHERE id = '.$entry[3]);
				}
			}
		}
	}
}
?>
