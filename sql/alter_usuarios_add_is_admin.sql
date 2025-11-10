-- SQL: adiciona coluna is_admin à tabela usuarios
-- Rode este script no phpMyAdmin no mesmo banco (`sistema_login`)

ALTER TABLE `usuarios`
ADD COLUMN `is_admin` TINYINT(1) NOT NULL DEFAULT 0;

-- Depois de executar, marque um usuário como admin (exemplo id=1):
-- UPDATE usuarios SET is_admin = 1 WHERE id = 1;
