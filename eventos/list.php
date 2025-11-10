<?php
// Lista pública de eventos aprovados
session_start();
require_once __DIR__ . '/../php/conexao.php';

try {
    $stmt = $pdo->query('SELECT * FROM eventos WHERE approved = 1 ORDER BY data_evento ASC');
    $events = $stmt->fetchAll();
} catch (\Throwable $e) {
    $events = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="../css/base.css">
    <title>Eventos - Lista</title>
</head>
<body>
    <header class="menu">
        <div class="logo"><a href="../index.php"><img src="../images/logotipoo.png.png" alt="logo"></a></div>
    </header>
    <main class="container" style="margin-top:80px">
        <h1>Eventos Aprovados</h1>
        <?php if (empty($events)): ?>
            <p>Não há eventos aprovados no momento.</p>
        <?php endif; ?>

        <?php foreach ($events as $ev): ?>
            <article class="evento-content" style="margin-bottom:20px; background:#fff; padding:18px; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
                <h2><?php echo htmlspecialchars($ev['local_evento']); ?> — <?php echo htmlspecialchars($ev['data_evento']); ?></h2>
                <?php if (!empty($ev['imagem'])): ?>
                    <img src="<?php echo htmlspecialchars($ev['imagem']); ?>" alt="img" style="max-width:360px; display:block; margin:8px 0; border-radius:8px;">
                <?php endif; ?>
                <p><?php echo nl2br(htmlspecialchars($ev['descricao'])); ?></p>
                <?php if (!empty($ev['programacao'])): ?>
                    <h3>Programação</h3>
                    <ul>
                    <?php foreach (json_decode($ev['programacao'], true) ?: [] as $it): ?>
                        <li><?php echo htmlspecialchars($it); ?></li>
                    <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>
