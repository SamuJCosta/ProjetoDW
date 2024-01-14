-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 14-Jan-2024 às 23:39
-- Versão do servidor: 8.2.0
-- versão do PHP: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `movie`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `aluguer`
--

DROP TABLE IF EXISTS `aluguer`;
CREATE TABLE IF NOT EXISTS `aluguer` (
  `idaluguer` int NOT NULL AUTO_INCREMENT,
  `idfilmes` int NOT NULL,
  `idusario` int NOT NULL,
  PRIMARY KEY (`idaluguer`,`idfilmes`,`idusario`),
  KEY `fk_aluguer_filmes1_idx` (`idfilmes`),
  KEY `fk_aluguer_usuario1_idx` (`idusario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `atores`
--

DROP TABLE IF EXISTS `atores`;
CREATE TABLE IF NOT EXISTS `atores` (
  `idatores` int NOT NULL,
  `nome` varchar(45) DEFAULT NULL,
  `foto` varchar(256) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `idfilme` int NOT NULL,
  `link` varchar(256) NOT NULL,
  PRIMARY KEY (`idatores`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `atores`
--

INSERT INTO `atores` (`idatores`, `nome`, `foto`, `idfilme`, `link`) VALUES
(1, 'Denzel Washington', '../images/Filme/image-1.png', 1, 'https://www.imdb.com/name/nm0000243/?ref_=nv_sr_srsg_0_tt_1_nm_7_q_denzel'),
(2, 'Dakota Fanning', '../images/Filme/image-2.png', 1, 'https://www.imdb.com/name/nm0266824/?ref_=nv_sr_srsg_0_tt_5_nm_3_q_dakota%2520fanning'),
(3, 'Sonia Ben Ammar', '../images/Filme/image-3.png', 1, 'https://www.imdb.com/name/nm5344800/?ref_=nv_sr_srsg_0_tt_1_nm_7_q_sonia%2520ben%2520amm'),
(4, 'Gaia Scodellaro', '../images/Filme/image-4.png', 1, 'https://www.imdb.com/name/nm5344800/?ref_=nv_sr_srsg_0_tt_1_nm_7_q_sonia%2520ben%2520amm'),
(5, 'Fionn Whitehead', '../images/Filme/FionnWhitehead.jpg', 4, 'https://www.imdb.com/name/nm0000288/'),
(6, 'Tom Glynn-Carney', '../images/Filme/TomGlynn.png', 4, 'https://www.imdb.com/name/nm4271336/'),
(7, 'Jack Lowden', '../images/Filme/JackLowden.jpg', 4, 'https://www.imdb.com/name/nm6077951/'),
(8, 'Harry Styles', '../images/Filme/HarryStyles.jpg', 4, 'https://www.imdb.com/name/nm4089170/'),
(9, 'Jack Johnson', '../images/Filme/jack.png', 3, 'https://www.imdb.com/name/nm2159926/'),
(10, 'Shameik Moore', '../images/Filme/shameik.png', 3, 'https://www.imdb.com/name/nm4271336/'),
(11, 'Hailee Steinfield', '../images/Filme/hailee.png', 3, 'https://www.imdb.com/name/nm2794962/'),
(12, 'Nicolas Cage', '../images/Filme/nicolas.png', 3, 'https://www.imdb.com/name/nm0000115/'),
(13, 'Michael Caine', '../images/Filme/MichaelCaine.jpg', 2, 'https://www.imdb.com/name/nm4271336/'),
(14, 'Christian Bale', '../images/Filme/ChristianBale.jpg', 2, 'https://www.imdb.com/name/nm0000288/'),
(15, 'Liam Neeson', '../images/Filme/LiamNeeson.jpg', 2, 'https://www.imdb.com/name/nm0000553/'),
(16, 'Katie Holmes', '../images/Filme/KatieHolmes.jpg', 2, 'https://www.imdb.com/name/nm0005017/');

-- --------------------------------------------------------

--
-- Estrutura da tabela `atores_has_filmes`
--

DROP TABLE IF EXISTS `atores_has_filmes`;
CREATE TABLE IF NOT EXISTS `atores_has_filmes` (
  `atores_idatores` int NOT NULL,
  `filmes_idfilmes` int NOT NULL,
  PRIMARY KEY (`atores_idatores`,`filmes_idfilmes`),
  KEY `fk_atores_has_filmes_filmes1_idx` (`filmes_idfilmes`),
  KEY `fk_atores_has_filmes_atores_idx` (`atores_idatores`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `carrinho`
--

DROP TABLE IF EXISTS `carrinho`;
CREATE TABLE IF NOT EXISTS `carrinho` (
  `idcarrinho` int NOT NULL,
  `idusuario` int NOT NULL,
  `idfilmes` int NOT NULL,
  PRIMARY KEY (`idcarrinho`,`idusuario`,`idfilmes`),
  KEY `fk_carrinho_compra1_idx` (`idusuario`,`idfilmes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `carrinho`
--

INSERT INTO `carrinho` (`idcarrinho`, `idusuario`, `idfilmes`) VALUES
(0, 1, 1),
(0, 1, 4);

-- --------------------------------------------------------

--
-- Estrutura da tabela `compra`
--

DROP TABLE IF EXISTS `compra`;
CREATE TABLE IF NOT EXISTS `compra` (
  `idcompra` int NOT NULL AUTO_INCREMENT,
  `idusuario` int NOT NULL,
  `idfilmes` int NOT NULL,
  PRIMARY KEY (`idcompra`,`idusuario`,`idfilmes`),
  KEY `fk_compra_usuario1_idx` (`idusuario`),
  KEY `fk_compra_filmes1_idx` (`idfilmes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `filmes`
--

DROP TABLE IF EXISTS `filmes`;
CREATE TABLE IF NOT EXISTS `filmes` (
  `idfilmes` int NOT NULL,
  `nome` varchar(45) DEFAULT NULL,
  `descricao` varchar(1024) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `duracao` varchar(45) DEFAULT NULL,
  `rating` varchar(45) DEFAULT NULL,
  `pais` varchar(45) DEFAULT NULL,
  `diretor` varchar(45) DEFAULT NULL,
  `trailer` varchar(200) DEFAULT NULL,
  `tipo` varchar(256) NOT NULL,
  `rating2` varchar(256) NOT NULL,
  `img` varchar(45) NOT NULL,
  `class` varchar(45) NOT NULL,
  `ano` int NOT NULL,
  `atores` varchar(1024) NOT NULL,
  PRIMARY KEY (`idfilmes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `filmes`
--

INSERT INTO `filmes` (`idfilmes`, `nome`, `descricao`, `duracao`, `rating`, `pais`, `diretor`, `trailer`, `tipo`, `rating2`, `img`, `class`, `ano`, `atores`) VALUES
(1, 'The Equalizer 3', 'Robert McCall sente-se em casa no sul da Itália, mas descobre que os seus amigos estão sob controle dos\n          chefes do crime locais. À medida que os acontecimentos se tornam mortais, McCall sabe o que tem de\n          fazer: tornar-se o protetor dos seus amigos, enfrentando a máfia.', '1h43min', '78.0 / 100', 'USA, 2023', 'Antoine Fuqua', 'https://www.youtube.com/watch?v=19ikl8vy4zs&t=2s', 'Ação,Thriller, Crime, Drama', '76%', '../images/Filme/logomovie1.png', 'equalizer', 2023, 'Denzel Washington, Dakota Fanning, Eugenio Mastrandrea, David Denman, Gaia Scodellaro, Remo Girone,             Andrea Scarduzio, Andrea Dodero, Daniele Perrone, Sonia Ammar, Manuela Tasciotti, Zakaria Hamza, Dea             Lanzaro, Adolfo Margiotta'),
(2, 'Batman Begins', 'O jovem Bruce Wayne viaja para o Oriente e recebe treinamento em artes marciais do mestre Henri Ducard, um membro da misteriosa Liga das Sombras. Quando Ducard revela que a verdadeira proposta da Liga é a destruição completa de Gotham City, Wayne retorna à sua cidade natal com o intuito de livrá-la de criminosos e assassinos. Bruce assume a persona de Batman, o Cavaleiro das Trevas, e conta com a ajuda do mordomo Alfred e do expert Lucius Fox.', '2h20min', '2.0 / 100', 'USA, 2005', 'Christopher Nolan', 'https://www.youtube.com/watch?v=neY2xVmOfUM', 'Ação, Aventura', '70%', '../images/Filme/logomovie2.png', 'batman', 2005, 'Christian Bale, Michael Caine, Liam Neeson, Katie Holmes, Morgan Freeman, Gary Oldman, Cillian Murphy, Tom Wilkinson, Rutger Hauer, Ken Watanabe'),
(3, 'Spider-Man : Into The Spider Verse', 'O adolescente Miles Morales torna-se o Homem-Aranha do seu universo e junta-se a cinco indivíduos com poderes de aranha de outras dimensões para impedir uma ameaça para todas as realidades.', '1h57min', '84.0 / 100', 'USA, 2018', 'Bob Persichetti, Peter Ramsey, Rodney Rothman', 'https://www.youtube.com/watch?v=g4Hbz2jLxvQ&ab_channel=SonyPicturesEntertainment', 'Animação, Ação, Aventura', '87%', '../images/Filme/logomovie3.png', 'spiderman', 2018, 'Shameik Moore, Jack Johnson, Hailee Steinfield, Mahershala Ali, Bryan Tyree Henry, Lily Tomlin, Luna Lauren Velez, John Mulaney, Kimiko Glenn, Nicolas Cage, Liev Schreiber, Chris Pine'),
(4, 'Dunkirk', 'Em Dunkirk, na Operação Dínamo, mais conhecida como a Evacuação de Dunquerque, soldados aliados da Bélgica, do Império Britânico e da França são rodeados pelo exército alemão e devem ser resgatados durante uma feroz batalha no início da Segunda Guerra Mundial. A história acompanha três momentos distintos: uma hora de confronto no céu, onde o piloto Farrier (Tom Hardy) precisa destruir um avião inimigo, um dia inteiro em alto mar, onde o civil britânico Dawson se encontra.', '1h46min', '78.0 / 100', 'USA, 2017', 'Christopher Nolan', 'https://www.youtube.com/watch?v=F-eMt3SrfFU', 'Ação, Drama, Historia', '94%', '../images/Filme/logomovie4.png', 'dunkirk', 2017, 'Fionn Whitehead, Tom Glynn-Carney, Jack Lowden, Harry Styles, Aneurin Barnard, James D\'Arcy, Barry Keoghan, Kenneth Branagh, Cillian Murphy, Mark Rylance');

-- --------------------------------------------------------

--
-- Estrutura da tabela `genero`
--

DROP TABLE IF EXISTS `genero`;
CREATE TABLE IF NOT EXISTS `genero` (
  `idgenero` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idgenero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `genero_has_filmes`
--

DROP TABLE IF EXISTS `genero_has_filmes`;
CREATE TABLE IF NOT EXISTS `genero_has_filmes` (
  `genero_idgenero` int NOT NULL,
  `filmes_idfilmes` int NOT NULL,
  PRIMARY KEY (`genero_idgenero`,`filmes_idfilmes`),
  KEY `fk_genero_has_filmes_filmes1_idx` (`filmes_idfilmes`),
  KEY `fk_genero_has_filmes_genero1_idx` (`genero_idgenero`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `migration`
--

DROP TABLE IF EXISTS `migration`;
CREATE TABLE IF NOT EXISTS `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `migration`
--

INSERT INTO `migration` (`version`, `apply_time`) VALUES
('m000000_000000_base', 1701710619),
('m150214_044831_init_user', 1701710677);

-- --------------------------------------------------------

--
-- Estrutura da tabela `profile`
--

DROP TABLE IF EXISTS `profile`;
CREATE TABLE IF NOT EXISTS `profile` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `timezone` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profile_user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Extraindo dados da tabela `profile`
--

INSERT INTO `profile` (`id`, `user_id`, `created_at`, `updated_at`, `full_name`, `timezone`) VALUES
(1, 1, '2023-12-04 17:24:37', NULL, 'the one', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `role`
--

DROP TABLE IF EXISTS `role`;
CREATE TABLE IF NOT EXISTS `role` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `can_admin` smallint NOT NULL DEFAULT '0',
  `can_usuario` smallint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Extraindo dados da tabela `role`
--

INSERT INTO `role` (`id`, `name`, `created_at`, `updated_at`, `can_admin`, `can_usuario`) VALUES
(1, 'Admin', '2023-12-04 17:24:37', NULL, 1, 0),
(2, 'User', '2023-12-04 17:24:37', NULL, 0, 0),
(3, 'Usuario', NULL, NULL, 0, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `status` smallint NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `auth_key` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `access_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `logged_in_ip` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `logged_in_at` timestamp NULL DEFAULT NULL,
  `created_ip` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `banned_at` timestamp NULL DEFAULT NULL,
  `banned_reason` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_email` (`email`),
  UNIQUE KEY `user_username` (`username`),
  KEY `user_role_id` (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Extraindo dados da tabela `user`
--

INSERT INTO `user` (`id`, `role_id`, `status`, `email`, `username`, `password`, `auth_key`, `access_token`, `logged_in_ip`, `logged_in_at`, `created_ip`, `created_at`, `updated_at`, `banned_at`, `banned_reason`) VALUES
(1, 1, 1, 'neo@neo.com', 'neo', '123', '8Fc-0GitpVlCfDS-qdrb8FZDNol8JjCV', 'lsqS--ZHb-PsqoGy9d5q_zAJ2InuaF2_', NULL, NULL, NULL, '2023-12-04 17:24:37', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `user_auth`
--

DROP TABLE IF EXISTS `user_auth`;
CREATE TABLE IF NOT EXISTS `user_auth` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `provider` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `provider_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `provider_attributes` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_auth_provider_id` (`provider_id`),
  KEY `user_auth_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `user_token`
--

DROP TABLE IF EXISTS `user_token`;
CREATE TABLE IF NOT EXISTS `user_token` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `type` smallint NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `data` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_token_token` (`token`),
  KEY `user_token_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `idusuario` int NOT NULL AUTO_INCREMENT,
  `primeironome` varchar(45) NOT NULL,
  `ultimonome` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `palavrapasse` varchar(45) NOT NULL,
  `verificarpalavrapasse` varchar(45) NOT NULL,
  `role` varchar(45) NOT NULL,
  PRIMARY KEY (`idusuario`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `usuario`
--

INSERT INTO `usuario` (`idusuario`, `primeironome`, `ultimonome`, `email`, `palavrapasse`, `verificarpalavrapasse`, `role`) VALUES
(49, 'Samuel', 'Samuel', 'a56575@gmail.com', '1234', '', ''),
(50, 'Samuel', 'Samuel', 'a56575@gmail.com', '1234', '', ''),
(51, 'Samuel', 'Samuel', 'a56575@gmail.com', '1234', '', ''),
(52, 'Samuel', 'Samuel', 'a56575@gmail.com', '1234', '', ''),
(53, 'Samuel', 'Samuel', 'a56575@gmail.com', '1234', '', ''),
(54, 'Samuel', 'Samuel', 'a56575@gmail.com', '1234', '', ''),
(55, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(56, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(57, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(58, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(59, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(60, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(61, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(62, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(63, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(64, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(65, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(66, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(67, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(68, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(69, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(70, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(71, 'ssadsa', 'ssadsa', 'sasadasa@gmail.com', '123', '', ''),
(72, 'dsada', 'dsada', 'dsada@gmail.com', '123', '', '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuario_has_videosexclusivos`
--

DROP TABLE IF EXISTS `usuario_has_videosexclusivos`;
CREATE TABLE IF NOT EXISTS `usuario_has_videosexclusivos` (
  `usuario_idusuario` int NOT NULL,
  `videosexclusivos_idvideosexclusivos` int NOT NULL,
  PRIMARY KEY (`usuario_idusuario`,`videosexclusivos_idvideosexclusivos`),
  KEY `fk_usuario_has_videosexclusivos_videosexclusivos1_idx` (`videosexclusivos_idvideosexclusivos`),
  KEY `fk_usuario_has_videosexclusivos_usuario1_idx` (`usuario_idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `videosexclusivos`
--

DROP TABLE IF EXISTS `videosexclusivos`;
CREATE TABLE IF NOT EXISTS `videosexclusivos` (
  `idvideosexclusivos` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(45) DEFAULT NULL,
  `video` varchar(200) DEFAULT NULL,
  `descricao` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`idvideosexclusivos`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `aluguer`
--
ALTER TABLE `aluguer`
  ADD CONSTRAINT `fk_aluguer_filmes1` FOREIGN KEY (`idfilmes`) REFERENCES `filmes` (`idfilmes`),
  ADD CONSTRAINT `fk_aluguer_usuario1` FOREIGN KEY (`idusario`) REFERENCES `usuario` (`idusuario`);

--
-- Limitadores para a tabela `atores_has_filmes`
--
ALTER TABLE `atores_has_filmes`
  ADD CONSTRAINT `fk_atores_has_filmes_atores` FOREIGN KEY (`atores_idatores`) REFERENCES `atores` (`idatores`),
  ADD CONSTRAINT `fk_atores_has_filmes_filmes1` FOREIGN KEY (`filmes_idfilmes`) REFERENCES `filmes` (`idfilmes`);

--
-- Limitadores para a tabela `genero_has_filmes`
--
ALTER TABLE `genero_has_filmes`
  ADD CONSTRAINT `fk_genero_has_filmes_filmes1` FOREIGN KEY (`filmes_idfilmes`) REFERENCES `filmes` (`idfilmes`),
  ADD CONSTRAINT `fk_genero_has_filmes_genero1` FOREIGN KEY (`genero_idgenero`) REFERENCES `genero` (`idgenero`);

--
-- Limitadores para a tabela `profile`
--
ALTER TABLE `profile`
  ADD CONSTRAINT `profile_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Limitadores para a tabela `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_role_id` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`);

--
-- Limitadores para a tabela `user_auth`
--
ALTER TABLE `user_auth`
  ADD CONSTRAINT `user_auth_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Limitadores para a tabela `user_token`
--
ALTER TABLE `user_token`
  ADD CONSTRAINT `user_token_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Limitadores para a tabela `usuario_has_videosexclusivos`
--
ALTER TABLE `usuario_has_videosexclusivos`
  ADD CONSTRAINT `fk_usuario_has_videosexclusivos_usuario1` FOREIGN KEY (`usuario_idusuario`) REFERENCES `usuario` (`idusuario`),
  ADD CONSTRAINT `fk_usuario_has_videosexclusivos_videosexclusivos1` FOREIGN KEY (`videosexclusivos_idvideosexclusivos`) REFERENCES `videosexclusivos` (`idvideosexclusivos`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
