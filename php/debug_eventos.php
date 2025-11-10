<?php
require 'conexao.php';

try {
    // Verifica se existem eventos na tabela
    $sql = "SELECT * FROM eventos";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Eventos no banco de dados:</h2>";
    echo "<pre>";
    if(count($eventos) > 0) {
        foreach($eventos as $evento) {
            print_r($evento);
            echo "\n-------------------\n";
        }
    } else {
        echo "Nenhum evento encontrado na tabela.";
    }
    echo "</pre>";
    
    // Mostra a estrutura da tabela
    echo "<h2>Estrutura da tabela eventos:</h2>";
    echo "<pre>";
    $stmt = $pdo->query("DESCRIBE eventos");
    $estrutura = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($estrutura);
    echo "</pre>";
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>