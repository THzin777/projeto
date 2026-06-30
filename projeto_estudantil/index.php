<?php

session_start();

define('BASE_URL', '/projeto_estudantil');  
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/admin.php';
require_once __DIR__ . '/classes/Usuario.php';
require_once __DIR__ . '/classes/Noticia.php';

validarSessaoUsuario();

$erro    = '';
$sucesso = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'login') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha e-mail e senha.';
    } else {
        $usuario = new Usuario();
        $dados   = $usuario->login($email, $senha);
        if ($dados) {
            $_SESSION['usuario'] = $dados;
            header('Location: ' . BASE_URL . '/pages/portal.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
        }
    }
}


if (isset($_SESSION['msg_sucesso'])) {
    $sucesso = $_SESSION['msg_sucesso'];
    unset($_SESSION['msg_sucesso']);
}
if (isset($_SESSION['msg_erro'])) {
    $erro = $_SESSION['msg_erro'];
    unset($_SESSION['msg_erro']);
}


$categoria = filter_input(INPUT_GET, 'cat', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
$categorias = ['Acadêmico', 'Eventos', 'Esportes', 'Cultura', 'Tecnologia', 'Geral'];


$noticiaClass = new Noticia();
$noticias     = $noticiaClass->listar($categoria);

$pageTitle = 'Início';
include __DIR__ . '/pages/includes/header.php';
?>

<div class="container">


    <?php if (!isset($_SESSION['usuario'])): ?>
    <section class="hero-login">
        <div class="hero-text">
            <h1 class="hero-title">Seu espaço de <em>informação acadêmica</em></h1>
            <p class="hero-sub">Fique por dentro dos eventos, conquistas e novidades da sua instituição.</p>
        </div>
        <div class="login-card">
            <h2>Entrar no Portal</h2>
            <?php if ($erro): ?>
                <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>
            <?php if ($sucesso): ?>
                <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <input type="hidden" name="acao" value="login">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                </div>
                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Entrar</button>
            </form>
            <p class="login-link">Não tem conta? <a href="<?= BASE_URL ?>/pages/registrar.php">Cadastre-se grátis</a></p>
        </div>
    </section>
    <?php else: ?>
    <section class="welcome-bar">
        <p>👋 Bem-vindo(a) de volta, <strong><?= htmlspecialchars($_SESSION['usuario']['nome']) ?></strong>!</p>
        <a href="<?= BASE_URL ?>/pages/portal.php" class="btn btn-primary-sm">Ir para o Portal →</a>
    </section>
    <?php endif; ?>
   
 
    <section class="news-section">
        <div class="section-header">
            <h2 class="section-title">Últimas Notícias</h2>
            <div class="category-filters">
                <a href="<?= BASE_URL ?>/index.php" class="filter-tag <?= $categoria === '' ? 'active' : '' ?>">Todas</a>
                <?php foreach ($categorias as $cat): ?>
                    <a href="<?= BASE_URL ?>/index.php?cat=<?= urlencode($cat) ?>"
                       class="filter-tag <?= $categoria === $cat ? 'active' : '' ?>">
                        <?= $cat ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

      
        <?php if (empty($noticias)): ?>
            <div class="empty-state">
                <span>📭</span>
                <p>Nenhuma notícia encontrada<?= $categoria ? " na categoria <strong>$categoria</strong>" : '' ?>.</p>
            </div>
        <?php else: ?>
        <div class="news-grid">
            <?php foreach ($noticias as $i => $n): ?>
            <article class="news-card <?= $i === 0 ? 'news-card--featured' : '' ?>">
                <a href="<?= BASE_URL ?>/pages/noticia.php?id=<?= $n['id'] ?>" class="card-img-wrap">
                    <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($n['imagem']) ?>"
                         alt="<?= htmlspecialchars($n['titulo']) ?>"
                         onerror="this.src='<?= BASE_URL ?>/assets/img/default_news.jpg'">
                    <span class="card-category"><?= htmlspecialchars($n['categoria']) ?></span>
                </a>
                <div class="card-body">
                    <h3 class="card-title">
                        <a href="<?= BASE_URL ?>/pages/noticia.php?id=<?= $n['id'] ?>">
                            <?= htmlspecialchars($n['titulo']) ?>
                        </a>
                    </h3>
                    <?php if ($n['subtitulo']): ?>
                        <p class="card-sub"><?= htmlspecialchars($n['subtitulo']) ?></p>
                    <?php endif; ?>
                    <div class="card-meta">
                        <span class="meta-author">✍️ <?= htmlspecialchars($n['autor_nome']) ?></span>
                        <span class="meta-date">🗓 <?= date('d/m/Y', strtotime($n['created_at'])) ?></span>
                    </div>
                    <div class="card-stats">
                        <span title="Curtidas">❤️ <?= $n['total_likes'] ?></span>
                        <span title="Comentários">💬 <?= $n['total_comentarios'] ?></span>
                        <span title="Visualizações">👁 <?= $n['views'] ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

</div>

<?php include __DIR__ . '/pages/includes/footer.php'; ?>
