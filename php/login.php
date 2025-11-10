<?php
session_start();
require 'conexao.php'; // Inclui o arquivo de conexão
$mensagem = '';

// Obtém redirect opcional (para voltar à página que originou o login)
$redirect = 'area_restrita.php';
if (isset($_REQUEST['redirect']) && !empty($_REQUEST['redirect'])) {
    // permitir caminhos relativos/absolutos simples; sanitizar evitando quebras de linha
    $candidate = str_replace(["\r", "\n"], '', $_REQUEST['redirect']);
    $redirect = $candidate;
}

// Se o usuário já estiver logado, redireciona para o destino (redirect)
if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . $redirect);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'];

    if ($email && $senha) {
        // Prepara a consulta para buscar o usuário pelo e-mail
        $sql = "SELECT id, nome, senha, is_admin FROM usuarios WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        // Verifica se o usuário foi encontrado e se a senha está correta
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Login bem-sucedido! Cria a sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['is_admin'] = $usuario['is_admin'];

            // Se for admin, redireciona para o painel de administração
            if ($usuario['is_admin']) {
                header('Location: admin_events.php');
                exit;
            }

            // Caso contrário, redireciona para o destino padrão
            header('Location: ' . $redirect);
            exit;
        } else {
            $mensagem = '<div class="alerta erro">E-mail ou senha inválidos.</div>';
        }
    } else {
        $mensagem = '<div class="alerta erro">Por favor, preencha todos os campos.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Login</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <div class="container">
        <!-- Logo do site dentro de um wrapper para facilitar customização -->
        <div class="logo-cadastro">
            <img src="../images/logotipoo.png.png" alt="Logo">
        </div>
        <h2>Fazer Login</h2>
        <?php echo $mensagem; ?>
        <form method="POST" action="login.php">
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <!-- mantém redirect original para voltar à página correta -->
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">

            <button type="submit">Entrar</button>
        </form>
        <p>Não tem uma conta? <a href="cadastro.php?redirect=<?php echo urlencode($redirect); ?>">Cadastre-se</a></p>
    </div>
</body>
</html>