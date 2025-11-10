<?php
session_start();
require_once __DIR__ . '/conexao.php';

function isAdmin($pdo) {
    if (!isset($_SESSION['usuario_id'])) return false;
    try {
        $stmt = $pdo->prepare('SELECT is_admin FROM usuarios WHERE id = ?');
        $stmt->execute([$_SESSION['usuario_id']]);
        $row = $stmt->fetch();
        return $row && !empty($row['is_admin']);
    } catch (\Throwable $e) {
        return false;
    }
}

if (!isAdmin($pdo)) {
    header('Location: login.php?redirect=../php/admin_events.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'], $_POST['action'])) {
    header('Location: admin_events.php');
    exit;
}

$id = (int)$_POST['id'];
$action = $_POST['action'];

try {
    if ($action === 'approve') {
        $stmt = $pdo->prepare('UPDATE eventos SET approved = 1 WHERE id = ?');
        $stmt->execute([$id]);
    } elseif ($action === 'reject') {
        // pega imagem para remover do disco
        $stmt = $pdo->prepare('SELECT imagem FROM eventos WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['imagem'])) {
            $path = __DIR__ . '/../' . ltrim($row['imagem'], '/');
            if (file_exists($path)) @unlink($path);
        }
        $stmt = $pdo->prepare('DELETE FROM eventos WHERE id = ?');
        $stmt->execute([$id]);
    }
} catch (\Throwable $e) {
    // ignore errors
}

header('Location: admin_events.php');
exit;
