<?php
/**
 * Ruft alle Views von CLM auf und meldet HTTP-Fehler und fehlgeschlagene
 * SQL-Anweisungen. Läuft im Joomla-Container, gestartet von run.sh.
 *
 * Die Views werden aus den Ordnern der installierten Komponente gelesen. Eine
 * neue View wird also ohne weiteres Zutun mitgeprüft. Aufgerufen wird nur per
 * GET, es wird nichts abgeschickt.
 *
 * Aufruf:  php crawl.php admin site user
 *          admin = Backend, site = Frontend als Gast, user = Frontend angemeldet
 * Ausgabe: eine Zeile pro Problem auf STDOUT, eine Zeile pro Aufruf auf STDERR.
 */
const BASE = 'http://localhost';
const SITE = '/var/www/html/components/com_clm';
const ADMIN = '/var/www/html/administrator/components/com_clm';

// Zu diesen Schlüsseln legt seed.sql Daten an.
const SITE_PARAMS = [
    'saison' => 1, 'liga' => 1, 'runde' => 1, 'dg' => 1, 'paar' => 1, 'turnier' => 1, 'tlnr' => 1,
    'snr' => 1, 'zps' => '10101', 'mglnr' => 1, 'man' => 1, 'nr' => 1, 'season' => 1, 'club' => '10101',
];
const ADMIN_PARAMS = [
    'id' => 1, 'turnierid' => 1, 'playerid' => 1, 'roundid' => 1, 'registrationid' => 1, 'sid' => 1, 'runde' => 1, 'dg' => 1,
];
// Views, die andere oder zusätzliche Parameter brauchen.
const ADMIN_EXTRA_PARAMS = [
    'view=arbiterassign' => ['tid' => 1],
    'view=turorgassign' => ['tid' => 1],
    'view=pgndata' => ['liga' => 't.1'],
    'view=pgnntable' => ['liga' => 't.1'],
    'view=view_tournament_group' => ['liga' => 1],
];
// Schritte des SWT-Imports, die eine vorher hochgeladene Datei voraussetzen.
const ADMIN_SKIP = ['view=swtligaerg', 'view=swtligaman', 'view=swtturniererg'];
// Seiten im Backend, die über section= statt view= laufen (admin/clm.php).
const ADMIN_SECTIONS = [
    'check', 'dwz', 'ergebnisse', 'gruppen', 'ligen', 'mannschaften', 'meldelisten', 'mturniere', 'paarung',
    'pairingdates', 'ranglisten', 'runden', 'saisons', 'users', 'vereine',
];
// Views der CLM-API. Sie haben keinen Ordner unter views/.
const ADMIN_API_VIEWS = ['view_config', 'view_logging', 'view_tournament', 'view_tournament_group'];
const SITE_API_VIEWS = [
    'app_info', 'meldung', 'meldung_sl', 'schedule', 'schedule&format=pdf', 'schedule&format=xls', 'schedule&format=ics',
    'paarungsliste&format=xls', 'paarungsliste&format=ics', 'termine&format=ics', 'terminliste&format=xls',
];

function request(string $jar, string $path, array $post = []): array
{
    $curl = curl_init(BASE . $path);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 5, CURLOPT_TIMEOUT => 30,
        CURLOPT_COOKIEJAR => $jar, CURLOPT_COOKIEFILE => $jar,
    ]);
    if ($post) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $body = (string) curl_exec($curl);

    return [(int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $body, curl_error($curl)];
}

/** Meldet den Administrator an und gibt die Cookie-Datei seiner Sitzung zurück. */
function login(string $path, array $fields, string $success): string
{
    $jar = tempnam('/tmp', 'jar');
    [, $form] = request($jar, $path);
    preg_match('/name="([0-9a-f]{32})" value="1"/', $form, $token);
    [, $page] = request($jar, $path, $fields + [
        'username' => getenv('JOOMLA_ADMIN_USERNAME'), $token[1] ?? 'token' => 1,
    ]);
    if (!str_contains($page, $success)) {
        fwrite(STDERR, "Anmeldung über $path fehlgeschlagen\n");
        exit(2);
    }

    return $jar;
}

/** Seit dem letzten Aufruf fehlgeschlagene SQL-Anweisungen, siehe compose.yml. */
function sqlErrors(mysqli $db): array
{
    $errors = $db->query("SELECT DISTINCT MESSAGE_TEXT, LEFT(SQL_TEXT, 160) FROM performance_schema.events_statements_history_long
        WHERE ERRORS > 0 AND SQL_TEXT IS NOT NULL")->fetch_all();
    // Ohne das Leeren würde die Abfrage mit jeder Seite langsamer.
    $db->query('TRUNCATE performance_schema.events_statements_history_long');

    return array_map(fn ($row) => clean($row[0]) . ' | ' . clean($row[1]), $errors);
}

function clean(string $text): string
{
    $text = str_replace('You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use', 'SQL syntax error', $text);

    return trim(preg_replace('/\s+/', ' ', $text));
}

/** Die Meldung aus Joomlas Fehlerseite, sonst der Anfang des Seitentexts. */
function errorMessage(string $body): string
{
    if (preg_match('#<(?:blockquote|p)[^>]*>\s*<span class="(?:label|badge)[^>]*>\d+</span>(.*?)</(?:blockquote|p)>#s', $body, $match)) {
        return clean(html_entity_decode(strip_tags($match[1])));
    }
    $text = preg_replace('#<(script|style|head)\b.*?</\1>#s', '', $body);

    return mb_substr(clean(html_entity_decode(strip_tags($text))), 0, 200);
}

/** Alle Seiten eines Bereichs als URL-Parameter, zum Beispiel "view=rangliste". */
function pages(string $side): array
{
    $pages = [];
    if ($side === 'admin') {
        foreach (glob(ADMIN . '/views/*', GLOB_ONLYDIR) as $dir) {
            $pages[] = 'view=' . basename($dir);
        }
        foreach (ADMIN_API_VIEWS as $view) {
            $pages[] = "view=$view";
        }
        foreach (ADMIN_SECTIONS as $section) {
            $pages[] = "section=$section";
        }

        return array_diff($pages, ADMIN_SKIP);
    }
    foreach (glob(SITE . '/views/*/view.*.php') as $file) {
        $view = basename(dirname($file));
        $format = explode('.', basename($file))[1];
        if ($format === 'html') {
            $pages[] = "view=$view";
        } elseif ($format === 'pdf') {
            // Für PDF gibt es keine Standardansicht, nur benannte Layouts.
            foreach (glob(dirname($file) . '/tmpl/*_pdf.php') as $layout) {
                $pages[] = "view=$view&format=pdf&layout=" . basename($layout, '_pdf.php');
            }
        } else {
            $pages[] = "view=$view&format=$format";
        }
    }
    foreach (SITE_API_VIEWS as $view) {
        $pages[] = "view=$view";
    }

    return $pages;
}

$password = getenv('JOOMLA_ADMIN_PASSWORD');
$logins = [
    'admin' => ['/administrator/index.php', ['option' => 'com_login', 'task' => 'login', 'passwd' => $password], 'task=logout'],
    'user' => ['/index.php?option=com_users&view=login', ['option' => 'com_users', 'task' => 'user.login', 'password' => $password], 'user.logout'],
];
$db = new mysqli(getenv('JOOMLA_DB_HOST'), getenv('JOOMLA_DB_USER'), getenv('JOOMLA_DB_PASSWORD'));
$count = 0;

foreach (array_slice($argv, 1) as $side) {
    $session = isset($logins[$side]) ? login(...$logins[$side]) : tempnam('/tmp', 'jar');
    sqlErrors($db);
    foreach (pages($side) as $page) {
        $params = $side === 'admin' ? (ADMIN_EXTRA_PARAMS[$page] ?? []) + ADMIN_PARAMS : SITE_PARAMS;
        $path = ($side === 'admin' ? '/administrator' : '') . "/index.php?option=com_clm&$page&" . http_build_query($params);
        $start = microtime(true);
        [$status, $body, $error] = request($session, $path);
        fprintf(STDERR, "%s %s\t%d\t%.2fs\t%d Bytes\n", $side, $page, $status, microtime(true) - $start, strlen($body));
        if ($status === 0 || $status >= 400) {
            echo "$side $page: HTTP $status: ", $error ?: errorMessage($body), "\n";
        }
        foreach (sqlErrors($db) as $message) {
            echo "$side $page: SQL: $message\n";
        }
        $count++;
    }
}

// Falls sich Ordner verschieben, soll der Test nicht unbemerkt leer laufen.
if ($count < 50) {
    fwrite(STDERR, "Nur $count Views gefunden\n");
    exit(2);
}
