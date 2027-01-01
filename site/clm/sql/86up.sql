--
-- @ Chess League Manager (CLM) Component
-- @Copyright (C) 2008-2026 CLM Team.  All rights reserved
-- @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
-- @link https://chessleaguemanager.org

--
-- 5.1.5 Vorlagen für Ligen und Mannschaftsturniere (#153)
--

CREATE TABLE IF NOT EXISTS `#__clm_liga_template` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '',
  `liga_mt` int UNSIGNED NOT NULL DEFAULT 0 COMMENT '0 = Liga, 1 = Mannschaftsturnier',
  `fields` text NOT NULL COMMENT 'Spalten aus clm_liga',
  `params` text NOT NULL COMMENT 'Parameter aus clm_liga',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=UTF8MB4 AUTO_INCREMENT=1 ;

INSERT IGNORE INTO `#__clm_liga_template` (`id`, `name`, `liga_mt`, `fields`, `params`) VALUES
(1, 'Liga, 8 Bretter, 10 Mannschaften', 0, 'teil=10\nstamm=8\nersatz=8\nrunden=9\ndurchgang=1\nrunden_modus=1\nheim=0\nersatz_regel=0\nsieg=1\nremis=0.5\nnieder=0\nantritt=0\nman_sieg=2\nman_remis=1\nman_nieder=0\nman_antritt=0\nsieg_bed=1\nb_wertung=0\ntiebr1=0\ntiebr2=0\ntiebr3=0\nauf=0\nauf_evtl=0\nab=0\nab_evtl=0\nanzeige_ma=0\nmail=0\nsl_mail=0\norder=0\nFIDEcco=GER', 'incl_to_season=1'),
(2, 'Liga, 4 Bretter, 8 Mannschaften', 0, 'teil=8\nstamm=4\nersatz=4\nrunden=7\ndurchgang=1\nrunden_modus=1\nheim=0\nersatz_regel=0\nsieg=1\nremis=0.5\nnieder=0\nantritt=0\nman_sieg=2\nman_remis=1\nman_nieder=0\nman_antritt=0\nsieg_bed=1\nb_wertung=0\ntiebr1=0\ntiebr2=0\ntiebr3=0\nauf=0\nauf_evtl=0\nab=0\nab_evtl=0\nanzeige_ma=0\nmail=0\nsl_mail=0\norder=0\nFIDEcco=GER', 'incl_to_season=1'),
(3, 'Schweizer System, 4 Bretter, 7 Runden', 1, 'teil=16\nstamm=4\nersatz=2\nrunden=7\ndurchgang=1\nrunden_modus=3\nheim=0\nersatz_regel=0\nsieg=1\nremis=0.5\nnieder=0\nantritt=0\nman_sieg=2\nman_remis=1\nman_nieder=0\nman_antritt=0\nsieg_bed=1\nb_wertung=0\ntiebr1=5\ntiebr2=1\ntiebr3=0\nauf=0\nauf_evtl=0\nab=0\nab_evtl=0\nanzeige_ma=0\nmail=0\nsl_mail=0\norder=0\nFIDEcco=GER', 'incl_to_season=0');
