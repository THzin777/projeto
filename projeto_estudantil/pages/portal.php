<?php

session_start();

require_once __DIR__ . '/../config/admin.php';
validarSessaoUsuario();
$isAdmin = ehAdmin();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/admin.php';
require_once __DIR__ . '/../classes/Usuario.php';
require_once __DIR__ . '/../classes/Noticia.php';


if (!isset($_SESSION['usuario'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$usuarioLogado = $_SESSION['usuario'];
$isAdmin       = ehAdmin();
$msg = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'nova_noticia') {
    if (!$isAdmin) {
        $msg = ['tipo' => 'error', 'texto' => 'Acesso negado. Apenas o administrador pode publicar notícias.'];
    } else {
        $titulo     = trim(filter_input(INPUT_POST, 'titulo',    FILTER_SANITIZE_SPECIAL_CHARS));
        $subtitulo  = trim(filter_input(INPUT_POST, 'subtitulo', FILTER_SANITIZE_SPECIAL_CHARS));
        $conteudo   = trim($_POST['conteudo'] ?? '');
        $categoria  = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
        $imagem     = 'default_news.jpg';

        if (!empty($_FILES['imagem']['name'])) {
            $ext      = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed)) {
                $novoNome = uniqid('img_') . '.' . $ext;
                $destino  = __DIR__ . '/../assets/img/' . $novoNome;
                if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                    $imagem = $novoNome;
                }
            }
        }

        if (!empty($titulo) && !empty($conteudo)) {
            $n = new Noticia();
            $n->criar($titulo, $subtitulo, $conteudo, $categoria, $usuarioLogado['id'], $imagem);
            $msg = ['tipo' => 'success', 'texto' => 'Notícia publicada com sucesso!'];
        } else {
            $msg = ['tipo' => 'error', 'texto' => 'Título e conteúdo são obrigatórios.'];
        }
    }
}


$noticiaClass = new Noticia();
$noticias     = $noticiaClass->listar();

$usuarioClass = new Usuario();
$usuarios     = $usuarioClass->listar();

$categorias = ['Acadêmico', 'Eventos', 'Esportes', 'Cultura', 'Tecnologia', 'Geral'];

$pageTitle = 'Portal';
include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="portal-header">
        <h1>Portal de Gerenciamento</h1>
        <p>Bem-vindo(a), <strong><?= htmlspecialchars($usuarioLogado['nome']) ?></strong>
        <?php if (ehAdmin()): ?>
            <span class="badge-admin">👑 Administrador</span>
        <?php endif; ?>
        </p>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg['tipo'] ?>"><?= htmlspecialchars($msg['texto']) ?></div>
    <?php endif; ?>


    <div class="tabs">
        <button class="tab-btn active" data-tab="noticias">📰 Notícias</button>
        <?php if ($isAdmin): ?>
            <button class="tab-btn" data-tab="nova">✏️ Nova Notícia</button>
            <button class="tab-btn" data-tab="usuarios">👥 Usuários</button>
        <?php endif; ?>
    </div>

  
    <div class="tab-content active" id="tab-noticias">
        <h2 class="section-title">Todas as Notícias</h2>
        <?php if (empty($noticias)): ?>
            <div class="empty-state"><span>📭</span><p>Nenhuma notícia cadastrada ainda.</p></div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Categoria</th>
                        <th>Autor</th>
                        <th>❤️</th>
                        <th>💬</th>
                        <th>👁</th>
                        <th>Data</th>
                        <?php if ($isAdmin): ?><th>Ações</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($noticias as $n): ?>
                    <tr>
                        <td><?= $n['id'] ?></td>
                        <td><a href="<?= BASE_URL ?>/pages/noticia.php?id=<?= $n['id'] ?>"><?= htmlspecialchars(mb_strimwidth($n['titulo'], 0, 50, '…')) ?></a></td>
                        <td><span class="badge"><?= $n['categoria'] ?></span></td>
                        <td><?= htmlspecialchars($n['autor_nome']) ?></td>
                        <td><?= $n['total_likes'] ?></td>
                        <td><?= $n['total_comentarios'] ?></td>
                        <td><?= $n['views'] ?></td>
                        <td><?= date('d/m/Y', strtotime($n['created_at'])) ?></td>
                        <?php if ($isAdmin): ?>
                        <td class="td-actions">
                            <a href="<?= BASE_URL ?>/pages/editar.php?id=<?= $n['id'] ?>" class="btn-icon" title="Editar">✏️</a>
                            <a href="<?= BASE_URL ?>/pages/deletar.php?id=<?= $n['id'] ?>"
                               class="btn-icon btn-icon--danger"
                               title="Excluir"
                               onclick="return confirm('Excluir esta notícia?')">🗑️</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

   
    <?php if ($isAdmin): ?>
    <div class="tab-content" id="tab-nova">
        <h2 class="section-title">Publicar Nova Notícia</h2>
        <div class="form-card">
            <form method="POST" action="" enctype="multipart/form-data">
                <input type="hidden" name="acao" value="nova_noticia">
                <div class="form-group">
                    <label for="titulo">Título *</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Título da notícia" required>
                </div>
                <div class="form-group">
                    <label for="subtitulo">Subtítulo</label>
                    <input type="text" id="subtitulo" name="subtitulo" placeholder="Subtítulo opcional">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="categoria">Categoria *</label>
                        <select id="categoria" name="categoria">
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= $c ?>"><?= $c ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="imagem">Imagem de capa</label>
                        <input type="file" id="imagem" name="imagem" accept="image/*">
                    </div>
                </div>
                <div class="form-group">
                    <label for="conteudo">Conteúdo *</label>
                    <textarea id="conteudo" name="conteudo" rows="10"
                              placeholder="Escreva o conteúdo da notícia aqui..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">📤 Publicar Notícia</button>
            </form>
        </div>
    </div>


    <div class="tab-content" id="tab-usuarios">
        <h2 class="section-title">Usuários Cadastrados</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Cadastrado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td class="td-actions">
                            <?php if ($u['id'] === $usuarioLogado['id']): ?>
                                <a href="<?= BASE_URL ?>/pages/editar_perfil.php" class="btn-icon" title="Editar meu perfil">✏️</a>
                            <?php endif; ?>
                            <a href="<?= BASE_URL ?>/pages/deletar_usuario.php?id=<?= $u['id'] ?>"
                               class="btn-icon btn-icon--danger"
                               title="Excluir usuário"
                               onclick="return confirm('Excluir o usuário <?= htmlspecialchars(addslashes($u['nome'])) ?>?')">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
