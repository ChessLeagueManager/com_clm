/**
 * @ Chess League Manager (CLM) Component
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
 *
 * Speichern der Reihenfolge in den Listen des Backends
 * HTMLHelper 'grid.order' ruft saveorder() auf. Joomla liefert diese Funktion seit 4.0 nicht mehr mit.
 */
if (typeof window.saveorder !== 'function') {
	window.saveorder = function (n, task) {
		var form = document.adminForm;
		// Die Eingabefelder sind nur aktiv, wenn die Liste nach Reihenfolge sortiert ist
		if (!form.querySelector('input[name="order[]"]:not([disabled])')) {
			alert('Bitte die Liste zuerst nach der Reihenfolge sortieren! / Please sort the list by ordering first!');
			return;
		}
		// Alle Zeilen auswählen, damit zu jeder Ordnungszahl die passende ID gesendet wird
		for (var i = 0; i <= n; i++) {
			var box = form['cb' + i];
			if (!box) {
				alert('Ein Eintrag der Liste ist gerade in Bearbeitung, die Reihenfolge kann nicht gespeichert werden! / An item in the list is checked out, the order cannot be saved!');
				return;
			}
			box.checked = true;
		}
		form.boxchecked.value = n + 1;
		Joomla.submitform(task || 'saveorder', form);
	};
}
