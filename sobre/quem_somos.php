<?php
// Página "Quem somos" criada como nova rota
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/futuros_eventos.css?v=<?php echo file_exists(__DIR__.'/../css/futuros_eventos.css') ? filemtime(__DIR__.'/../css/futuros_eventos.css') : time(); ?>">
    <title>Quem somos — Eventos</title>
</head>
<body>
    <nav class="menu">
        <a href="../index.php" class="logo">
            <img src="../images/logotipoo.png.png" alt="Logo do site">
        </a>
    </nav>

    <h1 class="page-title">Quem somos</h1>

    <div class="interface">
        <div class="quem-somos-content" style="max-width:900px;margin:18px auto;padding:20px;">
            
            <h2>Sobre a Event</h2>
                <br>
            <p>A <strong>Event</strong> é uma empresa especializada na criação e gestão de <strong>eventos corporativos</strong> que marcam presença. Combinamos tecnologia, criatividade e estratégia para transformar ideias em experiências memoráveis. Atuamos desde pequenas reuniões executivas até grandes convenções empresariais, sempre com foco em excelência, inovação e resultados.</p>

            <p>Nosso time é formado por profissionais apaixonados por eventos, comprometidos em entregar soluções personalizadas que reflitam a identidade e os objetivos de cada cliente. Acreditamos que cada evento é uma oportunidade única de fortalecer conexões, inspirar pessoas e impulsionar negócios.</p>
                <br>
            <h2>Nossa missão</h2>
                
            <p>Facilitar a organização de eventos corporativos com ferramentas intuitivas e seguras.</p>
                <br>
            <h2>Visão</h2>
            <p>Ser referência nacional em soluções para eventos empresariais, promovendo experiências impactantes e duradouras.</p>
                <br>
            <h2>Valores</h2>
                
            <ul>
                <li>Excelência no atendimento</li>
                <li>Compromisso com resultados</li>
                <li>Inovação constante</li>
                <li>Ética e transparência</li>
                <li>Trabalho em equipe</li>
            </ul>

            <div class="btn-center">
                <a href="../index.php" class="voltar-btn">Voltar para Página Principal</a>
            </div>
        </div>
    </div>

    <footer class="rodape">
        <p>💜💚 Todos os direitos reservados — <?php echo date('Y'); ?></p>
    </footer>
</body>
</html>
