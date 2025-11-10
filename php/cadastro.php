<?php
session_start();
require 'conexao.php'; // Inclui o arquivo de conexão
$mensagem = '';

// preserva redirect se fornecido (ex: ?redirect=/projetoo1/index.php)
$redirect = 'login.php';
if (isset($_REQUEST['redirect']) && !empty($_REQUEST['redirect'])) {
    $candidate = str_replace(["\r", "\n"], '', $_REQUEST['redirect']);
    $redirect = $candidate;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha']; // Senha em texto puro

    if ($nome && $email && $senha) {
        // Criptografar a senha (IMPORTANTE para segurança!)
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            // Verifica se o e-mail já existe
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $mensagem = '<div class="alerta erro">Este e-mail já está cadastrado.</div>';
            } else {
                // Prepara e executa a inserção
                $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nome, $email, $senha_hash]);
                // inclui redirect no link para que, após o login, o usuário volte à página correta
                $link = 'login.php';
                if (!empty($redirect)) {
                    // escape para o HTML
                    $link .= '?redirect=' . urlencode($redirect);
                }
                $mensagem = '<div class="alerta sucesso">Cadastro realizado com sucesso! <a href="' . $link . '">Faça login.</a></div>';
            }
        } catch (\PDOException $e) {
            $mensagem = '<div class="alerta erro">Erro ao cadastrar: ' . $e->getMessage() . '</div>';
        }
    } else {
        $mensagem = '<div class="alerta erro">Por favor, preencha todos os campos corretamente.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Sistema de Login</title>
    <link rel="stylesheet" href="../css/login.css">
</head>
<body>
    <div class="container">
        <!-- Logo do site dentro de um wrapper para facilitar customização -->
        <div class="logo-cadastro">
            <img src="../images/logotipoo.png.png" alt="Logo">
        </div>
        <h2>Cadastre-se</h2>
        <?php echo $mensagem; ?>
        <form method="POST" action="cadastro.php">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha:</label>
            <input type="password" id="senha" name="senha" required>

            <!-- mantém redirect original para voltar à página correta após o login -->
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">

            <button type="submit">Cadastrar</button>
        </form>
        <p>Já tem uma conta? <a href="login.php?redirect=<?php echo urlencode($redirect); ?>">Faça Login</a></p>
    </div>
</body>
</html>