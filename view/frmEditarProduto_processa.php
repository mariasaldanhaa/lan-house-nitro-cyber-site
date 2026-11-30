<?php
    session_start();
    require_once("../model/clsProduct.php");

    if (!isset($_POST['btnEnviar'])) {
        header("Location: frmListaProduto.php");
        exit;
    }

    $idProduto = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);

    if (!$idProduto) {
        header("Location: frmListaProduto.php");
        exit;
    }

    $produto = new clsProduct();
    $dadosProduto = $produto->buscarPorId($idProduto);

    if (!$dadosProduto) {
        header("Location: frmListaProduto.php");
        exit;
    }

    $produto->setId($idProduto);
    $produto->setNome($_POST['nome_produto']);
    $produto->setDescricao($_POST['descricao_produto']);
    $produto->setPreco($_POST['preco_produto']);
    $produto->setCategoria($_POST['categoria_produto']);
    $produto->setEstoque($_POST['estoque_produto']);
    $produto->setPrecoPromocional($_POST['preco_promocional_produto'] ?? null);
    $promocaoCartao = isset($_POST['promocao_cartao']) ? 1 : 0;
    $maxParcelas = filter_input(INPUT_POST, 'max_parcelas', FILTER_VALIDATE_INT);
    $produto->setPromocaoCartao($promocaoCartao);
    $produto->setMaxParcelas($maxParcelas);

    if (!$produto->atualizar()) {
        $_SESSION['mensagemCadastro'] = "Erro ao atualizar o produto!";
        header("Location: frmListaProduto.php");
        exit;
    }

    // so altera a imagem se um novo arquivo foi enviado
    if (
        isset($_FILES['imagem']) &&
        $_FILES['imagem']['error'] === UPLOAD_ERR_OK
    ) {
        $pastaImagens = __DIR__ . "/img/";

        if (!is_dir($pastaImagens)) {
            mkdir($pastaImagens, 0777, true);
        }

        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extensao, $extensoesPermitidas, true)) {
            $_SESSION['mensagemCadastro'] = "Formato de imagem não permitido.";
            header("Location: frmListaProduto.php");
            exit;
        }

        $nomeArquivo = uniqid('produto_', true) . '.' . $extensao;
        $caminhoRelativo = "img/" . $nomeArquivo;
        $caminhoDestino = $pastaImagens . $nomeArquivo;

        if (
            move_uploaded_file($_FILES['imagem']['tmp_name'], $caminhoDestino) &&
            $produto->atualizarImagem($idProduto, $caminhoRelativo)
        ) {
            $_SESSION['mensagemCadastro'] = "Produto e imagem atualizados com sucesso!";
        } else {
            $_SESSION['mensagemCadastro'] = "Produto atualizado, mas houve erro ao atualizar a imagem.";
        }
    } else {
        $_SESSION['mensagemCadastro'] = "Ops! O produto não foi atualizado.";
    }

    header("Location: frmListaProduto.php");
    exit;
?>