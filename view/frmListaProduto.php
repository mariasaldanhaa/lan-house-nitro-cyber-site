
<?php
    session_start();

    if (
        !isset($_SESSION['tipo']) ||
        !in_array($_SESSION['tipo'], ['administrador', 'funcionario'])
    ) {
        header("Location: initialPage.php");
        exit;
    }

    require_once('../controller/clsConexao.php');

    $conexao = new clsConexao();
    $mysqli = $conexao->getConexao();
    

        // EXCLUIR PRODUTO
    if (isset($_POST['excluir'])) {

        $id = (int) $_POST['id_produto'];

        $sqlExcluir = "DELETE FROM tb_produto WHERE id_produto = ?";
        $stmt = $mysqli->prepare($sqlExcluir);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: frmListaProduto.php");
            exit;
        } else {
            echo "Erro ao excluir produto: " . $mysqli->error;
        }
    }

    $sql = "SELECT
                p.id_produto,
                p.nome_produto,
                p.preco_produto,
                p.categoria_produto,
                p.estoque_produto,
                p.preco_promocional_produto,
                i.caminho_imagem
            FROM tb_produto p
            LEFT JOIN imagem_produto i
                ON p.id_produto = i.id_produto
            ORDER BY p.id_produto DESC";

    $resultado = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTA DE PRODUTOS</title>
    <link rel="stylesheet" href="../css/listPage.css"/>
</head>
<body>

    <table class="pagina-cadastros">
        <tr>
            <td colspan="2">
                <h1>LISTA DOS PRODUTOS</h1>
                <p class="subtitulo">
                    Consulte, adicione e remova os produtos cadastrados.
                </p>
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <table class="tabela-conteudo">
                    <tr>
                        <td class="menu-cadastros">
                            <b>PRODUTOS</b>

                            <a href="frmListaProduto.php">
                                Lista de produtos
                            </a>

                            <a href="initialPage.php">
                                Voltar
                            </a>
                        </td>

                        <td>
                            <h2>LISTA DE PRODUTOS</h2>

                            <a href="frmNovoProduto.php" class="btn-adicionar">
                                Adicionar produto
                            </a>

                            <!-- TABELA -->
                            <table class="grid-cadastros">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Nome</th>
                                        <th>Categoria</th>
                                        <th>Preço</th>
                                        <th>Estoque</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>

                                <!-- PRODUTOS -->
                                <tbody>
                                    <?php if ($resultado && $resultado->num_rows > 0) { ?>
                                        <?php while ($produto = $resultado->fetch_assoc()) { ?>
                                            <tr>
                                                <td>
                                                    <?php if (!empty($produto['caminho_imagem'])) { ?>
                                                        <img
                                                            src="<?= htmlspecialchars($produto['caminho_imagem']) ?>"
                                                            alt="Foto do produto"
                                                            width="70"
                                                        >
                                                    <?php } ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($produto['nome_produto']) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($produto['categoria_produto']) ?>
                                                </td>

                                                <td>
                                                    <?php
                                                        $preco = $produto['preco_promocional_produto'] !== null
                                                            ? $produto['preco_promocional_produto']
                                                            : $produto['preco_produto'];

                                                        echo 'R$ ' . number_format((float) $preco, 2, ',', '.');
                                                    ?>
                                                </td>

                                                <td>
                                                    <?= (int) $produto['estoque_produto'] ?>
                                                </td>

                                                <!-- ACOES -->
                                                <td>
                                                    <div class="acoes-botoes">
                                                        <a
                                                            href="frmEditarProduto.php?id_produto=<?= (int) $produto['id_produto'] ?>"
                                                            class="btn-acao btn-editar"
                                                        >
                                                            Editar
                                                        </a>

                                                        <form
                                                            method="POST"
                                                            onsubmit="return confirm('Tem certeza que deseja excluir este produto?');"
                                                        >
                                                            <input
                                                                type="hidden"
                                                                name="id_produto"
                                                                value="<?= (int) $produto['id_produto'] ?>"
                                                            >

                                                            <button type="submit" name="excluir" class="btn-acao btn-excluir">
                                                                Excluir
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>

                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="6">
                                                Nenhum produto cadastrado.
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

</body>
</html>
