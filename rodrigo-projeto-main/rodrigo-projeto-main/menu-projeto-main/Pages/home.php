<?php
    require '../Classes/produto.php';
    $produto = new Produto();
    $produto->conectar("estacio2025", "localhost", "root", "");
    $listaProdutos = $produto->listarProdutos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lanchonete Git</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="../CSS/home.css">
    <link rel="stylesheet" href="../CSS/menu.css">
    <link rel="stylesheet" href="../CSS/carrossel.css">
    <link rel="stylesheet" href="../CSS/rodape.css">
    <link rel="stylesheet" href="../CSS">    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../JS/menu.js"></script>

</head>
<body>
    <header>
        <nav id="navbar">
            <div class="header-logo">
  <a href="index.html">
    <img src="../imagem/logo marca.jpg" alt="Logo da Marca - Clique para ir para a página inicial" class="logo-site">
  </a>
</div>
                <li class="nav-item">
                    <a href="#home" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#cardapio" class="nav-link">Produtos</i>
                </li>
                <li class="nav-item">
                    <a href="#depoimentos" class="nav-link">Avaliaçoes</i>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Login</a>
                </li>
            </ul>
        </nav>
        <button class="mobile-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="mobile-menu">
            <ul class="mobile-nav-list">
                <li class="nav-item"><a href="#home">Home</a></li>
                <li class="nav-item"><a href="#cardapio">Produtos</a></li>
                <li class="nav-item"><a href="#depoimentos">Avaliacoes</a></li>
                <li class="nav-item"><a href="login.php">Login</a></li>
            </ul>
        </div>
    </header>

    <div class="carrossel"><br><br>
    <div class="sc-track">
        <img src="../imagem/bola americana.jpg" class="sc-slide" alt="Slide 1">
        <img src="../imagem/bola brazuca gramado.jpg" class="sc-slide" alt="Slide 2">
        <img src="../imagem/boal de volei.jpg" class="sc-slide" alt="Slide 3">
        <img src="../imagem/bola de tenis.jpg" class="sc-slide" alt="Slide 4">
        <img src="../imagem/bola tenis de mesa.jpg" class="sc-slide" alt="Slide 5">
        <img src="../imagem/boal de volei.jpg" class="sc-slide" alt="Slide 6">
        <img src="../imagem/bola hendebool.jpg" class="sc-slide" alt="Slide 7">
        <img src="../imagem/rede de volei.webp" class="sc-slide" alt="Slide 8">
        <img src="../imagem/mesa 2.jpg" class="sc-slide" alt="Slide 9">
        <img src="../imagem/capacete 2.jpg" class="sc-slide" alt="Slide 10">
        <img src="../imagem/rede azul.webp" class="sc-slide" alt="Slide 11">
        <img src="../imagem/mundo 2022.jpg" class="sc-slide" alt="Slide 12">
        <img src="../imagem/mundo 2018.jpg" class="sc-slide" alt="Slide 13">
        <img src="../imagem/mundo 2010.jpg" class="sc-slide" alt="Slide 14">
        <img src="../imagem/trave.webp" class="sc-slide" alt="Slide 15">
        <img src="../imagem/spray.jpg" class="sc-slide" alt="Slide 16">
    </div>

    <button class="sc-btn left">&#10094;</button>
    <button class="sc-btn right">&#10095;</button>
    <div class="sc-dots"></div>
</div>


    <script src="../JS/carrossel.js"></script>


    <section class="cardapio" id="cardapio">
        <h2 class="section-title">Equipamentos Esportivos</h2>
        <h3 class="section-subtitle">Nossos produtos com ofertas de black friday</h3>
        <div class="area-cards">
            <?php if(count($listaProdutos) > 0): ?>
                <?php foreach($listaProdutos as $prod): ?>
                    <div class="card" data-id="<?php echo $prod['id_produto']; ?>">
                        <img src="../imagem/pngwing.com (1).png" alt="Imagem do Lanche" class="card-imagem" id="img-<?php echo $prod['id_produto']; ?>">
                        <h3 class="card-title"><?php echo $prod['nome']; ?></h3>
                        <span class="card-descricao">
                            <?php echo $prod['descricao']; ?>
                        </span>
                        <div class="card-rate">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                            <span>(<?php echo rand(100, 900); ?>+)</span>
                        </div>
                        <div class="card-price">
                            <h4>R$ <?php echo number_format($prod['valor'], 2, ',', '.'); ?></h4>
                            <button class="btn-default">
                                <i class="fa-solid fa-basket-shopping"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sem-produtos">Nenhum produto disponivel no momento.</p>
            <?php endif; ?>
        </div>
    </section>
    <footer>
       <footer class="footer-moderno">
      <div class="footer-secao-superior">
        <div class="col-info">
            <a href="/inicio">
                <img src="../imagem/logo marca.jpg" alt="Logo do Site" class="logo-rodape-moderno">
            </a>
            
            <p class="slogan-moderno">Inovação e qualidade em cada clique.</p>
            
            <div class="redes-sociais-modernas">
                <a href="https://www.instagram.com/rodrigo18dn/" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="URL_FACEBOOK" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="https://web.whatsapp.com/" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="URL_TWITTER" title="Twitter/X"><i class="fab fa-twitter"></i></a>
            </div>
        </div>

        <div class="col-links">
            <div class="links-grupo">
                <h4>Empresa</h4>
                <ul>
                    <li><a href="/sobre">Sobre Nós</a></li>
                    <li><a href="/carreiras">Trabalhe Conosco</a></li>
                    <li><a href="/blog">Nosso Blog</a></li>
                    <li><a href="/parceiros">Parceiros</a></li>
                </ul>
            </div>
            
            <div class="links-grupo">
                <h4>Ajuda e Suporte</h4>
                <ul>
                    <li><a href="/contato">Fale Conosco</a></li>
                    <li><a href="/faq">FAQ</a></li>
                    <li><a href="/termos">Termos de Uso</a></li>
                    <li><a href="/privacidade">Política de Privacidade</a></li>
                </ul>
            </div>
        </div>

        <div class="col-cta">
            <h4>Pronto para começar?</h4>
            <p>Entre em contato hoje e descubra como podemos ajudar.</p>
            <a href="/contato" class="btn-cta-rodape">Fale Conosco</a>
            <p class="telefone-rodape">Ou ligue: (67) 98164-7852</p>
        </div>
    </div>

    <div class="footer-secao-inferior">
        <p>&copy; 2024 Nome da Empresa. Todos os direitos reservados.</p>
    </div>
</footer>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach(function(card) {
                const id = card.getAttribute('data-id');
                const imagem = localStorage.getItem('produto_img_' + id);
                if (imagem) {
                    const imgElement = document.getElementById('img-' + id);
                    if (imgElement) {
                        imgElement.src = imagem;
                    }
                }
            });

            const whatsappSalvo = localStorage.getItem('whatsapp_loja');
            const numeroPadrao = '97981952020';
            const numero = whatsappSalvo || numeroPadrao;

            const ddd = numero.substring(2, 4);
            const parte1 = numero.substring(4, 9);
            const parte2 = numero.substring(9);
            const numeroFormatado = '(' + ddd + ') ' + parte1 + '-' + parte2;

            const phoneButton = document.getElementById('phoneButton');
            const phoneNumber = document.getElementById('phoneNumber');
            if (phoneButton && phoneNumber) {
                phoneButton.href = 'tel:+' + numero;
                phoneNumber.textContent = numeroFormatado;
            }

            const whatsappFooter = document.getElementById('whatsappFooter');
            if (whatsappFooter) {
                whatsappFooter.href = 'https://wa.me/' + numero;
            }
        });
    </script>
</body>
</html>
