/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.6-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: theSimsDen
-- ------------------------------------------------------
-- Server version	11.8.6-MariaDB-ubu2404

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `achievement`
--

DROP TABLE IF EXISTS `achievement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `achievement` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `achievement_name` varchar(50) NOT NULL,
  `achievement_desc` varchar(255) DEFAULT NULL,
  `icon_path` varchar(500) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `achievement_name` (`achievement_name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `achievement`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `achievement` WRITE;
/*!40000 ALTER TABLE `achievement` DISABLE KEYS */;
INSERT INTO `achievement` VALUES
(1,'Néophyte','Ajouter votre 1er favoris','/img/achievements/neophyte.png'),
(2,'Petit joueur','Ajouter 5 favoris','/img/achievements/petit_joueur.png'),
(3,'Compulsif','Ajouter 10 favoris','/img/achievements/compulsif.png'),
(4,'Fanatique','Ajouter 20 favoris','/img/achievements/fanatique.png'),
(5,'Indécis','Retirer un favoris pour la première fois','/img/achievements/indecis.png'),
(6,'Bac à sable','Ajouter votre 1er jeu \"PC\" à vos favoris','/img/achievements/bac_a_sable.png'),
(7,'Mode Histoire','Ajouter votre 1er jeu \"Console\" à vos favoris','/img/achievements/mode_histoire.png'),
(8,'FreePlay','Ajouter votre 1er jeu \"Smartphone\" à vos favoris','/img/achievements/freeplay.png'),
(9,'SulSul !','A rejoint la communauté !','/img/achievements/sulsul.png'),
(10,'Motherlode','A tenter un code de triche','/img/achievements/motherlode.png'),
(11,'Faucheuse','A supprimer un utilisateur','/img/achievements/faucheuse.png'),
(12,'Disque Additionnel','A ajouté un jeu pour la première fois','/img/achievements/disque_additionnel.png');
/*!40000 ALTER TABLE `achievement` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `game`
--

DROP TABLE IF EXISTS `game`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `game` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `game_name` varchar(255) NOT NULL,
  `price` decimal(6,2) NOT NULL,
  `game_type` enum('pc','console','smartphone') NOT NULL,
  `game_desc` text NOT NULL,
  `image_hero_path` varchar(500) NOT NULL,
  `image_title_path` varchar(500) NOT NULL,
  `favorites_number` int(11) NOT NULL DEFAULT 0,
  `pegi_age` enum('3','7','12','16','18') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `game_name` (`game_name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `game`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `game` WRITE;
/*!40000 ALTER TABLE `game` DISABLE KEYS */;
INSERT INTO `game` VALUES
(1,'Les Sims 4',1800.00,'pc','Sorti en 2014, Les Sims 4 mise sur un système d\'Émotions inédit : l\'humeur de vos Sims (En colère, Enjôleur, Inspiré) dicte désormais leurs actions et leurs chances de succès. Le mode construction et l\'outil \"Créer un Sim\" sont les plus intuitifs de la saga, permettant de modeler les corps et les maisons comme de la pâte à modeler.\r\n\r\nCependant, le jeu est surtout devenu célèbre pour son modèle économique hors norme. Avec plus de 80 contenus additionnels sortis en dix ans, Les Sims 4 est devenu un véritable \"meme\" sur Internet : les joueurs plaisantent souvent sur le fait qu\'il faut un prêt bancaire pour s\'offrir l\'expérience complète. Cette fragmentation du contenu, allant de l\'extension majeure (saisons, vie citadine) au micro-kit de décoration très spécifique (aspirateurs, vêtements de luxe), en fait le jeu de simulation le plus coûteux de l\'histoire, mais aussi celui qui offre le plus de choix à la carte pour personnaliser son expérience.','/img/games/hero_69e1120a3d612.webp','/img/games/title_69e1120a3d610.png',0,'12'),
(2,'Les Sims 3',29.99,'pc','Lancé en juin 2009, Les Sims 3 a brisé les murs de la maison. Pour la première fois, vos Sims évoluent dans un monde ouvert : vous pouvez passer de votre salon à la plage ou au parc de la ville sans aucun écran de chargement. Le jeu introduit également l\'outil \"Créer un style\" (CAStyle), permettant de personnaliser la couleur et la texture de n\'importe quel objet ou vêtement grâce à une roue chromatique infinie.\r\n\r\nLe système de personnalité évolue avec les Traits de caractère (jusqu\'à 5 par Sim), rendant chaque individu unique (par exemple : un Sim \"Étourdi\", \"Génie\" et \"Amoureux de la nature\"). Les Sims ont désormais des Souhaits à long terme qui dictent leur réussite globale.\r\n\r\nLe jeu a été soutenu par 11 disques additionnels massifs, en plus du \"Sims 3 Store\" :\r\n- Destination Aventure (quêtes en Égypte, Chine et France)\r\n- Ambitions (carrières actives comme pompier ou architecte)\r\n- Accès VIP (vie nocturne, appartements et célébrité)\r\n- Générations (activités pour enfants et adolescents)\r\n- Animaux & Cie (chevaux, chiens, chats et licornes)\r\n- Showtime (devenir magicien, chanteur ou acrobate)\r\n- Super-pouvoirs (loups-garous, fées, sorciers et vampires)\r\n- Saisons (météo, festivals et extraterrestres)\r\n- University (vie étudiante et réseaux sociaux)\r\n- Île de Rêve (bateaux-maisons, plongée et gestion d\'hôtels)\r\n- En Route vers le Futur (voyage dans le temps et robots)','/img/games/hero_69e1125de3bdf.webp','/img/games/title_69e1125de3bde.png',0,'12'),
(3,'Les Sims 2',45.99,'pc','Sorti en septembre 2004, Les Sims 2 a fait entrer la simulation de vie dans une nouvelle ère. Le jeu abandonne la vue isométrique pour une 3D totale et introduit le concept révolutionnaire du cycle de vie : les Sims naissent, grandissent, vieillissent et finissent par mourir.\r\n\r\nLe gameplay repose sur le système des Aspirations (Richesse, Popularité, Amour, Famille, Savoir) : chaque Sim a des désirs et des craintes qui influencent son humeur. La génétique fait aussi son apparition, permettant aux enfants de ressembler réellement à leurs parents. Le jeu est resté célèbre pour ses cinématiques lors des moments clés (premier baiser, mariage) et son souci du détail impressionnant dans les animations.\r\n\r\nLe jeu a été enrichi par 8 disques additionnels majeurs et de nombreux kits d\'objets :\r\n- Académie (l\'université)\r\n- Nuits de Folie (sorties en boîte et voitures)\r\n- La Bonne Affaire (création de commerces)\r\n- Animaux & Cie (chiens, chats, perroquets)\r\n- Au Fil des Saisons (météo et jardinage)\r\n- Bon Voyage (vacances à la mer, montagne ou en Asie)\r\n- Quartier Libre (hobbies et passions)\r\n- La Vie en Appartement (colocation et magie)','/img/games/hero_69e1128e0ba90.webp','/img/games/title_69e1128e0ba8e.png',0,'12'),
(4,'Les Sims',29.99,'pc','Sorti en février 2000, Les Sims a révolutionné le jeu vidéo en proposant de gérer le quotidien de personnages virtuels dans une banlieue résidentielle. Le joueur doit subvenir à leurs besoins primaires (faim, hygiène, sommeil) tout en gérant leur carrière, leurs relations sociales et l\'aménagement de leur maison. Le jeu est célèbre pour sa vue isométrique, son humour absurde, sa musique jazz/bossa nova iconique et le Simlish, la langue fictive des Sims.\r\n\r\nLe jeu a connu un succès phénoménal grâce à ses 7 disques additionnels (DLC) qui ont enrichi l\'expérience au fil des années :\r\n- Ça vous change la vie (nouveaux objets loufoques)\r\n- House Party (pour organiser des fêtes)\r\n- Et plus si affinités (les rendez-vous galants en centre-ville)\r\n- En vacances (destinations hivernales ou tropicales)\r\n- Entre chats et chiens (l\'introduction des animaux et des jardins)\r\n- Superstar (pour devenir une célébrité à Studio Town)\r\n- Abracadabra (l\'arrivée de la magie et des duels de sorciers)','/img/games/hero_69e112bf07b1f.webp','/img/games/title_69e112bf07b1d.png',0,'7'),
(5,'Les Sims - Mobile',0.00,'smartphone','Sorti mondialement en 2018, Les Sims Mobile se rapproche davantage de l\'expérience visuelle et de la personnalisation des Sims 4 que son prédécesseur FreePlay. Le jeu met l\'accent sur la progression sociale et les carrières.\r\n\r\nLe gameplay repose sur la gestion de l\'énergie de vos Sims pour accomplir des événements (travail, loisirs, relations). L\'une des fonctionnalités phares est le système d\'Héritage : lorsque vos Sims prennent leur retraite, ils laissent derrière eux des \"Reliques\" qui débloquent de nouveaux traits de caractère et des carrières pour les générations futures. Le jeu propose également un aspect multijoueur important, permettant d\'organiser ou de participer à des fêtes avec les Sims d\'autres joueurs réels pour gagner des récompenses.','/img/games/hero_69e112f1bf776.jpg','/img/games/title_69e112f1bf774.webp',0,'12'),
(6,'Les Sims - Freeplay',0.00,'smartphone','Développé par Firemonkeys et édité par Electronic Arts, Les Sims FreePlay propose une expérience complète de simulation de vie adaptée aux supports mobiles. Contrairement aux versions PC, le jeu se déroule en temps réel : si une action prend 8 heures pour votre Sim, elle prendra 8 heures réelles.\r\n\r\nLe joueur est invité à construire et gérer une ville entière (Simville) pouvant accueillir jusqu\'à 34 Sims. Vous pouvez personnaliser leur apparence, construire des maisons de rêve sur plusieurs étages, cultiver des jardins, et suivre vos Sims de la naissance (bébé) jusqu\'à la vieillesse (sénior). Le jeu est régulièrement mis à jour avec des événements saisonniers et des quêtes spéciales pour débloquer du mobilier et des vêtements exclusifs.','/img/games/hero_69e11317801e3.png','/img/games/title_69e11317801e1.png',0,'12'),
(7,'Les Sims 3 (Nintendo Wii)',10.99,'console','Sorti en 2010, Les Sims 3 sur Wii propose une ville exclusive appelée Vista Beach. Ce qui frappe d\'abord, c\'est son style graphique plus \"cartoon\" et stylisé que sur les autres plateformes. Le jeu utilise pleinement la Wiimote : vous pointez l\'écran pour sélectionner des objets ou diriger votre Sim.\r\n\r\nL\'une des grandes exclusivités de cette version est l\'ajout du mode multijoueur \"Vie de quartier\" où jusqu\'à 4 joueurs peuvent s\'affronter ou coopérer dans des mini-jeux pour améliorer (ou gâcher) la vie des habitants. Le jeu introduit également des \"Pouvoirs de Karma\" que l\'on déclenche en secouant la manette, permettant de provoquer des événements soudains comme un tremblement de terre ou une pluie d\'argent. Enfin, la progression est rythmée par des quêtes de vie spécifiques à chaque quartier, donnant un aspect un peu plus dirigé que la version PC.','/img/games/hero_69e1134a74333.webp','/img/games/title_69e1134a74330.webp',0,'12'),
(8,'Les Sims (PS2)',15.99,'console','Sorti en 2003, ce titre n\'est pas un simple portage de la version PC originale, mais une réinvention totale. Pour la première fois dans l\'histoire de la licence, les Sims et les environnements sont modélisés entièrement en 3D.\r\n\r\nLe jeu se distingue par son mode scénarisé unique, où le joueur doit remplir des objectifs précis pour gravir les échelons sociaux, déménager de la maison de sa mère vers des lieux de plus en plus luxueux et finalement \"réussir sa vie\". Il propose également le mode \"Studio de création\" pour personnaliser l\'apparence des Sims avec une précision inédite pour l\'époque, ainsi qu\'un mode multijoueur local en écran scindé, une fonctionnalité absente des versions PC.','/img/games/hero_69e1137df357a.jpg','/img/games/title_69e1137df3579.webp',0,'7'),
(9,'Les Sims 2 (PS2)',18.50,'console','Sorti en 2005, cet opus transpose l\'univers des Sims 2 sur console tout en proposant une expérience radicalement différente de la version PC. La grande révolution est le contrôle direct : pour la première fois, vous pouvez diriger votre Sim à la troisième personne avec le stick analogique, comme dans un jeu d\'aventure, au lieu de simplement cliquer sur des objets.\r\n\r\nLe jeu introduit également un système de Cuisine créative où vous mélangez des ingrédients (viande, légumes, fruits de mer) pour créer des plats uniques qui octroient des bonus temporaires. Le mode histoire vous fait progresser à travers différents quartiers thématiques (Le Paquebot, l\'Académie de Danse, etc.) tout en gérant les nouvelles barres d\'Envies et de Craintes héritées de la version PC. Le mode multijoueur en écran scindé est toujours présent, permettant à deux joueurs de coopérer dans la même maison.','/img/games/hero_69e113b6735b7.webp','/img/games/title_69e113b6735b6.webp',0,'12'),
(10,'Les Sims - Permis de sortir (PS2)',13.99,'console','Sorti fin 2003, ce titre est le deuxième opus de la franchise sur console. Il reprend le moteur 3D du premier jeu PS2 mais abandonne la structure \"maison de maman\" pour un monde beaucoup plus vaste. Le joueur incarne un Sim qui doit quitter le nid familial pour accomplir des objectifs dans différents lieux de la ville (le Labo de Shiny Things, le Club Rubb, ou encore la Maison de l\'Artiste).\r\n\r\nLa grande nouveauté est la possibilité de sortir de chez soi avec son propre scooter ou sa voiture pour visiter d\'autres propriétés et y débloquer des objets ou des interactions sociales. Le jeu est célèbre pour ses personnages hauts en couleur, comme Dudley ou Mimi Landgrabb, et son mode multijoueur en écran scindé qui permet à deux joueurs de progresser ensemble dans le mode histoire.','/img/games/hero_69e113de90360.webp','/img/games/title_69e113de9035e.webp',0,'7'),
(11,'Les Sims 2 - Mes petits compagnons (Nintendo DS)',5.50,'console','Sorti en 2006, ce titre est une simulation de clinique vétérinaire et de centre de soins. Contrairement à la version PC, vous ne gérez pas une famille, mais un établissement spécialisé dans le bien-être animal à Barkersville.\r\n\r\nLe gameplay utilise énormément le stylet de la DS : vous devez examiner les animaux (chiens, chats, mais aussi hamsters, oiseaux et lapins), les brosser, les soigner avec des instruments médicaux et même les laver dans une mini-épreuve de bain. Le but est de diagnostiquer les problèmes de vos patients à quatre pattes et de gagner suffisamment de réputation pour agrandir votre clinique. C\'est un jeu très accessible, axé sur la responsabilité et l\'affection envers les animaux, avec une ambiance beaucoup plus enfantine et apaisante que les autres opus DS.','/img/games/hero_69e1141223644.webp','/img/games/title_69e1141223642.webp',0,'3'),
(12,'Les Sims 2 (Nintendo DS)',9.99,'console','Sorti en 2005, ce jeu est une aventure narrative unique qui n\'a absolument rien à voir avec la simulation de vie classique sur PC. Le joueur arrive à Zarbville (Strangetown) et se retrouve propulsé à la tête d\'un hôtel de luxe en plein désert.\r\n\r\nLe gameplay consiste à gérer l\'hôtel en construisant de nouvelles chambres (comme la chambre \"Bunker\" ou la chambre \"Viking\") et en satisfaisant les demandes saugrenues des clients. Le jeu utilise les fonctionnalités de la console : le stylet pour peindre des tableaux ou créer des morceaux de musique, et le micro pour enregistrer des sons. Mais attention : le jeu tourne en temps réel (basé sur l\'horloge de la console) et des événements étranges surviennent la nuit, comme des invasions d\'extraterrestres ou l\'apparition de l\'antagoniste récurrent, Optimum Alfred.','/img/games/hero_69e1143ce3c91.webp','/img/games/title_69e1143ce3c8e.webp',0,'12'),
(13,'Les Sims - Animaux & Cie (PS2)',12.30,'console','Sorti en 2006, ce titre reprend le moteur de jeu des Sims 2 sur console mais se concentre sur l\'intégration des animaux de compagnie dans le foyer. Le joueur peut créer son chien ou son chat de A à Z (race, pelage, personnalité) et doit l\'éduquer pour qu\'il ne détruise pas les meubles.\r\n\r\nContrairement à la version PC, le jeu propose un lieu central inédit : le Town Center (Centre-ville). C\'est ici que votre Sim peut emmener ses animaux se dégourdir les pattes, acheter des accessoires originaux ou rencontrer d\'autres propriétaires. Le jeu conserve le système de contrôle direct au stick analogique apprécié sur PS2 et permet même aux animaux de travailler dans des carrières spécifiques (Sécurité, Spectacle ou Services) pour rapporter des Simflouzes à la maison.','/img/games/hero_69e11466cec36.jpg','/img/games/title_69e11466cec35.webp',0,'12'),
(14,'Les Sims 2 - Naufragés (PS2)',20.50,'console','Sorti en 2007, ce titre emmène vos Sims loin de la civilisation. Après un naufrage lors d\'une tempête, votre Sim s\'échoue sur une île déserte tropicale. L\'objectif n\'est plus de payer des factures, mais de survivre.\r\n\r\nVous devez explorer plusieurs îles pour récolter des ressources (bois, bambou, lianes) afin de construire votre propre abri, fabriquer vos vêtements et confectionner vos outils. Le jeu propose un système de chasse et de cueillette, et vous devrez même vous lier d\'amitié avec des singes pour qu\'ils vous aident dans vos tâches. Le but ultime est de découvrir les mystères de l\'archipel, de retrouver les autres membres de l\'équipage et, si vous le souhaitez, de trouver un moyen de quitter l\'île pour rentrer chez vous. C\'est l\'un des rares jeux Sims avec une véritable sensation d\'aventure et de progression géographique.','/img/games/hero_69e1149076ee6.webp','/img/games/title_69e1149076ee5.webp',0,'7'),
(15,'Les Sims 2 (PSP)',8.90,'console','Sorti en 2006, cet opus est unique en son genre. Votre Sim tombe en panne de voiture en plein désert et se retrouve coincé à Zarbville (Strangetown). Le jeu délaisse la simulation pure pour se concentrer sur une histoire scénarisée découpée en chapitres.\r\n\r\nVous devez explorer des lieux étranges (une base militaire secrète, un manoir hanté, un culte mystérieux), discuter avec des personnages excentriques et résoudre des mystères paranormaux. Le gameplay introduit des mini-jeux pour gagner de l\'argent et un système de \"Secrets\" : vous devez discuter avec les habitants pour découvrir leurs dossiers compromettants et avancer dans l\'intrigue. C’est un jeu beaucoup plus sombre et humoristique que les versions habituelles, avec une bande-son mémorable.','/img/games/hero_69e114c18cdea.webp','/img/games/title_69e114c18cde8.webp',0,'12'),
(16,'The Urbz - Les Sims in the City (PS2)',25.90,'console','Sorti en 2004, The Urbz délaisse le concept de construire une famille pour se concentrer sur la réputation sociale (le \"Rep\"). Le joueur incarne un \"Urbz\" qui doit conquérir les 9 quartiers thématiques de la ville (comme Skyline Beach, Central Station ou The Foundry). Chaque quartier possède son propre style vestimentaire, son langage social et son chef de bande qu\'il faudra impressionner.\r\n\r\nLe gameplay est rythmé par des jobs sous forme de mini-jeux (barman, tatoueur, mécanicien) pour gagner des \"Simflouzes\" et débloquer de nouveaux vêtements ou appartements. Le jeu est particulièrement célèbre pour sa bande-son et sa collaboration avec le groupe The Black Eyed Peas, qui ont été numérisés dans le jeu et dont les chansons ont été réenregistrées en Simlish spécialement pour l\'occasion. C\'est l\'épisode le plus \"adulte\" et branché de l\'ère PS2.','/img/games/hero_69e114eb6b7db.png','/img/games/title_69e114eb6b7d8.png',0,'12');
/*!40000 ALTER TABLE `game` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `game_media`
--

DROP TABLE IF EXISTS `game_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `game_media` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `file_path` varchar(500) NOT NULL,
  `id_game` bigint(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_game` (`id_game`),
  CONSTRAINT `game_media_ibfk_1` FOREIGN KEY (`id_game`) REFERENCES `game` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `game_media`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `game_media` WRITE;
/*!40000 ALTER TABLE `game_media` DISABLE KEYS */;
INSERT INTO `game_media` VALUES
(1,'/img/games/media_69e1120a3fb08.webp',1),
(2,'/img/games/media_69e1120a4044f.webp',1),
(3,'/img/games/media_69e1120a40599.webp',1),
(4,'/img/games/media_69e1120a4098a.webp',1),
(5,'/img/games/media_69e1120a40aec.webp',1),
(6,'/img/games/media_69e1120a40c7d.png',1),
(7,'/img/games/media_69e1125de554e.webp',2),
(8,'/img/games/media_69e1125de5705.webp',2),
(9,'/img/games/media_69e1125de5905.webp',2),
(10,'/img/games/media_69e1125de60ea.jpg',2),
(11,'/img/games/media_69e1125de62bb.webp',2),
(12,'/img/games/media_69e1125de649f.jpg',2),
(13,'/img/games/media_69e1128e0c89b.webp',3),
(14,'/img/games/media_69e1128e0ce49.webp',3),
(15,'/img/games/media_69e1128e0d03a.webp',3),
(16,'/img/games/media_69e1128e0d204.webp',3),
(17,'/img/games/media_69e1128e0d693.webp',3),
(18,'/img/games/media_69e1128e0d793.webp',3),
(19,'/img/games/media_69e112bf08709.webp',4),
(20,'/img/games/media_69e112bf08e42.webp',4),
(21,'/img/games/media_69e112bf08fda.jpg',4),
(22,'/img/games/media_69e112bf0911f.webp',4),
(23,'/img/games/media_69e112bf093fc.png',4),
(24,'/img/games/media_69e112f1bfc65.webp',5),
(25,'/img/games/media_69e112f1bfe93.webp',5),
(26,'/img/games/media_69e112f1c0077.webp',5),
(27,'/img/games/media_69e112f1c0268.webp',5),
(28,'/img/games/media_69e112f1c1a8e.webp',5),
(29,'/img/games/media_69e112f1c1c89.webp',5),
(30,'/img/games/media_69e1131781bb2.webp',6),
(31,'/img/games/media_69e1131781e03.webp',6),
(32,'/img/games/media_69e1131781ff1.webp',6),
(33,'/img/games/media_69e11317828a5.webp',6),
(34,'/img/games/media_69e1131782a29.webp',6),
(35,'/img/games/media_69e1134a74805.jpg',7),
(36,'/img/games/media_69e1134a75224.png',7),
(37,'/img/games/media_69e1134a7545f.webp',7),
(38,'/img/games/media_69e1134a75a0e.webp',7),
(39,'/img/games/media_69e1134a75b3d.webp',7),
(40,'/img/games/media_69e1137df4091.webp',8),
(41,'/img/games/media_69e1137df415c.webp',8),
(42,'/img/games/media_69e1137df422f.webp',8),
(43,'/img/games/media_69e1137e0009f.webp',8),
(44,'/img/games/media_69e1137e003e6.webp',8),
(45,'/img/games/media_69e113b6739b1.jpg',9),
(46,'/img/games/media_69e113b6743fc.jpg',9),
(47,'/img/games/media_69e113b67451e.jpg',9),
(48,'/img/games/media_69e113b67461b.jpg',9),
(49,'/img/games/media_69e113b674743.jpg',9),
(50,'/img/games/media_69e113b674e6e.jpg',9),
(51,'/img/games/media_69e113de9075e.webp',10),
(52,'/img/games/media_69e113de908c1.jpg',10),
(53,'/img/games/media_69e113de909f0.jpg',10),
(54,'/img/games/media_69e1141223910.jpg',11),
(55,'/img/games/media_69e114122408d.jpg',11),
(56,'/img/games/media_69e114122418f.jpg',11),
(57,'/img/games/media_69e1141224538.jpg',11),
(58,'/img/games/media_69e1141224642.jpg',11),
(59,'/img/games/media_69e1143d0663c.png',12),
(60,'/img/games/media_69e1143d069b0.jpg',12),
(61,'/img/games/media_69e1143d06c33.jpg',12),
(62,'/img/games/media_69e1143d06eb0.webp',12),
(63,'/img/games/media_69e1143d0714c.webp',12),
(64,'/img/games/media_69e1143d073ed.webp',12),
(65,'/img/games/media_69e11466cef79.jpg',13),
(66,'/img/games/media_69e11466cf06d.jpg',13),
(67,'/img/games/media_69e11466cf1bb.jpg',13),
(68,'/img/games/media_69e11466cf2ba.jpg',13),
(69,'/img/games/media_69e11466cf3ba.jpg',13),
(70,'/img/games/media_69e114907836d.jpg',14),
(71,'/img/games/media_69e1149078583.webp',14),
(72,'/img/games/media_69e1149078682.webp',14),
(73,'/img/games/media_69e11490787bb.webp',14),
(74,'/img/games/media_69e1149079161.webp',14),
(75,'/img/games/media_69e11490792f6.webp',14),
(76,'/img/games/media_69e114c18dc6a.jpg',15),
(77,'/img/games/media_69e114c18dd7c.jpg',15),
(78,'/img/games/media_69e114c18de99.jpg',15),
(79,'/img/games/media_69e114c18df83.jpg',15),
(80,'/img/games/media_69e114c18e1b6.jpg',15),
(81,'/img/games/media_69e114c18e2d1.jpg',15),
(82,'/img/games/media_69e114eb6c798.webp',16),
(83,'/img/games/media_69e114eb6c922.jpg',16),
(84,'/img/games/media_69e114eb6d1ad.jpg',16),
(85,'/img/games/media_69e114eb6d29f.jpg',16),
(86,'/img/games/media_69e114eb6d364.jpg',16);
/*!40000 ALTER TABLE `game_media` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `game_pegi_descriptor`
--

DROP TABLE IF EXISTS `game_pegi_descriptor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `game_pegi_descriptor` (
  `id_game` bigint(20) NOT NULL,
  `id_descriptor` bigint(20) NOT NULL,
  PRIMARY KEY (`id_game`,`id_descriptor`),
  KEY `id_descriptor` (`id_descriptor`),
  CONSTRAINT `game_pegi_descriptor_ibfk_1` FOREIGN KEY (`id_game`) REFERENCES `game` (`id`) ON DELETE CASCADE,
  CONSTRAINT `game_pegi_descriptor_ibfk_2` FOREIGN KEY (`id_descriptor`) REFERENCES `pegi_descriptor` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `game_pegi_descriptor`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `game_pegi_descriptor` WRITE;
/*!40000 ALTER TABLE `game_pegi_descriptor` DISABLE KEYS */;
INSERT INTO `game_pegi_descriptor` VALUES
(1,1),
(2,1),
(3,1),
(4,1),
(5,1),
(6,1),
(7,1),
(8,1),
(9,1),
(10,1),
(12,1),
(14,1),
(15,1),
(16,1),
(1,2),
(2,2),
(3,2),
(4,2),
(7,2),
(8,2),
(9,2),
(10,2),
(12,2),
(13,2),
(14,2),
(15,2),
(16,2),
(10,3),
(1,5),
(2,5),
(12,5),
(15,5),
(1,6),
(5,6),
(6,6),
(16,6);
/*!40000 ALTER TABLE `game_pegi_descriptor` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pegi_descriptor`
--

DROP TABLE IF EXISTS `pegi_descriptor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pegi_descriptor` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `label` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `label` (`label`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pegi_descriptor`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pegi_descriptor` WRITE;
/*!40000 ALTER TABLE `pegi_descriptor` DISABLE KEYS */;
INSERT INTO `pegi_descriptor` VALUES
(4,'Drogue'),
(6,'Jeu de hasard'),
(3,'Langage grossier'),
(5,'Peur'),
(1,'Sexe'),
(2,'Violence');
/*!40000 ALTER TABLE `pegi_descriptor` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `profile_pic`
--

DROP TABLE IF EXISTS `profile_pic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `profile_pic` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `picture_path` varchar(500) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `picture_path` (`picture_path`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profile_pic`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `profile_pic` WRITE;
/*!40000 ALTER TABLE `profile_pic` DISABLE KEYS */;
INSERT INTO `profile_pic` VALUES
(4,'/img/profilePics/cyan_plumbob.png'),
(1,'/img/profilePics/green_plumbob.png'),
(2,'/img/profilePics/orange_plumbob.png'),
(3,'/img/profilePics/red_plumbob.png');
/*!40000 ALTER TABLE `profile_pic` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `user_account`
--

DROP TABLE IF EXISTS `user_account`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_account` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_role` enum('user','admin') NOT NULL DEFAULT 'user',
  `username` varchar(30) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `date_joined` datetime NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  `id_profile_pic` bigint(20) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `id_profile_pic` (`id_profile_pic`),
  CONSTRAINT `user_account_ibfk_1` FOREIGN KEY (`id_profile_pic`) REFERENCES `profile_pic` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_account`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `user_account` WRITE;
/*!40000 ALTER TABLE `user_account` DISABLE KEYS */;
INSERT INTO `user_account` VALUES
(1,'admin','admin','admin@thesimden.com','$2y$10$uyQrhLpgKDs0c3R6uaTK1Od50/kPNphDYT1wsGrJ.PeW3oDteOCRS','2026-04-16 16:38:53','2026-04-16 18:42:26',1);
/*!40000 ALTER TABLE `user_account` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `user_achievement`
--

DROP TABLE IF EXISTS `user_achievement`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_achievement` (
  `id_user` bigint(20) NOT NULL,
  `id_achievement` bigint(20) NOT NULL,
  `unlocked_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`,`id_achievement`),
  KEY `id_achievement` (`id_achievement`),
  CONSTRAINT `user_achievement_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_account` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_achievement_ibfk_2` FOREIGN KEY (`id_achievement`) REFERENCES `achievement` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_achievement`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `user_achievement` WRITE;
/*!40000 ALTER TABLE `user_achievement` DISABLE KEYS */;
INSERT INTO `user_achievement` VALUES
(1,9,'2026-04-16 16:59:25'),
(1,12,'2026-04-16 18:44:58');
/*!40000 ALTER TABLE `user_achievement` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `user_favorite`
--

DROP TABLE IF EXISTS `user_favorite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_favorite` (
  `id_user` bigint(20) NOT NULL,
  `id_game` bigint(20) NOT NULL,
  `playtime_hours` int(11) NOT NULL DEFAULT 0,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`,`id_game`),
  KEY `id_game` (`id_game`),
  CONSTRAINT `user_favorite_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_account` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_favorite_ibfk_2` FOREIGN KEY (`id_game`) REFERENCES `game` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_favorite`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `user_favorite` WRITE;
/*!40000 ALTER TABLE `user_favorite` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_favorite` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-04-16 17:11:25
