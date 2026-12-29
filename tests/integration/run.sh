#!/usr/bin/env bash
# Installiert CLM auf echten Joomla-Seiten und prüft das Ergebnis.
# Beschreibung in tests/README.md.
#
#   tests/integration/run.sh
#   JOOMLA_IMAGE=joomla:5.4.12-php8.3-apache tests/integration/run.sh
#
# Geprüft wird der Arbeitsstand samt nicht committeter Änderungen.
set -euo pipefail
cd "$(dirname "$0")"
REPO="$(git rev-parse --show-toplevel)"

export JOOMLA_IMAGE="${JOOMLA_IMAGE:-joomla:6.2.2-php8.5-apache}"
COMPOSE_PROJECT_NAME="clm-$(printf '%s' "$JOOMLA_IMAGE" | tr -c 'a-z0-9' '-')"
export COMPOSE_PROJECT_NAME
export RESULTS="$PWD/results/$COMPOSE_PROJECT_NAME"
# Nur für diesen Lauf, wird nirgends gespeichert.
TEST_PASSWORD="$(openssl rand -hex 16)"
export TEST_PASSWORD
PROBLEMS="$RESULTS/problems.txt"

compose() { docker compose --progress quiet "$@"; }
sql() { compose exec -T -e MYSQL_PWD="$TEST_PASSWORD" db mysql -uroot --batch --raw --skip-column-names --default-character-set=utf8mb4 "$@"; }
step() { printf '\n==> %s\n' "$*"; }

cleanup() {
  compose logs --no-color > "$RESULTS/containers.log" 2>&1 || true
  compose down --volumes --remove-orphans --timeout 2 > /dev/null 2>&1 || true
}

# package <Commit oder Tree> <Name>: das Installationspaket eines Stands
package() { git -C "$REPO" archive --format=zip -o "$RESULTS/packages/$2.zip" "$1"; }

# Joomla entpackt ein Paket neben dem Archiv, deshalb die Kopie.
install() {
  local site="$1" name="$2"
  if ! compose exec -T -u www-data "$site" sh -c \
    "cp /packages/$name.zip /tmp/ && php cli/joomla.php extension:install --no-interaction --path=/tmp/$name.zip" \
    > "$RESULTS/install-$site-$name.log" 2>&1; then
    cat "$RESULTS/install-$site-$name.log" >&2
    return 1
  fi
}

# sql_errors <Datenbank> <Bezeichnung>: fehlgeschlagene SQL-Anweisungen seit
# dem letzten TRUNCATE. CLM meldet sie nicht, auch nicht im Installer.
sql_errors() {
  sql -e "SELECT DISTINCT CONCAT('$2: SQL: ', REPLACE(MESSAGE_TEXT, 'You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use', 'SQL syntax error'),
      ' | ', REGEXP_REPLACE(LEFT(SQL_TEXT, 160), '[[:space:]]+', ' '))
    FROM performance_schema.events_statements_history_long
    WHERE CURRENT_SCHEMA = '$1' AND ERRORS > 0 AND SQL_TEXT IS NOT NULL"
}

# schema <Datenbank>: alle Spalten und Indizes der CLM-Tabellen
schema() {
  sql -e "SELECT CONCAT_WS(' ', TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IF(IS_NULLABLE = 'YES', 'NULL', 'NOT NULL'), CONCAT('DEFAULT ', QUOTE(COLUMN_DEFAULT)), EXTRA)
      FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = '$1' AND TABLE_NAME LIKE 'jos\\_clm\\_%';
    SELECT CONCAT_WS(' ', TABLE_NAME, IF(NON_UNIQUE, 'KEY', 'UNIQUE KEY'), INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX))
      FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = '$1' AND TABLE_NAME LIKE 'jos\\_clm\\_%'
      GROUP BY TABLE_NAME, NON_UNIQUE, INDEX_NAME" | LC_ALL=C sort
}

rm -rf "$RESULTS"
mkdir -p "$RESULTS/packages"

# Das letzte Release vor diesem Stand: der letzte Commit, der die Version in
# clm.xml geändert hat.
PREVIOUS="${PREVIOUS_REF:-$(git -C "$REPO" log -1 -G'<version>' --format=%h HEAD^ -- clm.xml 2> /dev/null || true)}"
if [ -z "$PREVIOUS" ]; then
  echo "Kein früheres Release gefunden. Fehlt die Git-Historie (git fetch --unshallow)?" >&2
  exit 1
fi
PREVIOUS_VERSION="$(git -C "$REPO" show "$PREVIOUS:clm.xml" | sed -n 's/.*<version>\(.*\)<\/version>.*/\1/p')"
# Der Arbeitsstand über einen eigenen, leeren Index: Der echte bleibt unberührt,
# und Git liest jede Datei neu, statt sich auf Größe und Datum zu verlassen.
export GIT_INDEX_FILE="$RESULTS/index"
git -C "$REPO" add --all
package "$(git -C "$REPO" write-tree)" new
rm "$GIT_INDEX_FILE"
unset GIT_INDEX_FILE
package "$PREVIOUS" old

step "Starte $JOOMLA_IMAGE"
trap cleanup EXIT
compose up --detach --wait

step "Neuinstallation, und Installation von $PREVIOUS_VERSION ($PREVIOUS)"
install fresh new & fresh=$!
install updated old
wait "$fresh"
sql_errors fresh "Neuinstallation" > "$PROBLEMS"
sql -e 'TRUNCATE performance_schema.events_statements_history_long'

step "Update von $PREVIOUS_VERSION auf den aktuellen Stand"
install updated new
sql_errors updated "Update" >> "$PROBLEMS"

step "Vergleiche die Datenbanken"
schema fresh > "$RESULTS/schema-fresh.txt"
schema updated > "$RESULTS/schema-updated.txt"
[ -s "$RESULTS/schema-fresh.txt" ] || { echo "Keine CLM-Tabellen gefunden" >&2; exit 1; }
diff "$RESULTS/schema-fresh.txt" "$RESULTS/schema-updated.txt" |
  sed -n -e 's/^< /Schema: nur bei Neuinstallation: /p' -e 's/^> /Schema: nur nach Update: /p' >> "$PROBLEMS" || true

step "Rufe alle Views auf"
sed 's/#__/jos_/g' seed.sql | sql fresh
compose exec -T fresh php /crawl.php admin site user 2> "$RESULTS/pages.txt" >> "$PROBLEMS" ||
  { tail -n 5 "$RESULTS/pages.txt" >&2; exit 1; }
echo "$(wc -l < "$RESULTS/pages.txt" | tr -d ' ') Aufrufe"

./report.sh "$PROBLEMS" known-issues.txt "$JOOMLA_IMAGE"
