# Tests

GitHub führt die Tests bei jedem Push auf `master` und bei jedem Pull Request
aus (`.github/workflows/ci.yml`). Lokal geht es genauso:

```sh
tests/lint.sh               # braucht PHP
tests/integration/run.sh    # braucht Docker, etwa 1,5 GB freien Speicher
```

Eine andere Joomla-Version (alle Tags: https://hub.docker.com/_/joomla):

```sh
JOOMLA_IMAGE=joomla:5.4.12-php8.3-apache tests/integration/run.sh
```

## Was geprüft wird

`lint.sh` prüft die Syntax aller PHP-Dateien. Veraltete Schreibweisen werden
nur angezeigt.

`integration/run.sh` baut das Installationspaket und installiert es auf zwei
leeren Joomla-Seiten, einmal neu und einmal als Update vom letzten Release.
Danach meldet es:

- **SQL-Fehler bei Installation und Update.** CLM und Joomla zeigen sie nicht
  an, deshalb liest der Test sie aus dem Protokoll der Datenbank.
- **Unterschiede zwischen Neuinstallation und Update.** Beide müssen dieselben
  Tabellen, Spalten und Indizes haben. Meist fehlt sonst eine Änderung in
  `install.sql` oder in der passenden `NNup.sql`.
- **Fehler beim Aufruf der Views.** Alle Views im Backend und im Frontend, als
  Gast und angemeldet, mit den Testdaten aus `seed.sql`. Neue Views werden
  automatisch mitgeprüft.

Nicht geprüft werden Formulare und andere schreibende Aktionen, der SWT-Import
und ob eine Seite inhaltlich stimmt.

Einzelheiten eines Laufs liegen in `integration/results/`, auf GitHub als
Artefakt am Workflow-Lauf.

## Bekannte Probleme

`integration/known-issues.txt` enthält Fehler, die es beim Einrichten der Tests
schon gab. Sie werden angezeigt, lassen den Test aber nicht fehlschlagen. Jede
Zeile ist ein Textstück, das in der Meldung vorkommt.

Wer einen Fehler behebt, löscht die Zeile. Sonst fällt nicht auf, wenn er
zurückkommt. Neue Zeilen sollten die Ausnahme sein.
