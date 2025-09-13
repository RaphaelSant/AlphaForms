-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/09/2025 às 01:45
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `alphaforms_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `analises_enfermagem`
--

CREATE TABLE `analises_enfermagem` (
  `id` int(11) NOT NULL,
  `token_id` int(11) NOT NULL,
  `analisado_por` int(11) NOT NULL,
  `resultado` enum('aprovado','reprovado') NOT NULL,
  `observacoes` text DEFAULT NULL,
  `analisado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `entrevistas_paciente`
--

CREATE TABLE `entrevistas_paciente` (
  `id` int(11) NOT NULL,
  `token_id` int(11) NOT NULL,
  `respostas` longtext NOT NULL,
  `ip_resposta` varchar(45) DEFAULT NULL,
  `user_agent_resposta` text DEFAULT NULL,
  `enviado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `entrevistas_paciente`
--

INSERT INTO `entrevistas_paciente` (`id`, `token_id`, `respostas`, `ip_resposta`, `user_agent_resposta`, `enviado_em`) VALUES
(30, 43, '{\"holter\":\"nao\",\"holter_obs\":\"\",\"clips\":\"nao\",\"clips_marca\":\"\",\"clips_data\":\"\",\"bomba_infusao\":\"nao\",\"expansor_mamario\":\"nao\",\"expansor_marca\":\"\",\"valvula_cerebral\":\"nao\",\"protese_ovp\":\"nao\",\"protese_ovp_qual\":\"\",\"protese_ortopedica\":\"sim\",\"protese_ortopedica_onde\":\"Fêmur E e cotovelo D\",\"protese_ortopedica_sensibilidade\":\"nao\",\"neuroestimuladores\":\"nao\",\"implante_coclear\":\"nao\",\"stent\":\"nao\",\"stent_tempo\":\"\",\"cateter_swan\":\"nao\",\"cateter_swan_qual\":\"\",\"claustrofobico\":\"nao\",\"gestante\":\"nao\",\"ferimentos_arma_fogo\":\"nao\",\"ferimentos_arma_fogo_local\":\"\",\"trabalha_com_metal\":\"nao\",\"traqueostomia\":\"nao\",\"mat_mec_metal\":\"nao\",\"mat_mec_metal_qual\":\"\",\"mat_mec_metal_local\":\"\",\"diabetes\":\"nao\",\"diabetes_bomba\":\"\",\"hipertensao\":\"nao\",\"lesao_pele\":\"nao\",\"renal\":\"nao\",\"renal_faz_dialise\":\"\",\"renal_proxima_dialise\":\"\",\"protese_dentaria\":\"nao\",\"contraste\":\"sim\",\"contraste_quando\":\"02\\/08\\/25\",\"contraste_qual\":\"Pé D e  E\",\"alergia_contraste\":\"nao\",\"alergia_contraste_qual\":\"\",\"alergia_geral\":\"nao\",\"alergia_geral_qual\":\"\",\"problemas_respiratorios\":\"nao\",\"problemas_respiratorios_quais\":\"\",\"amamentando\":\"nao\",\"amamentando_tempo\":\"\",\"acupuntura\":\"nao\",\"acupuntura_onde\":\"\",\"tatuagem\":\"nao\",\"tatuagem_local\":\"\",\"tatuagem_quando\":\"\",\"lentes_piercing\":\"nao\",\"observacoes\":\"\"}', NULL, NULL, '2025-08-06 16:07:57');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `nome_social` varchar(100) DEFAULT NULL,
  `nome_civil` varchar(100) NOT NULL,
  `sexo_biologico` enum('Masculino','Feminino','Outro') NOT NULL,
  `data_exame` date NOT NULL,
  `idade` int(3) DEFAULT NULL,
  `altura` decimal(3,2) DEFAULT NULL COMMENT 'Altura em metros',
  `peso` decimal(5,2) DEFAULT NULL COMMENT 'Peso em quilogramas',
  `telefone` varchar(20) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `tipo_exame` enum('RM','TC') NOT NULL,
  `motivo_exame` varchar(255) DEFAULT NULL COMMENT 'Motivo pelo qual o exame foi solicitado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pacientes`
--

INSERT INTO `pacientes` (`id`, `nome_social`, `nome_civil`, `sexo_biologico`, `data_exame`, `idade`, `altura`, `peso`, `telefone`, `criado_em`, `tipo_exame`, `motivo_exame`) VALUES
(43, '', 'MARCIA DO SOCORRO SILVA FONSECA', 'Feminino', '2025-08-06', 57, 1.55, 65.00, '(69) 99278-0561', '2025-08-06 15:15:01', 'RM', 'RESSONÂNCIA MAGNÉTICA SACRO ILIACAS '),
(44, '', 'RAIMUNDO LEVY DE SOUZA DA SILVA', 'Masculino', '2025-08-06', 32, 2.00, 2.00, '(97) 98426-6528', '2025-08-06 15:27:39', 'RM', 'RM CRANIO'),
(46, NULL, 'RAPHAEL MOURA SANTIAGO', 'Masculino', '2025-09-02', 77, 1.70, 61.00, '(69) 99388-5148', '2025-09-02 19:59:50', 'RM', 'Rotina');

-- --------------------------------------------------------

--
-- Estrutura para tabela `resets_questionario`
--

CREATE TABLE `resets_questionario` (
  `id` int(11) NOT NULL,
  `token_id` int(11) NOT NULL,
  `resetado_por` int(11) NOT NULL,
  `resetado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tecnicos_enfermagem`
--

CREATE TABLE `tecnicos_enfermagem` (
  `id` int(11) NOT NULL,
  `token_id` int(11) NOT NULL,
  `tipo_exame` varchar(100) NOT NULL,
  `observacoes` text DEFAULT NULL,
  `preenchido_por` int(11) NOT NULL,
  `preenchido_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tokens`
--

CREATE TABLE `tokens` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `status` enum('valido','respondido','aprovado','reprovado','resetado') DEFAULT 'valido',
  `criado_por` int(11) DEFAULT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp(),
  `expira_em` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tokens`
--

INSERT INTO `tokens` (`id`, `paciente_id`, `token`, `status`, `criado_por`, `criado_em`, `expira_em`) VALUES
(43, 43, '18203ecbbe249b24241272f26a20032f5cd0ccb582cb34f379b7cad3fab6506f', 'aprovado', NULL, '2025-08-06 15:15:01', NULL),
(44, 44, '909c020742c70424847c6a9a0311b1702ebeca0f8258514b1262f8b412cc682f', 'valido', NULL, '2025-08-06 15:27:39', NULL),
(46, 46, 'eca1fec9b44dbacd88f6dbe23f830a7aef462aee9666be2a7fdb4bcfcef3148b', 'valido', NULL, '2025-09-02 21:48:32', NULL),
(47, 46, '1b092842b8b87e9cf481ecb6694b59034e59f4da74ce69b344c818fae54733e9', 'valido', NULL, '2025-09-02 21:48:39', NULL),
(48, 46, '59ab93a9105c6e2cbf15bdb1c856a6baef255d5c0070401a87151b0f3e874254', 'valido', NULL, '2025-09-02 22:00:15', NULL),
(49, 46, '42d6d1a6aa42c093c5d8a565be524a91cb94628f20eb3984f279a7b26fa3167a', 'valido', NULL, '2025-09-02 22:00:18', NULL),
(50, 46, 'c3566b908b00e3db24bba04bb08aeed239ab998f53045b520a6d30ae7e80e4bc', 'valido', NULL, '2025-09-02 22:00:19', NULL),
(51, 46, '4e8d15bc85a289f4a30ae9417ebe5898f702aad51ca0ff4e39b2582c95eef70c', 'valido', NULL, '2025-09-02 22:00:20', NULL),
(52, 46, '3af1060d5b16b776414d5ccf6715d6c46adfd715960e88af2f84c90d7f9728ce', 'valido', NULL, '2025-09-03 15:27:53', NULL),
(53, 46, '536d2fc6c24b6eb219734d79ee99304087a116b6458b935a2ab0439fa573b643', 'valido', NULL, '2025-09-03 15:45:25', NULL),
(54, 46, '5ca7209acd54c3ef1a7af9ee168beb53be6c7e3f9a507b945f1d5639fa6040c5', 'valido', NULL, '2025-09-03 15:52:54', NULL),
(55, 46, '12a3db77bc4bd0092ad3153b11853db78b1115eab0a274442bd5a6655bf26ddc', 'valido', NULL, '2025-09-03 15:53:17', NULL),
(56, 46, '6bd3aa3b14347cefa87a4430f631af8e28293df0e134c0a3a35104b5d9d6193f', 'valido', NULL, '2025-09-03 16:19:09', NULL),
(57, 46, 'dc0780064b128d0872ae149f2a9d17d0362d4a8c1299cd32cdc5fbcd4dad2058', 'valido', NULL, '2025-09-03 16:43:45', NULL),
(58, 44, '0903e32fb15f5c668fcbf462835c68913ee34afb152c42076d4c9603216413b0', 'valido', NULL, '2025-09-03 16:43:46', NULL),
(59, 43, '82c47dd8e4357a372edfcf6b781da1afd10e2ac97ca34c1a34a2e68017d3e117', 'valido', NULL, '2025-09-03 16:43:47', NULL),
(60, 46, '0334d36e065e9c4277d05945d094729c15dd38b2bb78e7d227276a864529cf74', 'valido', NULL, '2025-09-03 16:51:43', NULL),
(61, 46, '79a590a58125e6dabea891c1dc07c229380e8690b6665896eadc68a87596322d', 'valido', NULL, '2025-09-03 17:03:20', NULL),
(62, 43, 'de1de393ba323b9e17645ee5113c6f064bd72655b114555bb8f3c51b069c9c85', 'valido', NULL, '2025-09-03 17:03:26', NULL),
(63, 46, '4f49492a3820be7c730dbd17a0bc46fbf91e1e7f228ca708422d25d05478f8ac', 'valido', NULL, '2025-09-03 17:19:15', NULL),
(64, 46, '97762bf12440cb24d033034b3525c81f76009162d744cb5504cfff6043fc4036', 'valido', NULL, '2025-09-03 19:06:51', NULL),
(65, 46, '043e405f27065f5a728abd759d30d3649341e736a55ddc7ab10815200c4ee1cd', 'valido', NULL, '2025-09-03 21:29:15', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `perfil` enum('atendente','admin') NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `usuario`, `senha_hash`, `perfil`, `criado_em`) VALUES
(1, 'Alphaclin', 'Alphaclin', '$2y$10$dVc2KOSwiJPPW1AEg5OGyOXlRgfDCKJUmmAudo1UOgMuOP3DyoEFK', 'admin', '2025-05-08 16:15:34'),
(2, 'Enfermeira Padrão', 'enfermeira', '$2b$12$3QdA381puAPwjGkuEu42M.Tkl8HzRb8tRwRpSb3OJ/Apm/3L612h.', 'atendente', '2025-05-08 19:40:03');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `analises_enfermagem`
--
ALTER TABLE `analises_enfermagem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token_id` (`token_id`),
  ADD KEY `analisado_por` (`analisado_por`);

--
-- Índices de tabela `entrevistas_paciente`
--
ALTER TABLE `entrevistas_paciente`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unico_token_resposta` (`token_id`),
  ADD KEY `token_id` (`token_id`);

--
-- Índices de tabela `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `resets_questionario`
--
ALTER TABLE `resets_questionario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token_id` (`token_id`),
  ADD KEY `resetado_por` (`resetado_por`);

--
-- Índices de tabela `tecnicos_enfermagem`
--
ALTER TABLE `tecnicos_enfermagem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `token_id` (`token_id`),
  ADD KEY `preenchido_por` (`preenchido_por`);

--
-- Índices de tabela `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `tokens_fk_criado_por` (`criado_por`),
  ADD KEY `idx_status` (`status`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `analises_enfermagem`
--
ALTER TABLE `analises_enfermagem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `entrevistas_paciente`
--
ALTER TABLE `entrevistas_paciente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de tabela `resets_questionario`
--
ALTER TABLE `resets_questionario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tecnicos_enfermagem`
--
ALTER TABLE `tecnicos_enfermagem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `analises_enfermagem`
--
ALTER TABLE `analises_enfermagem`
  ADD CONSTRAINT `analises_enfermagem_ibfk_1` FOREIGN KEY (`token_id`) REFERENCES `tokens` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `analises_enfermagem_ibfk_2` FOREIGN KEY (`analisado_por`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `entrevistas_paciente`
--
ALTER TABLE `entrevistas_paciente`
  ADD CONSTRAINT `entrevistas_paciente_ibfk_1` FOREIGN KEY (`token_id`) REFERENCES `tokens` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `resets_questionario`
--
ALTER TABLE `resets_questionario`
  ADD CONSTRAINT `resets_questionario_ibfk_1` FOREIGN KEY (`token_id`) REFERENCES `tokens` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `resets_questionario_ibfk_2` FOREIGN KEY (`resetado_por`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `tecnicos_enfermagem`
--
ALTER TABLE `tecnicos_enfermagem`
  ADD CONSTRAINT `tecnicos_enfermagem_ibfk_1` FOREIGN KEY (`token_id`) REFERENCES `tokens` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tecnicos_enfermagem_ibfk_2` FOREIGN KEY (`preenchido_por`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `tokens`
--
ALTER TABLE `tokens`
  ADD CONSTRAINT `tokens_fk_criado_por` FOREIGN KEY (`criado_por`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `tokens_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
