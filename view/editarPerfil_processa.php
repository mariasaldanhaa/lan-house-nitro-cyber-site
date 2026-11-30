<?php
    session_start();
    require_once("../model/clsCadastro.php");

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: profilePage.php");
        exit;
    }

    $cadastro = new clsCadastro();

    $cadastro->setId($_POST['id']);
    $cadastro->setNome($_POST['txtNome']);
    $cadastro->setCidade($_POST['txtCidade']);
    $cadastro->setEndereco($_POST['txtEndereco']);
    $cadastro->setEmail($_POST['txtEmail']);
    $cadastro->setTelefone($_POST['txtTelefone']);
    $cadastro->setFoto($_FILES['txtFoto'] ?? null);
    $cadastro->salvar(false);

    // atualiza o nome da sessão se a pessoa editou o próprio perfil
    if ((int) $_POST['id'] === (int) $_SESSION['id']) {
        $_SESSION['nome'] = $_POST['txtNome'];
    }

    header("Location: profilePage.php");
    exit;
?>