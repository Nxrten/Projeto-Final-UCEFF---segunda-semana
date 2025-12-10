-- ======================================================================
--  NOVA ESTRUTURA COMPLETA DO BANCO "o.s" (AGORA COM CAMPO CEP)
-- ======================================================================

DROP DATABASE IF EXISTS `o.s`;
CREATE DATABASE `o.s` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `o.s`;

-- ======================================================
--  TABELA CLIENTES
-- ======================================================

CREATE TABLE `clientes` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `endereco` VARCHAR(200) DEFAULT NULL,
  `bairro` VARCHAR(100) DEFAULT NULL,
  `cidade` VARCHAR(100) DEFAULT 'Chapecó',
  `cep` VARCHAR(20) DEFAULT NULL,
  `telefone` VARCHAR(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ======================================================
--  DADOS DE CLIENTES
-- ======================================================

INSERT INTO `clientes` (`nome`, `endereco`, `bairro`, `cidade`, `cep`, `telefone`) VALUES
('Ana Ribeiro', 'Rua das Palmeiras, 120', 'Centro', 'Chapecó', '89801-200', '(49) 99945-2211'),
('Carlos Mendes', 'Av. Getúlio Vargas, 500', 'Centro', 'Chapecó', '89801-210', '(49) 98877-1100'),
('Fernanda Silva', 'Rua João da Rocha, 150', 'Passo dos Fortes', 'Chapecó', '89803-005', '(49) 99730-4491'),
('Marcos Paulo', 'Rua Marechal Bormann, 900', 'Bela Vista', 'Chapecó', '89802-450', '(49) 99120-6644'),
('Bruna Duarte', 'Rua Uruguai, 300', 'Centro', 'Chapecó', '89801-140', '(49) 99880-1132'),
('João Pedro', 'Rua Cunha Porã, 444', 'São Cristóvão', 'Chapecó', '89803-300', '(49) 98888-7654'),
('Patrícia Gomes', 'Rua Barão do Rio Branco, 222', 'Centro', 'Chapecó', '89801-030', '(49) 99155-0044'),
('Rafael Antunes', 'Rua Condá, 1001', 'Centro', 'Chapecó', '89801-050', '(49) 99670-9988'),
('Silvia Machado', 'Av. São Pedro, 1900', 'Efapi', 'Chapecó', '89809-200', '(49) 99777-3001'),
('Eduardo Farias', 'Rua Jacutinga, 89', 'Palmital', 'Chapecó', '89806-120', '(49) 99900-4400');

-- ======================================================
--  TABELA SERVIÇOS
-- ======================================================

CREATE TABLE `servicos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` INT(11) NOT NULL,
  `modelo_cortina` VARCHAR(100) NOT NULL,
  `tamanho` VARCHAR(50) DEFAULT NULL,
  `valor` VARCHAR(50) DEFAULT NULL,
  `informacoes` TEXT DEFAULT NULL,
  `data_abertura` DATE DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'Orçamento',
  `observacoes` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `servicos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ======================================================
--  ORDENS DE SERVIÇO
-- ======================================================

INSERT INTO servicos
(cliente_id, modelo_cortina, tamanho, valor, informacoes, data_abertura, status, observacoes)
VALUES
(1, 'Persiana Horizontal PVC', '1,80x1,40m', 'R$1500', 'Instalação na sala principal.', '2025-01-15', 'Visita agendada', ''),
(2, 'Cortina Blackout', '2,20x2,05m', 'R$350', 'Cliente pediu instalação urgente.', '2025-01-16', 'Orçamento', ''),
(3, 'Cortina Rolô Translúcida', '1,50mx1,10', 'R$500', 'Instalação no quarto do casal.', '2025-01-17', 'Orçamento aceito', ''),
(4, 'Cortina de Tecido Dupla', '2,40x7,80m', 'R$12850', 'Precisa suporte reforçado.', '2025-01-18', 'Instalação', ''),
(5, 'Persiana Vertical Tecido', '2,00x3,40m', 'R$3000', 'Janelas amplas.', '2025-01-19', 'Venda finalizada', 'Cliente satisfeito.'),
(6, 'Cortina Blackout Premium', '1,90x3,05m', 'R$450', 'Instalação no escritório.', '2025-01-20', 'Desistiu da venda', 'Cliente alegou custo alto.'),
(7, 'Cortina Rolô Solar 5%', '1,60x2,05m', 'R$520', 'Ambiente muito iluminado.', '2025-01-21', 'Visita agendada', ''),
(8, 'Persiana Alumínio 25mm', '1,40x2,40m', 'R$850', 'Troca de modelo antigo.', '2025-01-22', 'Orçamento aceito', ''),
(9, 'Cortina Wave', '2,10x3,08m', 'R$1220', 'Suportes duplos.', '2025-01-23', 'Instalação', ''),
(10, 'Rolô Blackout + Translúcida (Dupla)', '2,30x4,50m', 'R$1900', 'Sistema duplo.', '2025-01-24', 'Venda finalizada', '');
