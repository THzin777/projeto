<?php

define('ADMIN_EMAIL', 'admin@portal.com');


function validarSessaoUsuario(): void {
    static $verificado = false;
    if ($verificado) {
        return; 
    }
    $verificado = true;

    if (!isset($_SESSION['usuario']['id'])) {
        return;
    }

    require_once __DIR__ . '/database.php';
    require_once __DIR__ . '/../classes/Usuario.php';

    $usuarioClass = new Usuario();
    $atual = $usuarioClass->buscarPorId((int) $_SESSION['usuario']['id']);

    if (!$atual) {
        
        unset($_SESSION['usuario']);
    }
}


function requerAdmin(): void {

    validarSessaoUsuario();

    if (!isset($_SESSION['usuario'])) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }

    if (
        !isset($_SESSION['usuario']['email']) ||
        strtolower(trim($_SESSION['usuario']['email'])) !== strtolower(trim(ADMIN_EMAIL))
    ) {
        $_SESSION['msg_erro'] = 'Acesso negado. Apenas o administrador pode realizar esta ação.';
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function ehAdmin(): bool {

    return isset($_SESSION['usuario']['email']) &&
           strtolower(trim($_SESSION['usuario']['email'])) === strtolower(trim(ADMIN_EMAIL));
}