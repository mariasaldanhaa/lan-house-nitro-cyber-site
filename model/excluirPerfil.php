<?php
session_start();
require_once("clsUsuario.php");
require_once("clsCadastro.php");

if (!isset($_SESSION['id'], $_SESSION['tipo'])) {
    header("Location: ../view/loginPage.php");
    exit;
}

// o formulário deve enviar o ID por POST
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: ../view/profilePage.php");
    exit;
}

// busca o cadastro que será excluído
$usuario = new clsUsuario();
$cadastro = $usuario->buscarPorId($id);

if (!$cadastro) {
    header("Location: ../view/profilePage.php");
    exit;
}

// permite excluir a própria conta
$excluindoPropriaConta = ((int) $id === (int) $_SESSION['id']);

// para excluir outra pessoa, precisa ser administrador
// administradores não podem excluir outro administrador por este processo.
if (!$excluindoPropriaConta) {
    if (
        $_SESSION['tipo'] !== 'administrador' ||
        !in_array($cadastro['tipo'], ['usuario', 'funcionario'], true)
    ) {
        header("Location: ../view/profilePage.php");
        exit;
    }
}

// prepara e executa a exclusão
$excluir = new clsCadastro();
$excluir->setId($id);
$excluir->setNome($cadastro['nome_cadastro']);

if (!$excluir->exclui()) {
    exit("Não foi possível excluir o cadastro.");
}

// se excluiu a própria conta, encerra a sessão
if ($excluindoPropriaConta) {
    session_unset();
    session_destroy();

    header("Location: ../view/loginPage.php");
    exit;
}

// se administrador excluiu outra pessoa, volta para a lista
header("Location: ../view/frmListaCadastro.php");
exit;