<?php

session_start();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/admin.php';
require_once __DIR__ . '/../classes/Noticia.php';


requerAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $n = new Noticia();
    $n->deletar($id);
    $_SESSION['msg_sucesso'] = 'Notícia excluída com sucesso.';
}

header('Location: ' . BASE_URL . '/pages/portal.php');
exit;
