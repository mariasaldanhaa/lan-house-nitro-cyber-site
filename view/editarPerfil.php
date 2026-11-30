<?php
    session_start();
    require_once("../model/clsUsuario.php");

    if (!isset($_SESSION['id'])) {
        header("Location: loginPage.php");
        exit;
    }

    $usuario = new clsUsuario();

    // se veio um ID pela URL, é uma tentativa de editar outro cadastro
    if (isset($_GET['id'])) {
        // somente administrador pode editar outro cadastro
        if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
            header("Location: profilePage.php");
            exit;
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header("Location: frmListaFuncionario.php");
            exit;
        }

        $cadastro = $usuario->buscarPorId($id);

        // administrador só pode editar funcionários por esse caminho
        if (!$cadastro || 
            !in_array($cadastro['tipo'], ['usuario', 'funcionario'], true)
        ) {
            header("Location: frmListaFuncionario.php");
            exit;
        }

    } else {
        // sem ID na URL, carrega o próprio perfil
        $cadastro = $usuario->buscarPorId($_SESSION['id']);

        if (!$cadastro) {
            header("Location: initialPage.php");
            exit;
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="../css/profilePage.css"/>
    <link rel="icon" type="image/x-icon" href="../images/favicon.svg"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
</head>
<body>
    <h1>Editar perfil</h1>

    <form
        class="form-editar-perfil"
        action="editarPerfil_processa.php" 
        method="POST" 
        enctype="multipart/form-data"
    >
        <input
            type="hidden"
            name="id"
            value="<?= (int) $cadastro['id_cadastro'] ?>"
        >

        <!-- NOME -->
        <label for="txtNome">Nome:</label>
        <input
            type="text"
            id="txtNome"
            name="txtNome"
            placeholder="Ex.: Maria Eduarda Saldanha Alves"
            value="<?= htmlspecialchars($cadastro['nome_cadastro'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <!-- EMAIL -->
        <label for="txtEmail">E-mail:</label>
        <input
            type="email"
            id="txtEmail"
            name="txtEmail"
            placeholder="Ex.: maria@email.com"
            value="<?= htmlspecialchars($cadastro['email_cadastro'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <!-- CIDADE -->
        <label for="txtCidade">Cidade:</label>
        <input
            type="text"
            id="txtCidade"
            name="txtCidade"
            placeholder="Ex.: Bambuí"
            value="<?= htmlspecialchars($cadastro['cidade_cadastro'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <!-- ENDERECO -->
        <label for="txtEndereco">Endereço:</label>
        <input
            type="text"
            id="txtEndereco"
            name="txtEndereco"
            placeholder="Rua, número e bairro"
            value="<?= htmlspecialchars($cadastro['endereco_cadastro'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <!-- TELEFONE -->
        <label for="txtTelefone">Telefone:</label>
        <input
            type="text"
            id="txtTelefone"
            name="txtTelefone"
            placeholder="(00) 00000-0000"
            value="<?= htmlspecialchars($cadastro['telefone_cadastro'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <!-- NOVA SENHA -->
        <label for="txtSenha">Nova senha (opcional):</label>
        <input
            type="password"
            id="txtSenha"
            name="txtSenha"
            minlength="6"
            placeholder="Deixe em branco para manter a senha atual"
        >

        <label for="txtConfirmarSenha">Confirmar nova senha:</label>
        <input
            type="password"
            id="txtConfirmarSenha"
            name="txtConfirmarSenha"
            minlength="6"
            placeholder="Digite novamente a nova senha"
        >

        <!-- FOTO -->
        <p>Foto atual:</p>
        <img
            class="foto-atual"
            src="img/<?= htmlspecialchars($cadastro['foto_cadastro'], ENT_QUOTES, 'UTF-8') ?>"
            alt="Foto atual do perfil"
        >

        <label for="txtFoto">Escolher nova foto (opcional):</label>
        <input 
            type="file" 
            id="txtCaminhoImagem" 
            name="txtFoto" 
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