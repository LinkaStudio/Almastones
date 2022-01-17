-- phpMyAdmin SQL Dump
-- version 4.5.4.1
-- http://www.phpmyadmin.net
--
-- Client :  localhost
-- Généré le :  Mar 19 Mai 2020 à 17:31
-- Version du serveur :  5.7.11
-- Version de PHP :  7.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `pierres`
--

-- --------------------------------------------------------

--
-- Structure de la table `pierre_theme`
--

CREATE TABLE `pierre_theme` (
  `pierre` varchar(50) COLLATE utf8_bin NOT NULL,
  `themes` tinytext COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `pierre_theme`
--

INSERT INTO `pierre_theme` (`pierre`, `themes`) VALUES
('Amazonite', 'Stress\r\nCréativité\r\n'),
('Améthyste ', 'Angoisse\r\nConcentration\r\nIntuition\r\nMéditation \r\nPrise de décisions'),
('Aventurine ', 'Chance\r\nJoie\r\nProtection \r\nTranquillité '),
('Citrine ', 'Apaisant\r\nConcentration'),
('Cornaline ', 'Argent\r\nJoie\r\nPeur\r\nRhumatismes\r\nTimidité\r\nTristesse\r\nVitalité'),
('Cristal de roche', 'Imagination\r\nMéditation\r\nMédiumnité'),
('Fluorine', 'Intuition\r\nMéditation'),
('Labradorite', 'Protection'),
('Lapis-lazuli', 'Amour\r\nAngoisse\r\nCréativité\r\nIntuition\r\nJoie\r\nMaux de tête\r\n'),
('Malachite', 'Douleurs \r\n'),
('Obsidienne', 'Ancrage \r\nConcentration \r\nProtection'),
('Œil de tigre', 'Concentration\r\nProtection'),
('Quartz rose', 'Amour \r\nAngoisse \r\nCréativité \r\n'),
('Rhodonite', 'Bouffées de Chaleur\r\n'),
('Tourmaline noire', '');

-- --------------------------------------------------------

--
-- Structure de la table `produits_bra`
--

CREATE TABLE `produits_bra` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) COLLATE utf8_bin NOT NULL,
  `description` text COLLATE utf8_bin NOT NULL,
  `prix` decimal(10,0) NOT NULL,
  `quantite` int(11) DEFAULT NULL,
  `type` varchar(255) COLLATE utf8_bin NOT NULL,
  `img` varchar(255) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `produits_bra`
--

INSERT INTO `produits_bra` (`id`, `nom`, `description`, `prix`, `quantite`, `type`, `img`) VALUES
(1, 'Bracelet obsidienne ', 'Pierre de protection très puissante. Elle crée un bouclier contre les énergies négatives, dissout les colères et favorise la concentration lors de la méditation.', '18', 9, 'Obsidienne', 'Obsidienne'),
(2, 'Bracelet Aventurine ', 'Pierre de chance et d’optimisme, elle apporte bonheur et prospérité financière.', '15', 5, 'Aventurine', 'Aventurine'),
(3, 'Bracelet 7 Chakras', 'Super génial\r\n', '15', 5, '7 Chakras', '7 Chakras'),
(4, 'Bracelet Améthyste', 'Elévation, purification, lâcher-prise, sagesse. Chasse les pensées obsessionnelles. Sommeil paisible, évite le ressassement. C’est la pierre de l’humilité et de la sagesse. Portée en bracelet, elle vous apportera calme et apaisement tout au long de la journée. \r\n', '15', 2, 'Améthyste', 'Améthyste'),
(5, 'Bracelet Pierre de lave', 'Ancrage\r\n', '15', 7, 'Oeil de Tigre | Pierre de lave', 'Pierre de lave'),
(6, 'Bracelet Oeil de tigre', 'Pierre de protection, elle libère une énergie positive qui permet de renvoyer les ondes négatives. Elle protège des attaques émotionnelles et de jalousie. Protection contre le mauvais œil.\r\n', '15', 10, 'Oeil de Tigre', 'Oeil de tigre'),
(7, 'Bracelet Labradorite', 'Joue à la fois le rôle de bouclier et d’éponge. Elle protège des mots d’autrui et absorbe les énergies négatives.\r\n', '18', 3, 'Labradorite', 'Labradorite'),
(8, 'Bracelet Fluorine', 'Dissipe toute forme de désorganisation. Elle est de tous les cristaux la plus efficace en la matière. Elle est d’une grande aide quand on doit trouver une idée ou agir en toute impartialité et objectivité. Elle renforce les défenses immunitaires qui aident contre les états de mal être.\r\n', '15', 7, 'Fluorine', 'Fluorine'),
(9, 'Bracelet Quartz', 'Propage une énergie pure et puissante. Protège des mauvaises influences d’autrui. Il apporte énergie, clarté d’esprit et débrasse son porteur des énergies négatives et du mal être. Il favorise la mémoire, l’imagination et la voyance.\r\n', '10', 5, 'Quartz', 'Quartz'),
(10, 'Bracelet Cornaline', 'Redonne vitalité et énergie, favorise la résolution des problèmes, la réussite dans les affaires, donne confiance aux timides. Soulage les rhumatismes, l’arthrose ainsi que les maux de ventre.\r\n', '10', 9, 'Cornaline', 'Cornaline');

-- --------------------------------------------------------

--
-- Structure de la table `themes_pierre`
--

CREATE TABLE `themes_pierre` (
  `id` int(11) NOT NULL,
  `theme` varchar(50) COLLATE utf8_bin NOT NULL,
  `pierres` tinytext COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `themes_pierre`
--

INSERT INTO `themes_pierre` (`id`, `theme`, `pierres`) VALUES
(1, 'Amour ', ''),
(2, 'Ancrage ', ''),
(3, 'Angoisse ', ''),
(4, 'Apaisant ', ''),
(5, 'Argent ', ''),
(6, 'Bouffées ', ''),
(7, 'Chance ', ''),
(8, 'Concentration ', ''),
(9, 'Créativité ', ''),
(10, 'Douleurs ', ''),
(11, 'Imagination ', ''),
(12, 'Intuition ', ''),
(13, 'Joie ', ''),
(14, 'Maux de tête', ''),
(15, 'Méditation ', ''),
(16, 'Médiumnité ', ''),
(17, 'Optimisme ', ''),
(18, 'Peur ', ''),
(19, 'Prise de décisions', ''),
(20, 'Protection', ''),
(21, 'Rhumatismes', ''),
(22, 'Stress', ''),
(23, 'Timidité', ''),
(24, 'Tranquillité', ''),
(25, 'Tristesse', ''),
(26, 'Vitalité', '');

--
-- Index pour les tables exportées
--

--
-- Index pour la table `produits_bra`
--
ALTER TABLE `produits_bra`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `themes_pierre`
--
ALTER TABLE `themes_pierre`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables exportées
--

--
-- AUTO_INCREMENT pour la table `produits_bra`
--
ALTER TABLE `produits_bra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT pour la table `themes_pierre`
--
ALTER TABLE `themes_pierre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
