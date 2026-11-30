<?php
    session_start();
    require_once("../model/clsProduct.php");

    if (!isset($_SESSION['id'])) {
        header("Location: loginPage.php");
        exit;
    }

    // somente administrador e funcionario pode editar produtos
    if (!isset($_SESSION['tipo']) || ($_SESSION['tipo'] !== 'administrador' && $_SESSION['tipo'] !== 'funcionario')) {
        header("Location: initialPage.php");
        exit;
    }

    // o link da lista envia o ID como id_produto.
    $idProduto = filter_input(INPUT_GET, 'id_produto', FILTER_VALIDATE_INT);

    if (!$idProduto) {
        header("Location: frmListaProduto.php");
        exit;
    }

    $produto = new clsProduct();

    // busca os dados do produto escolhido.
    $dadosProduto = $produto->buscarPorId($idProduto);

    if (!$dadosProduto) {
        header("Location: frmListaProduto.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../css/editPage.css"/>
    <link rel="icon" type="image/x-icon" href="../images/favicon.svg"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
</head>
<body class="pagina-editar-produto">
    <h1>Editar produto</h1>

    <form
        class="form-editar-perfil"
        action="frmEditarProduto_processa.php" 
        method="POST" 
        enctype="multipart/form-data"
    >   
        <!-- ID DO PRODUTO -->
        <input
            type="hidden"
            name="id_produto"
            value="<?= (int) $dadosProduto['id_produto'] ?>"
        >

        <!-- NOME DO PRODUTO -->
        <label for="nome">Nome do produto:</label>
        <input 
            type="text"
            id="nome"
            name="nome_produto"
            value="<?= htmlspecialchars($dadosProduto['nome_produto'] ?? '') ?>"
            placeholder="Ex.: Headset gamer sem fio"
            required
        />

        <!-- DESCRICAO -->
        <label for="descricao">Descrição:</label>
        <textarea
            id="descricao"
            name="descricao_produto"
            placeholder="Ex.: Microfone removível, almofadas macias"
            required
        ><?= htmlspecialchars($dadosProduto['descricao_produto'] ?? '') ?></textarea>

        <!-- PRECO -->
        <label for="preco">Preço:</label>
        <input
            type="number"
            id="preco"
            name="preco_produto"
            min="0"
            step="0.01"
            placeholder="0,00"
            value="<?= htmlspecialchars($dadosProduto['preco_produto'] ?? '') ?>"
            required
        />

        <!-- PREÇO PROMOCIONAL -->
        <label for="preco_promocional">Preço promocional (opcional):</label>
        <input
            type="number"
            id="preco_promocional"
            name="preco_promocional_produto"
            min="0"
            step="0.01"
            placeholder="Deixe vazio se não houver promoção"
            value="<?= htmlspecialchars($dadosProduto['preco_promocional_produto'] ?? '') ?>"
        />

        <!-- PROMOÇÃO NO CARTÃO -->
        <div class="campo-checkbox">
            <input
                type="checkbox"
                id="promocao_cartao"
                name="promocao_cartao"
                value="1"
                <?= (int) ($dadosProduto['promocao_cartao'] ?? 0) ===  1 ? 'checked' : '' ?>"
            >
            <label for="promocao_cartao">
                Aplicar preço promocional no cartão
            </label>
        </div>

        <!-- QTD DE PARCELAS NO CARTÃO -->
        <div class="campo">
            <label for="max_parcelas">Máximo de parcelas no cartão:</label>
            <input
                type="number"
                id="max_parcelas"
                name="max_parcelas"
                min="1"
                max="12"
                value="<?= htmlspecialchars((string) ($dadosProduto['max_parcelas'] ?? '')) ?>"
                required
            >
        </div>

        <!-- CATEGORIA -->
        <label for="categoria">Categoria:</label>
        <select 
            name="categoria_produto" 
            id="categoria" 
            required
        >
            <option value="" selected>Selecione uma categoria</option>
            <option value="Periféricos" 
                <?= $dadosProduto['categoria_produto'] === 'Periféricos' ? 'selected' : '' ?>
            >
                Periféricos
            </option>
            <option value="Áudio"
                <?= $dadosProduto['categoria_produto'] === 'Áudio' ? 'selected' : '' ?>
            >
                Áudio
            </option>
            <option value="Controles e games"
                <?= $dadosProduto['categoria_produto'] === 'Controles e games' ? 'selected' : '' ?>
            >
                Controles e games
            </option>
            <option value="Celular"
                <?= $dadosProduto['categoria_produto'] === 'Celular' ? 'selected' : '' ?>
            >
                Celular
            </option>
            <option value="Cabos e adaptadores"
                <?= $dadosProduto['categoria_produto'] === 'Cabos e adaptadores' ? 'selected' : '' ?>
            >
                Cabos e adaptadores
            </option>
            <option value="Energia"
                <?= $dadosProduto['categoria_produto'] === 'Energia' ? 'selected' : '' ?>
            >
                Energia
            </option>
            <option value="Armazenamento"
                <?= $dadosProduto['categoria_produto'] === 'Armazenamento' ? 'selected' : '' ?>
            >
                Armazenamento
            </option>
            <option value="Informática"
                <?= $dadosProduto['categoria_produto'] === 'Informática' ? 'selected' : '' ?>
            >
                Informática
            </option>
            <option value="Outros"
                <?= $dadosProduto['categoria_produto'] === 'Outros' ? 'selected' : '' ?>
            >
                Outros
            </option>
        </select>

        <!-- ESTOQUE -->
        <label for="estoque">Estoque:</label>
        <input
            type="number"
            id="estoque"
            name="estoque_produto"
            min="0"
            placeholder="Ex.: 10"
            value="<?= htmlspecialchars($dadosProduto['estoque_produto'] ?? '') ?>"
            required
        >

        <!-- IMAGEM -->
        <label for="imagem">Imagem do produto:</label>
        <input
            type="file"
            id="txtCaminhoImagem" 
            name="imagem" 
            accept="image/*"
        >

        <div id="areaCropper">
            <img 
                id="previsaoImagem" 
                src="" 
                alt="Prévia para recorte"
            >

            <button type="button" id="btnUpload">
                APLICAR RECORTE
            </button>
        </div>

        <div class="botoes-formulario">
            <button type="submit" name="btnEnviar">Salvar alterações</button>

            <a href="profilePage.php">Cancelar</a>
        </div>
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script src="../js/cropper.js"></script>
</body>
</html>