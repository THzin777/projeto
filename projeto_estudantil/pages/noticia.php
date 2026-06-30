<?php

session_start();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/admin.php';
require_once __DIR__ . '/../classes/Noticia.php';


validarSessaoUsuario();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$noticiaClass = new Noticia();
$n = $noticiaClass->buscarPorId($id);
if (!$n) { header('Location: ' . BASE_URL . '/index.php'); exit; }

$usuarioLogado = $_SESSION['usuario'] ?? null;


$msgComentario = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $usuarioLogado) {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'comentar') {
        $texto = trim($_POST['texto'] ?? '');
        if (!empty($texto)) {
            try {
                $noticiaClass->adicionarComentario($id, $usuarioLogado['id'], $texto);
            } catch (PDOException $e) {
               
                unset($_SESSION['usuario']);
                $_SESSION['msg_erro'] = 'Sua sessão expirou. Faça login novamente para comentar.';
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            header('Location: ' . BASE_URL . '/pages/noticia.php?id=' . $id . '#comentarios');
            exit;
        }
        $msgComentario = 'O comentário não pode estar vazio.';
    }

    if ($acao === 'deletar_comentario') {
        $cidId = filter_input(INPUT_POST, 'comentario_id', FILTER_VALIDATE_INT);
        if ($cidId) {
            $noticiaClass->deletarComentario($cidId, $usuarioLogado['id']);
            header('Location: ' . BASE_URL . '/pages/noticia.php?id=' . $id . '#comentarios');
            exit;
        }
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'like' && $usuarioLogado) {
    header('Content-Type: application/json');
    try {
        $result = $noticiaClass->toggleLike($id, $usuarioLogado['id']);
        echo json_encode($result);
    } catch (PDOException $e) {
        // Sessão referenciava um usuário que não existe mais no banco
        unset($_SESSION['usuario']);
        http_response_code(409);
        echo json_encode([
            'erro' => true,
            'mensagem' => 'Sua sessão expirou. Atualize a página e faça login novamente.'
        ]);
    }
    exit;
}


$comentarios = $noticiaClass->listarComentarios($id);
$jaCurtiu    = $usuarioLogado ? $noticiaClass->jaCurtiu($id, $usuarioLogado['id']) : false;

$pageTitle = htmlspecialchars($n['titulo']);
include __DIR__ . '/includes/header.php';
?>

<div class="container container--article">

   
    <nav class="breadcrumb">
        <a href="<?= BASE_URL ?>/index.php">Início</a>
        <span>›</span>
        <a href="<?= BASE_URL ?>/index.php?cat=<?= urlencode($n['categoria']) ?>"><?= $n['categoria'] ?></a>
        <span>›</span>
        <span><?= mb_strimwidth(htmlspecialchars($n['titulo']), 0, 40, '…') ?></span>
    </nav>

  
    <article class="article">
        <header class="article-header">
            <span class="badge badge--lg"><?= htmlspecialchars($n['categoria']) ?></span>
            <h1 class="article-title"><?= htmlspecialchars($n['titulo']) ?></h1>
            <?php if ($n['subtitulo']): ?>
                <p class="article-subtitle"><?= htmlspecialchars($n['subtitulo']) ?></p>
            <?php endif; ?>
            <div class="article-meta">
                <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($n['autor_foto']) ?>"
                     alt="Foto de <?= htmlspecialchars($n['autor_nome']) ?>"
                     class="meta-avatar"
                     onerror="this.src='<?= BASE_URL ?>/assets/img/default.png'">
                <div>
                    <span class="meta-author"><?= htmlspecialchars($n['autor_nome']) ?></span>
                    <span class="meta-date"><?= date('d \d\e F \d\e Y', strtotime($n['created_at'])) ?></span>
                </div>
                <div class="meta-stats">
                    <span>👁 <?= $n['views'] ?> views</span>
                    <span>💬 <?= $n['total_comentarios'] ?> comentários</span>
                </div>
            </div>
        </header>

        <?php if ($n['imagem'] !== 'default_news.jpg'): ?>
        <figure class="article-cover">
            <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($n['imagem']) ?>"
                 alt="Imagem da notícia"
                 onerror="this.src='<?= BASE_URL ?>/assets/img/default_news.jpg'">
        </figure>
        <?php endif; ?>

        <div class="article-body">
            <?= $n['conteudo'] /* HTML armazenado — em produção use HTMLPurifier */ ?>
        </div>

        <div class="like-section" id="like-section">
            <?php if ($usuarioLogado): ?>
                <button id="btn-like"
                        class="btn-like <?= $jaCurtiu ? 'liked' : '' ?>"
                        data-noticia="<?= $id ?>"
                        data-url="<?= BASE_URL ?>/pages/noticia.php?id=<?= $id ?>">
                    <span class="like-icon"><?= $jaCurtiu ? '❤️' : '🤍' ?></span>
                    <span id="like-count"><?= $n['total_likes'] ?></span>
                    <span class="like-label"><?= $jaCurtiu ? 'Curtido' : 'Curtir' ?></span>
                </button>
            <?php else: ?>
                <div class="like-guest">
                    <span>❤️ <?= $n['total_likes'] ?> curtidas</span>
                    <a href="<?= BASE_URL ?>/index.php">Faça login para curtir</a>
                </div>
            <?php endif; ?>
        </div>
    </article>

   
    <section class="comments-section" id="comentarios">
        <h2 class="section-title">💬 Comentários (<?= count($comentarios) ?>)</h2>

       
        <?php if ($usuarioLogado): ?>
            <?php if ($msgComentario): ?>
                <div class="alert alert-error"><?= htmlspecialchars($msgComentario) ?></div>
            <?php endif; ?>
            <form method="POST" action="" class="comment-form">
                <input type="hidden" name="acao" value="comentar">
                <div class="comment-input-wrap">
                    <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($usuarioLogado['foto_perfil'] ?? 'default.png') ?>"
                         alt="Seu avatar" class="meta-avatar"
                         onerror="this.src='<?= BASE_URL ?>/assets/img/default.png'">
                    <textarea name="texto" rows="3"
                              placeholder="Escreva seu comentário..." required></textarea>
                </div>
                <div class="comment-form__footer">
                    <button type="submit" class="btn btn-primary">Publicar Comentário</button>
                </div>
            </form>
        <?php else: ?>
            <div class="comment-guest">
                <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Faça login para comentar</a>
            </div>
        <?php endif; ?>

     
        <div class="comment-list">
            <?php if (empty($comentarios)): ?>
                <p class="comment-empty">Seja o primeiro a comentar!</p>
            <?php else: ?>
                <?php foreach ($comentarios as $c): ?>
                <div class="comment-item">
                    <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($c['autor_foto']) ?>"
                         alt="<?= htmlspecialchars($c['autor_nome']) ?>"
                         class="meta-avatar"
                         onerror="this.src='<?= BASE_URL ?>/assets/img/default.png'">
                    <div class="comment-body">
                        <div class="comment-meta">
                            <strong><?= htmlspecialchars($c['autor_nome']) ?></strong>
                            <span><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                        </div>
                        <p><?= nl2br(htmlspecialchars($c['texto'])) ?></p>
                        
                      <?php if (
    !empty($usuarioLogado) &&
    isset($usuarioLogado['id']) &&
    isset($c['usuario_id']) &&
    (int)$usuarioLogado['id'] === (int)$c['usuario_id']
): ?>
                        <form method="POST" action="" style="display:inline">
                            <input type="hidden" name="acao" value="deletar_comentario">
                            <input type="hidden" name="comentario_id" value="<?= $c['id'] ?>">
                            <button type="submit" class="btn-link-danger"
                                    onclick="return confirm('Excluir este comentário?')">Excluir</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

</div>

<script>

document.getElementById('btn-like')?.addEventListener('click', async function () {
    const btn = this;
    const noticiaId = btn.dataset.noticia;

    try {
        const fd = new FormData();
        fd.append('acao', 'like');

        const res  = await fetch(btn.dataset.url, { method: 'POST', body: fd });
        const data = await res.json();

        if (data.erro) {
            alert(data.mensagem || 'Não foi possível curtir. Atualize a página e tente novamente.');
            return;
        }

        document.getElementById('like-count').textContent = data.total;

        if (data.acao === 'curtido') {
            btn.querySelector('.like-icon').textContent  = '❤️';
            btn.querySelector('.like-label').textContent = 'Curtido';
            btn.classList.add('liked');
        } else {
            btn.querySelector('.like-icon').textContent  = '🤍';
            btn.querySelector('.like-label').textContent = 'Curtir';
            btn.classList.remove('liked');
        }
    } catch (e) {
        console.error('Erro ao processar like:', e);
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
