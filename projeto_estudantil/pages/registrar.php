<?php

session_start();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Usuario.php';


if (isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/pages/portal.php');
    exit;
}

$erro    = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome   = trim(filter_input(INPUT_POST, 'nome',  FILTER_SANITIZE_SPECIAL_CHARS));
    $email  = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha  = $_POST['senha']        ?? '';
    $confirma = $_POST['confirma']   ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Todos os campos são obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } else {
        $usuario    = new Usuario();
        $resultado  = $usuario->registrar($nome, $email, $senha);

        if ($resultado === true) {
            $_SESSION['msg_sucesso'] = 'Cadastro realizado! Faça login para continuar.';
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        } else {
            $erro = is_string($resultado) ? $resultado : 'Erro ao cadastrar. Tente novamente.';
        }
    }
}

$pageTitle = 'Cadastro';
include __DIR__ . '/includes/header.php';
?>

<div class="container container--narrow">
    <div class="form-card">
        <div class="form-card__header">
            <h1>Criar Conta</h1>
            <p>Junte-se à comunidade do Portal Estudantil</p>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="" novalidate>
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome"
                       value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>"
                       placeholder="Seu nome" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="seu@email.com" required>
            </div>
            <div class="form-group">
                <label for="senha">Senha <small>(mín. 6 caracteres)</small></label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
            </div>
            <div class="form-group">
                <label for="confirma">Confirmar senha</label>
                <input type="password" id="confirma" name="confirma" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Criar Conta</button>
        </form>

        <p class="form-card__footer">Já tem conta? <a href="<?= BASE_URL ?>/index.php">Fazer login</a></p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
