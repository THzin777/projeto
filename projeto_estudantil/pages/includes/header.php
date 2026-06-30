<?php

if (session_status() === PHP_SESSION_NONE) session_start();

$paginaAtual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Estudantil <?= isset($pageTitle) ? "· $pageTitle" : '' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= BASE_URL ?>/index.php" class="site-logo">
            <span class="logo-icon">📰</span>
            <div>
                <span class="logo-title">Portal Estudantil</span>
                <span class="logo-sub">Notícias da Comunidade Acadêmica</span>
            </div>
        </a>

        <nav class="site-nav">
            <a href="<?= BASE_URL ?>/index.php" class="<?= $paginaAtual === 'index.php' ? 'active' : '' ?>">Início</a>

            <?php if (isset($_SESSION['usuario'])): ?>
                <a href="<?= BASE_URL ?>/pages/portal.php" class="<?= $paginaAtual === 'portal.php' ? 'active' : '' ?>">Portal</a>
                <a href="<?= BASE_URL ?>/pages/editar_perfil.php" class="<?= $paginaAtual === 'editar_perfil.php' ? 'active' : '' ?>">Meu Perfil</a>
                <span class="nav-user">Olá, <?= htmlspecialchars(explode(' ', $_SESSION['usuario']['nome'])[0]) ?></span>
                <a href="<?= BASE_URL ?>/pages/logout.php" class="btn btn-outline-sm">Sair</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/pages/registrar.php" class="<?= $paginaAtual === 'registrar.php' ? 'active' : '' ?>">Cadastrar</a>
                <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary-sm">Entrar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="site-main">
