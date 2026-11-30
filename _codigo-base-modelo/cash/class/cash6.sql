-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16-Set-2023 às 06:17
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
-- Banco de dados: `cash`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `contas`
--

CREATE TABLE `contas` (
  `c_id` int(4) NOT NULL,
  `c_usuario` varchar(15) NOT NULL,
  `c_senha` text NOT NULL,
  `c_email` varchar(255) NOT NULL,
  `c_apelido` varchar(25) NOT NULL,
  `c_status` tinyint(1) NOT NULL,
  `c_newsletter` tinyint(1) NOT NULL DEFAULT 0,
  `c_cash` int(4) NOT NULL DEFAULT 0,
  `c_data_cadastro` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premiun_nell_buylog`
--

CREATE TABLE `premiun_nell_buylog` (
  `log_id` int(4) NOT NULL,
  `log_type` tinyint(1) NOT NULL,
  `log_client_name` varchar(25) NOT NULL,
  `log_msg` text NOT NULL,
  `log_date` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `premiun_nell_buylog`
--

INSERT INTO `premiun_nell_buylog` (`log_id`, `log_type`, `log_client_name`, `log_msg`, `log_date`) VALUES
(251, 1, 'MEUTKMATA', 'Buy item: 3313 61 10 0 0 0 0', 1687599778),
(250, 1, 'MEUTKMATA', 'Buy item: 3378 0 0 0 0 0 0', 1687599003),
(249, 1, 'MEUTKMATA', 'Buy item: 3313 0 0 0 0 0 0', 1687598177);

-- --------------------------------------------------------

--
-- Estrutura da tabela `premiun_nell_cat`
--

CREATE TABLE `premiun_nell_cat` (
  `id` int(4) NOT NULL,
  `cat_name` varchar(50) NOT NULL,
  `cat_date` int(4) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premiun_nell_itens`
--

CREATE TABLE `premiun_nell_itens` (
  `id` int(4) NOT NULL,
  `item_name` varchar(25) NOT NULL,
  `item_price` int(4) NOT NULL,
  `item_desc` text NOT NULL,
  `item_cont` int(4) NOT NULL,
  `item_cat_id` int(4) NOT NULL,
  `item_type` tinyint(1) NOT NULL,
  `item_date` int(4) NOT NULL,
  `item__img` int(4) NOT NULL,
  `item__id` int(2) NOT NULL,
  `item__ef1` int(2) NOT NULL,
  `item__efv1` int(2) NOT NULL,
  `item__ef2` int(2) NOT NULL,
  `item__efv2` int(2) NOT NULL,
  `item__ef3` int(2) NOT NULL,
  `item__efv3` int(2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `premiun_nell_itens`
--

INSERT INTO `premiun_nell_itens` (`id`, `item_name`, `item_price`, `item_desc`, `item_cont`, `item_cat_id`, `item_type`, `item_date`, `item__img`, `item__id`, `item__ef1`, `item__efv1`, `item__ef2`, `item__efv2`, `item__ef3`, `item__efv3`) VALUES
(113, 'Marmita de Pet(30 Dias)', 2500, 'Ao utilizar seu pet não sentirá mais fome</br>\r\nQuer andar de Camaro e não quer abastecer ?.</br>\r\n<font color=\'yellow\'>Tempo Ativo: 30 dias.</font></br>\r\n<font color=\'yellow\'>Obs: Para usar clique com o botão direito.</font>', 254, 0, 1, 0, 3378, 3378, 0, 0, 0, 0, 0, 0),
(114, 'Poeira de Fada[50] Unidad', 1000, 'Item para evoluir seu Personagem</br>\r\nUso em Mortal,arch,\r\nCelestial,SubCelest.</br>\r\n<font color=\'yellow\'>Obs: pode ocorrer falhas ao subir o level.</font></br>\r\n<font color=\'yellow\'>Obs: Para usar clique com o butão direito.</font></br>', 255, 0, 50, 0, 414, 414, 61, 50, 0, 0, 0, 0),
(116, 'Poção Sephira [120] Quant', 500, 'Poção que aumenta o Ataque</br>\r\nTempo de duração 10 Minutos.</br>\r\n<font color=\'yellow\'>Obs: O aumento é tanto para PvP quanto para PvM.</font></br>\r\n<font color=\'yellow\'>Obs: Para usar clique com o butão direito.</font></br>', 255, 0, 120, 0, 3361, 3361, 61, 120, 0, 0, 0, 0),
(7, 'Poção Divina [10] Unidade', 500, 'Poção que aumenta em abundância</br>\nseu ATK,ATK MG, HP/MP.</br>\n<font color=\'yellow\'>Obs: O aumento é tanto para PvP quanto para PvM.</font></br>\n<font color=\'yellow\'>Obs: Para usar clique com o butão direito.</font></br>', 187, 0, 10, 0, 3379, 3379, 61, 10, 0, 0, 0, 0),
(9, 'Retorno de Habilidade', 25, 'Retorna 100 pontos de cada atributo</br>\n(FORÇA, INTELIGÊNCIA DESTREZA E CONSTITUIÇÃO).</br>\n<font color=\'yellow\'>Obs: O aumento é tanto para PvP quanto para PvM.</font></br>', 193, 0, 1, 0, 3336, 3336, 0, 0, 0, 0, 0, 0),
(10, 'Poção Mental(20horas)', 1000, 'Ao utilizar você recerá um bônus extra</br>\nde aumento de  ATK e ATK MG.</br>\n<font color=\'yellow\'>Tempo Ativo: 20 dias.</font></br>\n<font color=\'yellow\'>Obs: Para usar clique com o butão direito.</font>', 187, 0, 10, 0, 3321, 3321, 61, 10, 0, 0, 0, 0),
(11, 'Poção Vigor(1) Hora', 500, 'Ao utilizar você recerá um bônus extra</br>\r\nde aumento de HP/MP.</br>\r\n<font color=\'yellow\'>Tempo Ativo: 1 Hora.</font></br>\r\n<font color=\'yellow\'>Obs: Para usar clique com o butão direito.</font>', 179, 0, 30, 0, 3313, 3313, 61, 30, 0, 0, 0, 0),
(59, 'Joia SAGA', 2500, 'Ao utilizar você recerá um bônus extra</br>\r\n.</br>\r\n<font color=\'yellow\'>Tempo Ativo: 1 Hora.</font></br>\r\n<font color=\'yellow\'>Obs: Para usar clique com o botão direito.</font>', 195, 0, 120, 0, 3200, 3200, 61, 120, 0, 0, 0, 0),
(60, 'Joia da Resistencia', 2500, '', 193, 0, 120, 0, 3201, 3201, 61, 120, 0, 0, 0, 0),
(61, 'Joia da Revelação', 2500, '', 196, 0, 120, 0, 3202, 3202, 61, 120, 0, 0, 0, 0),
(22, 'Removedor de Tintura 5uni', 1000, '', 199, 0, 5, 0, 3417, 3417, 61, 5, 0, 0, 0, 0),
(25, 'Sombra da Morte [OURO]', 1000, 'Um visual um pouco Diferente:</br>\r\nCombine em erion Junto a uma Montaria.</br>\r\n<font color=\'yellow\'>Obs: Não fique sem seu visual Sombrio .</font></br>\r\n<font color=\'yellow\'>Obs: Usar somente nas montarias .</font>', 29, 0, 1, 0, 4192, 4192, 0, 0, 0, 0, 0, 0),
(35, 'Traje Pogobol BLUE', 1000, 'Um visual um pouco Diferente:</br>\r\nCombine em erion Junto a uma Montaria.</br>\r\n<font color=\'yellow\'>Obs: Não fique sem seu visual Bolinha .</font></br>\r\n<font color=\'yellow\'>Obs: Usar somente nas montarias .</font>', 20, 0, 1, 0, 4195, 4195, 0, 0, 0, 0, 0, 0),
(36, 'Traje Pogobol RED', 1000, 'Um visual um pouco Diferente:</br>\r\nCombine em erion Junto a uma Montaria.</br>\r\n<font color=\'yellow\'>Obs: Não fique sem seu visual Bolinha .</font></br>\r\n<font color=\'yellow\'>Obs: Usar somente nas montarias .</font>', 20, 0, 1, 0, 4194, 4194, 0, 0, 0, 0, 0, 0),
(37, 'Traje Aranha Guerreira', 1000, 'Um visual um pouco Diferente:</br>\r\nCombine em erion Junto a uma Montaria.</br>\r\n<font color=\'yellow\'>Obs: Não fique sem seu visual de Aranha .</font></br>\r\n<font color=\'yellow\'>Obs: Usar somente nas montarias .</font>', 20, 0, 1, 0, 4193, 4193, 0, 0, 0, 0, 0, 0),
(38, 'Ração de Dragão Vermelho', 300, 'Use este item para Curar a Montaria.<br>\r\n como um: Dragão Vermelho.<br>\r\n<font color=\'yellow\'>Obs:  Contem 30 Unidades de Ração.</font></br>', 238, 0, 1, 0, 2428, 2428, 61, 30, 0, 0, 0, 0),
(39, 'Traje Valquiria(Eterno)', 2500, 'Utileze este item para se vestir<br>\r\n como uma: Valquiria.<br>\r\n<font color=\'yellow\'>Obs:  O tempo não será contado por ser ETERNO.</font></br>\r\n', 255, 0, 1, 0, 4329, 4329, 120, 120, 120, 120, 120, 120),
(40, 'Traje Surkur(Eterno)', 2500, 'Utilize este item para se vestir<br>\r\n como um: Surkur.<br>\r\n<font color=\'yellow\'>Obs:  O tempo não será contado por ser ETERNO.</font></br>\r\n\r\n', 255, 0, 1, 0, 4327, 4327, 120, 120, 120, 120, 120, 120),
(41, 'Traje Anubis(Eterno)', 2500, 'Utilize este item para se vestir<br>\r\n como uma: Anubis.<br>\r\n<font color=\'yellow\'>Obs:  O tempo não será contado por ser ETERNO.</font></br>\r\n\r\n', 255, 0, 1, 0, 4314, 4314, 120, 120, 120, 120, 120, 120),
(55, 'Sleipnir', 25000, 'Item usando Como Montaria das Mais Bonitas belezas de armia</br>\r\nEsta Montaria te Trará Muitas Riquezas através de seus drops e sua força</br>\r\n<font color=\'yellow\'>Obs: Use com RAÇÃO Sempre .</font>', 1999, 0, 1, 0, 2388, 2388, 120, 120, 120, 60, 100, 1),
(56, 'Svadilfar', 2500, 'Item usando Como Montaria das Mais Bonitas belezas de armia</br>\r\nEsta Montaria te Trará Muitas Riquezas através de seus drops e sua força</br>\r\n<font color=\'yellow\'>Obs: Use com RAÇÃO Sempre .</font>', 1999, 0, 1, 0, 2387, 2387, 120, 120, 120, 60, 100, 1),
(57, 'Tigre de Fogo', 5000, 'Item usando Como Montaria das Mais Bonitas belezas de armia</br>\r\nEsta Montaria te Trará Muitas Riquezas através de seus drops e sua força</br>\r\n<font color=\'yellow\'>Obs: Use com RAÇÃO Sempre .</font>', 1999, 0, 1, 0, 2379, 2379, 120, 120, 120, 60, 100, 1),
(58, 'Dragão Vermelho', 10000, 'Item usando Como Montaria das Mais Bonitas belezas de armia</br>\r\nEsta Montaria te Trará Muitas Riquezas através de seus drops e sua força</br>\r\n<font color=\'yellow\'>Obs: Use com RAÇÃO Sempre .</font>', 1992, 0, 1, 0, 2380, 2380, 120, 120, 120, 60, 100, 1),
(62, 'Joia da Recuperação', 2500, '', 194, 0, 120, 0, 3203, 3203, 61, 120, 0, 0, 0, 0),
(63, 'Joia da Absorção', 2500, '', 192, 0, 120, 0, 3204, 3204, 61, 120, 0, 0, 0, 0),
(64, 'Joia da Proteção', 2500, '', 192, 0, 120, 0, 3205, 3205, 61, 120, 0, 0, 0, 0),
(65, 'Joia do Poder', 2500, '', 192, 0, 120, 0, 3206, 3206, 61, 120, 0, 0, 0, 0),
(66, 'Joia da Precisão', 2500, '', 190, 0, 120, 0, 3208, 3208, 61, 120, 0, 0, 0, 0),
(67, 'Joia da Magia', 2500, '', 190, 0, 120, 0, 3209, 3209, 61, 120, 0, 0, 0, 0),
(74, 'Ração de Tigre de Fogo', 3000, 'Use este item para Curar a Montaria.<br>\r\n como um: Tigre de Fogo.<br>\r\n<font color=\'yellow\'>Obs:  Contem 30 Unidades de Ração.</font></br>', 247, 0, 30, 0, 2427, 2427, 61, 30, 0, 0, 0, 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `contas`
--
ALTER TABLE `contas`
  ADD PRIMARY KEY (`c_id`);

--
-- Índices para tabela `premiun_nell_buylog`
--
ALTER TABLE `premiun_nell_buylog`
  ADD PRIMARY KEY (`log_id`);

--
-- Índices para tabela `premiun_nell_cat`
--
ALTER TABLE `premiun_nell_cat`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `premiun_nell_itens`
--
ALTER TABLE `premiun_nell_itens`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `contas`
--
ALTER TABLE `contas`
  MODIFY `c_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT de tabela `premiun_nell_buylog`
--
ALTER TABLE `premiun_nell_buylog`
  MODIFY `log_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=252;

--
-- AUTO_INCREMENT de tabela `premiun_nell_cat`
--
ALTER TABLE `premiun_nell_cat`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `premiun_nell_itens`
--
ALTER TABLE `premiun_nell_itens`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
