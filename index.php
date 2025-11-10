<?php
// Inicia a sessão do usuário para gerenciar login/logout e exibir o nome quando autenticado
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo file_exists(__DIR__.'/css/style.css') ? filemtime(__DIR__.'/css/style.css') : time(); ?>">
    <link rel="stylesheet" href="css/eventos.css?v=<?php echo file_exists(__DIR__.'/css/eventos.css') ? filemtime(__DIR__.'/css/eventos.css') : time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cabin:ital,wght@0,400.
        .700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;
        1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <title>website</title>
</head>
<body>
    
    <!-- Header: logotipo, menu de navegação e área de autenticação -->
    <header id="site-header">

        <div class="interface">
            <section class="logo">
                <img src="images/logotipoo.png.png" alt="Logotipo do site">
            </section>

            <section class="menu-desktop">
                <nav>
                    <ul>
                        <li><a href="#saiba-link" class="nav-scroll">Criar Evento</a></li>
                        <li><a href="#carousel-nav" class="nav-scroll">Eventos</a></li>
                        <li><a href="#site-footer" class="nav-scroll">Contato</a></li>
                        
                    </ul>
                </nav>
            </section>

            <section class="btn-contato" id="auth-area">
                <a href="php/login.php?redirect=../index.php">
                    <button>Login</button>
                </a>
             </section>

        </div>

    </header>

    <!-- Hero: área principal com chamada para ação (Criar Evento) -->
    <section class="hero-site">

        <div class="interface">

            <div class="txt-hero">

              <h1>Eventos corporativos <span> com eficiência e inovação</span></h1>
              <p>Facilidade para criar<span> comunicar e acompanhar seus eventos</span></p>
                            <a id="saiba-link" href="sobre/sobre.php">
                                <button>Criar Evento</button>
                            </a>
            </div>
        
        </div>
    </section>

<div class="interface">
    <section class="vantagens"> 
        <div class="interface"></div>

        <article class="itens-container">

            <div class="txt-itens">
                <h3><span>Organização</span><br>simplificada</h3>
                <p>Planeje eventos com mais agilidade e menos esforço 
                <br>Tudo do seu evento em um só lugar.</br>Intuitivo e completo para seu evento.</p>
            </div>

            <div class="img-itens">
                <img src="images/imagem-verde.png?v=<?php echo time(); ?>" alt="">
            </div>

        </article>

        <article class="itens-container">

             <div class="img-itens img-2">
                <img src="images/imagem-roxa.png" alt="">
            </div>

            <div class="txt-itens">
                <h3><span>Estamos em</span><br> 1 a cada 10 eventos</h3>
                <p>Cada vez mais empresas confiam na &nbspnossa&nbsp <br> plataforma para organizar seus eventos com <br> praticidade, segurança e eficiência.</p>
            </div>

        </article>

        <article class="itens-container">

            <div class="txt-itens">
                <h3><span>Event conectando pessoas</span><br> e transformando eventos</h3>
                <p>Nossa plataforma facilita a interação entre participantes, palestrantes e organizadores, criando experiências mais dinâmicas, produtivas e memoráveis em cada evento.</p>
            </div>

            <div class="img-itens">
                <img src="images/imagem-azul.png?v=<?php echo time(); ?>" alt="">
            </div>

        </article>
    </div>    
</section>
<br>
<br>


<!-- INÍCIO: Barra de pesquisa e carrossel de eventos em destaque -->
<div class="interface">
    
    <div class="input-group">
        <div class="input-icon">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <input id="search" type="text" class="input-field" placeholder="pesquisar">
    </div>

    <div class="carousel-wrapper"> 
        
        <button id="carousel-nav" class="scroll-button left" onclick="scrollContent('left')">
            &lt; </button>
        <button class="scroll-button right" onclick="scrollContent('right')">
            &gt; </button>

        <div class="item" id="item-list"> 

         <div id="no-results-message" class="item-card no-results-card" >
                <div class="no-results-content">
                    <i class="fa-solid fa-folder-open"></i>
                    <h3><span>Não</span>❌Localizado❌</h3>
                    <p>Nenhum item corresponde à sua pesquisa.</p>
                </div>
        </div>   
            

            
            <a href="eventos/evento.php?id=novembro-azul" class="item-card">
                <div class="item-imagem">
                    <img src="images/ev1.png">
                </div>
                <div class="item-data">Data: 05/11/2025</div>
                <div class="item-title">Novembro azul</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=nome-do-ev-6" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento2.png">
                </div>
                <div class="item-data">Data: 20/10/2025</div>
                <div class="item-title">Nome do ev</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=nome-do-ev-1" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento1.png">
                </div>
                <div class="item-data">Data: 20/10/2025</div>
                <div class="item-title">Nome do ev</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=nome-do-ev-2" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento1.png">
                </div>
                <div class="item-data">Data: 20/10/2025</div>
                <div class="item-title">Nome do ev</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=nome-do-ev-3" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento1.png"></div>
                <div class="item-data">Data: 20/10/2025</div>
                <div class="item-title">Nome do ev</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=nome-do-ev-4" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento1.png"></div>
                <div class="item-data">Data: 20/10/2025</div>
                <div class="item-title">Nome do ev</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=elias" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento1.png"></div>
                <div class="item-data">Data: 10/10/10</div>
                <div class="item-title">Elias</div>
                <div class="item-local">São Paulo</div>
            </a>
            <!--NOVO LAYOUT DE EVENTO-->
            <a href="eventos/evento.php?id=nome-do-ev-5" class="item-card">
                <div class="item-imagem">
                    <img src="images/exp-evento1.png"></div>
                <div class="item-data">Data: 20/10/2025</div>
                <div class="item-title">Nome do ev</div>
                <div class="item-local">São Paulo</div>
            </a>
            </div>
    </div>
</div>

<!-- Scripts externos: funções do carrossel e busca -->
<script src="js/js.js"></script>

<!-- Script inline: verifica sessão, mantém o link 'Saiba mais' e liga o botão 'Criar Evento' -->
<script>
// Verifica periodicamente o estado da sessão e atualiza o header + garante que o link 'Saiba mais' permaneça ativo
document.addEventListener('DOMContentLoaded', function () {
    const authArea = document.getElementById('auth-area');
    const saibaLink = document.getElementById('saiba-link');
    if (!authArea) return;

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function updateAuth() {
        fetch('php/session_status.php', {cache: 'no-store'})
            .then(res => res.json())
            .then(data => {
                if (data.logged) {
                    const nome = data.name ? escapeHtml(data.name) : '';
                    authArea.innerHTML = `
                        <span style="margin-right:10px;">Olá, ${nome}</span>
                        <a href="php/logout.php?redirect=../index.php"><button>Sair</button></a>
                    `;
                } else {
                    authArea.innerHTML = `
                            <a href="php/login.php?redirect=../index.php"><button>Login</button></a>
                    `;
                }

                // Garante que o link 'Saiba mais' mantenha um href válido
                if (saibaLink) {
                    const href = saibaLink.getAttribute('href');
                    if (!href || href.trim() === '#') {
                        saibaLink.setAttribute('href', 'sobre/quem_somos.php');
                    }
                }
            })
            .catch(err => {
                console.error('Erro ao verificar sessão:', err);
            });
    }

    // chamada inicial
    updateAuth();
    // polling para refletir login/logout sem recarregar a página (2s)
    setInterval(updateAuth, 2000);

    // Garante navegação mesmo se o href for alterado por outro código
    try {
        const saibaBtn = document.querySelector('#saiba-link button');
        if (saibaBtn && saibaLink) {
            saibaBtn.addEventListener('click', function (e) {
                // força navegação para o href atual do link
                e.preventDefault();
                const target = saibaLink.getAttribute('href') || 'sobre/sobre.php';
                // usa assign para preservar histórico
                window.location.assign(target);
            });
        }
    } catch (ex) {
        console.error('Erro ao ligar o botão Saiba mais:', ex);
    }
});
</script>

<!-- Smooth-scroll: rola a página até o elemento alvo levando em conta o header fixo -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Seleciona todos os links com a classe nav-scroll
    var navLinks = document.querySelectorAll('a.nav-scroll');
    navLinks.forEach(function(navLink) {
        navLink.addEventListener('click', function (e) {
            e.preventDefault();
            var targetId = this.getAttribute('href').substring(1);
            var target = document.getElementById(targetId);
            var header = document.getElementById('site-header');
            if (!target) return;
            
            var headerH = header ? header.offsetHeight : 0;
            var rect = target.getBoundingClientRect();

            // Cálculos específicos para posicionamento por target
            var available = window.innerHeight - headerH;
            var desiredTop;
            var extraOffset;

            if (targetId === 'saiba-link') {
                // comportamento anterior: centraliza um pouco com ajuste de 15%
                desiredTop = headerH + (available / 2) - (rect.height / 2);
                extraOffset = Math.round(available * 0.15);
            } else if (targetId === 'carousel-nav') {
                // comportamento atual (Eventos): posicionar bem mais acima para o carrossel
                desiredTop = headerH + (available / 8) - (rect.height / 2);
                extraOffset = Math.round(available * 0.02);
            } else {
                // fallback razoável para outros links
                desiredTop = headerH + (available / 3) - (rect.height / 2);
                extraOffset = Math.round(available * 0.05);
            }

            desiredTop += extraOffset;
            
            var scrollTo = window.pageYOffset + rect.top - desiredTop;
            
            // Anima o scroll com uma duração específica
            var start = window.pageYOffset;
            var startTime = 'now' in window.performance ? performance.now() : new Date().getTime();
            var duration = 1000; // duração em milissegundos
            
            function scroll() {
                var now = 'now' in window.performance ? performance.now() : new Date().getTime();
                var time = Math.min(1, ((now - startTime) / duration));
                
                // Função de easing para suavizar o movimento
                var easing = function (t) {
                    return t < .5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
                };
                
                window.scrollTo(0, start + (scrollTo - start) * easing(time));
                
                if (time < 1) {
                    requestAnimationFrame(scroll);
                }
            }
            
            scroll();
        });
    });
});
</script>

<!-- Futuros eventos: listagem reduzida (3 itens) com consulta ao banco -->
<section class="futuros-eventos">
    <div class="interface">
        <h2 class="titulo-futuros">Futuros Eventos</h2>
        <?php
        require 'php/conexao.php';

        // Detecta quais colunas de aprovação existem e monta a query adequadamente.
        $cols = $pdo->query("SHOW COLUMNS FROM eventos")->fetchAll(PDO::FETCH_ASSOC);
        $hasAprovado = false;
        $hasApproved = false;
        foreach ($cols as $c) {
            if ($c['Field'] === 'aprovado') $hasAprovado = true;
            if ($c['Field'] === 'approved') $hasApproved = true;
        }

        if ($hasAprovado && $hasApproved) {
            // usa qualquer uma das flags de aprovação
            $sql = "SELECT * FROM eventos WHERE aprovado = 1 OR approved = 1 ORDER BY data_evento ASC LIMIT 3";
        } elseif ($hasAprovado) {
            $sql = "SELECT * FROM eventos WHERE aprovado = 1 ORDER BY data_evento ASC LIMIT 3";
        } elseif ($hasApproved) {
            $sql = "SELECT * FROM eventos WHERE approved = 1 ORDER BY data_evento ASC LIMIT 3";
        } else {
            // nenhuma coluna de aprovação encontrada: mostra todos
            $sql = "SELECT * FROM eventos ORDER BY data_evento ASC LIMIT 3";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <div class="eventos-preview">
            <?php foreach ($eventos as $evento): ?>
                <div class="evento-card">
                    <?php
                        // Normaliza o caminho da imagem para a página principal (index.php está na raiz)
                        $imgSrc = isset($evento['imagem']) ? trim($evento['imagem']) : '';
                        if ($imgSrc !== '') {
                            // Se o caminho armazenado for relativo a partir de uma subpasta (ex: "../images/.."),
                            // removemos o "../" para que a referência funcione a partir da raiz (index.php).
                            if (strpos($imgSrc, '../') === 0) {
                                $imgSrc = substr($imgSrc, 3);
                            } elseif (strpos($imgSrc, './') === 0) {
                                $imgSrc = substr($imgSrc, 2);
                            }

                            // Se o valor for somente o nome do arquivo, tente prefixar com images/uploads/
                            if (!preg_match('#^(https?://|/|images/|assets/)#i', $imgSrc)) {
                                $imgCandidate = 'images/uploads/' . ltrim($imgSrc, '/');
                                // não sobrescreve, apenas usa como fallback se existir fisicamente
                                if (file_exists(__DIR__ . '/' . $imgCandidate)) {
                                    $imgSrc = $imgCandidate;
                                }
                            }

                            echo '<img src="' . htmlspecialchars($imgSrc) . '" alt="Imagem do evento">';
                        }
                    ?>
                    <h3><?php echo htmlspecialchars(isset($evento['titulo']) && $evento['titulo'] !== '' ? $evento['titulo'] : (isset($evento['descricao']) && $evento['descricao'] !== '' ? $evento['descricao'] : (isset($evento['local_evento']) ? $evento['local_evento'] : 'Evento'))); ?></h3>
                    <?php if (!empty($evento['local_evento'])): ?>
                        <p class="local">Local: <?php echo htmlspecialchars($evento['local_evento']); ?></p>
                    <?php endif; ?>
                    <p class="data">Data: <?php echo date('d/m/Y', strtotime($evento['data_evento'])); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (!empty($eventos)): ?>
            <div class="ver-mais">
                <a href="eventos/futuros_eventos.php" class="btn-ver-mais">Ver Todos os Eventos</a>
            </div>
        <?php endif; ?>
    </div>
</section>

    <!-- RODAPÉ -->
    <footer id="site-footer" class="site-footer" role="contentinfo">
        <!-- Fundo de bolhas animadas (estrutura usada pelo CSS) -->
        <div class="footer-bg" aria-hidden="true">
            <div class="bubbles">
                <span></span><span></span><span></span><span></span><span></span>
                <span></span><span></span><span></span><span></span><span></span>
            </div>
        </div>
        <div class="interface footer-inner">
            <div class="footer-col footer-contact" aria-label="Contato">
                <h4>Contato</h4>
                <p>+55 (11) 98961-7898</a></p>
                <p>Endereço: Rua Exemplo, 123 — Bairro, Cidade - UF</p>
            </div>

            <div class="footer-col footer-about" aria-label="Quem somos">
                <h4>Quem somos</h4>
                <p><a href="sobre/quem_somos.php">Saiba mais sobre nós</a></p>
                <p>CNPJ: 12.345.678/0001-95</p>
            </div>

            <div class="footer-col footer-contacts" aria-label="Redes e e-mail">
                <h4>Redes&nbsp&nbsp</h4>
                <p class="social-links">
                    <a href="https://www.instagram.com/event_oficial?igsh=MTI2cDVsNGIzYTI1dg==" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a id="mail-link" href="mailto:event7683@gmail.com?body=Ol%C3%A1%2C%20vim%20do%20seu%20site%21" aria-label="E-mail" title="Enviar e-mail"><i class="fa-solid fa-envelope"></i></a>
                </p>
            
            </div>
        </div>

        <div class="interface footer-bottom">
            <p>© <?php echo date('Y'); ?> Eventos — Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html>

    <script>
    // Abre compose do Gmail em nova aba quando possível, com fallback para mailto:
    document.addEventListener('DOMContentLoaded', function () {
        var mailLink = document.getElementById('mail-link');
        if (!mailLink) return;
        // montar URLs
        var to = 'event7683@gmail.com';
        var body = 'Olá, vim do seu site!';
        var subject = 'Contato pelo site';
        var mailto = 'mailto:' + encodeURIComponent(to) + '?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);
        var gmail = 'https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=' + encodeURIComponent(to) + '&su=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(body);

        mailLink.addEventListener('click', function (e) {
            e.preventDefault();
            // tenta abrir o Gmail em nova aba
            var win = window.open(gmail, '_blank');
            // se bloqueado (null), tenta fallback para mailto
            if (!win) {
                window.location.href = mailto;
            }
            // se abriu o Gmail, nada mais a fazer
        });
    });
    </script>

    <script src="js/js.js" defer></script>

</body>
</html>