-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16-Set-2023 às 06:16
-- Versão do servidor: 10.4.17-MariaDB
-- versão do PHP: 8.0.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `devnext_site`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `config`
--

CREATE TABLE `config` (
  `id` int(2) NOT NULL,
  `titulo` varchar(40) NOT NULL,
  `logotipo` varchar(150) NOT NULL,
  `download_mega` varchar(100) NOT NULL,
  `download_media` varchar(100) NOT NULL,
  `download_direto` varchar(150) NOT NULL,
  `download_4shared` varchar(300) NOT NULL,
  `versao_cliente` int(10) NOT NULL,
  `manutencao_age` varchar(20) NOT NULL,
  `email_suporte` varchar(70) NOT NULL,
  `diretorio_contas` varchar(150) NOT NULL,
  `diretorio_shop` varchar(150) NOT NULL,
  `site` int(1) NOT NULL,
  `cadastro` int(1) NOT NULL,
  `vps_conexao` varchar(300) NOT NULL,
  `site_exp` varchar(25) NOT NULL,
  `site_drop` varchar(20) NOT NULL,
  `site_classes` varchar(20) NOT NULL,
  `link_youtube` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `config`
--

INSERT INTO `config` (`id`, `titulo`, `logotipo`, `download_mega`, `download_media`, `download_direto`, `download_4shared`, `versao_cliente`, `manutencao_age`, `email_suporte`, `diretorio_contas`, `diretorio_shop`, `site`, `cadastro`, `vps_conexao`, `site_exp`, `site_drop`, `site_classes`, `link_youtube`) VALUES
(1, 'WYD ARCH', '#', 'https://mega.nz/file/6AkBlZAJ#ZkdiOlhHvQC-HUH9CVnqgsASchWUCR9pICkge9k3oUQ', '#', '#', 'https://www.4shared.com/file/eGLJ-Oijku/WYD-ARCH-PT2.html?', 8, '25/05/2023 22:15', 'wydmen@gmail.com', 'C:\\Users\\Administrador\\Desktop\\Release\\DBSrv\\run\\account', 'C:\\Users\\Administrador\\Desktop\\Release\\Common\\ImportDonate', 1, 0, 'http://26.33.128.59/', 'MEDIO / HARD', '200x', 'SUBCELESTIAL', 'xvPtbwEwWw4');

-- --------------------------------------------------------

--
-- Estrutura da tabela `contador_downloads`
--

CREATE TABLE `contador_downloads` (
  `id` int(100) NOT NULL,
  `ip` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `contador_visitas`
--

CREATE TABLE `contador_visitas` (
  `id` int(10) NOT NULL,
  `ip` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `drop_list`
--

CREATE TABLE `drop_list` (
  `id` int(11) NOT NULL,
  `id_item` int(10) NOT NULL,
  `nome_item` varchar(3000) NOT NULL,
  `nome_mob` varchar(40) NOT NULL,
  `localizacao` varchar(40) NOT NULL,
  `dificuldade` varchar(30) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `drop_list`
--

INSERT INTO `drop_list` (`id`, `id_item`, `nome_item`, `nome_mob`, `localizacao`, `dificuldade`, `status`) VALUES
(2, 0, 'Demolidor Celestial, Foice Platinada, Força Eterna, Mjolnir, Lança do Triunfo, Cajado de Âmbar, Mjolnir, Lança do Triunfo, \r\n<p>\r\nCajado de Âmbar, Mjolnir, Lança do Triunfo, Cajado de Âmbar, Mjolnir, Lança do Triunfo, Cajado de Âmbar, Botas Mortais, \r\n<p>\r\nBotas Templárias, Botas do Corvo, Botas Legionárias, Botas Mortais, Botas Templárias, Botas do Corvo, Botas Legionárias, Ankh da Glória, \r\n<p>\r\nCoral, Poeira de Lactolerium, Pedra de Adamantita,', 'Adamant Tauron', 'Sem Descrição', '', ''),
(3, 0, 'Cajado Caótico, Arco Guardião, Dianus, Fúria Divina, Arco Divino, Garra Draconiana, Fúria Divina, Arco Divino, \r\n<p>\r\nGarra Draconiana, Fúria Divina, Arco Divino, Garra Draconiana, Fúria Divina, Arco Divino, Garra Draconiana, Calça Mortal, \r\n<p>\r\nCalça Templária, Calça do Corvo, Calça Legionária, Calça Mortal, Calça Templária, Calça do Corvo, Calça Legionária, Diamante, \r\n<p>\r\nPoeira de Oriharucon, Poeira de Lactolerium,', 'Aeon Tauron', 'Sem Descrição', '', ''),
(4, 0, 'Túnica Conjuradora(N), Armadura Aeon(N), Peitoral da Natureza(N), Resto de Oriharucon,', 'AgmoArgos', 'Sem Descrição', '', ''),
(5, 0, 'Chapéu de Concha(N), Elmo Aeon(N), Chapéu da Natureza(N), Cristal V, ', 'AgmoCabuncle', 'Sem Descrição', '', ''),
(6, 0, 'Cota de Couro Batido(A), Saia Vampírica(A), Calça de Águia(A), Cristal IV, ', 'AgmoCrill', 'Sem Descrição', '', ''),
(7, 0, 'Amuleto de Ouro, Amuleto de Ouro, Amuleto de Ouro, Amuleto de Ouro, Resto de Lactolerium, ', 'AgmoCyclops', 'Sem Descrição', '', ''),
(8, 0, 'Pedra de Beril, Diamante, Resto de Oriharucon, Resto de Lactolerium, ', 'AgmoElf', 'Sem Descrição', '', ''),
(9, 0, 'Armadura Dourada(A), Túnica de Concha(A), Peitoral da Natureza(A), Resto de Oriharucon, \r\n', 'AgmoFroggy', 'Sem Descrição', '', ''),
(10, 0, 'Elmo Dourado(A), Chapéu Conjurador(A), Elmo Aeon(M), ', 'AgmoGhoul', 'Sem Descrição', '', ''),
(11, 0, 'Armadura Couro Duro(A), Robe de Seda(A), Pedaço do Círculo Divino, Peitoral de Ferro(A', 'AgmoGremlin', 'Sem Descrição', '', ''),
(12, 0, 'Manopla Anã(A), Luvas Conjuradoras(A), Luvas da Natureza(A), Resto de Oriharucon, ', 'AgmoHydra', 'Sem Descrição', '', ''),
(13, 0, 'Armadura Dourada(N), Chapéu Conjurador(A), Elmo Aeon(M), \r\n', 'AgmoSkelton', 'Sem Descrição', '', ''),
(14, 0, 'Botas Embutidas(A), Botas de Mytril(A), Botas Elementais(A), Botas de Teia(A), Escudo de Runas, Pedra do Sábio, Botas Embutidas(A), Botas de Mytril(A), ', 'AgmoTaron', 'Sem Descrição', '', ''),
(15, 0, 'Elmo de Malha(A), Chapéu Sombrio(A), Elmo de Águia(A), Cristal II, ', 'AgmoTroll', 'Sem Descrição', '', ''),
(16, 0, 'Pedra de Beril, Resto de Oriharucon, Resto de Lactolerium, Garnet,', 'AgmoTrollChief', 'Sem Descrição', '', ''),
(17, 0, 'Elmo Anão(Le), Chapéu Conjurador(Le), Elmo Aeon(Le), Chapéu da Natureza(Le), Elmo Anão(Le), Garra Draconiana, Cruz Sagrada, Calça Embutida(N), \r\n<p>\r\nCalça de Mytril(N), Calça Elemental(N), Calça de Teia(N), Elmo Embutido(A), Chapéu de Mytril(A), Elmo Elemental(A), Chapéu de Teia(A), Elmo Embutido(M), \r\n<p>\r\nChapéu de Mytril(M), Elmo Elemental(M), Chapéu de Teia(M), Garnet, Poeira de Oriharucon, Poeira de Lactolerium, ', 'AgmoWorm', 'Sem Descrição', '', ''),
(18, 0, 'Poeira de Oriharucon, Túnica Conjuradora(N), Armadura Aeon(N), Peitoral da Natureza(N), ', 'Agmo Argos', 'Sem Descrição', '', ''),
(19, 0, 'Pedra de Beril, Diamante, Poeira de Oriharucon, Poeira de Lactolerium, ', ' Agmo Elf', 'Sem Descrição', '', ''),
(20, 0, 'Armadura Dourada(A), Túnica de Concha(A), Resto de Oriharucon, Peitoral de Combate(A), ', 'Agmo Froggy', 'Sem Descrição', '', ''),
(21, 0, 'Elmo Dourado(A), Chapéu de Concha(A), Elmo de Osso(A), Safira, ', 'Mob: Agmo Ghoul', 'Sem Descrição', '', ''),
(22, 0, 'Manopla Anã(A), Luvas Conjuradoras(A), Poeira de Oriharucon, Luvas da Natureza(A), ', 'Agmo Hydra', 'Sem Descrição', '', ''),
(23, 0, 'Armadura Dourada(N), Chapéu de Concha(A), Elmo de Osso(A), Safira, \r\n', 'Skelton', 'Sem Descrição', '', ''),
(24, 0, 'Pedra de Beril, Garnet, Poeira de Oriharucon, Poeira de Lactol', 'Agmo TrollChief', 'Sem Descrição', '', ''),
(25, 0, 'Chamado Real, Selo do Comandante, Selo da Fúria, Selo da Intelectualidade,', 'AkeMerchant', 'Sem Descrição', '', ''),
(26, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Alma da Fênix, Barra de Prata(50Mi), Kenaz, Concentração, \r\n<p>\r\nForça Espectral, ', 'Amazona Negra', 'Sem Descrição', '', ''),
(27, 0, 'Armadura da Destruição, Armadura Rake, Armadura da Destruição, Armadura Rake, Armadura da Destruição, Armadura Rake, Armadura da Destruição, Armadura Rake, \r\n<p>\r\nHophlon, Escudo do Guardião, Moeda de Ouro 1, Poeira de Lactolerium, ', 'Amon Chief', 'Sem Descrição', '', ''),
(28, 0, 'Calça Flamejante, Calça Guardiã, Calça Flamejante, Calça Guardiã, Calça Flamejante, Calça Guardiã, Calça Flamejante, Calça Guardiã, \r\n<p>\r\nMoeda de Ouro 1, Poeira de Lactolerium, Ovo de Cavalo Equip B, Ovo de Cavalo Equip N, ', 'Amon Soldier', 'Sem Descrição', '', ''),
(29, 0, 'Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, \r\n<p>\r\nMoeda de Ouro 1, Poeira de Lactolerium, Ovo de Cavalo Equip B, Ovo de Cavalo Equip N, ', 'Amon Warrior', 'Sem Descrição', '', ''),
(30, 0, 'Elmo Aeon(M), Chapéu da Natureza(M), Botas Aeon(M), Luvas da Natureza(M), Botas da Natureza(M), Túnica Conjuradora(M), Luvas Conjuradoras(M), Armadura Dourada(M), \r\n<p>\r\nCalça Dourada(M), Botas Douradas(M), Amuleto de Prata, Amuleto de Ouro, Colheita do Jardineiro, Machado de Batalha, Braçadeira de Teia(N), Botas de Teia(N), \r\n<p>\r\nChapéu de Teia(N), Calça Dourada(M), Armadura Dourada(M), Calça de Aço(M), Armadura de Aço(M), Botas Elementais(N), Elmo Elemental(N), ', 'Anciao Ciclops', 'Sem Descrição', '', ''),
(31, 0, 'Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, \r\n<p>\r\nResto de Lactolerium, Pingente de Hecate, Pingente de Hecate, Pingente de Hecate, Pingente de Hecate, Lança Escorpião, Faca Quimerica, Cajado Silencioso, \r\n<p>\r\nArco da Confusão, Cimitarra, Kraika, Tomahawk, Rapier, Pingente de Gaia, Pingente de Gaia, Pingente de Gaia, \r\n<p>\r\nPingente de Gaia, Pingente de Gaia, Pingente de Gaia, Pingente de Gaia, Pingente de Gaia, Pingente de Titã, Pingente de Titã, Pingente de Titã, \r\n<p>\r\nPingente de Titã, Pingente de Titã, Pingente de Titã, Pingente de Titã, Pingente de Titã, Luvas de Águia(M), Botas de Águia(M), Chapéu Sombrio(A), \r\n<p>\r\nCalça de Águia(N), Luvas de Águia(A), Braçadeira de Metal(M), Calça de Metal(N), Botas de Metal(M), Cristal V, Poeira de Oriharucon, Poeira de Lactolerium, \r\n', 'AncientArgo', 'Sem Descrição', '', ''),
(32, 0, 'Varinha Falcon, Varinha Falcon, Varinha Falcon, Varinha Falcon, Varinha Falcon, Varinha Falcon, Tridente, Tridente, \r\n<p>\r\nResto de Lactolerium, Espada Larga, Espada Larga, Tridente, Tridente, Arco Veloz, Arco Veloz, Arco Veloz, \r\n<p>\r\nArco Veloz, Arco Veloz, Arco Veloz, Tridente, Tridente, Machado Duplo, Machado Duplo, Machado Duplo, \r\n<p>\r\nMachado Duplo, Machado Duplo, Machado Duplo, Tridente, Tridente, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Arco Longo, \r\n<p>\r\nMaça Pesada, Cajado Cortante, Garra de Ferro, Lança do Vento, Moeda de Ouro 1, Colheita do Jardineiro, Resto de Oriharucon, Poeira de Oriharucon, ', 'AncientCaban', 'Sem Descrição', '', ''),
(33, 0, 'Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Arco de Batalha, Arco de Batalha, \r\n<p>\r\nResto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Maça, Maça, Arco de Batalha, Arco de Batalha, Matadora de Dragão, \r\n<p>\r\nMatadora de Dragão, Matadora de Dragão, Matadora de Dragão, Matadora de Dragão, Matadora de Dragão, Arco de Batalha, Arco de Batalha, Rapier, \r\n<p>\r\nRapier, Rapier, Rapier, Rapier, Rapier, Arco de Batalha, Arco de Batalha, Bastão Serpente, \r\n<p>\r\nBastão Serpente, Bastão Serpente, Bastão Serpente, Bastão Serpente, Bastão Serpente, Bastão Serpente, Bastão Serpente, Maça, \r\n<p>\r\nMaça, Maça, Maça, Moeda de Ouro 1, Cristal V, ', 'AncientGrem', 'Sem Descrição', '', ''),
(34, 0, 'Elmo Embutido(M), Elmo Elemental(M), Armadura Embutida(M), Armadura Elemental(M), Calça Embutida(M), Calça Elemental(M), Manoplas Embutidas(M), Manoplas Elementais(M), \r\n<p>\r\nBotas Flamejantes, Botas Guardiãs, Botas Flamejantes, Botas Guardiãs, Botas Flamejantes, Botas Guardiãs, Botas Flamejantes, Botas Guardiãs, \r\n<p>\r\nMoeda de Ouro 1, Poeira de Lactolerium, Ressurreição, ', 'Ancient Ape', 'Sem Descrição', '', ''),
(35, 0, 'Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, Pingente de Hércules, \r\n<p>\r\nPingente de Hecate, Pingente de Hecate, Pingente de Hecate, Pingente de Hecate, Pingente de Gaia, Pingente de Gaia, Pingente de Gaia, Pingente de Gaia, \r\n<p>\r\nPingente de Gaia, Pingente de Gaia, Pingente de Gaia, Pingente de Gaia, Pingente de Titã, Pingente de Titã, Pingente de Titã, Pingente de Titã, \r\n<p>\r\nPingente de Titã, Pingente de Titã, Pingente de Titã, Pingente de Titã, Luvas de Águia(M), Botas de Águia(M), Chapéu Sombrio(A), Calça de Águia(N), \r\n<p>\r\nLuvas de Águia(A), Braçadeira de Metal(M), Calça de Metal(N), Botas de Metal(M), Kraika, Cimitarra, Arco da Confusão, Cajado Silencioso, \r\n<p>\r\nFaca Quimerica, Lança Escorpião, Tomahawk, Rapier, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Ancient Argo', 'Sem Descrição', '', ''),
(36, 0, 'Chapéu, Resto de Oriharucon, Resto de Lactolerium, Defesa contra Sagrado, Calça de Mytril(M), Calça de Teia(M), Luvas de Mytril(M), Braçadeira de Teia(M), \r\n<p>\r\nAnkh da Justiça, Brinco de Zeus, Coral, Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, Botas da Destruição, \r\n<p>\r\nBotas Rake, Botas da Destruição, Botas Rake, Classe E(P), Luna, Moeda de Ouro 1, Poeira de Lactolerium, Ressurreição, \r\n<p>\r\nManoplas Templárias, Ovo de Pegasus, Pergaminho Selado,', 'Ancient Ent', 'Sem Descrição', '', ''),
(37, 0, 'Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Pedaço do Círculo Divino, Poeira de Oriharucon, ', 'Ancient Grem', 'Sem Descrição', '', ''),
(38, 0, 'Martelo Dragão, Gram, Arco Hidra, Arco Mythril, Faca do Assassino, Cajado do Santo, Diamante, Longinius, \r\n<p>\r\nFaca Astaroth, Botas Anã(M), Armadura Anã(N), Elmo Anão(M), Manopla Anã(A), Diamante, Martelo Dragão, Poeira de Oriharucon, ', 'Anf Assassino', 'Sem Descrição', '', ''),
(39, 0, 'Elmo Aeon(M), Chapéu da Natureza(M), Botas Aeon(M), Luvas da Natureza(M), Botas da Natureza(M), Túnica Conjuradora(M), Colheita do Jardineiro, Cura do Batedor, \r\n<p>\r\nFaca Astaroth, Lança da Corrupção, Shamir, Aegis, Armadura Anã(N), Elmo Anão(M), Botas Douradas(M), Calça Dourada(N), \r\n<p>\r\nTúnica de Mytril(M), Safira, Poeira de Oriharucon, ', 'Anf Ninja', 'Sem Descrição', '', ''),
(40, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Caixa da Sabedoria, Moeda de Prata(5Mi), Poeira de Oriharucon, Poeira de Lactolerium, ', 'Aparicao', 'Quest Mortal', '', ''),
(41, 0, 'Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Oriharucon, Poeira de Lactolerium, Resto de Lactolerium, Resto de Oriharucon, \r\n<p>\r\nCalça Embutida(A), Calça Elemental(A), Calça de Mytril(A), Calça de Teia(A), Manoplas Embutidas(A), Manoplas Elementais(A), Luvas de Mytril(A), Braçadeira de Teia(A), \r\n<p>\r\nCruz Sagrada, Moeda de Ouro 1, Resto de Lactolerium, Poeira de Lactolerium, Ovo de Andaluz N, ', 'Ape', 'Sem Descrição', '', ''),
(42, 0, 'Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, \r\n<p>\r\nElmo Embutido(A), Chapéu de Mytril(A), Peitoral de Teia(A), Elmo Elemental(A), Botas Embutidas(A), Botas de Mytril(A), Botas de Teia(A), Botas Elementais(A), \r\n<p>\r\nMjolnir, Moeda de Ouro 1, Poeira de Lactolerium, ', 'ApeBleg', 'Sem Descrição', '', ''),
(43, 0, 'Moeda de Ouro 1, Moeda de Ouro 1, Poeira de Oriharucon, Poeira de Lactolerium, Diamante, Esmeralda, Coral, Garnet, \r\n\r\nPesadelo (Bilhete), Moeda de Ouro 1, Âmago de Andaluz N, Âmago de Unisus, Âmago de Fenrir, Âmago de Unicórnio, Âmago de Andaluz B, Âmago de Fenrir das Sombras, \r\n\r\nÂmago de Pégasus, Emblema da Proteção, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, ', 'Ape', 'Sem Descrição', '', ''),
(44, 0, 'Botas Aeon(A), Botas Anã(A), Elmo Anão(A), Calça Anã(A), Elmo Aeon(A), Botas Conjuradoras(A), Chapéu Conjurador(A), Calça Conjuradora(A), \r\n\r\nEmblema do Guarda, Emblema do Guarda, Emblema do Guarda, Emblema do Guarda, Emblema do Guarda, Emblema do Guarda, Manoplas Aeon(A), Luvas da Natureza(A), \r\n\r\nLuvas Conjuradoras(A), Manopla Anã(A), Poeira de Lactolerium, Ovo de Cavalo Fantasm B, Ovo de Cavalo Fantasm N, ', 'Aqua Golem', 'Sem Descrição', '', ''),
(45, 0, 'Chapéu de Teia(M), Peitoral de Teia(M), Calça de Teia(M), Braçadeira de Teia(M), Botas de Teia(M), Peitoral de Teia(M), Calça de Teia(M), Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Classe D, Classe D, Classe D, Classe D, Classe D, Classe D, Classe D, \r\n\r\nClasse D, Arco Divino, Garra Draconiana, Classe D, Classe D, Ovo de Cavalo Equip N, Gema da Siren, Resto de Oriharucon, \r\n\r\nClasse D, Remédio da Coragem, Moeda de Ouro 1, Resto de Oriharucon, Ultra Poção de Cura, Resto de Oriharucon, Resto de Lactolerium, Pedaço do Círc Div Comp, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, \r\n\r\n', 'AranhaAmald', 'Sem Descrição', '', ''),
(46, 0, 'Resto de Lactolerium, Kit de Mana (5 XG.), Resto de Lactolerium, Resto de Lactolerium, Elmo Aeon(Le), Armadura Aeon(Le), Calça Aeon(Le), Manoplas Aeon(Le), \r\n\r\nBotas Aeon(Le), Elmo Anão(Le), Armadura Anã(Le), Calça Anã(Le), Manopla Anã(Le), Botas Anã(Le), Poeira de Lactolerium, Luna, \r\n\r\nMoeda de Ouro 1, Pedra do Sábio, Pedra de Tectita, ', 'Aranha Dourada', 'Sem Descrição', '', ''),
(47, 0, 'Armadura Dourada(Le), Túnica de Concha(Le), Armadura de Ossso(Le), Peitoral de Combate(Le), Armadura Dourada(Le), Túnica de Concha(Le), Armadura de Ossso(Le), Peitoral de Combate(Le), \r\n\r\nArmadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), Armadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), \r\n\r\nArmadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), Armadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), \r\n\r\nArmadura Embutida(A), Túnica de Mytril(A), Armadura Elemental(A), Peitoral de Teia(A), Gema da Siren, Poeira de Oriharucon, Poeira de Lactolerium, \r\n', 'Aranha Inferno', 'Sem Descrição', '', ''),
(48, 0, 'Resto de Oriharucon, Kit de Mana (5 XG.), Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nChapéu Conjurador(Le), Túnica Conjuradora(Le), Calça Conjuradora(Le), Luvas Conjuradoras(Le), Botas Conjuradoras(Le), Chapéu da Natureza(Le), Peitoral da Natureza(Le), Calça da Natureza(Le), \r\n\r\nLuvas da Natureza(Le), Botas da Natureza(Le), Poeira de Lactolerium, Arco Élfico, Moeda de Ouro 1, Poeira de Oriharucon, ', 'Aranha Rubra', 'Sem Descrição', '', ''),
(49, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Pedra da Luz, \r\n\r\nPedra da Luz, Pedra da Luz, Classe E(P), Classe E(P), Classe D(P), Resto de Lactolerium, Ovo de Andaluz N, Ovo de Andaluz B, \r\n\r\nPedaço do Círc Div Comp, Âmago de Fenrir, Âmago de Andaluz N, Âmago de Andaluz B, \r\n', 'Aranha Venenosa', 'Sem Descrição', '', ''),
(50, 0, 'Cura do Batedor, Cura do Batedor, Colheita do Jardineiro, Colheita do Jardineiro, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Lâmina Dupla, Grande Machado, \r\n\r\nColheita do Jardineiro, Moeda de Ouro 1, Moeda de Ouro 1, Colheita do Jardineiro, Colheita do Jardineiro, Moeda de Ouro 1, Resto de Lactolerium, Pedaço do Círc Div Comp, \r\n\r\nCura do Batedor, Cristal IV, Resto de Oriharucon, ', 'ArcherCyclop', 'Sem Descrição', '', ''),
(51, 0, 'Emblema do Guarda, Mana do Batedor, Resto de Oriharucon, Mana do Batedor, ', 'ArcherCyclops', '', '', ''),
(52, 0, 'Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Cura do Batedor, Colheita do Jardineiro, Colheita do Jardineiro, Grande Machado, Lâmina Dupla, \r\n\r\nLâmina Dupla, Grande Machado, Garra da Escuridão, Tridente, Colheita do Jardineiro, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Colheita do Jardineiro, Colheita do Jardineiro, Moeda de Ouro 1, Resto de Lactolerium, Pedaço do Círc Div Comp, Cura do Batedor, Cristal V, \r\n\r\nResto de Oriharucon, ', 'ArcherCyclop', 'Sem Descrição', '', ''),
(53, 0, 'Vela do Coveiro, Vela do Coveiro, Colheita do Jardineiro, Vela do Coveiro, Cajado Cortante, Broquel de Guerra, Machado de Arremesso, Lança Curva, \r\n\r\nVela do Coveiro, Lança Curva, Machado de Arremesso, Broquel de Guerra, Cajado Cortante, Garra de Ferro, Lança do Vento, Vela do Coveiro, \r\n\r\nLança Curva, Machado de Arremesso, Broquel de Guerra, Cajado Cortante, Garra de Ferro, Lança do Vento, Lança Curva, Machado de Arremesso, \r\n\r\nBroquel de Guerra, Cajado Cortante, Garra de Ferro, Lança do Vento, Moeda de Ouro 1, Vela do Coveiro, Cristal IV, Resto de Oriharucon, ', 'ArcherOrc', 'Sem Descrição', '', ''),
(54, 0, 'Botas Douradas(Le), Botas de Concha(Le), Botas de Osso(Le), Botas de Combate(Le), Botas Douradas(Le), Botas de Concha(Le), Botas de Osso(Le), Botas de Combate(Le), \r\n\r\nBotas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), Botas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), \r\n\r\nBotas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), Botas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), \r\n\r\nBotas Embutidas(A), Botas de Mytril(A), Botas Elementais(A), Botas de Teia(A), Defesa contra Sagrado, Defesa contra Relâmpago, Poeira de Oriharucon, Poeira de Lactolerium, ', 'ArcherTaron', 'Sem Descrição', '', ''),
(55, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nÂmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Andaluz N, Âmago de Andaluz B, Ovo de Unicornio, Pedra de Adamantita, Pergaminho Selado, Ovo de Andaluz B, \r\n\r\nOvo de Andaluz N, ', 'Archer Elf', 'Sem Descrição', '', ''),
(56, 0, 'Tiwaz, Mannaz, Laguz, Dagaz, Ing, Othel', 'ArchLich', 'Sem Descrição', '', ''),
(57, 0, 'Botas de Aço(M), Elmo de Concha(M), Botas de Concha(M), Elmo de Osso(M), Manoplas de Aço(M), Túnica de Concha(M), Brinco de Zeus, Lâmina Dupla, \r\n\r\nGrande Machado, Martelo Psíquico, Martelo Dragão, Aegis, Manopla Anã(A), Botas Anã(A), Calça Anã(M), Armadura Anã(M), \r\n\r\nBotas de Teia(M), Peitoral de Teia(N), Chapéu de Teia(M), Manoplas Embutidas(M), Calça Embutida(N), Botas de Mytril(M), Túnica de Mytril(N), Chapéu de Mytril(M), \r\n\r\nBotas Elementais(M), Armadura Elemental(N), Elmo Elemental(M), ', 'Arc Orc Trooper', 'Sem Descrição', '', ''),
(58, 0, 'Resto de Lactolerium, Escudo da Torre, Lança da Corrupção, Resto de Oriharucon, Lâmina Espiritual, Arco Hidra, Escudo da Torre, Mana do Batedor, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Mana do Batedor, Mana do Batedor, Elmo Embutido(M), Chapéu de Mytril(M), \r\n\r\nChapéu de Teia(M), Elmo Elemental(M), Moeda de Ouro 1, Poeira de Lactolerium, Emblema do Guarda, Resto de Oriharucon, Resto de Lactolerium, Poeira de Oriharucon, ', 'Argos', 'Sub Mundo', '', ''),
(59, 0, 'Emblema do Guarda, Emblema do Guarda, Mana do Batedor, Mana do Batedor, Botas Aeon(M), Botas Aeon(M), Botas Aeon(M), Botas de Teia(N), \r\n\r\nLonginius, Faca Astaroth, Cajado do Santo, Lança Invisível, Lança da Corrupção, Espada em Cruz, Arco Veloz, Mana do Batedor, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Mana do Batedor, \r\n\r\nBotas Aeon(M), Mana do Batedor, Moeda de Ouro 1, Poeira de Lactolerium, Emblema do Guarda, Cristal III, Resto de Oriharucon, Poeira de Oriharucon, ', 'ArgosWanderer', '', '', ''),
(60, 0, 'Gram, Arco Hidra, Arco Mythril, Calça de Osso(M), Botas de Osso(M), Elmo Anão(M), Calça Anã(M), Manoplas Anãs(M), \r\n\r\nEmblema do Guarda, Cura do Batedor, Emblema do Guarda, Botas Anãs(M), Pedra de Tectita, Lança Invisível, Lança da Corrupção, Espada em Cruz, \r\n\r\nArco Veloz, Elmo Dourado(N), Manoplas Douradas(M), Manoplas de Aço(N), Botas de Aço(N), Gungnir, Gram, Lança Relâmpago, \r\n\r\nResto de Lactolerium, Âmago de Cav Fantasm N, Âmago de Cav Fantasm B, Resto de Oriharucon, ', 'Argos Errante', 'Sem Descrição', '', ''),
(61, 0, 'Elmo Legionário, Elmo Legionário, Armadura Legionária, Armadura Legionária, Calça Legionária, Calça Legionária, Manoplas Legionárias, Manoplas Legionárias, \r\n\r\nBotas Legionárias, Botas Legionárias, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nArco Guardião, Arco Guardião, Arco Guardião, Arco Guardião, Âmago de Andaluz B, Âmago de Andaluz B, Pergaminho Selado, Pedra da Luz, \r\n\r\nPedra da Luz, Classe E, Classe E, Classe E, Classe E, ', 'Arqueira Elite', 'Sem Descrição', '', ''),
(62, 0, 'Chapéu da Natureza(A), Chapéu da Natureza(A), Chapéu da Natureza(M), Calça da Natureza(A), Calça da Natureza(A), Calça da Natureza(M), Peitoral da Natureza(M), Peitoral da Natureza(A), \r\n\r\nBotas da Natureza(A), Botas da Natureza(A), Resto de Lactolerium, Safira, Resto de Oriharucon, Resto de Oriharucon, Safira, Poeira de Oriharucon, \r\n\r\nArco Élfico, Arco Élfico, Arco Élfico, Arco Élfico, Pedra de Adamantita, Esmeralda, ', 'Arqueira Pen', 'Sem Descrição', '', ''),
(63, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nÂmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Andaluz N, Âmago de Andaluz B, Ovo de Unicornio, Pedra de Adamantita, Pergaminho Selado, Ovo de Andaluz B, \r\n\r\nOvo de Andaluz N,', 'Arqueiro Elfo', 'Sem Descrição', '', ''),
(64, 0, 'Botas Douradas(Le), Botas de Concha(Le), Botas de Osso(Le), Botas de Combate(Le), Botas Douradas(Le), Botas de Concha(Le), Botas de Osso(Le), Botas de Combate(Le), \r\n\r\nBotas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), Botas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), \r\n\r\nBotas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), Botas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), \r\n\r\nBotas Embutidas(A), Botas de Mytril(A), Botas Elementais(A), Botas de Teia(A), Defesa contra Sagrado, Defesa contra Relâmpago, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Arqueiro Tauron', 'Sem Descrição', '', ''),
(65, 0, 'Lança Invisível, Lança da Corrupção, Espada em Cruz, Arco Veloz, Manoplas de Aço(N), Botas de Aço(N), Elmo de Aço(N), Manoplas de Aço(M), \r\n\r\nPergaminho Retorno, Kit de Cura (5 XG.), Resto de Oriharucon, \r\n\r\nLonginius, Faca Astaroth, Cajado do Santo, Lança Invisível, Lança da Corrupção, Espada em Cruz, Arco Veloz, Manoplas de Aço(N), ', 'Arqueiro Zakum', '', '', ''),
(66, 0, 'Safira, Elmo Aeon(M), Chapéu da Natureza(M), Botas Aeon(M), Luvas da Natureza(M), Botas da Natureza(M), Túnica Conjuradora(M), Luvas Conjuradoras(M), \r\n\r\nArmadura Dourada(M), Colheita do Jardineiro, Colheita do Jardineiro, Vela do Coveiro, Arco Hidra, Cura do Batedor, Cura do Batedor, Vela do Coveiro, \r\n\r\nCalça Dourada(M), Pedra de Tectita, Pedra de Beril, Espada em Cruz, Escudo de Bronze, Manoplas Douradas(N), Botas Douradas(N), Elmo Dourado(N), \r\n\r\nBotas de Combate(A), Peitoral de Combate(M), Elmo de Combate(A), Manoplas de Malha(N), Bastão Serpente, Cajado Silencioso, Botas Douradas(M), Diamante, \r\n\r\nArmadura de Osso(M), Elmo de Osso(A), Poeira de Oriharucon, Poeira de Lactolerium, ', 'Arq Caveira', 'Sem Descrição', '', ''),
(67, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nResto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nFrango Assado, ', 'Arq Ciclope', '', '', ''),
(68, 0, 'Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Fenrir, Âmago de Pantera Negra, \r\n\r\nOvo de Andaluz N, Ovo de Andaluz B, Ovo de Cavalo Equip B, Ovo de Cavalo Equip N, Âmago de Unicórnio, Âmago de Pégasus, Âmago de Unisus, Alma do Unicórnio, \r\n\r\nPergaminho Selado, Raidho, Força Espectral, Concentração, Ovo de Pantera Negra, ', 'Arvak', 'Sem Descrição', '', ''),
(69, 0, 'Gram, Luna, Martelo Dragão, Martelo Psíquico, Gungnir, Cajado de Âmbar, Olho do Carbunkle, Arco Élfico, \r\n\r\nPresas de Behemoth, Lança Relâmpago, Poeira de Lactolerium, Ankh da Justiça, Âmago de Fenrir, Ovo de Fenrir, \r\n\r\nPoeira de Oriharucon, Muro de Espinhos, ', 'AssassinTaron', 'Sem Descrição', '', ''),
(70, 0, 'Alma do Unicórnio, Força Espectral, Poeira de Lactolerium, Poeira de Lactolerium, Alma do Unicórnio, Força Espectral, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium,', 'Balrog', 'Sem Descrição', '', ''),
(71, 0, 'Calça Dourada(Le), Calça de Concha(Le), Calça de Osso(Le), Calça De Combate(Le), Calça Dourada(Le), Calça de Concha(Le), Calça de Osso(Le), Calça De Combate(Le), \r\n\r\nCalça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), Calça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), \r\n\r\nCalça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), Calça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), \r\n\r\nCalça Embutida(A), Calça de Mytril(A), Calça Elemental(A), Calça de Teia(A), Defesa contra Gelo, Defesa contra Fogo, Âmago de Fenrir, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, ', 'BanditsTaron', 'Sem Descrição', '', ''),
(72, 0, 'Peitoral de Teia(M), Peitoral de Teia(M), Garra Draconiana, Âmago de Cav s/Sela N, Amuleto Místico, Garra Draconiana, Garra Draconiana, Garra Draconiana, \r\n\r\nAegis, Cristal II, Poeira de Oriharucon, ', 'BanditsTaron', 'Sem Descrição', '', ''),
(73, 0, '', '', '', '', ''),
(74, 0, 'Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Pergaminho Selado, Âmago de Andaluz B, Âmago de Unicórnio, \r\n\r\nÂmago de Fenrir, Pergaminho Selado, Ressurreição, Concentração, Pedra de Adamantita, Muro de Espinhos, Ressurreição, Concentração, \r\n\r\nPedra de Adamantita, Muro de Espinhos, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra de Adamantita, Âmago de Andaluz N, Âmago de Andaluz N, \r\n\r\nÂmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra da Fúria [4], Pedra da Fúria [4], Âmago de Tigre de Gelo, Alma do Unicórnio, Força Espectral, \r\n\r\nPedra da Fúria [4], Ovo de Tigre de Fogo, ', 'Barlog', 'Sem Descrição', '', ''),
(75, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nDiamante, Esmeralda, Coral, Garnet, Âmago de Fenrir, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Pantera Negra, \r\n\r\nArmadura Embutida(A), Armadura Elemental(A), Túnica de Mytril(A), Peitoral de Teia(A), Calça Embutida(A), Calça Elemental(A), Calça de Mytril(A), Calça de Teia(A), \r\n\r\nMartelo Sykik, Presas de Behemoth, Martelo Psíquico, Cruz Sagrada, Espada Vorpal, Lança do Triunfo, Martelo Assassino, Fúria Divina, \r\n\r\nArco Divino, Moeda de Ouro 1, , Poeira de Lactolerium, Pedra de Adamantita, Pista da Runas, Concentração, ', 'Batorero', 'Sem Descrição', '', ''),
(76, 0, 'Cristal V, Cristal VI, Cristal VII, Cristal V, Cristal VI, Cristal VII, Cristal V, Cristal VI, \r\n\r\nCristal I, Semente de Cristal, Cristal III, Semente de Cristal, Cristal IV, Cristal V, Cristal VI, Cristal VII, \r\n\r\nPergaminho Selado, Pergaminho Selado, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Andaluz N, Âmago de Andaluz B, Pedra da Luz, Pedra de Adamantita, \r\n\r\nConcentração, ', 'Batorero Inf', 'Sem Descrição', '', ''),
(77, 0, 'Elmo Elemental(M), Elmo Elemental(A), Armadura Elemental(M), Armadura Elemental(A), Calça Elemental(M), Calça Elemental(A), Poeira de Lactolerium, Botas Elementais(A), \r\n\r\nBotas Elementais(A), Botas Elementais(A), Botas Elementais(A), Botas Elementais(A), Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Lança do Triunfo, \r\n\r\nLança do Triunfo, Lança do Triunfo, Lança do Triunfo, Âmago de Fenrir, Âmago de Fenrir, Pedra de Adamantita, Pedra de Adamantita, Classe D, \r\n\r\nClasse D, Classe D, ', 'Beastmaster Pen', 'Sem Descrição', '', ''),
(78, 0, 'Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Poeira de Oriharucon, Poeira de Lactolerium,', 'Berlund', 'Sem Descrição', '', ''),
(79, 0, 'Diamante, Esmeralda, Coral, Garnet, Diamante, Esmeralda, Coral, Garnet, \r\n\r\nDiamante, Esmeralda, Coral, Garnet, Diamante, Esmeralda, Coral, Garnet, \r\n\r\nDiamante, Esmeralda, Coral, Garnet, Diamante, Esmeralda, Coral, Garnet, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, ', 'BerserkerElf', 'Sem Descrição', '', ''),
(80, 0, 'Elmo do Corvo, Armadura do Corvo, Calça do Corvo, Manoplas do Corvo, Botas do Corvo, Asa Draconiana, Arco Guardião, Dianus, \r\n\r\nFoice Platinada, Vingadora, Foice Platinada, Classe E, Elmo do Corvo, Armadura do Corvo, Calça do Corvo, Manoplas do Corvo, \r\n\r\nBotas do Corvo, Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, Botas Mortais, Asa Draconiana, Arco Guardião, \r\n\r\nDianus, Foice Platinada, Vingadora, Asa Draconiana, Arco Guardião, Dianus, Vingadora, Pergaminho Selado, \r\n\r\nConcentração, Âmago de Pégasus, Ovo de Pegasus, ', 'Berserker Ref', 'Sem Descrição', '', ''),
(81, 0, 'Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, Botas Mortais, Karikas, Força Eterna, Cajado Caótico, \r\n\r\nÉden, Demolidor Celestial, Karikas, Classe E(P), Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, \r\n\r\nBotas Mortais, Elmo do Corvo, Armadura do Corvo, Calça do Corvo, Manoplas do Corvo, Botas do Corvo, Karikas, Força Eterna, \r\n\r\nCajado Caótico, Éden, Demolidor Celestial, Demolidor Celestial, Força Eterna, Éden, Cajado Caótico, Moeda de Ouro 1, \r\n\r\nOvo de Andaluz N, Âmago de Pégasus, Ovo de Pegasus, ', 'Berserker Titan', 'Sem Descrição', '', ''),
(82, 0, 'Cura do Batedor, Colheita do Jardineiro, Garnet, Garnet, Cura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, \r\n\r\nVarinha Alada, Faca do Assassino, Cajado da Jóia Azul, Maça Gótica, Colheita do Jardineiro, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Colheita do Jardineiro, Colheita do Jardineiro, Moeda de Ouro 1, Emblema do Dragão, Resto de Lactolerium, Colheita do Jardineiro, Cristal V, \r\n\r\nCura do Batedor, Resto de Oriharucon, ', 'BolldyCyclops', 'Sem Descrição', '', ''),
(83, 0, 'Botas Elementais(N), Botas de Teia(N), Mana do Batedor, Mana do Batedor, Garnet, Garnet, Garnet, Cajado de Âmbar, \r\n\r\nGram, Arco Élfico, Luna, Martelo Psíquico, Martelo Dragão, Olho do Carbunkle, Lança Relâmpago, Cajado de Âmbar, \r\n\r\nMana do Batedor, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Mana do Batedor, Lança Relâmpago, Olho do Carbunkle, Martelo Dragão, \r\n\r\nMana do Batedor, Moeda de Ouro 1, Poeira de Oriharucon, Poeira de Lactolerium, Pedra de Dragão Lich, Garnet, Cristal IV, Resto de Oriharucon, \r\n\r\nResto de Lactolerium, ', 'BoneDragon', 'Sem Descrição', '', ''),
(84, 0, 'Braçadeira de Teia(M), Braçadeira de Teia(M), Arco Élfico, Âmago de Lobo, Amuleto de Prata, Arco Élfico, Arco Élfico, Arco Élfico, \r\n\r\nBraçadeira de Metal(Le), Braçadeira de Metal(Le), Cristal II, Poeira de Oriharucon, ', 'BowOrc', 'Sem Descrição', '', ''),
(85, 0, 'Olho do Carbunkle, Martelo Psíquico, Martelo Dragão, Olho do Carbunkle, Martelo Psíquico, Martelo Dragão, Lança Relâmpago, Arco Élfico, \r\n\r\nPresas de Behemoth, Lança Relâmpago, Presas de Behemoth, Arco Élfico, Gram, Gungnir, Gungnir, Luna, \r\n\r\nLuna, Gram, \r\n', 'BruHydra', 'Sem Descrição', '', ''),
(86, 0, 'Gram, Arco Hidra, Arco Mythril, Faca do Assassino, Cajado do Santo, Martelo Dragão, Chapéu Conjurador(A), Calça Conjuradora(A), \r\n\r\nTúnica Conjuradora(A), Armadura Aeon(M), Elmo Aeon(A), Botas Anã(A), Calça Anã(M), Armadura Anã(M), Chapéu Conjurador(A), Esmeralda, \r\n\r\nDiamante, Cajado de Âmbar, ', 'Bruxa Elfica', 'Sem Descrição', '', ''),
(87, 0, 'Elmo Templário, Elmo Templário, Túnica Templária, Túnica Templária, Calça Templária, Calça Templária, Manoplas Templárias, Manoplas Templárias, \r\n\r\nBotas Templárias, Botas Templárias, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nCajado Caótico, Cajado Caótico, Cajado Caótico, Cajado Caótico, Âmago de Andaluz B, Âmago de Andaluz B, Pergaminho Selado, Classe E, \r\n\r\nClasse E, Classe E, Classe E, Pedra da Luz, Pedra da Luz, ', 'Bruxa Elite', 'Sem Descrição', '', ''),
(88, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Alma da Fênix, Barra de Prata(50Mi), Ing, Força Espectral, \r\n\r\nConcentração, ', 'Bruxa Negra', 'Sem Descrição', '', ''),
(89, 0, 'Chapéu Conjurador(A), Chapéu Conjurador(A), Túnica Conjuradora(A), Túnica Conjuradora(A), Calça Conjuradora(A), Calça Conjuradora(A), Botas Conjuradoras(A), Botas Conjuradoras(A), \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Safira, Safira, \r\n\r\nOlho do Carbunkle, Olho do Carbunkle, Olho do Carbunkle, Olho do Carbunkle, Pedra de Adamantita, Garnet, ', 'Bruxa Pen', 'Sem Descrição', '', ''),
(90, 0, 'Cajado Silencioso, Martelo, Martelo, Calça de Malha(N), Cimitarra, Arco da Confusão, Dardo Místico, Martelo, \r\n\r\nCalça de Malha(N), Cajado Silencioso, Faca Quimerica, Calça Sombria(N), Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Colheita do Jardineiro, Colheita do Jardineiro, Pedra Necromântica, Olho de Azure, \r\n\r\nMoeda de Ouro 1, Cajado Silencioso, Escudo de Prata, Colheita do Jardineiro, Resto de Oriharucon, ', 'Cabuncle', 'Sem Descrição', '', ''),
(91, 0, 'Muro de Espinhos, Ressurreição, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Âmago de Andaluz N, \r\n\r\nÂmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, \r\n\r\nPergaminho Selado, Âmago de Tigre de Fogo, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Concentração, Pedra da Fúria [5], Emblema da Proteção, \r\n\r\nForça Espectral, ', 'CabuncleKing', 'Sem Descrição', '', ''),
(92, 0, 'Botas Embutidas(M), Botas Embutidas(M), Cajado da Jóia Azul, Âmago de Lobo, Amuleto de Prata, Cajado da Jóia Azul, Cajado da Jóia Azul, Cajado da Jóia Azul, \r\n\r\nBotas de Aço(Le), Botas de Aço(Le), Cristal II, Poeira de Oriharucon, ', 'CabuncleOrder', 'Sem Descrição', '', ''),
(93, 0, 'Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Cura do Batedor, Cura do Batedor, Cura do Batedor, Colheita do Jardineiro, \r\n\r\nCimitarra, Arco da Confusão, Dardo Místico, Martelo, Calça de Ferro(A), Cajado Silencioso, Faca Quimerica, Peitoral de Ferro(M), \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, \r\n\r\nColheita do Jardineiro, Colheita do Jardineiro, Pedra Necromântica, Olho de Azure, Moeda de Ouro 1, Escudo de Prata, Colheita do Jardineiro, Cura do Batedor, \r\n\r\nResto de Oriharucon, ', 'Cabuncle', 'Sem Descrição', '', ''),
(94, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Pedra de Adamantita, Pedra da Luz, Pergaminho Selado, \r\n\r\nPoeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Concentração, Âmago de Unicórnio, Âmago de Pégasus, ', 'Cap. Amon', 'Sem Descrição', '', ''),
(95, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nClasse E, Armadura da Destruição, Armadura Rake, Calça da Destruição, Calça Rake, Pedra da Luz, Pedra da Luz, Armadura da Destruição, \r\n\r\nArmadura Rake, Calça da Destruição, Calça Rake, Laguz, \r\n\r\n', 'Capitao Amon', 'Sem Descrição', '', ''),
(96, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, Âmago de Andaluz B, \r\n\r\nÂmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Muro de Espinhos, Pedra de Adamantita, ', 'Carbuncle Ouro', 'Sem Descrição', '', ''),
(97, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Pedra de Adamantita, Barra de Prata(10Mi)', 'Carb Noel', 'Sem Descrição', '', ''),
(98, 0, 'Emblema do Guarda, Emblema do Guarda, Martelo Dragão, Martelo Dragão, Martelo Dragão, Martelo Dragão, Emblema do Guarda, Martelo Dragão, \r\n\r\nMartelo Psíquico, Emblema do Guarda, Martelo Dragão, Martelo Psíquico, Cruz Sagrada, Emblema do Guarda, Emblema do Guarda, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Emblema do Guarda, Âmago de Leve N, Martelo Dragão, Emblema do Guarda, Moeda de Ouro 1, Martelo Dragão, \r\n\r\nMartelo Psíquico, Martelo Dragão, Resto de Oriharucon, Ovo de Cavalo Leve B, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Cav. Elfo Negro', 'Sem Descrição', '', ''),
(99, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nResto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Coração do Kaizen, Poeira de Oriharucon, Poeira de Lactolerium, \r\n', 'Cav. Kaizen', 'Quest Mortal', '', ''),
(100, 0, 'Manoplas Flamejantes, Manoplas Guardiãs, Manoplas da Destruição, Manoplas Rake, Armadura Rake, Armadura Flamejante, Túnica Guardiã, Armadura da Destruição, \r\n\r\nPedra do Lugefer, Martelo Assassino, Arco Divino, Lança do Triunfo, Poeira de Oriharucon, Poeira de Lactolerium, Martelo Assassino, Arco Divino, \r\n\r\nLança do Triunfo, Arco Divino, Lança do Triunfo, Calça de Mytril(A), Calça Embutida(A), Âmago de Andaluz N, Âmago de Andaluz B, Calça Embutida(A), \r\n\r\nCalça de Mytril(A), Calça de Teia(A), Elmo Embutido(A), Elmo Elemental(A), Chapéu de Mytril(A), Elmo Embutido(A), Calça de Teia(A), Garnet, \r\n\r\nMoeda de Ouro 1, Alma do Unicórnio, Garnet, ', 'Cav. Lugefer', 'Noatun (Deserto)', '', ''),
(101, 0, 'Chapéu de Mytril(N), Calça Embutida(N), Calça de Mytril(N), Manoplas Elementais(N), Peitoral de Teia(N), Martelo Psíquico, Martelo Dragão, Olho do Carbunkle, \r\n\r\nPresas de Behemoth, Gungnir, Elmo Embutido(M), Manoplas Embutidas(A), Calça Embutida(M), Botas Embutidas(A), Poeira de Lactolerium, ', 'Cav. Mortal', 'Sem Descrição', '', ''),
(102, 0, 'Chapéu de Mytril(N), Elmo Elemental(N), Chapéu de Teia(N), Manoplas Embutidas(N), Luvas de Mytril(N), Manoplas Elementais(N), Braçadeira de Teia(N), Coração do Kaizen, \r\n\r\nCoração do Kaizen, Botas Embutidas(N), Botas de Mytril(N), Botas Elementais(N), Botas de Teia(N), Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Armadura Embutida(N), Túnica de Mytril(N), Armadura Elemental(N), \r\n\r\nPeitoral de Teia(N), Calça Embutida(N), Calça de Mytril(N), Calça Elemental(N), Calça de Teia(N), Armadura Embutida(N), Túnica de Mytril(N), Armadura Elemental(N), \r\n\r\nPeitoral de Teia(N), Calça Embutida(N), Calça de Mytril(N), Calça Elemental(N), Calça de Teia(N), Moeda de Prata(5Mi), Moeda de Prata(5Mi), Moeda de Prata(5Mi), \r\n\r\nMoeda de Prata(5Mi), Moeda de Prata(5Mi), Moeda de Ouro 1, Poeira de Lactolerium, Moeda de Ouro 1, Resto de Oriharucon, Resto de Oriharucon, Poeira de Oriharucon, \r\n', 'Cav. Servo', 'Quest Mortal', '', ''),
(103, 0, 'Arco Élfico, Calça De Combate(M), Mana do Batedor, Mana do Batedor, Arco Élfico, Gram, Martelo Psíquico, Luna, \r\n\r\nMana do Batedor, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Mana do Batedor, Luna, Martelo Psíquico, \r\n\r\nGram, Arco Élfico, Luna, Martelo Psíquico, Mana do Batedor, Moeda de Ouro 1, Gram, Arco Élfico, \r\n\r\nResto de Lactolerium, Âmago de Cav Fantasm N, Cristal V, Resto de Lactolerium, Ovo de Cavalo Fantasm N, ', 'Cavaleiro Negro', 'Sem Descrição', '', ''),
(104, 0, 'Armadura de Malha(M), Chapéu Sombrio(M), Elmo de Águia(M), Luvas de Águia(M), Escudo da Torre, Vela do Coveiro, Vela do Coveiro, Colheita do Jardineiro, \r\n\r\nColheita do Jardineiro, Colheita do Jardineiro, Chakram, Varinha Falcon, Maça, Arco de Batalha, Garra Afiada, Bracelete de Hercules, \r\n\r\nBracelete de Athena, Bracelete de Titã, Bracelete de Gaia, Espada em Cruz, Botas de Couro Batido(A), Elmo de Couro Batido(A), Cota de Couro Batido(M), Botas Vampíricas(A), \r\n\r\nBotas de Águia(A), Armadura de Águia(M), Poeira de Oriharucon, Poeira de Lactolerium, ', 'Caveira', 'Sem Descrição', '', ''),
(105, 0, '\r\nCalça Anã(A), Calça Conjuradora(A), Calça Aeon(A), Calça da Natureza(A), Manopla Anã(A), Luvas Conjuradoras(A), Manoplas Aeon(A), Luvas da Natureza(A), \r\n\r\nChapéu de Mytril(M), Túnica de Mytril(M), Calça de Mytril(M), Luvas de Mytril(M), Botas de Mytril(M), Chapéu de Teia(M), Peitoral de Teia(M), Calça de Teia(M), \r\n\r\nElmo Embutido(M), Armadura Embutida(M), Calça Embutida(M), Manoplas Embutidas(M), Botas Embutidas(M), Braçadeira de Teia(M), Botas de Teia(M), Elmo Elemental(M), \r\n\r\nArmadura Elemental(M), Calça Elemental(M), Manoplas Elementais(M), Botas Elementais(M), Poeira de Oriharucon, Poeira de Lactolerium, ', 'ChaosOrc', 'Sem Descrição', '', ''),
(106, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Pergaminho Selado, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, \r\n\r\nÂmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra da Luz, Pedra de Adamantita, Concentração, ', 'Chefe Amon Inf', 'Sem Descrição', '', ''),
(107, 0, 'Armadura de Malha(M), Chapéu Sombrio(M), Elmo de Águia(M), Luvas de Águia(M), Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, \r\n\r\nColheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Espada em Cruz, Chakram, Varinha Falcon, \r\n\r\nBracelete de Titã, Bracelete de Gaia, Arco Veloz, Botas de Couro Batido(A), Elmo de Couro Batido(A), Cota de Couro Batido(M), Botas Vampíricas(A), Armadura de Águia(M), \r\n\r\nCalça de Águia(M), Colheita do Jardineiro, Colheita do Jardineiro, ', 'Chefe Ghoul', 'Sem Descrição', '', ''),
(108, 0, 'Elmo de Couro Duro(A), Armadura Couro Duro(A), Calça de Couro Duro(A), Saia de Seda(A), Elmo Lupino(A), Elmo de Ferro(A), Botas de Ferro(A), Dardo Místico, \r\n\r\nArco Longo, Cajado Cortante, Vela do Coveiro, Vela do Coveiro, Vela do Coveiro, Vela do Coveiro, ', 'Chefe Krill', 'Campo de Armia', '', ''),
(109, 0, 'Maça, Bastão Serpente, Garra Afiada, Matadora de Dragão, Bumerangue Cortante, Arco da Confusão, Cajado Silencioso, Faca Quimerica, \r\n\r\nLança Escorpião, Tomahawk, Martelo de Guerra, Kraika, Cimitarra, Arco da Confusão, Última Chave Orc Leste, ', 'Chefe Orc ', 'Sem Descrição', '', ''),
(110, 0, 'Emblema da Aprendizagem, Emblema da Aprendizagem, Emblema da Aprendizagem, Resto de Oriharucon, Resto de Lactolerium, ', 'Chefe Taurus', 'Sem Descrição', '', ''),
(111, 0, 'Tridente, Cota de Couro Batido(A), Túnica Vampírica(A), Chapéu de Bandagem(A), Calça Leonina(A), Arco de Batalha, Cura do Batedor, Cura do Batedor, \r\n\r\nCura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, Mana do Batedor, Calça da Natureza(M), Luvas da Natureza(A), Calça Aeon(M), \r\n\r\nBotas de Aço(A), Calça de Aço(M), Calça de Malha(M), Armadura de Malha(M), Calça de Metal(M), Botas de Águia(A), Poeira de Oriharucon, Poeira de Lactolerium,', 'Conj Caveira', 'Sem Descrição', '', ''),
(112, 0, 'Chapéu da Natureza(Le), Peitoral da Natureza(Le), Calça da Natureza(Le), Luvas da Natureza(Le), Botas da Natureza(Le), Arco Divino, Garra Draconiana, Chapéu de Teia(Le), \r\n\r\nPeitoral de Teia(Le), Calça de Teia(Le), Braçadeira de Teia(Le), Botas de Teia(Le), Chapéu da Natureza(Le), Peitoral da Natureza(Le), Calça da Natureza(Le), Luvas da Natureza(Le), \r\n\r\nBotas da Natureza(Le), Chapéu de Teia(Le), Peitoral de Teia(Le), Chapéu de Teia(Le), Peitoral de Teia(Le), Calça de Teia(Le), Braçadeira de Teia(Le), Botas de Teia(Le), \r\n\r\nBotas de Teia(Le), Braçadeira de Teia(Le), Calça de Teia(Le), Arco Divino, Garra Draconiana, Classe E(P), Moeda de Ouro 1, Âmago de Fenrir, \r\n\r\nÂmago de Unicórnio, Ovo de Fenrir, Ovo de Unicornio, ', 'Cursed Ranger', 'Sem Descrição', '', ''),
(113, 0, 'Elmo Aeon(Le), Armadura Aeon(Le), Calça Aeon(Le), Manoplas Aeon(Le), Botas Aeon(Le), Lança do Triunfo, Cruz Sagrada, Martelo Assassino, \r\n\r\nElmo Elemental(Le), Armadura Elemental(Le), Calça Elemental(Le), Manoplas Elementais(Le), Botas Elementais(Le), Elmo Aeon(Le), Armadura Aeon(Le), Calça Aeon(Le), \r\n\r\nManoplas Aeon(Le), Botas Aeon(Le), Elmo Elemental(Le), Manoplas Elementais(Le), Elmo Elemental(Le), Armadura Elemental(Le), Calça Elemental(Le), Manoplas Elementais(Le), \r\n\r\nBotas Elementais(Le), Calça Elemental(Le), Botas Elementais(Le), Armadura Elemental(Le), Lança do Triunfo, Cruz Sagrada, Martelo Assassino, Classe E(P), \r\n\r\nMoeda de Ouro 1, Âmago de Fenrir, Âmago de Unicórnio, Ovo de Fenrir, Ovo de Unicornio,', 'Cursed Shaman', 'Sem Descrição', '', ''),
(114, 0, 'Chapéu Conjurador(Le), Túnica Conjuradora(Le), Calça Conjuradora(Le), Luvas Conjuradoras(Le), Botas Conjuradoras(Le), Cajado de Âmbar, Fúria Divina, Chapéu de Mytril(Le), \r\n\r\nTúnica de Mytril(Le), Calça de Mytril(Le), Luvas de Mytril(Le), Botas de Mytril(Le), Chapéu Conjurador(Le), Túnica Conjuradora(Le), Calça Conjuradora(Le), Luvas Conjuradoras(Le), \r\n\r\nBotas Conjuradoras(Le), Chapéu de Mytril(Le), Luvas de Mytril(Le), Chapéu de Mytril(Le), Túnica de Mytril(Le), Calça de Mytril(Le), Luvas de Mytril(Le), Botas de Mytril(Le), \r\n\r\nBotas de Mytril(Le), Túnica de Mytril(Le), Calça de Mytril(Le), Cajado de Âmbar, Fúria Divina, Classe E(P), Moeda de Ouro 1, Âmago de Fenrir, \r\n\r\nÂmago de Unicórnio, Ovo de Fenrir, Ovo de Unicornio, ', 'Cursed Sorcerer', 'Sem Descrição', '', ''),
(115, 0, 'Elmo Anão(Le), Armadura Anã(Le), Calça Anã(Le), Manopla Anã(Le), Botas Anã(Le), Mjolnir, Solaris, Espada Vorpal, \r\n\r\nElmo Embutido(Le), Armadura Embutida(Le), Calça Embutida(Le), Manoplas Embutidas(Le), Botas Embutidas(Le), Elmo Anão(Le), Armadura Anã(Le), Calça Anã(Le), \r\n\r\nManopla Anã(Le), Botas Anã(Le), Elmo Embutido(Le), Calça Embutida(Le), Botas Embutidas(Le), Elmo Embutido(Le), Armadura Embutida(Le), Calça Embutida(Le), \r\n\r\nManoplas Embutidas(Le), Botas Embutidas(Le), Manoplas Embutidas(Le), Armadura Embutida(Le), Solaris, Espada Vorpal, Mjolnir, Classe E(P), \r\n\r\nMoeda de Ouro 1, Âmago de Fenrir, Âmago de Unicórnio, Ovo de Fenrir, Ovo de Unicornio, ', 'Cursed Templar', 'Sem Descrição', '', '');
INSERT INTO `drop_list` (`id`, `id_item`, `nome_item`, `nome_mob`, `localizacao`, `dificuldade`, `status`) VALUES
(116, 0, 'Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, \r\n\r\nDianus, Força Eterna, Éden, Demolidor Celestial, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Andaluz N, Âmago de Andaluz B, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, \r\n\r\nÂmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, \r\n\r\nÂmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, Moeda de Ouro 1, Escudo do Guardião, Hophlon, Concentração, \r\n\r\nForça Espectral, Pedra Lunar, ', 'Cursed Verid', 'Sem Descrição', '', ''),
(117, 0, 'Armadura Flamejante, Calça Flamejante, Manoplas Flamejantes, Botas Flamejantes, Túnica Guardiã, Calça Guardiã, Manoplas Guardiãs, Botas Guardiãs, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Armadura da Destruição, Calça da Destruição, Manoplas da Destruição, Botas da Destruição, Armadura Rake, Calça Rake, \r\n\r\nManoplas Rake, Botas Rake, Balmung, Skytalos, Eirenus, Hophlon, Balmung, Khyrius, \r\n\r\nGleipnir, Neorion, Skytalos, Khyrius, Caliburn, Hermai, Thrasytes, Gleipnir, \r\n\r\nCaliburn, Hermai, Eirenus, Basileus, Neorion, Thrasytes, Basileus, Poeira de Lactolerium, \r\n\r\nÂmago de Grifo, Âmago de Hipogrifo, Ovo de Tigre de Fogo, ', 'Dark Shadow', '', '', ''),
(118, 0, 'Poeira de Fada, Poeira de Fada, Poeira de Fada, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Brinco de Athena, \r\n\r\nMoeda de Ouro 1, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Demi Lord', 'Sem Descrição', '', ''),
(119, 0, 'Cruz Sagrada, Lança do Triunfo, Emblema do Guarda, Emblema do Guarda, Cruz Sagrada, Garra Draconiana, Lança do Triunfo, Cruz Sagrada, \r\n\r\nSolaris, Mjolnir, Emblema do Guarda, Lança do Triunfo, Cruz Sagrada, Solaris, Mjolnir, Escudo de Runas, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Emblema do Guarda, Âmago de Cavalo Equip N, Ovo de Cavalo Equip N, Emblema do Guarda, Brinco de Titã, Ankh da Glória, \r\n\r\nBrinco de Hecate, Moeda de Ouro 1, Poeira de Lactolerium, Cruz Sagrada, Ovo de Cavalo Equip N, Poeira de Oriharucon, ', 'DemoGorgon', 'Sem Descrição', '', ''),
(120, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Âmago de Pantera Negra, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, \r\n\r\nÂmago de Pégasus, Âmago de Unisus, Âmago de Sleipnir, Âmago de Grifo Sang, Âmago de Fenrir das Sombras, Âmago de Svadilfari, Resto de Lactolerium, Pergaminho Selado, \r\n\r\nMoeda de Ouro 1, Resto de Lactolerium, , Âmago de Grifo, Âmago de Hipogrifo, \r\n', 'Demonio Alado', 'Sem Descrição', '', ''),
(121, 0, 'Resto de Lactolerium, Classe D(P), Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Pedaço do Círc Div Comp, Âmago de Leve N, Âmago de Ca s/Sela B, \r\n\r\nRemédio da Coragem, Diamante, Âmago de Dente de Sabre, Âmago de Cav s/Sela N, Âmago de Cav Fantasm N, Resto de Oriharucon, Âmago de Cav Fantasm B, Âmago de Leve B, \r\n\r\nEmblema do Guarda, Poeira de Oriharucon, Poeira de Lactolerium, , ', 'Demonio do Vale', 'Sem Descrição', '', ''),
(122, 0, 'Mana do Batedor, Mana do Batedor, Mana do Batedor, Ovo de Cavalo Equip N, Pedra do Demonlord, Mana do Batedor, Mana do Batedor, Mana do Batedor, \r\n\r\nArmadura Dourada(M), Mana do Batedor, Moeda de Ouro 1, Moeda de Ouro 1, Mana do Batedor, Mana do Batedor, Resto de Lactolerium, Brinco de Zeus, \r\n\r\nBrinco de Titã, Brinco de Athena, Moeda de Ouro 1, Poeira de Lactolerium, Resto de Oriharucon, Poeira de Oriharucon, ', 'DemonLord', 'Sem Descrição', '', ''),
(123, 0, 'Elmo Dourado(Le), Elmo de Concha(Le), Túnica de Concha(Le), Elmo de Osso(Le), Calça de Osso(Le), Calça De Combate(Le), Braçadeira de Combate(Le), Armadura Dourada(Le), \r\n\r\nManoplas Douradas(Le), Calça de Concha(Le), Botas de Concha(Le), Botas de Osso(Le), Elmo de Combate(Le), Botas de Combate(Le), Calça Dourada(Le), Botas Douradas(Le), \r\n\r\nLuvas de Concha(Le), Armadura de Ossso(Le), Manoplas de Osso(Le), Peitoral de Combate(Le), ', 'DemonLord', 'Sem Descrição', '', ''),
(124, 0, 'Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Garra Draconiana, Manoplas da Destruição, Ovo de Cavalo Equip N, Ovo de Cavalo Equip B, Resto de Oriharucon, Poeira de Lactolerium, \r\n', 'Demon Gorgon', 'Sem Descrição', '', ''),
(125, 0, 'Brinco de Hercules, Esmeralda, Coral, Âmago de Ca s/Sela B, Âmago de Cav s/Sela N, Ovo de Cavalo s/Sela N, Gungnir, Lança do Triunfo, \r\n\r\nCajado de Âmbar, Ovo de Cavalo s/Sela B,', 'Dragao de Cobre', 'Sem Descrição', '', ''),
(126, 0, 'Gram, Arco Élfico, Luna, Martelo Psíquico, Martelo Dragão, Olho do Carbunkle, Lança Relâmpago, Cajado de Âmbar, \r\n\r\nMartelo Psíquico, Martelo Dragão, Olho do Carbunkle, Lança Relâmpago, Cajado de Âmbar, Manoplas Embutidas(M), Calça Embutida(N), Botas Embutidas(M), \r\n\r\nArmadura Embutida(N), Pedra de Dragão Lich, Pedra de Dragão Lich, Poeira de Lactolerium, Ovo de Cavalo Equip B, Ovo de Cavalo Equip N, ', ' Dragao Lich', 'Sem Descrição', '', ''),
(127, 0, 'Lança do Vento, Chapéu Vampírico(A), Cajado Silencioso, Elmo de Couro Batido(A), Cota de Couro Batido(A), Luvas Leoninas(A), Vela do Coveiro, Vela do Coveiro, \r\n\r\nVela do Coveiro, Vela do Coveiro, Jaqueta Acolchoada(N), Botas Acolchoadas(M), Âmago de Dragão Menor, Ovo de Dragão Menor,', 'Dragao Menor', 'Sem Descrição', '', ''),
(128, 0, 'Manoplas Elementais(M), Manoplas Elementais(M), Martelo Dragão, Âmago de Lobo, Amuleto de Prata, Martelo Dragão, Martelo Dragão, Martelo Dragão, \r\n\r\nLuvas de Águia(Le), Luvas de Águia(Le), Cristal I, Poeira de Oriharucon, ', 'Eagle', 'Sem Descrição', '', ''),
(129, 0, 'Elmo do Corvo, Elmo do Corvo, Armadura do Corvo, Armadura do Corvo, Calça do Corvo, Calça do Corvo, Manoplas do Corvo, Manoplas do Corvo, \r\n\r\nBotas do Corvo, Botas do Corvo, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nFoice Platinada, Foice Platinada, Foice Platinada, Foice Platinada, Âmago de Andaluz N, Âmago de Andaluz N, Pergaminho Selado, Classe E, \r\n\r\nClasse E, Classe E, Classe E, Pedra da Luz, Pedra da Luz, ', 'Elemental Elite', 'Sem Descrição', '', ''),
(130, 0, '\r\nElmo Aeon(A), Elmo Aeon(A), Calça Aeon(A), Calça Aeon(A), Armadura Aeon(A), Armadura Aeon(A), Poeira de Oriharucon, Safira, \r\n\r\nBotas Aeon(A), Botas Aeon(A), Poeira de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Oriharucon, Safira, \r\n\r\nGungnir, Gungnir, Gungnir, Gungnir, Pedra de Adamantita, Coral, ', 'Elemental Pen', 'Sem Descrição', '', ''),
(131, 0, 'Emblema do Guarda, Emblema do Guarda, Emblema do Guarda, Emblema do Guarda, Elmo Embutido(N), Chapéu de Mytril(N), Calça Embutida(N), Calça de Mytril(N), \r\n\r\nEmblema do Guarda, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Emblema do Guarda, Âmago de Leve B, Emblema do Guarda, Presas de Behemoth, \r\n\r\nGungnir, Elmo Embutido(N), Chapéu de Mytril(N), Calça Embutida(N), Calça de Mytril(N), Arco Divino, Presas de Behemoth, Gungnir, \r\n\r\nResto de Oriharucon, Moeda de Ouro 1, Poeira de Lactolerium, Ovo de Cavalo Leve B, Poeira de Oriharucon,', 'Elfo Negro Abj', 'Sem Descrição', '', ''),
(132, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Pergaminho Selado, Pergaminho Selado, \r\n\r\nPergaminho Selado, Pergaminho Selado, Ovo de Unicornio, ', 'Elfo Templario', 'Sem Descrição', '', ''),
(133, 0, 'Elmo Legionário, Armadura Legionária, Calça Legionária, Manoplas Legionárias, Botas Legionárias, Armadura Legionária, Calça Legionária, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Âmago de Pantera Negra, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Arco Guardião, Dianus, Âmago de Andaluz B, Resto de Oriharucon, Âmago de Fenrir, Ovo de Andaluz B, Resto de Oriharucon, \r\n\r\nClasse E, Poeira de Oriharucon, Moeda de Ouro 1, Resto de Lactolerium, Ultra Poção de Cura, Resto de Lactolerium, Ankh da Glória, Poeira de Lactolerium, \r\n\r\nBrinco de Titã, Muro de Espinhos, ', 'EntAmald', 'Sem Descrição', '', ''),
(134, 0, 'Chapéu, Resto de Oriharucon, Resto de Lactolerium, Defesa contra Sagrado, Calça de Mytril(M), Calça de Teia(M), Luvas de Mytril(M), Braçadeira de Teia(M), \r\n\r\nAnkh da Justiça, Brinco de Zeus, Coral, Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, Botas da Destruição, \r\n\r\nBotas Rake, Botas da Destruição, Botas Rake, Classe E, Luna, Moeda de Ouro 1, Poeira de Lactolerium, Manoplas Templárias, \r\n\r\nOvo de Pegasus, Pergaminho Selado, ', 'Ent Anciao', 'Sem Descrição', '', ''),
(135, 0, 'Elmo Embutido(M), Armadura Embutida(M), Calça Embutida(M), Manoplas Embutidas(M), Botas Embutidas(M), Armadura Embutida(M), Calça Embutida(M), Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Solaris, Martelo Assassino, Mjolnir, Ovo de Cavalo Leve N, Gema da Siren, Cruz Sagrada, Resto de Oriharucon, \r\n\r\nClasse D, Remédio da Coragem, Moeda de Ouro 1, Resto de Oriharucon, Ultra Poção de Cura, Resto de Oriharucon, Resto de Lactolerium, Pedaço do Círc Div Comp, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, ', 'Espectro', 'Sem Descrição', '', ''),
(136, 0, 'Âmago de Cav s/Sela N, Âmago de Cav s/Sela N, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nElmo Legionário, Armadura Legionária, Calça Legionária, Manoplas Legionárias, Botas Legionárias, Elmo do Corvo, Armadura do Corvo, Calça do Corvo, \r\n\r\nManoplas do Corvo, Botas do Corvo, Elmo Templário, Túnica Templária, Calça Templária, Manoplas Templárias, Botas Templárias, Elmo Mortal, \r\n\r\nArmadura Mortal, Calça Mortal, Monaplas Mortais, Botas Mortais, Poeira de Oriharucon, Poeira de Lactolerium, Ovo de Cavalo Equip B, Resto de Lactolerium, \r\n\r\nÂmago de Cav Fantasm N, Âmago de Cav Fantasm B, Ovo de Cavalo Fantasm N, Ovo de Cavalo Fantasm B, Classe E, Poeira de Oriharucon, Poeira de Lactolerium, Âmago de Cavalo Equip N, \r\n\r\nÂmago de Pantera Negra, Âmago de Fenrir, Âmago de Andaluz N, \r\n', 'Espectro Negro', 'Sem Descrição', '', ''),
(137, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Poeira de Lactolerium, Pedra de Adamantita, Pergaminho Selado, Ovo de Fenrir, \r\n', 'Fighter Elf', 'Sem Descrição', '', ''),
(138, 0, 'Âmago de Cavalo Equip B, Âmago de Cavalo Equip B, Resto de Lactolerium, Escudo de Runas, Arco Divino, Espada Vorpal, Martelo Assassino, Fúria Divina, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Escudo de Runas, Âmago de Cavalo Equip B, Brinco de Zeus, Brinco de Hercules, \r\n\r\nMoeda de Ouro 1, Poeira de Lactolerium, Pedra de Gárgula de Fogo, Ovo de Cavalo Equip B, Resto de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, Ankh da Eternidade, Ressurreição,', 'FireGagoil', 'Sem Descrição', '', ''),
(139, 0, 'Pedra do Rei Demonlord, Lança do Triunfo, Pedra do Sábio, Olho do Carbunkle, Ovo de Andaluz B, Âmago de Andaluz B, Pedra do Rei Demonlord, Pedra do Rei Demonlord,', 'FZ DemonLord', 'Sem Descrição', '', ''),
(140, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Safira, Resto de Lactolerium, Âmago de Urso, Resto de Lactolerium, ', 'Ghoul Agmo', 'Sem Descrição', '', ''),
(141, 0, 'Pedra de Beril, Luvas Conjuradoras(Le), Balmung, Balmung, Poeira de Lactolerium, Poeira de Oriharucon, ', 'Ghoul', 'Sem Descrição', '', ''),
(142, 0, 'Armadura Anã(Le), Pedra de Tectita, Thrasytes, Thrasytes, Poeira de Oriharucon, Poeira de Lactolerium, ', 'GoldHezling', 'Sem Descrição', '', ''),
(143, 0, 'Túnica de Concha(N), Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Túnica de Concha(N), Túnica de Concha(N), Armadura de Osso(N), Armadura Dourada(N), \r\n\r\nLança Relâmpago, Cajado de Âmbar, Arco Hidra, Martelo Mythril, Cajado da Jóia Azul, Maça Gótica, Cajado do Santo, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Cura do Batedor, Cura do Batedor, \r\n\r\nCristal III, Armadura Dourada(N), Túnica de Concha(N), Armadura de Osso(N), Peitoral de Combate(N), Cura do Batedor, Armadura Dourada(N), Túnica de Concha(N), \r\n\r\nArmadura de Osso(N), Peitoral de Combate(N), Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Cura do Batedor, Poção Combatente, Mana do Batedor, \r\n\r\nCristal III, Resto de Lactolerium, \r\n', 'GoldHydra', 'Sem Descrição', '', ''),
(144, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Concentração, Pergaminho Selado, Concentração, \r\n\r\nPergaminho Selado, ', 'Gold Carbunkle', 'Sem Descrição', '', ''),
(145, 0, 'Poeira de Lactolerium, Poeira de Lactolerium, Pedra de Adamantita, Pedra de Adamantita, Poeira de Oriharucon, Resto de Oriharucon, Safira, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, ', 'Golem Agmo', 'Sem Descrição', '', ''),
(146, 0, '\r\nPoeira de Lactolerium, Poeira de Oriharucon, Barra de Prata(10Mi), Símbolo de Coragem, Poeira de Lactolerium, \r\n', 'Golem Anciao', 'Sem Descrição', '', ''),
(147, 0, 'Cura do Batedor, Colheita do Jardineiro, Colheita do Jardineiro, Cura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, Arco Élfico, \r\n\r\nGram, Arco Élfico, Gram, Gram, Arco Élfico, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Mana do Batedor, Calça Dourada(M), Calça de Concha(M), Calça Dourada(M), Calça de Concha(M), \r\n\r\nMana do Batedor, Calça de Concha(M), Calça Dourada(M), Calça de Concha(M), Calça Dourada(M), Resto de Oriharucon, Resto de Lactolerium, Moeda de Ouro 1, \r\n\r\nPoeira de Oriharucon, Cura do Batedor, Cura do Batedor, Resto de Oriharucon, Poeira de Lactolerium, ', 'Golem de Fogo', 'Sem Descrição', '', ''),
(148, 0, 'Colheita do Jardineiro, Colheita do Jardineiro, Colheita do Jardineiro, Cura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, \r\n\r\nLâmina Dupla, Grande Machado, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Mana do Batedor, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Mana do Batedor, Manoplas de Osso(M), Braçadeira de Combate(M), Manoplas de Osso(M), Braçadeira de Combate(M), Mana do Batedor, Manoplas de Osso(M), \r\n\r\nBraçadeira de Combate(M), Manoplas de Osso(M), Braçadeira de Combate(M), Moeda de Ouro 1, Poeira de Lactolerium, Cristal VI, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nPoeira de Oriharucon, ', 'Golem de Pedra', 'Sem Descrição', '', ''),
(149, 0, 'Resto de Oriharucon, Resto de Lactolerium, Túnica Guardiã, Túnica Guardiã, Calça Guardiã, Calça Guardiã, Armadura da Destruição, Armadura da Destruição, \r\n\r\nCalça da Destruição, Calça da Destruição, Armadura Rake, Armadura Rake, Calça Rake, Calça Rake, Armadura Flamejante, Armadura Flamejante, \r\n\r\nCalça Flamejante, Calça Flamejante, Galho, Cenoura, Freixo de Feno, Bola de Neve, Chapéu, Pedra da Luz, \r\n\r\nPoeira de Lactolerium, Pedra da Luz, Classe E, ', 'Grande Lobo', 'Sem Descrição', '', ''),
(150, 0, 'Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, Botas Mortais, Karikas, Força Eterna, Cajado Caótico, \r\n\r\nÉden, Demolidor Celestial, Karikas, Classe E, Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, \r\n\r\nBotas Mortais, Elmo do Corvo, Armadura do Corvo, Calça do Corvo, Manoplas do Corvo, Botas do Corvo, Karikas, Força Eterna, \r\n\r\nCajado Caótico, Éden, Demolidor Celestial, Demolidor Celestial, Força Eterna, Éden, Cajado Caótico, Ovo de Andaluz N, \r\n\r\nÂmago de Pégasus, Ovo de Pegasus, ', 'Guarda Beriel', 'Sem Descrição', '', ''),
(151, 0, 'Machado Duplo, Machado Duplo, Machado Duplo, Machado Duplo, Machado Duplo, Machado Duplo, Tridente, Tridente, \r\n\r\nArco Veloz, Arco Veloz, Tridente, Tridente, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, \r\n\r\nPedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Espada Larga, Espada Larga, Espada Larga, Espada Larga, \r\n\r\nEspada Larga, Espada Larga, Tridente, Tridente, Varinha Falcon, Varinha Falcon, Varinha Falcon, Varinha Falcon, \r\n\r\nVarinha Falcon, Varinha Falcon, Tridente, Tridente, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, \r\n\r\nPedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Moeda de Ouro 1, Pedaço do Círc Div Comp, Arco Veloz, Cristal I, ', 'Guardian', 'Sem Descrição', '', ''),
(152, 0, 'Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, Botas da Destruição, Botas Rake, \r\n\r\nMoeda de Ouro 1, Poeira de Lactolerium, Ovo de Cavalo Equip B, Ovo de Cavalo Equip N, ', 'Guerreiro Amon', '', '', ''),
(153, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Poeira de Lactolerium, Pedra de Adamantita, Pergaminho Selado, Ovo de Fenrir, \r\n', 'Guerreiro Elfo', 'Sem Descrição', '', ''),
(154, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Pergaminho Selado, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, \r\n\r\nÂmago de Fenrir, Pedra da Luz, Pedra de Adamantita, Concentração, ', 'Guer Amon Inf', 'Sem Descrição', '', ''),
(155, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Ovo de Andaluz B, Ovo de Andaluz B, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Muro de Espinhos, Ressurreição, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra de Adamantita, Pergaminho Selado, Ovo de Andaluz N,', 'Guer Kalintz', 'Sem Descrição', '', ''),
(156, 0, 'Poeira de Oriharucon, Poeira de Lactolerium, Eirenus, Gleipnir, Skytalos, Balmung, Khyrius, Caliburn, \r\n\r\nHermai, Neorion, Thrasytes, Basileus, Thrasytes, Basileus, Âmago de Andaluz N, Pedra de Adamantita, \r\n\r\nEirenus, Gleipnir, Skytalos, Balmung, Khyrius, Caliburn, Hermai, Neorion, \r\n\r\nOvo de Andaluz N, Âmago de Andaluz B, ', 'H. Kalintz', 'Sem Descrição', '', ''),
(157, 0, 'Elmo Dourado(Le), Elmo de Concha(Le), Elmo de Osso(Le), Elmo de Combate(Le), Elmo Dourado(Le), Elmo de Concha(Le), Elmo de Osso(Le), Elmo de Combate(Le), \r\n\r\nElmo Embutido(M), Chapéu de Mytril(M), Elmo Elemental(M), Chapéu de Teia(M), Elmo Embutido(M), Chapéu de Mytril(M), Elmo Elemental(M), Chapéu de Teia(M), \r\n\r\nElmo Embutido(M), Chapéu de Mytril(M), Elmo Elemental(M), Chapéu de Teia(M), Elmo Embutido(M), Chapéu de Mytril(M), Elmo Elemental(M), Chapéu de Teia(M), \r\n\r\nElmo Embutido(A), Chapéu de Mytril(A), Elmo Elemental(A), Chapéu de Teia(A), Gema da Siren, Poeira de Oriharucon, Poeira de Lactolerium, ', 'HeavyTaron', 'Sem Descrição', '', ''),
(158, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Pergaminho Selado, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, \r\n\r\nÂmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra da Luz, Concentração, Pedra de Adamantita, ', 'HellAmonChief', 'Sem Descrição', '', ''),
(159, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Pergaminho Selado, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, \r\n\r\nÂmago de Fenrir, Pedra da Luz, Concentração, Pedra de Adamantita, ', 'HellAmonWarrior', 'Sem Descrição', '', ''),
(160, 0, 'Cristal V, Cristal VI, Cristal VII, Cristal V, Cristal VI, Cristal VII, Cristal V, Cristal VI, \r\n\r\nCristal I, Semente de Cristal, Cristal III, Semente de Cristal, Cristal IV, Cristal V, Cristal VI, Cristal VII, \r\n\r\nPergaminho Selado, Pergaminho Selado, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Andaluz N, Âmago de Andaluz B, Pedra da Luz, Pedra de Adamantita, \r\n\r\nConcentração, \r\n', 'HellBatorero', '', '', ''),
(161, 0, 'Isa, Jara, Perthro, Elhaz, Sowilo, Berkano, Ehwaz, ', 'HellLich', 'Sem Descrição', '', ''),
(162, 0, 'Cristal VI, Cristal VII, Cristal I, Cristal II, Cristal III, Cristal IV, Cristal V, Cristal VI, \r\n\r\nSemente de Cristal, Cristal VI, Semente de Cristal, Cristal I, Cristal II, Cristal III, Cristal IV, Cristal V, \r\n\r\nPergaminho Selado, Pergaminho Selado, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra da Luz, Pedra de Adamantita, \r\n\r\nForça Espectral,', 'HellLich ', 'Sem Descrição', '', ''),
(163, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Ovo de Unicornio, Pergaminho Selado, Pedra de Adamantita, Ovo de Andaluz B, ', 'HellRanger', 'Sem Descrição', '', ''),
(164, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, \r\n\r\nÂmago de Andaluz B, Âmago de Andaluz N, Âmago de Andaluz B, Emblema da Proteção, Pedra de Adamantita, Pergaminho Selado, Ovo de Andaluz N, \r\n', 'HellShaman', 'Sem Descrição', '', ''),
(165, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Cavalo Equip N, \r\n\r\nÂmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Ovo de Unicornio, Emblema da Proteção, Pergaminho Selado, Pedra de Adamantita, Ovo de Andaluz B, ', 'HellSorcerer', 'Sem Descrição', '', ''),
(166, 0, '\r\nArmadura Dourada(Le), Túnica de Concha(Le), Armadura de Ossso(Le), Peitoral de Combate(Le), Armadura Dourada(Le), Túnica de Concha(Le), Armadura de Ossso(Le), Peitoral de Combate(Le), \r\n\r\nArmadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), Armadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), \r\n\r\nArmadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), Armadura Embutida(M), Túnica de Mytril(M), Armadura Elemental(M), Peitoral de Teia(M), \r\n\r\nArmadura Embutida(A), Túnica de Mytril(A), Armadura Elemental(A), Peitoral de Teia(A), Gema da Siren, Poeira de Oriharucon, Poeira de Lactolerium, ', 'HellSpider', 'Sem Descrição', '', ''),
(167, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, \r\n\r\nOvo de Unicornio, Pedra da Luz, Pergaminho Selado, Pedra de Adamantita, Ovo de Andaluz B, ', 'HellTemplar', 'Sem Descrição', '', ''),
(168, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, \r\n\r\nPedra de Adamantita, Pergaminho Selado, Ressurreição, ', 'HellZakum', '', '', ''),
(169, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Poeira de Lactolerium, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra de Adamantita, Pergaminho Selado, Concentração, ', 'Hell Rujeper', 'Sem Descrição', '', ''),
(170, 0, 'Armadura Anã(Le), Elmo Anão(M), Calça Anã(M), Manoplas Anãs(M), Botas Anãs(M), Gram, Arco Hidra, Cura do Batedor, \r\n\r\nCura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, Cura do Batedor, Elmo Anão(N), Manopla Anã(M), \r\n\r\nBotas Conjuradoras(A), Túnica Conjuradora(M), Botas Aeon(A), Armadura Aeon(M), Botas da Natureza(A), Peitoral da Natureza(M), Armadura de Aço(A), Calça De Combate(A), \r\n\r\nElmo de Combate(A), Poeira de Oriharucon, Poeira de Lactolerium, ', 'Hidra', 'Sem Descrição', '', ''),
(171, 0, 'Elmo Embutido(M), Chapéu de Mytril(M), Elmo Elemental(M), Chapéu de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), Manoplas Elementais(M), Braçadeira de Teia(M), \r\n\r\nOlho de Sangue, Olho de Sangue, Botas Embutidas(M), Botas de Mytril(M), Botas Elementais(M), Botas de Teia(M), Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nResto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Armadura Embutida(M), Túnica de Mytril(M), \r\n\r\nArmadura Elemental(M), Peitoral de Teia(M), Calça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), Armadura Embutida(M), Túnica de Mytril(M), \r\n\r\nArmadura Elemental(M), Peitoral de Teia(M), Calça Embutida(M), Calça Elemental(M), Calça de Mytril(M), Calça de Teia(M), Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Moeda de Prata(5Mi), Moeda de Prata(5Mi), \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Resto de Oriharucon, Moeda de Prata(5Mi), Poeira de Lactolerium, ', 'Hidra Imortal', 'Sem Descrição', '', ''),
(172, 0, 'Caliburn, Thrasytes, Balmung, Basileus, Khyrius, Caliburn, Thrasytes, Balmung, \r\n\r\nBasileus, Khyrius, Caliburn, Thrasytes, Balmung, Basileus, Khyrius, Poeira de Lactolerium, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Ovo de Andaluz B, Ovo de Andaluz N, \r\n', 'Homem Kalintz', 'Sem Descrição', '', ''),
(173, 0, 'Elmo Elemental(M), Armadura Elemental(M), Calça Elemental(M), Manoplas Elementais(M), Botas Elementais(M), Armadura Elemental(M), Calça Elemental(M), Classe D, \r\n\r\nPoeira de Oriharucon, Poeira de Oriharucon, Classe D, Classe D, Classe D, Classe D, Classe D, Classe D, \r\n\r\nClasse D, Poeira de Lactolerium, Lança do Triunfo, Martelo Assassino, Espada Vorpal, Classe D, Classe D, Gema da Siren, \r\n\r\nOvo de Cavalo Fantasm N, Cruz Sagrada, Resto de Oriharucon, Classe D, Remédio da Coragem, Moeda de Ouro 1, Resto de Oriharucon, Ultra Poção de Mana, \r\n\r\nResto de Oriharucon, Resto de Lactolerium, Pedaço do Círc Div Comp, Poeira de Oriharucon, Poeira de Lactolerium, ', 'HorizonAmald', 'Sem Descrição', '', ''),
(174, 0, 'Resto de Oriharucon, Resto de Oriharucon, Kit de Cura (5 XG.), Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Poeira de Lactolerium, \r\n\r\nChapéu de Teia(M), Peitoral de Teia(M), Calça de Teia(M), Braçadeira de Teia(M), Botas de Teia(M), Poeira de Lactolerium, Martelo Psíquico, Pedra de Tectita, \r\n\r\nMoeda de Ouro 1, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Pista da Runas, ', 'HorizonCropper', 'Sem Descrição', '', ''),
(175, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Âmago de Unicórnio, \r\n\r\nÂmago de Unicórnio, Âmago de Pégasus, Âmago de Pégasus, Âmago de Unicórnio, Âmago de Unicórnio, Concentração, ', 'Horizon Inf', '', '', ''),
(176, 0, 'Chapéu de Teia(A), Chapéu de Teia(A), Calça de Teia(A), Calça de Teia(A), Calça de Teia(A), Calça de Teia(M), Peitoral de Teia(M), Peitoral de Teia(A), \r\n\r\nBotas de Teia(A), Botas de Teia(A), Botas de Teia(A), Botas de Teia(A), Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nArco Divino, Arco Divino, Arco Divino, Arco Divino, Âmago de Fenrir, Âmago de Fenrir, Pedra de Adamantita, Pedra de Adamantita, \r\n\r\nClasse D, Classe D, Classe D, Classe D, ', 'Huntress Pen', 'Sem Descrição', '', ''),
(177, 0, 'Bola de Neve, Galho, Freixo de Feno, Chapéu, Cenoura, Bola de Neve, Manoplas Flamejantes, Manoplas Guardiãs, \r\n\r\nManoplas Flamejantes, Manoplas Guardiãs, Manoplas Flamejantes, Manoplas Guardiãs, Manoplas Flamejantes, Manoplas Guardiãs, Moeda de Ouro 1, Poeira de Oriharucon, \r\n\r\nPedra da Luz, Classe E(P), ', 'IcelandWolf', 'Sem Descrição', '', ''),
(178, 0, 'Escudo da Torre, Pedra Necromântica, Pedra Necromântica, Pedra Necromântica, Pingente de Athena, Pingente de Titã, Pingente de Gaia, Pingente de Zeus, \r\n\r\nPingente de Hecate, Pingente de Hércules, Resto de Lactolerium, ', 'InionTroll', 'Sem Descrição', '', ''),
(179, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Pedra de Adamantita, \r\n\r\nEirenus, Gleipnir, Skytalos, Balmung, Khyrius, Caliburn, Hermai, Neorion, \r\n\r\nThrasytes, Basileus, Thrasytes, Basileus, Eirenus, Gleipnir, Skytalos, Balmung, \r\n\r\nKhyrius, Caliburn, Hermai, Neorion, Âmago de Unicórnio, Âmago de Fenrir, Ovo de Unisus, ', 'Kalintz(H)', 'Sem Descrição', '', ''),
(180, 0, 'Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, Botas Mortais, Armadura Mortal, Calça Mortal, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nÂmago de Pantera Negra, Éden, Asa Draconiana, Demolidor Celestial, Karikas, Âmago de Andaluz N, Resto de Oriharucon, Âmago de Fenrir, \r\n\r\nOvo de Andaluz N, Resto de Oriharucon, Classe E, Poeira de Oriharucon, Moeda de Ouro 1, Resto de Lactolerium, Ultra Poção de Cura, Resto de Lactolerium, \r\n\r\nAnkh da Glória, Poeira de Lactolerium, Brinco de Hercules, Muro de Espinhos, ', 'KalintzAmald', 'Sem Descrição', '', ''),
(181, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Ovo de Andaluz B, Ovo de Andaluz B, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Muro de Espinhos, Ressurreição, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra de Adamantita, Pergaminho Selado, Ovo de Andaluz N, ', 'KalintzFight', 'Sem Descrição', '', ''),
(182, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Ovo de Cavalo Equip N, Ovo de Cavalo Equip N, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Muro de Espinhos, Ressurreição, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nÂmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Andaluz N, Âmago de Andaluz B, Pedra de Adamantita, Pergaminho Selado, Ovo de Cavalo Equip B, \r\n\r\n', 'KalintzMage', 'Sem Descrição', '', ''),
(183, 0, 'Caliburn, Thrasytes, Balmung, Basileus, Khyrius, Caliburn, Thrasytes, Balmung, \r\n\r\nBasileus, Khyrius, Caliburn, Thrasytes, Balmung, Basileus, Khyrius, Moeda de Ouro 1, \r\n\r\nPoeira de Lactolerium, Âmago de Andaluz N, Âmago de Andaluz B, Ovo de Andaluz B, Ovo de Andaluz N, ', 'Kalintz Man', 'Sem Descrição', '', ''),
(184, 0, 'Skytalos, Hermai, Gleipnir, Neorion, Eirenus, Skytalos, Hermai, Gleipnir, \r\n\r\nNeorion, Eirenus, Skytalos, Hermai, Gleipnir, Neorion, Eirenus, Moeda de Ouro 1, \r\n\r\nPoeira de Lactolerium, Âmago de Andaluz N, Âmago de Andaluz B, Ovo de Andaluz B, Ovo de Andaluz N, ', 'Kalintz Womon', 'Sem Descrição', '', ''),
(185, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nPoeira de Oriharucon, Selo Mágico, Poeira de Lactolerium, Poeira de Lactolerium, Ovo de Cavalo Equip N, Ovo de Cavalo Equip N, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Muro de Espinhos, Ressurreição, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nÂmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Andaluz N, Âmago de Andaluz B, Selo Mágico, Poeira de Lactolerium, Pedra de Adamantita, Pergaminho Selado, \r\n\r\nOvo de Cavalo Equip B, ', 'Kalitz Mago', 'Sem Descrição', '', ''),
(186, 0, '\r\nGalho, Cenoura, Freixo de Feno, Bola de Neve, Chapéu, Bola de Neve, Armadura Flamejante, Túnica Guardiã, \r\n\r\nArmadura Flamejante, Túnica Guardiã, Armadura Flamejante, Túnica Guardiã, Armadura Flamejante, Túnica Guardiã, Moeda de Ouro 1, Poeira de Lactolerium, \r\n\r\nPedra da Luz, Classe E(P),', 'Kheser Wolf', 'Sem Descrição', '', ''),
(187, 0, 'Elmo Mortal, Armadura Mortal, Calça Mortal, Monaplas Mortais, Botas Mortais, Armadura Mortal, Calça Mortal, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nÂmago de Pantera Negra, Éden, Asa Draconiana, Demolidor Celestial, Karikas, Âmago de Andaluz N, Resto de Oriharucon, Âmago de Fenrir, \r\n\r\nOvo de Andaluz N, Resto de Oriharucon, Classe E, Poeira de Oriharucon, Moeda de Ouro 1, Resto de Lactolerium, Ultra Poção de Cura, Resto de Lactolerium, \r\n\r\nAnkh da Glória, Poeira de Lactolerium, Brinco de Hercules, Muro de Espinhos, \r\n', 'Ladrao Pen', 'Sem Descrição', '', ''),
(188, 0, 'Calça Dourada(Le), Calça de Concha(Le), Calça de Osso(Le), Calça De Combate(Le), Calça Dourada(Le), Calça de Concha(Le), Calça de Osso(Le), Calça De Combate(Le), \r\n\r\nCalça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), Calça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), \r\n\r\nCalça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), Calça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), \r\n\r\nCalça Embutida(A), Calça de Mytril(A), Calça Elemental(A), Calça de Teia(A), Defesa contra Gelo, Defesa contra Fogo, Âmago de Fenrir, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, ', 'Ladrao Tauron', 'Sem Descrição', '', ''),
(189, 0, 'Kit de Cura (10 M.), Poção Poderosa(Mini), Pergaminho Retorno, Vela do Coveiro, Vela do Coveiro, ', 'Lagarto', 'Sem Descrição', '', ''),
(190, 0, 'Poeira de Oriharucon, Defesa contra Fogo, Poeira de Lactolerium, Classe D, Resto de Oriharucon, Resto de Lactolerium, Âmago de Dragão Menor, ', 'Lagarto Inferno', 'Sem Descrição', '', ''),
(191, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Pista da Runas, Garra Draconiana, Martelo Assassino, \r\n\r\nEspada Vorpal, Cruz Sagrada, Solaris, Lança do Triunfo, Arco Divino, Força Espectral, Diamante, Esmeralda, \r\n\r\nCoral, Garnet, Escudo de Runas, Garra Draconiana, Martelo Assassino, Espada Vorpal, Cruz Sagrada, Solaris, \r\n\r\nLança do Triunfo, Arco Divino, Pedra de Adamantita, Âmago de Unicórnio, Ovo de Unicornio, Resto de Lactolerium, Alma da Fênix, Concentração, \r\n\r\nÂmago de Pégasus, Ovo de Pegasus, ', 'LichCrunt', 'Sem Descrição', '', ''),
(192, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, \r\n\r\nResto de Lactolerium, Âmago de Unicórnio, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Pergaminho Selado, \r\n\r\nPergaminho Selado, Âmago de Unicórnio, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Fenrir, Âmago de Tigre de Fogo, Poeira de Lactolerium, Pedra de Adamantita, \r\n\r\nEmblema da Proteção, Pedra da Fúria [1], Força Espectral, ', 'LichCruntKing', 'Sem Descrição', '', ''),
(193, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Pista da Runas, Força Espectral, Garra Draconiana, \r\n\r\nMartelo Assassino, Espada Vorpal, Cruz Sagrada, Solaris, Lança do Triunfo, Arco Divino, Diamante, Esmeralda, \r\n\r\nCoral, Garnet, Escudo de Runas, Garra Draconiana, Martelo Assassino, Espada Vorpal, Cruz Sagrada, Solaris, \r\n\r\nLança do Triunfo, Arco Divino, Pedra de Adamantita, Âmago de Unicórnio, Ovo de Unicornio, Resto de Lactolerium, Alma da Fênix, Concentração, \r\n\r\nÂmago de Pégasus, Ovo de Pegasus, ', 'LichVatama', 'Sem Descrição', '', ''),
(194, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nResto de Lactolerium, Resto de Lactolerium, Força Espectral, Garra Draconiana, Martelo Assassino, Espada Vorpal, Cruz Sagrada, Solaris, \r\n\r\nLança do Triunfo, Arco Divino, Diamante, Esmeralda, Coral, Garnet, Escudo de Runas, Garra Draconiana, \r\n\r\nMartelo Assassino, Espada Vorpal, Cruz Sagrada, Solaris, Lança do Triunfo, Arco Divino, Âmago de Andaluz N, Âmago de Andaluz B, \r\n\r\nÂmago de Fenrir, Âmago de Pantera Negra, Pedra de Adamantita, Barra de Prata(50Mi), Resto de Lactolerium, Poeira de Lactolerium, Âmago de Fenrir das Sombras, Alma da Fênix, Concentração, ', 'Lich Batama', 'Sem Descrição', '', ''),
(195, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Resto de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nResto de Lactolerium, Resto de Lactolerium, Garra Draconiana, Martelo Assassino, Espada Vorpal, Cruz Sagrada, Solaris, Lança do Triunfo, \r\n\r\nArco Divino, Diamante, Esmeralda, Coral, Garnet, Escudo de Runas, Garra Draconiana, Martelo Assassino, \r\n\r\nEspada Vorpal, Cruz Sagrada, Solaris, Lança do Triunfo, Arco Divino, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Fenrir, \r\n\r\nÂmago de Pantera Negra, Pedra de Adamantita, Barra de Prata(50Mi), Resto de Lactolerium, Poeira de Lactolerium, Âmago de Fenrir das Sombras, Alma da Fênix, Concentração, ', 'Lich Crunt', 'Sem Descrição', '', ''),
(196, 0, 'Cristal VI, Cristal VII, Cristal I, Cristal II, Cristal III, Cristal IV, Cristal V, Cristal VI, \r\n\r\nSemente de Cristal, Cristal VI, Semente de Cristal, Cristal I, Cristal II, Cristal III, Cristal IV, Cristal V, \r\n\r\nPergaminho Selado, Pergaminho Selado, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra da Luz, Pedra de Adamantita, \r\n\r\nForça Espectral, ', 'Lich Demo', 'Sem Descrição', '', ''),
(197, 0, 'Isa, Jara, Perthro, Elhaz, Sowilo, Berkano, Ehwaz, ', 'Lich Inferno', 'Sem Descrição', '', ''),
(198, 0, 'Elmo do Corvo, Armadura do Corvo, Calça do Corvo, Manoplas do Corvo, Botas do Corvo, Armadura do Corvo, Calça do Corvo, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Âmago de Pantera Negra, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Asa Draconiana, Foice Platinada, Vingadora, Karikas, Âmago de Andaluz N, Resto de Oriharucon, Âmago de Fenrir, \r\n\r\nOvo de Andaluz N, Resto de Oriharucon, Classe E, Poeira de Oriharucon, Moeda de Ouro 1, Resto de Lactolerium, Ultra Poção de Mana, Resto de Lactolerium, \r\n\r\nAnkh da Eternidade, Poeira de Lactolerium, Brinco de Hecate, Ressurreição, \r\n\r\n', 'LoboAmald', 'Sem Descrição', '', ''),
(199, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Selo Mágico, Poeira de Lactolerium, Poeira de Lactolerium, Selo Mágico, Pergaminho Selado, \r\n\r\nPergaminho Selado,', 'Lobo Infernal', 'Sem Descrição', '', ''),
(200, 0, 'Resto de Oriharucon, Resto de Lactolerium, Elmo Elemental(M), Armadura Elemental(M), Calça Elemental(M), Manoplas Elementais(M), Botas Elementais(M), Pedra da Luz, \r\n\r\nManoplas Guardiãs, Manoplas Flamejantes, Manoplas da Destruição, Manoplas Rake, Bola de Neve, Galho, Freixo de Feno, Chapéu, \r\n\r\nCenoura, Âmago de Cav Fantasm N, Âmago de Cav Fantasm B, Ovo de Cavalo Fantasm N, Ovo de Cavalo Fantasm B, Poeira de Oriharucon, Poeira de Lactolerium, Pedra da Luz,', 'Lobo Polar', 'Sem Descrição', '', ''),
(201, 0, 'Botas Embutidas(A), Gema da Siren, Gema da Siren, Gema da Siren, Brinco de Athena, Ankh da Eternidade, Emblema do Guarda, Moeda de Ouro 1, \r\n\r\nMoeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Emblema do Guarda, Âmago de Cavalo Equip N, Calça Embutida(N), Calça de Mytril(N), \r\n\r\nCalça Elemental(N), Calça de Teia(N), Emblema do Guarda, Calça Embutida(N), Calça de Mytril(N), Calça Elemental(N), Calça de Teia(N), Moeda de Ouro 1, \r\n\r\nPedra do Sábio, Manoplas Embutidas(A), Poeira de Fada, Ovo de Cavalo Equip N, Coral, Poeira de Lactolerium,', 'Lovey', 'Sem Descrição', '', ''),
(202, 0, 'Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Poeira de Lactolerium, Âmago de Andaluz N, Âmago de Andaluz B, Poeira de Lactolerium, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Oriharucon, Âmago de Andaluz N, \r\n\r\nÂmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pedra de Adamantita, Pergaminho Selado, Concentração, ', 'Lugefer Inf ', 'Sem Descrição', '', ''),
(203, 0, 'Poeira de Oriharucon, Poeira de Lactolerium, Eirenus, Gleipnir, Skytalos, Balmung, Khyrius, Caliburn, \r\n\r\nHermai, Neorion, Thrasytes, Basileus, Thrasytes, Basileus, Âmago de Andaluz B, Pedra de Adamantita, \r\n\r\nEirenus, Gleipnir, Skytalos, Balmung, Khyrius, Caliburn, Hermai, Neorion, \r\n\r\nOvo de Andaluz B, Âmago de Andaluz N, ', 'M. Kalintz', 'Sem Descrição', '', ''),
(204, 0, 'Vingadora, Éden, Asa Draconiana, Espada Vorpal, Solaris, Martelo Assassino, Espada Vorpal, Solaris, \r\n\r\nMartelo Assassino, Espada Vorpal, Solaris, Martelo Assassino, Espada Vorpal, Solaris, Martelo Assassino, Elmo Mortal, \r\n\r\nElmo Templário, Elmo do Corvo, Elmo Legionário, Elmo Mortal, Elmo Templário, Elmo do Corvo, Elmo Legionário, Pedra de Mantícora, \r\n\r\nLágrima de Thor, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Manticora', 'Sem Descrição', '', ''),
(205, 0, 'Emblema do Guarda, Emblema do Guarda, Emblema do Guarda, Brinco de Athena, Botas de Teia(N), Gema da Siren, Gema da Siren, Gema da Siren, \r\n\r\nBrinco de Athena, Ankh da Eternidade, Emblema do Guarda, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, Moeda de Ouro 1, \r\n\r\nEmblema do Guarda, Âmago de Cavalo Equip N, Emblema do Guarda, Moeda de Ouro 1, Pedra do Sábio, Poeira de Lactolerium, Brinco de Athena, Ovo de Cavalo Equip N, \r\n\r\nAnkh da Eternidade, Coral, Poeira de Oriharucon, ', 'Moloch', 'Sem Descrição', '', ''),
(206, 0, 'Armadura Elemental(M), Calça Elemental(M), Resto de Oriharucon, Resto de Lactolerium, Resto de Oriharucon, Resto de Lactolerium, Calça Embutida(M), Armadura Embutida(M), \r\n\r\nÂmago de Cavalo Equip N, Coral, Âmago de Cavalo Equip B, Ovo de Cavalo Equip B, Classe D, Martelo Assassino, Garra Draconiana, Arco Divino, \r\n\r\nLança do Triunfo, Fúria Divina, Solaris, Mjolnir, Gema da Siren, Pedra do Sábio, Ovo de Cavalo Equip N, Poeira de Oriharucon, \r\n\r\nPoeira de Lactolerium, ', 'Morlock', 'Sem Descrição', '', ''),
(207, 0, 'Elmo Embutido(M), Armadura Embutida(M), Calça Embutida(M), Manoplas Embutidas(M), Botas Embutidas(M), Armadura Embutida(M), Calça Embutida(M), Classe D, \r\n\r\nClasse D, Poeira de Oriharucon, Poeira de Oriharucon, Classe D, Classe D, Classe D, Classe D, Classe D, \r\n\r\nClasse D, Poeira de Lactolerium, Poeira de Lactolerium, Solaris, Martelo Assassino, Mjolnir, Ovo de Cavalo Leve N, Gema da Siren, \r\n\r\nCruz Sagrada, Resto de Oriharucon, Classe D, Remédio da Coragem, Moeda de Ouro 1, Resto de Oriharucon, Ultra Poção de Cura, Resto de Oriharucon, \r\n\r\nResto de Lactolerium, Pedaço do Círc Div Comp, Poeira de Oriharucon, Poeira de Lactolerium, ', 'MorlockAmald', 'Sem Descrição', '', ''),
(208, 0, 'Skytalos, Hermai, Gleipnir, Neorion, Eirenus, Balmung, Skytalos, Hermai, \r\n\r\nGleipnir, Neorion, Eirenus, Skytalos, Hermai, Gleipnir, Neorion, Eirenus, \r\n\r\nPoeira de Lactolerium, Âmago de Andaluz N, Âmago de Andaluz B, Ovo de Andaluz B, Ovo de Andaluz N, ', 'Mulher Kalintz', 'Sem Descrição', '', ''),
(209, 0, 'Calça de Couro Duro(M), Cota de Couro Batido(M), Botas de Águia(M), Botas Lupinas(M), Elmo de Ferro(M), Luvas Vampíricas(M), Chapéu de Metal(M), Lança Curva, \r\n\r\nMoeda de Ouro 1, Âmago de Cav s/Sela N, Broquel de Aço, Safira, Pedra de Beril, Resto de Oriharucon, Pesadelo (N/Grupo), Resto de Lactolerium, \r\n\r\nMedalha Roxa da Lan, Caixa de Montaria(N), Remédio da Coragem, ', 'NewbieDragon', 'Sem Descrição', '', ''),
(210, 0, 'Karikas, Arco Guardião, Karikas, Arco Guardião, Cruz Sagrada, Escudo de Runas, Cruz Sagrada, Escudo de Runas, \r\n\r\nCruz Sagrada, Escudo de Runas, Cruz Sagrada, Escudo de Runas, Armadura Mortal, Túnica Templária, Armadura do Corvo, Armadura Legionária, \r\n\r\nArmadura Mortal, Túnica Templária, Armadura do Corvo, Armadura Legionária, Diamante, Poeira de Oriharucon, Poeira de Lactolerium, ', 'PurpleWorm', 'Sem Descrição', '', ''),
(211, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Pedra de Tectita, Pedra de Tectita, Escritura de Oriharucon, Escritura de Lactolerium, \r\n\r\nPedra da Luz, Pedra do Sábio, Resto de Oriharucon, Resto de Lactolerium, Ovo de Cavalo s/Sela N, Âmago de Cav s/Sela N,', 'Rainha Rubra', 'Sem Descrição', '', ''),
(212, 0, 'Chapéu de Mytril(A), Túnica de Mytril(A), Calça de Mytril(A), Elmo Embutido(A), Armadura Embutida(A), Calça Embutida(A), Manoplas Embutidas(A), Botas Embutidas(A), \r\n\r\nBotas de Mytril(A), Chapéu de Teia(A), Peitoral de Teia(A), Calça de Teia(A), Botas de Teia(A), Elmo Elemental(A), Armadura Elemental(A), Calça Elemental(A), \r\n\r\nManoplas Elementais(A), Botas Elementais(A), Arco Divino, Solaris, Espada Vorpal, Martelo Assassino, Mjolnir, Cajado de Âmbar, \r\n\r\nFúria Divina, Gungnir, Luvas de Mytril(A), Luvas de Mytril(A), Pedaço do Círc Div Comp, Pedaço do Círc Div Comp, Âmago de Andaluz B, Âmago de Andaluz N, \r\n\r\nNetuno, Urano, Venus, Marte, Saturno, Mercúrio, Júpiter, Classe D, \r\n\r\nPedra de Adamantita, \r\n', 'Seguidor Treant', 'Sem Descrição', '', '');
INSERT INTO `drop_list` (`id`, `id_item`, `nome_item`, `nome_mob`, `localizacao`, `dificuldade`, `status`) VALUES
(213, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Pergaminho Selado, Poeira de Oriharucon, Poeira de Lactolerium, Pergaminho Selado, \r\n\r\nSafira, Safira, Safira, Safira, Safira, Poeira de Oriharucon, Poeira de Lactolerium, Classe E, ', 'Serpente Negra', 'Sem Descrição', '', ''),
(214, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nResto de Lactolerium, Resto de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Pedra de Tectita, Pedra de Tectita, Escritura de Oriharucon, Escritura de Lactolerium, \r\n\r\nPedra da Luz, Pedra do Sábio, Resto de Oriharucon, Resto de Lactolerium, Ovo de Cavalo s/Sela N, Âmago de Cav s/Sela N, ', 'Serva Rubra', 'Sem Descrição', '', ''),
(215, 0, 'Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Lactolerium, Resto de Lactolerium, Pedra de Adamantita, Poeira de Oriharucon, Poeira de Oriharucon, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Âmago de Andaluz B, Âmago de Andaluz N, \r\n', 'Servo Amon', 'Sem Descrição', '', ''),
(216, 0, 'Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Resto de Oriharucon, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Poeira de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Resto de Lactolerium, Diamante, Esmeralda, \r\n\r\nCoral, Garnet, Elmo Embutido(A), Chapéu de Mytril(A), Peitoral de Teia(A), Elmo Elemental(A), Botas Embutidas(A), Botas de Mytril(A), \r\n\r\nBotas de Teia(A), Botas Elementais(A), Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Fenrir, Âmago de Pantera Negra, Mjolnir, Moeda de Ouro 1, \r\n\r\nResto de Lactolerium, , Poeira de Lactolerium, Pedra de Adamantita, Concentração, \r\n\r\n', 'Simio Bleg', 'Sem Descrição', '', ''),
(217, 0, '\r\nPoeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Pedra da Luz, Pedra da Luz, Poeira de Lactolerium, Poeira de Lactolerium, \r\n\r\nPoeira de Lactolerium, Pesadelo (N/Grupo), Asa Draconiana, Arco Guardião, Dianus, Foice Platinada, Vingadora, Túnica de Mytril(A), \r\n\r\nTúnica de Mytril(A), Calça de Mytril(A), Calça de Mytril(A), Botas Elementais(A), Botas Elementais(A), Botas de Teia(A), Botas de Teia(A), Calça de Teia(A), \r\n\r\nCalça de Teia(A), Braçadeira de Teia(A), Braçadeira de Teia(A), Armadura Elemental(A), Armadura Elemental(A), Botas Embutidas(A), Botas Embutidas(A), Manoplas Elementais(A), \r\n\r\nManoplas Elementais(A), Peitoral de Teia(A), Peitoral de Teia(A), Âmago de Unisus, Ovo de Grifo, ', 'Simio Milenar', 'Sem Descrição', '', ''),
(218, 0, 'Elmo Embutido(A), Chapéu de Mytril(A), Elmo Elemental(A), Chapéu de Teia(A), Âmago de Cav s/Sela N, Amuleto Místico, Fúria Divina, Fúria Divina, \r\n\r\nFúria Divina, Escudo de Runas, Fúria Divina, Cristal III, Poeira de Oriharucon, Poeira de Lactolerium, ', 'SiverHydra', 'Sem Descrição', '', ''),
(219, 0, 'Bola de Neve, Galho, Freixo de Feno, Chapéu, Cenoura, Bola de Neve, Ovo Dente de Sabre, Pedra de Beril, \r\n\r\nKit de Cura (10 XG.), Manoplas Flamejantes, Manoplas Guardiãs, Botas Flamejantes, Botas Guardiãs, Manoplas Flamejantes, Manoplas Guardiãs, Botas Flamejantes, \r\n\r\nBotas Guardiãs, Pedra da Luz, Classe E(P), Moeda de Ouro 1, Poeira de Oriharucon, Poeira de Lactolerium, Calça Mortal, Olho do Carbunkle, \r\n\r\nCalça Mortal, ', 'SnowfieldWolf', 'Sem Descrição', '', ''),
(220, 0, 'Hophlon, Botas Rake, Calça Rake, Botas da Destruição, Calça da Destruição, Botas Guardiãs, Calça Guardiã, Calça Guardiã, \r\n\r\nCalça da Destruição, Botas da Destruição, Classe E, Pedra da Luz, Poeira de Oriharucon, Âmago de Andaluz B, Âmago de Andaluz N, ', 'Soldado Amon', 'Sem Descrição', '', ''),
(221, 0, 'Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Poeira de Lactolerium, Concentração, Alma da Fênix, Barra de Prata(50Mi), Força Espectral, ', 'Sombra Negra', '', '', ''),
(222, 0, 'Botas Embutidas(M), Botas de Mytril(M), Botas de Teia(M), Botas Elementais(M), Manoplas Douradas(Le), Luvas de Concha(Le), Manoplas de Osso(Le), Braçadeira de Combate(Le), \r\n\r\nResto de Oriharucon, Resto de Lactolerium, Manoplas Embutidas(M), Luvas de Mytril(M), Manoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), \r\n\r\nManoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), Manoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), \r\n\r\nManoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(A), Luvas de Mytril(A), Manoplas Elementais(A), Braçadeira de Teia(M), Botas Embutidas(M), Botas de Mytril(M), \r\n\r\nBotas de Teia(M), Botas Elementais(M), Gema da Siren, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Taron', 'Sem Descrição', '', ''),
(223, 0, 'Gram, Luna, Martelo Dragão, Martelo Psíquico, Gungnir, Cajado de Âmbar, Olho do Carbunkle, Arco Élfico, \r\n\r\nPresas de Behemoth, Lança Relâmpago, Poeira de Lactolerium, Ankh da Justiça, Âmago de Fenrir, Ovo de Fenrir, ', 'Taron Assassino', 'Sem Descrição', '', ''),
(224, 0, 'Botas Embutidas(M), Botas de Mytril(M), Botas de Teia(M), Botas Elementais(M), Manoplas Douradas(Le), Luvas de Concha(Le), Manoplas de Osso(Le), Braçadeira de Combate(Le), \r\n\r\nResto de Oriharucon, Resto de Lactolerium, Manoplas Embutidas(M), Luvas de Mytril(M), Manoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), \r\n\r\nManoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), Manoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(M), Luvas de Mytril(M), \r\n\r\nManoplas Elementais(M), Braçadeira de Teia(M), Manoplas Embutidas(A), Luvas de Mytril(A), Manoplas Elementais(A), Braçadeira de Teia(M), Botas Embutidas(M), Botas de Mytril(M), \r\n\r\nBotas de Teia(M), Botas Elementais(M), Gema da Siren, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Tauron', 'Sem Descrição', '', ''),
(225, 0, 'Pedra do Sábio, Pedra de Tectita, Pedra de Adamantita, ', 'Tauron Agmo', 'Sem Descrição', '', ''),
(226, 0, 'Treant', 'Treant', 'Sem Descrição', '', ''),
(227, 0, 'Defesa contra Sagrado, Espada Vorpal, Mjolnir, Espada Vorpal, Mjolnir, Calça Anã(Le), Calça Conjuradora(Le), Calça Aeon(Le), \r\n\r\nCalça da Natureza(Le), Calça Anã(Le), Calça Conjuradora(Le), Calça Embutida(M), Calça de Mytril(M), Calça Elemental(M), Calça de Teia(M), Armadura Embutida(A), \r\n\r\nTúnica de Mytril(A), Armadura Elemental(A), Peitoral de Teia(A), Elmo Embutido(A), Chapéu de Mytril(A), Elmo Elemental(A), Chapéu de Teia(A), Garnet, \r\n\r\nPoeira de Oriharucon, Poeira de Lactolerium, ', 'Treant', '', '', ''),
(228, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Pedra de Adamantita, Arco Guardião, Asa Draconiana, Dianus, Foice Platinada, Vingadora, \r\n\r\nClasse E, Demolidor Celestial, Pedra Espiritual, Pedra Espiritual, Karikas, Força Eterna, Cajado Caótico, Éden, \r\n\r\nAnkh da Justiça, Ankh da Eternidade, Ankh da Glória, Amuleto Místico, Amuleto Místico, Amuleto Místico, Brinco de Athena, Brinco de Titã, \r\n\r\nBrinco de Zeus, Brinco de Hecate, Brinco de Hercules, Colar de Mana, Colar da Constituição, Colar Mágico, Colar da Força, Escudo de Runas, \r\n\r\nEscudo do Guardião, Armadura do Corvo, Calça do Corvo, Manoplas do Corvo, Botas do Corvo, Armadura Mortal, Calça Mortal, Monaplas Mortais, \r\n\r\nBotas Mortais, Túnica Templária, Calça Templária, Manoplas Templárias, Botas Templárias, Armadura Legionária, Calça Legionária, Manoplas Legionárias, \r\n\r\nBotas Legionárias, Pedra de Adamantita, Ovo de Fenrir, Ovo de Andaluz N, Ovo de Andaluz B, Arma de Treant, ', 'Treant Amald', 'Sem Descrição', '', ''),
(229, 0, 'Cenoura, Chapéu, Freixo de Feno, Galho, Bola de Neve, Bola de Neve, Resto de Lactolerium, Resto de Lactolerium, \r\n\r\nResto de Lactolerium, Ankh da Justiça, Manoplas da Destruição, Manoplas Rake, Manoplas da Destruição, Manoplas Rake, Classe E, Pedra da Luz, \r\n\r\nPedra da Luz, Manoplas da Destruição, Manoplas Rake, Manoplas da Destruição, Manoplas Rake, Poeira de Lactolerium, Fúria Divina, Calça Elemental(A), \r\n\r\nMoeda de Ouro 1, Poeira de Oriharucon, Armadura Mortal, Cajado de Âmbar, Barra de Prata(10Mi), Armadura Mortal, ', 'Troll de Gelo', 'Sem Descrição', '', ''),
(230, 0, 'Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Âmago de Andaluz N, Pergaminho Selado, Âmago de Andaluz B, \r\n\r\nÂmago de Unicórnio, Âmago de Fenrir, Alma do Unicórnio, Ressurreição, Concentração, Muro de Espinhos, Ressurreição, Concentração, \r\n\r\nMuro de Espinhos, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Concentração, Pedra da Fúria [3], \r\n\r\nÂmago de Andaluz B, Emblema da Proteção, Pedra de Adamantita, Pedra da Fúria [3], Âmago de Tigre de Fogo, Força Espectral,', 'Valkyrier', 'Sem Descrição', '', ''),
(231, 0, '\r\nElmo Legionário, Armadura Legionária, Calça Legionária, Manoplas Legionárias, Botas Legionárias, Karikas, Força Eterna, Cajado Caótico, \r\n\r\nÉden, Demolidor Celestial, Cajado Caótico, Classe E(P), Elmo Legionário, Armadura Legionária, Calça Legionária, Manoplas Legionárias, \r\n\r\nBotas Legionárias, Elmo Legionário, Armadura Legionária, Calça Legionária, Manoplas Legionárias, Botas Legionárias, Karikas, Força Eterna, \r\n\r\nCajado Caótico, Éden, Demolidor Celestial, Karikas, Força Eterna, Éden, Demolidor Celestial, Moeda de Ouro 1, \r\n\r\nMuro de Espinhos, Ovo de Andaluz B, Âmago de Pégasus, Ovo de Pegasus, ', 'Valkyrie Rosen', 'Sem Descrição', '', ''),
(232, 0, 'Elmo Templário, Túnica Templária, Calça Templária, Manoplas Templárias, Botas Templárias, Asa Draconiana, Arco Guardião, Dianus, \r\n\r\nFoice Platinada, Vingadora, Demolidor Celestial, Vingadora, Classe E(P), Gungnir, Força Eterna, Hermai, \r\n\r\nÂmago de Fenrir, Elmo Templário, Túnica Templária, Calça Templária, Manoplas Templárias, Botas Templárias, Elmo Templário, Túnica Templária, \r\n\r\nCalça Templária, Manoplas Templárias, Botas Templárias, Escudo do Guardião, Pedra do Sábio, Esmeralda, Pedra da Luz, Vingadora, \r\n\r\nAsa Draconiana, Arco Guardião, Dianus, Foice Platinada, Moeda de Ouro 1, Ankh da Glória, Concentração, Ressurreição, \r\n\r\nÂmago de Unisus, Ovo de Unisus, Barra de Mithril (Atq.Mágico), ', 'Valkyrie Tina', 'Sem Descrição', '', ''),
(233, 0, 'Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Âmago de Andaluz N, Pergaminho Selado, Âmago de Andaluz B, \r\n\r\nÂmago de Unicórnio, Âmago de Fenrir, Alma do Unicórnio, Ressurreição, Concentração, Muro de Espinhos, Ressurreição, Concentração, \r\n\r\nMuro de Espinhos, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Fenrir, Pergaminho Selado, Concentração, Âmago de Andaluz B, \r\n\r\nEmblema da Proteção, Pedra de Adamantita, Pedra da Fúria [3], Âmago de Tigre de Fogo, Força Espectral, ', 'Valquiria', 'Sem Descrição', '', ''),
(234, 0, 'Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, Âmago de Cavalo Equip N, Âmago de Cavalo Equip B, \r\n\r\nFoice Platinada, Arco Guardião, Cajado Caótico, Asa Draconiana, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Andaluz N, Âmago de Andaluz B, \r\n\r\nÂmago de Andaluz N, Âmago de Andaluz B, Âmago de Andaluz N, Âmago de Andaluz B, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, \r\n\r\nÂmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Unicórnio, Âmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, \r\n\r\nÂmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, Âmago de Pégasus, Âmago de Grifo Sang, Âmago de Grifo Sang, Âmago de Grifo Sang, Moeda de Ouro 1, \r\n\r\nÂmago de Grifo Sang, Escudo do Guardião, Hophlon, Concentração, Força Espectral, \r\n', 'Verid', 'Sem Descrição', '', ''),
(235, 0, 'Karikas, Arco Guardião, Karikas, Arco Guardião, Cruz Sagrada, Escudo de Runas, Cruz Sagrada, Escudo de Runas, \r\n\r\nCruz Sagrada, Escudo de Runas, Cruz Sagrada, Escudo de Runas, Armadura Mortal, Túnica Templária, Armadura do Corvo, Armadura Legionária, \r\n\r\nArmadura Mortal, Túnica Templária, Armadura do Corvo, Armadura Legionária, Diamante, Poeira de Oriharucon, Poeira de Lactolerium, ', 'Verme', 'Sem Descrição', '', ''),
(236, 0, 'Poeira de Lactolerium, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Oriharucon, Poeira de Lactolerium, Poeira de Lactolerium, Pedra de Adamantita, Ressurreição, \r\n', 'Verme Agmo', 'Sem Descrição', '', '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `troca_bau` int(1) NOT NULL,
  `logado_premiado` int(1) NOT NULL,
  `loja_premiada` int(1) NOT NULL,
  `double_exp` int(1) NOT NULL,
  `quiz_pergunta` int(1) NOT NULL,
  `boss_drop` int(1) NOT NULL,
  `guerra_noatun` int(1) NOT NULL,
  `guerra_rvr` int(1) NOT NULL,
  `guerra_cidade` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `eventos`
--

INSERT INTO `eventos` (`id`, `troca_bau`, `logado_premiado`, `loja_premiada`, `double_exp`, `quiz_pergunta`, `boss_drop`, `guerra_noatun`, `guerra_rvr`, `guerra_cidade`) VALUES
(1, 1, 0, 0, 0, 1, 1, 1, 1, 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `evento_divulgacao`
--

CREATE TABLE `evento_divulgacao` (
  `id` int(11) NOT NULL,
  `login` varchar(20) NOT NULL,
  `link` varchar(255) NOT NULL,
  `categoria` varchar(30) NOT NULL,
  `pontos` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `evento_divulgacao`
--

INSERT INTO `evento_divulgacao` (`id`, `login`, `link`, `categoria`, `pontos`) VALUES
(1, 'admin', 'hgttps:///asdfasdfasdfasd', 'facebook', 4);

-- --------------------------------------------------------

--
-- Estrutura da tabela `guild_pvp`
--

CREATE TABLE `guild_pvp` (
  `id` int(10) NOT NULL,
  `guild_img1` varchar(300) NOT NULL,
  `guild_nome1` varchar(40) NOT NULL,
  `guild_img2` varchar(300) NOT NULL,
  `guild_nome2` varchar(40) NOT NULL,
  `data` varchar(30) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `guild_pvp`
--

INSERT INTO `guild_pvp` (`id`, `guild_img1`, `guild_nome1`, `guild_img2`, `guild_nome2`, `data`, `status`) VALUES
(2, 'http://localhost/SITE%20TOW%20ONLINE/new/guilds/img_guilds/b01000000.bmp', 'SONIC', 'http://localhost/SITE%20TOW%20ONLINE/new/guilds/img_guilds/b03000036.bmp', 'PANDORE', '24/06/2018 : 14:30:00', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `historico_compra`
--

CREATE TABLE `historico_compra` (
  `id` int(10) NOT NULL,
  `login` varchar(15) NOT NULL,
  `nome_item` varchar(50) NOT NULL,
  `valor_item` int(10) NOT NULL,
  `date` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `noticias`
--

CREATE TABLE `noticias` (
  `id` int(10) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `texto` varchar(300) NOT NULL,
  `categoria` int(2) NOT NULL,
  `imagem` varchar(999) NOT NULL,
  `data` varchar(30) NOT NULL,
  `postador` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `noticias`
--

INSERT INTO `noticias` (`id`, `titulo`, `texto`, `categoria`, `imagem`, `data`, `postador`) VALUES
(21, 'Novo Site', 'Olá, estamos com um novo site.\r\ncaso tenha problema para logar entre em contato com o suporte para ser feito o resgate do seu login do site anterior\r\nAtenciosamente Equipe ARCH', 3, 'https://i.ibb.co/B26ztcz/IMG.jpg', '04/02/2023', 'ROOH'),
(22, 'Novo sistema de Ranking', 'Novo sistema de ranking funciona da seguinte forma:\r\ncada refinação que seu equipamento tiver dará certa quantidade de pontos score.\r\nSendo assim cada parte do set refinado + o seu level divido por 8 será o resultado final do seu score para o ranking\r\nmais os  pontos bônus da Evolução.\r\n\r\n', 1, 'https://i.ibb.co/B26ztcz/IMG.jpg', '04/02/2023', 'ROOH'),
(23, 'Nova Promoção Donate', 'Olá, preparamos novas premiações para os contribuidores.\r\nacesse sua conta e do seu lado direito clicando sobre seu nick\r\nvá até minha conta e donatar e confira os brindes\r\nObs: Quem nao conseguir logar deve entrar em contato com o suporte para resgatar sua conta do site antigo.\r\nAtenciosamente \r\nWC', 1, 'https://i.ibb.co/B26ztcz/IMG.jpg', '04/02/2023', 'ROOH'),
(24, 'Drop de GOLD ás 23:59 HOJE!', 'Olá jogadores, Boa noite\r\nSerá disponibilizado a vocês jogadores hoje as 23:59 drop GLOBAL em todos os monstro do continente do jogo wyd arch, aproveitem, será por 24h, será finalizado amanhã as 23:59.\r\n\r\nQualquer dúvida, entrem em contato na página do facebook:\r\nhttps://www.facebook.com/wydarch', 2, 'https://i.ibb.co/B26ztcz/IMG.jpg', '04/02/2023', 'ROOH');

-- --------------------------------------------------------

--
-- Estrutura da tabela `pagseguro`
--

CREATE TABLE `pagseguro` (
  `id` int(10) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `valor` varchar(20) NOT NULL,
  `wcoins_qtd` int(10) NOT NULL,
  `premium1` varchar(100) NOT NULL,
  `premium2` varchar(100) NOT NULL,
  `token_pag` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `pincode`
--

CREATE TABLE `pincode` (
  `id` int(10) NOT NULL,
  `usuario` varchar(10) NOT NULL,
  `pincode` varchar(50) NOT NULL,
  `valor` varchar(10) NOT NULL,
  `wcoins` int(20) NOT NULL,
  `data` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `pincode`
--

INSERT INTO `pincode` (`id`, `usuario`, `pincode`, `valor`, `wcoins`, `data`) VALUES
(1, 'roo12', '6901-65-1075-5365', '100,00', 500, '04/02/2023 : 22:15:2'),
(2, 'ADMIN', '12345asdasda', '10', 1000, '12/11');

-- --------------------------------------------------------

--
-- Estrutura da tabela `ranking`
--

CREATE TABLE `ranking` (
  `id` int(255) NOT NULL,
  `id_rank` int(10) NOT NULL,
  `nome` varchar(16) NOT NULL,
  `classe` varchar(20) NOT NULL,
  `evolucao` varchar(10) NOT NULL,
  `level` int(10) NOT NULL,
  `guild` varchar(20) NOT NULL,
  `reino` varchar(10) NOT NULL,
  `resets` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `ranking`
--

INSERT INTO `ranking` (`id`, `id_rank`, `nome`, `classe`, `evolucao`, `level`, `guild`, `reino`, `resets`) VALUES
(3266, 104, 'CanetaAzul', '1', '1', 66, '0', '0', 0),
(3267, 156, 'EventoSSS', '2', '1', 100, '0', '0', 0),
(3291, 0, 'WYDARCH-', '1', '1', 1, '0', '0', 0),
(3299, 429, 'LordMv', '1', '1', 269, '0', '0', 0),
(3338, 637, 'Scollter', '1', '1', 399, '0', '7', 0),
(3339, 44, 'Tomato', '0', '1', 21, '0', '0', 0),
(3454, 2643, 'swoRd', '2', '2', 191, '0', '0', 0),
(3545, 505, 'Arya', '1', '1', 288, '0', '0', 0),
(3674, 0, 'ALOLET', '1', '1', 0, '0', '0', 0),
(3695, 613, 'PozeDoRodo', '2', '1', 350, '0', '8', 0),
(3752, 626, 'matador', '0', '1', 350, '14', '8', 0),
(3823, 322, 'Scoby', '3', '1', 190, '0', '0', 0),
(3956, 57, 'Magnifc', '0', '1', 25, '0', '0', 0),
(4072, 516, 'Revy', '3', '1', 296, '0', '0', 0),
(4232, 570, '-TaCaPeSaDo', '2', '1', 331, '0', '7', 0),
(4236, 0, 'lkjhj', '2', '1', 0, '0', '0', 0),
(4473, 0, 'Lixeira', '2', '1', 0, '0', '0', 0),
(4475, 0, '-BAU-', '2', '1', 0, '0', '0', 0),
(4483, 0, 'asdasdaf', '1', '1', 0, '0', '0', 0),
(4499, 0, 'Yetzirola', '2', '1', 0, '0', '0', 0),
(4502, 0, 'sdsdfsd', '2', '1', 0, '0', '0', 0),
(4512, 0, 'asdadw', '2', '1', 0, '0', '0', 0),
(4518, 637, 'Lupercalia', '0', '1', 399, '0', '7', 0),
(4522, 406, 'Luper', '1', '1', 244, '0', '0', 0),
(4771, 168, 'fghdg', '3', '1', 100, '0', '0', 0),
(4846, 78, 'S2VannyS2', '3', '1', 53, '0', '0', 0),
(5122, 325, 'ByPrincipe', '3', '1', 203, '0', '0', 0),
(5199, 621, 'Killer', '3', '1', 350, '0', '0', 0),
(5286, 212, '-I-KaMuI-I-', '1', '1', 115, '0', '0', 0),
(5288, 28, 'asdasdaq', '3', '1', 22, '0', '0', 0),
(5337, 371, 'JOHN-JOHN', '3', '1', 212, '0', '0', 0),
(5366, 6, 'PescadorxD', '3', '1', 0, '0', '0', 0),
(5453, 458, 'CucaBeludo', '1', '1', 266, '0', '0', 0),
(5488, 221, 'Priest', '1', '1', 143, '0', '0', 0),
(5518, 650, 'Bm-Invok', '2', '1', 398, '0', '7', 0),
(5718, 612, 'Danidelas', '2', '1', 350, '0', '8', 0),
(5808, 0, 'PADAWAN', '2', '1', 6, '0', '0', 0),
(5832, 60, 'SeuCuca1', '3', '1', 35, '0', '0', 0),
(5875, 55, 'SUPORTE-', '2', '1', 34, '0', '0', 0),
(5884, 143, 'Amulet1', '1', '1', 93, '0', '0', 0),
(5966, 441, 'REIZINH0', '0', '1', 255, '0', '0', 0),
(5984, 0, 'SeuCuca2', '3', '1', 0, '0', '0', 0),
(6151, 67, 'Bm-Louco', '2', '1', 34, '0', '0', 0),
(6254, 289, 'Fheer', '0', '1', 162, '0', '0', 0),
(6336, 624, 'Oliver', '2', '1', 359, '0', '7', 0),
(6384, 71, 'BM-ANJO', '2', '1', 42, '0', '0', 0),
(6463, 566, 'KingDestiny', '3', '1', 320, '0', '7', 0),
(6536, 351, 'eroscops', '2', '1', 200, '0', '0', 0),
(6553, 0, 'Sombra', '2', '1', 3, '0', '0', 0),
(6554, 281, 'Fear', '1', '1', 171, '0', '0', 0),
(6669, 0, '-PQ-', '2', '1', 0, '0', '0', 0),
(6767, 507, 'HT-CRIA', '3', '1', 294, '0', '0', 0),
(6768, 504, 'HT-FOrte', '3', '1', 294, '0', '0', 0),
(6769, 529, 'Tk-Hero', '0', '1', 310, '0', '0', 0),
(6771, 502, 'HT-BOY', '3', '1', 294, '0', '0', 0),
(6779, 158, 'solen', '3', '1', 100, '0', '0', 0),
(6781, 186, 'gjhjghjh', '3', '1', 107, '0', '0', 0),
(6786, 168, 'trhgfd', '3', '1', 100, '0', '0', 0),
(6800, 183, 'adawde', '3', '1', 104, '0', '0', 0),
(6804, 186, 'asdsadasd', '3', '1', 105, '0', '0', 0),
(6806, 186, 'sadasd', '3', '1', 105, '0', '0', 0),
(6808, 184, 'sfsfsfsfd', '3', '1', 105, '0', '0', 0),
(6814, 186, 'asdasdasd', '3', '1', 105, '0', '0', 0),
(6820, 186, 'asdsfd', '3', '1', 106, '0', '0', 0),
(6849, 196, 'asdasdassa', '3', '1', 118, '0', '0', 0),
(6859, 197, 'aaadsdas', '3', '1', 118, '0', '0', 0),
(6862, 197, 'dfgdfdf', '3', '1', 117, '0', '0', 0),
(6883, 199, 'sdfdsf', '3', '1', 118, '0', '0', 0),
(6887, 196, 'weas', '3', '1', 119, '0', '0', 0),
(6892, 212, 'adasdsd', '3', '1', 120, '0', '0', 0),
(6904, 73, 'DeiaaS2', '3', '1', 40, '0', '0', 0),
(6946, 13, 'scolltnub2', '3', '1', 8, '0', '0', 0),
(6953, 63, 'ANJOOOOOOOOO', '1', '1', 34, '0', '0', 0),
(6957, 58, 'PESCADOR', '1', '1', 38, '0', '0', 0),
(6960, 219, 'MaMuTi4', '3', '1', 129, '0', '0', 0),
(6963, 225, 'MaMuTi3', '3', '1', 129, '0', '0', 0),
(6970, 219, 'MaMuTi1', '3', '1', 129, '0', '0', 0),
(7001, 524, 'graudabau', '3', '1', 296, '0', '0', 0),
(7046, 152, 'FireBlack', '1', '1', 94, '0', '0', 0),
(7189, 0, 'Limonte', '0', '1', 3, '0', '0', 0),
(7204, 0, 'ClasseD', '3', '1', 0, '0', '0', 0),
(7207, 0, 'dasxasd', '1', '1', 0, '0', '0', 0),
(7234, 546, 'Dropiz', '2', '1', 319, '0', '0', 0),
(7241, 536, 'Bloodzinha', '1', '1', 320, '0', '0', 0),
(7244, 312, 'LeozinFM', '1', '1', 194, '0', '0', 0),
(7280, 56, 'LOJINHAS', '1', '1', 38, '0', '0', 0),
(7311, 443, 'MORTE', '2', '1', 255, '0', '0', 0),
(7448, 2754, 'SouGoku', '3', '2', 202, '0', '7', 0),
(7488, 699, 'Thor', '0', '1', 399, '0', '8', 0),
(7519, 0, 'Legendary', '2', '1', 0, '0', '0', 0),
(7576, 451, 'Oliveira', '1', '1', 257, '0', '0', 0),
(7632, 52, 'BANCO', '2', '1', 34, '0', '0', 0),
(7633, 606, 'SiriusBlack', '2', '1', 354, '0', '8', 0),
(7656, 486, '178714744611', '3', '1', 285, '0', '0', 0),
(7705, 575, 'ChoraProADM', '3', '1', 331, '0', '7', 0),
(7810, 340, 'Stax', '1', '1', 204, '0', '0', 0),
(7860, 0, 'adsada', '3', '1', 3, '0', '0', 0),
(8193, 156, 'Estrupador', '2', '1', 100, '0', '0', 0),
(8229, 637, 'Yetzirah', '2', '1', 399, '0', '8', 0),
(8279, 78, 'tk-du-mal', '0', '1', 47, '0', '0', 0),
(8350, 695, 'ScoobyDow', '1', '1', 399, '0', '7', 0),
(8576, 437, 'BM-Edu', '2', '1', 246, '0', '0', 0),
(8577, 614, 'DruidaMaluko', '2', '1', 358, '12', '7', 0),
(8578, 2582, 'Eduanimex', '3', '2', 157, '0', '0', 0),
(8579, 586, 'SAMU-192', '1', '1', 350, '0', '0', 0),
(8640, 0, 'SETARCH', '2', '1', 0, '0', '0', 0),
(8641, 0, 'ARCHY', '0', '1', 0, '0', '0', 0),
(8789, 216, '-WyD-', '3', '1', 115, '0', '0', 0),
(9035, 458, 'Hiazai', '0', '1', 259, '0', '8', 0),
(9036, 3, 'FrozeN', '1', '1', 0, '0', '0', 0),
(9037, 0, 'HIHIHI', '3', '1', 0, '0', '0', 0),
(9258, 52, 'GoldWhey', '2', '1', 34, '0', '0', 0),
(9361, 64, 'KAMIKASE', '3', '1', 32, '0', '0', 0),
(9509, 52, 'ronaldinho', '0', '1', 34, '0', '0', 0),
(9514, 0, 'dsadsadsadsa', '1', '1', 3, '0', '0', 0),
(9521, 0, 'dasdsad', '2', '1', 0, '0', '0', 0),
(9526, 0, 'dsadsadas', '2', '1', 0, '0', '0', 0),
(9555, 0, '-BloodLoja', '1', '1', 0, '0', '0', 0),
(9647, 623, 'Maya', '1', '1', 359, '17', '8', 0),
(9797, 626, 'Sunburn', '0', '1', 350, '0', '7', 0),
(9879, 666, 'Unintended', '1', '1', 379, '0', '0', 0),
(9881, 509, 'Animate', '1', '1', 293, '0', '0', 0),
(9892, 459, 'Sir-Sirios', '2', '1', 264, '14', '8', 0),
(10037, 355, 'Spark', '3', '1', 203, '0', '0', 0),
(10038, 609, 'VulgoGAMBIT', '1', '1', 350, '12', '7', 0),
(10040, 329, 'VulgoCROMADO', '2', '1', 190, '0', '0', 0),
(10261, 598, 'BOYS', '2', '1', 350, '0', '0', 0),
(10262, 611, 'ElyJhow', '1', '1', 354, '0', '0', 0),
(10263, 615, 'l-Doown-l', '3', '1', 355, '0', '0', 0),
(10303, 604, 'ANJO', '1', '1', 350, '0', '0', 0),
(10316, 515, '-oTal', '0', '1', 290, '0', '0', 0),
(10317, 494, 'Monstraoo', '1', '1', 283, '0', '0', 0),
(10471, 546, 'FazQuest', '3', '1', 340, '0', '8', 0),
(10568, 347, 'EV3NT', '3', '1', 195, '0', '0', 0),
(10633, 2507, 'HT-SHEIK', '3', '2', 108, '0', '0', 0),
(10640, 2908, 'Hemi', '1', '2', 350, '17', '8', 0),
(10670, 64, 'ABSINTH', '1', '1', 35, '0', '0', 0),
(10753, 151, 'HaKu', '3', '1', 90, '0', '0', 0),
(10792, 2565, 'Lucaooo', '0', '2', 148, '19', '0', 0),
(10832, 0, 'WillyI', '1', '1', 0, '0', '0', 0),
(10893, 589, '-Hisoka-', '0', '1', 354, '0', '8', 0),
(10942, 610, '-OMEGA-', '1', '1', 350, '14', '8', 0),
(11018, 614, 'Sev7n', '0', '1', 350, '0', '0', 0),
(11165, 653, 'zLove', '1', '1', 379, '0', '7', 0),
(11166, 508, 'FuriaNegra', '2', '1', 290, '0', '7', 0),
(11173, 159, 'Humildade', '1', '1', 102, '0', '0', 0),
(11182, 644, 'zFireLove', '2', '1', 399, '0', '7', 0),
(11235, 325, 'Hakku', '3', '1', 190, '0', '0', 0),
(11237, 334, 'Ashketchum', '0', '1', 190, '0', '0', 0),
(11258, 360, 'Chicorita', '3', '1', 207, '0', '0', 0),
(11273, 2903, 'bANNN', '3', '2', 339, '19', '7', 0),
(11274, 2782, 'EckO-', '1', '2', 285, '0', '7', 0),
(11286, 360, 'EnduxBR', '1', '1', 203, '0', '0', 0),
(11323, 0, 'Willy01', '1', '1', 0, '0', '0', 0),
(11375, 605, 'Bran', '2', '1', 350, '17', '8', 0),
(11389, 3010, '-vT-', '3', '2', 378, '17', '8', 0),
(11457, 325, 'MEGAZORD', '0', '1', 200, '0', '0', 0),
(11527, 604, 'bebezinha', '3', '1', 347, '0', '0', 0),
(11528, 685, 'bebezao', '2', '1', 384, '0', '8', 0),
(11529, 2818, 'Bebezona', '1', '2', 301, '0', '8', 0),
(11601, 26, 'HUNTERZ', '3', '1', 18, '0', '0', 0),
(11602, 556, 'JOSC', '3', '1', 313, '0', '8', 0),
(11603, 555, 'JOSC1', '1', '1', 320, '0', '0', 0),
(11606, 334, 'R43M', '2', '1', 190, '0', '0', 0),
(11632, 372, 'KasTieL', '0', '1', 200, '0', '0', 0),
(11693, 89, 'Trustx', '0', '1', 53, '0', '0', 0),
(11711, 52, 'asdasd12', '0', '1', 34, '0', '0', 0),
(11732, 305, 'Splinter', '1', '1', 175, '0', '0', 0),
(11819, 0, 'ArreTadO', '0', '1', 0, '0', '0', 0),
(12140, 567, 'BlooDuVini', '1', '1', 334, '0', '0', 0),
(12201, 13, 'BetaoDoPao', '3', '1', 11, '0', '0', 0),
(12202, 559, 'Foema', '1', '1', 315, '0', '0', 0),
(12208, 511, 'Keldnner', '0', '1', 293, '0', '0', 0),
(12385, 6, 'ewqeqw', '2', '1', 3, '0', '0', 0),
(12388, 321, 'ZabuzaMomoch', '0', '1', 182, '0', '0', 0),
(12390, 609, 'Gynjoss', '3', '1', 350, '19', '7', 0),
(12420, 0, '-Boot-', '1', '1', 0, '0', '0', 0),
(12487, 0, 'kirito', '2', '1', 0, '0', '0', 0),
(12533, 2804, 'KairaN', '1', '2', 293, '0', '0', 0),
(12626, 421, 'TesteUp1', '0', '1', 254, '0', '0', 0),
(12717, 138, 'AKATSUKI', '3', '1', 80, '0', '0', 0),
(12901, 611, '-AngLe', '0', '1', 350, '0', '8', 0),
(12907, 349, 'ATLAS-PPL', '0', '1', 193, '0', '0', 0),
(12941, 690, 'BloodAssasin', '1', '1', 393, '0', '7', 0),
(12946, 569, 'SrPescador', '1', '1', 332, '18', '0', 0),
(12969, 0, 'xDxD', '2', '1', 0, '0', '0', 0),
(12971, 0, 'Itens', '2', '1', 0, '0', '0', 0),
(12990, 533, 'DRAG0N-FENIX', '3', '1', 302, '0', '7', 0),
(12992, 462, 'WOLF-BLACK', '2', '1', 254, '0', '0', 0),
(13025, 0, 'joiuas-', '0', '1', 0, '0', '0', 0),
(13037, 518, 'DaniDrop', '2', '1', 302, '0', '8', 0),
(13038, 2821, 'Christian', '0', '2', 340, '0', '7', 0),
(13055, 701, 'Sr007', '2', '1', 399, '16', '0', 0),
(13168, 0, 'ARCH-BM', '2', '1', 0, '0', '0', 0),
(13177, 644, '3l3m3n70S', '1', '1', 399, '0', '0', 0),
(13231, 0, 'BAUS2', '1', '1', 0, '0', '0', 0),
(13346, 2991, 'MvPerfects', '0', '2', 360, '19', '7', 0),
(13358, 581, 'FODASTICO', '2', '1', 322, '14', '8', 0),
(13398, 464, 'TESTEUP', '0', '1', 272, '0', '0', 0),
(13411, 3016, 'NightCrawler', '0', '2', 379, '19', '7', 0),
(13418, 645, 'Blood', '1', '1', 375, '0', '7', 0),
(13436, 476, 'P3RU4N0', '2', '1', 267, '0', '0', 0),
(13440, 686, 'SeuLunga', '1', '1', 399, '0', '0', 0),
(13468, 489, 'Dani-Lima', '3', '1', 275, '14', '8', 0),
(13471, 2921, 'DaniLima', '1', '2', 356, '19', '7', 0),
(13782, 52, 'Popozuda', '1', '1', 35, '0', '0', 0),
(13812, 538, '-BlOoDs', '1', '1', 300, '0', '0', 0),
(13973, 0, 'khasd', '2', '1', 0, '0', '0', 0),
(13974, 3005, 'SanMelioDaS', '3', '2', 369, '19', '7', 0),
(14031, 637, 'WsFShadoW', '3', '1', 399, '0', '8', 0),
(14032, 0, 'FM-Ate1', '1', '1', 0, '0', '0', 0),
(14093, 84, 'Simbora', '2', '1', 53, '0', '0', 0),
(14121, 366, 'TopADo', '2', '1', 200, '0', '0', 0),
(14154, 431, 'PURPURINA', '0', '1', 260, '0', '0', 0),
(14170, 604, 'FONZI', '1', '1', 350, '0', '7', 0),
(14171, 542, 'JASON', '0', '1', 310, '0', '7', 0),
(14190, 0, 'scsd', '2', '1', 0, '0', '0', 0),
(14252, 352, 'Alexander', '3', '1', 207, '0', '0', 0),
(14255, 26, 'DropNosso', '3', '1', 19, '0', '0', 0),
(14257, 339, 'Summoner', '2', '1', 197, '0', '0', 0),
(14278, 3015, '-Zeus-', '2', '2', 372, '0', '7', 0),
(14279, 731, 'Bahu-', '2', '1', 399, '0', '8', 0),
(14283, 2910, 'Lothbrok', '1', '2', 350, '19', '7', 0),
(14340, 3015, 'felps', '3', '2', 374, '19', '7', 0),
(14342, 433, '22222222', '1', '1', 251, '0', '0', 0),
(14351, 644, 'Heineken', '3', '1', 356, '0', '7', 0),
(14447, 700, 'OMEGA-TK', '0', '1', 399, '14', '8', 0),
(14479, 312, 'Piroca', '0', '1', 179, '0', '0', 0),
(14491, 371, 'EuMesmo', '2', '1', 200, '0', '0', 0),
(14514, 2835, 'Inail', '3', '2', 311, '12', '0', 0),
(14535, 640, 'Showbiz', '2', '1', 355, '0', '7', 0),
(14562, 0, 'DIVERSOS', '1', '1', 0, '0', '0', 0),
(14577, 0, 'PdrsArch', '2', '1', 0, '0', '0', 0),
(14585, 2795, 'SocaNela', '3', '2', 321, '19', '7', 0),
(14771, 0, '-Glove-', '1', '1', 0, '0', '0', 0),
(14788, 0, '-Light-', '1', '1', 0, '0', '0', 0),
(14792, 0, 'Light', '1', '1', 0, '0', '0', 0),
(14861, 0, 'ByLight', '1', '1', 0, '0', '0', 0),
(14874, 64, 'ImLight', '1', '1', 34, '0', '0', 0),
(14906, 613, 'MOROHARA', '0', '1', 350, '0', '0', 0),
(14986, 622, 'L4GoS7a', '1', '1', 356, '17', '8', 0),
(15027, 0, 'sdadasdasd', '2', '1', 0, '0', '0', 0),
(15028, 0, 'weqweqweq', '1', '1', 0, '0', '0', 0),
(15032, 0, 'Mulaa', '1', '1', 3, '0', '0', 0),
(15033, 0, 'ARMAARCH', '2', '1', 0, '0', '0', 0),
(15037, 0, 'ewqeqwe', '3', '1', 0, '0', '0', 0),
(15039, 0, 'dfsfsd', '2', '1', 2, '0', '0', 0),
(15341, 260, 'AngelOfDeath', '3', '1', 151, '0', '0', 0),
(15359, 573, 'PollyTurbo', '3', '1', 320, '0', '8', 0),
(15443, 52, '8cmduro', '1', '1', 36, '0', '0', 0),
(15463, 565, 'LinFeng', '0', '1', 309, '0', '0', 0),
(15481, 611, 'DropMaster', '2', '1', 350, '0', '0', 0),
(15483, 2802, '-Meruem-', '2', '2', 294, '0', '0', 0),
(15578, 2846, 'Yokohama', '3', '2', 309, '0', '7', 0),
(15623, 633, 'BM-MALVADO', '2', '1', 365, '0', '7', 0),
(15629, 13, 'WYDARCH', '1', '1', 13, '0', '0', 0),
(15651, 3059, 'Calvin', '0', '2', 378, '17', '8', 0),
(15847, 171, 'ReFeN', '3', '1', 97, '0', '0', 0),
(15922, 597, 'DropNatal', '3', '1', 350, '0', '8', 0),
(15939, 597, 'THORFlNN', '2', '1', 350, '0', '0', 0),
(16000, 52, '233123', '0', '1', 34, '0', '0', 0),
(16052, 708, 'Momonga', '2', '1', 399, '14', '8', 0),
(16055, 709, 'Yusuke', '2', '1', 399, '0', '8', 0),
(16130, 2809, 'Sensui', '0', '2', 303, '0', '7', 0),
(16159, 0, '-luva', '3', '1', 0, '0', '0', 0),
(16164, 0, 'ARCH-FM', '2', '1', 0, '0', '0', 0),
(16170, 2973, 'MomoBlack', '1', '2', 378, '0', '7', 0),
(16191, 660, 'Esquistossom', '1', '1', 368, '0', '8', 0),
(16204, 685, 'SeuCuca-E-Eu', '3', '1', 399, '14', '8', 0),
(16210, 2940, 'rOxScOuT', '0', '2', 369, '0', '0', 0),
(16213, 614, 'Atecubanos', '1', '1', 357, '0', '8', 0),
(16214, 631, 'Aksana', '2', '1', 361, '0', '8', 0),
(16241, 684, 'JAah', '1', '1', 399, '0', '8', 0),
(16247, 2977, 'Sundown', '0', '2', 356, '17', '8', 0),
(16293, 546, 'Wendy', '1', '1', 317, '0', '0', 0),
(16299, 3043, 'Yushina', '3', '2', 379, '19', '7', 0),
(16504, 3032, '-Gon-', '3', '2', 376, '19', '7', 0),
(16525, 2774, 'Band-Aid', '1', '2', 291, '0', '0', 0),
(16672, 334, 'FACAOGUARANI', '2', '1', 187, '0', '0', 0),
(16678, 614, 'Yukimura', '3', '1', 350, '0', '0', 0),
(16983, 446, 'Josuke', '0', '1', 254, '0', '0', 0),
(17230, 0, 'YetzirahZinh', '2', '1', 0, '0', '0', 0),
(17363, 471, 'hugorei', '2', '1', 267, '0', '0', 0),
(17648, 399, 'draskonalt', '0', '1', 226, '0', '0', 0),
(17718, 2937, 'DeMoLay', '2', '2', 354, '19', '7', 0),
(17844, 2925, 'Shion', '2', '2', 370, '0', '0', 0),
(18091, 0, 'moeda01', '2', '1', 0, '0', '0', 0),
(18133, 468, 'TesteUp2', '2', '1', 291, '0', '0', 0),
(18152, 682, 'AedesAegypti', '0', '1', 380, '0', '7', 0),
(18154, 539, 'titaosucuri', '1', '1', 304, '0', '7', 0),
(18171, 151, 'CAYENNE', '0', '1', 95, '0', '0', 0),
(18209, 2957, 'Borjow', '3', '2', 371, '0', '7', 0),
(18233, 117, 'Casas-Bahia', '0', '1', 79, '0', '0', 0),
(18260, 3040, 'ARTORIAL', '1', '2', 389, '19', '7', 0),
(18262, 2967, 'RenanZinho', '2', '2', 381, '19', '7', 0),
(18266, 65, 'DropRenan', '2', '1', 42, '0', '0', 0),
(18304, 153, 'REDup', '2', '1', 93, '0', '0', 0),
(18307, 330, 'UpUP', '1', '1', 182, '0', '0', 0),
(18402, 676, '100Nomy', '1', '1', 399, '0', '0', 0),
(18449, 650, 'BURZUM', '2', '1', 356, '17', '8', 0),
(18488, 3027, 'Coppini', '3', '2', 373, '19', '7', 0),
(18490, 2982, 'Deus', '3', '2', 369, '17', '8', 0),
(18493, 688, 'Primata', '2', '1', 399, '0', '8', 0),
(18500, 624, 'ROYAL', '1', '1', 350, '0', '8', 0),
(18592, 181, 'qewqqweq', '3', '1', 104, '0', '0', 0),
(18593, 170, 'dfssd', '3', '1', 100, '0', '0', 0),
(18633, 0, 'Edere', '0', '1', 1, '0', '0', 0),
(18727, 0, 'efwwef', '1', '1', 1, '0', '0', 0),
(18741, 0, 'bad1', '1', '1', 0, '0', '0', 0),
(18846, 559, 'Sheherazad', '1', '1', 350, '0', '0', 0),
(18897, 0, 'asxasda', '2', '1', 1, '0', '0', 0),
(18899, 2949, 'Leeo', '1', '2', 377, '17', '8', 0),
(18977, 225, 'scolltnub1', '3', '1', 129, '0', '0', 0),
(18986, 185, 'fgsfdgfsdg', '0', '1', 107, '0', '0', 0),
(18992, 0, 'sovendas', '2', '1', 0, '0', '0', 0),
(18998, 188, 'trhhgf', '0', '1', 105, '0', '0', 0),
(18999, 411, 'seup', '2', '1', 254, '0', '0', 0),
(19188, 581, 'wedwewewew', '2', '1', 335, '0', '0', 0),
(19218, 3088, 'GTFR', '0', '2', 385, '17', '8', 0),
(19327, 130, 'Mistico2', '3', '1', 82, '0', '0', 0),
(19330, 408, 'BELA', '1', '1', 238, '0', '0', 0),
(19344, 0, 'Figo', '2', '1', 0, '0', '0', 0),
(19363, 0, 'loves', '2', '1', 0, '0', '0', 0),
(19365, 0, 'Fresco', '3', '1', 0, '0', '0', 0),
(19394, 0, 'Belo', '1', '1', 0, '0', '0', 0),
(19421, 52, '-Armor-', '1', '1', 35, '0', '0', 0),
(19429, 52, 'ImGlove', '1', '1', 34, '0', '0', 0),
(19434, 52, 'ImBoots', '1', '1', 34, '0', '0', 0),
(19435, 52, '-Pants-', '1', '1', 34, '0', '0', 0),
(19448, 52, '-Jewel-', '1', '1', 34, '0', '0', 0),
(19520, 0, 'luzes', '1', '1', 1, '0', '0', 0),
(19521, 0, 'luzes2', '2', '1', 0, '0', '0', 0),
(19533, 331, 'BrincosTOP', '3', '1', 200, '0', '0', 0),
(19633, 739, '-Hitokiri-', '0', '1', 399, '0', '8', 0),
(19687, 60, 'Zebu', '1', '1', 37, '0', '0', 0),
(19757, 680, 'Fonas2', '0', '1', 383, '17', '8', 0),
(19847, 3042, 'QuestioN', '1', '2', 384, '17', '8', 0),
(19881, 539, 'Ruby', '3', '1', 304, '0', '0', 0),
(19882, 78, 'manuela', '1', '1', 49, '0', '0', 0),
(19956, 2878, 'Just', '3', '2', 333, '17', '8', 0),
(19960, 683, 'Zeeba', '2', '1', 398, '0', '0', 0),
(19968, 662, 'GodFonas', '2', '1', 367, '0', '8', 0),
(20077, 52, 'dddd', '2', '1', 34, '0', '0', 0),
(20078, 585, 'DROPADOR', '1', '1', 329, '0', '0', 0),
(20114, 2902, 'LyiunN', '2', '2', 372, '0', '8', 0),
(20117, 2864, 'Yetziraf', '1', '2', 360, '0', '7', 0),
(20159, 608, 'OldGod', '0', '1', 350, '0', '8', 0),
(20169, 683, 'UpKina', '1', '1', 391, '0', '0', 0),
(20206, 704, '-Oxeente-', '2', '1', 390, '0', '8', 0),
(20216, 2939, 'byREIZINHO', '0', '2', 349, '0', '7', 0),
(20263, 213, 'perdidodo', '1', '1', 123, '0', '0', 0),
(20357, 13, '-SUPORTE-', '2', '1', 8, '0', '0', 0),
(20364, 686, 'DOUG', '2', '1', 399, '0', '7', 0),
(20387, 2934, 'KingOfTheHot', '0', '2', 373, '0', '8', 0),
(20409, 596, 'TucanoBebado', '2', '1', 350, '0', '8', 0),
(20428, 681, 'xXxTKxXx', '0', '1', 399, '0', '0', 0),
(20441, 342, 'DarKBlooD', '1', '1', 200, '0', '0', 0),
(20520, 0, 'Mr-TFK', '0', '1', 0, '0', '0', 0),
(20531, 173, 'trevians666', '2', '1', 104, '0', '0', 0),
(20576, 485, 'Narez', '3', '1', 276, '0', '0', 0),
(20654, 600, 'DanyXD', '3', '1', 350, '0', '0', 0),
(20681, 556, 'Deusa', '1', '1', 320, '0', '0', 0),
(20682, 373, 'Elena', '3', '1', 201, '0', '0', 0),
(20711, 501, 'NabasDrop', '2', '1', 282, '0', '7', 0),
(20712, 472, 'Narinho', '0', '1', 266, '0', '0', 0),
(20744, 3059, 'AIZEN', '3', '2', 398, '17', '8', 0),
(20747, 633, 'Khara', '3', '1', 365, '0', '8', 0),
(20829, 58, 'fdfdfd', '3', '1', 34, '0', '0', 0),
(20861, 613, 'ESCANOR', '2', '1', 350, '0', '7', 0),
(20877, 0, '-Arch-', '1', '1', 0, '0', '0', 0),
(20878, 0, 'Arch', '1', '1', 0, '0', '0', 0),
(20896, 669, 'BLINDAO', '3', '1', 388, '0', '8', 0),
(20897, 429, 'NERTHUSGOD', '2', '1', 265, '0', '8', 0),
(20899, 2817, 'Coperadora', '1', '2', 298, '0', '8', 0),
(20905, 2994, 'BM-DB', '2', '2', 354, '0', '0', 0),
(20939, 178, 'Epyt', '3', '1', 98, '0', '0', 0),
(20967, 3047, '-Fyth-', '1', '2', 399, '19', '7', 0),
(20968, 2958, '-Sulfur-', '0', '2', 377, '0', '0', 0),
(20969, 3, 'PEGANAVARA', '1', '1', 0, '0', '0', 0),
(21014, 711, 'Jotaro', '2', '1', 399, '0', '8', 0),
(21028, 0, 'bau1', '2', '1', 0, '0', '0', 0),
(21053, 2931, 'HT-Tha', '3', '2', 373, '0', '8', 0),
(21105, 483, 'ArgenT', '1', '1', 284, '0', '0', 0),
(21111, 541, 'Nuiyl', '1', '1', 306, '0', '0', 0),
(21136, 337, 'I3ROCADOR', '2', '1', 201, '0', '0', 0),
(21138, 0, '-BARONEZA-', '1', '1', 0, '0', '0', 0),
(21139, 566, 'L4MBORGHINI', '0', '1', 320, '0', '0', 0),
(21145, 708, 'BAMBAM', '0', '1', 395, '0', '0', 0),
(21158, 26, 'MiRia', '3', '1', 22, '0', '0', 0),
(21162, 0, 'Archer', '1', '1', 0, '0', '0', 0),
(21166, 0, '-Weapon-', '1', '1', 0, '0', '0', 0),
(21168, 600, 'PomboTarado', '2', '1', 350, '0', '8', 0),
(21183, 661, 'PatoNanico', '2', '1', 363, '0', '8', 0),
(21189, 3030, 'Sirios', '0', '2', 387, '19', '7', 0),
(21218, 620, 'BMZORDE', '2', '1', 350, '0', '7', 0),
(21220, 438, 'ONEBLOOD', '1', '1', 254, '0', '0', 0),
(21233, 3056, 'KIRA', '3', '2', 395, '19', '7', 0),
(21244, 0, 'bad12', '1', '1', 0, '0', '0', 0),
(21249, 0, 'bad123', '1', '1', 0, '0', '0', 0),
(21291, 184, 'zueiro', '2', '1', 111, '0', '0', 0),
(21329, 0, 'KinaLouco', '2', '1', 7, '0', '0', 0),
(21330, 2930, 'BMZAUM', '0', '2', 365, '0', '0', 0),
(21331, 2945, 'FLUENCE', '0', '2', 392, '0', '0', 0),
(21335, 471, 'BloodKina', '1', '1', 291, '0', '0', 0),
(21338, 713, 'JugheaD', '2', '1', 399, '15', '8', 0),
(21348, 681, 'Kbraman', '3', '1', 385, '17', '8', 0),
(21369, 647, 'Kalista', '3', '1', 366, '0', '0', 0),
(21370, 152, 'Amulet3', '1', '1', 89, '0', '0', 0),
(21409, 589, 'GodOfKings', '0', '1', 350, '20', '7', 0),
(21419, 0, 'ZeCatemba', '2', '1', 0, '0', '0', 0),
(21454, 766, 'Naras', '2', '1', 399, '0', '7', 0),
(21455, 593, '--DB--', '3', '1', 343, '14', '8', 0),
(21474, 680, 'HuntMamute', '3', '1', 378, '0', '0', 0),
(21475, 687, 'MageMamute', '1', '1', 399, '0', '0', 0),
(21509, 2985, 'Papanoris-', '2', '2', 383, '19', '7', 0),
(21515, 2953, 'Raparigueiro', '1', '2', 369, '0', '0', 0),
(21550, 3067, 'Pringles', '0', '2', 399, '19', '7', 0),
(21551, 3042, '-DB-', '1', '2', 391, '19', '7', 0),
(21565, 2968, 'Krampus', '1', '2', 350, '17', '8', 0),
(21571, 2846, 'TRAFICANTE', '0', '2', 316, '0', '0', 0),
(21576, 510, '20salvar', '1', '1', 294, '0', '0', 0),
(21588, 669, 'TeEguiNoPint', '2', '1', 391, '0', '8', 0),
(21592, 2955, 'BM-NEGAO', '2', '2', 379, '15', '8', 0),
(21593, 486, 'MrKillerKing', '3', '1', 278, '0', '0', 0),
(21594, 688, 'TheWitcher', '1', '1', 399, '0', '0', 0),
(21596, 680, 'TheMagician', '1', '1', 399, '0', '0', 0),
(21612, 699, 'Lotsch', '2', '1', 399, '0', '8', 0),
(21613, 2959, 'MrHanz', '2', '2', 383, '15', '8', 0),
(21620, 402, 'MEPHISTO', '0', '1', 242, '0', '0', 0),
(21633, 176, 'fwqeffeqw', '3', '1', 98, '0', '0', 0),
(21636, 598, 'NTPU', '1', '1', 350, '17', '8', 0),
(21640, 501, 'FURIA', '1', '1', 285, '0', '0', 0),
(21641, 3040, 'Sheherazade', '0', '2', 378, '17', '8', 0),
(21677, 703, 'FranZinHa', '1', '1', 399, '0', '0', 0),
(21684, 681, 'BloodSeckeR', '1', '1', 398, '0', '8', 0),
(21703, 2983, 'MigBM', '2', '2', 369, '0', '0', 0),
(21705, 3076, 'BmDiabo', '1', '2', 394, '0', '7', 0),
(21715, 2593, 'Anonymous', '2', '2', 151, '0', '0', 0),
(21719, 2590, 'AnonymousRN', '2', '2', 146, '0', '0', 0),
(21723, 2593, 'Frizza', '2', '2', 146, '0', '0', 0),
(21725, 2923, 'Rukazu', '2', '2', 354, '15', '8', 0),
(21728, 3014, '-Mc-', '0', '2', 372, '0', '8', 0),
(21729, 49, 'S2AsheS2', '3', '1', 24, '0', '0', 0),
(21755, 2938, 'Kinarox', '2', '2', 383, '0', '0', 0),
(21756, 2844, 'Kinabrow', '0', '2', 315, '0', '0', 0),
(21766, 2973, '-BmFisico-', '3', '2', 354, '15', '8', 0),
(21767, 685, 'Dropzera-', '2', '1', 399, '0', '8', 0),
(21769, 55, 'cabrisada', '2', '1', 25, '0', '0', 0),
(21779, 259, 'asdsa', '3', '1', 154, '0', '0', 0),
(21781, 222, 'GFHGFXH', '3', '1', 130, '0', '0', 0),
(21785, 187, 'wgfdg', '3', '1', 104, '0', '0', 0),
(21787, 403, 'fhgjgjgh', '2', '1', 254, '0', '0', 0),
(21815, 630, 'SpecterHT', '3', '1', 361, '15', '8', 0),
(21830, 3038, 'Mamute', '0', '2', 373, '0', '0', 0),
(21838, 3008, 'ShuTDowN', '0', '2', 369, '15', '8', 0),
(21846, 308, 'Overdadeiro', '3', '1', 172, '0', '0', 0),
(21848, 682, 'Lotsch-me', '1', '1', 399, '0', '8', 0),
(21849, 695, 'Sauxixa', '2', '1', 398, '0', '8', 0),
(21852, 704, '-EitaGota-', '2', '1', 398, '0', '8', 0),
(21856, 2971, 'Edere-Rei', '3', '2', 389, '15', '8', 0),
(21873, 2684, 'Annonymous', '2', '2', 207, '0', '0', 0),
(21881, 596, 'TchuTchu-ca', '1', '1', 350, '15', '8', 0),
(21891, 3023, 'Noiad0', '2', '2', 398, '0', '0', 0),
(21926, 600, 'Nerdy', '3', '1', 350, '0', '8', 0),
(21933, 2911, 'AnonymousBR', '2', '2', 308, '0', '7', 0),
(21937, 2695, 'Pandemonio', '3', '2', 208, '0', '0', 0),
(21938, 2979, '012398', '3', '2', 349, '17', '8', 0),
(21939, 704, 'GUILBERT', '2', '1', 399, '0', '0', 0),
(21940, 2503, '-HUNTERx-', '2', '2', 111, '0', '0', 0),
(21941, 3069, 'Tk-HunTress', '3', '2', 396, '19', '7', 0),
(21942, 3036, '-Dark-Angel-', '2', '2', 388, '0', '8', 0),
(21943, 426, 'FonFon', '1', '1', 237, '14', '8', 0),
(21955, 723, 'EnvokLouco', '2', '1', 399, '15', '8', 0),
(21957, 2771, 'SempaI', '3', '2', 267, '0', '8', 0),
(21958, 599, 'Symbiote', '2', '1', 350, '0', '0', 0),
(21959, 602, 'lojao', '0', '1', 350, '0', '0', 0),
(21969, 700, 'Grecco', '1', '1', 399, '0', '0', 0),
(21973, 3013, 'Giorno', '0', '2', 375, '0', '7', 0),
(21984, 733, 'SaveDemons', '1', '1', 399, '0', '0', 0),
(21985, 690, '00000', '0', '1', 399, '0', '0', 0),
(21986, 2813, 'IjasZ', '0', '2', 291, '0', '0', 0),
(21987, 2822, '-Killua-', '0', '2', 292, '0', '0', 0),
(21998, 2719, 'FunnyBunny', '2', '2', 219, '0', '0', 0),
(22002, 3008, 'Fenix', '1', '2', 365, '19', '7', 0),
(22003, 3022, 'NeverFear', '2', '2', 385, '15', '8', 0),
(22005, 330, 'NautII', '3', '1', 185, '0', '0', 0),
(22019, 3079, 'Aluad0', '0', '2', 399, '0', '0', 0),
(22020, 3029, 'SemFilh0', '1', '2', 391, '0', '0', 0),
(22021, 3051, 'Lyiun', '3', '2', 379, '17', '8', 0),
(22022, 690, '-Hunter-', '3', '1', 399, '0', '8', 0),
(22024, 703, '-Necromante-', '1', '1', 378, '0', '0', 0),
(22026, 765, '-BestFeraa-', '2', '1', 399, '0', '8', 0),
(22027, 3089, '-Hartorius-', '0', '2', 399, '15', '8', 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `ranking_cidade`
--

CREATE TABLE `ranking_cidade` (
  `id` int(11) NOT NULL,
  `cidade_armia` varchar(30) NOT NULL,
  `cidade_noatun` varchar(30) NOT NULL,
  `cidade_arzan` varchar(30) NOT NULL,
  `cidade_erion` varchar(30) NOT NULL,
  `cidade_garden` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `ranking_cidade`
--

INSERT INTO `ranking_cidade` (`id`, `cidade_armia`, `cidade_noatun`, `cidade_arzan`, `cidade_erion`, `cidade_garden`) VALUES
(2, '205', '205', '205', '205', '205');

-- --------------------------------------------------------

--
-- Estrutura da tabela `shop_list`
--

CREATE TABLE `shop_list` (
  `id` int(11) NOT NULL,
  `id_item` varchar(100) NOT NULL,
  `id_add` varchar(50) NOT NULL,
  `name` varchar(80) NOT NULL,
  `value` int(20) NOT NULL,
  `categoria` int(10) NOT NULL,
  `estoque` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `shop_list`
--

INSERT INTO `shop_list` (`id`, `id_item`, `id_add`, `name`, `value`, `categoria`, `estoque`) VALUES
(1, '3407', '0', '[1] Feijão Mágico (Azul)', 5, 4, 49),
(2, '3408', '0', '[1] Feijão Mágico (Vermelho)', 5, 4, 48),
(3, '3409', '0', '[1] Feijão Mágico (Verde)', 5, 4, 50),
(4, '3410', '0', '[1] Feijão Mágico (Prateado)', 5, 4, 50),
(5, '3411', '0', '[1] Feijão Mágico (Preto)', 5, 4, 50),
(6, '3412', '0', '[1] Feijão Mágico (Roxo)', 5, 4, 50),
(7, '3413', '0', '[1] Feijão Mágico (Marrom)', 5, 4, 50),
(8, '3414', '0', '[1] Feijão Mágico (Rosa)', 5, 4, 50),
(9, '3415', '0', '[1] Feijão Mágico (Amarelo)', 5, 4, 50),
(10, '3416', '0', '[1] Feijão Mágico (Azul Claro)', 5, 4, 50),
(11, '3417', '0', '[1] Removedor de Tintura', 10, 4, 50),
(12, '3900', '0', '[1] Fada Verde (3 Dias)', 50, 4, 50),
(13, '3901', '0', '[1] Fada Azul (3 Dias)', 50, 4, 50),
(14, '3908', '0', '[1] Fada Vermelha (7 Dias)', 70, 4, 50),
(15, '3916', '0', '[1] Fada do Vale (7 Dias)', 150, 4, 49),
(16, '3467', '0', '[1] Bolsa do Andarilho', 50, 4, 50),
(17, '775', '0', '[1] Pedra da Troca Menor', 125, 4, 50),
(18, '774', '0', '[1] Pedra da Troca Maior', 125, 4, 50),
(19, '3330', '61 120', '[120] Trombeta Magica', 125, 4, 0),
(20, '3314', '0', '[1] Frango Assado', 10, 4, 50),
(21, '3343', '0', '[1] Pergaminho do Perdão', 400, 4, 50),
(22, '4140', '0', '[1] Baú de Experiencia', 15, 4, 47),
(23, '1765', '0', '[1] Poção Mental', 20, 3, 50),
(24, '3336', '0', '[1] Retorno de Habilidade', 25, 3, 50),
(25, '4150', '0', '[1] Conjunto Yin-Yang(30dias)', 300, 3, 50),
(26, '4151', '0', '[1] Conjunto Quebrado(30dias)', 300, 3, 50),
(27, '4152', '0', '[1] Conjunto Valquíria(30dias)', 300, 3, 50),
(28, '4153', '0', '[1] Conjunto Esqueleto(30dias)', 300, 3, 50),
(29, '3379', '0', '[1] Poção Divina(7dias)', 100, 1, 49),
(30, '3380', '0', '[1] Poção Divina(15dias)', 180, 1, 50),
(31, '3381', '0', '[1] Poção Divina(30dias)', 350, 1, 50),
(32, '3438', '0', '[1] Acelerador de Nascimento', 20, 1, 50),
(33, '3431', '61 120', '[120] Poção Poderosa', 50, 1, 50),
(34, '3173', '61 10', '[10] Perga da Água(N)', 50, 1, 50),
(35, '777', '61 10', '[10] Perga da Água(M)', 100, 1, 50),
(36, '3182', '61 10', '[10] Perga da Água(A)', 200, 1, 50),
(37, '3324', '0', '[1] Pesadelo (N/Grupo)', 20, 1, 50),
(38, '3325', '0', '[1] Pesadelo (M/Grupo)', 50, 1, 50),
(39, '3326', '0', '[1] Pesadelo (A/Grupo)', 100, 1, 50),
(40, '4128', '0', '[1] Esfera da Sorte(N)', 50, 2, 50),
(41, '4129', '0', '[1] Esfera da Sorte(M)', 150, 2, 50),
(42, '4130', '0', '[1] Esfera da Sorte(A)', 200, 2, 50),
(43, '3344', '0', '[1] Catalizador de Kapel', 50, 2, 50),
(44, '3345', '0', '[1] Catalisador de Acuban', 110, 2, 50),
(45, '3346', '0', '[1] Catalisador de Mencar', 150, 2, 50),
(46, '3347', '0', '[1] Catalisador de Birago', 160, 2, 50),
(47, '3348', '0', '[1] Catalisador de Yus', 180, 2, 49),
(48, '3351', '0', '[1] Restaurador de Kapel', 50, 2, 50),
(49, '3352', '0', '[1] Restaurador de Acuban', 110, 2, 50),
(50, '3353', '0', '[1] Restaurador de Mencar', 150, 2, 50),
(51, '3354', '0', '[1] Restaurador de Birago', 160, 2, 50),
(52, '3355', '0', '[1] Restaurador de Yus', 180, 2, 50),
(53, '3206', '0', '[1] Jóia do Poder', 50, 2, 50),
(54, '3208', '0', '[1] Jóia da Precisão', 50, 2, 50),
(55, '3209', '0', '[1] Jóia da Magia', 50, 2, 50),
(56, '4190', '0', '[1] T Mont Tigre Branco', 400, 2, 50),
(57, '4191', '0', '[1] T Mont Sombra M(Prata)', 400, 2, 50),
(58, '4192', '0', '[1] T Mont Sombra M(Ouro)', 400, 2, 50),
(59, '4193', '0', '[1] T Mont Aranha Guerreira', 400, 2, 50),
(60, '4194', '0', '[1] T Mont Pogobol(Vermelho)', 400, 2, 50),
(61, '4195', '0', '[1] T Mont Pogobol(Azul)', 400, 2, 50),
(62, '4196', '0', '[1] T Mont Cav Real(Vermelho)', 400, 2, 50),
(63, '4197', '0', '[1] T Mont Cav Rela(Azul)', 400, 2, 50),
(64, '4198', '0', '[1] T Mont Wooden Hors', 400, 2, 50),
(65, '4199', '0', '[1] T Mont Galinha Fofinha', 400, 2, 50);

-- --------------------------------------------------------

--
-- Estrutura da tabela `slidebar`
--

CREATE TABLE `slidebar` (
  `id` int(11) NOT NULL,
  `imagem` varchar(300) NOT NULL,
  `data` varchar(30) NOT NULL,
  `postador` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `slidebar`
--

INSERT INTO `slidebar` (`id`, `imagem`, `data`, `postador`) VALUES
(1, 'https://i.ibb.co/M6bkbKv/32.png', '04/02/2023 : 22:15:55', 'conta admin'),
(2, 'https://i.ibb.co/M6bkbKv/32.png', '04/02/2023 : 22:15:20', 'conta admin');

-- --------------------------------------------------------

--
-- Estrutura da tabela `sorteio`
--

CREATE TABLE `sorteio` (
  `id` int(10) NOT NULL,
  `login` varchar(30) NOT NULL,
  `data` varchar(25) NOT NULL,
  `code1` int(2) NOT NULL,
  `code2` int(2) NOT NULL,
  `code3` int(2) NOT NULL,
  `code4` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `sorteio`
--

INSERT INTO `sorteio` (`id`, `login`, `data`, `code1`, `code2`, `code3`, `code4`) VALUES
(1, 'roo12', '13/08/2019', 11, 25, 1, 65);

-- --------------------------------------------------------

--
-- Estrutura da tabela `suporte`
--

CREATE TABLE `suporte` (
  `id` int(10) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `nome` varchar(40) NOT NULL,
  `imagem_perfil` varchar(300) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telefone` int(30) NOT NULL,
  `data` varchar(40) NOT NULL,
  `status` int(1) NOT NULL,
  `categoria` int(1) NOT NULL,
  `titulo` varchar(50) NOT NULL,
  `texto` varchar(200) NOT NULL,
  `resposta` varchar(200) NOT NULL,
  `respo_nome` varchar(50) NOT NULL,
  `respo_data` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `id` int(10) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `nick` varchar(25) NOT NULL,
  `user_nome` varchar(10) NOT NULL,
  `email` varchar(45) NOT NULL,
  `data_nascimento` varchar(20) NOT NULL,
  `sexo` varchar(29) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `pw2` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `acess` int(5) NOT NULL,
  `status` int(11) NOT NULL,
  `indicador` varchar(60) NOT NULL,
  `image` varchar(180) NOT NULL,
  `data_cadastro` varchar(25) NOT NULL,
  `endereco` varchar(50) NOT NULL,
  `cep` int(15) NOT NULL,
  `cidade` varchar(15) NOT NULL,
  `codigo` int(70) NOT NULL,
  `cshop` int(20) NOT NULL,
  `status_perfil` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `contador_downloads`
--
ALTER TABLE `contador_downloads`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `contador_visitas`
--
ALTER TABLE `contador_visitas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `drop_list`
--
ALTER TABLE `drop_list`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `evento_divulgacao`
--
ALTER TABLE `evento_divulgacao`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `guild_pvp`
--
ALTER TABLE `guild_pvp`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `historico_compra`
--
ALTER TABLE `historico_compra`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `noticias`
--
ALTER TABLE `noticias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pagseguro`
--
ALTER TABLE `pagseguro`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `pincode`
--
ALTER TABLE `pincode`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `ranking`
--
ALTER TABLE `ranking`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `ranking_cidade`
--
ALTER TABLE `ranking_cidade`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `shop_list`
--
ALTER TABLE `shop_list`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `slidebar`
--
ALTER TABLE `slidebar`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `sorteio`
--
ALTER TABLE `sorteio`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `suporte`
--
ALTER TABLE `suporte`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `user_nome` (`user_nome`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `config`
--
ALTER TABLE `config`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `contador_downloads`
--
ALTER TABLE `contador_downloads`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `contador_visitas`
--
ALTER TABLE `contador_visitas`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `drop_list`
--
ALTER TABLE `drop_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=237;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `evento_divulgacao`
--
ALTER TABLE `evento_divulgacao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `guild_pvp`
--
ALTER TABLE `guild_pvp`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `historico_compra`
--
ALTER TABLE `historico_compra`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `noticias`
--
ALTER TABLE `noticias`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de tabela `pagseguro`
--
ALTER TABLE `pagseguro`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pincode`
--
ALTER TABLE `pincode`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `ranking`
--
ALTER TABLE `ranking`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22028;

--
-- AUTO_INCREMENT de tabela `ranking_cidade`
--
ALTER TABLE `ranking_cidade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `shop_list`
--
ALTER TABLE `shop_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de tabela `slidebar`
--
ALTER TABLE `slidebar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `sorteio`
--
ALTER TABLE `sorteio`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `suporte`
--
ALTER TABLE `suporte`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3327;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
