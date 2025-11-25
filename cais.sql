-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 25/11/2025 às 23:34
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `cais`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `agendamentos`
--

CREATE TABLE `agendamentos` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data` date NOT NULL,
  `hora` time NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `status` enum('Agendado','Concluído','Cancelado') DEFAULT 'Agendado',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `agendamentos`
--

INSERT INTO `agendamentos` (`id`, `paciente_id`, `usuario_id`, `data`, `hora`, `tipo`, `descricao`, `status`, `criado_em`) VALUES
(1, 8, 1, '2025-11-25', '07:55:00', 'Consulta individual', 'consulta com psicologo', 'Agendado', '2025-11-25 20:47:16'),
(2, 8, 1, '2025-11-25', '22:01:00', 'Encaminhamento', 'pro caps', 'Agendado', '2025-11-25 21:01:11'),
(3, 8, 1, '2025-12-01', '07:00:00', 'Consulta individual', 'ginecologista', 'Agendado', '2025-11-25 21:05:36');

-- --------------------------------------------------------

--
-- Estrutura para tabela `evolucoes_clinicas`
--

CREATE TABLE `evolucoes_clinicas` (
  `id` int(10) UNSIGNED NOT NULL,
  `paciente_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `data_evolucao` date NOT NULL,
  `numero_sessao` int(10) UNSIGNED DEFAULT NULL,
  `texto_evolucao` text NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `ocorrencias`
--

CREATE TABLE `ocorrencias` (
  `id` int(10) UNSIGNED NOT NULL,
  `paciente_id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED DEFAULT NULL,
  `data_ocorrencia` date NOT NULL,
  `tipo_ocorrencia` varchar(100) NOT NULL,
  `descricao_detalhada` text NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ocorrencias`
--

INSERT INTO `ocorrencias` (`id`, `paciente_id`, `usuario_id`, `data_ocorrencia`, `tipo_ocorrencia`, `descricao_detalhada`, `criado_em`) VALUES
(1, 2, 1, '1989-10-22', 'Crise emocional', 'o paciente chegou triste', '2025-11-20 18:00:37'),
(2, 3, 1, '1222-12-12', 'Crise emocional', 'as', '2025-11-20 18:04:52'),
(4, 9, 1, '2025-11-05', 'Contato da família', 'brigou com a mãe', '2025-11-21 01:16:52'),
(6, 8, 1, '2025-11-21', 'Uso de substância', 'cracuda a', '2025-11-21 04:40:47'),
(7, 8, 1, '2025-11-06', 'Encaminhamento', 'pro caps', '2025-11-21 05:16:54'),
(8, 8, 1, '2025-11-21', 'Crise emocional', 'chorosa', '2025-11-21 05:17:04'),
(9, 8, 1, '2025-11-21', 'Grupo / oficina', 'bricante', '2025-11-21 05:17:18'),
(10, 8, 1, '2025-11-21', 'Atendimento individual', 'psicologaaaa', '2025-11-21 05:18:16'),
(11, 8, 1, '2025-11-04', 'Contato com família', 'filho', '2025-11-21 05:18:33'),
(12, 8, 1, '2025-11-01', 'Uso de substância', 'aas', '2025-11-21 05:18:55'),
(14, 8, 1, '2025-11-21', 'Crise emocional', 'nada', '2025-11-21 13:26:57'),
(15, 1, 1, '2025-11-13', 'Crise emocional', 'nada', '2025-11-21 13:27:33'),
(16, 8, 1, '2025-11-25', 'Contato com família', 'é aniversário dela', '2025-11-25 21:04:41');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `documento` varchar(50) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `contato` varchar(50) DEFAULT NULL,
  `observacoes_gerais` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pacientes`
--

INSERT INTO `pacientes` (`id`, `nome`, `documento`, `data_nascimento`, `contato`, `observacoes_gerais`, `ativo`, `criado_em`, `atualizado_em`) VALUES
(1, 'luiz', '00000000000000', '1989-10-22', '81992579809', '', 1, '2025-11-20 17:52:45', '2025-11-21 13:47:50'),
(2, 'mario', '', NULL, '', '', 1, '2025-11-20 17:58:10', '2025-11-20 17:58:10'),
(3, 'mario', '', NULL, '', '', 1, '2025-11-20 18:04:26', '2025-11-20 18:04:26'),
(4, 'maria', '', NULL, '', '', 1, '2025-11-20 18:57:09', '2025-11-20 18:57:09'),
(5, 'joão', '', NULL, '', '', 1, '2025-11-20 18:57:13', '2025-11-20 18:57:13'),
(6, 'mariana', '', NULL, '', '', 1, '2025-11-20 18:57:17', '2025-11-20 18:57:17'),
(7, 'murilo', '', NULL, '', '', 1, '2025-11-20 18:57:24', '2025-11-20 18:57:24'),
(8, 'Margarete Barros Correia', '587.913.964-68', '1967-11-25', '(81) 98303-3853', 'doida de pedra', 1, '2025-11-20 19:08:51', '2025-11-21 04:20:05'),
(9, 'thais bulhões', '123.456.658-23', '2025-11-04', '(81) 99999-9999', '', 1, '2025-11-21 01:16:30', '2025-11-21 01:16:30'),
(10, 'asda', '077252575720', NULL, '', '', 1, '2025-11-21 03:46:52', '2025-11-21 03:46:52'),
(11, 'antonio bla bla bla', '000.000.000-00', '2025-10-29', '(00) 00000-0000', 'teste', 1, '2025-11-21 14:09:44', '2025-11-21 14:09:44');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(190) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `tipo` enum('admin','terapeuta','recepcao') DEFAULT 'terapeuta',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `tipo`, `ativo`, `criado_em`, `atualizado_em`) VALUES
(1, 'Luiz Mario Barros Moutinho', 'luizmariomoutinho1@gmail.com', '123456', 'admin', 1, '2025-11-20 16:53:51', '2025-11-21 06:00:45'),
(3, 'Aline Carla Rosendo da Silva', 'alinecarla.rs@gmail.com', '123456', 'terapeuta', 1, '2025-11-25 22:11:55', '2025-11-25 22:11:55');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_paciente` (`paciente_id`),
  ADD KEY `idx_usuario` (`usuario_id`);

--
-- Índices de tabela `evolucoes_clinicas`
--
ALTER TABLE `evolucoes_clinicas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_evolucao_paciente` (`paciente_id`),
  ADD KEY `fk_evolucao_usuario` (`usuario_id`);

--
-- Índices de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ocorrencias_paciente` (`paciente_id`),
  ADD KEY `fk_ocorrencias_usuario` (`usuario_id`);

--
-- Índices de tabela `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `evolucoes_clinicas`
--
ALTER TABLE `evolucoes_clinicas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `evolucoes_clinicas`
--
ALTER TABLE `evolucoes_clinicas`
  ADD CONSTRAINT `fk_evolucao_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_evolucao_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Restrições para tabelas `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD CONSTRAINT `fk_ocorrencias_paciente` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ocorrencias_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
