-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 18-Mar-2026 às 22:37
-- Versão do servidor: 10.4.27-MariaDB
-- versão do PHP: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bvf`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `alertas`
--

CREATE TABLE `alertas` (
  `id` int(11) NOT NULL,
  `tipo` varchar(100) DEFAULT NULL,
  `localizacao` varchar(255) DEFAULT NULL,
  `viatura` varchar(100) DEFAULT NULL,
  `operacionais_necessarios` int(11) DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `alertas`
--

INSERT INTO `alertas` (`id`, `tipo`, `localizacao`, `viatura`, `operacionais_necessarios`, `criado_em`) VALUES
(1, 'acidente', 'Apulia', NULL, 1, '2026-03-18 18:53:07'),
(2, 'Criaz', 'Incêndio', NULL, 1, '2026-03-18 18:59:10'),
(3, 'afogamento', 'Marinhas', NULL, 1, '2026-03-18 20:28:11'),
(4, 'afogamento', 'Incêndio', NULL, 1, '2026-03-18 20:42:39'),
(5, 'acidente', 'Fão', 'VC-12', 5, '2026-03-18 20:51:19'),
(6, 'acidente', 'Fão', 'VC-12', 5, '2026-03-18 20:52:07'),
(7, 'afogamento', 'Apulia', 'VC-177', 7, '2026-03-18 21:17:55'),
(8, 'acidente', 'Vila Cha', 'rt 78', 8, '2026-03-18 21:30:06');

-- --------------------------------------------------------

--
-- Estrutura da tabela `alertas_inteligentes`
--

CREATE TABLE `alertas_inteligentes` (
  `id` int(11) NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `mensagem` text DEFAULT NULL,
  `nivel` enum('info','aviso','critico') DEFAULT 'aviso',
  `lido` tinyint(1) DEFAULT 0,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ocorrencias`
--

CREATE TABLE `ocorrencias` (
  `id` int(11) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `localizacao` varchar(255) NOT NULL,
  `data_hora_chamada` datetime NOT NULL,
  `data_hora_saida` datetime DEFAULT NULL,
  `data_hora_chegada` datetime DEFAULT NULL,
  `data_hora_fim` datetime DEFAULT NULL,
  `recursos_mobilizados` text DEFAULT NULL,
  `resultado` text DEFAULT NULL,
  `criado_por` int(11) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('aberto','fechado') DEFAULT 'aberto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ocorrencias_operacionais`
--

CREATE TABLE `ocorrencias_operacionais` (
  `ocorrencia_id` int(11) NOT NULL,
  `utilizador_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ocorrencias_viaturas`
--

CREATE TABLE `ocorrencias_viaturas` (
  `ocorrencia_id` int(11) NOT NULL,
  `viatura_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `respostas`
--

CREATE TABLE `respostas` (
  `id` int(11) NOT NULL,
  `alerta_id` int(11) DEFAULT NULL,
  `utilizador_id` int(11) DEFAULT NULL,
  `resposta` varchar(20) DEFAULT NULL,
  `tempo_estimado` int(11) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `respostas`
--

INSERT INTO `respostas` (`id`, `alerta_id`, `utilizador_id`, `resposta`, `tempo_estimado`, `observacoes`, `criado_em`) VALUES
(1, 2, 2, 'disponivel', NULL, NULL, '2026-03-18 20:49:46'),
(2, 3, 4, 'disponivel', 11, NULL, '2026-03-18 20:49:46'),
(3, 4, 4, 'disponivel', 12, 'asscc ffffff', '2026-03-18 20:49:46'),
(4, 5, 1, 'disponivel', 12, '2222', '2026-03-18 20:51:56'),
(5, 6, 4, 'disponivel', 5, 'da solidal', '2026-03-18 20:53:20'),
(6, 7, 2, 'disponivel', 7, 'a sair de casa', '2026-03-18 21:19:09'),
(7, 7, 4, 'disponivel', 5, 'a sair da solidal', '2026-03-18 21:20:32'),
(8, 8, 2, 'disponivel', 6, 'estou na ic1 a chegar', '2026-03-18 21:30:56');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `tipo` enum('admin','operacional') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `nome`, `password`, `tipo`) VALUES
(1, 'admin', '123', 'admin'),
(2, 'bombeiro1', '123', 'operacional'),
(3, 'Comandante', '123', 'admin'),
(4, 'Gustavo', '123', 'operacional'),
(5, 'Manuel', '123', 'operacional'),
(6, 'xico', '123', 'operacional');

-- --------------------------------------------------------

--
-- Estrutura da tabela `viaturas`
--

CREATE TABLE `viaturas` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `estado` enum('disponivel','em_manutencao','em_ocorrencia') DEFAULT 'disponivel'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura stand-in para vista `view_ocorrencias`
-- (Veja abaixo para a view atual)
--
CREATE TABLE `view_ocorrencias` (
`id` int(11)
,`tipo` varchar(100)
,`localizacao` varchar(255)
,`data_hora_chamada` datetime
,`data_hora_saida` datetime
,`data_hora_chegada` datetime
,`data_hora_fim` datetime
,`recursos_mobilizados` text
,`resultado` text
,`criado_por` int(11)
,`criado_em` timestamp
,`estado` enum('aberto','fechado')
,`tempo_resposta_min` bigint(21)
,`duracao_total_min` bigint(21)
);

-- --------------------------------------------------------

--
-- Estrutura para vista `view_ocorrencias`
--
DROP TABLE IF EXISTS `view_ocorrencias`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_ocorrencias`  AS SELECT `ocorrencias`.`id` AS `id`, `ocorrencias`.`tipo` AS `tipo`, `ocorrencias`.`localizacao` AS `localizacao`, `ocorrencias`.`data_hora_chamada` AS `data_hora_chamada`, `ocorrencias`.`data_hora_saida` AS `data_hora_saida`, `ocorrencias`.`data_hora_chegada` AS `data_hora_chegada`, `ocorrencias`.`data_hora_fim` AS `data_hora_fim`, `ocorrencias`.`recursos_mobilizados` AS `recursos_mobilizados`, `ocorrencias`.`resultado` AS `resultado`, `ocorrencias`.`criado_por` AS `criado_por`, `ocorrencias`.`criado_em` AS `criado_em`, `ocorrencias`.`estado` AS `estado`, timestampdiff(MINUTE,`ocorrencias`.`data_hora_chamada`,`ocorrencias`.`data_hora_saida`) AS `tempo_resposta_min`, timestampdiff(MINUTE,`ocorrencias`.`data_hora_chamada`,`ocorrencias`.`data_hora_fim`) AS `duracao_total_min` FROM `ocorrencias``ocorrencias`  ;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alertas`
--
ALTER TABLE `alertas`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `alertas_inteligentes`
--
ALTER TABLE `alertas_inteligentes`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `criado_por` (`criado_por`);

--
-- Índices para tabela `ocorrencias_operacionais`
--
ALTER TABLE `ocorrencias_operacionais`
  ADD PRIMARY KEY (`ocorrencia_id`,`utilizador_id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Índices para tabela `ocorrencias_viaturas`
--
ALTER TABLE `ocorrencias_viaturas`
  ADD PRIMARY KEY (`ocorrencia_id`,`viatura_id`),
  ADD KEY `viatura_id` (`viatura_id`);

--
-- Índices para tabela `respostas`
--
ALTER TABLE `respostas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_resposta` (`alerta_id`,`utilizador_id`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `viaturas`
--
ALTER TABLE `viaturas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alertas`
--
ALTER TABLE `alertas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `alertas_inteligentes`
--
ALTER TABLE `alertas_inteligentes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `respostas`
--
ALTER TABLE `respostas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `viaturas`
--
ALTER TABLE `viaturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD CONSTRAINT `ocorrencias_ibfk_1` FOREIGN KEY (`criado_por`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `ocorrencias_operacionais`
--
ALTER TABLE `ocorrencias_operacionais`
  ADD CONSTRAINT `ocorrencias_operacionais_ibfk_1` FOREIGN KEY (`ocorrencia_id`) REFERENCES `ocorrencias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ocorrencias_operacionais_ibfk_2` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`);

--
-- Limitadores para a tabela `ocorrencias_viaturas`
--
ALTER TABLE `ocorrencias_viaturas`
  ADD CONSTRAINT `ocorrencias_viaturas_ibfk_1` FOREIGN KEY (`ocorrencia_id`) REFERENCES `ocorrencias` (`id`),
  ADD CONSTRAINT `ocorrencias_viaturas_ibfk_2` FOREIGN KEY (`viatura_id`) REFERENCES `viaturas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
