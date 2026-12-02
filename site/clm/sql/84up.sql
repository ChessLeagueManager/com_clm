--
-- @ Chess League Manager (CLM) Component
-- @Copyright (C) 2008-2026 CLM Team.  All rights reserved
-- @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
-- @link https://chessleaguemanager.org


--
-- 5.1.4 Daten für Tabelle `#__clm_zeitmodus`
--
REPLACE INTO `#__clm_zeitmodus` 
(`id`, `typ`, `ordering`, `trf`, `pgn`, `time60`, `name`, `zuege_phase_1`, `sekunden_phase_1`, `increment_phase_1`, `zuege_phase_2`, `sekunden_phase_2`, `increment_phase_2`, `zuege_phase_3`, `sekunden_phase_3`, `increment_phase_3`, `published`) VALUES 
(35, 'Standard',58, '30/3600:900', '30/3600:900', '4500', '60 min / 30 Züge plus 15 min / Rest der Partie ',30,3600,0,0,900,0,0,0,0, 1),
(36, 'Standard',63, '5400+15', '5400+15', '6300', '90 min für die Partie plus 15 sec / Zug ab dem 1. Zug',0,5400,15,0,0,0,0,0,0, 1),
(37, 'Standard',57, '3300+5', '3300+5', '3600', '55 min für die Partie plus 5 sec / Zug ab dem 1. Zug ',0,3300,5,0,0,0,0,0,0, 1),
(38, 'Standard',65, '40/4500+30:900+30', '40/4500+30:900+30', '7200', '75 min / 40 Züge + 15 min / Rest der Partie plus 30 sec ab dem 1. Zug',40,4500,30,0,900,30,0,0,0, 1)
;

--
-- 5.1.4 Fix Structure  
--

ALTER TABLE `#__clm_turniere_rnd_termine` MODIFY `lokal` varchar(200) NOT NULL DEFAULT '';