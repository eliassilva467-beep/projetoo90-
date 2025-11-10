<?php
session_start();

// Função para limpar e validar o ID do evento
function sanitizeEventId($id) {
    return preg_replace('/[^a-z0-9-]/', '', strtolower($id));
}

// Pegar o ID do evento da URL
$eventId = isset($_GET['id']) ? sanitizeEventId($_GET['id']) : '';

// Array com informações dos eventos (isso poderia vir de um banco de dados)
$eventos = [
    'novembro-azul' => [
        'titulo' => 'Novembro Azul',
        'data' => '05/11/2025',
        'local' => 'São Paulo',
        'imagem' => 'ev1.png',
        'descricao' => 'O Novembro Azul é uma campanha de conscientização realizada por diversas entidades no mês de novembro dirigida à sociedade e, em especial, aos homens, para conscientização a respeito de doenças masculinas, com ênfase na prevenção e no diagnóstico precoce do câncer de próstata.',
        'programacao' => [
            'Palestras com especialistas',
            'Exames preventivos',
            'Orientação sobre saúde masculina',
            'Atividades educativas'
        ]
    ],
    // Adicione mais eventos aqui
    'nome-do-ev-1' => [
        'titulo' => 'Nome do ev',
        'data' => '20/10/2025',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento1.png',
        'descricao' => 'Descrição do evento - Nome do ev (1).',
        'programacao' => [
            'Atividade A',
            'Atividade B'
        ]
    ],
    'nome-do-ev-2' => [
        'titulo' => 'Nome do ev',
        'data' => '20/10/2025',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento1.png',
        'descricao' => 'Descrição do evento - Nome do ev (2).',
        'programacao' => [
            'Atividade A',
            'Atividade B'
        ]
    ],
    'nome-do-ev-3' => [
        'titulo' => 'Nome do ev',
        'data' => '20/10/2025',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento1.png',
        'descricao' => 'Descrição do evento - Nome do ev (3).',
        'programacao' => [
            'Atividade A',
            'Atividade B'
        ]
    ],
    'nome-do-ev-4' => [
        'titulo' => 'Nome do ev',
        'data' => '20/10/2025',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento1.png',
        'descricao' => 'Descrição do evento - Nome do ev (4).',
        'programacao' => [
            'Atividade A',
            'Atividade B'
        ]
    ],
    'nome-do-ev-5' => [
        'titulo' => 'Nome do ev',
        'data' => '20/10/2025',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento1.png',
        'descricao' => 'Descrição do evento - Nome do ev (5).',
        'programacao' => [
            'Atividade A',
            'Atividade B'
        ]
    ],
    'nome-do-ev-6' => [
        'titulo' => 'Nome do ev (2)',
        'data' => '20/10/2025',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento2.png',
        'descricao' => 'Descrição do evento - Nome do ev (6).',
        'programacao' => [
            'Palestra X',
            'Oficina Y'
        ]
    ],
    'elias' => [
        'titulo' => 'Eliass',
        'data' => '10/10/10',
        'local' => 'São Paulo',
        'imagem' => 'exp-evento1.png',
        'descricao' => 'Evento do Elias.',
        'programacao' => [
            'Atividade 1',
            'Atividade 2'
        ]
    ],
];

// Verificar se o evento existe
$evento = isset($eventos[$eventId]) ? $eventos[$eventId] : null;

// Se o evento não existir, redirecionar para a página inicial
if (!$evento) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="../css/base.css?v=<?php echo filemtime('../css/base.css'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title><?php echo htmlspecialchars($evento['titulo']); ?> - Detalhes do Evento</title>
</head>
<body>
    <header class="menu">
        <div class="logo">
            <a href="../index.php"><img src="../images/logotipoo.png.png" alt="Logotipo do site"></a>
        </div>
        <div id="auth-area" style="margin-left:auto;">
            <?php if (isset($_SESSION['username'])): ?>
                <span style="color:#fff;margin-right:8px">Olá, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="../php/logout.php"><button>Sair</button></a>
            <?php endif; ?>
        </div>
    </header>

    <main class="container">
        <section class="evento">
            <h1><?php echo htmlspecialchars($evento['titulo']); ?></h1>

            <div class="evento-content">
                <img src="../images/<?php echo htmlspecialchars($evento['imagem']); ?>" alt="<?php echo htmlspecialchars($evento['titulo']); ?>" class="evento-imagem">

                <div class="descricao">
                    <h2>Detalhes</h2>
                    <p><strong>Data:</strong> <?php echo htmlspecialchars($evento['data']); ?></p>
                    <p><strong>Local:</strong> <?php echo htmlspecialchars($evento['local']); ?></p>

                    <h2>Sobre o Evento</h2>
                    <p><?php echo nl2br(htmlspecialchars($evento['descricao'])); ?></p>

                    <?php if (!empty($evento['programacao'])): ?>
                    <h2>Programação</h2>
                    <ul>
                        <?php foreach ($evento['programacao'] as $item): ?>
                            <li><?php echo htmlspecialchars($item); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>

                    
                    <div class="btn-center">
                        <a class="voltar-btn" href="../index.php">Voltar ao início</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="rodape"><p>💜💚 Todos os direitos reservados — 2025</p>
</body>
</html>