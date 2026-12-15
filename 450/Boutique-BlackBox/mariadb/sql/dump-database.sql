-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : mariadb:3306
-- Généré le : mer. 30 juil. 2025 à 06:36
-- Version du serveur : 11.8.2-MariaDB-ubu2404
-- Version de PHP : 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `tpi_parankoka`
--

-- --------------------------------------------------------

--
-- Structure de la table `illustration`
--

CREATE TABLE `illustration` (
  `idIllustration` int(11) NOT NULL,
  `image` longtext NOT NULL,
  `idObject` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Déchargement des données de la table `illustration`
--

INSERT INTO `illustration` (`idIllustration`, `image`, `idObject`) VALUES
(1, '/img/1.jpeg', 1),
(3, '/img/3.jpeg', 2),
(4, '/img/4.jpeg', 3),
(5, '/img/5.jpeg', 3),
(6, '/img/6.jpeg', 4),
(7, '/img/7.jpeg', 4),
(8, '/img/8.jpeg', 5),
(9, '/img/9.jpeg', 6),
(10, '/img/10.jpeg', 6),
(11, '/img/11.jpeg', 7),
(12, '/img/12.jpeg', 7),
(13, '/img/13.jpeg\n', 8),
(14, '/img/14.jpeg', 8),
(15, '/img/15.jpeg', 9),
(16, '/img/16.jpeg', 9),
(17, '/img/17.jpeg', 10),
(18, '/img/18.jpeg', 10),
(19, '/img/19.jpeg', 11),
(20, '/img/20.jpeg', 11),
(21, '/img/21.jpeg', 12),
(22, '/img/22.jpeg', 12);

-- --------------------------------------------------------

--
-- Structure de la table `object`
--

CREATE TABLE `object` (
  `idObject` int(11) NOT NULL,
  `title` varchar(45) NOT NULL,
  `shortDescription` varchar(100) NOT NULL,
  `longDescription` longtext NOT NULL,
  `startDateTime` datetime NOT NULL,
  `endDateTime` datetime NOT NULL,
  `basicPrice` decimal(10,2) NOT NULL,
  `totalStock` int(11) NOT NULL,
  `remainingStock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Déchargement des données de la table `object`
--

INSERT INTO `object` (`idObject`, `title`, `shortDescription`, `longDescription`, `startDateTime`, `endDateTime`, `basicPrice`, `totalStock`, `remainingStock`) VALUES
(1, 'Air Pods Max', 'Casque du future', 'Le Lorem Ipsum \nest simplement du faux texte employé dans la composition et la mise en page avant \nimpression. Le Lorem Ipsum est le faux texte standard de l\'imprimerie depuis les \nannées 1500, quand un imprimeur anonyme assembla ensemble des morceaux de texte \npour réaliser un livre spécimen de polices de texte. Il n\'a pas fait que \nsurvivre cinq siècles, mais s\'est aussi adapté à la bureautique informatique, \nsans que son contenu n\'en soit modifié. Il a été popularisé dans les années 1960\ngrâce à la vente de feuilles Letraset contenant des passages du Lorem Ipsum, et, \nplus récemment, par son inclusion dans des applications de mise en page de texte, \ncomme Aldus PageMaker.', '2025-05-08 08:00:00', '2028-05-12 08:00:00', 600.00, 4, 2),
(2, 'Luna', 'La Lune by Iphone 15 Pro Max', 'Le Lorem Ipsum \nest simplement du faux texte employé dans la composition et la mise en page avant \nimpression. Le Lorem Ipsum est le faux texte standard de l\'imprimerie depuis les \nannées 1500, quand un imprimeur anonyme assembla ensemble des morceaux de texte \npour réaliser un livre spécimen de polices de texte. Il n\'a pas fait que \nsurvivre cinq siècles, mais s\'est aussi adapté à la bureautique informatique, \nsans que son contenu n\'en soit modifié. Il a été popularisé dans les années 1960 \ngrâce à la vente de feuilles Letraset contenant des passages du Lorem Ipsum, et, \nplus récemment, par son inclusion dans des applications de mise en page de texte, \ncomme Aldus PageMaker.', '2028-05-12 08:00:00', '2028-06-12 08:00:00', 1000000.00, 1, 1),
(3, 'Tapis de souris', 'Glisser sur cette beauté', 'Le \nLorem Ipsum est simplement du faux texte employé dans la composition et la mise \nen page avant impression. Le Lorem Ipsum est le faux texte standard de \nl\'imprimerie depuis les années 1500, quand un imprimeur anonyme assembla \nensemble des morceaux de texte pour réaliser un livre spécimen de polices de \ntexte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi adapté à la \nbureautique informatique, sans que son contenu n\'en soit modifié. Il a été \npopularisé dans les années 1960 grâce à la vente de feuilles Letraset contenant \ndes passages du Lorem Ipsum, et, plus récemment, par son inclusion dans des \napplications de mise en page de texte, comme Aldus PageMaker.', '2025-05-08 08:00:00', '2025-05-10 08:00:00', 25.00, 1, 1),
(4, 'Chargeur à induction', 'Charger \nvotre téléphone rapidement sans câble', 'Le Lorem Ipsum est simplement du faux \ntexte employé dans la composition et la mise en page avant impression. Le Lorem \nIpsum est le faux texte standard de l\'imprimerie depuis les années 1500, quand \nun imprimeur anonyme assembla ensemble des morceaux de texte pour réaliser un \nlivre spécimen de polices de texte. Il n\'a pas fait que survivre cinq siècles, \nmais s\'est aussi adapté à la bureautique informatique, sans que son contenu \nn\'en soit modifié. Il a été popularisé dans les années 1960 grâce à la vente de \nfeuilles Letraset contenant des passages du Lorem Ipsum, et, plus récemment, par \nson inclusion dans des applications de mise en page de texte, comme Aldus \nPageMaker.', '2026-04-08 08:00:00', '2028-05-12 08:00:00', 49.90, 3, 1),
(5, 'RJ45', 'Faites passer vos données à 10 GIABITS/S', 'Le \nLorem Ipsum est simplement du faux texte employé dans la composition et la mise \nen page avant impression. Le Lorem Ipsum est le faux texte standard de \nl\'imprimerie depuis les années 1500, quand un imprimeur anonyme assembla \nensemble des morceaux de texte pour réaliser un livre spécimen de polices de \ntexte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi adapté à la \nbureautique informatique, sans que son contenu n\'en soit modifié. Il a été \npopularisé dans les années 1960 grâce à la vente de feuilles Letraset contenant \ndes passages du Lorem Ipsum, et, plus récemment, par son inclusion dans des \napplications de mise en page de texte, comme Aldus PageMaker.', '2025-04-08 08:00:00', '2025-05-08 08:00:00', 29.50, 10, 2),
(6, 'Adaptateur Ethernet', 'USB 3.0\n1000Bits', 'Le Lorem Ipsum est simplement du faux texte employé dans la \ncomposition et la mise en page avant impression. Le Lorem Ipsum est le faux texte \nstandard de l\'imprimerie depuis les années 1500, quand un imprimeur anonyme \nassembla ensemble des morceaux de texte pour réaliser un livre spécimen de \npolices de texte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi \nadapté à la bureautique informatique, sans que son contenu n\'en soit modifié. Il \na été popularisé dans les années 1960 grâce à la vente de feuilles Letraset \ncontenant des passages du Lorem Ipsum, et, plus récemment, par son inclusion dans \ndes applications de mise en page de texte, comme Aldus PageMaker.', '2025-04-08 08:00:00', '2026-05-08 08:00:00', 11.65, 2, 2),
(7, 'MySafe USB 3.0', 'Case External \nDisk', 'Le Lorem Ipsum est simplement du faux texte employé dans la composition et \nla mise en page avant impression. Le Lorem Ipsum est le faux texte standard de \nl\'imprimerie depuis les années 1500, quand un imprimeur anonyme assembla \nensemble des morceaux de texte pour réaliser un livre spécimen de polices de \ntexte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi adapté à la \nbureautique informatique, sans que son contenu n\'en soit modifié. Il a été \npopularisé dans les années 1960 grâce à la vente de feuilles Letraset contenant \ndes passages du Lorem Ipsum, et, plus récemment, par son inclusion dans des \napplications de mise en page de texte, comme Aldus PageMaker.', '2025-04-08 08:00:00', '2025-12-08 08:00:00', 14.50, 50, 2),
(8, 'KONIG_DESIGN', 'Poche pour \nordinateur portable', 'Le Lorem Ipsum est simplement du faux texte employé dans la \ncomposition et la mise en page avant impression. Le Lorem Ipsum est le faux texte \nstandard de l\'imprimerie depuis les années 1500, quand un imprimeur anonyme \nassembla ensemble des morceaux de texte pour réaliser un livre spécimen de \npolices de texte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi \nadapté à la bureautique informatique, sans que son contenu n\'en soit modifié. Il \na été popularisé dans les années 1960 grâce à la vente de feuilles Letraset \ncontenant des passages du Lorem Ipsum, et, plus récemment, par son inclusion dans \ndes applications de mise en page de texte, comme Aldus PageMaker.', '2025-05-08 08:00:00', '2025-12-08 08:00:00', 13.99, 1, 1),
(9, 'Samsung S4', 'Tablette la plus \nrapide du monde', 'Le Lorem Ipsum est simplement du faux texte employé dans la \ncomposition et la mise en page avant impression. Le Lorem Ipsum est le faux texte \nstandard de l\'imprimerie depuis les années 1500, quand un imprimeur anonyme \nassembla ensemble des morceaux de texte pour réaliser un livre spécimen de \npolices de texte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi \nadapté à la bureautique informatique, sans que son contenu n\'en soit modifié. Il \na été popularisé dans les années 1960 grâce à la vente de feuilles Letraset \ncontenant des passages du Lorem Ipsum, et, plus récemment, par son inclusion dans \ndes applications de mise en page de texte, comme Aldus PageMaker.', '2025-05-08 08:00:00', '2025-12-08 08:00:00', 399.00, 2, 0),
(10, 'Enceintes', 'Bluethoooooooot 1.1 \nFasterrrr', 'Le Lorem Ipsum est simplement du faux texte employé dans la \ncomposition et la mise en page avant impression. Le Lorem Ipsum est le faux texte \nstandard de l\'imprimerie depuis les années 1500, quand un imprimeur anonyme \nassembla ensemble des morceaux de texte pour réaliser un livre spécimen de \npolices de texte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi\nadapté à la bureautique informatique, sans que son contenu n\'en soit modifié. Il \na été popularisé dans les années 1960 grâce à la vente de feuilles Letraset \ncontenant des passages du Lorem Ipsum, et, plus récemment, par son inclusion dans \ndes applications de mise en page de texte, comme Aldus PageMaker.', '2025-05-10 08:00:00', '2025-05-12 08:00:00', 79.00, 1, 1),
(11, 'Télécommande luminaire', 'RGB \nColor Remote', 'Le Lorem Ipsum est simplement du faux texte employé dans la \ncomposition et la mise en page avant impression. Le Lorem Ipsum est le faux texte \nstandard de l\'imprimerie depuis les années 1500, quand un imprimeur anonyme \nassembla ensemble des morceaux de texte pour réaliser un livre spécimen de \npolices de texte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi \nadapté à la bureautique informatique, sans que son contenu n\'en soit modifié. Il \na été popularisé dans les années 1960 grâce à la vente de feuilles Letraset \ncontenant des passages du Lorem Ipsum, et, plus récemment, par son inclusion dans \ndes applications de mise en page de texte, comme Aldus PageMaker.', '2023-06-12 08:00:00', '2025-10-12 08:00:00', 5.00, 3, 2),
(12, 'Calculatrice', 'TX-TI30 Pro', 'Le \nLorem Ipsum est simplement du faux texte employé dans la composition et la mise \nen page avant impression. Le Lorem Ipsum est le faux texte standard de \nl\'imprimerie depuis les années 1500, quand un imprimeur anonyme assembla \nensemble des morceaux de texte pour réaliser un livre spécimen de polices de \ntexte. Il n\'a pas fait que survivre cinq siècles, mais s\'est aussi adapté à la \nbureautique informatique, sans que son contenu n\'en soit modifié. Il a été \npopularisé dans les années 1960 grâce à la vente de feuilles Letraset contenant \ndes passages du Lorem Ipsum, et, plus récemment, par son inclusion dans des \napplications de mise en page de texte, comme Aldus PageMaker.', '2025-05-10 08:00:00', '2028-05-12 08:00:00', 67.00, 7, 2);

-- --------------------------------------------------------

--
-- Structure de la table `private_sales`
--

CREATE TABLE `private_sales` (
  `idPrivate_sales` int(11) NOT NULL,
  `title` varchar(45) NOT NULL,
  `code` varchar(500) NOT NULL,
  `idObject` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Déchargement des données de la table `private_sales`
--

INSERT INTO `private_sales` (`idPrivate_sales`, `title`, `code`, `idObject`) VALUES
(1, 'Apple \nForever', '$2y$10$FdeAFvx19e/jjoFPNtuNEeMJJZw32KXvdnqZK7seBoW6VqfwKPfA2', 1),
(2, 'Apollo 13', '$2y$10$ebu8zUhyteTx65FFX2qQzerbZeJKAbQ4EMUo8ODgTPWwY9v9IzDza', 2),
(3, 'CZ \nMarseille', '$2y$10$UGw7iHSosjheaYoWhSYWG.lCWoihwX0KJ7aMT72NPkMP9eE/lW.g2', 3);

-- --------------------------------------------------------

--
-- Structure de la table `purchase`
--

CREATE TABLE `purchase` (
  `idPurchase` int(11) NOT NULL,
  `pricePurchase` decimal(10,2) NOT NULL,
  `deliver` tinyint(4) NOT NULL,
  `noted` tinyint(4) NOT NULL,
  `datePurchase` datetime NOT NULL,
  `dateDelivered` datetime DEFAULT NULL,
  `note` varchar(45) NOT NULL,
  `idUser` int(11) NOT NULL,
  `idObject` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `idUser` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user_private_sales`
--

CREATE TABLE `user_private_sales` (
  `idUser` int(11) NOT NULL,
  `idPrivate_sales` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `illustration`
--
ALTER TABLE `illustration`
  ADD PRIMARY KEY (`idIllustration`,`idObject`),
  ADD UNIQUE KEY `idIllustration_UNIQUE` (`idIllustration`),
  ADD KEY `fk_illustration_object_idx` (`idObject`);

--
-- Index pour la table `object`
--
ALTER TABLE `object`
  ADD PRIMARY KEY (`idObject`),
  ADD UNIQUE KEY `idObjet_UNIQUE` (`idObject`);

--
-- Index pour la table `private_sales`
--
ALTER TABLE `private_sales`
  ADD PRIMARY KEY (`idPrivate_sales`,`idObject`),
  ADD UNIQUE KEY `idVente_prive_UNIQUE` (`idPrivate_sales`),
  ADD UNIQUE KEY `code_UNIQUE` (`code`),
  ADD KEY `fk_private_sales_object1_idx` (`idObject`);

--
-- Index pour la table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`idPurchase`,`idUser`,`idObject`),
  ADD UNIQUE KEY `idAchat_UNIQUE` (`idPurchase`),
  ADD KEY `fk_purchase_user1_idx` (`idUser`),
  ADD KEY `fk_purchase_object1_idx` (`idObject`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`idUser`),
  ADD UNIQUE KEY `idUtilisateur_UNIQUE` (`idUser`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`);

--
-- Index pour la table `user_private_sales`
--
ALTER TABLE `user_private_sales`
  ADD PRIMARY KEY (`idUser`,`idPrivate_sales`),
  ADD KEY `fk_user_has_private_sales_private_sales1_idx` (`idPrivate_sales`),
  ADD KEY `fk_user_has_private_sales_user1_idx` (`idUser`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `illustration`
--
ALTER TABLE `illustration`
  MODIFY `idIllustration` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT pour la table `object`
--
ALTER TABLE `object`
  MODIFY `idObject` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `private_sales`
--
ALTER TABLE `private_sales`
  MODIFY `idPrivate_sales` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `idPurchase` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `illustration`
--
ALTER TABLE `illustration`
  ADD CONSTRAINT `fk_illustration_object` FOREIGN KEY (`idObject`) REFERENCES `object` (`idObject`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Contraintes pour la table `private_sales`
--
ALTER TABLE `private_sales`
  ADD CONSTRAINT `fk_private_sales_object1` FOREIGN KEY (`idObject`) REFERENCES `object` (`idObject`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Contraintes pour la table `purchase`
--
ALTER TABLE `purchase`
  ADD CONSTRAINT `fk_purchase_object1` FOREIGN KEY (`idObject`) REFERENCES `object` (`idObject`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_purchase_user1` FOREIGN KEY (`idUser`) REFERENCES `user` (`idUser`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Contraintes pour la table `user_private_sales`
--
ALTER TABLE `user_private_sales`
  ADD CONSTRAINT `fk_user_has_private_sales_private_sales1` FOREIGN KEY (`idPrivate_sales`) REFERENCES `private_sales` (`idPrivate_sales`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_user_has_private_sales_user1` FOREIGN KEY (`idUser`) REFERENCES `user` (`idUser`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
