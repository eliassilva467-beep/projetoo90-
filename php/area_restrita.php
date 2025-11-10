<?php
session_start();

// Verifica se a sessão de usuário NÃO está definida. Se não estiver, redireciona para o login.
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Dados do usuário logado (pegos da sessão)
$nome_usuario = $_SESSION['usuario_nome'];
$is_admin = isset($_SESSION['is_admin']) ? $_SESSION['is_admin'] : false;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Área Restrita</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <?php if ($is_admin): ?>
    <div class="admin-panel">
        <a href="admin_events.php" class="botao-admin">Painel de Administração</a>
    </div>
    <?php endif; ?>
    <div class="container">
        <div class="logo-cadastro">
            <img src="../images/logotipoo.png.png" alt="Logo">
        <h2>🎉 Bem-vindo(a) à Área Restrita!</h2>
        <p>Olá, **<?php echo htmlspecialchars($nome_usuario); ?>**.</p>
        <p>Seu login foi efetuado com sucesso.</p>
        <?php if ($is_admin): ?>
            <p style="margin-top: 20px;">
                <a href="admin_events.php" style="color: #520baf; text-decoration: none; font-weight: bold;">
                    👉 Acessar Painel de Administração de Eventos
                </a>
            </p>
        <?php endif; ?>
        <p><a href="logout.php">Sair (Logout)</a></p>
    </div>
</body>
</html>