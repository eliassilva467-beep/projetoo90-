-- SQL: criar tabela `eventos`
-- Rode este script no phpMyAdmin (escolha o banco usado por php/conexao.php, por padrão `sistema_login`).

CREATE TABLE IF NOT EXISTS `eventos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `imagem` VARCHAR(255) DEFAULT NULL,
  `data_evento` DATE NOT NULL,
  `local_evento` VARCHAR(255) NOT NULL,
  `descricao` TEXT NOT NULL,
  `programacao` JSON DEFAULT NULL,
  `approved` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
