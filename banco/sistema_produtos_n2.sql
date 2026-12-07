-- Banco de dados do Sistema de Produtos (N2)
-- 3 tabelas: usuarios -> categorias -> produtos
-- Importe este arquivo no phpMyAdmin (aba "Importar") ou rode no MySQL.

CREATE DATABASE IF NOT EXISTS `sistema_produtos_n2`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sistema_produtos_n2`;

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_categoria_por_usuario` (`id_usuarios`,`nome`),
  CONSTRAINT `categorias_ibfk_1` FOREIGN KEY (`id_usuarios`)
    REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `produtos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `id_categorias` int(11) NOT NULL,
  `id_usuarios` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_categorias` (`id_categorias`),
  KEY `id_usuarios` (`id_usuarios`),
  CONSTRAINT `produtos_ibfk_1` FOREIGN KEY (`id_categorias`)
    REFERENCES `categorias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `produtos_ibfk_2` FOREIGN KEY (`id_usuarios`)
    REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
