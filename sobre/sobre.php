<?php
session_start();

// Preserva o redirect se fornecido
$redirect = '../index.php';
if (isset($_REQUEST['redirect']) && !empty($_REQUEST['redirect'])) {
    $candidate = str_replace(["\r", "\n"], '', $_REQUEST['redirect']);
    // Evita redirecionamento externo
    if (strpos($candidate, 'http://') === false && strpos($candidate, 'https://') === false) {
        $redirect = $candidate;
    }
}

// Processamento do formulário
$errors = [];
$success = '';
$data = '';
$local = '';
$descricao = '';
$programacaoRaw = '';
$imagePath = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = trim($_POST['data'] ?? '');
    $local = trim($_POST['local'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $programacaoRaw = trim($_POST['programacao'] ?? '');
    $programacao = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n/", $programacaoRaw))));

    // Validações simples
    if (empty($data)) $errors[] = 'Preencha a data do evento.';
    if (empty($local)) $errors[] = 'Preencha o local do evento.';
    if (empty($descricao)) $errors[] = 'Preencha a descrição do evento.';

    // Upload de imagem (opcional)
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['imagem'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            if ($file['size'] > 2 * 1024 * 1024) { // 2MB
                $errors[] = 'Imagem muito grande (máx 2MB).';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
                if (!isset($allowed[$mime])) {
                    $errors[] = 'Tipo de imagem inválido. Use JPG, PNG ou GIF.';
                } else {
                    $ext = $allowed[$mime];
                    $targetDir = __DIR__ . '/../images/uploads/';
                    $newName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    if (!move_uploaded_file($file['tmp_name'], $targetDir . $newName)) {
                        $errors[] = 'Falha ao salvar a imagem.';
                    } else {
                        $imagePath = '../images/uploads/' . $newName;
                    }
                }
            }
        } else {
            $errors[] = 'Erro no upload da imagem.';
        }
    }

    if (empty($errors)) {
        $entry = [
            'imagem' => $imagePath,
            'data' => $data,
            'local' => $local,
            'descricao' => $descricao,
            'programacao' => $programacao,
            'created_at' => date('c')
        ];

        $jsonFile = __DIR__ . '/submissions.json';
        $list = [];
        if (file_exists($jsonFile)) {
            $list = json_decode(file_get_contents($jsonFile), true) ?: [];
        }
        $list[] = $entry;
        file_put_contents($jsonFile, json_encode($list, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Tenta salvar também no banco de dados se a conexão estiver disponível
        try {
            $conPath = __DIR__ . '/../php/conexao.php';
            if (file_exists($conPath)) {
                require_once $conPath; // deve definir $pdo
                if (isset($pdo)) {
                    $sql = "INSERT INTO eventos (imagem, data_evento, local_evento, descricao, programacao, approved, created_at, usuario_id) VALUES (?, ?, ?, ?, ?, 0, NOW(), ?)";
                    $stmt = $pdo->prepare($sql);
                    $usuario_id = isset($_SESSION['usuario_id']) ? $_SESSION['usuario_id'] : null;
                    $stmt->execute([
                        $imagePath,
                        $data,
                        $local,
                        $descricao,
                        json_encode($programacao, JSON_UNESCAPED_UNICODE),
                        $usuario_id
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Não interrompe o fluxo em caso de erro no DB; você pode logar $e->getMessage() para depuração
        }

        $success = 'Evento salvo com sucesso.';
        // limpa campos
        $data = $local = $descricao = $programacaoRaw = '';
        $imagePath = '';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/base.css?v=<?php echo filemtime(__DIR__ . '/../css/base.css'); ?>">
    <link rel="stylesheet" href="../css/form.css?v=<?php echo filemtime(__DIR__ . '/../css/form.css'); ?>">
    <title>Criar Evento - Saiba Mais</title>
</head>
<body>
    <header class="menu">
        <div class="logo">
            <a href="../index.php"><img src="../images/logotipoo.png.png" alt="Logotipo do site"></a>
        </div>
        <div id="auth-area" style="margin-left:auto;">
            <?php if (isset($_SESSION['usuario_nome'])): ?>
                <span style="color:#fff;margin-right:8px">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span>
                <a href="../php/logout.php?redirect=<?php echo urlencode($redirect); ?>"><button>Sair</button></a>
            <?php endif; ?>
        </div>
    </header>

    <main class="container">
        <section class="evento">
            <h1>Criar / Enviar Evento</h1>

            <div class="evento-content">
                <div class="descricao">
                    <?php if ($success): ?>
                        <div class="alerta sucesso"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alerta erro">
                            <ul>
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="form-box">
                    <form method="post" enctype="multipart/form-data">
                        <label>Imagem do evento (JPG/PNG/GIF, opcional)</label>
                        <input type="file" name="imagem" accept="image/*">

                        <label>Data</label>
                        <input type="date" name="data" value="<?php echo htmlspecialchars($data); ?>" required>

                        <label>Local</label>
                        <input type="text" name="local" value="<?php echo htmlspecialchars($local); ?>" required>

                        <label>Nome do Evento</label>
                        <input type="text" name="descricao" value="<?php echo htmlspecialchars($descricao); ?>" required maxlength="200" placeholder="">

                        <label>Programação (uma atividade por linha)</label>
                        <textarea name="programacao" rows="5"><?php echo htmlspecialchars($programacaoRaw); ?></textarea>

                        <div class="form-actions">
                            <button type="submit">Salvar Evento</button>
                            <a class="voltar-btn" href="<?php echo $redirect; ?>">Voltar</a>
                        </div>
                    </form>
                    <?php if (!empty($imagePath)): ?>
                        <div class="form-preview">
                            <h3>Preview da imagem enviada</h3>
                            <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Preview">
                        </div>
                    <?php endif; ?>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <footer class="rodape">
        <p>💜💚 Todos os direitos reservados — 2025</p>
    </footer>
</body>
</html>