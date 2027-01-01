<?php
/**
 * @ Chess League Manager (CLM) Component 
 * @Copyright (C) 2008-2026 CLM Team.  All rights reserved
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 * @link https://chessleaguemanager.org
 * @author Thomas Schwietert
 * @email fishpoke@fishpoke.de
 * @author Andreas Dorn
 * @email webmaster@sbbl.org
*/
JLoader::registerAlias('JModelLegacy', '\\Joomla\\CMS\\MVC\\Model\\BaseDatabaseModel', '6.0');
JLoader::registerAlias('JViewLegacy', '\\Joomla\\CMS\\MVC\\View\\HtmlView', '6.0');
JLoader::registerAlias('JControllerLegacy', '\\Joomla\\CMS\\MVC\\Controller\\BaseController', '6.0');
JLoader::registerAlias('JFilterOutput', '\\Joomla\\CMS\\Filter\\OutputFilter', '6.0');
JLoader::registerAlias('JObject', '\\Joomla\\CMS\\Object\\CMSObject', '6.0');

use Joomla\CMS\Version;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\Filesystem\Folder;

if(isset($_GET["view"]) && $_GET["view"]=="forceUpdate") {
	ToolBarHelper::title('forceUpdate');
	require_once(JPATH_ADMINISTRATOR.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."installer.php");
	$installer = new com_clmInstallerScript();
	if($installer->preflight("install", null)) {
		if($installer->install(null)) {
			echo "The DB should work!";
		}
	}
} else if(isset($_GET["view"]) && $_GET["view"]=="forceFullUpdate") {
	ToolBarHelper::title('forceFullUpdate');
	require_once (JPATH_SITE.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."clm".DIRECTORY_SEPARATOR."index.php");
	clm_core::$db->config()->db_config = 0; // eingetragene Version zurücksetzen
	require_once(JPATH_ADMINISTRATOR.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."installer.php");
	$installer = new com_clmInstallerScript();
	if($installer->preflight("install", null)) {
		if($installer->install(null)) {
			echo "The DB should work!!";
		}
	}
} else if(isset($_GET["view"]) && $_GET["view"]=="forceDBCorrection") {
	ToolBarHelper::title('forceFullUpdate');
	require_once (JPATH_SITE.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."clm".DIRECTORY_SEPARATOR."index.php");
	require_once (JPATH_SITE.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."clm".DIRECTORY_SEPARATOR."includes".DIRECTORY_SEPARATOR."dbcorrection.php");
	require_once(JPATH_ADMINISTRATOR.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."installer.php");
	$installer = new com_clmInstallerScript();
	if($installer->preflight("install", null)) {
		if($installer->install(null)) {
			echo "<br>The DB should work!!";
		}
	}
} else {

// no direct access
defined('_JEXEC') or die('Restricted access');
// Bei Standalone Verbindung wird das Backend Login verwendet
$_GET["clm_backend"]="1";
// Bei Standalone Verbindung wird die Anmeldesprache aus Joomla verwendet ?!?
$jlang = Factory::getLanguage(); 
$_GET["session_language"] = $jlang->getTag();

if(substr(JVERSION,0,1) > '2') {
	$GLOBALS["clm"]["grid.checkall"] = HTMLHelper::_('grid.checkall');
} else {
	$GLOBALS["clm"]["grid.checkall"] = '<input type="checkbox" name="toggle" value="" onclick="checkAll(this);" />';
}


// erstellt DS und kümmert sich um die Rechteverwaltung
require_once(JPATH_SITE.DIRECTORY_SEPARATOR."components".DIRECTORY_SEPARATOR."com_clm".DIRECTORY_SEPARATOR."clm".DIRECTORY_SEPARATOR."index.php");
// lädt Funktion zum sichern vor SQL-Injektion
require_once(JPATH_SITE.DS."components".DS."com_clm".DS."includes".DS."escape.php");

// Übernahme der aktiven Jooma-Version in die Datenbank
$query	= "SELECT * FROM #__clm_config"
	." WHERE id = 1001 ";
$record = clm_core::$db->loadObjectList($query);
if (!isset($record[0]->value) OR $record[0]->value != JVERSION) {
	$query	= "REPLACE INTO #__clm_config"
		." ( `id`, `value` ) "
		." VALUES (1001,'".JVERSION."' )";
	clm_core::$db->query($query);	
}

// Fix für empfindliche Server //
$query = "SET SQL_BIG_SELECTS=1";
clm_core::$db->query($query);
// Fix für empfindliche Server //

// Fix assets - group Manager - Adminzugriff erlauben (Joomla und CLM)
	$query = "SELECT * FROM #__assets WHERE name = 'com_clm' AND parent_id = 1 ";
	$clm_assets	= clm_core::$db->loadObjectList($query);

	$rules_test = '{"core.admin":[],"core.manage":[],"core.manage.clm":[],"core.create":[],"core.delete":[],"core.edit":[],"core.edit.state":[]}'; 
	if ((count($clm_assets) == 1) AND (($clm_assets[0]->rules == '{}') OR ($clm_assets[0]->rules == $rules_test))) 
	{
		$query = "UPDATE #__assets SET rules='".'{\"core.admin\":[],\"core.manage\":{\"6\":1},\"core.manage.clm\":{\"6\":1},\"core.create\":[],\"core.delete\":[],\"core.edit\":[],\"core.edit.state\":[]}'."' WHERE name = 'com_clm' AND parent_id = 1 ";
		clm_core::$db->query($query);
	}


if (clm_core::$access->getSeason() != -1) {
	
$app            = Factory::getApplication();
$template = $app->getTemplate('template')->template;	
$config = clm_core::$db->config();

if(substr(JVERSION,0,1) < '4') {
	if($config->isis_remove_sidebar>0 && ($config->isis_remove_sidebar==2 || $template=="isis")) {
		clm_core::$load->load_css("isis_fix");
	}
	if($config->isis>0 && ($config->isis==2 || $template=="isis"))
	{
		$document = Factory::getDocument();
		$document->addStyleSheet("../components/com_clm/includes/clm_isis.css");
	}
}
if(substr(JVERSION,0,1) == '4' OR substr(JVERSION,0,1) == '5' OR substr(JVERSION,0,1) == '6' ) {
		$document = Factory::getDocument();
		$document->addStyleSheet("../components/com_clm/includes/clm_backend.css");
}	

// Pfad zum JS-Verzeichnis
DEFINE ('CLM_PATH_JAVASCRIPT', 'components'.DS.'com_clm'.DS.'javascript'.DS);
// Set the table directory
Table::addIncludePath(JPATH_ADMINISTRATOR.DS.'components'.DS.'com_clm'.DS.'tables');


$clmAccess = clm_core::$access;

// Parameter auslesen 
$config = clm_core::$db->config();
$val=$config->menue;
$countryversion = $config->countryversion;

	// Joomla-Version ermitteln
//	$version = new JVersion();
	$version = new Version();
	$joomlaVersion = $version->getShortVersion();

if (substr($joomlaVersion,0,1) > 3) {  ?>
		<div>
			<div>
				<ul id="submenu" class="nav sidebar-nav">
					<li <?php if (clm_core::$load->request_string('view') == 'info') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=info"><?php echo Text::_('INFO'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php if($clmAccess->access('BE_season_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'saisons') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=saisons"><?php echo Text::_('SAISON'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_event_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'terminemain') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=terminemain"><?php echo Text::_('TERMINE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_tournament_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_tournament') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_tournament"><?php echo Text::_('TURNIERE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_league_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_tournament_group' AND clm_core::$load->request_int('liga') == 1) echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_tournament_group&amp;liga=1"><?php echo Text::_('LIGEN'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_teamtournament_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_tournament_group' AND clm_core::$load->request_int('liga') == 0) echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_tournament_group&amp;liga=0"><?php echo Text::_('MTURNIERE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_club_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'vereine') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=vereine"><?php echo Text::_('VEREINE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_team_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'mannschaften') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=mannschaften"><?php echo Text::_('MANNSCHAFTEN'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_user_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'users') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=users"><?php echo Text::_('USER'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_swt_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'swt') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=swt"><?php echo Text::_('SWT'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_dewis_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'auswertung') echo 'class="active"'; ?>>
						<?php if ($countryversion =="de") { ?>
						<a href="index.php?option=com_clm&amp;view=auswertung"><?php echo Text::_('DEWIS'); ?>&nbsp;&nbsp;</a>
						<?php } ?>
						<?php if ($countryversion =="en") { ?>
						<a href="index.php?option=com_clm&amp;view=auswertung"><?php echo Text::_('GRADING_EXPORT'); ?>&nbsp;&nbsp;</a>
						<?php } ?>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_database_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'db') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=db"><?php echo Text::_('DATABASE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_logfile_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_logging') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_logging"><?php echo Text::_('LOGFILE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_config_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_config') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_config"><?php echo Text::_('CONFIG_TITLE'); ?></a>
					</li>
					<?php } ?>
				</ul>
			</div>
		</div> <?php 
}
if (substr($joomlaVersion,0,1) < 4) {  ?>
		<div>
			<div>
				<ul id="submenu" class="nav nav-list">
					<li <?php if (clm_core::$load->request_string('view') == 'info') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=info" style="padding: 2px 7px"><?php echo Text::_('INFO'); ?></a>
					</li>
					<?php if($clmAccess->access('BE_season_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'saisons') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=saisons" style="padding: 2px 7px"><?php echo Text::_('SAISON'); ?></a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_event_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'terminemain') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=terminemain" style="padding: 2px 7px"><?php echo Text::_('TERMINE'); ?></a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_tournament_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_tournament') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_tournament" style="padding: 2px 7px"><?php echo Text::_('TURNIERE'); ?></a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_league_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_tournament_group' AND clm_core::$load->request_int('liga') == 1) echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_tournament_group&amp;liga=1" style="padding: 2px 7px"><?php echo Text::_('LIGEN'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_teamtournament_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_tournament_group' AND clm_core::$load->request_int('liga') == 0) echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_tournament_group&amp;liga=0" style="padding: 2px 7px"><?php echo Text::_('MTURNIERE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_club_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'vereine') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=vereine" style="padding: 2px 7px"><?php echo Text::_('VEREINE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_team_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'mannschaften') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=mannschaften" style="padding: 2px 7px"><?php echo Text::_('MANNSCHAFTEN'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_user_general')) { ?>
					<li <?php if (clm_core::$load->request_string('section') == 'users') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;section=users" style="padding: 2px 7px"><?php echo Text::_('USER'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_swt_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'swt') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=swt" style="padding: 2px 7px"><?php echo Text::_('SWT'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_dewis_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'auswertung') echo 'class="active"'; ?>>
						<?php if ($countryversion =="de") { ?>
						<a href="index.php?option=com_clm&amp;view=auswertung" style="padding: 2px 7px"><?php echo Text::_('DeWIS'); ?>&nbsp;&nbsp;</a>
						<?php } ?>
						<?php if ($countryversion =="en") { ?>
						<a href="index.php?option=com_clm&amp;view=auswertung" style="padding: 2px 7px"><?php echo Text::_('GRADING_EXPORT'); ?>&nbsp;&nbsp;</a>
						<?php } ?>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_database_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'db') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=db" style="padding: 2px 7px"><?php echo Text::_('DATABASE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_logfile_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_logging') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_logging" style="padding: 2px 7px"><?php echo Text::_('LOGFILE'); ?>&nbsp;&nbsp;</a>
					</li>
					<?php } ?>
					<?php if($clmAccess->access('BE_config_general')) { ?>
					<li <?php if (clm_core::$load->request_string('view') == 'view_config') echo 'class="active"'; ?>>
						<a href="index.php?option=com_clm&amp;view=view_config" style="padding: 2px 7px"><?php echo Text::_('CONFIG_TITLE'); ?></a>
					</li>
					<?php } ?>
				</ul>
				<ul id="hsubmenu" class="nav nav-list">
					<li><a href="index.php?option=com_clm&amp;view=info" style="padding: 8px 7px"><?php echo Text::_(''); ?></a>
					</li>
				</ul>
			</div>
		</div> <?php 
}
if (substr($joomlaVersion,0,1) < 1) {
JSubMenuHelper::addEntry(Text::_('INFO'), 'index.php?option=com_clm&view=info', (clm_core::$load->request_string('view')) == 'info'?true:false);

if ($val == 0) {
	JSubMenuHelper::addEntry(Text::_('ERGEBNISSE'),  'index.php?option=com_clm&section=ergebnisse', (clm_core::$load->request_string('section')) == 'ergebnisse'?true:false); 
}
if($clmAccess->access('BE_season_general')) {
	JSubMenuHelper::addEntry(Text::_('SAISON'), 'index.php?option=com_clm&section=saisons', (clm_core::$load->request_string('section')) == 'saisons'?true:false);
}
if($clmAccess->access('BE_event_general')) {
	JSubMenuHelper::addEntry(Text::_('TERMINE'), 'index.php?option=com_clm&view=terminemain', (clm_core::$load->request_string('view')) == 'terminemain'?true:false);
}
//if ($countryversion =="de") {
if($clmAccess->access('BE_tournament_general')) {
	JSubMenuHelper::addEntry(Text::_('TURNIERE'), 'index.php?option=com_clm&view=view_tournament', (clm_core::$load->request_string('view')) == 'turmain'?true:false);
}  //}
if($clmAccess->access('BE_league_general')) {
	JSubMenuHelper::addEntry(Text::_('LIGEN'), 'index.php?option=com_clm&view=view_tournament_group&liga=1', (clm_core::$load->request_string('section')) == 'ligen'?true:false);
}
if($clmAccess->access('BE_teamtournament_general')) {
	JSubMenuHelper::addEntry(Text::_('MTURNIERE'), 'index.php?option=com_clm&view=view_tournament_group&liga=0', (clm_core::$load->request_string('section')) == 'mturniere'?true:false); //mtmt
}
if ($val == 0) {
	JSubMenuHelper::addEntry(Text::_('SPIELTAGE'), 'index.php?option=com_clm&section=runden', (clm_core::$load->request_string('section')) == 'runden'?true:false);
}
if($clmAccess->access('BE_club_general')) {
	JSubMenuHelper::addEntry(Text::_('VEREINE'), 'index.php?option=com_clm&section=vereine', (clm_core::$load->request_string('section')) == 'vereine'?true:false);
}
if($clmAccess->access('BE_team_general')) {
	JSubMenuHelper::addEntry(Text::_('MANNSCHAFTEN'), 'index.php?option=com_clm&section=mannschaften', (clm_core::$load->request_string('section')) == 'mannschaften'?true:false);
}
if($clmAccess->access('BE_user_general')) {
	JSubMenuHelper::addEntry(Text::_('USER'), 'index.php?option=com_clm&section=users', (clm_core::$load->request_string('section')) == 'users'?true:false);
}
//if ($countryversion =="de") {
if($clmAccess->access('BE_swt_general')) {
	JSubMenuHelper::addEntry(Text::_('SWT'), 'index.php?option=com_clm&view=swt', (clm_core::$load->request_string('view')) == 'swt'?true:false);
} //}
if ($countryversion =="de") {
if($clmAccess->access('BE_dewis_general')) {
	JSubMenuHelper::addEntry(Text::_('DeWIS'), 'index.php?option=com_clm&view=auswertung', (clm_core::$load->request_string('view')) == 'auswertung'?true:false);
}}
if ($countryversion =="en") {
if($clmAccess->access('BE_dewis_general')) {
	JSubMenuHelper::addEntry(Text::_('GRADING_EXPORT'), 'index.php?option=com_clm&view=auswertung', (clm_core::$load->request_string('view')) == 'auswertung'?true:false);
}}
if($clmAccess->access('BE_database_general')) {
	JSubMenuHelper::addEntry(Text::_('DATABASE'), 'index.php?option=com_clm&view=db', (clm_core::$load->request_string('view')) == 'db'?true:false);
}
if($clmAccess->access('BE_logfile_general')) {
	JSubMenuHelper::addEntry(Text::_('LOGFILE'), 'index.php?option=com_clm&view=view_logging', (clm_core::$load->request_string('view')) == 'view_logging'?true:false);
}
if($clmAccess->access('BE_config_general')) {
	JSubMenuHelper::addEntry(Text::_('CONFIG_TITLE'), 'index.php?option=com_clm&view=view_config', (clm_core::$load->request_string('view')) == 'view_config'?true:false);
}
}
// diese Seiten sind mit jeglichem Zugang möglich (clm_core::$access->getType() != "0")
$arrayAccessSimple = array('ergebnisse', 'runden', 'vereine', 'meldelisten', 'ranglisten', 'gruppen', 'mannschaften', 'users', 'check');

$controllerName = clm_core::$load->request_string('section');
if (in_array($controllerName, $arrayAccessSimple)) { // jeglicher Zugang
	if (clm_core::$access->getType() != "") {
		$controllerName = $controllerName;
	} else {
		$app->enqueueMessage(Text::_( 'NO_PERMISSION' ),'warning' );
		$controllerName = 'info';
	}

} else {
 
switch ($controllerName) {
	case 'ergebnisse':
		if(!$clmAccess->access('BE_league_edit_result')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'saisons':
		if(!$clmAccess->access('BE_season_general')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'ligen':
		if(!$clmAccess->access('BE_league_general')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'ligavorlagen':
		if(!clm_class_league_template::allowed(0) AND !clm_class_league_template::allowed(1)) {
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'mturniere':
		if(!$clmAccess->access('BE_teamtournament_general')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'paarung':
		if(!$clmAccess->access('BE_league_edit_fixture') AND !$clmAccess->access('BE_teamtournament_edit_fixture')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'pairingdates':
		if(!$clmAccess->access('BE_league_edit_fixture') AND !$clmAccess->access('BE_teamtournament_edit_fixture')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'paarungsliste':
		if(!$clmAccess->access('BE_league_edit_fixture')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'dewis':
		if(!$clmAccess->access('BE_dewis_general')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'runden':
		if(!$clmAccess->access('BE_league_edit_round')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'vereine':
		if(!$clmAccess->access('BE_league_edit_round')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
  case 'meldelisten':
		if(!$clmAccess->access('BE_team_registration_list')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
  case 'ranglisten':
		if(!$clmAccess->access('BE_club_edit_ranking')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
  case 'gruppen':
		if(!$clmAccess->access('BE_club_edit_ranking')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;

  case 'mannschaften':
		if(!$clmAccess->access('BE_team_registration')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'users':
		if(!$clmAccess->access('BE_user_general')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'dwz':
//		if(!$clmAccess->access('BE_database_general')) {		
		if(!$clmAccess->access('BE_club_edit_member')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;
	case 'swt':
		if(!$clmAccess->access('BE_swt_general')) {		
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
	}
		break;
	case 'konfiguration':
		$controllerName = 'info';
		break;
	case 'check':
		if (clm_core::$access->getType() != "0") {
			$controllerName = 'check';
		} else {
			$app->enqueueMessage( Text::_( 'NO_PERMISSION' ),'warning' );
			$controllerName = 'info';
		}
		break;

    // die richtige Datei einbinden
	case 'info':
		// Temporary interceptor
		$task = clm_core::$load->request_string('task');
		if ($task == 'info') {	$controllerName = 'info';}
		break;
		// wenn nichts passt dann nimm dies
	default:
		$controllerName = 'info';
		break;

}
}

$view = clm_core::$load->request_string('view');
$section = clm_core::$load->request_string('section');
if($view == "view_config") {
	$fix = clm_core::$api->view_config(array());
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title(Text::_('CONFIG_TITLE'), 'clm_headmenu_einstellungen');
	echo '<div id="clm">';
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo '</div>';
	return;
} else if($view == "view_tournament" || $view == "turmain") {
	$fix = clm_core::$api->view_tournament(array());
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title( Text::_('TITLE_INFO') );
	echo '<div id="clm">';
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo "</div>";
	return;
} else if($view == "view_tournament_group") {
	if(!isset($_GET["liga"])) {
		$_GET["liga"]=2;
	}
	$fix = clm_core::$api->view_tournament_group($_GET["liga"]);
	echo '<div id="clm">';
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title( Text::_('TITLE_INFO') );
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo "</div>";
	return;
} else if($view == "view_be_menu" || $view == "info" || $section == "info" || ($controllerName=="info" && $view == '')) {
	$fix = clm_core::$api->view_be_menu(array());
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title(Text::_('TITLE_INFO'), 'clm_logo_bg');
	echo '<div id="clm">';
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo "</div>";
	return;
} else if($view == "view_logging") {
	$fix = clm_core::$api->view_logging(array());
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title(Text::_('TITLE_INFO'));
	echo '<div id="clm">';
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo "</div>";
	return;
} else if($view == "view_mail") {
	$fix = clm_core::$api->callStandalone("view_mail");
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title(Text::_('TITLE_INFO'));
	echo '<div id="clm">';
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo "</div>";
	return;
} else if($view == "view_mail_confirm") {
	$fix = clm_core::$api->callStandalone("view_mail_confirm");
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title(Text::_('TITLE_INFO'));
	echo '<div id="clm">';
	if($fix[0]) {
		echo $fix[2]; // array dereferencing fix php 5.3
	} else {
		$fix = clm_core::$load->load_view("notification",array($fix[1]));
		echo "<div class='clm'>".$fix[1]."</div>";
	}
	echo "</div>";
	return;
}

$task = clm_core::$load->request_string('task');
if($view != "terminemain" OR $task != "download" )  {
	echo '<div id="clm"><div class="clm">';
}
jimport('joomla.filesystem.folder');

// lädt alle CLM-Klassen - quasi autoload
$classpath = dirname(__FILE__).DS.'classes';
foreach( Folder::files($classpath) as $file ) {
	JLoader::register(str_replace('.class.php', '', $file), $classpath.DS.$file);
}

// alternative CLM-Struktur für Turniere & Termine
if ($viewName = clm_core::$load->request_string('view')) {
	
	$language = Factory::getLanguage();
	$language->load('com_clm');
	if ( in_array($viewName, array('catform', 'catmain', 'turform', 'turinvite', 'turmain', 'turplayeredit', 'turwaitlistedit',
						'turplayerform', 'turplayers', 'turwaitlist', 'turroundform', 'turroundmatches','turrounds',
						'turregistrations', 'turregistrationedit','turplayersmail','turwaitlistmail','turteams','turdecode',
						'terminemain', 'termineform',
						'swtturnier', 'swtturnierinfo', 'swtturniertlnr', 'swtturniererg'))) {
		$language->load('com_clm.turnier');
	} elseif ( in_array($viewName, array('accessgroupsmain', 'accessgroupsform'))) {
		$language->load('com_clm.accessgroup');
	//} elseif ($viewName == 'config') {
	//	$language->load('com_clm.config');
	}
	if ( in_array($viewName, array('swt', 'swtturnier', 'swtturnierinfo', 'swtturniertlnr', 'swtturniererg',
						'swtliga', 'swtligainfo', 'swtligaman', 'swtligaerg', 'swtligasave',
						'pgnimport', 'pgndata', 'pgnntable', 'arenaturnier', 'termineimport', 'swmturnier', 'trfturnier'))) {
		$language->load('com_clm.swtimport');
		clm_core::$load->load_js("submit");
	}
	
	// den Basis-Controller einbinden (com_*/controller.php)
	require_once (JPATH_COMPONENT.DS.'controller.php');
	
	// Require specific controller if requested (im hidden-field der adminForm!)
	if( $controller = clm_core::$load->request_string('controller')) {
	
		$path = JPATH_COMPONENT.DS.'controllers'.DS.$controller.'.php';
		if (file_exists($path)) {
			require_once $path;
		} else {
			$controller = '';
		}
	
	}
	$classname  = 'CLMController'.$controller;
	$controller = new $classname( ); // Instanziert
	// alles was im Basis-Controller zur Verfügung steht, steht jetzt den entsprechenden Scripten zur Verfügung!
	
	
} else {
	//Sprachfile
	$language = Factory::getLanguage();
	if (clm_core::$load->request_string('section', '') == "users")	$language->load('com_clm.accessgroup');
	// bisherige CLM-Architektur
	require_once( JPATH_COMPONENT.DS.'controllers'.DS.$controllerName.'.php' );
	$controllerName = 'CLMController'.$controllerName;

	// Create the controller
	$controller = new $controllerName();

}

// Perform the Request task
$controller->execute( clm_core::$load->request_string('task'));
// Redirect if set by the controller
$controller->redirect();

} else {
	$fix = clm_core::$load->load_view("notification", array("e_noSeasonBackend"));
	echo '<div id="clm">';
	echo "<div class='clm'>".$fix[1]."</div>";
	echo "</div>";
}
echo "</div></div>";
}
