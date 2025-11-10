<?php
// Retorna JSON com o estado de autenticação da sessão
header('Content-Type: application/json; charset=utf-8');
session_start();
$response = ['logged' => false, 'name' => ''];
if (isset($_SESSION['usuario_id'])) {
    $response['logged'] = true;
    // nome seguro
    $response['name'] = isset($_SESSION['usuario_nome']) ? $_SESSION['usuario_nome'] : '';
}
echo json_encode($response);
exit;
?>
