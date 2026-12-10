-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : dim. 19 mai 2024 à 21:43
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `travelhub`
--

-- --------------------------------------------------------

--
-- Structure de la table `avions`
--

DROP TABLE IF EXISTS `avions`;
CREATE TABLE IF NOT EXISTS `avions` (
  `idA` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `aeroport` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `destination` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idG` int NOT NULL,
  PRIMARY KEY (`idA`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `avions`
--

INSERT INTO `avions` (`idA`, `nom`, `aeroport`, `destination`, `image`, `idG`) VALUES
(4, 'Tunisair', 'Tunis', 'Jordanie', 'Tunisair avion.jpg', 0),
(9, 'Royal Jordanian', 'Jordanie', 'Tunis', 'Royal Jordanian avion.jpg', 0),
(10, 'Royal Jordanian', 'Jordanie', 'Egypte', 'Royal Jordanian avion.jpg', 0),
(11, 'EgyptAir', 'Egypte', 'Jordanie', 'EgyptAir avions.jpg', 0),
(15, 'Tunisair', 'Tunis', 'Maroc', 'Tunisair avion.jpg', 0),
(16, 'Royal Air Maroc', 'Maroc', 'Tunis', 'Royal Air Maroc avion.jfif', 0),
(17, 'Kuwait Airways', 'Koweït', 'Oman', 'Kuwait Airways avion.jpg', 0),
(18, 'Oman Air', 'Oman', 'Koweït', 'Oman Air avion.jpg', 0),
(19, 'Air Algérie', 'Algérie', 'Liban', 'Air Algérie avion.jpg', 0),
(20, 'Middle East Airlines (MEA)', 'Liban', 'Algérie', 'Middle East Airlines (MEA) avion.jpg', 0),
(21, 'Royal Air Maroc', 'Maroc', 'Algérie', 'Royal Air Maroc avion.jfif', 0),
(22, 'Air Algérie', 'Algérie', 'Maroc', 'Air Algérie avion.jpg', 0),
(23, 'Tunisair', 'Tunis', 'Dubaï', 'Tunisair avion.jpg', 0),
(24, 'Emirates', 'Dubaï', 'Tunis', 'Emirates avion.jpg', 0),
(25, 'test', 'test', 'tesrt', 'Kuwait Airways avion.jpg', 0);

-- --------------------------------------------------------

--
-- Structure de la table `chambres`
--

DROP TABLE IF EXISTS `chambres`;
CREATE TABLE IF NOT EXISTS `chambres` (
  `idCh` int NOT NULL AUTO_INCREMENT,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `tel` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nbPl` int DEFAULT NULL,
  `prix` int DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idH` int NOT NULL,
  `num` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idCh`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `chambres`
--

INSERT INTO `chambres` (`idCh`, `description`, `tel`, `nbPl`, `prix`, `image`, `idH`, `num`) VALUES
(13, 'La chambre de couple de l\'Hôtel Burj Al Arab incarne le summum du luxe et de l\'élégance. Avec ses intérieurs somptueux, sa vue panoramique à couper le souffle et ses équipements de première classe, cette chambre offre une expérience inoubliable pour les couples en quête de romance et de raffinement. Des services personnalisés et des attentions délicates ajoutent une touche de magie à chaque moment passé dans cet havre de paix, faisant de chaque séjour une escapade romantique inoubliable.', '2547894', 1, 400, 'Hôtel Burj Al Arab.avif', 10, '100'),
(16, 'Découvrez le confort ultime dans notre chambre avec deux lits à l\'Hôtel Burj Al Arab. Élégamment décorée, elle offre une vue magnifique depuis votre balcon privé sur la mer d\'Arabie. Profitez de nuits reposantes dans nos lits moelleux, avec des draps en coton égyptien et des oreillers en duvet luxueux. Équipée de toutes les commodités modernes, y compris une télévision haute définition et un minibar bien approvisionné, cette chambre garantit un séjour mémorable, que ce soit pour une escapade romantique ou des vacances en famille.', '52552595', 2, 250, 'ch1.avif', 10, '101'),
(17, '\r\nUne chambre typique dans un hôtel de luxe offre un mélange harmonieux de confort, de fonctionnalité et d\'esthétique. Généralement spacieuse, elle est aménagée avec un mobilier élégant et des équipements modernes pour répondre aux besoins des voyageurs les plus exigeants. Le lit est souvent le point central de la pièce, offrant un matelas luxueux, une literie de qualité supérieure et une variété d\'oreillers pour un sommeil réparateur. Des installations telles qu\'un bureau de travail, un coin salon confortable et une télévision à écran plat peuvent également être présentes pour assurer à la fois confort et commodité. La décoration est soigneusement pensée pour créer une ambiance apaisante et accueillante, avec des touches d\'élégance et de modernité. Une salle de bains attenante, équipée de produits de toilette de luxe et parfois même d\'une baignoire spa, complète souvent l\'expérience, offrant aux voyageurs un sanctuaire privé où ils peuvent se détendre et se ressourcer après une journée bien remplie.', '52552595', 3, 250, 'Chambre-4personnes-1lit-double-2simples.jpg', 10, '102'),
(18, '\r\nUne chambre typique dans un hôtel de luxe offre un mélange harmonieux de confort, de fonctionnalité et d\'esthétique. Généralement spacieuse, elle est aménagée avec un mobilier élégant et des équipements modernes pour répondre aux besoins des voyageurs les plus exigeants. Le lit est souvent le point central de la pièce, offrant un matelas luxueux, une literie de qualité supérieure et une variété d\'oreillers pour un sommeil réparateur. Des installations telles qu\'un bureau de travail, un coin salon confortable et une télévision à écran plat peuvent également être présentes pour assurer à la fois confort et commodité. La décoration est soigneusement pensée pour créer une ambiance apaisante et accueillante, avec des touches d\'élégance et de modernité. Une salle de bains attenante, équipée de produits de toilette de luxe et parfois même d\'une baignoire spa, complète souvent l\'expérience, offrant aux voyageurs un sanctuaire privé où ils peuvent se détendre et se ressourcer après une journée bien remplie.', '50000001', 2, 9000, 'Burj_Al_Arabch3.avif', 10, '1010'),
(22, 'L\'hôtel La Maison Blanche offre des chambres élégantes et confortables, conçues pour répondre aux besoins des voyageurs modernes. Chaque chambre est soigneusement décorée avec des meubles contemporains et des touches de charme traditionnel. Elles disposent de commodités haut de gamme telles qu\'une connexion Wi-Fi gratuite, une télévision à écran plat, un mini-bar bien approvisionné, et une literie de luxe pour assurer une bonne nuit de sommeil. Certaines chambres offrent également des vues imprenables sur la ville, ajoutant une dimension supplémentaire à votre séjour. Que vous voyagiez pour affaires ou pour le plaisir, les chambres de La Maison Blanche promettent un refuge paisible et sophistiqué', '3355477265', 2, 25, 'Burj_Al_Arabch4.avif', 25, '45'),
(23, 'L\'hôtel La Maison Blanche offre des chambres élégantes et confortables, conçues pour répondre aux besoins des voyageurs modernes. Chaque chambre est soigneusement décorée avec des meubles contemporains et des touches de charme traditionnel. Elles disposent de commodités haut de gamme telles qu\'une connexion Wi-Fi gratuite, une télévision à écran plat, un mini-bar bien approvisionné, et une literie de luxe pour assurer une bonne nuit de sommeil. Certaines chambres offrent également des vues imprenables sur la ville, ajoutant une dimension supplémentaire à votre séjour. Que vous voyagiez pour affaires ou pour le plaisir, les chambres de La Maison Blanche promettent un refuge paisible et sophistiqué', '325877415', 2, 50, 'chambre2A.png', 25, '44'),
(24, 'L\'hôtel La Maison Blanche offre des chambres élégantes et confortables, conçues pour répondre aux besoins des voyageurs modernes. Chaque chambre est soigneusement décorée avec des meubles contemporains et des touches de charme traditionnel. Elles disposent de commodités haut de gamme telles qu\'une connexion Wi-Fi gratuite, une télévision à écran plat, un mini-bar bien approvisionné, et une literie de luxe pour assurer une bonne nuit de sommeil. Certaines chambres offrent également des vues imprenables sur la ville, ajoutant une dimension supplémentaire à votre séjour. Que vous voyagiez pour affaires ou pour le plaisir, les chambres de La Maison Blanche promettent un refuge paisible et sophistiqué', '5000005', 3, 250, 'chambre3A.jpg', 25, '502'),
(25, 'L\'hôtel La Maison Blanche offre des chambres élégantes et confortables, conçues pour répondre aux besoins des voyageurs modernes. Chaque chambre est soigneusement décorée avec des meubles contemporains et des touches de charme traditionnel. Elles disposent de commodités haut de gamme telles qu\'une connexion Wi-Fi gratuite, une télévision à écran plat, un mini-bar bien approvisionné, et une literie de luxe pour assurer une bonne nuit de sommeil. Certaines chambres offrent également des vues imprenables sur la ville, ajoutant une dimension supplémentaire à votre séjour. Que vous voyagiez pour affaires ou pour le plaisir, les chambres de La Maison Blanche promettent un refuge paisible et sophistiqué', '5000025', 3, 250, 'chambre-triple-3-lits.jpg', 25, '894'),
(26, 'Les chambres d\'hôtel sont bien plus que de simples espaces pour se reposer ; ce sont des refuges où se mêlent confort, élégance et praticité. Dotées d\'un design soigné et d\'un aménagement fonctionnel, ces chambres offrent un havre de paix aux voyageurs fatigués. Des lits douillets ornés de draps frais aux salles de bains étincelantes équipées de commodités modernes, chaque détail est pensé pour offrir une expérience de séjour exceptionnelle. Que ce soit pour une escapade romantique, un voyage d\'affaires ou des vacances en famille, les chambres d\'hôtel sont le parfait point de départ pour explorer de nouveaux horizons tout en se sentant comme chez soi', '5877110', 3, 49, 'chambre3.jpg', 26, '36'),
(27, 'Les chambres d\'hôtel sont bien plus que de simples espaces pour se reposer ; ce sont des refuges où se mêlent confort, élégance et praticité. Dotées d\'un design soigné et d\'un aménagement fonctionnel, ces chambres offrent un havre de paix aux voyageurs fatigués. Des lits douillets ornés de draps frais aux salles de bains étincelantes équipées de commodités modernes, chaque détail est pensé pour offrir une expérience de séjour exceptionnelle. Que ce soit pour une escapade romantique, un voyage d\'affaires ou des vacances en famille, les chambres d\'hôtel sont le parfait point de départ pour explorer de nouveaux horizons tout en se sentant comme chez soi', '5877110', 1, 49, 'single2.jpg', 26, '36'),
(28, 'Les chambres d\'hôtel sont bien plus que de simples espaces pour se reposer ; ce sont des refuges où se mêlent confort, élégance et praticité. Dotées d\'un design soigné et d\'un aménagement fonctionnel, ces chambres offrent un havre de paix aux voyageurs fatigués. Des lits douillets ornés de draps frais aux salles de bains étincelantes équipées de commodités modernes, chaque détail est pensé pour offrir une expérience de séjour exceptionnelle. Que ce soit pour une escapade romantique, un voyage d\'affaires ou des vacances en famille, les chambres d\'hôtel sont le parfait point de départ pour explorer de nouveaux horizons tout en se sentant comme chez soi', '3357454', 2, 77, 'HVQ-2022-3235.jpg', 26, '500'),
(29, 'Les chambres d\'hôtel sont bien plus que de simples espaces pour se reposer ; ce sont des refuges où se mêlent confort, élégance et praticité. Dotées d\'un design soigné et d\'un aménagement fonctionnel, ces chambres offrent un havre de paix aux voyageurs fatigués. Des lits douillets ornés de draps frais aux salles de bains étincelantes équipées de commodités modernes, chaque détail est pensé pour offrir une expérience de séjour exceptionnelle. Que ce soit pour une escapade romantique, un voyage d\'affaires ou des vacances en famille, les chambres d\'hôtel sont le parfait point de départ pour explorer de nouveaux horizons tout en se sentant comme chez soi', '335547441', 2, 60, 'double1.jpg', 26, '300'),
(30, '\r\nUne chambre typique dans un hôtel de luxe offre un mélange harmonieux de confort, de fonctionnalité et d\'esthétique. Généralement spacieuse, elle est aménagée avec un mobilier élégant et des équipements modernes pour répondre aux besoins des voyageurs les plus exigeants. Le lit est souvent le point central de la pièce, offrant un matelas luxueux, une literie de qualité supérieure et une variété d\'oreillers pour un sommeil réparateur. Des installations telles qu\'un bureau de travail, un coin salon confortable et une télévision à écran plat peuvent également être présentes pour assurer à la fois confort et commodité. La décoration est soigneusement pensée pour créer une ambiance apaisante et accueillante, avec des touches d\'élégance et de modernité. Une salle de bains attenante, équipée de produits de toilette de luxe et parfois même d\'une baignoire spa, complète souvent l\'expérience, offrant aux voyageurs un sanctuaire privé où ils peuvent se détendre et se ressourcer après une journée bien remplie.', '5788521', 2, 80, 'twin1.jpg', 24, '40'),
(31, '\r\nUne chambre typique dans un hôtel de luxe offre un mélange harmonieux de confort, de fonctionnalité et d\'esthétique. Généralement spacieuse, elle est aménagée avec un mobilier élégant et des équipements modernes pour répondre aux besoins des voyageurs les plus exigeants. Le lit est souvent le point central de la pièce, offrant un matelas luxueux, une literie de qualité supérieure et une variété d\'oreillers pour un sommeil réparateur. Des installations telles qu\'un bureau de travail, un coin salon confortable et une télévision à écran plat peuvent également être présentes pour assurer à la fois confort et commodité. La décoration est soigneusement pensée pour créer une ambiance apaisante et accueillante, avec des touches d\'élégance et de modernité. Une salle de bains attenante, équipée de produits de toilette de luxe et parfois même d\'une baignoire spa, complète souvent l\'expérience, offrant aux voyageurs un sanctuaire privé où ils peuvent se détendre et se ressourcer après une journée bien remplie.', '87744122', 4, 150, 'triple.jpg', 24, '501'),
(32, 'Profitez d\'une escapade relaxante dans notre chambre avec vue sur la plage. Cette chambre lumineuse dispose d\'un balcon privé où vous pouvez admirer le coucher du soleil sur l\'océan. Équipée d\'un lit queen-size confortable, elle offre une ambiance chaleureuse avec des tons neutres et des accents marins\r\n\r\nLes commodités incluent la climatisation, une télévision à écran plat, un minibar et une connexion Wi-Fi gratuite. La salle de bains moderne est dotée d\'une douche à l\'italienne et de produits de toilette haut de gamme. Réveillez-vous au son des vagues et passez des journées sereines à quelques pas du sable fin', '3587168', 2, 250, 'hotel plage chambre1.avif', 24, '200'),
(37, 'Profitez d\'une escapade relaxante dans notre chambre avec vue sur la plage. Cette chambre lumineuse dispose d\'un balcon privé où vous pouvez admirer le coucher du soleil sur l\'océan. Équipée d\'un lit queen-size confortable, elle offre une ambiance chaleureuse avec des tons neutres et des accents marins.\r\n\r\nLes commodités incluent la climatisation, une télévision à écran plat, un minibar et une connexion Wi-Fi gratuite. La salle de bains moderne est dotée d\'une douche à l\'italienne et de produits de toilette haut de gamme. Réveillez-vous au son des vagues et passez des journées sereines à quelques pas du sable fin.', '58774565', 2, 250, 'hotel plage chambre2.avif', 24, '25'),
(42, 'Profitez d\'une escapade relaxante dans notre chambre avec vue sur la plage. Cette chambre lumineuse dispose d\'un balcon privé où vous pouvez admirer le coucher du soleil sur l\'océan. Équipée d\'un lit queen-size confortable, elle offre une ambiance chaleureuse avec des tons neutres et des accents marins.\r\n\r\nLes commodités incluent la climatisation, une télévision à écran plat, un minibar et une connexion Wi-Fi gratuite. La salle de bains moderne est dotée d\'une douche à l\'italienne et de produits de toilette haut de gamme. Réveillez-vous au son des vagues et passez des journées sereines à quelques pas du sable fin.', '25874985', 2, 60, 'hotel plage chambre3.jpg', 24, '301'),
(43, 'Profitez d\'une escapade relaxante dans notre chambre avec vue sur la plage. Cette chambre lumineuse dispose d\'un balcon privé où vous pouvez admirer le coucher du soleil sur l\'océan. Équipée d\'un lit queen-size confortable, elle offre une ambiance chaleureuse avec des tons neutres et des accents marins.\r\n\r\nLes commodités incluent la climatisation, une télévision à écran plat, un minibar et une connexion Wi-Fi gratuite. La salle de bains moderne est dotée d\'une douche à l\'italienne et de produits de toilette haut de gamme. Réveillez-vous au son des vagues et passez des journées sereines à quelques pas du sable fin.', '25874985', 2, 37, 'hotel plage chambre4.jpg', 24, '301'),
(44, 'Les chambres de l\'hôtel Le Grand Palace sont des joyaux d\'élégance et de confort, offrant aux voyageurs une expérience luxueuse et raffinée. Chaque chambre est méticuleusement conçue pour combiner style contemporain et touches classiques, créant ainsi un environnement accueillant et apaisant. Des lits somptueux aux draps soyeux aux espaces de vie spacieux et bien aménagés, les chambres de cet établissement prestigieux sont une invitation à la détente et au bien-être. Que ce soit pour les voyageurs d\'affaires en quête de tranquillité ou les touristes désireux de découvrir le charme de la ville, les chambres de l\'hôtel Le Grand Palace promettent une expérience inoubliable dans un cadre somptueux', '5000254', 2, 205, 'Le Grand Palace1.jpg', 27, '201'),
(45, 'Les chambres de l\'hôtel Le Grand Palace sont des joyaux d\'élégance et de confort, offrant aux voyageurs une expérience luxueuse et raffinée. Chaque chambre est méticuleusement conçue pour combiner style contemporain et touches classiques, créant ainsi un environnement accueillant et apaisant. Des lits somptueux aux draps soyeux aux espaces de vie spacieux et bien aménagés, les chambres de cet établissement prestigieux sont une invitation à la détente et au bien-être. Que ce soit pour les voyageurs d\'affaires en quête de tranquillité ou les touristes désireux de découvrir le charme de la ville, les chambres de l\'hôtel Le Grand Palace promettent une expérience inoubliable dans un cadre somptueux', '5000254', 1, 128, 'Le Grand Palace2.jpg', 27, '201'),
(46, 'Les chambres de l\'hôtel Le Grand Palace sont des joyaux d\'élégance et de confort, offrant aux voyageurs une expérience luxueuse et raffinée. Chaque chambre est méticuleusement conçue pour combiner style contemporain et touches classiques, créant ainsi un environnement accueillant et apaisant. Des lits somptueux aux draps soyeux aux espaces de vie spacieux et bien aménagés, les chambres de cet établissement prestigieux sont une invitation à la détente et au bien-être. Que ce soit pour les voyageurs d\'affaires en quête de tranquillité ou les touristes désireux de découvrir le charme de la ville, les chambres de l\'hôtel Le Grand Palace promettent une expérience inoubliable dans un cadre somptueux', '58715577', 2, 250, 'Le Grand Palace3.jpg', 27, '203'),
(47, 'Les chambres de l\'hôtel Le Grand Palace sont des joyaux d\'élégance et de confort, offrant aux voyageurs une expérience luxueuse et raffinée. Chaque chambre est méticuleusement conçue pour combiner style contemporain et touches classiques, créant ainsi un environnement accueillant et apaisant. Des lits somptueux aux draps soyeux aux espaces de vie spacieux et bien aménagés, les chambres de cet établissement prestigieux sont une invitation à la détente et au bien-être. Que ce soit pour les voyageurs d\'affaires en quête de tranquillité ou les touristes désireux de découvrir le charme de la ville, les chambres de l\'hôtel Le Grand Palace promettent une expérience inoubliable dans un cadre somptueux', '58715575', 2, 349, 'Le Grand Palace4.jpg', 27, '202'),
(48, 'Les chambres de l\'Hôtel Étoile Brillante incarnent l\'élégance et le confort dans un cadre contemporain. Chaque chambre est un havre de paix, offrant un mélange harmonieux de design moderne et de commodités haut de gamme. Les voyageurs y trouveront des lits moelleux, des espaces lumineux et aérés ainsi que des équipements sophistiqués pour répondre à tous leurs besoins. Que ce soit pour un voyage d\'affaires ou de loisirs, les chambres de l\'Hôtel Étoile Brillante offrent une atmosphère chaleureuse et accueillante, garantissant un séjour agréable et reposant.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '5870008', 2, 250, 'Hôtel Étoile Brillante1.jpg', 28, '104'),
(49, 'Les chambres de l\'Hôtel Étoile Brillante incarnent l\'élégance et le confort dans un cadre contemporain. Chaque chambre est un havre de paix, offrant un mélange harmonieux de design moderne et de commodités haut de gamme. Les voyageurs y trouveront des lits moelleux, des espaces lumineux et aérés ainsi que des équipements sophistiqués pour répondre à tous leurs besoins. Que ce soit pour un voyage d\'affaires ou de loisirs, les chambres de l\'Hôtel Étoile Brillante offrent une atmosphère chaleureuse et accueillante, garantissant un séjour agréable et reposant.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '5870009', 2, 300, 'Hôtel Étoile Brillante3.jpg', 28, '103'),
(50, 'Les chambres de l\'Hôtel Étoile Brillante incarnent l\'élégance et le confort dans un cadre contemporain. Chaque chambre est un havre de paix, offrant un mélange harmonieux de design moderne et de commodités haut de gamme. Les voyageurs y trouveront des lits moelleux, des espaces lumineux et aérés ainsi que des équipements sophistiqués pour répondre à tous leurs besoins. Que ce soit pour un voyage d\'affaires ou de loisirs, les chambres de l\'Hôtel Étoile Brillante offrent une atmosphère chaleureuse et accueillante, garantissant un séjour agréable et reposant.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '6201002', 2, 201, 'Hôtel Étoile Brillante4.jpg', 28, '105'),
(51, 'Les chambres de l\'Hôtel Étoile Brillante incarnent l\'élégance et le confort dans un cadre contemporain. Chaque chambre est un havre de paix, offrant un mélange harmonieux de design moderne et de commodités haut de gamme. Les voyageurs y trouveront des lits moelleux, des espaces lumineux et aérés ainsi que des équipements sophistiqués pour répondre à tous leurs besoins. Que ce soit pour un voyage d\'affaires ou de loisirs, les chambres de l\'Hôtel Étoile Brillante offrent une atmosphère chaleureuse et accueillante, garantissant un séjour agréable et reposant.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '6201003', 2, 205, 'Hôtel Étoile Brillante2.jpg', 28, '106'),
(52, 'La Villa Sereine est une oasis de tranquillité où le luxe et le confort se rencontrent pour créer une expérience inoubliable. Chaque chambre de cette villa prestigieuse est un véritable havre de paix, conçu avec élégance et raffinement. Les visiteurs seront enchantés par des espaces spacieux, une décoration élégante et des vues pittoresques sur les jardins luxuriants environnants. Que ce soit pour se détendre après une journée bien remplie ou pour profiter d\'un séjour paisible, les chambres de la Villa Sereine offrent le cadre idéal pour se ressourcer et se relaxer dans un cadre enchanteur.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '5200014', 2, 400, 'La Villa Sereine1.jpg', 29, '109'),
(53, 'La Villa Sereine est une oasis de tranquillité où le luxe et le confort se rencontrent pour créer une expérience inoubliable. Chaque chambre de cette villa prestigieuse est un véritable havre de paix, conçu avec élégance et raffinement. Les visiteurs seront enchantés par des espaces spacieux, une décoration élégante et des vues pittoresques sur les jardins luxuriants environnants. Que ce soit pour se détendre après une journée bien remplie ou pour profiter d\'un séjour paisible, les chambres de la Villa Sereine offrent le cadre idéal pour se ressourcer et se relaxer dans un cadre enchanteur.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '5200015', 2, 405, 'La Villa Sereine2.jpg', 29, '106'),
(54, 'La Villa Sereine est une oasis de tranquillité où le luxe et le confort se rencontrent pour créer une expérience inoubliable. Chaque chambre de cette villa prestigieuse est un véritable havre de paix, conçu avec élégance et raffinement. Les visiteurs seront enchantés par des espaces spacieux, une décoration élégante et des vues pittoresques sur les jardins luxuriants environnants. Que ce soit pour se détendre après une journée bien remplie ou pour profiter d\'un séjour paisible, les chambres de la Villa Sereine offrent le cadre idéal pour se ressourcer et se relaxer dans un cadre enchanteur.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '5268700', 2, 350, 'La Villa Sereine3.jpg', 29, '203'),
(55, 'La Villa Sereine est une oasis de tranquillité où le luxe et le confort se rencontrent pour créer une expérience inoubliable. Chaque chambre de cette villa prestigieuse est un véritable havre de paix, conçu avec élégance et raffinement. Les visiteurs seront enchantés par des espaces spacieux, une décoration élégante et des vues pittoresques sur les jardins luxuriants environnants. Que ce soit pour se détendre après une journée bien remplie ou pour profiter d\'un séjour paisible, les chambres de la Villa Sereine offrent le cadre idéal pour se ressourcer et se relaxer dans un cadre enchanteur.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', '5268699', 2, 350, 'La Villa Sereine4.jpg', 29, '205'),
(56, 'L\'Oasis Du Désert offre une expérience unique où le luxe rencontre l\'authenticité. Chaque chambre est une retraite confortable, offrant une escapade paisible au cœur du désert. Imprégnées de l\'esprit et de la culture locales, les chambres de l\'Oasis Du Désert sont décorées avec des touches traditionnelles tout en offrant des équipements modernes pour un séjour confortable. Les visiteurs peuvent se détendre dans des espaces élégamment aménagés et profiter de vues panoramiques sur les étendues infinies du désert. Que ce soit pour une aventure passionnante ou une relaxation totale, l\'Oasis Du Désert promet une expérience mémorable dans un cadre spectaculaire', '5277999', 2, 400, 'L\'Oasis Du Désert1.jpg', 30, '206'),
(57, 'L\'Oasis Du Désert offre une expérience unique où le luxe rencontre l\'authenticité. Chaque chambre est une retraite confortable, offrant une escapade paisible au cœur du désert. Imprégnées de l\'esprit et de la culture locales, les chambres de l\'Oasis Du Désert sont décorées avec des touches traditionnelles tout en offrant des équipements modernes pour un séjour confortable. Les visiteurs peuvent se détendre dans des espaces élégamment aménagés et profiter de vues panoramiques sur les étendues infinies du désert. Que ce soit pour une aventure passionnante ou une relaxation totale, l\'Oasis Du Désert promet une expérience mémorable dans un cadre spectaculaire', '5277995', 2, 400, 'L\'Oasis Du Désert2.jpg', 30, '203'),
(58, 'L\'Oasis Du Désert offre une expérience unique où le luxe rencontre l\'authenticité. Chaque chambre est une retraite confortable, offrant une escapade paisible au cœur du désert. Imprégnées de l\'esprit et de la culture locales, les chambres de l\'Oasis Du Désert sont décorées avec des touches traditionnelles tout en offrant des équipements modernes pour un séjour confortable. Les visiteurs peuvent se détendre dans des espaces élégamment aménagés et profiter de vues panoramiques sur les étendues infinies du désert. Que ce soit pour une aventure passionnante ou une relaxation totale, l\'Oasis Du Désert promet une expérience mémorable dans un cadre spectaculaire', '5874979', 2, 250, 'L\'Oasis Du Désert3.jpg', 30, '200'),
(59, 'L\'Oasis Du Désert offre une expérience unique où le luxe rencontre l\'authenticité. Chaque chambre est une retraite confortable, offrant une escapade paisible au cœur du désert. Imprégnées de l\'esprit et de la culture locales, les chambres de l\'Oasis Du Désert sont décorées avec des touches traditionnelles tout en offrant des équipements modernes pour un séjour confortable. Les visiteurs peuvent se détendre dans des espaces élégamment aménagés et profiter de vues panoramiques sur les étendues infinies du désert. Que ce soit pour une aventure passionnante ou une relaxation totale, l\'Oasis Du Désert promet une expérience mémorable dans un cadre spectaculaire', '5874976', 3, 450, 'L\'Oasis Du Désert4.jpg', 30, '200'),
(60, 'L\'hôtel Movenpick incarne l\'excellence et l\'élégance contemporaine, offrant un cadre raffiné pour les voyageurs exigeants. Ses chambres sont conçues pour allier confort et style, avec des designs modernes et des équipements haut de gamme. Que ce soit pour les voyageurs d\'affaires ou les vacanciers en quête de détente, chaque chambre offre un sanctuaire luxueux où l\'on peut se ressourcer après une journée bien remplie. De plus, les clients peuvent profiter des restaurants raffinés, des installations de bien-être de première classe et de services personnalisés qui font de leur séjour une expérience inoubliable', '8745001', 2, 455, 'Movenpick1.jpg', 35, '130'),
(61, 'L\'hôtel Movenpick incarne l\'excellence et l\'élégance contemporaine, offrant un cadre raffiné pour les voyageurs exigeants. Ses chambres sont conçues pour allier confort et style, avec des designs modernes et des équipements haut de gamme. Que ce soit pour les voyageurs d\'affaires ou les vacanciers en quête de détente, chaque chambre offre un sanctuaire luxueux où l\'on peut se ressourcer après une journée bien remplie. De plus, les clients peuvent profiter des restaurants raffinés, des installations de bien-être de première classe et de services personnalisés qui font de leur séjour une expérience inoubliable', '8745002', 2, 462, 'Movenpick2.jpg', 35, '102'),
(62, 'L\'hôtel Movenpick incarne l\'excellence et l\'élégance contemporaine, offrant un cadre raffiné pour les voyageurs exigeants. Ses chambres sont conçues pour allier confort et style, avec des designs modernes et des équipements haut de gamme. Que ce soit pour les voyageurs d\'affaires ou les vacanciers en quête de détente, chaque chambre offre un sanctuaire luxueux où l\'on peut se ressourcer après une journée bien remplie. De plus, les clients peuvent profiter des restaurants raffinés, des installations de bien-être de première classe et de services personnalisés qui font de leur séjour une expérience inoubliable', '5874900', 2, 362, 'Movenpick3.jpg', 35, '160'),
(63, 'L\'hôtel Movenpick incarne l\'excellence et l\'élégance contemporaine, offrant un cadre raffiné pour les voyageurs exigeants. Ses chambres sont conçues pour allier confort et style, avec des designs modernes et des équipements haut de gamme. Que ce soit pour les voyageurs d\'affaires ou les vacanciers en quête de détente, chaque chambre offre un sanctuaire luxueux où l\'on peut se ressourcer après une journée bien remplie. De plus, les clients peuvent profiter des restaurants raffinés, des installations de bien-être de première classe et de services personnalisés qui font de leur séjour une expérience inoubliable', '5874908', 2, 480, 'Movenpick4.jpg', 35, '165');

-- --------------------------------------------------------

--
-- Structure de la table `classev`
--

DROP TABLE IF EXISTS `classev`;
CREATE TABLE IF NOT EXISTS `classev` (
  `idcl` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idV` int DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`idcl`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `classev`
--

INSERT INTO `classev` (`idcl`, `nom`, `idV`, `prix`) VALUES
(1, 'Première classe', 5, 105.00),
(2, 'Classe affaires', 5, 201.00),
(4, 'Classe économique', 5, 55.00),
(5, 'Premiére classe', 8, 300.00),
(6, 'Classe économique', 1, 230.00),
(7, 'Classe affaires', 1, 210.00),
(8, 'Premiére classe', 2, 200.00),
(9, 'Classe économique', 2, 90.00),
(10, 'Classe affaires', 2, 150.00),
(11, 'Premiére classe', 3, 200.00),
(12, 'Classe économique', 3, 150.00),
(13, 'Classe affaires', 3, 60.00),
(14, 'Classe économique', 4, 95.00),
(15, 'Classe affaires', 4, 80.00),
(16, 'Premiére classe', 4, 55.00),
(17, 'Classe économique', 6, 60.00),
(18, 'Classe affaires', 6, 70.00),
(19, 'Premiére classe', 6, 200.00),
(20, 'Classe économique', 7, 150.00),
(21, 'Classe affaires', 7, 69.00),
(22, 'Premiére classe', 7, 150.00);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

DROP TABLE IF EXISTS `contact`;
CREATE TABLE IF NOT EXISTS `contact` (
  `idCo` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tel` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `message` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `etat` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idU` int DEFAULT NULL,
  PRIMARY KEY (`idCo`),
  KEY `idU` (`idU`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

DROP TABLE IF EXISTS `facture`;
CREATE TABLE IF NOT EXISTS `facture` (
  `idF` int NOT NULL AUTO_INCREMENT,
  `destination` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `model` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `quantite` int NOT NULL,
  `prixUnitaire` int NOT NULL,
  `prixTotale` int NOT NULL,
  PRIMARY KEY (`idF`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `facture`
--

INSERT INTO `facture` (`idF`, `destination`, `model`, `quantite`, `prixUnitaire`, `prixTotale`) VALUES
(1, 'tzs', 'ss', 4, 100, 500);

-- --------------------------------------------------------

--
-- Structure de la table `galerie`
--

DROP TABLE IF EXISTS `galerie`;
CREATE TABLE IF NOT EXISTS `galerie` (
  `idG` int NOT NULL AUTO_INCREMENT,
  `type` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idT` int DEFAULT NULL,
  `idV` int DEFAULT NULL,
  `idVo` int DEFAULT NULL,
  `idH` int DEFAULT NULL,
  `idCh` int DEFAULT NULL,
  PRIMARY KEY (`idG`),
  KEY `idT` (`idT`),
  KEY `idV` (`idV`),
  KEY `idVo` (`idVo`),
  KEY `idH` (`idH`),
  KEY `idCh` (`idCh`)
) ENGINE=MyISAM AUTO_INCREMENT=133 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `galerie`
--

INSERT INTO `galerie` (`idG`, `type`, `image`, `idT`, `idV`, `idVo`, `idH`, `idCh`) VALUES
(1, 'tour', 'Dougga1.jpg', 8, NULL, NULL, NULL, NULL),
(2, 'tour', 'Dougga2.jpg', 8, NULL, NULL, NULL, NULL),
(3, 'tour', 'Dougga3.jpg', 8, NULL, NULL, NULL, NULL),
(4, 'tour', 'Dougga4.jpg', 8, NULL, NULL, NULL, NULL),
(5, 'tour', 'Gammarth1.jpg', 14, NULL, NULL, NULL, NULL),
(6, 'tour', 'Gammarth2.jpg', 14, NULL, NULL, NULL, NULL),
(7, 'tour', 'Gammarth3.jpg', 14, NULL, NULL, NULL, NULL),
(8, 'tour', 'Gammarth4.jpg', 14, NULL, NULL, NULL, NULL),
(9, 'tour', 'Bardo1.jpg', 16, NULL, NULL, NULL, NULL),
(10, 'tour', 'Bardo2.jpg', 16, NULL, NULL, NULL, NULL),
(11, 'tour', 'Bardo3.jpg', 16, NULL, NULL, NULL, NULL),
(12, 'tour', 'Bardo4.jpg', 16, NULL, NULL, NULL, NULL),
(13, 'tour', 'La Marsa1.jpg', 17, NULL, NULL, NULL, NULL),
(14, 'tour', 'La Marsa2', 17, NULL, NULL, NULL, NULL),
(15, 'tour', 'La Marsa3.jpg', 17, NULL, NULL, NULL, NULL),
(16, 'tour', 'La Marsa4.jpg', 17, NULL, NULL, NULL, NULL),
(17, 'tour', 'Tunis Medina1.jpg', 18, NULL, NULL, NULL, NULL),
(18, 'tour', 'Tunis Medina2.jpg', 18, NULL, NULL, NULL, NULL),
(19, 'tour', 'Tunis Medina3.jpg', 18, NULL, NULL, NULL, NULL),
(20, 'tour', 'Tunis Medina4.jpg', 18, NULL, NULL, NULL, NULL),
(21, 'tour', 'Sidi Bou Saïd1.jpg', 19, NULL, NULL, NULL, NULL),
(22, 'tour', 'Sidi Bou Saïd2.jpg', 19, NULL, NULL, NULL, NULL),
(23, 'tour', 'Sidi Bou Saïd3.jpg', 19, NULL, NULL, NULL, NULL),
(24, 'tour', 'Sidi Bou Saïd4.jpg', 19, NULL, NULL, NULL, NULL),
(25, 'tour', 'carthage1.jpg', 20, NULL, NULL, NULL, NULL),
(26, 'tour', 'carthage2.jpg', 20, NULL, NULL, NULL, NULL),
(27, 'tour', 'carthage3.jpg', 20, NULL, NULL, NULL, NULL),
(28, 'tour', 'carthage4.jpg', 20, NULL, NULL, NULL, NULL),
(29, 'tour', 'maroc1.jpg', 21, NULL, NULL, NULL, NULL),
(30, 'tour', 'maroc2.jpg', 21, NULL, NULL, NULL, NULL),
(31, 'tour', 'maroc3.jpg', 21, NULL, NULL, NULL, NULL),
(32, 'tour', 'maroc4.jpg', 21, NULL, NULL, NULL, NULL),
(33, 'vol', 'Egypte2.jpg', NULL, 3, NULL, NULL, NULL),
(34, 'vol', 'Egypte1.jpg', NULL, 3, NULL, NULL, NULL),
(35, 'vol', 'Egypte3.jpg', NULL, 3, NULL, NULL, NULL),
(36, 'vol', 'Egypte4.jpg', NULL, 3, NULL, NULL, NULL),
(37, 'vol', 'maroc11.jpg', NULL, 1, NULL, NULL, NULL),
(38, 'vol', 'maroc22.jpg', NULL, 1, NULL, NULL, NULL),
(39, 'vol', 'maroc33.jpg', NULL, 1, NULL, NULL, NULL),
(40, 'vol', 'maroc44.jpg', NULL, 1, NULL, NULL, NULL),
(41, 'vol', 'Dubia1.jpg', NULL, 7, NULL, NULL, NULL),
(42, 'vol', 'Dubia3.jpg', NULL, 7, NULL, NULL, NULL),
(43, 'vol', 'Dubia2.jpg', NULL, 7, NULL, NULL, NULL),
(44, 'vol', 'Dubia4.jpg', NULL, 7, NULL, NULL, NULL),
(45, 'vol', 'Algérie1.jpg', NULL, 6, NULL, NULL, NULL),
(46, 'vol', 'Algérie2.jpg', NULL, 6, NULL, NULL, NULL),
(47, 'vol', 'Algérie3.jpg', NULL, 6, NULL, NULL, NULL),
(48, 'vol', 'Algérie4.jpg', NULL, 6, NULL, NULL, NULL),
(49, 'vol', 'Tunis1.jpg', NULL, 8, NULL, NULL, NULL),
(50, 'vol', 'Tunis2.jpg', NULL, 8, NULL, NULL, NULL),
(51, 'vol', 'Tunis3.jpg', NULL, 8, NULL, NULL, NULL),
(52, 'vol', 'Tunis4.jpg', NULL, 8, NULL, NULL, NULL),
(53, 'vol', 'Liban1.jpg', NULL, 5, NULL, NULL, NULL),
(54, 'vol', 'Liban2.jpg', NULL, 5, NULL, NULL, NULL),
(55, 'vol', 'Liban3.jpg', NULL, 5, NULL, NULL, NULL),
(56, 'vol', 'Liban4.jpg', NULL, 5, NULL, NULL, NULL),
(57, 'vol', 'Oman1.jpg', NULL, 2, NULL, NULL, NULL),
(58, 'vol', 'Oman2.jpg', NULL, 2, NULL, NULL, NULL),
(59, 'vol', 'Oman3.jpg', NULL, 2, NULL, NULL, NULL),
(60, 'vol', 'Oman4.jpg', NULL, 2, NULL, NULL, NULL),
(61, 'vol', 'Jordanie1.jpg', NULL, 4, NULL, NULL, NULL),
(62, 'vol', 'Jordanie2.jpg', NULL, 4, NULL, NULL, NULL),
(63, 'vol', 'Jordanie3.jpg', NULL, 4, NULL, NULL, NULL),
(64, 'vol', 'Jordanie4.jpg', NULL, 4, NULL, NULL, NULL),
(65, 'hotel', 'L\'Oasis du Désert1.jpg', NULL, NULL, NULL, 30, NULL),
(66, 'hotel', 'L\'Oasis du Désert2.jpg', NULL, NULL, NULL, 30, NULL),
(67, 'hotel', 'L\'Oasis du Désert3.jpg', NULL, NULL, NULL, 30, NULL),
(68, 'hotel', 'L\'Oasis du Désert4.jpg', NULL, NULL, NULL, 30, NULL),
(69, 'hotel', 'Hôtel Burj Al Arab1.avif', NULL, NULL, NULL, 10, NULL),
(70, 'hotel', 'Hôtel Burj Al Arab2.avif', NULL, NULL, NULL, 10, NULL),
(71, 'hotel', 'Hôtel Burj Al Arab3.avif', NULL, NULL, NULL, 10, NULL),
(72, 'hotel', 'Hôtel Burj Al Arab4.avif', NULL, NULL, NULL, 10, NULL),
(73, 'voiture', 'Mercedes-Benz1.jpg', 0, NULL, 12, NULL, NULL),
(74, 'voiture', 'Mercedes-Benz2.jpg', NULL, NULL, 12, NULL, NULL),
(75, 'voiture', 'Mercedes-Benz3.jpg', NULL, NULL, 12, NULL, NULL),
(76, 'voiture', 'Mercedes-Benz4.jpg', NULL, NULL, 12, NULL, NULL),
(77, 'voiture', 'Toyo1671.jpeg', NULL, NULL, 11, NULL, NULL),
(78, 'voiture', 'Toyo1672.jpeg', NULL, NULL, 11, NULL, NULL),
(79, 'voiture', 'Toyo1673.jpeg', NULL, NULL, 11, NULL, NULL),
(80, 'voiture', 'Toyo1674.jpg', NULL, NULL, 11, NULL, NULL),
(81, 'voiture', 'range4.png', NULL, NULL, 10, NULL, NULL),
(82, 'voiture', 'range3.png', NULL, NULL, 10, NULL, NULL),
(83, 'voiture', 'range2.png', NULL, NULL, 10, NULL, NULL),
(84, 'voiture', 'range1.jpg', NULL, NULL, 10, NULL, NULL),
(85, 'voiture', 'Rapidus_S1.jpg', NULL, NULL, 9, NULL, NULL),
(86, 'voiture', 'Rapidus_S2.jpg', NULL, NULL, 9, NULL, NULL),
(87, 'voiture', 'Rapidus_S3.png', NULL, NULL, 9, NULL, NULL),
(88, 'voiture', 'Rapidus_S4.jpg', NULL, NULL, 9, NULL, NULL),
(89, 'voiture', 'Thunderbird_Convertible1.jpg', NULL, NULL, 8, NULL, NULL),
(90, 'voiture', 'Thunderbird_Convertible2.jpg', NULL, NULL, 8, NULL, NULL),
(91, 'voiture', 'Thunderbird_Convertible3.jpg', NULL, NULL, 8, NULL, NULL),
(92, 'voiture', 'Thunderbird_Convertible4.jpg', NULL, NULL, 8, NULL, NULL),
(93, 'voiture', 'Spectre_EV1.jpg', NULL, NULL, 6, NULL, NULL),
(94, 'voiture', 'Spectre_EV2.jpg', NULL, NULL, 6, NULL, NULL),
(95, 'voiture', 'Spectre_EV3.jpg', NULL, NULL, 6, NULL, NULL),
(96, 'voiture', 'Spectre_EV4.jpg', NULL, NULL, 6, NULL, NULL),
(97, 'voiture', 'Toyota1.jpeg', NULL, NULL, 5, NULL, NULL),
(98, 'voiture', 'Toyota2.jpeg', NULL, NULL, 5, NULL, NULL),
(99, 'voiture', 'Toyota3.jpg', NULL, NULL, 5, NULL, NULL),
(100, 'voiture', 'Toyota4.jpg', NULL, NULL, 5, NULL, NULL),
(101, 'voiture', 'Lumina_Hybrid1.jpg', NULL, NULL, 4, NULL, NULL),
(102, 'voiture', 'Lumina_Hybrid2.jpg', NULL, NULL, 4, NULL, NULL),
(103, 'voiture', 'Lumina_Hybrid3.jpg', NULL, NULL, 4, NULL, NULL),
(104, 'voiture', 'Lumina_Hybrid4.jpg', NULL, NULL, 4, NULL, NULL),
(105, 'hotel', 'Hôtel De La Plage1.jpg', NULL, NULL, NULL, 24, NULL),
(106, 'hotel', 'Hôtel De La Plage2.jpg', NULL, NULL, NULL, 24, NULL),
(107, 'hotel', 'Hôtel De La Plage3.jpg', NULL, NULL, NULL, 24, NULL),
(108, 'hotel', 'Hôtel De La Plage4.jpg', NULL, NULL, NULL, 24, NULL),
(109, 'hotel', 'image-Render-Customer1.jpg', NULL, NULL, NULL, 25, NULL),
(110, 'hotel', 'image-Render-Customer2.jpg', NULL, NULL, NULL, 25, NULL),
(111, 'hotel', 'image-Render-Customer3.jpg', NULL, NULL, NULL, 25, NULL),
(112, 'hotel', 'image-Render-Customer4.jpg', NULL, NULL, NULL, 25, NULL),
(113, 'hotel', 'Château Des Fleurs1.jpg', NULL, NULL, NULL, 26, NULL),
(114, 'hotel', 'Château Des Fleurs2.jpg', NULL, NULL, NULL, 26, NULL),
(115, 'hotel', 'Château Des Fleurs3.jpg', NULL, NULL, NULL, 26, NULL),
(116, 'hotel', 'Château Des Fleurs4.jpg', NULL, NULL, NULL, 26, NULL),
(117, 'hotel', 'Grand Palace1.jpg', NULL, NULL, NULL, 27, NULL),
(118, 'hotel', 'Grand Palace2.jpg', NULL, NULL, NULL, 27, NULL),
(119, 'hotel', 'Grand Palace3.jpg', NULL, NULL, NULL, 27, NULL),
(120, 'hotel', 'Grand Palace4.jpg', NULL, NULL, NULL, 27, NULL),
(121, 'hotel', 'Hôtel Étoile Brillante1.jpg', NULL, NULL, NULL, 28, NULL),
(122, 'hotel', 'Hôtel Étoile Brillante2.jpg', NULL, NULL, NULL, 28, NULL),
(123, 'hotel', 'Hôtel Étoile Brillante3.jpg', NULL, NULL, NULL, 28, NULL),
(124, 'hotel', 'Hôtel Étoile Brillante4.jpg', NULL, NULL, NULL, 28, NULL),
(125, 'hotel', 'La Villa Sereine1.jpg', NULL, NULL, NULL, 29, NULL),
(126, 'hotel', 'La Villa Sereine2.jpg', NULL, NULL, NULL, 29, NULL),
(127, 'hotel', 'La Villa Sereine3.jpg', NULL, NULL, NULL, 29, NULL),
(128, 'hotel', 'La Villa Sereine4.jpg', NULL, NULL, NULL, 29, NULL),
(129, 'hotel', 'Movenpick1.jpg', NULL, NULL, NULL, 35, NULL),
(130, 'hotel', 'Movenpick2.jpg', NULL, NULL, NULL, 35, NULL),
(131, 'hotel', 'Movenpick3.jpg', NULL, NULL, NULL, 35, NULL),
(132, 'hotel', 'Movenpick4.jpg', NULL, NULL, NULL, 35, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
CREATE TABLE IF NOT EXISTS `hotels` (
  `idH` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `adress` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `descript` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tel` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fax` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idH`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `hotels`
--

INSERT INTO `hotels` (`idH`, `nom`, `adress`, `descript`, `tel`, `fax`, `email`, `image`) VALUES
(10, 'Hôtel Burj Al Arab ', 'Dubaï, Émirats Arabes Unis', ' L\'Hôtel Burj Al Arab est un symbole emblématique de luxe et d\'opulence à Dubaï. Situé sur une île artificielle, il est célèbre pour sa silhouette distinctive en forme de voile. Avec des suites somptueuses, des restaurants étoilés au Michelin et un service de classe mondiale, cet hôtel est une destination incontournable pour les voyageurs en quête d\'expériences de luxe.', '+971478554', '+9714875492', '    info@burjalarab.com', 'hotels2.jpg'),
(24, 'Hôtel de la Plage', '123 Avenue de la Mer, 75000 Ville-sur-Mer', 'Profitez d\'une escapade relaxante au bord de la mer dans notre charmant hôtel. Des chambres confortables, une cuisine délicieuse et une vue imprenable vous attendent.', '33123456789', '33123456790', 'info@hotelplage.com', 'Hôtel de la Plage.jpg'),
(25, 'La Maison Blanche', ' 456 Rue des Roses, 69000 Ville Blanche', 'Séjournez dans cet hôtel élégant au cœur de la ville. Avec son décor raffiné et son service impeccable, La Maison Blanche est l\'endroit idéal pour votre prochain voyage.', '33198765432', '33198765433', 'contact@lamaisonblanche.com', 'La Maison Blanche.jpg'),
(26, 'Le Château des Fleurs ', '789 Route Royale, 81000 Château Fleuri', ' Vivez un conte de fées dans ce château majestueux entouré de magnifiques jardins fleuris. Découvrez le luxe et l\'histoire dans un cadre enchanteur.', '33134567890', '33134567891', 'reservation@chateaufleurs.com', 'Le Château des Fleurs.jpg'),
(27, 'Le Grand Palace', '101 Boulevard Royal, 60000 Grande Ville', 'Laissez-vous séduire par le luxe et le prestige de cet hôtel emblématique. Des installations haut de gamme, un service attentionné et une ambiance élégante vous attendent.', '123456789', '23456790', 'info@grandpalace.com', 'Le Grand Palace.jpg'),
(28, 'Hôtel Étoile Brillante', '246 Avenue Lumière, 92000 Ville Lumineuse', 'Découvrez un hébergement de qualité supérieure et un service exceptionnel dans cet hôtel moderne. Son emplacement central et ses équipements de première classe en font un choix idéal pour les voyageurs exigeants.', '198765432', '198765433', 'contact@etoilebrillante.com', 'Hôtel Étoile Brillante.jpg'),
(29, 'La Villa Sereine', '369 Chemin du Calme, 54000 Ville Tranquille', 'Plongez dans un havre de paix et de sérénité dans cette villa paisible nichée au cœur de la nature. Détendez-vous et rechargez vos batteries loin du tumulte de la vie quotidienne.', '134567890', '134567891', 'reservation@villasereine.com', 'La Villa Sereine1.jpg'),
(30, 'L\'Oasis du Désert', ' Route des Sables, 70000 Oasisville', 'Explorez les mystères du désert depuis cette oasis luxueuse et isolée. Des expériences uniques, un service personnalisé et un cadre spectaculaire vous attendent.', '123456789', '123456790', 'info@oasisdudesert.com', 'L\'Oasis du Désert.jpg'),
(35, 'Movenpick', 'sousse', 'Réservez à L\'hôtel Movenpick Resort & Marine Spa Sousse, Tunisie et passez des vacances extraordinaires ! c\'est à partir de 59€ par personne par nuit !', '335547726', '50000014', 'movenpick@sousse.com', 'hotels.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `logements`
--

DROP TABLE IF EXISTS `logements`;
CREATE TABLE IF NOT EXISTS `logements` (
  `idL` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT NULL,
  `idH` int NOT NULL,
  PRIMARY KEY (`idL`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `logements`
--

INSERT INTO `logements` (`idL`, `nom`, `prix`, `idH`) VALUES
(3, 'Dîner', 40.00, 10),
(5, 'Service en chambre', 20.00, 25),
(6, 'Parking', 30.00, 27),
(11, 'chambres supérieure', 200.00, 10),
(12, 'chambre simple exécutive', 150.00, 24),
(13, 'chambre double exécutive', 300.00, 10),
(14, 'Suite', 350.00, 10),
(15, 'Suite', 405.00, 24),
(16, 'Service de ménage', 20.00, 27),
(17, 'Service de ménage', 40.00, 25),
(18, 'Petit-déjeuner', 200.00, 10),
(19, 'Petit-déjeuner', 150.00, 24),
(20, 'Petit-déjeuner', 50.00, 25),
(21, 'Petit-déjeuner', 80.00, 26),
(22, 'Petit-déjeuner', 120.00, 27),
(23, 'Petit-déjeuner', 200.00, 28),
(24, 'Petit-déjeuner', 160.00, 29),
(25, 'Petit-déjeuner', 105.00, 30),
(26, 'Service de ménage', 60.00, 10),
(27, 'Service de ménage', 80.00, 24),
(28, 'Service de ménage', 45.00, 26),
(29, 'Service de ménage', 65.00, 26),
(30, 'Service de ménage', 70.00, 27),
(31, 'Service de ménage', 98.00, 29),
(32, 'Service de ménage', 60.00, 35),
(33, 'Service de ménage', 85.00, 30);

-- --------------------------------------------------------

--
-- Structure de la table `message`
--

DROP TABLE IF EXISTS `message`;
CREATE TABLE IF NOT EXISTS `message` (
  `idM` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tel` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `adresse` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `msg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`idM`)
) ENGINE=MyISAM AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `message`
--

INSERT INTO `message` (`idM`, `nom`, `tel`, `mail`, `adresse`, `msg`) VALUES
(56, 'hadil achour', '52552595', 'hadilachour2019@gmail.com', 'Rue iben abes', 'bonjour'),
(55, 'roua achour', '52541805', 'rouaachour33@gmail.com', 'Tunis', 'trre'),
(54, 'roua achour', '52541805', 'rouaachour33@gmail.com', 'Tunis', 'ttt'),
(57, 'test', '5687214', 'tunis@gmail.com', 'tunis', 'test');

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
CREATE TABLE IF NOT EXISTS `reservation` (
  `idR` int NOT NULL AUTO_INCREMENT,
  `idU` int DEFAULT NULL,
  `date` date NOT NULL,
  `etat` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `dateD` date DEFAULT NULL,
  `dateF` date DEFAULT NULL,
  `idfor` int NOT NULL,
  `prix` int NOT NULL,
  `autre` int NOT NULL,
  `autre1` int NOT NULL,
  PRIMARY KEY (`idR`),
  KEY `reservation_ibfk_4` (`idU`)
) ENGINE=InnoDB AUTO_INCREMENT=310 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`idR`, `idU`, `date`, `etat`, `type`, `dateD`, `dateF`, `idfor`, `prix`, `autre`, `autre1`) VALUES
(279, 13, '2024-05-15', 'Maroc', 'Vol', '2024-09-02', '2024-09-30', 1, 460, 6, 2),
(280, 17, '2024-05-15', 'Dougga', 'Tour', '2024-04-11', '2024-04-11', 8, 165, 16, 3),
(281, 28, '2024-05-15', 'Hôtel Burj Al Arab ', 'Chambre', '2024-05-15', '2024-06-09', 10, 11000, 13, 3),
(282, 13, '2024-05-15', 'Lumina_Hybrid', 'Voiture', '2024-05-17', '2024-05-25', 4, 1200, 150, 8),
(283, 17, '2024-05-15', 'Hôtel Burj Al Arab ', 'Chambre', '2024-05-31', '2024-06-08', 10, 400, 23, 0),
(289, 61, '2024-05-19', 'Spectre_EV', 'Voiture', '2024-05-19', '2024-05-20', 6, 1900, 1900, 1),
(290, 61, '2024-05-19', 'Spectre_EV', 'Voiture', '2024-05-24', '2024-06-01', 6, 15200, 1900, 8),
(291, 61, '2024-05-19', 'Movenpick', 'Chambre', '2024-05-11', '2024-05-20', 35, 3258, 62, 0),
(292, 61, '2024-05-19', 'Movenpick', 'Chambre', '2024-05-25', '2024-06-15', 35, 7602, 62, 0),
(293, 61, '2024-05-19', 'Movenpick', 'Chambre', '2024-05-27', '2024-05-30', 35, 1086, 62, 0),
(295, 55, '2024-05-19', 'Dubia', 'Vol', '2024-08-06', '2024-09-05', 7, 300, 20, 2),
(296, 59, '2024-05-19', 'Dougga', 'Tour', '2024-04-11', '2024-04-11', 8, 55, 16, 1),
(297, 29, '2024-05-19', 'Movenpick', 'Chambre', '2024-05-19', '2024-05-20', 35, 515, 60, 32),
(298, 29, '2024-05-19', 'Movenpick', 'Chambre', '2024-05-19', '2024-05-20', 35, 515, 60, 32),
(301, 30, '2024-05-19', 'Dubia', 'Vol', '2024-08-06', '2024-09-05', 7, 150, 20, 1),
(302, 30, '2024-05-19', 'Liban', 'Vol', '2024-06-09', '2024-07-06', 5, 105, 1, 1),
(303, 13, '2024-05-19', 'Jordanie', 'Vol', '2024-06-20', '2024-07-07', 4, 95, 14, 1),
(308, 13, '2024-05-19', 'Algérie', 'Vol', '2024-07-13', '2024-08-01', 6, 400, 19, 2),
(309, 13, '2024-05-19', 'maisons bleues', 'Tour', '2024-07-06', '2024-07-06', 21, 600, 49, 1);

-- --------------------------------------------------------

--
-- Structure de la table `tours`
--

DROP TABLE IF EXISTS `tours`;
CREATE TABLE IF NOT EXISTS `tours` (
  `idT` int NOT NULL AUTO_INCREMENT,
  `destination` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `daterdv` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `prix` int DEFAULT NULL,
  `def` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `idU` int DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idT`),
  KEY `FK_Guide_Tours` (`idU`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `tours`
--

INSERT INTO `tours` (`idT`, `destination`, `daterdv`, `prix`, `def`, `idU`, `image`) VALUES
(8, 'Dougga', '2024-04-11', 55, 'Découvrez Dougga, un site archéologique classé au patrimoine mondial de l\'UNESCO, situé dans le nord-ouest de la Tunisie. Cette ancienne cité romaine vous invite à explorer ses rues pavées et ses monuments remarquables, tels que le théâtre romain et les thermes bien préservés. Avec ses vues panoramiques sur la campagne environnante, Dougga offre une expérience immersive dans l\'histoire et la grandeur de l\'Empire romain.', 16, 'Dougga.jpg'),
(14, 'Gammarth', '2024-05-01', 200, 'Située dans la région de Tunis, Gammarth est une charmante station balnéaire tunisienne réputée pour ses magnifiques plages de sable blanc et ses eaux turquoise cristallines. Nichée entre la Méditerranée et les collines environnantes, Gammarth offre un cadre idyllique pour les voyageurs en quête de détente et de loisirs balnéaires. Avec ses hôtels de luxe, ses restaurants raffinés et ses boutiques élégantes, la ville attire une clientèle internationale en quête de confort et d\'exclusivité. En pl', 16, 'Gammarth.jpg'),
(16, 'Bardo', '2024-07-11', 250, 'Le Bardo est un quartier historique de la ville de Tunis, en Tunisie, réputé pour abriter le célèbre musée du Bardo. Ce musée est installé dans un palais du XIXe siècle et est connu pour sa vaste collection d\'artefacts et de trésors archéologiques, notamment des mosaiques romaines exceptionnelles, des sculptures, des bijoux, des poteries et des pièces de monnaie anciennes. Le Bardo est également célèbre pour son palais historique, le palais du Bardo, qui servait autrefois de résidence aux beys d', 48, 'Bardo.jpg'),
(17, 'La Marsa', '2024-10-16', 100, 'La Marsa est une charmante ville côtière située au nord-est de Tunis, en Tunisie. Célèbre pour ses plages de sable fin, son ambiance balnéaire détendue et son élégance méditerranéenne, La Marsa est une destination prisée des habitants locaux et des visiteurs. Bordée par la mer Méditerranée, la ville offre un cadre pittoresque avec ses maisons blanches aux volets bleus, ses palmiers ondulants et ses cafés en plein air animés. Les visiteurs peuvent se détendre sur les plages ensoleillées, se prome', NULL, 'La Marsa.jpg'),
(18, 'Tunis Medina', '2024-08-01', 200, 'La Médina de Tunis, inscrite au patrimoine mondial de l\'UNESCO, est un joyau historique au cœur de la capitale tunisienne. Cette vieille ville fascinante est un labyrinthe de ruelles étroites, de souks animés, de mosquées historiques et de palais anciens. Fondée au IXe siècle, la Médina de Tunis est l\'une des plus anciennes et des mieux préservées du monde arabe. En se promenant dans ses ruelles, on découvre une riche histoire et une culture vivante, où les traditions artisanales et commerciales', NULL, 'Tunis Medina.avif'),
(19, 'Sidi Bou Saïd', '2024-08-02', 66, 'Sidi Bou Saïd, un charmant village côtier en Tunisie, est célèbre pour ses ruelles pavées, ses maisons aux volets bleus et ses magnifiques vues sur la mer Méditerranée. Niché sur une colline surplombant le golfe de Tunis, Sidi Bou Saïd est réputé pour son ambiance pittoresque et son architecture traditionnelle. Les maisons blanches aux portes et aux fenêtres peintes en bleu captivent les visiteurs, offrant un contraste saisissant avec le ciel et la mer azur. Les ruelles étroites bordées de bouga', NULL, 'Sidi Bou Saïd.jpg'),
(20, 'carthage', '2024-07-24', 150, 'Située aux abords de Tunis en Tunisie, Carthage incarne un riche héritage historique. Fondée par les Phéniciens au 9ème siècle av. J.-C., la ville a prospéré en tant que centre commercial majeur de la Méditerranée antique, rivalisant avec Rome pour le pouvoir régional. Aujourd\'hui, Carthage est un site archéologique d\'importance mondiale, offrant aux visiteurs la possibilité de découvrir des vestiges fascinants de son passé glorieux, notamment des ruines romaines, des thermes et des amphithéâtre', 62, 'carthage.avif'),
(21, 'maisons bleues', '2024-07-06', 600, 'La ville des Maisons Bleues au Maroc, également connue sous le nom de Chefchaouen, est célèbre pour son architecture unique et ses rues peintes en bleu. Située dans les montagnes du Rif, cette ville pittoresque est réputée pour ses bâtiments traditionnels peints dans des nuances de bleu éclatantes. Cette teinte distinctive crée une atmosphère paisible et enchanteresse, ce qui en fait une destination populaire pour les voyageurs en quête de charme et d\'authenticité. En plus de ses ruelles bleues ', 49, 'tourtunis22.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `idU` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mdp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT '1 = admin, 2 = client, 3 = guide',
  `etat` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Ntel` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `adress` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `idVo` int DEFAULT NULL,
  `idT` int DEFAULT NULL,
  `date` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idU`),
  KEY `fk_voiture_idVo` (`idVo`),
  KEY `idT` (`idT`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`idU`, `nom`, `user`, `mdp`, `type`, `etat`, `avatar`, `Ntel`, `adress`, `idVo`, `idT`, `date`) VALUES
(4, 'roua', 'rouaachour33@gmail.com', 'ttrrr', 'admin', 'active', '', '52541805', 'sousse', NULL, NULL, ''),
(13, 'adel', 'adel@gmail.com', 'adel', 'client', 'active', 'client2.png', '22554778', 'msaken', NULL, NULL, ''),
(14, 'maram', 'maram13@gmail.com', 'maram', 'client', 'desactive', 'client1.avif', '52545578', 'nice', NULL, NULL, ''),
(15, 'mourad', 'mourad@gmail.com', 'mourad', 'chaufeur', 'active', 'avatar1.png', '5552224', 'sousse', NULL, NULL, ''),
(16, 'Adam', 'adam@gmail.com', 'adem', 'guide', 'avtive', 'client3.png', '22588732', 'tunis', NULL, 16, ''),
(17, 'Yanis', 'Yanis11@gmail.com', 'Yanis', 'client', 'active', 'client3.png', '33665477', 'lyon', NULL, NULL, ''),
(28, 'abire', 'abire@gmail.com', 'abire', 'client', 'active', 'client4.png', '52541805', '37 Nahj Ibn Al-Abs Masaken', NULL, NULL, ''),
(29, 'alie', 'alie@gmail.com', 'alie', 'client', 'active', 'Bardo3.jpg', '52541805', '37 Nahj Ibn Al-Abs Masaken', NULL, NULL, ''),
(30, 'adel', 'adel1@gmail.com', 'adel', 'client', 'desactive', 'Bardo3.jpg', '52541805', '37 Nahj Ibn Al-Abs Masaken', NULL, NULL, ''),
(31, 'roua achour', 'achourroua123@gmail.com', 'roua', 'admin', 'active', '', '52541805', 'Tunis', NULL, NULL, ''),
(34, 'hadil', 'hadil@gmail.com', 'hadil', 'client', 'active', 'Algérie2.jpg', '52541805', 'Tunis', NULL, NULL, ''),
(35, 'noura', 'noura@gamil.com', 'noura', 'client', 'active', 'Algérie2.jpg', '52541805', 'Tunis', NULL, NULL, ''),
(47, 'trer', 'trer@gmail.com', 'trer', 'client', 'desactive', 'client4.png', '587436', 'tunise', NULL, NULL, ''),
(48, 'alie', 'alie2@gmail.com', 'alie2', 'guide', 'active', 'client4.png', '26847223', 'Monastir', NULL, NULL, ''),
(49, 'rami', 'rami@gmail.com', 'rami', 'guide', 'active', 'about-author-img.png', '854775521', 'maisons bleues', NULL, NULL, ''),
(50, 'Mourad ', 'mourad123@gmail.com', 'mourad', 'guide', 'active', 'client2.png', '5588412', 'maroc', NULL, NULL, ''),
(51, 'maram', 'maram1@gmail.com', 'maram', 'guide', 'active', 'about-author-img.png', '87221477', 'liban', NULL, NULL, ''),
(52, 'samire', 'samire@gmail.com', 'samire', 'client', 'active', 'avatar1.png', '987455544', 'maroc', NULL, NULL, ''),
(53, 'sawsan', 'sawsan@gmail.com', 'sawsan', 'client', NULL, 'avatar 1.jpg', '52541805', 'Tunis', NULL, NULL, ''),
(54, 'sawsan', 'sawsan@gmail.com', 'sawsan', 'client', NULL, 'avatar 1.jpg', '52541805', 'Tunis', NULL, NULL, ''),
(55, 'sawsan', 'sawsan@gmail.com', 'sawsan', 'client', NULL, 'avatar 1.jpg', '52541805', 'Tunis', NULL, NULL, ''),
(56, 'rte', 'tere@gmail.com', 'ter', 'client', NULL, 'client2.png', '52541805', '37 Nahj Iben Al_Abes', NULL, NULL, ''),
(57, 'roua achour', 'rouaachour33@gmail.com', 'admin', 'client', NULL, 'avatar1.png', '52541805', 'Tunis', NULL, NULL, ''),
(58, 'roua achour', 'erere@gmail.com', 'admin', 'client', NULL, 'avatar1.png', '52541805', '37 Nahj Iben Al_Abes', NULL, NULL, ''),
(59, 'roua achour', 'erere@gmail.com', 'admin', 'client', NULL, 'avatar1.png', '52541805', '37 Nahj Iben Al_Abes', NULL, NULL, ''),
(60, 'maram', 'maram52@gmail.com', 'maram52', 'client', NULL, 'avatar maram client.jpg', '52587498', 'sousse', NULL, NULL, ''),
(61, 'roua', 'roua@gmail.com', 'roua', 'client', NULL, 'avatar maram client.jpg', '2685479', 'sousse', NULL, NULL, ''),
(62, 'rami', 'rami2@gmail.com', 'rami2', 'guide', NULL, 'avatar guide.jpg', '5478211', 'carthage', NULL, NULL, '');

-- --------------------------------------------------------

--
-- Structure de la table `voitures`
--

DROP TABLE IF EXISTS `voitures`;
CREATE TABLE IF NOT EXISTS `voitures` (
  `idVo` int NOT NULL AUTO_INCREMENT,
  `reference` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `model` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `prixParJour` decimal(10,2) NOT NULL,
  `nbrPlace` int NOT NULL,
  `nbrPorts` int NOT NULL,
  `couleur` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `moteur` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `nbrCheval` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idVo`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `voitures`
--

INSERT INTO `voitures` (`idVo`, `reference`, `model`, `prixParJour`, `nbrPlace`, `nbrPorts`, `couleur`, `moteur`, `nbrCheval`, `image`) VALUES
(4, 'tunis157', 'Lumina_Hybrid', 150.00, 5, 4, 'Blanc perle', ' Essence + électrique', 4, 'Lumina Hybrid.jpg'),
(5, 'oral159', 'Toyota', 2000.00, 8, 4, 'Vert kaki', 'V6 essence', 360, 'toyota4x4.jpg'),
(6, 'rex889', 'Spectre_EV', 1900.00, 2, 2, 'Argent métallisé', ' Électrique', 300, 'Spectre EV.jpg'),
(8, 'txx587', 'Thunderbird_Convertible', 700.00, 4, 2, 'Jaune soleil', 'V8 essence', 350, 'Thunderbird Convertible.jpg'),
(9, 'rdf147', 'Rapidus_S', 800.00, 5, 4, 'blanc', 'V12 essence', 200, 'Rapidus S.jpg'),
(10, 'ABC 1234', 'range_rover', 500.00, 5, 4, 'Rouge vif', 'V8 biturbo', 400, 'range1.jpg'),
(11, 'toyo167', 'Éclair_GT', 1000.00, 6, 4, 'noire', 'V8 biturbo', 500, 'Éclair GT.jpg'),
(12, '5013', 'Mercedes-Benz', 1000.00, 4, 5, 'blanc', 'hybride', 134, 'voiture11.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `vols`
--

DROP TABLE IF EXISTS `vols`;
CREATE TABLE IF NOT EXISTS `vols` (
  `idV` int NOT NULL AUTO_INCREMENT,
  `depart` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dateD` date DEFAULT NULL,
  `destination` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dateA` date DEFAULT NULL,
  `idA` int DEFAULT NULL,
  `etat` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idV`),
  KEY `idA` (`idA`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `vols`
--

INSERT INTO `vols` (`idV`, `depart`, `dateD`, `destination`, `dateA`, `idA`, `etat`, `image`) VALUES
(1, 'tunis', '2024-09-02', 'Maroc', '2024-09-30', 11, 'active', 'maroc.jpg'),
(2, 'Koweït', '2024-07-13', 'Oman', '2024-08-02', 11, 'active', 'Oman.jpg'),
(3, 'Jordanie', '2024-04-13', 'Egypte', '2024-05-02', 4, 'active', 'Égypte.jpg'),
(4, 'Tunis', '2024-06-20', 'Jordanie', '2024-07-07', 11, 'desactive', 'Jordanie.jpg'),
(5, 'Algérie', '2024-06-09', 'Liban', '2024-07-06', 10, 'active', 'Liban.jpg'),
(6, 'maroc', '2024-07-13', 'Algérie', '2024-08-01', 9, 'active', 'Algérie.jpg'),
(7, 'Tunis', '2024-08-06', 'Dubia', '2024-09-05', 9, 'active', 'dubia.jpg');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `contact_ibfk_1` FOREIGN KEY (`idU`) REFERENCES `users` (`idU`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_voiture_idVo` FOREIGN KEY (`idVo`) REFERENCES `voitures` (`idVo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
