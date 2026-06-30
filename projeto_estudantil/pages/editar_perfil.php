<?php

session_start();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/admin.php';
require_once __DIR__ . '/../classes/Usuario.php';

validarSessaoUsuario();

if (!isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$usuarioLogado = $_SESSION['usuario'];
$usuarioClass  = new Usuario();

$erro    = '';
$sucesso = '';
$tab     = $_GET['tab'] ?? 'perfil'; // perfil | senha | excluir


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'perfil') {
        $nome  = trim(filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS));
        $bio   = trim(filter_input(INPUT_POST, 'bio',  FILTER_SANITIZE_SPECIAL_CHARS));
        $foto  = $usuarioLogado['foto_perfil'] ?? 'default.png';

        if (!empty($_FILES['foto_perfil']['name'])) {
            $ext     = strtolower(pathinfo($_FILES['foto_perfil']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed)) {
                $novoNome = 'avatar_' . $usuarioLogado['id'] . '_' . time() . '.' . $ext;
                $destino  = __DIR__ . '/../assets/img/' . $novoNome;
                if (move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $destino)) {
                    $foto = $novoNome;
                }
            } else {
                $erro = 'Formato de imagem inválido.';
            }
        }

        if (empty($erro)) {
            if (empty($nome)) {
                $erro = 'O nome não pode estar vazio.';
            } else {
                $ok = $usuarioClass->atualizarPerfil($usuarioLogado['id'], $nome, $bio, $foto);
                if ($ok) {
                    $_SESSION['usuario']['nome']        = $nome;
                    $_SESSION['usuario']['bio']         = $bio;
                    $_SESSION['usuario']['foto_perfil'] = $foto;
                    $usuarioLogado = $_SESSION['usuario'];
                    $sucesso = 'Perfil atualizado com sucesso!';
                } else {
                    $erro = 'Erro ao atualizar. Tente novamente.';
                }
            }
        }
        $tab = 'perfil';
    }

    if ($acao === 'senha') {
        $senhaAtual = $_POST['senha_atual']  ?? '';
        $novaSenha  = $_POST['nova_senha']   ?? '';
        $confirma   = $_POST['confirma']     ?? '';

        if (empty($senhaAtual) || empty($novaSenha)) {
            $erro = 'Preencha todos os campos de senha.';
        } elseif (strlen($novaSenha) < 6) {
            $erro = 'A nova senha deve ter pelo menos 6 caracteres.';
        } elseif ($novaSenha !== $confirma) {
            $erro = 'As senhas não coincidem.';
        } else {
            $resultado = $usuarioClass->atualizarSenha($usuarioLogado['id'], $senhaAtual, $novaSenha);
            if ($resultado === true) {
                $sucesso = 'Senha alterada com sucesso!';
            } else {
                $erro = is_string($resultado) ? $resultado : 'Erro ao alterar senha.';
            }
        }
        $tab = 'senha';
    }
}

$pageTitle = 'Meu Perfil';
include __DIR__ . '/includes/header.php';
?>

<div class="container container--narrow">
    <div class="profile-page">

        <div class="profile-header">
            <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($usuarioLogado['foto_perfil'] ?? 'default.png') ?>"
                 alt="Foto de perfil"
                 class="profile-avatar"
                 onerror="this.src='<?= BASE_URL ?>/assets/img/default.png'">
            <div>
                <h1><?= htmlspecialchars($usuarioLogado['nome']) ?></h1>
                <p class="profile-email"><?= htmlspecialchars($usuarioLogado['email']) ?></p>
                <?php if (!empty($usuarioLogado['bio'])): ?>
                    <p class="profile-bio"><?= htmlspecialchars($usuarioLogado['bio']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <div class="tabs">
            <a href="?tab=perfil" class="tab-btn <?= $tab === 'perfil' ? 'active' : '' ?>">👤 Dados do Perfil</a>
            <a href="?tab=senha"  class="tab-btn <?= $tab === 'senha'  ? 'active' : '' ?>">🔒 Alterar Senha</a>
            <a href="?tab=excluir" class="tab-btn <?= $tab === 'excluir' ? 'active' : '' ?>" style="color:#e74c3c;">⚠️ Excluir Conta</a>
        </div>

        <?php if ($tab === 'perfil'): ?>
        <div class="form-card">
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="perfil">

                <div class="form-group">
                    <label for="foto_perfil">Foto de perfil</label>
                    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*">
                    <small>Formatos aceitos: JPG, PNG, WEBP. A imagem atual será substituída.</small>
                </div>
                <div class="form-group">
                    <label for="nome">Nome completo *</label>
                    <input type="text" id="nome" name="nome"
                           value="<?= htmlspecialchars($usuarioLogado['nome']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="bio">Bio / Apresentação</label>
                    <textarea id="bio" name="bio" rows="4"
                              placeholder="Conte um pouco sobre você..."><?= htmlspecialchars($usuarioLogado['bio'] ?? '') ?></textarea>
                </div>
                <div class="alert alert-info">
                    📧 <strong>E-mail:</strong> <?= htmlspecialchars($usuarioLogado['email']) ?>
                    <small>(O e-mail não pode ser alterado)</small>
                </div>
                <button type="submit" class="btn btn-primary">💾 Salvar Perfil</button>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($tab === 'senha'): ?>
        <div class="form-card">
            <form method="POST" action="">
                <input type="hidden" name="acao" value="senha">
                <div class="form-group">
                    <label for="senha_atual">Senha atual *</label>
                    <input type="password" id="senha_atual" name="senha_atual" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label for="nova_senha">Nova senha * <small>(mín. 6 caracteres)</small></label>
                    <input type="password" id="nova_senha" name="nova_senha" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label for="confirma">Confirmar nova senha *</label>
                    <input type="password" id="confirma" name="confirma" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary">🔒 Alterar Senha</button>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($tab === 'excluir'): ?>
        <div class="form-card" style="border: 2px solid #e74c3c;">
            <h3 style="color:#e74c3c;">⚠️ Excluir minha conta</h3>
            <p>Esta ação é <strong>permanente e irreversível</strong>. Todos os seus dados serão removidos.</p>
            <a href="<?= BASE_URL ?>/pages/deletar_usuario.php?id=<?= $usuarioLogado['id'] ?>"
               class="btn"
               style="background:#e74c3c; color:#fff; margin-top:1rem; display:inline-block;"
               onclick="return confirm('Tem certeza? Esta ação não pode ser desfeita.')">
               🗑️ Excluir minha conta permanentemente
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
