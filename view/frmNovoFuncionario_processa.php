<?php
    session_start();

    require_once("../model/clsCadastro.php");

    if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'administrador') {
        header("Location: initialPage.php");
        exit;
    }

    if (isset($_POST['btnEnviar'])) {
        $cadastro = new clsCadastro();
        $cadastro->setNome(trim($_POST['txtNome']));
        $cadastro->setSenha(bin2hex(random_bytes(16)));
        $cadastro->setCidade($_POST['txtCidade']);
        $cadastro->setEndereco($_POST['txtEndereco']);
        $cadastro->setEmail($_POST['txtEmail']);
        $cadastro->setTelefone($_POST['txtTelefone']);
        $cadastro->setFoto($_FILES['txtFoto']);
        $cadastro->setTipo('funcionario');
        if ($cadastro->salvar()) {
            $_SESSION['mensagemCadastro'] = "Funcionário cadastrado!";
        } else {
            $_SESSION['mensagemCadastro'] = "Erro ao cadastrar!";
        }
        header("Location: frmNovoFuncionario.php");
        exit;
    }
    header("Location: frmNovoFuncionario.php");
    exit;
?>
