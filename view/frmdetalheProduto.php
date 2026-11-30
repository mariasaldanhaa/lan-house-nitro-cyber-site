<?php
    session_start();

    require_once('../controller/clsConexao.php');

    $idProduto = filter_input(INPUT_GET, 'id_produto', FILTER_VALIDATE_INT);

    if (!$idProduto) {
        header("Location: initialPage.php");
        exit;
    }

    $conexao = new clsConexao();
    $mysqli = $conexao->getConexao();

    // buscar o produto selecionado
    $sql = "SELECT
                p.id_produto,
                p.nome_produto,
                p.descricao_produto,
                p.preco_produto,
                p.preco_promocional_produto,
                p.categoria_produto,
                p.estoque_produto,
                i.caminho_imagem,
                p.promocao_cartao,
                p.max_parcelas
            FROM tb_produto p
            LEFT JOIN imagem_produto i
                ON p.id_produto = i.id_produto
            WHERE p.id_produto = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $idProduto);
    $stmt->execute();

    $resultadoDetalhe = $stmt->get_result();
    $produto = $resultadoDetalhe->fetch_assoc();

    if (!$produto) {
        header("Location: initialPage.php");
        exit;
    }

    $emPromocao = (
        $produto['preco_promocional_produto'] !== null &&
        $produto['preco_promocional_produto'] > 0
    );

    $sqlProdutos = "SELECT
                        p.id_produto,
                        p.nome_produto,
                        p.descricao_produto,
                        p.preco_produto,
                        p.preco_promocional_produto,
                        p.categoria_produto,
                        p.promocao_cartao,
                        p.max_parcelas,
                        (
                            SELECT i.caminho_imagem
                            FROM imagem_produto i
                            WHERE i.id_produto = p.id_produto
                            LIMIT 1
                        ) AS caminho_imagem
                    FROM tb_produto p
                    ORDER BY p.nome_produto";

    $resultadoProdutos = $mysqli->query($sqlProdutos);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produto['nome_produto']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/detalheProduto.css">
    <link rel="icon" type="image/x-icon" href="../images/favicon.svg"/>
</head>
<body class="pagina-detalhe-produto">
    <!-- HEADER -->
    <header>
        <div id="header">
            <nav>
                <a href="initialPage.php">
                    <img
                        src="../images/favicon.svg"
                        alt="Logo Lan House Nitro Cyber"
                        title="Clique para voltar no início"
                    />
                </a>

                <ul class="nav-user">
                    <?php if (isset($_SESSION['id'])) { ?>
                        <li>
                            <a href="profilePage.php">
                                <?= htmlspecialchars($_SESSION['nome']) ?>
                            </a>
                        </li>
                        <li>
                            <a href="../model/clsLogout.php">
                                Sair
                            </a>
                        </li>
                    <?php } else { ?>
                        <li>
                            <a href="loginPage.php">
                                Entrar
                            </a>
                        </li>

                        <li>
                            <a href="frmNovoCadastro.php">
                                Cadastrar
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <!-- NAVBAR -->
    <div id="navbar">
        <nav>
            <ul class="nav-links">
                <li>
                    <a href="initialPage.php">
                        Início
                    </a>
                </li>

                <li>
                    <a href="initialPage.php#products">
                        Produtos
                    </a>
                </li>

                <li>
                    <a href="initialPage.php#promotions">
                        Promoções
                    </a>
                </li>

                <li>
                    <a href="#footer">
                        Contato
                    </a>
                </li>

                <?php if(
                    isset($_SESSION['tipo']) &&
                    ($_SESSION['tipo'] === 'administrador' || $_SESSION['tipo'] === 'funcionario')
                ) {?>
                    <li>
                        |
                    </li>

                    <li>
                        <a href="frmNovoProduto.php">
                            Gerenciar produtos
                        </a>
                    </li>
                <?php }?>

                <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'administrador') { ?>
                    <li>
                        <a href="frmListaCadastro.php">
                            Gerenciar usuários
                        </a>
                    </li>
                <?php }?>
            </ul>
        </nav>
    </div>

    <main class="detalhe-produto">
        <div class="produto-conteudo">
            <div class="produto-imagem">
                <?php if (!empty($produto['caminho_imagem'])) { ?>
                    <img
                        src="<?= htmlspecialchars($produto['caminho_imagem']) ?>"
                        alt="<?= htmlspecialchars($produto['nome_produto']) ?>"
                    >
                <?php } else { ?>
                    <p>Imagem indisponível</p>
                <?php } ?>
            </div>

            <div class="produto-informacoes">
                 <!-- CATEGORIA -->
                <p class="categoria">
                    <i class="fa-solid fa-tag"></i>
                    <?= htmlspecialchars($produto['categoria_produto']) ?>
                </p>

                <h1>
                    <?= htmlspecialchars($produto['nome_produto']) ?>
                </h1>

                 <!-- DESCRICAO -->
                <p class="descricao">
                    <?= nl2br(htmlspecialchars($produto['descricao_produto'])) ?>
                </p>

                 <!-- PRECOS -->
                <div class="precos">
                    <?php if ($emPromocao) { ?>
                        <span class="preco-original">
                            R$ <?= number_format((float) $produto['preco_produto'], 2, ',', '.') ?>
                        </span>

                        <strong class="preco-promocional">
                            R$ <?= number_format((float) $produto['preco_promocional_produto'], 2, ',', '.') ?>
                        </strong>
                    <?php } else { ?>
                        <strong class="preco-normal">
                            R$ <?= number_format((float) $produto['preco_produto'], 2, ',', '.') ?>
                        </strong>
                    <?php } ?>
                </div>

                 <!-- INFORMACOES DE PARCELAS CARTAO -->
                <?php if ((int) $produto['max_parcelas'] > 1) { ?>
                    <?php
                        $precoCartao = (
                            (int) $produto['promocao_cartao'] === 1 &&
                            $produto['preco_promocional_produto'] !== null &&
                            (float) $produto['preco_promocional_produto'] > 0
                        ) ? $produto['preco_promocional_produto'] : $produto['preco_produto'];

                        $valorParcela = $precoCartao / (int) $produto['max_parcelas'];
                    ?>

                    <p class="parcelamento" style="order: 3;">
                        <i class="fa-solid fa-credit-card"></i>
                        ou <?= (int) $produto['max_parcelas'] ?>x de
                        R$ <?= number_format((float) $valorParcela, 2, ',', '.') ?>
                    </p>
                <?php } ?>
                
                <!-- ICONE -->
                <?php if ((int) $produto['estoque_produto'] > 0) { ?>
                    <p class="estoque estoque-ok">
                        <i class="fa-solid fa-circle-check"></i>
                        Em estoque
                    </p>
                <?php } else { ?>
                    <p class="estoque estoque-esgotado">
                        <i class="fa-solid fa-circle-xmark"></i>
                        Produto indisponível no momento
                    </p>
                <?php } ?>

                <!-- CASO TENHA INTERESSE NO PRODUTO, VAI PRO WHATS DO ESTABELECIMENTO -->
                <a
                    class="btn-whatsapp"
                    href="https://wa.me/5535992160020?text=<?= rawurlencode('Olá! Tenho interesse no produto: ' . $produto['nome_produto']) ?>"
                    target="_blank"
                    rel="noopener"
                >
                    <i class="fa-brands fa-whatsapp"></i>
                    Chamar no WhatsApp
                </a>
            </div>
        </div>
    </main>

    <!-- PRODUTOS -->
    <section>
        <div id="products">
            <h2>Produtos</h2>

            <!-- LISTA DE PRODUTOS -->
            <div class="list-products">
                <?php if ($resultadoProdutos && $resultadoProdutos->num_rows > 0) { ?>

                    <?php while ($produto = $resultadoProdutos->fetch_assoc()) { ?>
                        <a
                            class="card-produto"
                            href="frmDetalheProduto.php?id_produto=<?= (int) $produto['id_produto'] ?>"
                        >
                            
                            <!-- IMAGEM -->
                            <div class="imagem-produto">
                                <?php if (!empty($produto['caminho_imagem'])) { ?>
                                    <img
                                        src="<?= htmlspecialchars($produto['caminho_imagem']) ?>"
                                        alt="<?= htmlspecialchars($produto['nome_produto']) ?>"
                                    >
                                <?php } else { ?>
                                    <div class="sem-imagem">
                                        <i class="fa-regular fa-image"></i>
                                        Imagem indisponível
                                    </div>
                                <?php } ?>
                            </div>

                            <!-- DESCRICAO -->
                            <div class="info-produto">
                                <p class="categoria-produto">
                                    <?= htmlspecialchars($produto['categoria_produto']) ?>
                                </p>

                                <h3>
                                    <?= htmlspecialchars($produto['nome_produto']) ?>
                                </h3>

                                <p class="descricao-produto">
                                    <?= htmlspecialchars($produto['descricao_produto']) ?>
                                </p>

                                <!-- PRECOS -->
                                <div class="precos-produto">
                                    <?php if ($produto['preco_promocional_produto'] !== null) { ?>
                                        <span class="preco-original">
                                            R$ <?= number_format((float) $produto['preco_produto'], 2, ',', '.') ?>
                                        </span>

                                        <span class="preco-promocional">
                                            R$ <?= number_format((float) $produto['preco_promocional_produto'], 2, ',', '.') ?>
                                        </span>
                                    <?php } else { ?>
                                        <span class="preco-normal">
                                            R$ <?= number_format((float) $produto['preco_produto'], 2, ',', '.') ?>
                                        </span>
                                    <?php } ?>

                                    <!-- PROMOCAO NO CARTÃO -->
                                    <?php if ((int) $produto['promocao_cartao'] === 1 && $emPromocao) { ?>
                                        <p class="promocao-cartao">
                                            Preço promocional válido no cartão
                                        </p>
                                    <?php } else { ?>
                                        <p class="promocao-cartao">
                                            Preço promocional válido no Pix, dinheiro ou no cartão de débito.
                                        </p>
                                    <?php } ?>

                                    <!-- QTD DE PARCELAS -->
                                    <?php if ((int) $produto['max_parcelas'] > 1) { ?>
                                        <?php
                                            // promocao so vale no cartao se promocao_cartao = 1
                                            $precoCartao = (
                                                (int) $produto['promocao_cartao'] === 1 &&
                                                $produto['preco_promocional_produto'] !== null
                                            ) ? $produto['preco_promocional_produto'] : $produto['preco_produto'];

                                            $valorParcela = $precoCartao / (int) $produto['max_parcelas'];
                                        ?>
                                        <p class="parcelamento">
                                            <i class="fa-solid fa-credit-card"></i>
                                            ou <?= (int) $produto['max_parcelas'] ?>x de
                                            R$ <?= number_format((float) $valorParcela, 2, ',', '.') ?>
                                        </p>
                                    <?php } ?>
                                </div>
                            </div>
                        </a>
                    <?php } ?>
                <?php } else { ?>
                    <p class="nenhum-produto">Nenhum produto cadastrado no momento.</p>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div id="footer">
            <div class="footer-col">
                <img
                    src="../images/logo_lan_house.png"
                    alt="Logo da Lan House Nitro Cyber"
                />
                <p class="footer-slogan">Tecnologia e diversão em um só lugar!</p>

                <h3>Contato</h3>
                <a href="https://wa.me/5535992160020" target="_blank" class="footer-link">
                    <i class="fa-solid fa-phone"></i> (35) 99216-0020
                </a>
                <a href="mailto:atendimentonitrocb2@gmail.com" class="footer-link">
                    <i class="fa-solid fa-envelope"></i> atendimentonitrocb2@gmail.com
                </a>
            </div>

            <div class="footer-col">
                <h3>Formas de pagamento</h3>
                <ul class="payment">
                    <li><i class="fa-brands fa-pix"></i> Pix</li>
                    <li><i class="fa-solid fa-credit-card"></i> Cartão</li>
                    <li><i class="fa-solid fa-money-bill-wave"></i> Dinheiro</li>
                </ul>

                <h3>Nos siga no Instagram!</h3>
                <a href="https://instagram.com/lanhousecybercb" target="_blank" class="footer-link">
                    <i class="fa-brands fa-instagram"></i> @lanhousecybercb
                </a>
            </div>

            <div class="footer-col">
                <h3>Onde estamos</h3>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3727.446689605749!2d-45.2751498!3d-20.8943409!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94b53e4c6d5de3db%3A0x3ef8f937fea446a7!2sLan%20House%20Nitro%20Cyber%20Internet%20%26%20Games!5e0!3m2!1sen!2sbr!4v1795323982798!5m2!1sen!2sbr" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>

        </div>

        <div id="footer-bottom">
            &copy; Lan House Nitro Cyber. Todos os direitos reservados.
        </div>
    </footer>
</body>
</html>