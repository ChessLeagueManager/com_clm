// Vorlage bearbeiten: Felder ausblenden, die nur zur einzelnen Liga gehören
document.addEventListener('DOMContentLoaded', function () {
	var form = document.getElementById('adminForm');
	['sl', 'sid', 'rang', 'dateStart', 'dateEnd', 'params[deadline_roster]', 'city', 'lokal', 'params[pgnlname]',
		'catidAlltime', 'catidEdition', 'params[addCatToName]', 'published'].forEach(function (name) {
		var field = form.querySelector('[name="' + name + '"]:not([type="hidden"])');
		var cell = field ? field.closest('td') : null;
		if (!cell) return;
		cell.style.visibility = 'hidden';
		if (cell.previousElementSibling) cell.previousElementSibling.style.visibility = 'hidden';
		// Zeile ganz ausblenden, wenn kein sichtbares Feld übrig ist
		var row = cell.parentNode;
		var visible = Array.prototype.some.call(row.querySelectorAll('input, select, textarea'), function (input) {
			return input.type != 'hidden' && input.closest('td').style.visibility != 'hidden';
		});
		if (!visible) row.style.display = 'none';
	});
	var remarks = form.querySelector('[name="bemerkungen"]');
	if (remarks) remarks.closest('fieldset').style.display = 'none';
});
