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
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

$turnierid		= clm_core::$load->request_int('turnier','1');
$config			= clm_core::$db->config();

$turParams = new clm_class_params($this->turnier->params);

require_once(clm_core::$path.DS.'classes'.DS.'fpdf.php');

class PDF extends FPDF
{
//Kopfzeile
function Header()
{
	require(clm_core::$path.DS.'includes'.DS.'pdf_header.php');
}
//Fusszeile
function Footer()
{
	require(clm_core::$path.DS.'includes'.DS.'pdf_footer.php');
}
}

// Zellenhöhe -> Standard 6
$zelle = 6;
$zelle2 = 2;
$zelle28 = 20;
// Zellenbreiten je Spalte
$breite = 0;
$brg = 180;
$br10 = 10;
$br15 = 15;
$br20 = 20;
$br30 = 30;
$br40 = 50;
$br50 = 50;
$br60 = 60;
$br06 = 10;
$br07 = 10;
$br08 = 10;
// Fontgröße Standard = 10
$font = 12;

// Source - https://stackoverflow.com/a
// Posted by Xavier Ruiz
// Retrieved 2026-01-22, License - CC BY-SA 3.0
function getImage($dataURI){
  $img = explode(',',$dataURI,2);
  $pic = 'data://text/plain;base64,'.$img[1];
  $type = explode("/", explode(':', substr($dataURI, 0, strpos($dataURI, ';')))[1])[1]; // get the image type
  if ($type=="png") return array($pic, $type);
  return false;
}

// Datum der Erstellung
$date =Factory::getDate();
$now = $date->toSQL();

$pdf=new PDF();
$pdf->AliasNbPages();

// Alle Spieler durchlaufen
$p=0;
$p1=false;
foreach ($this->players as $key => $value) {
	$p++; // rowCount
//Anzahl Spieler pro Seite
	if ($p > 2) $p = 1;
	if ($p == 1) {
$pdf->AddPage();
$pdf->SetFont('Times','',7);
	$pdf->Cell(10,3,' ',0,0);
	$pdf->Cell(175,3,clm_core::$load->utf8decode(Text::_('WRITTEN')).' '.clm_core::$load->utf8decode(Text::_('ON_DAY')).' '.clm_core::$load->utf8decode(HTMLHelper::_('date',  $now, Text::_('DATE_FORMAT_CLM_PDF'))),0,1,'R');
	
$pdf->SetFont('Times','',14);
	$pdf->Cell(10,15,' ',0,0);
	$pdf->Cell(150,15,clm_core::$load->utf8decode($this->turnier->name).": ".clm_core::$load->utf8decode(Text::_('TOURNAMENT_PARTICIPANTCARDS')),0,1,'L');
		
/*
$pdf->SetFont('Times','',$font);
$pdf->SetTextColor(255);
$pdf->SetFillColor(0);
	$pdf->Cell($br00,$zelle," ",0,0,'C');
	$pdf->Cell($br01,$zelle,Text::_('TOURNAMENT_NUMBERABB'),1,0,'C',1);
	if ($turParams->get('displayPlayerTitle', 1) == 1) {
		$pdf->Cell($br02,$zelle,Text::_('TOURNAMENT_TITLE'),1,0,'C',1); }
	$pdf->Cell($br03,$zelle,Text::_('TOURNAMENT_PLAYERNAME'),1,0,'L',1);
	if ($turParams->get('displayPlayerClub', 1) == 1) {
		$pdf->Cell($br04,$zelle,Text::_('TOURNAMENT_CLUB'),1,0,'L',1); }
	if ($turParams->get('displayPlayerFederation', 0) == 1) {
		$pdf->Cell($br05,$zelle,Text::_('TOURNAMENT_FEDERATION'),1,0,'L',1); }
	$pdf->Cell($br06,$zelle,Text::_('TOURNAMENT_TWZ'),1,0,'C',1);
	if ($turParams->get('displayPlayerRating', 0) == 1) {
		$pdf->Cell($br07,$zelle,Text::_('TOURNAMENT_RATING'),1,0,'C',1); }
	if ($turParams->get('displayPlayerElo', 0) == 1) {
		$pdf->Cell($br08,$zelle,Text::_('TOURNAMENT_ELO'),1,0,'C',1); }
	$pdf->Cell(1,$zelle," ",0,1,'C');
*/
}
// Anzahl der Teilnehmer durchlaufen
$pdf->SetFont('Times','',$font);
$pdf->SetTextColor(0);
$pdf->SetFillColor(255); 
	$pdf->Cell($brg,$zelle2," ",'LTR',1,'C');
	$pdf->Cell($brg,$zelle," ",'LR',1,'C');
	$pdf->Cell($brg,$zelle," ",'LR',1,'C');
	$pdf->Cell($brg,$zelle28," ",'LR',1,'C');
	$pdf->Cell($brg,$zelle," ",'LR',1,'C');
	$pdf->Cell($brg,$zelle," ",'LR',1,'C');
	$pdf->Cell($brg,$zelle2," ",'LRB',1,'C');

	$pdf->Cell($brg,$zelle2," ",'LTR',1,'C');
$yLogo = $pdf->GetY();
$pdf->SetFont('Times','',$font-2);
	$pdf->Cell($br10,$zelle," ",'L',0,'C');
	$pdf->Cell($br50,$zelle,clm_core::$load->utf8decode($this->turnier->name),0,0,'L'); 
	$pdf->Cell(($brg-$br10-$br50),$zelle," ",'R',1,'C');
$pdf->SetFont('Times','',$font);
	$pdf->Cell($br10,$zelle," ",'L',0,'C');
	$pdf->Cell($br20,$zelle,'Teilnehmer:',0,0,'L');
	$pdf->Cell($br10,$zelle,$value->snr,0,0,'C');
	$pdf->Cell(($brg-$br10-$br20-$br10),$zelle," ",'R',1,'C');
$pdf->SetFont('Times','B',$font+20);
	$pdf->Cell($br10,$zelle28," ",'L',0,'C');	
	$pdf->Cell($br50,$zelle28,$value->titel.' '.clm_core::$load->utf8decode($value->name),0,0,'L');
	$pdf->Cell(($brg-$br10-$br50),$zelle28," ",'R',1,'C');
$pdf->SetFont('Times','',$font);
	$pdf->Cell($br10,$zelle," ",'L',0,'C');	
	$pdf->BreakCell($br50,$zelle,clm_core::$load->utf8decode($value->verein),0,0,'L'); 
	$pdf->Cell($br10,$zelle,$value->FIDEcco,0,0,'L');
	$pdf->Cell(($brg-$br10-$br50-$br10),$zelle," ",'R',1,'C');
	$pdf->Cell($br10,$zelle," ",'L',0,'C');	
	$pdf->Cell($br15,$zelle,'ELO:',0,0,'L');
	$pdf->Cell($br15,$zelle,$value->FIDEelo,0,0,'L'); 
	$pdf->Cell($br10,$zelle," ",0,0,'C');	
	$pdf->Cell($br15,$zelle,'DWZ:',0,0,'L');
	$pdf->Cell($br15,$zelle,$value->start_dwz,0,0,'L'); 
	$pdf->Cell(($brg-(2*$br10)-(4*$br15)),$zelle," ",'R',1,'C');
	$pdf->Cell($brg,$zelle2," ",'LRB',1,'C');

$image64 = clm_core::$load->show_club_logo($value->zps,30,'pdf');

if ($image64 == '') $pic = false;
else $pic = getImage($image64[0]);
if ($pic!==false) $pdf->Image($pic[0], 140, ($yLogo+3),(1.3 * $image64[1]),(1.3 * $image64[2]), $pic[1]);

}	

// Ausgabe
//die();
$pdf->Output(clm_core::$load->utf8decode(Text::_('TOURNAMENT_PARTICIPANTCARDS')).' '.clm_core::$load->utf8decode($this->turnier->name).'.pdf','D');
exit;
?>
