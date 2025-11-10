<?php
/**
 * index.commented.php - Versão com comentários para revisão
 * Data: 05/11/2025
 * 
 * IMPORTANTE: Este é um arquivo de revisão/preview dos comentários.
 * O arquivo original index.php não foi modificado.
 * Localização: pasta 'comentarios' para manter organização
 */

// Inicia sessão para gerenciar estado de autenticação (login/logout)
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Dependências CSS externas e locais -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <!-- CSS principal com cache-busting via filemtime -->
    <link rel="stylesheet" href="../css/style.css?v=<?php echo file_exists(__DIR__.'/../css/style.css') ? filemtime(__DIR__.'/../css/style.css') : time(); ?>">
    <link rel="stylesheet" href="../css/eventos.css?v=<?php echo file_exists(__DIR__.'/../css/eventos.css') ? filemtime(__DIR__.'/../css/eventos.css') : time(); ?>">
    
    <!-- Google Fonts (Cabin e Poppins) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400..700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>website</title>
</head>
<body>
    
    <!-- HEADER: Barra superior fixa -->
    <header id="site-header">
        <div class="interface">
            <!-- Logo do site -->
            <section class="logo">
                <img src="../images/logotipoo.png.png" alt="Logotipo do site">
            </section>

            <!-- Menu de navegação desktop -->
            <section class="menu-desktop">
                <nav>
                    <ul>
                        <!-- Link com smooth-scroll para o botão 'Criar Evento' -->
                        <li><a href="#saiba-link" class="nav-scroll">Criar Evento</a></li>
                        <li><a href="#">exemplo2</a></li>
                        <li><a href="#">exemplo3</a></li>
                    </ul>
                </nav>
            </section>

            <!-- Área de autenticação (atualizada via JavaScript) -->
            <section class="btn-contato" id="auth-area">
                <a href="../php/login.php?redirect=../index.php">
                    <button>Login</button>
                </a>
            </section>
        </div>
    </header>

    <!-- HERO: Área principal com chamada para ação -->
    <section class="hero-site">
        <div class="interface">
            <div class="txt-hero">
                <h1>Eventos corporativos <span> com eficiência e inovação</span></h1>
                <p>Facilidade para criar<span> comunicar e acompanhar seus eventos</span></p>
                <!-- Link alvo do smooth-scroll com preservação do parâmetro redirect -->
                <a id="saiba-link" href="../sobre/sobre.php<?php echo isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : ''; ?>">
                    <button>Criar Evento</button>
                </a>
            </div>
        </div>
    </section>

    <!-- SEÇÃO VANTAGENS: Três blocos informativos -->
    <div class="interface">
        <section class="vantagens">
            <div class="interface"></div>

            <!-- Bloco 1: Organização simplificada -->
            <article class="itens-container">
                <div class="txt-itens">
                    <h3><span>Organização</span><br>simplificada</h3>
                    <p>Planeje eventos com mais agilidade e menos esforço 
                    <br>Tudo do seu evento em um só lugar.</br>Intuitivo e completo para seu evento.</p>
                </div>
                <div class="img-itens">
                    <!-- Cache-busting na imagem via time() -->
                    <img src="../images/imagem-verde.png?v=<?php echo time(); ?>" alt="">
                </div>
            </article>

            <!-- Bloco 2: Estatísticas de uso -->
            <article class="itens-container">
                <div class="img-itens img-2">
                    <img src="../images/imagem-roxa.png" alt="">
                </div>
                <div class="txt-itens">
                    <h3><span>Estamos em</span><br> 1 a cada 10 eventos</h3>
                    <p>Cada vez mais empresas confiam na &nbspnossa&nbsp <br> plataforma para organizar seus eventos com <br> praticidade, segurança e eficiência.</p>
                </div>
            </article>

            <!-- Bloco 3: Conexão e transformação -->
            <article class="itens-container">
                <div class="txt-itens">
                    <h3><span>Event conectando pessoas</span><br> e transformando eventos</h3>
                    <p>Nossa plataforma facilita a interação entre participantes, palestrantes e organizadores, criando experiências mais dinâmicas, produtivas e memoráveis em cada evento.</p>
                </div>
                <div class="img-itens">
                    <img src="../images/imagem-azul.png?v=<?php echo time(); ?>" alt="">
                </div>
            </article>
        </section>
    </div>

    <!-- PESQUISA E CARROSSEL -->
    <div class="interface">
        <!-- Campo de busca com ícone -->
        <div class="input-group">
            <div class="input-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <input id="search" type="text" class="input-field" placeholder="pesquisar">
        </div>

        <!-- Carrossel de eventos em destaque -->
        <div class="carousel-wrapper">
            <!-- Botões de navegação -->
            <button class="scroll-button left" onclick="scrollContent('left')">&lt;</button>
            <button class="scroll-button right" onclick="scrollContent('right')">&gt;</button>

            <!-- Lista de eventos -->
            <div class="item" id="item-list">
                <!-- Mensagem quando nenhum resultado encontrado -->
                <div id="no-results-message" class="item-card no-results-card">
                    <div class="no-results-content">
                        <i class="fa-solid fa-folder-open"></i>
                        <h3><span>Não</span>❌Localizado❌</h3>
                        <p>Nenhum item corresponde à sua pesquisa.</p>
                    </div>
                </div>

                <!-- Cards de eventos (exemplos estáticos) -->
                <a href="../eventos/evento.php?id=novembro-azul" class="item-card">
                    <div class="item-imagem">
                        <img src="../images/ev1.png">
                    </div>
                    <div class="item-data">Data: 05/11/2025</div>
                    <div class="item-title">Novembro azul</div>
                    <div class="item-local">São Paulo</div>
                </a>
                <!-- Outros cards de eventos aqui... -->
            </div>
        </div>
    </div>

    <!-- SCRIPTS -->
    <!-- Funções do carrossel e busca -->
    <script src="../js/js.js"></script>

    <!-- Script: Gerenciamento de sessão e UI -->
    <script>
    // Atualização dinâmica do estado de autenticação e área de login
    document.addEventListener('DOMContentLoaded', function () {
        const authArea = document.getElementById('auth-area');
        const saibaLink = document.getElementById('saiba-link');
        if (!authArea) return;

        // Função auxiliar: escapa HTML para prevenir XSS
        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Função principal: busca estado da sessão e atualiza UI
        function updateAuth() {
            fetch('../php/session_status.php', {cache: 'no-store'})
                .then(res => res.json())
                .then(data => {
                    if (data.logged) {
                        const nome = data.name ? escapeHtml(data.name) : '';
                        authArea.innerHTML = `
                            <span style="margin-right:10px;">Olá, ${nome}</span>
                            <a href="../php/logout.php?redirect=../index.php"><button>Sair</button></a>
                        `;
                    } else {
                        authArea.innerHTML = `
                            <a href="../php/login.php?redirect=../index.php"><button>Login</button></a>
                        `;
                    }

                    // Garante href válido no link 'Saiba mais'
                    if (saibaLink) {
                        const href = saibaLink.getAttribute('href');
                        if (!href || href.trim() === '#') {
                            saibaLink.setAttribute('href', '../sobre/sobre.php');
                        }
                    }
                })
                .catch(err => {
                    console.error('Erro ao verificar sessão:', err);
                });
        }

        updateAuth(); // executa imediatamente
        setInterval(updateAuth, 2000); // polling a cada 2s

        // Liga o botão interno do link para garantir navegação
        try {
            const saibaBtn = document.querySelector('#saiba-link button');
            if (saibaBtn && saibaLink) {
                saibaBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = saibaLink.getAttribute('href') || '../sobre/sobre.php';
                    window.location.assign(target);
                });
            }
        } catch (ex) {
            console.error('Erro ao ligar o botão Saiba mais:', ex);
        }
    });
    </script>

    <!-- Script: Smooth-scroll com ajuste para header fixo -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var navLink = document.querySelector('a.nav-scroll[href="#saiba-link"]');
        if (!navLink) return;
        
        navLink.addEventListener('click', function (e) {
            e.preventDefault();
            var target = document.getElementById('saiba-link');
            var header = document.getElementById('site-header');
            if (!target) return;
            
            // Cálculo da posição considerando header fixo
            var headerH = header ? header.offsetHeight : 0;
            var rect = target.getBoundingClientRect();
            var available = window.innerHeight - headerH;
            var desiredTop = headerH + (available / 2) - (rect.height / 2);
            var extraOffset = Math.round(available * 0.15); // 15% extra para melhor visualização
            desiredTop += extraOffset;
            
            var scrollTo = window.pageYOffset + rect.top - desiredTop;
            window.scrollTo({ top: scrollTo, behavior: 'smooth' });
        });
    });
    </script>

    <!-- FUTUROS EVENTOS -->
    <section class="futuros-eventos">
        <div class="interface">
            <h2 class="titulo-futuros">Futuros Eventos</h2>
            <?php
            require '../php/conexao.php';

            // Detecta colunas de aprovação (suporte para 'aprovado' e 'approved')
            $cols = $pdo->query("SHOW COLUMNS FROM eventos")->fetchAll(PDO::FETCH_ASSOC);
            $hasAprovado = false;
            $hasApproved = false;
            foreach ($cols as $c) {
                if ($c['Field'] === 'aprovado') $hasAprovado = true;
                if ($c['Field'] === 'approved') $hasApproved = true;
            }

            // Monta query baseada nas colunas disponíveis
            if ($hasAprovado && $hasApproved) {
                $sql = "SELECT * FROM eventos WHERE aprovado = 1 OR approved = 1 ORDER BY data_evento ASC LIMIT 3";
            } elseif ($hasAprovado) {
                $sql = "SELECT * FROM eventos WHERE aprovado = 1 ORDER BY data_evento ASC LIMIT 3";
            } elseif ($hasApproved) {
                $sql = "SELECT * FROM eventos WHERE approved = 1 ORDER BY data_evento ASC LIMIT 3";
            } else {
                $sql = "SELECT * FROM eventos ORDER BY data_evento ASC LIMIT 3";
            }

            // Executa consulta
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            
            <!-- Grid de preview de eventos -->
            <div class="eventos-preview">
                <?php foreach ($eventos as $evento): ?>
                    <div class="evento-card">
                        <?php
                            // Normalização do caminho da imagem
                            $imgSrc = isset($evento['imagem']) ? trim($evento['imagem']) : '';
                            if ($imgSrc !== '') {
                                // Remove prefixos relativos (../ ou ./)
                                if (strpos($imgSrc, '../') === 0) {
                                    $imgSrc = substr($imgSrc, 3);
                                } elseif (strpos($imgSrc, './') === 0) {
                                    $imgSrc = substr($imgSrc, 2);
                                }

                                // Tenta fallback para images/uploads/ se necessário
                                if (!preg_match('#^(https?://|/|images/|assets/)#i', $imgSrc)) {
                                    $imgCandidate = '../images/uploads/' . ltrim($imgSrc, '/');
                                    if (file_exists(__DIR__ . '/' . $imgCandidate)) {
                                        $imgSrc = $imgCandidate;
                                    }
                                }

                                echo '<img src="' . htmlspecialchars($imgSrc) . '" alt="Imagem do evento">';
                            }
                        ?>
                        <!-- Detalhes do evento com fallbacks -->
                        <h3><?php echo htmlspecialchars(isset($evento['titulo']) && $evento['titulo'] !== '' ? $evento['titulo'] : (isset($evento['descricao']) && $evento['descricao'] !== '' ? $evento['descricao'] : (isset($evento['local_evento']) ? $evento['local_evento'] : 'Evento'))); ?></h3>
                        <?php if (!empty($evento['local_evento'])): ?>
                            <p class="local">Local: <?php echo htmlspecialchars($evento['local_evento']); ?></p>
                        <?php endif; ?>
                        <p class="data">Data: <?php echo date('d/m/Y', strtotime($evento['data_evento'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Botão "Ver mais" se houver eventos -->
            <?php if (!empty($eventos)): ?>
                <div class="ver-mais">
                    <a href="../eventos/futuros_eventos.php" class="btn-ver-mais">Ver Todos os Eventos</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>