-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/11/2026 às 04:14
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
-- Banco de dados: `bd_nitro_cyber`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `imagem_produto`
--

CREATE TABLE `imagem_produto` (
  `id_imagem` int(11) NOT NULL,
  `id_produto` int(11) NOT NULL,
  `caminho_imagem` varchar(450) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `imagem_produto`
--

INSERT INTO `imagem_produto` (`id_imagem`, `id_produto`, `caminho_imagem`) VALUES
(4, 4, 'img/produto_6b0ca001e4fca2.69862005.png'),
(5, 5, 'img/produto_6b0cc546d31135.06565299.png'),
(7, 7, 'img/produto_6b0ce52e7be8a3.11104312.png');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_cadastro`
--

CREATE TABLE `tb_cadastro` (
  `id_cadastro` int(11) NOT NULL,
  `foto_cadastro` varchar(255) DEFAULT NULL,
  `nome_cadastro` varchar(100) NOT NULL,
  `senha_cadastro` varchar(255) NOT NULL,
  `cidade_cadastro` varchar(100) NOT NULL,
  `endereco_cadastro` varchar(150) NOT NULL,
  `email_cadastro` varchar(100) NOT NULL,
  `telefone_cadastro` varchar(20) NOT NULL,
  `tipo` enum('usuario','funcionario','administrador') NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_cadastro`
--

INSERT INTO `tb_cadastro` (`id_cadastro`, `foto_cadastro`, `nome_cadastro`, `senha_cadastro`, `cidade_cadastro`, `endereco_cadastro`, `email_cadastro`, `telefone_cadastro`, `tipo`) VALUES
(9, 'Carlos Eduardo Alves.jpg', 'Carlos Eduardo Alves', '$2y$10$fr6fo9YxSZxflaMKo7gcBe6Q6giZRwjyg2UCN66FAY31igYJ3HVWW', 'Campo Belo', 'R. Tiradentes, 338 - Centro', 'atendimentonitrocb2@gmail.com', '(35) 99216-0020', 'administrador'),
(21, 'Luciana Saldanha Alves.jpg', 'Luciana Saldanha Alves', '$2y$10$rU6U1qdpVes5PwKquaodmO7raf0U/r4dZ/dAKA0edNeRPmLJ6SZ0S', 'Campo Belo', 'Rua Fulano de Tal, 45', 'luciana@gmail.com', '(99) 99999-9999', 'funcionario'),
(22, 'Maria Eduarda Saldanha Alves.jpg', 'Maria Eduarda Saldanha Alves', '$2y$10$1YPAfECKa51qVdbVZRMMeu66Iir5K1eJkYvCVdm8bAK85QZ413cw.', 'Bambuí', 'Rua Tal Tal, 60', 'maria@gmail.com', '35999888776', 'funcionario'),
(23, 'Gabriel Lucas Almeida Moreira.jpg', 'Gabriel Lucas Almeida Moreira', '$2y$10$Qdb1HY3bWxvIyTCiyXNH8en.4p3aDpusDaBZo9SNsVEhKV4dJ9NoS', 'Bambuí', 'Rua José, 34', 'gabriel@gmail.com', '(99) 99999-0000', 'usuario');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_produto`
--

CREATE TABLE `tb_produto` (
  `id_produto` int(11) NOT NULL,
  `nome_produto` varchar(250) NOT NULL,
  `descricao_produto` text NOT NULL,
  `preco_produto` decimal(10,2) NOT NULL,
  `categoria_produto` varchar(50) NOT NULL,
  `estoque_produto` int(11) NOT NULL,
  `preco_promocional_produto` decimal(10,2) DEFAULT NULL,
  `promocao_cartao` tinyint(1) NOT NULL DEFAULT 0,
  `max_parcelas` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Despejando dados para a tabela `tb_produto`
--

INSERT INTO `tb_produto` (`id_produto`, `nome_produto`, `descricao_produto`, `preco_produto`, `categoria_produto`, `estoque_produto`, `preco_promocional_produto`, `promocao_cartao`, `max_parcelas`) VALUES
(4, 'Headset gamer sem fio', 'Som surround 7.1 e microfone removível.', 459.00, 'Áudio', 10, 321.00, 0, 0),
(5, 'Mouse Gamer', 'Mouse gamer sem fio.', 90.00, 'Periféricos', 2, NULL, 0, 0),
(7, 'Teclado Gamer Nitro K1', 'Teclado gamer com teclas responsivas, conexão USB e iluminação RGB, ideal para jogos e uso diário.', 189.00, 'Periféricos', 12, 159.00, 1, 3);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `imagem_produto`
--
ALTER TABLE `imagem_produto`
  ADD PRIMARY KEY (`id_imagem`),
  ADD KEY `id_produto` (`id_produto`);

--
-- Índices de tabela `tb_cadastro`
--
ALTER TABLE `tb_cadastro`
  ADD PRIMARY KEY (`id_cadastro`);

--
-- Índices de tabela `tb_produto`
--
ALTER TABLE `tb_produto`
  ADD PRIMARY KEY (`id_produto`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `imagem_produto`
--
ALTER TABLE `imagem_produto`
  MODIFY `id_imagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `tb_cadastro`
--
ALTER TABLE `tb_cadastro`
  MODIFY `id_cadastro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `tb_produto`
--
ALTER TABLE `tb_produto`
  MODIFY `id_produto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `imagem_produto`
--
ALTER TABLE `imagem_produto`
  ADD CONSTRAINT `imagem_produto_ibfk_1` FOREIGN KEY (`id_produto`) REFERENCES `tb_produto` (`id_produto`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
