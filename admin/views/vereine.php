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
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Table\Table;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Router\Route;

class CLMViewVereine
{
public static function setVereineToolbar()
	{
	//CLM parameter auslesen
	$config = clm_core::$db->config();
	$countryversion = $config->countryversion;
	
	$clmAccess = clm_core::$access;
	// Menubilder laden
	clm_core::$load->load_css("icons_images");
	ToolBarHelper::title( Text::_( 'TITLE_VEREIN' ), 'clm_headmenu_vereine.png' );

	if($clmAccess->access('BE_club_copy') === true) {
	//if (clm_core::$access->getType() === 'admin') {
		ToolBarHelper::custom('copy_saison','copy.png','copy_f2.png','VEREIN_BUTTON_COPY_LAST_YEAR',false);
	}
	if ($countryversion =="de") {
		if($clmAccess->access('BE_club_general') === true) {
			ToolBarHelper::custom('gruppen','list.png','list_f2.png','VEREIN_BUTTON_GROUP_EDIT',false);
			ToolBarHelper::custom('rangliste','edit.png','edit_f2.png','VEREIN_BUTTON_RANG_EDIT');
		} 
	}
	if($clmAccess->access('BE_club_edit_member') === true) {
	//if (clm_core::$access->getType() === 'admin' OR clm_core::$access->getType() === 'dv' OR clm_core::$access->getType() === 'dwz') {
		ToolBarHelper::custom('dwz','list.png','list_f2.png','VEREIN_BUTTON_MEMBER_EDIT');

	}
	if($clmAccess->access('BE_club_general') === true) {
		ToolBarHelper::publishList();
		ToolBarHelper::unpublishList();
	}
	if($clmAccess->access('BE_club_create') === true) {
		ToolBarHelper::custom( 'copy', 'copy.png', 'copy_f2.png', 'VEREIN_BUTTON_COPY' );
		ToolBarHelper::custom('remove','delete.png','delete_f2.png','VEREIN_BUTTON_DEL');
		ToolBarHelper::editList();
		ToolBarHelper::custom('add','new.png','new_f2.png','VEREIN_BUTTON_NEW',false);
		ToolBarHelper::custom('geo','edit.png','delete_f2.png','VEREIN_BUTTON_GEO');
	}
	if (clm_core::$access->getType() === 'admin') {
		ToolBarHelper::custom('maintain_zps','new.png','new_f2.png','Pflege zusätzliche ZPS',false);
	}
	ToolBarHelper::help( null, null, 'https://wiki.chessleaguemanager.org/index.php/Clm/5.1.0/hilfe.clm.vereine' );

	}

public static function vereine ( $rows, $lists, $pageNav, $option )
	{
		$mainframe	= Factory::getApplication();
		CLMViewVereine::setVereineToolbar();
		$user =Factory::getUser();
		// Ordering allowed ?
		$ordering = ($lists['order'] == 'a.ordering');

//		HTMLHelper::_('behavior.tooltip');
		require_once (JPATH_COMPONENT_SITE . DS . 'includes' . DS . 'tooltip.php');

		// Auswahlfelder durchsuchbar machen
		clm_core::$load->load_js("suche_liste");
		?>
		<form action="index.php?option=com_clm&section=vereine" method="post" name="adminForm" id="adminForm">

		<table>
		<tr>
			<td align="left" width="100%">
				<?php echo Text::_( 'Filter' ); ?>:
		<input type="text" name="search" id="search" value="<?php echo $lists['search'];?>" class="text_area" onchange="document.adminForm.submit();" />
		<button onclick="this.form.submit();"><?php echo Text::_( 'GO' ); ?></button>
		<button onclick="document.getElementById('search').value='';this.form.getElementById('filter_catid').value='0';this.form.getElementById('filter_state').value='';this.form.submit();"><?php echo Text::_( 'Reset' ); ?></button>
			</td>
			<td nowrap="nowrap">
				<?php
		// eigenes Dropdown Menue
			echo "&nbsp;&nbsp;&nbsp;".$lists['sid'];
			echo "&nbsp;&nbsp;&nbsp;".$lists['state'];
				?>
			</td>
		</tr>
		</table>

			<table class="adminlist">
			<thead>
				<tr>
					<th width="10">
#
					</th>
					<th width="10">
						<?php echo $GLOBALS["clm"]["grid.checkall"]; ?>
					</th>
					<th class="title">
						<?php echo HTMLHelper::_('grid.sort',   'VEREIN', 'a.name', @$lists['order_Dir'], @$lists['order'] ); ?>
					</th>
					<th width="11%">
						<?php echo HTMLHelper::_('grid.sort',   'VEREIN_ZPS', 'a.zps', @$lists['order_Dir'], @$lists['order'] ); ?>
					</th>
					<th width="22%">
						<?php echo HTMLHelper::_('grid.sort',   'VEREIN_HOMEPAGE', 'a.homepage', @$lists['order_Dir'], @$lists['order'] ); ?>
					</th>
					<th width="11%">
						<?php echo HTMLHelper::_('grid.sort',   'SAISON', 'c.name', @$lists['order_Dir'], @$lists['order'] ); ?>
					</th>
					<th width="6%">
						<?php echo HTMLHelper::_('grid.sort',   'JPUBLISHED', 'a.published', @$lists['order_Dir'], @$lists['order'] ); ?>
					</th>
					<th width="8%" nowrap="nowrap">
						<?php echo HTMLHelper::_('grid.sort',   'JGRID_HEADING_ORDERING', 'a.ordering', @$lists['order_Dir'], @$lists['order'] ); ?>
						<?php echo HTMLHelper::_('grid.order',  $rows ); ?>
					</th>
					<th width="1%" nowrap="nowrap">
						<?php echo HTMLHelper::_('grid.sort',   'JGRID_HEADING_ID', 'a.id', @$lists['order_Dir'], @$lists['order'] ); ?>
					</th>
				</tr>
			</thead>
			<tfoot>
				<tr>
					<td colspan="12">
						<?php echo $pageNav->getListFooter(); ?>
					</td>
				</tr>
			</tfoot>
			<tbody>
			<?php
			$k = 0;
			$row =Table::getInstance( 'vereine', 'TableCLM' );
			for ($i=0, $n=count( $rows ); $i < $n; $i++) {
				//$row = &$rows[$i];
				// load the row from the db table
				$row->load( $rows[$i]->id );
				$link 		= Route::_( 'index.php?option=com_clm&section=vereine&task=edit&id='. $row->id );
				$checked 	= HTMLHelper::_('grid.checkedout',   $row, $i );
//				$published 	= HTMLHelper::_('grid.published', $row, $i );
				$published 	= HTMLHelper::_('jgrid.published', $row->published, $i );

				?>
				<tr class="<?php echo 'row'. $k; ?>">


					<td align="center">
						<?php echo $pageNav->getRowOffset( $i ); ?>
					</td>

					<td>
						<?php echo $checked; ?>
					</td>

					<td>

								<span class="editlinktip hasTip" title="<?php echo Text::_( 'VEREIN_EDIT' );?>::<?php echo $row->name; ?>">
							<a href="<?php echo $link; ?>">
								<?php echo $row->name; ?></a></span>

					</td>

					<td align="center">
						<?php echo $row->zps;?>
					</td>
					<td align="center">
						<a href="<?php echo $row->homepage; ?>" target="_blank"><?php echo $row->homepage; ?></a>
					</td>
                    
					<td align="center">
						<?php echo $rows[$i]->saison;?>
					</td>
                    
					<td align="center">
						<?php echo $published;?>
					</td>



	<td class="order">
	<?php $disabled = $ordering ?  '' : 'disabled="disabled"'; ?>
	<input type="text" name="order[]" size="5" value="<?php echo $row->ordering;?>" <?php echo $disabled ?> class="text_area" style="text-align: center" />
					</td>

					<td align="center">
						<?php echo $row->id; ?>
					</td>
				</tr>
				<?php
				$k = 1 - $k;
			}
			?>
			</tbody>
			</table>
		<input type="hidden" name="option" value="com_clm" />
		<input type="hidden" name="task" value="" />
		<input type="hidden" name="boxchecked" value="0" />
		<input type="hidden" name="filter_order" value="<?php echo $lists['order']; ?>" />
		<input type="hidden" name="filter_order_Dir" value="<?php echo $lists['order_Dir']; ?>" />
		<?php echo HTMLHelper::_( 'form.token' ); ?>
		</form>
		<?php
	}

public static function setVereinToolbar()
	{
	//CLM parameter auslesen
	$config = clm_core::$db->config();
	$countryversion = $config->countryversion;
	// Menubilder laden
		clm_core::$load->load_css("icons_images");
		$clmAccess = clm_core::$access;
		
		//$zps = $row->zps;
		$cid = clm_core::$load->request_array_int( 'cid');
		if (clm_core::$load->request_string( 'task') == 'edit') { $text = Text::_( 'Edit' );}
			else { $text = Text::_( 'New' );}
		ToolBarHelper::title(  Text::_( 'VEREIN' ).': [ '. $text.' ]', 'clm_headmenu_vereine.png' );
		ToolBarHelper::save();
		ToolBarHelper::apply();
		if ($countryversion =="de") {
			if($clmAccess->access('BE_club_general') === true) {
				ToolBarHelper::custom('rangliste','edit.png','edit_f2.png','VEREIN_BUTTON_RANG_EDIT',false);
				} 
		}
		if($clmAccess->access('BE_club_edit_member') === true) {
			ToolBarHelper::custom('dwz','list.png','list_f2.png','VEREIN_BUTTON_MEMBER_EDIT',false);
		}
		ToolBarHelper::custom( 'upload_logo', 'upload.png', 'upload_f2.png', Text::_('Vereinslogo laden'), false);
		ToolBarHelper::cancel();
		ToolBarHelper::help( null, null, 'https://wiki.chessleaguemanager.org/index.php/Clm/5.2.0/hilfe.clm.verein' );
	}
		
public static function verein( &$row, $lists, $option )
	{
		$http = (empty($_SERVER['HTTPS'])) ? 'http://' : 'https://';
		$url = $_SERVER["REQUEST_URI"];
		$ipos = strpos($url,'administrator');
		$rurl = substr($url,0,$ipos);
		$surl = $_SERVER["SERVER_NAME"];
//		ToolBarHelper::preview( 'http://'.$surl.$rurl.'index.php?option=com_clm&view=verein&saison='.$row->sid.'&amp;zps='.$row->zps);
		ToolBarHelper::preview( $http.$surl.$rurl.'index.php?option=com_clm&view=verein&saison='.$row->sid.'&amp;zps='.$row->zps);
		CLMViewVereine::setVereinToolbar();
		$_REQUEST['hidemainmenu'] = 1;
		JFilterOutput::objectHTMLSafe( $row, ENT_QUOTES, 'extrainfo' );
		
		clm_core::$load->load_js("vereine");
		// Auswahlfelder durchsuchbar machen
		clm_core::$load->load_js("suche_liste");
		?>

		<form action="index.php" method="post" name="adminForm" id="adminForm" enctype="multipart/form-data" >

		<div class="width-50 fltlft">
		<fieldset class="adminform">
		<legend><?php echo Text::_( 'VEREIN_DETAILS' ); ?></legend>

		<table class="admintable">
		<tr>
			<td class="key" width="20%" nowrap="nowrap">
			<label for="zps"><?php echo Text::_( 'VEREIN_ZPS' ).' : '; ?></label>
			</td>
			<td>
			<?php echo $lists['verein']; ?>
			</td>
		</tr>
		<tr>
			<td class="key" width="20%" nowrap="nowrap">
			<label for="name"><?php echo Text::_( 'VEREIN' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="name" id="name" size="50" maxlength="60" value="<?php echo $row->name; ?>" />
			</td>
		</tr>

		<tr>
			<td class="key" nowrap="nowrap"><label for="sid"><?php echo Text::_( 'SAISON' ).' : '; ?></label>
			</td>
			<td>
			<?php echo $lists['saison']; ?>
			</td>
		</tr>
        
		<tr>
			<td class="key" nowrap="nowrap"><label for="published"><?php echo Text::_( 'JPUBLISHED' ).' : '; ?></label>
			</td>
			<td><fieldset class="radio">
			<?php echo $lists['published']; ?>
			</fieldset></td>
		</tr>

<tr><td colspan="2"><hr></td></tr>

		<tr>
			<td class="key" nowrap="nowrap"><label for="lokal"><?php echo Text::_( 'VEREIN_SPIELLOKAL' ).' : '; ?></label>
			</td>
			<td>
			<?php  echo Text::_( 'CLM_KOMMA' ) . "<br><br>"; ?>
			<textarea class="inputbox" name="lokal" id="lokal" cols="40" rows="2" style="width:100%"><?php echo $row->lokal; ?></textarea>
			<br><?php echo Text::_( 'CLM_ADDRESS' ); ?>
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="adresse"><?php echo Text::_( 'VEREIN_ADRESSE' ).' : '; ?></label>
			</td>
			<td>
			<textarea class="inputbox" name="adresse" id="adresse" cols="40" rows="2" style="width:100%"><?php echo $row->adresse; ?></textarea>
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="termine"><?php echo Text::_( 'VEREIN_TERMINE' ).' : '; ?></label>
			</td>
			<td>
			<textarea class="inputbox" name="termine" id="termine" cols="40" rows="4" style="width:99%"><?php echo $row->termine; ?></textarea>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="homepage" title="<?php echo Text::_( 'VEREIN_HOMEPAGE_HINT' ) ?>"><?php echo Text::_( 'VEREIN_HOMEPAGE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="homepage" id="homepage"  size="50" value="<?php echo $row->homepage; ?>" />
		</tr>

        <tr><td colspan="2"><hr></td></tr>

		<tr>
			<td class="key" nowrap="nowrap"><label for="vs"><?php echo Text::_( 'VEREIN_MANAGER' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="vs" id="vs" size="50" maxlength="100" value="<?php echo $row->vs; ?>" />
			<?php echo $lists['vl']; ?>
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="vs_mail"><?php echo Text::_( 'VEREIN_MAIL' ). ' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="vs_mail" id="vs_mail" size="50" maxlength="100" value="<?php echo $row->vs_mail; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="vs_tel"><?php echo Text::_( 'VEREIN_PHONE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="vs_tel" id="vs_tel" size="50" maxlength="100" value="<?php echo $row->vs_tel; ?>" />
			</td>
		</tr>
<tr><td colspan="2"><hr></td></tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="tl"><?php echo Text::_( 'VEREIN_DIRECTOR').' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="tl" id="tl" size="50" maxlength="100" value="<?php echo $row->tl; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="tl_mail"><?php echo Text::_( 'VEREIN_MAIL' ). ' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="tl_mail" id="tl_mail" size="50" maxlength="100" value="<?php echo $row->tl_mail; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="tl_tel"><?php echo Text::_( 'VEREIN_PHONE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="tl_tel" id="tl_tel" size="50" maxlength="100" value="<?php echo $row->tl_tel; ?>" />
			</td>
		</tr>
<tr><td colspan="2"><hr></td></tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="jw"><?php echo Text::_( 'VEREIN_JUNIOR' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="jw" id="jw" size="50" maxlength="100" value="<?php echo $row->jw; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="jw_mail"><?php echo Text::_( 'VEREIN_MAIL' ). ' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="jw_mail" id="jw_mail" size="50" maxlength="100" value="<?php echo $row->jw_mail; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="jw_tel"><?php echo Text::_( 'VEREIN_PHONE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="jw_tel" id="jw_tel" size="50" maxlength="100" value="<?php echo $row->jw_tel; ?>" />
			</td>
		</tr>
<tr><td colspan="2"><hr></td></tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="pw"><?php echo Text::_( 'VEREIN_SPOKESMAN' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="pw" id="pw" size="50" maxlength="100" value="<?php echo $row->pw; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="pw_mail"><?php echo Text::_( 'VEREIN_MAIL' ). ' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="pw_mail" id="pw_mail" size="50" maxlength="100" value="<?php echo $row->pw_mail; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="pw_tel"><?php echo Text::_( 'VEREIN_PHONE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="pw_tel" id="pw_tel" size="50" maxlength="100" value="<?php echo $row->pw_tel; ?>" />
			</td>
		</tr>
<tr><td colspan="2"><hr></td></tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="kw"><?php echo Text::_( 'VEREIN_TREASURER' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="kw" id="kw" size="50" maxlength="100" value="<?php echo $row->kw; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="kw_mail"><?php echo Text::_( 'VEREIN_MAIL' ). ' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="kw_mail" id="kw_mail" size="50" maxlength="100" value="<?php echo $row->kw_mail; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="kw_tel"><?php echo Text::_( 'VEREIN_PHONE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="kw_tel" id="kw_tel" size="50" maxlength="100" value="<?php echo $row->kw_tel; ?>" />
			</td>
		</tr>
<tr><td colspan="2"><hr></td></tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="sw"><?php echo Text::_( 'VEREIN_SENIOR' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="sw" id="sw" size="50" maxlength="100" value="<?php echo $row->sw; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="sw_mail"><?php echo Text::_( 'VEREIN_MAIL' ). ' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="sw_mail" id="sw_mail" size="50" maxlength="100" value="<?php echo $row->sw_mail; ?>" />
			</td>
		</tr>
		<tr>
			<td class="key" nowrap="nowrap"><label for="sw_tel"><?php echo Text::_( 'VEREIN_PHONE' ).' : '; ?></label>
			</td>
			<td>
			<input class="inputbox" type="text" name="sw_tel" id="sw_tel" size="50" maxlength="100" value="<?php echo $row->sw_tel; ?>" />
			</td>
		</tr>


		</table>
		</fieldset>
		</div>

 <div class="width-50 fltrt">
  <fieldset class="adminform">
   <legend><?php echo Text::_( 'REMARKS' ); ?></legend>
	<table class="adminlist">
	<legend><?php echo Text::_( 'REMARKS_PUBLIC' ); ?></legend>
	<br>
	<tr>
	<td width="100%" valign="top">
	<textarea class="inputbox" name="bemerkungen" id="bemerkungen" cols="40" rows="5" style="width:90%"><?php echo str_replace('&','&amp;',$row->bemerkungen);?></textarea>
	</td>
	</tr>
	</table>

	<table class="adminlist">
	<tr><legend><?php echo Text::_( 'REMARKS_INTERNAL' ); ?></legend>
	<br>
	<td width="100%" valign="top">
	<textarea class="inputbox" name="bem_int" id="bem_int" cols="40" rows="5" style="width:90%"><?php echo str_replace('&','&amp;',$row->bem_int);?></textarea>
	</td>
	</tr>
	</table>
  </fieldset>
  <br><br>
  <fieldset class="adminform">
   <legend><?php echo Text::_( 'Vereinslogo' ); ?></legend>
	<table class="adminlist">
		<tr>
			<td width="30%"><?php echo Text::_( 'Bereitstellen/Ändern' ); ?></td>
			<td width="70%"><input type="file" name="logo_file" /></td>
		</tr>
		<tr>
			<td width="30%"><?php echo Text::_( 'Aktuelles Logo:' ); ?></td>
		</tr>
		<tr>
			<td width="50%">
				<?php echo clm_core::$load->show_club_logo($row->zps,300); ?>
			</td>
		</tr>
	</table>
  </fieldset>
  </div>
  
		<div class="clr"></div>

		<input type="hidden" name="section" value="vereine" />
		<input type="hidden" name="option" value="com_clm" />
		<input type="hidden" name="id" value="<?php echo $row->id; ?>" />
		<input type="hidden" name="ordering" value="<?php echo $row->ordering; ?>" />
		<input type="hidden" name="cid[0]" value="<?php echo $lists['cid']; ?>" />
<!--		<input type="hidden" name="client_id" value="<?php //echo $row->cid; ?>" />
--->		<input type="hidden" name="task" value="" />
		<?php echo HTMLHelper::_( 'form.token' ); ?>
		</form>
		<?php
	}
} ?>
