-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/08/2025 às 18:50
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
-- Banco de dados: `controle_projetos`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `composicao`
--

CREATE TABLE `composicao` (
  `codigo_composicao` int(11) NOT NULL,
  `descricao_composicao` varchar(100) NOT NULL,
  `unidade_composicao` varchar(50) NOT NULL,
  `quantidade_composicao` float NOT NULL,
  `preco_unitario_composicao` decimal(15,4) NOT NULL,
  `total_composicao` decimal(15,4) NOT NULL,
  `data_composicao` date DEFAULT NULL,
  `codigo_composicao_insumos` varchar(100) DEFAULT NULL,
  `codigo_composicao_servicos` varchar(100) DEFAULT NULL,
  `codigo_servicos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `composicao`
--

INSERT INTO `composicao` (`codigo_composicao`, `descricao_composicao`, `unidade_composicao`, `quantidade_composicao`, `preco_unitario_composicao`, `total_composicao`, `data_composicao`, `codigo_composicao_insumos`, `codigo_composicao_servicos`, `codigo_servicos`) VALUES
(1, 'Cimento CP-III', 'kg', 25, 38.5500, 963.7500, '2025-07-14', 'ins1', NULL, 1),
(2, 'Tinta branca	', 'kg', 3, 89.9000, 269.7000, '2025-07-14', 'ins6', NULL, 1),
(3, 'Tinta branca	', 'l', 1, 89.9000, 89.9000, '2025-07-14', 'ins6', NULL, 2),
(5, 'Argamassa AC-II	', 'kg', 3, 2.8500, 8.5500, '2025-07-14', 'ins7', NULL, 2),
(6, 'Cal hidratada	', 'kg', 1, 1.2500, 1.2500, '2025-07-14', 'ins8', NULL, 2),
(8, 'Tinta branca	', 'l', 0.3, 89.9000, 26.9700, '2025-07-14', 'ins6', NULL, 3),
(9, 'Cal hidratada	', 'kg', 0.8, 1.2500, 1.0000, '2025-07-14', 'ins8', NULL, 3),
(10, 'Areia lavada', 'kg', 0.1, 120.0000, 12.0000, '2025-07-14', 'ins2', NULL, 3),
(11, 'Bloco concreto	', 'un', 14, 3.5000, 49.0000, '2025-07-14', 'ins5', NULL, 4),
(12, 'Cimento CP-III', 'un', 12, 38.5500, 462.6000, '2025-07-14', 'ins1', NULL, 4),
(13, 'Areia lavada', 'un', 0.2, 120.0000, 24.0000, '2025-07-14', 'ins2', NULL, 4),
(14, 'Cal hidratada	', 'un', 1.5, 1.2500, 1.8750, '2025-07-14', 'ins8', NULL, 4),
(16, 'Cimento CP-III', 'kg', 45, 38.5500, 1734.7500, '2025-07-14', 'ins1', NULL, 5),
(17, 'Brita 1', 'kg', 0.25, 135.2000, 33.8000, '2025-07-14', 'ins3', NULL, 5),
(18, 'Areia lavada', 'kg', 0.3, 120.0000, 36.0000, '2025-07-14', 'ins2', NULL, 5),
(19, 'Execução de alvenaria estrutural	', 'm2', 0.4, 537.4750, 214.9900, NULL, NULL, 's4', 5),
(20, 'Pintura acrílica interna	', 'm2', 1, 99.7000, 99.7000, NULL, NULL, 's2', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `composicao_reserva`
--

CREATE TABLE `composicao_reserva` (
  `codigo_composicao_reserva` int(11) NOT NULL,
  `descricao_composicao_reserva` varchar(100) NOT NULL,
  `unidade_composicao_reserva` varchar(50) NOT NULL,
  `quantidade_composicao_reserva` int(11) NOT NULL,
  `preco_unitario_composicao_reserva` decimal(15,4) NOT NULL,
  `total_composicao_reserva` decimal(15,4) NOT NULL,
  `data_composicao_reserva` date DEFAULT NULL,
  `codigo_composicao_insumos_reserva` varchar(100) DEFAULT NULL,
  `codigo_composicao_servicos_reserva` varchar(100) DEFAULT NULL,
  `codigo_servicos_reserva` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `composicao_reserva`
--

INSERT INTO `composicao_reserva` (`codigo_composicao_reserva`, `descricao_composicao_reserva`, `unidade_composicao_reserva`, `quantidade_composicao_reserva`, `preco_unitario_composicao_reserva`, `total_composicao_reserva`, `data_composicao_reserva`, `codigo_composicao_insumos_reserva`, `codigo_composicao_servicos_reserva`, `codigo_servicos_reserva`) VALUES
(1, 'Cimento CP-III', 'kg', 25, 3855.0000, 96375.0000, '2025-07-15', 'ins1', NULL, 1),
(2, 'Tinta branca	', 'kg', 3, 89.9000, 269.7000, '2025-07-14', 'ins6', NULL, 1),
(3, 'Tinta branca	', 'l', 1, 89.9000, 89.9000, '2025-07-14', 'ins6', NULL, 2),
(4, 'Argamassa AC-II	', 'kg', 3, 2.8500, 8.5500, '2025-07-14', 'ins7', NULL, 2),
(5, 'Cal hidratada	', 'kg', 1, 1.2500, 1.2500, '2025-07-14', 'ins8', NULL, 2),
(6, 'Tinta branca	', 'l', 0, 89.9000, 26.9700, '2025-07-14', 'ins6', NULL, 3),
(7, 'Cal hidratada	', 'kg', 1, 1.2500, 1.0000, '2025-07-14', 'ins8', NULL, 3),
(8, 'Areia lavada', 'kg', 0, 120.0000, 12.0000, '2025-07-14', 'ins2', NULL, 3),
(9, 'Bloco concreto	', 'un', 14, 3.5000, 49.0000, '2025-07-14', 'ins5', NULL, 4),
(10, 'Cimento CP-III', 'un', 12, 38.5500, 462.6000, '2025-07-14', 'ins1', NULL, 4),
(11, 'Areia lavada', 'un', 0, 120.0000, 24.0000, '2025-07-14', 'ins2', NULL, 4),
(12, 'Cal hidratada	', 'un', 2, 1.2500, 1.8750, '2025-07-14', 'ins8', NULL, 4),
(13, 'Cimento CP-III', 'kg', 45, 38.5500, 1734.7500, '2025-07-14', 'ins1', NULL, 5),
(14, 'Brita 1', 'kg', 0, 135.2000, 33.8000, '2025-07-14', 'ins3', NULL, 5),
(15, 'Areia lavada', 'kg', 0, 120.0000, 36.0000, '2025-07-14', 'ins2', NULL, 5),
(16, 'Execução de alvenaria estrutural	', 'm2', 0, 537.4750, 214.9900, NULL, NULL, 's4', 5),
(17, 'Pintura acrílica interna	', 'm2', 2, 99.7000, 199.4000, NULL, NULL, 's2', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `controle_registro_reserva`
--

CREATE TABLE `controle_registro_reserva` (
  `codigo_registro_reserva` int(11) NOT NULL,
  `controle_registro_reserva` tinyint(1) NOT NULL,
  `codigo_obra_registro_reserva` int(11) NOT NULL,
  `codigo_unidade_construtiva_registro_reserva` int(11) NOT NULL,
  `nome_unidade_construtiva_registro_reserva` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `controle_registro_reserva`
--

INSERT INTO `controle_registro_reserva` (`codigo_registro_reserva`, `controle_registro_reserva`, `codigo_obra_registro_reserva`, `codigo_unidade_construtiva_registro_reserva`, `nome_unidade_construtiva_registro_reserva`) VALUES
(1, 1, 1, 1, 'Primeira obra'),
(24, 1, 1, 2, 'Segunda obra');

-- --------------------------------------------------------

--
-- Estrutura para tabela `detalhes`
--

CREATE TABLE `detalhes` (
  `codigo_detalhes` int(11) NOT NULL,
  `codigo_auxiliar` int(11) NOT NULL,
  `descricao_detalhe` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `memorial_descritivo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `preco_unitario` decimal(15,4) NOT NULL,
  `data_preco` date NOT NULL,
  `codigo_insumos_detalhes_precos` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `detalhes`
--

INSERT INTO `detalhes` (`codigo_detalhes`, `codigo_auxiliar`, `descricao_detalhe`, `memorial_descritivo`, `preco_unitario`, `data_preco`, `codigo_insumos_detalhes_precos`) VALUES
(1, 1, 'Cimento Votoran', 'Alta resistência', 39.1000, '2025-07-13', 'ins1'),
(2, 2, 'Cimento Itaú', 'Boa trabalhabilidade', 38.0000, '2025-07-13', 'ins1'),
(3, 3, 'CP-III Inter', 'Uso estrutural', 38.5500, '2025-07-13', 'ins1'),
(4, 1, 'Areia grossa	', 'Para concreto', 115.0000, '2025-07-13', 'ins2'),
(5, 2, 'Areia fina', 'Para reboco', 118.0000, '2025-07-13', 'ins2'),
(6, 3, 'Areia média', 'Multiuso', 120.0000, '2025-07-13', 'ins2'),
(7, 1, 'Brita tipo 1', 'Alta resistência', 135.2000, '2025-07-13', 'ins3'),
(8, 2, 'Brita tipo 2', 'Boa drenagem', 130.0000, '2025-07-13', 'ins3'),
(9, 3, 'Brita fina', 'Uso geral', 132.8000, '2025-07-13', 'ins3'),
(10, 1, 'Tubo esgoto 100mm', 'Série normal', 17.4500, '2025-07-13', 'ins4'),
(11, 2, 'Tubo reforçado 100mm', 'Alta pressão	', 18.0000, '2025-07-13', 'ins4'),
(12, 3, 'Tubo branco 100mm', 'Uso externo', 17.8000, '2025-07-13', 'ins4'),
(13, 1, 'Bloco vedação 14x19x39	', 'Não estrutural	', 3.5000, '2025-07-13', 'ins5'),
(14, 2, 'Bloco estrutural 14x19x39	', 'Com furos verticais	', 3.8000, '2025-07-13', 'ins5'),
(15, 3, 'Bloco canaleta	', 'Para vergas e amarrações	', 4.1000, '2025-07-13', 'ins5'),
(16, 1, 'Tinta acrílica branca	', 'Alta cobertura	', 89.9000, '2025-07-13', 'ins6'),
(17, 2, 'Tinta lavável luxo	', 'Resistência à limpeza	', 95.2000, '2025-07-13', 'ins6'),
(18, 3, 'Tinta areia fosca	', 'Para ambientes internos	', 91.5000, '2025-07-13', 'ins6'),
(19, 1, 'Argamassa AC-II quartzolit	', 'Multiuso', 2.9500, '2025-07-13', 'ins7'),
(20, 2, 'Argamassa piso interno	', 'Pisos até 80x80	', 2.8500, '2025-07-13', 'ins7'),
(21, 3, 'Argamassa tipo II cinza	', 'Ideal para áreas internas	', 2.7500, '2025-07-13', 'ins7'),
(22, 1, 'Cal hidratada ensacada	', 'Para reboco e pintura	', 1.1000, '2025-07-13', 'ins8'),
(23, 2, 'Cal dolomítica	', 'Boa trabalhabilidade	', 1.2500, '2025-07-13', 'ins8'),
(24, 3, 'Cal CH-III	', 'Para acabamentos finos	', 1.3000, '2025-07-13', 'ins8'),
(25, 1, 'Arame recozido BWG 18	', 'Armaduras e amarração	', 7.8500, '2025-07-13', 'ins9'),
(26, 2, 'Arame recozido leve	', 'Uso não estrutural	', 7.6000, '2025-07-13', 'ins9'),
(27, 3, 'Arame 50kg industrial	', 'Ideal para uso geral	', 8.0000, '2025-07-13', 'ins9'),
(28, 1, 'Areia peneirada tipo X	', 'Sem resíduos orgânicos	', 123.5000, '2025-07-13', 'ins10'),
(29, 2, 'Areia lavada fina	', 'Para reboco fino	', 118.0000, '2025-07-13', 'ins10'),
(30, 3, 'Areia angular	', 'Boa trabalhabilidade	', 125.0000, '2025-07-13', 'ins10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `detalhes_reserva`
--

CREATE TABLE `detalhes_reserva` (
  `codigo_detalhes_reserva` int(11) NOT NULL,
  `codigo_auxiliar_reserva` int(11) NOT NULL,
  `descricao_detalhe_reserva` varchar(100) NOT NULL,
  `memorial_descritivo_reserva` varchar(100) NOT NULL,
  `preco_unitario_reserva` decimal(15,2) NOT NULL,
  `data_preco_reserva` date NOT NULL,
  `codigo_insumos_detalhes_reserva` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `detalhes_reserva`
--

INSERT INTO `detalhes_reserva` (`codigo_detalhes_reserva`, `codigo_auxiliar_reserva`, `descricao_detalhe_reserva`, `memorial_descritivo_reserva`, `preco_unitario_reserva`, `data_preco_reserva`, `codigo_insumos_detalhes_reserva`) VALUES
(1, 1, 'Cimento Votoran', 'Alta resistência', 39.10, '2025-07-13', 'ins1'),
(2, 2, 'Cimento Itaú', 'Boa trabalhabilidade', 38.00, '2025-07-13', 'ins1'),
(3, 3, 'CP-III Inter', 'Uso estrutural', 38.55, '2025-07-13', 'ins1'),
(4, 1, 'Areia grossa	', 'Para concreto', 115.00, '2025-07-13', 'ins2'),
(5, 2, 'Areia fina', 'Para reboco', 118.00, '2025-07-13', 'ins2'),
(6, 3, 'Areia média', 'Multiuso', 120.00, '2025-07-13', 'ins2'),
(7, 1, 'Brita tipo 1', 'Alta resistência', 135.20, '2025-07-13', 'ins3'),
(8, 2, 'Brita tipo 2', 'Boa drenagem', 130.00, '2025-07-13', 'ins3'),
(9, 3, 'Brita fina', 'Uso geral', 132.80, '2025-07-13', 'ins3'),
(10, 1, 'Tubo esgoto 100mm', 'Série normal', 17.45, '2025-07-13', 'ins4'),
(11, 2, 'Tubo reforçado 100mm', 'Alta pressão	', 18.00, '2025-07-13', 'ins4'),
(12, 3, 'Tubo branco 100mm', 'Uso externo', 17.80, '2025-07-13', 'ins4'),
(13, 1, 'Bloco vedação 14x19x39	', 'Não estrutural	', 3.50, '2025-07-13', 'ins5'),
(14, 2, 'Bloco estrutural 14x19x39	', 'Com furos verticais	', 3.80, '2025-07-13', 'ins5'),
(15, 3, 'Bloco canaleta	', 'Para vergas e amarrações	', 4.10, '2025-07-13', 'ins5'),
(16, 1, 'Tinta acrílica branca	', 'Alta cobertura	', 89.90, '2025-07-13', 'ins6'),
(17, 2, 'Tinta lavável luxo	', 'Resistência à limpeza	', 95.20, '2025-07-13', 'ins6'),
(18, 3, 'Tinta areia fosca	', 'Para ambientes internos	', 91.50, '2025-07-13', 'ins6'),
(19, 1, 'Argamassa AC-II quartzolit	', 'Multiuso', 2.95, '2025-07-13', 'ins7'),
(20, 2, 'Argamassa piso interno	', 'Pisos até 80x80	', 2.85, '2025-07-13', 'ins7'),
(21, 3, 'Argamassa tipo II cinza	', 'Ideal para áreas internas	', 2.75, '2025-07-13', 'ins7'),
(22, 1, 'Cal hidratada ensacada	', 'Para reboco e pintura	', 1.10, '2025-07-13', 'ins8'),
(23, 2, 'Cal dolomítica	', 'Boa trabalhabilidade	', 1.25, '2025-07-13', 'ins8'),
(24, 3, 'Cal CH-III	', 'Para acabamentos finos	', 1.30, '2025-07-13', 'ins8'),
(25, 1, 'Arame recozido BWG 18	', 'Armaduras e amarração	', 7.85, '2025-07-13', 'ins9'),
(26, 2, 'Arame recozido leve	', 'Uso não estrutural	', 7.60, '2025-07-13', 'ins9'),
(27, 3, 'Arame 50kg industrial	', 'Ideal para uso geral	', 8.00, '2025-07-13', 'ins9'),
(28, 1, 'Areia peneirada tipo X	', 'Sem resíduos orgânicos	', 123.50, '2025-07-13', 'ins10'),
(29, 2, 'Areia lavada fina	', 'Para reboco fino	', 118.00, '2025-07-13', 'ins10'),
(30, 3, 'Areia angular	', 'Boa trabalhabilidade	', 125.00, '2025-07-13', 'ins10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_principal`
--

CREATE TABLE `grupo_principal` (
  `codigo_grupo_principal` int(11) NOT NULL,
  `numero_grupo_principal` int(11) NOT NULL,
  `nome_grupo_principal` varchar(50) NOT NULL,
  `marcacao_grupo_principal` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `grupo_principal`
--

INSERT INTO `grupo_principal` (`codigo_grupo_principal`, `numero_grupo_principal`, `nome_grupo_principal`, `marcacao_grupo_principal`) VALUES
(1, 1, 'Estrutura', 1),
(2, 2, 'Acabamento', 1),
(3, 3, 'Hidráulica', 1),
(4, 4, 'Elétrica', 1),
(5, 5, 'Fundação', 1),
(9, 6, 'teste', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_principal_insumos_reserva`
--

CREATE TABLE `grupo_principal_insumos_reserva` (
  `codigo_grupo_principal_insumos_reserva` int(11) NOT NULL,
  `numero_grupo_principal_insumos_reserva` int(11) NOT NULL,
  `nome_grupo_principal_insumos_reserva` varchar(100) NOT NULL,
  `marcacao_grupo_principal_insumos_reserva` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `grupo_principal_insumos_reserva`
--

INSERT INTO `grupo_principal_insumos_reserva` (`codigo_grupo_principal_insumos_reserva`, `numero_grupo_principal_insumos_reserva`, `nome_grupo_principal_insumos_reserva`, `marcacao_grupo_principal_insumos_reserva`) VALUES
(1, 10, 'Estrutura', 1),
(2, 20, 'Acabamento', 1),
(3, 30, 'Hidráulica', 1),
(4, 40, 'Elétrica', 1),
(5, 50, 'Fundação', 1),
(6, 6, 'teste', 1),
(7, 6, 'teste', 1),
(8, 6, 'teste', 1),
(9, 6, 'teste', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_principal_servicos`
--

CREATE TABLE `grupo_principal_servicos` (
  `codigo_grupo_principal_servicos` int(11) NOT NULL,
  `numero_grupo_principal_servicos` int(11) NOT NULL,
  `nome_grupo_principal_servicos` varchar(100) NOT NULL,
  `marcacao_grupo_principal_servicos` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `grupo_principal_servicos`
--

INSERT INTO `grupo_principal_servicos` (`codigo_grupo_principal_servicos`, `numero_grupo_principal_servicos`, `nome_grupo_principal_servicos`, `marcacao_grupo_principal_servicos`) VALUES
(1, 1, 'Impermeabilização', 1),
(2, 2, 'Pintura', 1),
(3, 3, 'Gesso', 1),
(4, 4, 'Revestimento', 1),
(5, 5, 'Cobertura', 1),
(6, 6, 'teste 6', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_principal_servicos_reserva`
--

CREATE TABLE `grupo_principal_servicos_reserva` (
  `codigo_grupo_principal_servicos_reserva` int(11) NOT NULL,
  `numero_grupo_principal_servicos_reserva` int(11) NOT NULL,
  `nome_grupo_principal_servicos_reserva` varchar(100) NOT NULL,
  `marcacao_grupo_principal_servicos_reserva` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `grupo_principal_servicos_reserva`
--

INSERT INTO `grupo_principal_servicos_reserva` (`codigo_grupo_principal_servicos_reserva`, `numero_grupo_principal_servicos_reserva`, `nome_grupo_principal_servicos_reserva`, `marcacao_grupo_principal_servicos_reserva`) VALUES
(1, 10, 'Estrutura', 1),
(2, 20, 'Acabamento', 1),
(3, 30, 'Hidráulica', 1),
(4, 40, 'Elétrica', 1),
(5, 50, 'Impermeabilização', 1),
(6, 60, 'Esquadrias', 1),
(7, 70, 'Serviços Gerais', 1),
(8, 71, 'Serviços Gerais	', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_secundario`
--

CREATE TABLE `grupo_secundario` (
  `codigo_grupo_secundario` int(11) NOT NULL,
  `numero_grupo_secundario` varchar(50) NOT NULL,
  `nome_grupo_secundario` varchar(50) NOT NULL,
  `codigo_grupo_principal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `grupo_secundario`
--

INSERT INTO `grupo_secundario` (`codigo_grupo_secundario`, `numero_grupo_secundario`, `nome_grupo_secundario`, `codigo_grupo_principal`) VALUES
(1, '1.1', 'Alvenaria', 1),
(2, '1.2', 'Lajes', 1),
(3, '2.1', 'Pisos cerâmicos	', 2),
(4, '2.2', 'Revestimento de parede', 2),
(5, '3.1', 'Tubulação hidráulica	', 3),
(6, '3.2', 'Caixa d’água', 3),
(7, '4.1', 'Fiação', 4),
(8, '4.2', 'Interruptores e tomadas	', 4),
(9, '5.1', 'Blocos de fundação	', 5),
(10, '5.2', 'Sapatas', 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_secundario_insumos_reserva`
--

CREATE TABLE `grupo_secundario_insumos_reserva` (
  `codigo_grupo_secundario_reserva` int(11) NOT NULL,
  `numero_grupo_secundario_reserva` varchar(100) NOT NULL,
  `nome_grupo_secundario_reserva` varchar(100) NOT NULL,
  `codigo_grupo_principal_reserva` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `grupo_secundario_insumos_reserva`
--

INSERT INTO `grupo_secundario_insumos_reserva` (`codigo_grupo_secundario_reserva`, `numero_grupo_secundario_reserva`, `nome_grupo_secundario_reserva`, `codigo_grupo_principal_reserva`) VALUES
(1, '10.1', 'Fundações rasas', 1),
(2, '10.2', 'Fundações profundas', 1),
(3, '20.1', 'Pisos cerâmicos', 2),
(4, '20.2', 'Revestimentos', 2),
(5, '30.1', 'Rede de água fria', 3),
(6, '30.2', 'Rede de esgoto', 3),
(7, '40.1', 'Quadro de distribuição', 4),
(8, '40.2', 'Fiação elétrica', 4),
(9, '50.1', 'Estacas escavadas', 5),
(10, '50.2', 'Blocos de fundação', 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_secundario_servicos`
--

CREATE TABLE `grupo_secundario_servicos` (
  `codigo_grupo_secundario_servicos` int(11) NOT NULL,
  `numero_grupo_secundario_servicos` varchar(100) NOT NULL,
  `nome_grupo_secundario_servicos` varchar(100) NOT NULL,
  `codigo_grupo_principal_servicos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `grupo_secundario_servicos`
--

INSERT INTO `grupo_secundario_servicos` (`codigo_grupo_secundario_servicos`, `numero_grupo_secundario_servicos`, `nome_grupo_secundario_servicos`, `codigo_grupo_principal_servicos`) VALUES
(1, '1.1', 'Impermeabilização de lajes', 1),
(2, '1.2', 'Impermeabilização de fundações	', 1),
(3, '2.1', 'Pintura acrílica interna	', 2),
(4, '2.2', 'Pintura esmalte em madeira	', 2),
(5, '3.1', 'Forro de gesso acartonado		', 3),
(6, '3.2', 'Rebaixamento em gesso decorativo		', 3),
(7, '4.1', 'Revestimento cerâmico de parede	', 4),
(8, '4.2', 'Revestimento porcelanato de piso', 4),
(9, '5.1', 'Telhado com telha cerâmica	', 5),
(10, '5.2', 'Cobertura metálica	', 5);

-- --------------------------------------------------------

--
-- Estrutura para tabela `grupo_secundario_servicos_reserva`
--

CREATE TABLE `grupo_secundario_servicos_reserva` (
  `codigo_grupo_secundario_servicos_reserva` int(11) NOT NULL,
  `numero_grupo_secundario_servicos_reserva` varchar(100) NOT NULL,
  `nome_grupo_secundario_servicos_reserva` varchar(100) NOT NULL,
  `codigo_grupo_principal_servicos_reserva` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `grupo_secundario_servicos_reserva`
--

INSERT INTO `grupo_secundario_servicos_reserva` (`codigo_grupo_secundario_servicos_reserva`, `numero_grupo_secundario_servicos_reserva`, `nome_grupo_secundario_servicos_reserva`, `codigo_grupo_principal_servicos_reserva`) VALUES
(1, '10.1', 'Alvenaria estrutural e vedação', 1),
(2, '10.2', 'Formas e concreto', 1),
(3, '20.1', 'Revestimento cerâmico', 2),
(4, '20.2', 'Pintura de paredes', 2),
(5, '30.1', 'Tubulação de esgoto e água fria', 3),
(6, '40.1', 'Instalação de circuitos', 4),
(7, '50.1', 'Impermeabilização com manta', 5),
(8, '60.1', 'Portas e janelas de alumínio', 6),
(9, '70.1', 'Limpeza final de obra', 7),
(10, '70.2', 'Serviços diversos de acabamento', 7);

-- --------------------------------------------------------

--
-- Estrutura para tabela `insumos`
--

CREATE TABLE `insumos` (
  `codigo_insumo` int(11) NOT NULL,
  `codigo_tabela_insumos` int(11) NOT NULL,
  `nome_tabela_insumos` varchar(100) NOT NULL,
  `descricao_insumo` varchar(100) NOT NULL,
  `sinonimo_insumo` varchar(100) NOT NULL,
  `grupo_insumo` int(11) NOT NULL,
  `tipo_insumo` varchar(100) NOT NULL,
  `sigla_unidade_medida_insumo` varchar(100) NOT NULL,
  `descricao_unidade_medida` varchar(100) NOT NULL,
  `preco_insumo` decimal(15,4) NOT NULL,
  `tipo_do_insumo` varchar(100) NOT NULL,
  `codigo_insumos_formulario` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `insumos`
--

INSERT INTO `insumos` (`codigo_insumo`, `codigo_tabela_insumos`, `nome_tabela_insumos`, `descricao_insumo`, `sinonimo_insumo`, `grupo_insumo`, `tipo_insumo`, `sigla_unidade_medida_insumo`, `descricao_unidade_medida`, `preco_insumo`, `tipo_do_insumo`, `codigo_insumos_formulario`) VALUES
(1, 1, 'obra', 'Cimento CP-III', 'cimento', 1, 'Estrutura', 'kg', 'Quilograma', 38.5500, 'mao_de_obra', 'ins1'),
(2, 1, 'obra', 'Areia lavada', 'areia', 1, 'Estrutura', 'm3', 'Metro cúbico', 120.0000, 'material', 'ins2'),
(3, 1, 'obra', 'Brita 1', 'brita', 1, 'Estrutura', 'm3', 'Metro cúbico', 135.2000, 'material', 'ins3'),
(4, 1, 'obra', 'Tubo PVC 100mm', 'tubo', 2, 'Acabamento', 'm', 'Metro', 17.4500, 'material', 'ins4'),
(5, 1, 'obra', 'Bloco concreto	', 'bloco', 1, 'Estrutura', 'un', 'Unidade', 3.5000, 'material', 'ins5'),
(6, 1, 'obra', 'Tinta branca	', 'tinta', 2, 'Acabamento', 'l', 'Litro', 89.9000, 'material', 'ins6'),
(7, 1, 'obra', 'Argamassa AC-II	', 'argamassa', 2, 'Acabamento', 'kg', 'Quilograma', 2.8500, 'material', 'ins7'),
(8, 1, 'obra', 'Cal hidratada	', 'cal', 1, 'Estrutura', 'kg', 'Quilograma', 1.2500, 'material', 'ins8'),
(9, 1, 'obra', 'Arame recozido	', 'arame', 1, 'Estrutura', 'kg', 'Quilograma', 7.8500, 'material', 'ins9'),
(10, 1, 'obra', 'Areia peneirada	', 'areia', 1, 'Estrutura', 'm3', 'Metro cúbico', 123.5000, 'material', 'ins10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `insumos_reserva`
--

CREATE TABLE `insumos_reserva` (
  `codigo_insumo_reserva` int(11) NOT NULL,
  `codigo_tabela_insumo_reserva` int(11) NOT NULL,
  `nome_tabela_insumo_reserva` varchar(100) NOT NULL,
  `descricao_insumo_reserva` varchar(100) NOT NULL,
  `sinonimo_insumo_reserva` varchar(100) NOT NULL,
  `grupo_insumo_reserva` int(11) NOT NULL,
  `tipo_insumo_reserva` varchar(100) NOT NULL,
  `preco_insumo_reserva` decimal(15,4) NOT NULL,
  `sigla_unidade_medida_insumo_reserva` varchar(100) NOT NULL,
  `descricao_unidade_medida_insumo_reserva` varchar(100) NOT NULL,
  `codigo_insumo_reserva_formulario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `insumos_reserva`
--

INSERT INTO `insumos_reserva` (`codigo_insumo_reserva`, `codigo_tabela_insumo_reserva`, `nome_tabela_insumo_reserva`, `descricao_insumo_reserva`, `sinonimo_insumo_reserva`, `grupo_insumo_reserva`, `tipo_insumo_reserva`, `preco_insumo_reserva`, `sigla_unidade_medida_insumo_reserva`, `descricao_unidade_medida_insumo_reserva`, `codigo_insumo_reserva_formulario`) VALUES
(1, 1, 'obra', 'Cimento CP-III', 'cimento', 1, 'Estrutura', 38.5500, 'kg', 'Quilograma', 'ins1'),
(2, 1, 'obra', 'Areia lavada', 'areia', 1, 'Estrutura', 120.0000, 'm3', 'Metro cúbico', 'ins2'),
(3, 1, 'obra', 'Brita 1', 'brita', 1, 'Estrutura', 135.2000, 'm3', 'Metro cúbico', 'ins3'),
(4, 1, 'obra', 'Tubo PVC 100mm', 'tubo', 2, 'Acabamento', 17.4500, 'm', 'Metro', 'ins4'),
(5, 1, 'obra', 'Bloco concreto	', 'bloco', 1, 'Estrutura', 3.5000, 'un', 'Unidade', 'ins5'),
(6, 1, 'obra', 'Tinta branca	', 'tinta', 2, 'Acabamento', 89.9000, 'l', 'Litro', 'ins6'),
(7, 1, 'obra', 'Argamassa AC-II	', 'argamassa', 2, 'Acabamento', 2.8500, 'kg', 'Quilograma', 'ins7'),
(8, 1, 'obra', 'Cal hidratada	', 'cal', 1, 'Estrutura', 1.2500, 'kg', 'Quilograma', 'ins8'),
(9, 1, 'obra', 'Arame recozido	', 'arame', 1, 'Estrutura', 7.8500, 'kg', 'Quilograma', 'ins9'),
(10, 1, 'obra', 'Areia peneirada	', 'areia', 1, 'Estrutura', 123.5000, 'm3', 'Metro cúbico', 'ins10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `obra`
--

CREATE TABLE `obra` (
  `codigo_obra` int(11) NOT NULL,
  `nome_obra` varchar(100) NOT NULL,
  `nome_comercial_obra` varchar(100) NOT NULL,
  `data_cadastro_obra` date NOT NULL,
  `tipo_registro_obra` varchar(100) NOT NULL,
  `endereco_obra` varchar(100) NOT NULL,
  `numero_obra` int(11) NOT NULL,
  `endereco_fiscal` varchar(100) NOT NULL,
  `numero_endereco_fiscal` int(11) NOT NULL,
  `complemento_obra` varchar(100) NOT NULL,
  `bairro_obra` varchar(100) NOT NULL,
  `municipio_obra` varchar(100) NOT NULL,
  `cep_obra` int(11) NOT NULL,
  `responsavel_obra` varchar(100) NOT NULL,
  `cpf_responsavel_obra` varchar(100) NOT NULL,
  `telefone_responsavel_obra` int(11) NOT NULL,
  `celular_responsavel_obra` int(11) NOT NULL,
  `email_responsavel_obra` varchar(100) NOT NULL,
  `cnpj_obra` int(11) NOT NULL,
  `inscricao_estadual` varchar(100) NOT NULL,
  `observacoes` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `obra`
--

INSERT INTO `obra` (`codigo_obra`, `nome_obra`, `nome_comercial_obra`, `data_cadastro_obra`, `tipo_registro_obra`, `endereco_obra`, `numero_obra`, `endereco_fiscal`, `numero_endereco_fiscal`, `complemento_obra`, `bairro_obra`, `municipio_obra`, `cep_obra`, `responsavel_obra`, `cpf_responsavel_obra`, `telefone_responsavel_obra`, `celular_responsavel_obra`, `email_responsavel_obra`, `cnpj_obra`, `inscricao_estadual`, `observacoes`) VALUES
(1, 'primeira obra', 'primeira obra', '2025-01-04', 'obra', 'rua 14 de julho', 5141, 'rua 203', 5151, 'vale do sol 1', 'monte castelo', 'Campo Grande/MS', 78, 'idail', '555.555.555-55', 9999999, 555555, 'neto_br_8@hotmail.com', 11111, 'ss', 'teste');

-- --------------------------------------------------------

--
-- Estrutura para tabela `obra_reserva`
--

CREATE TABLE `obra_reserva` (
  `codigo_obra_reserva` int(11) NOT NULL,
  `nome_obra_reserva` varchar(100) NOT NULL,
  `nome_comercial_obra_reserva` varchar(100) NOT NULL,
  `data_cadastro_obra_reserva` date NOT NULL,
  `tipo_registro_obra_reserva` varchar(100) NOT NULL,
  `endereco_obra_reserva` varchar(100) NOT NULL,
  `numero_obra_reserva` int(11) NOT NULL,
  `endereco_fiscal_reserva` varchar(100) NOT NULL,
  `numero_endereco_fiscal_reserva` int(11) NOT NULL,
  `complemento_obra_reserva` varchar(100) NOT NULL,
  `bairro_obra_reserva` varchar(100) NOT NULL,
  `municipio_obra_reserva` varchar(100) NOT NULL,
  `cep_obra_reserva` int(11) NOT NULL,
  `responsavel_obra_reserva` varchar(100) NOT NULL,
  `cpf_responsavel_obra_reserva` varchar(100) NOT NULL,
  `telefone_responsavel_obra_reserva` int(11) NOT NULL,
  `celular_responsavel_obra_reserva` int(11) NOT NULL,
  `email_responsavel_obra_reserva` varchar(100) NOT NULL,
  `cnpj_obra_reserva` int(11) NOT NULL,
  `inscricao_estadual_reserva` varchar(100) NOT NULL,
  `observacoes_reserva` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `obra_reserva`
--

INSERT INTO `obra_reserva` (`codigo_obra_reserva`, `nome_obra_reserva`, `nome_comercial_obra_reserva`, `data_cadastro_obra_reserva`, `tipo_registro_obra_reserva`, `endereco_obra_reserva`, `numero_obra_reserva`, `endereco_fiscal_reserva`, `numero_endereco_fiscal_reserva`, `complemento_obra_reserva`, `bairro_obra_reserva`, `municipio_obra_reserva`, `cep_obra_reserva`, `responsavel_obra_reserva`, `cpf_responsavel_obra_reserva`, `telefone_responsavel_obra_reserva`, `celular_responsavel_obra_reserva`, `email_responsavel_obra_reserva`, `cnpj_obra_reserva`, `inscricao_estadual_reserva`, `observacoes_reserva`) VALUES
(1, 'primeira obra', 'primeira obra', '2025-01-04', 'obra', 'rua 14 de julho', 0, 'rua 203', 5151, 'vale do sol 1', 'monte castelo', 'campo grande', 78, 'idail', '555.555.555-55', 9999999, 555555, 'neto_br_8@hotmail.com', 11111, 'ss', 'teste');

-- --------------------------------------------------------

--
-- Estrutura para tabela `orcamento`
--

CREATE TABLE `orcamento` (
  `codigo_orcamento` int(11) NOT NULL,
  `nivel_orcamento` int(100) NOT NULL,
  `referencia_orcamento` varchar(100) NOT NULL,
  `descricao_orcamento` varchar(100) NOT NULL,
  `quantidade_orcada_orcamento` float DEFAULT NULL,
  `unidade_orcamento` varchar(100) DEFAULT NULL,
  `preco_unitario_orcamento` decimal(15,2) DEFAULT NULL,
  `preco_total_orcamento` decimal(15,2) DEFAULT NULL,
  `codigo_servicos_composicao_orcamento` int(11) DEFAULT NULL,
  `codigo_obra` int(11) NOT NULL,
  `nome_unidade_construtiva_orcamento` varchar(100) NOT NULL,
  `registro_colado_orcamento` tinyint(1) DEFAULT NULL,
  `codigo_pai_colado_orcamento` int(11) DEFAULT NULL,
  `registro_selecionado_orcamento` tinyint(1) DEFAULT NULL,
  `codigo_pai_registro_selecionado_orcamento` int(11) DEFAULT NULL,
  `codigo_usuario_orcamento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `orcamento`
--

INSERT INTO `orcamento` (`codigo_orcamento`, `nivel_orcamento`, `referencia_orcamento`, `descricao_orcamento`, `quantidade_orcada_orcamento`, `unidade_orcamento`, `preco_unitario_orcamento`, `preco_total_orcamento`, `codigo_servicos_composicao_orcamento`, `codigo_obra`, `nome_unidade_construtiva_orcamento`, `registro_colado_orcamento`, `codigo_pai_colado_orcamento`, `registro_selecionado_orcamento`, `codigo_pai_registro_selecionado_orcamento`, `codigo_usuario_orcamento`) VALUES
(1, 1, '01', 'Unidade Habitacional Padrão', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(2, 2, '01.001', 'Fundação', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, 1, 1, 1),
(3, 3, '01.001.001', 'Fundação rasa', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, 1, 2, 1),
(74, 1, '01', 'primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(75, 2, '01.001', 'primeira etapa da primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Segunda obra', NULL, NULL, 1, 74, 1),
(76, 3, '01.001.001', 'primeira subetapa da primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Segunda obra', NULL, NULL, 1, 75, 1),
(166, 1, '01', 'primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Terceira obra', NULL, NULL, NULL, NULL, 1),
(167, 2, '01.001', 'primeira etapa da primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Terceira obra', NULL, NULL, 1, 166, 1),
(168, 3, '01.001.001', 'primeira subetapa da primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Terceira obra', NULL, NULL, 1, 167, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `orcamento_reserva`
--

CREATE TABLE `orcamento_reserva` (
  `codigo_orcamento_reserva` int(11) NOT NULL,
  `nivel_orcamento_reserva` int(11) NOT NULL,
  `referencia_orcamento_reserva` varchar(100) NOT NULL,
  `descricao_orcamento_reserva` varchar(100) NOT NULL,
  `quantidade_orcada_orcamento_reserva` float DEFAULT NULL,
  `unidade_orcamento_reserva` varchar(10) DEFAULT NULL,
  `preco_unitario_orcamento_reserva` decimal(15,4) DEFAULT NULL,
  `preco_total_orcamento_reserva` decimal(15,4) DEFAULT NULL,
  `codigo_servicos_composicao_orcamento_reserva` int(11) DEFAULT NULL,
  `codigo_obra_orcamento_reserva` int(11) DEFAULT NULL,
  `nome_unidade_construtiva_orcamento_reserva` varchar(100) NOT NULL,
  `registro_colado_orcamento_reserva` tinyint(1) DEFAULT NULL,
  `codigo_pai_colado_orcamento_reserva` int(11) DEFAULT NULL,
  `registro_selecionado_orcamento_reserva` tinyint(1) DEFAULT NULL,
  `codigo_pai_registro_selecionado_orcamento_reserva` int(11) DEFAULT NULL,
  `codigo_usuario_orcamento_reserva` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `orcamento_reserva`
--

INSERT INTO `orcamento_reserva` (`codigo_orcamento_reserva`, `nivel_orcamento_reserva`, `referencia_orcamento_reserva`, `descricao_orcamento_reserva`, `quantidade_orcada_orcamento_reserva`, `unidade_orcamento_reserva`, `preco_unitario_orcamento_reserva`, `preco_total_orcamento_reserva`, `codigo_servicos_composicao_orcamento_reserva`, `codigo_obra_orcamento_reserva`, `nome_unidade_construtiva_orcamento_reserva`, `registro_colado_orcamento_reserva`, `codigo_pai_colado_orcamento_reserva`, `registro_selecionado_orcamento_reserva`, `codigo_pai_registro_selecionado_orcamento_reserva`, `codigo_usuario_orcamento_reserva`) VALUES
(1, 1, '01', 'Unidade Habitacional Padrão', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', 0, 0, 0, 0, 1),
(2, 2, '01.001', 'Fundação', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', 0, 0, 1, 1, 1),
(3, 3, '01.001.001', 'Fundação rasa', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', 0, 0, 1, 2, 1),
(4, 4, '01.001.001.001', 'Lançamento de concreto usinado	', 3.5, 'm3', 2019.5400, 7068.3900, 5, 1, 'Primeira obra', NULL, NULL, 1, 3, 1),
(6, 2, '01.002', 'Estrutura', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(7, 3, '01.002.001', 'Alvenaria estrutural', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(10, 2, '01.003', 'Pintura e impermeabilização	', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(11, 3, '01.003.001', 'Pintura interna	', NULL, NULL, NULL, NULL, NULL, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(13, 3, '01.003.002', 'Pintura em madeira', NULL, NULL, NULL, NULL, 2, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(15, 3, '01.003.003', 'Impermeabilização', NULL, NULL, NULL, NULL, 3, 1, 'Primeira obra', NULL, NULL, NULL, NULL, 1),
(1392, 1, '01', 'primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Segunda obra', 0, 0, 0, 0, 1),
(1393, 2, '01.001', 'primeira etapa da primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Segunda obra', 0, 0, 1, 74, 1),
(1394, 3, '01.001.001', 'primeira subetapa da primeira celula construtiva', NULL, NULL, NULL, NULL, NULL, 1, 'Segunda obra', 0, 0, 1, 75, 1),
(1439, 4, '01.001.001.001', 'Impermeabilização de lajes	', 1, 'm2', 1333.1500, 1333.1500, 1, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(1440, 5, '01.001.001.002', 'Pintura acrílica interna	', 1, 'm2', 99.7000, 99.7000, 2, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(1441, 6, '01.001.001.003', 'Pintura esmalte em madeira	', 1, 'm2', 39.9700, 39.9700, 3, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(1442, 1, '02', 'segunda celula construtiva', NULL, NULL, NULL, NULL, 3, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(1443, 2, '02.001', 'primeira etapa da segunda celula construtiva', NULL, NULL, NULL, NULL, 3, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(1444, 3, '02.001.002', 'primeira subetapa da segunda celula construtiva', NULL, NULL, NULL, NULL, 3, 1, 'Segunda obra', NULL, NULL, NULL, NULL, 1),
(1499, 7, '02.000.000.001', 'Impermeabilização de lajes', 13331500, 'm2', 0.0000, 0.0000, 1, 1, 'Segunda obra', 1, 1442, NULL, NULL, 1),
(1500, 8, '02.000.000.002', 'Pintura acrílica interna', 99.7, 'm2', 0.0000, 0.0000, 2, 1, 'Segunda obra', 1, 1442, NULL, NULL, 1),
(1501, 9, '02.000.000.003', 'Pintura esmalte em madeira', 399700, 'm2', 0.0000, 0.0000, 3, 1, 'Segunda obra', 1, 1442, NULL, NULL, 1),
(1502, 10, '02.000.000.004', 'Impermeabilização de lajes', 13331500, 'm2', 0.0000, 0.0000, 1, 1, 'Segunda obra', 1, 1442, NULL, NULL, 1),
(1503, 11, '02.000.000.005', 'Pintura acrílica interna', 99.7, 'm2', 0.0000, 0.0000, 2, 1, 'Segunda obra', 1, 1442, NULL, NULL, 1),
(1504, 12, '02.000.000.006', 'Pintura esmalte em madeira', 399700, 'm2', 0.0000, 0.0000, 3, 1, 'Segunda obra', 1, 1442, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `precos`
--

CREATE TABLE `precos` (
  `codigo_precos` int(11) NOT NULL,
  `codigo_auxiliar_precos` int(11) NOT NULL,
  `descricao_detalhe` varchar(100) NOT NULL,
  `memorial_descritivo` varchar(500) NOT NULL,
  `preco_unitario` decimal(15,2) NOT NULL,
  `data_preco` date NOT NULL,
  `codigo_insumos_precos` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `servicos`
--

CREATE TABLE `servicos` (
  `codigo_servicos` int(11) NOT NULL,
  `codigo_tabela_servicos` int(11) NOT NULL,
  `nome_tabela_servicos` varchar(100) NOT NULL,
  `descricao_servicos` varchar(100) NOT NULL,
  `complemento_servicos` varchar(100) NOT NULL,
  `sinonimo_servicos` varchar(100) NOT NULL,
  `sigla_unidade_medida_servicos` varchar(100) NOT NULL,
  `descricao_unidade_medida_servicos` varchar(100) NOT NULL,
  `grupo_servicos` int(11) NOT NULL,
  `grupo_tipo_servicos` varchar(100) NOT NULL,
  `descritivo_servico` varchar(100) NOT NULL,
  `memorial_executivo_servico` varchar(100) NOT NULL,
  `codigo_servicos_formulario` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `servicos`
--

INSERT INTO `servicos` (`codigo_servicos`, `codigo_tabela_servicos`, `nome_tabela_servicos`, `descricao_servicos`, `complemento_servicos`, `sinonimo_servicos`, `sigla_unidade_medida_servicos`, `descricao_unidade_medida_servicos`, `grupo_servicos`, `grupo_tipo_servicos`, `descritivo_servico`, `memorial_executivo_servico`, `codigo_servicos_formulario`) VALUES
(1, 1, 'obra', 'Impermeabilização de lajes', 'Impermeabilização com manta	', 'm2', 'm2', 'Metro quadrado', 1, 'Impermeabilização de lajes', 'Aplicação de manta asfáltica em lajes	', 'Preparação da superfície e aplicação de manta asfáltica', 's1'),
(2, 3, 'pintura', 'Pintura acrílica interna	', 'Pintura paredes internas	', 'Tinta látex	', 'm2', 'Metro quadrado', 2, 'Pintura acrílica interna	', 'Pintura com tinta acrílica em paredes internas	', 'Pintura com duas demãos de tinta látex	', 's2'),
(3, 3, 'pintura', 'Pintura esmalte em madeira	', 'Pintura de portas e janelas	', 'Esmalte sintético	', 'm2', 'Metro quadrado', 2, 'Pintura esmalte em madeira	', 'Aplicação de esmalte sintético em madeira	', 'Lixamento e pintura com esmalte sintético	', 's3'),
(4, 1, 'obra', 'Execução de alvenaria estrutural	', 'Bloco cerâmico 14x19x39	', 'Alvenaria', 'm2', 'Metro quadrado', 4, 'Revestimento', 'Montagem de alvenaria com argamassa	', 'Alinhamento, prumo e amarração de blocos	', 's4'),
(5, 1, 'obra', 'Lançamento de concreto usinado	', 'FCK 25 MPa	', 'Concretagem', 'm3', 'Metro cúbico', 1, 'Impermeabilização', 'Lançamento e adensamento de concreto usinado	', 'Ensaio de abatimento e cura inicial	', 's5'),
(6, 3, 'pintura', 'Pintura epóxi em piso industrial	', 'Piso de alto tráfego	', 'Pintura epóxi	', 'm2', 'Metro quadrado', 2, 'Pintura', 'Aplicação de pintura epóxi com primer	', 'Limpeza, lixamento e aplicação em 2 demãos	', 's6'),
(7, 3, 'pintura', 'Impermeabilização com manta líquida	', 'Laje técnica	', 'Manta líquida	', 'm2', 'Metro quadrado', 1, 'Impermeabilização', 'Aplicação de 3 demãos cruzadas	', 'Preparação com primer e secagem controlada	', 's7'),
(8, 3, 'pintura', 'Aplicação de textura acrílica	', 'Fachadas externas	', 'Textura', 'm2', 'Metro quadrado', 2, 'Pintura', 'Aplicação manual ou com pistola	', 'Limpeza, aplicação de base e textura final	', 's8'),
(9, 1, 'obra', 'Instalação de tubulação esgoto PVC	', 'Tubos DN100	', 'Esgoto', 'm', 'Metro', 3, 'Gesso', 'Instalação com selagem e declividade correta	', 'Escavação, assentamento e reaterro	', 's9'),
(10, 1, 'obra', 'Execução de reboco interno	', 'Paredes de alvenaria	', 'Reboco', 'm2', 'Metro quadrado', 4, 'Revestimento', 'Aplicação de chapisco, emboço e reboco	', 'Cura úmida e acabamento desempenado	', 's10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `servicos_reserva`
--

CREATE TABLE `servicos_reserva` (
  `codigo_servicos_reserva` int(11) NOT NULL,
  `codigo_tabela_servicos_reserva` int(11) NOT NULL,
  `nome_tabela_servicos_reserva` varchar(100) NOT NULL,
  `descricao_servicos_reserva` varchar(100) NOT NULL,
  `complemento_servicos_reserva` varchar(100) NOT NULL,
  `sinonimo_servicos_reserva` varchar(100) NOT NULL,
  `sigla_unidade_medida_servicos_reserva` varchar(100) NOT NULL,
  `descricao_unidade_medida_servicos_reserva` varchar(100) NOT NULL,
  `grupo_servicos_reserva` int(11) NOT NULL,
  `grupo_tipo_servicos_reserva` varchar(100) NOT NULL,
  `descritivo_servicos_reserva` varchar(100) NOT NULL,
  `memorial_executivo_servicos_reserva` varchar(100) NOT NULL,
  `codigo_servicos_reserva_formulario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `servicos_reserva`
--

INSERT INTO `servicos_reserva` (`codigo_servicos_reserva`, `codigo_tabela_servicos_reserva`, `nome_tabela_servicos_reserva`, `descricao_servicos_reserva`, `complemento_servicos_reserva`, `sinonimo_servicos_reserva`, `sigla_unidade_medida_servicos_reserva`, `descricao_unidade_medida_servicos_reserva`, `grupo_servicos_reserva`, `grupo_tipo_servicos_reserva`, `descritivo_servicos_reserva`, `memorial_executivo_servicos_reserva`, `codigo_servicos_reserva_formulario`) VALUES
(1, 1, 'obra', 'Impermeabilização de lajes', 'Impermeabilização com manta', 'm2', 'm2', 'Metro quadrado', 1, 'Impermeabilização de lajes', 'Aplicação de manta asfáltica em lajes', 'Preparação da superfície e aplicação de manta asfáltica', 's1'),
(2, 3, 'pintura', 'Pintura acrílica interna	', 'Pintura paredes internas	', 'Tinta látex	', 'm2', 'Metro quadrado', 2, 'Pintura acrílica interna	', 'Pintura com tinta acrílica em paredes internas	', 'Pintura com duas demãos de tinta látex	', 's2'),
(3, 3, 'pintura', 'Pintura esmalte em madeira	', 'Pintura de portas e janelas	', 'Esmalte sintético	', 'm2', 'Metro quadrado', 2, 'Pintura esmalte em madeira	', 'Aplicação de esmalte sintético em madeira	', 'Lixamento e pintura com esmalte sintético	', 's3'),
(4, 1, 'obra', 'Execução de alvenaria estrutural	', 'Bloco cerâmico 14x19x39	', 'Alvenaria', 'm2', 'Metro quadrado', 4, 'Revestimento', 'Montagem de alvenaria com argamassa	', 'Alinhamento, prumo e amarração de blocos	', 's4'),
(5, 1, 'obra', 'Lançamento de concreto usinado	', 'FCK 25 MPa	', 'Concretagem', 'm3', 'Metro cúbico', 1, 'Impermeabilização', 'Lançamento e adensamento de concreto usinado	', 'Ensaio de abatimento e cura inicial	', 's5'),
(6, 3, 'pintura', 'Pintura epóxi em piso industrial	', 'Piso de alto tráfego	', 'Pintura epóxi	', 'm2', 'Metro quadrado', 2, 'Pintura', 'Aplicação de pintura epóxi com primer	', 'Limpeza, lixamento e aplicação em 2 demãos	', 's6'),
(7, 3, 'pintura', 'Impermeabilização com manta líquida	', 'Laje técnica	', 'Manta líquida	', 'm2', 'Metro quadrado', 1, 'Impermeabilização', 'Aplicação de 3 demãos cruzadas	', 'Preparação com primer e secagem controlada	', 's7'),
(8, 3, 'pintura', 'Aplicação de textura acrílica	', 'Fachadas externas	', 'Textura', 'm2', 'Metro quadrado', 2, 'Pintura', 'Aplicação manual ou com pistola	', 'Limpeza, aplicação de base e textura final	', 's8'),
(9, 1, 'obra', 'Instalação de tubulação esgoto PVC	', 'Tubos DN100	', 'Esgoto', 'm', 'Metro', 3, 'Gesso', 'Instalação com selagem e declividade correta	', 'Escavação, assentamento e reaterro	', 's9'),
(10, 1, 'obra', 'Execução de reboco interno	', 'Paredes de alvenaria	', 'Reboco', 'm2', 'Metro quadrado', 4, 'Revestimento', 'Aplicação de chapisco, emboço e reboco	', 'Cura úmida e acabamento desempenado	', 's10');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tabelas`
--

CREATE TABLE `tabelas` (
  `codigo_tabela` int(11) NOT NULL,
  `numero_tabela` int(11) NOT NULL,
  `nome_tabela` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `tabelas`
--

INSERT INTO `tabelas` (`codigo_tabela`, `numero_tabela`, `nome_tabela`) VALUES
(1, 1, 'obra'),
(2, 2, 'engenharia'),
(3, 3, 'pintura'),
(4, 4, 'reforma'),
(6, 5, 'hidráulica'),
(7, 6, 'estrutura'),
(8, 7, 'fundação'),
(9, 8, 'instalação elétrica'),
(10, 9, 'acabamento'),
(11, 10, 'paisagismo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tabelas_reserva`
--

CREATE TABLE `tabelas_reserva` (
  `codigo_tabela_reserva` int(11) NOT NULL,
  `numero_tabela_reserva` int(11) NOT NULL,
  `nome_tabela_reserva` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tabelas_reserva`
--

INSERT INTO `tabelas_reserva` (`codigo_tabela_reserva`, `numero_tabela_reserva`, `nome_tabela_reserva`) VALUES
(1, 1, 'obra'),
(2, 2, 'engenharia'),
(3, 3, 'pintura'),
(4, 4, 'reforma'),
(5, 5, 'hidráulica'),
(6, 6, 'estrutura'),
(7, 7, 'fundação'),
(8, 8, 'instalação elétrica'),
(9, 9, 'acabamento'),
(10, 10, 'paisagismo'),
(12, 10, 'paisagismo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade_construtiva`
--

CREATE TABLE `unidade_construtiva` (
  `codigo_unidade_construtiva` int(11) NOT NULL,
  `nome_unidade_construtiva` varchar(100) NOT NULL,
  `numero_repeticoes_unidade_construtiva` int(11) NOT NULL,
  `sigla_unidade_medida_unidade_construtiva` varchar(50) NOT NULL,
  `unidade_medida_unidade_construtiva` varchar(50) NOT NULL,
  `codigo_obra` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `unidade_construtiva`
--

INSERT INTO `unidade_construtiva` (`codigo_unidade_construtiva`, `nome_unidade_construtiva`, `numero_repeticoes_unidade_construtiva`, `sigla_unidade_medida_unidade_construtiva`, `unidade_medida_unidade_construtiva`, `codigo_obra`) VALUES
(1, 'Primeira obra', 1, 'un', 'Unidade', 1),
(2, 'Segunda obra', 1, 'un', 'Unidade', 1),
(3, 'Terceira obra', 1, 'h', 'Hora', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade_construtiva_reserva`
--

CREATE TABLE `unidade_construtiva_reserva` (
  `codigo_unidade_construtiva_reserva` int(11) NOT NULL,
  `nome_unidade_construtiva_reserva` int(100) NOT NULL,
  `numero_repeticoes_unidade_construtiva_reserva` int(11) NOT NULL,
  `sigla_unidade_medida_unidade_construtiva_reserva` varchar(100) NOT NULL,
  `unidade_medida_unidade_construtiva_reserva` varchar(100) NOT NULL,
  `codigo_obra_reserva` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `unidade_construtiva_reserva`
--

INSERT INTO `unidade_construtiva_reserva` (`codigo_unidade_construtiva_reserva`, `nome_unidade_construtiva_reserva`, `numero_repeticoes_unidade_construtiva_reserva`, `sigla_unidade_medida_unidade_construtiva_reserva`, `unidade_medida_unidade_construtiva_reserva`, `codigo_obra_reserva`) VALUES
(1, 0, 1, 'un', 'Primeira obra', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade_medida`
--

CREATE TABLE `unidade_medida` (
  `codigo_unidade_medida` int(11) NOT NULL,
  `sigla_unidade_medida` varchar(100) NOT NULL,
  `descricao_unidade_medida` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `unidade_medida`
--

INSERT INTO `unidade_medida` (`codigo_unidade_medida`, `sigla_unidade_medida`, `descricao_unidade_medida`) VALUES
(1, 'kg', 'Quilograma'),
(2, 'm', 'Metro'),
(3, 'm2', 'Metro quadrado'),
(4, 'm3', 'Metro cúbico'),
(5, 'l', 'Litro'),
(6, 'un', 'Unidade'),
(7, 'h', 'Hora'),
(8, 'mm', 'Milímetro'),
(9, 'cm', 'Centímetro'),
(10, 'dam', 'Decâmetro'),
(12, 'pç', 'Peça');

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade_medida_insumos_reserva`
--

CREATE TABLE `unidade_medida_insumos_reserva` (
  `codigo_unidade_medida_insumos_reserva` int(11) NOT NULL,
  `sigla_unidade_medida_insumos_reserva` varchar(100) NOT NULL,
  `descricao_unidade_medida_insumos_reserva` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `unidade_medida_insumos_reserva`
--

INSERT INTO `unidade_medida_insumos_reserva` (`codigo_unidade_medida_insumos_reserva`, `sigla_unidade_medida_insumos_reserva`, `descricao_unidade_medida_insumos_reserva`) VALUES
(1, 'm2', 'Metros quadrados'),
(2, 'c', 'Centimetros'),
(3, 'm', 'Milimetro'),
(4, 'd', 'Decimetro'),
(5, 'dam', 'Decâmetro'),
(6, 'm4', 'metros quadriculos'),
(7, 't', 'Tonelada'),
(8, 'mm', 'Milímetro'),
(9, 'cm', 'Centímetro'),
(10, 'dam', 'Decâmetro'),
(11, 'teste', 'teste'),
(12, 'pç', 'Peça');

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade_medida_servicos`
--

CREATE TABLE `unidade_medida_servicos` (
  `codigo_unidade_medida_servicos` int(11) NOT NULL,
  `sigla_unidade_medida_servicos` varchar(100) NOT NULL,
  `descricao_unidade_medida_servicos` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `unidade_medida_servicos`
--

INSERT INTO `unidade_medida_servicos` (`codigo_unidade_medida_servicos`, `sigla_unidade_medida_servicos`, `descricao_unidade_medida_servicos`) VALUES
(1, 'kg', 'Quilograma'),
(2, 'm', 'Metro'),
(3, 'm²', 'Metro quadrado'),
(4, 'm³', 'Metro cúbico'),
(5, 'l', 'Litro'),
(6, 'un', 'Unidade'),
(7, 'h', 'Hora'),
(8, 'mm', 'Milímetro'),
(9, 'cm', 'Centímetro'),
(10, 'pç', 'Peça');

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade_medida_servicos_reserva`
--

CREATE TABLE `unidade_medida_servicos_reserva` (
  `codigo_unidade_medida_servicos_reserva` int(11) NOT NULL,
  `sigla_unidade_medida_servicos_reserva` varchar(100) NOT NULL,
  `descricao_unidade_medida_servicos` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `unidade_medida_servicos_reserva`
--

INSERT INTO `unidade_medida_servicos_reserva` (`codigo_unidade_medida_servicos_reserva`, `sigla_unidade_medida_servicos_reserva`, `descricao_unidade_medida_servicos`) VALUES
(1, 'm2', '100'),
(2, 'm5', '200'),
(3, 'cm', 'cubicos'),
(4, 'm³', 'Metro cúbico'),
(5, 'l', 'Litro'),
(6, 'un', 'Unidade'),
(7, 'h', 'Hora'),
(8, 'mm', 'Milímetro'),
(9, 'cm', 'Centímetro'),
(10, 'pç', 'Peça');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `codigo_usuario` int(11) NOT NULL,
  `login_usuario` varchar(100) NOT NULL,
  `senha_usuario` varchar(100) NOT NULL,
  `nome_usuario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`codigo_usuario`, `login_usuario`, `senha_usuario`, `nome_usuario`) VALUES
(1, 'idail', 'e10adc3949ba59abbe56e057f20f883e', 'Idail Neto'),
(2, 'ralf', '827ccb0eea8a706c4c34a16891f84e7b', 'Ralf Diego Mota');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `composicao`
--
ALTER TABLE `composicao`
  ADD PRIMARY KEY (`codigo_composicao`),
  ADD KEY `chave_estrangeira_composicao_insumos` (`codigo_composicao_insumos`),
  ADD KEY `chave_estrangeira_composicao_servicos` (`codigo_composicao_servicos`),
  ADD KEY `codigo_servicos` (`codigo_servicos`);

--
-- Índices de tabela `composicao_reserva`
--
ALTER TABLE `composicao_reserva`
  ADD PRIMARY KEY (`codigo_composicao_reserva`),
  ADD KEY `codigo_composicao_insumos_reserva` (`codigo_composicao_insumos_reserva`),
  ADD KEY `codigo_composicao_servicos_reserva` (`codigo_composicao_servicos_reserva`),
  ADD KEY `codigo_servicos_reserva` (`codigo_servicos_reserva`);

--
-- Índices de tabela `controle_registro_reserva`
--
ALTER TABLE `controle_registro_reserva`
  ADD PRIMARY KEY (`codigo_registro_reserva`),
  ADD KEY `codigo_orcamento_registro_reserva` (`codigo_obra_registro_reserva`),
  ADD KEY `codigo_unidade_construtiva_registro_reserva` (`codigo_unidade_construtiva_registro_reserva`);

--
-- Índices de tabela `detalhes`
--
ALTER TABLE `detalhes`
  ADD PRIMARY KEY (`codigo_detalhes`),
  ADD KEY `chave_estrangeira_detalhes_precos_tabelas` (`codigo_insumos_detalhes_precos`) USING BTREE;

--
-- Índices de tabela `detalhes_reserva`
--
ALTER TABLE `detalhes_reserva`
  ADD PRIMARY KEY (`codigo_detalhes_reserva`),
  ADD KEY `codigo_insumos_detalhes_reserva` (`codigo_insumos_detalhes_reserva`);

--
-- Índices de tabela `grupo_principal`
--
ALTER TABLE `grupo_principal`
  ADD PRIMARY KEY (`codigo_grupo_principal`),
  ADD UNIQUE KEY `numero_grupo_principal` (`numero_grupo_principal`);

--
-- Índices de tabela `grupo_principal_insumos_reserva`
--
ALTER TABLE `grupo_principal_insumos_reserva`
  ADD PRIMARY KEY (`codigo_grupo_principal_insumos_reserva`);

--
-- Índices de tabela `grupo_principal_servicos`
--
ALTER TABLE `grupo_principal_servicos`
  ADD PRIMARY KEY (`codigo_grupo_principal_servicos`),
  ADD UNIQUE KEY `numero_grupo_principal_servicos` (`numero_grupo_principal_servicos`);

--
-- Índices de tabela `grupo_principal_servicos_reserva`
--
ALTER TABLE `grupo_principal_servicos_reserva`
  ADD PRIMARY KEY (`codigo_grupo_principal_servicos_reserva`);

--
-- Índices de tabela `grupo_secundario`
--
ALTER TABLE `grupo_secundario`
  ADD PRIMARY KEY (`codigo_grupo_secundario`),
  ADD KEY `chave_estrangeira_grupo_principal_secundario` (`codigo_grupo_principal`);

--
-- Índices de tabela `grupo_secundario_insumos_reserva`
--
ALTER TABLE `grupo_secundario_insumos_reserva`
  ADD PRIMARY KEY (`codigo_grupo_secundario_reserva`),
  ADD KEY `codigo_grupo_principal_reserva` (`codigo_grupo_principal_reserva`);

--
-- Índices de tabela `grupo_secundario_servicos`
--
ALTER TABLE `grupo_secundario_servicos`
  ADD PRIMARY KEY (`codigo_grupo_secundario_servicos`),
  ADD KEY `chave_estrangeira_grupo_servicos_principal_secundario` (`codigo_grupo_principal_servicos`);

--
-- Índices de tabela `grupo_secundario_servicos_reserva`
--
ALTER TABLE `grupo_secundario_servicos_reserva`
  ADD PRIMARY KEY (`codigo_grupo_secundario_servicos_reserva`),
  ADD KEY `codigo_grupo_principal_servicos_reserva` (`codigo_grupo_principal_servicos_reserva`);

--
-- Índices de tabela `insumos`
--
ALTER TABLE `insumos`
  ADD PRIMARY KEY (`codigo_insumo`),
  ADD KEY `chave_estrangeira_insumos_tabelas` (`codigo_tabela_insumos`),
  ADD KEY `codigo_insumos_formulario` (`codigo_insumos_formulario`);

--
-- Índices de tabela `insumos_reserva`
--
ALTER TABLE `insumos_reserva`
  ADD PRIMARY KEY (`codigo_insumo_reserva`),
  ADD KEY `codigo_insumo_formulario_` (`codigo_insumo_reserva_formulario`);

--
-- Índices de tabela `obra`
--
ALTER TABLE `obra`
  ADD PRIMARY KEY (`codigo_obra`);

--
-- Índices de tabela `obra_reserva`
--
ALTER TABLE `obra_reserva`
  ADD PRIMARY KEY (`codigo_obra_reserva`);

--
-- Índices de tabela `orcamento`
--
ALTER TABLE `orcamento`
  ADD PRIMARY KEY (`codigo_orcamento`),
  ADD KEY `chave_estrangeira_orcamento_obra` (`codigo_obra`),
  ADD KEY `codigo_servicos_orcamento` (`codigo_servicos_composicao_orcamento`);

--
-- Índices de tabela `orcamento_reserva`
--
ALTER TABLE `orcamento_reserva`
  ADD PRIMARY KEY (`codigo_orcamento_reserva`),
  ADD KEY `chave_estrangeira_orcamento_reserva_obra` (`codigo_obra_orcamento_reserva`),
  ADD KEY `codigo_servicos_composicao_orcamento_reserva` (`codigo_servicos_composicao_orcamento_reserva`);

--
-- Índices de tabela `precos`
--
ALTER TABLE `precos`
  ADD PRIMARY KEY (`codigo_precos`),
  ADD KEY `chave_estrangeira_precos_insumos` (`codigo_insumos_precos`);

--
-- Índices de tabela `servicos`
--
ALTER TABLE `servicos`
  ADD PRIMARY KEY (`codigo_servicos`),
  ADD KEY `chave_estrangeira_servicos_tabelas` (`codigo_tabela_servicos`),
  ADD KEY `codigo_servicos_formulario` (`codigo_servicos_formulario`);

--
-- Índices de tabela `servicos_reserva`
--
ALTER TABLE `servicos_reserva`
  ADD PRIMARY KEY (`codigo_servicos_reserva`),
  ADD KEY `codigo_servicos_reserva_formulario` (`codigo_servicos_reserva_formulario`);

--
-- Índices de tabela `tabelas`
--
ALTER TABLE `tabelas`
  ADD PRIMARY KEY (`codigo_tabela`),
  ADD KEY `numero_tabela` (`numero_tabela`);

--
-- Índices de tabela `tabelas_reserva`
--
ALTER TABLE `tabelas_reserva`
  ADD PRIMARY KEY (`codigo_tabela_reserva`),
  ADD KEY `numero_tabela_reserva` (`numero_tabela_reserva`);

--
-- Índices de tabela `unidade_construtiva`
--
ALTER TABLE `unidade_construtiva`
  ADD PRIMARY KEY (`codigo_unidade_construtiva`),
  ADD KEY `codigo_obra` (`codigo_obra`);

--
-- Índices de tabela `unidade_construtiva_reserva`
--
ALTER TABLE `unidade_construtiva_reserva`
  ADD PRIMARY KEY (`codigo_unidade_construtiva_reserva`),
  ADD KEY `codigo_obra_reserva` (`codigo_obra_reserva`);

--
-- Índices de tabela `unidade_medida`
--
ALTER TABLE `unidade_medida`
  ADD PRIMARY KEY (`codigo_unidade_medida`);

--
-- Índices de tabela `unidade_medida_insumos_reserva`
--
ALTER TABLE `unidade_medida_insumos_reserva`
  ADD PRIMARY KEY (`codigo_unidade_medida_insumos_reserva`);

--
-- Índices de tabela `unidade_medida_servicos`
--
ALTER TABLE `unidade_medida_servicos`
  ADD PRIMARY KEY (`codigo_unidade_medida_servicos`);

--
-- Índices de tabela `unidade_medida_servicos_reserva`
--
ALTER TABLE `unidade_medida_servicos_reserva`
  ADD PRIMARY KEY (`codigo_unidade_medida_servicos_reserva`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`codigo_usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `composicao`
--
ALTER TABLE `composicao`
  MODIFY `codigo_composicao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `composicao_reserva`
--
ALTER TABLE `composicao_reserva`
  MODIFY `codigo_composicao_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `controle_registro_reserva`
--
ALTER TABLE `controle_registro_reserva`
  MODIFY `codigo_registro_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de tabela `detalhes`
--
ALTER TABLE `detalhes`
  MODIFY `codigo_detalhes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `detalhes_reserva`
--
ALTER TABLE `detalhes_reserva`
  MODIFY `codigo_detalhes_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de tabela `grupo_principal`
--
ALTER TABLE `grupo_principal`
  MODIFY `codigo_grupo_principal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `grupo_principal_insumos_reserva`
--
ALTER TABLE `grupo_principal_insumos_reserva`
  MODIFY `codigo_grupo_principal_insumos_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `grupo_principal_servicos`
--
ALTER TABLE `grupo_principal_servicos`
  MODIFY `codigo_grupo_principal_servicos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `grupo_principal_servicos_reserva`
--
ALTER TABLE `grupo_principal_servicos_reserva`
  MODIFY `codigo_grupo_principal_servicos_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `grupo_secundario`
--
ALTER TABLE `grupo_secundario`
  MODIFY `codigo_grupo_secundario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `grupo_secundario_insumos_reserva`
--
ALTER TABLE `grupo_secundario_insumos_reserva`
  MODIFY `codigo_grupo_secundario_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `grupo_secundario_servicos`
--
ALTER TABLE `grupo_secundario_servicos`
  MODIFY `codigo_grupo_secundario_servicos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `grupo_secundario_servicos_reserva`
--
ALTER TABLE `grupo_secundario_servicos_reserva`
  MODIFY `codigo_grupo_secundario_servicos_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `insumos`
--
ALTER TABLE `insumos`
  MODIFY `codigo_insumo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `insumos_reserva`
--
ALTER TABLE `insumos_reserva`
  MODIFY `codigo_insumo_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `obra`
--
ALTER TABLE `obra`
  MODIFY `codigo_obra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `obra_reserva`
--
ALTER TABLE `obra_reserva`
  MODIFY `codigo_obra_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `orcamento`
--
ALTER TABLE `orcamento`
  MODIFY `codigo_orcamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT de tabela `orcamento_reserva`
--
ALTER TABLE `orcamento_reserva`
  MODIFY `codigo_orcamento_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1765;

--
-- AUTO_INCREMENT de tabela `precos`
--
ALTER TABLE `precos`
  MODIFY `codigo_precos` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `servicos`
--
ALTER TABLE `servicos`
  MODIFY `codigo_servicos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `servicos_reserva`
--
ALTER TABLE `servicos_reserva`
  MODIFY `codigo_servicos_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `tabelas`
--
ALTER TABLE `tabelas`
  MODIFY `codigo_tabela` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `tabelas_reserva`
--
ALTER TABLE `tabelas_reserva`
  MODIFY `codigo_tabela_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `unidade_construtiva`
--
ALTER TABLE `unidade_construtiva`
  MODIFY `codigo_unidade_construtiva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `unidade_construtiva_reserva`
--
ALTER TABLE `unidade_construtiva_reserva`
  MODIFY `codigo_unidade_construtiva_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `unidade_medida`
--
ALTER TABLE `unidade_medida`
  MODIFY `codigo_unidade_medida` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `unidade_medida_insumos_reserva`
--
ALTER TABLE `unidade_medida_insumos_reserva`
  MODIFY `codigo_unidade_medida_insumos_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de tabela `unidade_medida_servicos`
--
ALTER TABLE `unidade_medida_servicos`
  MODIFY `codigo_unidade_medida_servicos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `unidade_medida_servicos_reserva`
--
ALTER TABLE `unidade_medida_servicos_reserva`
  MODIFY `codigo_unidade_medida_servicos_reserva` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `codigo_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `composicao`
--
ALTER TABLE `composicao`
  ADD CONSTRAINT `chave_estrangeira_composicao_servicos` FOREIGN KEY (`codigo_servicos`) REFERENCES `servicos` (`codigo_servicos`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `composicao_reserva`
--
ALTER TABLE `composicao_reserva`
  ADD CONSTRAINT `chave_estrangeira_composicao_reserva_servico_reserva` FOREIGN KEY (`codigo_servicos_reserva`) REFERENCES `servicos_reserva` (`codigo_servicos_reserva`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `controle_registro_reserva`
--
ALTER TABLE `controle_registro_reserva`
  ADD CONSTRAINT `chave_estrangeira_obra_registro_reserva` FOREIGN KEY (`codigo_obra_registro_reserva`) REFERENCES `obra` (`codigo_obra`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chave_estrangeira_unidade_construtiva_registro_reserva` FOREIGN KEY (`codigo_unidade_construtiva_registro_reserva`) REFERENCES `unidade_construtiva` (`codigo_unidade_construtiva`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `detalhes`
--
ALTER TABLE `detalhes`
  ADD CONSTRAINT `chave_estrangeira_detalhes_precos_insumos` FOREIGN KEY (`codigo_insumos_detalhes_precos`) REFERENCES `insumos` (`codigo_insumos_formulario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `detalhes_reserva`
--
ALTER TABLE `detalhes_reserva`
  ADD CONSTRAINT `chave_estrangeira_detalhes_reserva_insumos_reserva` FOREIGN KEY (`codigo_insumos_detalhes_reserva`) REFERENCES `insumos_reserva` (`codigo_insumo_reserva_formulario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `grupo_secundario_insumos_reserva`
--
ALTER TABLE `grupo_secundario_insumos_reserva`
  ADD CONSTRAINT `chave_estrangeira_grupo_secundario_insumos_grupo_principal` FOREIGN KEY (`codigo_grupo_principal_reserva`) REFERENCES `grupo_principal_insumos_reserva` (`codigo_grupo_principal_insumos_reserva`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `orcamento`
--
ALTER TABLE `orcamento`
  ADD CONSTRAINT `chave_estrangeira_orcamento_obra` FOREIGN KEY (`codigo_obra`) REFERENCES `obra` (`codigo_obra`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chave_estrangeira_orcamento_servicos_composicao` FOREIGN KEY (`codigo_servicos_composicao_orcamento`) REFERENCES `composicao` (`codigo_servicos`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `orcamento_reserva`
--
ALTER TABLE `orcamento_reserva`
  ADD CONSTRAINT `chave_estrangeira_composicao_orcamento_reserva` FOREIGN KEY (`codigo_servicos_composicao_orcamento_reserva`) REFERENCES `composicao` (`codigo_servicos`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chave_estrangeira_orcamento_reserva_obra` FOREIGN KEY (`codigo_obra_orcamento_reserva`) REFERENCES `obra` (`codigo_obra`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `unidade_construtiva`
--
ALTER TABLE `unidade_construtiva`
  ADD CONSTRAINT `chave_estrangeira_unidade_construtiva_obra` FOREIGN KEY (`codigo_obra`) REFERENCES `obra` (`codigo_obra`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `unidade_construtiva_reserva`
--
ALTER TABLE `unidade_construtiva_reserva`
  ADD CONSTRAINT `chave_estrangeira_unidade_construtiva_reserva_obra_reserva` FOREIGN KEY (`codigo_obra_reserva`) REFERENCES `obra_reserva` (`codigo_obra_reserva`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
