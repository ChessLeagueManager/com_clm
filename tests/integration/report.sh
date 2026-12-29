#!/usr/bin/env bash
# report.sh <Probleme> <bekannte Probleme> <Titel>
# Trennt neue von bekannten Problemen. Nur neue lassen den Test fehlschlagen.
set -euo pipefail
problems="$1" known="$2" title="$3"
patterns="$(mktemp)"
trap 'rm -f "$patterns"' EXIT
grep -vE '^[[:space:]]*(#|$)' "$known" > "$patterns" || true

new="$(grep -vF -f "$patterns" "$problems" || true)"
old="$(grep -F -f "$patterns" "$problems" || true)"
count() { if [ -n "$1" ]; then printf '%s\n' "$1" | wc -l | tr -d ' '; else echo 0; fi; }

printf '\n%s: %s neue, %s bekannte Probleme\n' "$title" "$(count "$new")" "$(count "$old")"
[ -z "$old" ] || printf '%s\n' "$old" | sed 's/^/  bekannt  /'
while IFS= read -r pattern; do
  grep -qF -- "$pattern" "$problems" ||
    printf '  behoben? "%s" trat nicht mehr auf. Falls das für alle Joomla-Versionen gilt, bitte aus %s löschen.\n' "$pattern" "$known"
done < "$patterns"

if [ -n "${GITHUB_STEP_SUMMARY:-}" ]; then
  {
    printf '### %s\n\n%s neue, %s bekannte Probleme\n' "$title" "$(count "$new")" "$(count "$old")"
    [ -z "$new" ] || printf '\n**Neu**\n\n~~~\n%s\n~~~\n' "$new"
    [ -z "$old" ] || printf '\n<details><summary>Bekannt</summary>\n\n~~~\n%s\n~~~\n</details>\n' "$old"
  } >> "$GITHUB_STEP_SUMMARY"
fi

[ -n "$new" ] || exit 0
printf '%s\n' "$new" | sed "s/^/${GITHUB_ACTIONS:+::error::}  NEU      /"
exit 1
