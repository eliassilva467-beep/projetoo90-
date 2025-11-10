<?php
require '../php/conexao.php';

// Detecta quais colunas de aprovação existem e monta a query adequadamente.
$cols = $pdo->query("SHOW COLUMNS FROM eventos")->fetchAll(PDO::FETCH_ASSOC);
$hasAprovado = false;
$hasApproved = false;
foreach ($cols as $c) {
    if ($c['Field'] === 'aprovado') $hasAprovado = true;
    if ($c['Field'] === 'approved') $hasApproved = true;
}

if ($hasAprovado && $hasApproved) {
    $sql = "SELECT * FROM eventos WHERE aprovado = 1 OR approved = 1 ORDER BY data_evento ASC";
} elseif ($hasAprovado) {
    $sql = "SELECT * FROM eventos WHERE aprovado = 1 ORDER BY data_evento ASC";
} elseif ($hasApproved) {
    $sql = "SELECT * FROM eventos WHERE approved = 1 ORDER BY data_evento ASC";
} else {
    $sql = "SELECT * FROM eventos ORDER BY data_evento ASC";
}
$stmt = $pdo->prepare($sql);
$stmt->execute();
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Futuros Eventos</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/futuros_eventos.css?v=<?php echo file_exists(__DIR__.'/../css/futuros_eventos.css') ? filemtime(__DIR__.'/../css/futuros_eventos.css') : time(); ?>">
</head>
<body>
    <nav class="menu">
        <a href="../index.php" class="logo">
            <img src="../images/logotipoo.png.png" alt="Logo do site">
        </a>
    </nav>

    <h1 class="page-title">Futuros Eventos</h1>

    <div class="eventos-preview">
        <?php foreach ($eventos as $evento): ?>
            <div class="evento-card">
                <?php if ($evento['imagem']): ?>
                    <img src="<?php echo htmlspecialchars($evento['imagem']); ?>" alt="Imagem do evento">
                <?php endif; ?>
                <h3><?php echo htmlspecialchars(isset($evento['titulo']) && $evento['titulo'] !== '' ? $evento['titulo'] : (isset($evento['descricao']) && $evento['descricao'] !== '' ? $evento['descricao'] : (isset($evento['local_evento']) ? $evento['local_evento'] : 'Evento'))); ?></h3>
                <?php if (!empty($evento['local_evento'])): ?>
                    <p class="local">Local: <?php echo htmlspecialchars($evento['local_evento']); ?></p>
                <?php endif; ?>
                <p class="data">Data: <?php echo date('d/m/Y', strtotime($evento['data_evento'])); ?></p>

                <?php if (!empty($evento['programacao'])): ?>
                    <?php
                        $prog = $evento['programacao'];
                        $items = [];
                        // tenta decodificar JSON
                        $decoded = json_decode($prog, true);
                        if (is_array($decoded)) {
                            $items = $decoded;
                        } else {
                            // divide por quebras de linha, vírgulas ou ponto-e-vírgula
                            $items = preg_split('/\r\n|\r|\n|,|;/', $prog);
                        }
                    ?>
                    <?php if (!empty($items)): ?>
                        <div class="programacao">
                            <strong>Programação:</strong>
                            <ul>
                                <?php foreach ($items as $it): ?>
                                    <?php $it = trim($it); if ($it === '') continue; ?>
                                    <li><?php echo htmlspecialchars($it); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        
        <?php if (empty($eventos)): ?>
            <p style="text-align: center; grid-column: 1 / -1;">Nenhum evento futuro disponível no momento.</p>
        <?php endif; ?>
    </div>

    <div class="btn-center">
        <a href="../index.php" class="voltar-btn">Voltar para Página Principal</a>
    </div>

    <footer class="rodape">
        <p>💜💚 Todos os direitos reservados — 2025</p>
    </footer>
</body>
</html>