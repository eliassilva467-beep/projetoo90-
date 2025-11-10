<?php
require 'conexao.php';

try {
    // Adiciona a coluna 'aprovado' se ela não existir
    $sql = "ALTER TABLE eventos ADD COLUMN IF NOT EXISTS aprovado TINYINT(1) DEFAULT 0";
    $pdo->exec($sql);
    
    // Atualiza todos os eventos existentes para aprovado = 1 (opcional)
    $sql = "UPDATE eventos SET aprovado = 1 WHERE aprovado IS NULL";
    $pdo->exec($sql);
    
    echo "Coluna 'aprovado' foi adicionada com sucesso!";
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>