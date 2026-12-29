#!/usr/bin/env bash
# Prüft die Syntax aller PHP-Dateien mit der installierten PHP-Version.
# Syntaxfehler lassen den Test fehlschlagen, veraltete Schreibweisen werden nur
# angezeigt.
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"

# Läuft seit PHP 8 nicht mehr, wird aber auch nirgends geladen. Benutzt wird
# die Kopie in site/clm/includes.
SKIP='site/includes/idna_convert.class.php'

files="$(git ls-files '*.php' | grep -vxF "$SKIP")"
output="$(printf '%s\n' "$files" | xargs -P 4 -n 20 sh -c '
  for file; do php -d display_errors=1 -d log_errors=0 -d error_reporting=-1 -l "$file" 2>&1 || true; done' _)"

total="$(printf '%s\n' "$files" | wc -l | tr -d ' ')"
valid="$(printf '%s\n' "$output" | grep -c '^No syntax errors detected in ' || true)"
message() { # message <Muster> <Art>: Meldungen, auf GitHub direkt an der Zeile
  local format='\3:\4: \2'
  [ -z "${GITHUB_ACTIONS:-}" ] || format="::$2 file=\\3,line=\\4::\\2"
  printf '%s\n' "$output" | sed -nE "s/^($1): +(.*) in ([^ ]+) on line ([0-9]+)$/$format/p" | sort -u
}
message 'Deprecated|Warning' warning
message 'Parse error|Fatal error' error

echo "PHP $(php -r 'echo PHP_VERSION;'): $valid von $total Dateien in Ordnung"
[ "$valid" -eq "$total" ]
