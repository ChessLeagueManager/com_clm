-- Testdaten für crawl.php: eine Saison mit zwei Vereinen, einer Liga und einem
-- Einzelturnier, je eine Runde gespielt. Alle Personen sind erfunden.
-- Alle Schlüssel sind 1, damit crawl.php jede View mit denselben Parametern
-- aufrufen kann.

INSERT INTO `#__clm_saison` (`id`, `name`, `published`, `archiv`, `datum`) VALUES
(1, 'Testsaison', 1, 0, '2026-09-01');

INSERT INTO `#__clm_dwz_vereine` (`id`, `sid`, `ZPS`, `LV`, `Verband`, `Vereinname`) VALUES
(1, 1, '10101', '1', '101', 'SC Testheim'),
(2, 1, '10102', '1', '101', 'SV Musterstadt');

INSERT INTO `#__clm_vereine` (`id`, `name`, `sid`, `zps`, `vl`, `lokal`, `published`, `bemerkungen`, `bem_int`) VALUES
(1, 'SC Testheim', 1, '10101', 1, 'Testweg 1, 12345 Testheim', 1, '', ''),
(2, 'SV Musterstadt', 1, '10102', 1, 'Musterweg 2, 12345 Musterstadt', 1, '', '');

INSERT INTO `#__clm_dwz_spieler` (`id`, `sid`, `PKZ`, `ZPS`, `Mgl_Nr`, `Status`, `Spielername`, `Spielername_G`, `Geschlecht`, `Geburtsjahr`, `DWZ`, `DWZ_Index`, `FIDE_Elo`) VALUES
(1, 1, '1001', '10101', 1, 'A', 'Turm,Anna', 'TURM,ANNA', 'W', 1990, 1800, 20, 1850),
(2, 1, '1002', '10101', 2, 'A', 'Springer,Bernd', 'SPRINGER,BERND', 'M', 1985, 1600, 15, NULL),
(3, 1, '1003', '10102', 1, 'A', 'Laeufer,Clara', 'LAEUFER,CLARA', 'W', 2005, 1750, 12, 1790),
(4, 1, '1004', '10102', 2, 'A', 'Bauer,David', 'BAUER,DAVID', 'M', 1970, 1500, 30, NULL);

-- Der Administrator von Joomla ist auch Administrator im CLM.
INSERT INTO `#__clm_user` (`id`, `sid`, `jid`, `name`, `username`, `aktive`, `email`, `usertype`, `zps`, `mglnr`, `published`, `bemerkungen`, `bem_int`)
SELECT 1, 1, `id`, `name`, `username`, 1, `email`, 'admin', '10101', '1', 1, '', '' FROM `#__users` WHERE `username` = 'admin';

INSERT INTO `#__clm_liga` (`id`, `name`, `sid`, `dateStart`, `dateEnd`, `teil`, `stamm`, `ersatz`, `sl`, `runden`, `durchgang`, `heim`, `sieg_bed`, `runden_modus`, `rnd`, `published`, `liga_mt`, `anzeige_ma`, `params`) VALUES
(1, 'Testliga', 1, '2026-09-01', '2027-05-31', 2, 2, 2, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 'btiebr1=1\nbtiebr2=5\nbnhtml=5\nbnpdf=4\ndwz_date=1970-01-01\ndeadline_roster=1970-01-01\nround_date=0\ncolor_order=1\nnoBoardResults=0\nnoOrgReference=0\nincl_to_season=1\npgntype=0\nfirstView=0\ntime_control=1'),
(2, 'Testmannschaftsturnier', 1, '2026-09-01', '2027-05-31', 2, 2, 2, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 'btiebr1=1\nbtiebr2=5\nbnhtml=5\nbnpdf=4\ndwz_date=1970-01-01\ndeadline_roster=1970-01-01\nround_date=0\ncolor_order=1\nnoBoardResults=0\nnoOrgReference=0\nincl_to_season=1\npgntype=0\nfirstView=0\ntime_control=1');

INSERT INTO `#__clm_mannschaften` (`id`, `sid`, `name`, `liga`, `zps`, `liste`, `man_nr`, `tln_nr`, `mf`, `sg_zps`, `lokal`, `published`, `summanpunkte`, `sumbrettpunkte`, `sumwins`, `rankingpos`) VALUES
(1, 1, 'SC Testheim 1', 1, '10101', 1, 1, 1, 1, '0', 'Testweg 1, 12345 Testheim', 1, 2, 1.5, 1, 1),
(2, 1, 'SV Musterstadt 1', 1, '10102', 1, 1, 2, 1, '0', 'Musterweg 2, 12345 Musterstadt', 1, 0, 0.5, 0, 2);

INSERT INTO `#__clm_meldeliste_spieler` (`id`, `sid`, `lid`, `mnr`, `snr`, `mgl_nr`, `PKZ`, `zps`, `ordering`, `start_dwz`, `start_I0`) VALUES
(1, 1, 1, 1, 1, 1, '1001', '10101', 1, 1800, 20),
(2, 1, 1, 1, 2, 2, '1002', '10101', 2, 1600, 15),
(3, 1, 1, 1, 1, 1, '1003', '10102', 1, 1750, 12),
(4, 1, 1, 1, 2, 2, '1004', '10102', 2, 1500, 30);

INSERT INTO `#__clm_runden_termine` (`id`, `sid`, `name`, `liga`, `nr`, `datum`, `startzeit`, `meldung`, `sl_ok`, `published`, `gemeldet`) VALUES
(1, 1, 'Runde 1', 1, 1, '2026-10-04', '10:00:00', 1, 1, 1, 1);

INSERT INTO `#__clm_rnd_man` (`id`, `sid`, `lid`, `runde`, `paar`, `dg`, `heim`, `tln_nr`, `gegner`, `ergebnis`, `kampflos`, `brettpunkte`, `manpunkte`, `gemeldet`, `published`, `wertpunkte`, `comment`, `icomment`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, 2, 1, 0, 1.5, 2, 1, 1, 0, '', ''),
(2, 1, 1, 1, 1, 1, 0, 2, 1, 0, 0, 0.5, 0, 1, 1, 0, '', '');

INSERT INTO `#__clm_rnd_spl` (`id`, `sid`, `lid`, `runde`, `paar`, `dg`, `tln_nr`, `brett`, `heim`, `weiss`, `spieler`, `PKZ`, `zps`, `gegner`, `gPKZ`, `gzps`, `ergebnis`, `kampflos`, `punkte`, `gemeldet`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, '1001', '10101', 1, '1003', '10102', 1, 0, 1.0, 1),
(2, 1, 1, 1, 1, 1, 2, 1, 0, 1, 1, '1003', '10102', 1, '1001', '10101', 0, 0, 0.0, 1),
(3, 1, 1, 1, 1, 1, 1, 2, 1, 1, 2, '1002', '10101', 2, '1004', '10102', 2, 0, 0.5, 1),
(4, 1, 1, 1, 1, 1, 2, 2, 0, 0, 2, '1004', '10102', 2, '1002', '10101', 2, 0, 0.5, 1);

INSERT INTO `#__clm_turniere` (`id`, `name`, `sid`, `dateStart`, `dateEnd`, `typ`, `tiebr1`, `rnd`, `teil`, `runden`, `dg`, `tl`, `published`, `started`, `invitationText`, `params`, `dateRegistration`) VALUES
(1, 'Testturnier', 1, '2026-10-01', '2026-10-03', 1, 1, 1, 4, 1, 1, 1, 1, 1, 'Einladung zum Testturnier', 'pgnInput=1\npgnPublic=1\npgnDownload=1\nuseAsTWZ=0\nautoDWZ=0\nautoRANKING=0', '2030-12-31');

INSERT INTO `#__clm_turniere_tlnr` (`id`, `sid`, `turnier`, `snr`, `name`, `birthYear`, `geschlecht`, `verein`, `twz`, `start_dwz`, `mgl_nr`, `PKZ`, `zps`, `rankingPos`, `sum_punkte`, `sum_wins`, `published`) VALUES
(1, 1, 1, 1, 'Turm,Anna', 1990, 'W', 'SC Testheim', 1800, 1800, 1, '1001', '10101', 1, 1.0, 1, 1),
(2, 1, 1, 2, 'Laeufer,Clara', 2005, 'W', 'SV Musterstadt', 1750, 1750, 1, '1003', '10102', 2, 0.5, 0, 1),
(3, 1, 1, 3, 'Springer,Bernd', 1985, 'M', 'SC Testheim', 1600, 1600, 2, '1002', '10101', 3, 0.5, 0, 1),
(4, 1, 1, 4, 'Bauer,David', 1970, 'M', 'SV Musterstadt', 1500, 1500, 2, '1004', '10102', 4, 0.0, 0, 1);

INSERT INTO `#__clm_turniere_tlnr_wl` (`id`, `sid`, `turnier`, `snr`, `name`, `birthYear`, `geschlecht`, `verein`, `twz`, `waiting_list_nr`) VALUES
(1, 1, 1, 1, 'Dame,Emil', 2000, 'M', 'SC Testheim', 1400, 1);

INSERT INTO `#__clm_turniere_rnd_termine` (`id`, `sid`, `name`, `turnier`, `dg`, `nr`, `datum`, `startzeit`, `tl_ok`, `published`) VALUES
(1, 1, 'Runde 1', 1, 1, 1, '2026-10-01', '10:00:00', 1, 1);

INSERT INTO `#__clm_turniere_rnd_spl` (`id`, `sid`, `turnier`, `runde`, `paar`, `brett`, `dg`, `tln_nr`, `heim`, `spieler`, `gegner`, `ergebnis`, `kampflos`, `gemeldet`, `pgn`) VALUES
(1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 4, 1, 0, 1, ''),
(2, 1, 1, 1, 1, 1, 1, 4, 0, 4, 1, 0, 0, 1, ''),
(3, 1, 1, 1, 2, 2, 1, 2, 1, 2, 3, 2, 0, 1, ''),
(4, 1, 1, 1, 2, 2, 1, 3, 0, 3, 2, 2, 0, 1, '');

INSERT INTO `#__clm_online_registration` (`id`, `tid`, `name`, `vorname`, `birthYear`, `geschlecht`, `club`, `email`, `timestamp`, `comment`) VALUES
(1, 1, 'Koenig', 'Frieda', 1995, 'W', 'SV Musterstadt', 'frieda@example.invalid', 1790000000, '');

INSERT INTO `#__clm_categories` (`id`, `name`, `sid`, `dateStart`, `dateEnd`, `published`, `params`) VALUES
(1, 'Testkategorie', 1, '2026-09-01', '2027-05-31', 1, '');

INSERT INTO `#__clm_termine` (`id`, `name`, `beschreibung`, `host`, `startdate`, `enddate`, `published`, `event_link`) VALUES
(1, 'Testtermin', 'Sitzung', '10101', '2026-11-01', '2026-11-01', 1, '');
