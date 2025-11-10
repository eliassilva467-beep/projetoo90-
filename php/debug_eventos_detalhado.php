<?php
require 'conexao.php';

try {
    echo "<h2>Debug dos Eventos</h2>";
    
    // 1. Verifica a existência da tabela
    $tables = $pdo->query("SHOW TABLES LIKE 'eventos'")->fetchAll();
    echo "<p>1. Tabela 'eventos' existe? " . (count($tables) > 0 ? 'Sim' : 'Não') . "</p>";
    
    if(count($tables) > 0) {
        // 2. Mostra a estrutura da tabela
        echo "<h3>2. Estrutura da tabela:</h3>";
        $columns = $pdo->query("SHOW COLUMNS FROM eventos")->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>";
        print_r($columns);
        echo "</pre>";
        
        // 3. Verifica quantidade total de eventos
        $total = $pdo->query("SELECT COUNT(*) FROM eventos")->fetchColumn();
        echo "<p>3. Total de eventos na tabela: " . $total . "</p>";
        
        // 4. Verifica eventos aprovados (se a coluna existir)
        $hasAprovado = false;
        foreach($columns as $col) {
            if($col['Field'] === 'aprovado') {
                $hasAprovado = true;
                break;
            }
        }
        
        if($hasAprovado) {
            $aprovados = $pdo->query("SELECT COUNT(*) FROM eventos WHERE aprovado = 1")->fetchColumn();
            echo "<p>4. Total de eventos aprovados: " . $aprovados . "</p>";
        }
        
        // 5. Lista os últimos 3 eventos
        echo "<h3>5. Últimos 3 eventos:</h3>";
        $stmt = $pdo->query("SELECT * FROM eventos ORDER BY data_evento ASC LIMIT 3");
        $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>";
        print_r($eventos);
        echo "</pre>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}
?>