<?php
/**
 * Script simples para adicionar a coluna `is_admin` na tabela `usuarios`.
 * Uso: abra no navegador: http://localhost/ttttesste/php/run_add_is_admin.php
 */
try {
    require_once __DIR__ . '/conexao.php'; // fornece $pdo
} catch (\Throwable $e) {
    echo "Erro ao incluir conexao.php: " . htmlspecialchars($e->getMessage());
    exit;
}

// Checa se a coluna já existe
$dbName = null;
try {
    $stmt = $pdo->query('select database() as db');
    $row = $stmt->fetch();
    $dbName = $row['db'] ?? null;
} catch (\Throwable $e) {
    // continue
}

if (!$dbName) {
    echo "Não foi possível determinar o banco de dados atual. Verifique conexao.php.";
    exit;
}

$check = $pdo->prepare("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'usuarios' AND COLUMN_NAME = 'is_admin'");
$check->execute([$dbName]);
$exists = (int)$check->fetchColumn() > 0;

if ($exists) {
    echo "A coluna 'is_admin' já existe na tabela 'usuarios'. Nada a fazer.";
    exit;
}

// Executa o ALTER TABLE
try {
    $sql = "ALTER TABLE `usuarios` ADD COLUMN `is_admin` TINYINT(1) NOT NULL DEFAULT 0";
    $pdo->exec($sql);
    echo "Coluna 'is_admin' adicionada com sucesso na tabela 'usuarios'.\n";
    echo "Agora marque um usuário como admin no phpMyAdmin ou com SQL: UPDATE usuarios SET is_admin = 1 WHERE id = <ID>;";
} catch (\Throwable $e) {
    echo "Erro ao executar ALTER TABLE: " . htmlspecialchars($e->getMessage());
}
