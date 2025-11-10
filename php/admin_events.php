<?php
session_start();
require_once __DIR__ . '/conexao.php';

// Verifica se usuário é admin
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
    header('Location: ../php/login.php?redirect=../php/admin_events.php');
    exit;
}

// Busca eventos pendentes
try {
    $stmt = $pdo->query('SELECT * FROM eventos WHERE approved = 0 ORDER BY created_at DESC');
    $pendentes = $stmt->fetchAll();
} catch (\Throwable $e) {
    $pendentes = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="../css/base.css">
    <title>Painel Admin - Eventos Pendentes</title>
    <style>
        .card { background: #fff; padding: 14px; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.08); margin-bottom:12px; }
        .card img{ max-width:200px; display:block; margin-bottom:8px; }
        .actions { margin-top:10px; }
        .actions form { display:inline-block; margin-right:8px; }
    </style>
</head>
<body>
    <header class="menu">
        <div class="logo"><a href="../index.php"><img src="../images/logotipoo.png.png" alt="logo"></a></div>
    </header>
    <main class="container" style="margin-top:80px">
        <h1>Eventos pendentes</h1>
        <?php if (empty($pendentes)): ?>
            <p>Não há eventos pendentes.</p>
        <?php endif; ?>

        <?php foreach ($pendentes as $ev): ?>
            <div class="card">
                <?php if (!empty($ev['imagem'])): ?>
                    <img src="<?php echo htmlspecialchars($ev['imagem']); ?>" alt="imagem">
                <?php endif; ?>
                <strong>Data:</strong> <?php echo htmlspecialchars($ev['data_evento']); ?> <br>
                <strong>Local:</strong> <?php echo htmlspecialchars($ev['local_evento']); ?> <br>
                <p><?php echo nl2br(htmlspecialchars($ev['descricao'])); ?></p>
                <?php if (!empty($ev['programacao'])): ?>
                    <strong>Programação:</strong>
                    <ul>
                    <?php
                        $prog = json_decode($ev['programacao'], true) ?: [];
                        foreach ($prog as $p) echo '<li>' . htmlspecialchars($p) . '</li>';
                    ?>
                    </ul>
                <?php endif; ?>

                <div class="actions">
                    <form method="post" action="approve_event.php">
                        <input type="hidden" name="id" value="<?php echo (int)$ev['id']; ?>">
                        <input type="hidden" name="action" value="approve">
                        <button type="submit">Aprovar</button>
                    </form>

                    <form method="post" action="approve_event.php" onsubmit="return confirm('Rejeitar e remover esse evento?');">
                        <input type="hidden" name="id" value="<?php echo (int)$ev['id']; ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit">Rejeitar</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </main>
</body>
</html>
