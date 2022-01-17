-- phpMyAdmin SQL Dump
-- version 4.5.4.1
-- http://www.phpmyadmin.net
--
-- Client :  localhost
-- Généré le :  Jeu 09 Juillet 2020 à 13:31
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
-- Structure de la table `pierres_mineraux`
--

CREATE TABLE `pierres_mineraux` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) COLLATE utf8_bin NOT NULL,
  `img` varchar(255) COLLATE utf8_bin NOT NULL,
  `description` text COLLATE utf8_bin NOT NULL,
  `html-code` varchar(50) COLLATE utf8_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `pierres_mineraux`
--

INSERT INTO `pierres_mineraux` (`id`, `nom`, `img`, `description`, `html-code`) VALUES
(1, 'Agate', 'agate', 'L\'Agate attire la chance, aide à l\'ancrage et stabilise les énergies de l\'aura et du physique. Elle participe à équilibrer le physique, l\'émotionnel et l\'intellectuel et aide à éliminer les blocages énergétiques. \r\nL\'Agate apaise les angoisses et la colère intérieure. Elle renforcer la confiance en soi, favorise l\'introspection et donne du courage dans les moments difficiles. L\'Agate développe la concentration, favorise la clairvoyance et la contemplation.', 'agate'),
(2, 'Amazonite', 'amazonite', 'L\'amazonite apporte de la sérénité et écarte les pensées négatives. Elle aide à développer la tendresse, la douceur, la sincérité, apporte du bonheur, apaise la frustration et équilibre l\'humeur.\r\nL\'amazonite permet de lutter contre la dépression, renforce le système immunitaire et aide à réduire le problèmes liés au cholestérol, au triglycéride, à l\'hépatique et aux reins. L\'Amazonite soulage les rhumatismes, les crampes et apaise les ardeurs. Elle aiderai à lutter contre l\'ostéoporose, contre les caries et contre la perte de cheveux.', 'amazonite'),
(3, 'Améthyste', 'amethyste', 'L\'Améthyste apporte l\'humilité, la sagesse, stimule la créativité et l\'imagination. Elle favorise la méditation, apaise la colère, la peur, l\'anxiété, les angoisses, la tristesse et le chagrin. L\'Améthyste purifie le corps et l\'esprit, apporte le calme et la paix intérieure.', 'amethyste'),
(4, 'Apatite', 'apatite', 'L\'apatite apaise les troubles émotionnels, apporte le calme, réduit la timidité, donne confiance en soi et aide à la prise de décisions. L\'Apatite stimule fortement la créativité, l\'imagination, la concentration, donne de la motivation et favorise la communication.\r\nL\'Apatite stimule le système digestif, favorise l\'introspection et aiderait à réduire l\'appétit donc recommandée pour les régimes. Elle renforce les dents, les os, soulage les problèmes liés aux articulations et aide la réparation des fractures.', 'apatite'),
(5, 'Aventurine', 'aventurine', 'L\'Aventurine aide à l\'introspection, apporte confiance en soi, détermination, aide à la prise de décisions et stimule la créativité. Elle aide à résoudre les problèmes émotionnels, apaise le stress, la nervosité, la colère, attire la chance et apporte de l\'optimisme. Le couple Aventurine - Citrine est une association puissante pour attirer la chance et l\'abondance. \r\nL\'Aventurine diminue le stress et aide à combattre les difficultés à s\'endormir. Elle renforce le coeur, le foie et la vésicule biliaire. L\'Aventurine apporte bonheur et prospérité financière.', 'aventurine'),
(6, 'Cornaline', 'cornaline', 'La Cornaline donne vitalité, favorise la résolution de problèmes et stimule la concentration ainsi que la créativité. Elle apaise la colère, lutte contre la dépression, réduit la timidité et stimule l\'élocution.\r\nLa Cornaline soulage les rhumatismes, aide à la cicatrisation des plaies, renforce le système circulatoire et le coeur. Elle renforce les os et les ligaments, soulage les maux de ventre et stimule la digestion.', 'cornaline'),
(7, 'Cristal de roche', 'cristal-de-roche', 'Le Cristal de roche favorise l\'introspection, stimule l\'imagination, et aide à développer la voyance et les capacités extra-sensorielles. Elle est utilisée pour renforcer les méditations, atténue les peurs, apporte de l\'énergie et amplifie les vertus des pierres à proximité.', 'cristal-de-roche'),
(8, 'Fluorine', 'fluorine', 'La Fluorine donne de la confiance en soi, améliore la concentration ainsi que la mémoire, l\'inventivité et la productivité. Elle apaise la colère, la tristesse, les angoisses, le stress, diminue l\'instabilité émotionnelle et lève les blocages psychologiques et les pensées négatives. Elle fortifie le système immunitaire, aide à lutter contre le cholestérol, les problèmes de vertiges et la pression artérielle.', 'fluorine'),
(9, 'Hématite', 'hematite', 'L\'Hématite aide à s\'encrer, à équilibrer le corps et l\'esprit et stimule la régénération. Elle donne confiance en soi, améliore la communication, la concentration et la mémoire.\r\nL\'Hématite dissipe la négativité, apporte la paix intérieure, favorise l\'assimilation du fer dans le sang, aide à lutter contre les excès et renforce la persévérance.', 'hematite'),
(10, 'Howlite', 'howlite', 'L\'Howlite dissipe les craintes, favorise la communication, la prise de décisions, apporte le calme, l\'équilibre et la sérénité. \r\nElle stimule le système digestif, l\'estomac, le foie et permet une consolidation des os, des ongles et des cheveux.', 'howlite'),
(11, 'Jade', 'jade', 'Le Jade renforce l\'honnêteté, la tempérance et la tolérance. Elle équilibre l\'esprit, réduit la culpabilité, apporte de la sagesse, aide à la méditation et à la négociation.\r\nLe Jade apaise la nervosité, atténue les vertiges, dissout les problèmes physiques d\'origine nerveuse et éloigne les énergies négatives.', 'jade'),
(12, 'Labradorite', 'labradorite', 'La Labradorite protège des mauvaises énergies en les absorbant, il faut donc la nettoyer souvent. Elle harmonise et rééquilibre les énergies du corps, fortifie l\'intuition et développe les capacités médiumniques.', 'labradorite'),
(13, 'Lapis-Lazuli ', 'lapis-lazuli ', 'Le Lapis-lazuli apporte confiance, plénitude, paix intérieure et aide à communiquer ses sentiments et ses émotions. Elle apaise le stress, favorise l’honnêteté, le discernement, stimule l\'intelligence, atténue les vertiges, les insomnies et soulage les maux de tête et les migraines.', 'lapis-lazuli '),
(14, 'Malachite', 'malachite', 'La Malachite donne de l\'assurance et améliore la persuasion. Elle stimule l\'imagination, dissipe les angoisses et les craintes en apportant discernement, compassion et plénitude. La malachite harmonise les relations avec les autres, ouvre les chakras et équilibre les énergies corporelles. Elle permet également une meilleure interprétations de ses rêves et absorbe puissamment les douleurs.', 'malachite'),
(15, 'Obsidienne', 'obsidienne', 'L\'Obsidienne crée un puissant bouclier de protection qui protège et renvoie les énergies négatives. Elle apporte la paix intérieure, la lucidité, stimule l\'intuition, soulage les douleurs, aide à cicatriser les plaies et renforce le mental contre les instabilités.', 'obsidienne'),
(16, 'Oeil de Tigre ', 'oeil-de-tigre ', 'L\'Oeil de tigre éloigne le mauvais oeil, la jalousie, les sortilèges et les énergies négatives. Elle renforce la persévérance, la logique, aide à l\'introspection et dissipe le mal-être. L\'Oeil de tigre stimule la créativité et équilibre les émotions.', 'oeil-de-tigre '),
(17, 'Pierre de lave', 'pierre-de-lave', 'La Pierre de lave apporte joie, courage, force, confiance en soi et sérénité. Elle aide à surmonter les blocages, les émotions négatives et les traumatismes. La Pierre de lave apaise la colère, la frustration, dissipe les peurs et les doutes. Elle permet un ancrage puissant du corps et de l\'esprit, apporte la stabilité émotionnelle et aide à se surpasser.\r\nLa Pierre de lave renforce les organes en les revitalisant et améliore les fonctions de l\'organisme.', 'pierre-de-lave'),
(18, 'Pierre de lune', 'pierre-de-lune', 'La Pierre de Lune apporte de l\'intuition, harmonise les émotions et stimule la créativité. Elle développe la sensibilité, la douceur, favorise les rêves et aide la prise de décision.', 'pierre-de-lune'),
(19, 'Quartz rose', 'quartz-rose', 'Le Quartz Rose apporte la paix intérieure, l\'amour, la tendresse et l\'amitié. Elle aide la cicatrisation des plaies et lutter contre la dépression. Placer un Quartz Rose et une Tourmaline Noire dans une chambre augmenterait la qualité du sommeil et ferait disparaître les cauchemars.', 'quartz-rose'),
(20, 'Rhodonite', 'rhodonite', 'La Rhodonite apaise les craintes excessives, les angoisses, la colère, le stress et stimule l\'apprentissage. Elle apporte de la tendresse et de la douceur favorisant les relations affectueuses. La Rhodonite aide à surmonter les traumatismes émotionnels et les rancunes.\r\nElle stimule l\'organisme et renforce le système immunitaire.', 'rhodonite'),
(21, 'Sodalite', 'sodalite', 'La Sodalite apporte du courage, favorise l\'humilité, la fidélité et améliore la logique. Elle apaise les craintes et les peurs, élimine le sentiment de culpabilité, favorise la médiumnité et diminue l\'hypersensibilité. La Sodalite aide à lutter contre l\'hypertension, donne de la confiance en soi, stimule la créativité, la concentration et facilite la communication.', 'sodalite'),
(22, 'Tourmaline noire', 'tourmaline-noire', 'La tourmaline protège très efficacement contre les ondes électromagnétiques et les énergies négatives. Elle permet de s\'encrer, de se protéger des influences extérieures et diminue l\'hyperactivité.', 'tourmaline-noire'),
(23, 'Turquoise', 'turquoise', 'La turquoise apaise la colère, favorise le lâcher-prise, la communication. Elle stimule l\'intuition, l\'amour, l\'amitié, équilibre l\'humeur, permet de trouver la paix intérieure et protège lors des voyages.\r\nLa Turquoise soulage les douleurs, les rhumatismes, l\'hyperacidité, renforce le système immunitaire, aide à lutter contres les excès et détoxifie. ', 'turquoise'),
(24, 'Unakite', 'unakite', 'L\'Unakite favorise l\'introspection, aide à résoudre les blocages liés au passé, apprend à relativiser et à prendre du recul. Elle soulage et régule les problèmes de foie, d\'intestin et de vésicule biliaire.\r\nL\'Unakite soulage sur les problèmes osseux, les rhumatismes et les fractures. Elle renforce également le système immunitaire. ', 'unakite');

-- --------------------------------------------------------

--
-- Structure de la table `pierre_theme`
--

CREATE TABLE `pierre_theme` (
  `id_themes` int(11) NOT NULL,
  `pierre` varchar(50) COLLATE utf8_bin NOT NULL,
  `theme1` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `theme2` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `theme3` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `theme4` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `theme5` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `theme6` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `theme7` varchar(50) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `pierre_theme`
--

INSERT INTO `pierre_theme` (`id_themes`, `pierre`, `theme1`, `theme2`, `theme3`, `theme4`, `theme5`, `theme6`, `theme7`) VALUES
(1, 'Amazonite', 'Stress\r\n', 'Créativité', NULL, NULL, NULL, NULL, NULL),
(2, 'Améthyste ', 'Angoisse\r\n', 'Concentration ', 'Intuition ', 'Méditation  ', 'Prise de décisions', NULL, NULL),
(3, 'Aventurine ', 'Chance\r\n', 'Joie ', 'Protection  ', 'Tranquillité ', NULL, NULL, NULL),
(4, 'Citrine ', 'Apaisant\r\n', 'Concentration', NULL, NULL, NULL, NULL, NULL),
(5, 'Cornaline ', 'Argent\r\n', 'Joie ', 'Peur ', 'Rhumatismes ', 'Timidité ', 'Tristesse ', 'Vitalité'),
(6, 'Cristal de roche', 'Imagination\r\n', 'Méditation ', 'Médiumnité', NULL, NULL, NULL, NULL),
(7, 'Fluorine', 'Intuition\r\n', 'Méditation', NULL, NULL, NULL, NULL, NULL),
(8, 'Labradorite', 'Protection', NULL, NULL, NULL, NULL, NULL, NULL),
(9, 'Lapis-lazuli', 'Amour\r\n', 'Angoisse ', 'Créativité ', 'Intuition ', 'Joie ', 'Maux de tête', NULL),
(10, 'Malachite', 'Douleurs \r\n', NULL, NULL, NULL, NULL, NULL, NULL),
(11, 'Obsidienne', 'Ancrage \r\n', 'Concentration  ', 'Protection', NULL, NULL, NULL, NULL),
(12, 'Oeil de Tigre', 'Concentration\r\n', 'Protection', NULL, NULL, NULL, NULL, NULL),
(13, 'Quartz rose', 'Amour \r\n', 'Angoisse  ', 'Créativité ', NULL, NULL, NULL, NULL),
(14, 'Rhodonite', 'Bouffées de Chaleur\r\n', NULL, NULL, NULL, NULL, NULL, NULL),
(15, 'Tourmaline noire', '', NULL, NULL, NULL, NULL, NULL, NULL);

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
  `img` varchar(255) COLLATE utf8_bin NOT NULL,
  `img_number` tinyint(10) NOT NULL,
  `html-code` varchar(50) COLLATE utf8_bin DEFAULT NULL,
  `breloque` varchar(50) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `produits_bra`
--

INSERT INTO `produits_bra` (`id`, `nom`, `description`, `prix`, `quantite`, `type`, `img`, `img_number`, `html-code`, `breloque`) VALUES
(1, 'Bracelet Obsidienne ', 'Pierre de protection très puissante. Elle crée un bouclier contre les énergies négatives, dissout les colères et favorise la concentration lors de la méditation.', '18', 9, 'Obsidienne', 'obsidienne', 1, 'obsidienne', NULL),
(2, 'Bracelet Aventurine ', 'Pierre de chance et d\'optimisme, elle apporte bonheur et prospérité financière.', '15', 5, 'Aventurine', 'aventurine', 1, 'aventurine', 'Arbre de vie'),
(4, 'Bracelet Améthyste', 'Elévation, purification, lâcher-prise, sagesse. Chasse les pensées obsessionnelles. Sommeil paisible, évite le ressassement. C\'est la pierre de l\'humilité et de la sagesse. Portée en bracelet, elle vous apportera calme et apaisement tout au long de la journée. \r\n', '15', 2, 'Améthyste', 'amethyste', 1, 'amethyste', 'Arbre de vie'),
(5, 'Bracelet Pierre de lave', 'Ancrage\r\n', '15', 7, 'Oeil de Tigre | Pierre de lave', 'oeil-de-tigre-pierre-lave', 1, 'pierre-de-lave', NULL),
(6, 'Bracelet Oeil de tigre', 'Pierre de protection, elle libère une énergie positive qui permet de renvoyer les ondes négatives. Elle protège des attaques émotionnelles et de jalousie. Protection contre le mauvais oeil.\r\n', '15', 10, 'Oeil de Tigre', 'oeil-de-tigre', 1, 'oeil-de-tigre', NULL),
(7, 'Bracelet Labradorite', 'Joue à la fois le rôle de bouclier et d\'éponge. Elle protège des mots d\'autrui et absorbe les énergies négatives.\r\n', '18', 3, 'Labradorite', 'labradorite', 1, 'labradorite', NULL),
(8, 'Bracelet Fluorine', 'Dissipe toute forme de désorganisation. Elle est de tous les cristaux la plus efficace en la matière. Elle est d\'une grande aide quand on doit trouver une idée ou agir en toute impartialité et objectivité. Elle renforce les défenses immunitaires qui aident contre les états de mal être.\r\n', '15', 7, 'Fluorine', 'fluorine', 1, 'fluorine', NULL),
(9, 'Bracelet Quartz', 'Propage une énergie pure et puissante. Protège des mauvaises influences d\'autrui. Il apporte énergie, clarté d\'esprit et débrasse son porteur des énergies négatives et du mal être. Il favorise la mémoire, l\'imagination et la voyance.\r\n', '10', 5, 'Quartz', 'quartz', 1, 'quartz', 'Arbre de vie'),
(10, 'Bracelet Cornaline', 'Redonne vitalité et énergie, favorise la résolution des problèmes, la réussite dans les affaires, donne confiance aux timides. Soulage les rhumatismes, l\'arthrose ainsi que les maux de ventre.\r\n', '10', 9, 'Cornaline', 'cornaline', 6, 'cornaline', NULL),
(11, 'Bracelet Lapis Lazuli', '', '10', 10, 'lapiz-lazuli', 'lapiz', 6, 'lapiz', NULL),
(12, 'Bracelet Malachite', '', '10', 10, 'malachite', 'malachite', 2, 'malachite', NULL),
(13, 'Bracelet Quartz Rose', '', '10', 10, 'quartz-rose', 'quartz-rose', 2, 'quartz-rose', NULL),
(14, 'Bracelet Rhodonite', '', '10', 10, 'Rhodonite', 'rhodonite', 1, 'rhodonite', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `nom` varchar(255) COLLATE utf8_bin NOT NULL,
  `username` varchar(20) COLLATE utf8_bin NOT NULL,
  `password` varchar(20) COLLATE utf8_bin NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Contenu de la table `users`
--

INSERT INTO `users` (`nom`, `username`, `password`, `id`) VALUES
('Gianni', 'gia2001BZZhzE', 'RNAZYedq2k9t7rc9VPzb', 1),
('Marisol', 'Mar1966LEhKtT', 'J6Kf2A7dXdT9ZuT8wX9K', 2),
('Clement', 'cle2001U3kffJ', 'y4SfDDaBY5Keza7kqDH9', 3),
('test', 'test', 'test', 4);

--
-- Index pour les tables exportées
--

--
-- Index pour la table `pierres_mineraux`
--
ALTER TABLE `pierres_mineraux`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `produits_bra`
--
ALTER TABLE `produits_bra`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables exportées
--

--
-- AUTO_INCREMENT pour la table `pierres_mineraux`
--
ALTER TABLE `pierres_mineraux`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
--
-- AUTO_INCREMENT pour la table `produits_bra`
--
ALTER TABLE `produits_bra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
