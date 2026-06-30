<?php

session_start();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/admin.php';
require_once __DIR__ . '/../classes/Usuario.php';

validarSessaoUsuario();

// Precisa estar logado
if (!isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$id            = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$idLogado      = (int) $_SESSION['usuario']['id']; // força int
$ehAdmin       = ehAdmin();

// Só permite excluir se for admin OU se for o próprio usuário
if (!$id || (!$ehAdmin && $id !== $idLogado)) {
    header('Location: ' . BASE_URL . '/pages/portal.php');
    exit;
}

$u = new Usuario();
$u->deletar($id);

// Se excluiu a própria conta, encerra a sessão
if ($id === $idLogado) {
    session_destroy();
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

// Admin excluindo outro usuário volta para o portal
header('Location: ' . BASE_URL . '/pages/portal.php');
exit;
