<?php
session_start();

define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/admin.php';
require_once __DIR__ . '/../classes/Noticia.php';


$isAdmin = ehAdmin();

requerAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) { header('Location: ' . BASE_URL . '/pages/portal.php'); exit; }

$noticiaClass = new Noticia();
$n            = $noticiaClass->buscarPorId($id);
if (!$n) { header('Location: ' . BASE_URL . '/pages/portal.php'); exit; }

$erro    = '';
$sucesso = '';
$categorias = ['Acadêmico', 'Eventos', 'Esportes', 'Cultura', 'Tecnologia', 'Geral'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim(filter_input(INPUT_POST, 'titulo',    FILTER_SANITIZE_SPECIAL_CHARS));
    $subtitulo = trim(filter_input(INPUT_POST, 'subtitulo', FILTER_SANITIZE_SPECIAL_CHARS));
    $conteudo  = trim($_POST['conteudo'] ?? '');
    $categoria = filter_input(INPUT_POST, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
    $imagem    = $n['imagem']; 

    
    if (!empty($_FILES['imagem']['name'])) {
        $ext     = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $novoNome = uniqid('img_') . '.' . $ext;
            $destino  = __DIR__ . '/../assets/img/' . $novoNome;
            if (move_uploaded_file($_FILES['imagem']['tmp_name'], $destino)) {
                $imagem = $novoNome;
            }
        } else {
            $erro = 'Formato de imagem inválido. Use JPG, PNG ou WEBP.';
        }
    }

    if (empty($erro)) {
        if (empty($titulo) || empty($conteudo)) {
            $erro = 'Título e conteúdo são obrigatórios.';
        } else {
            $noticiaClass->atualizar($id, $titulo, $subtitulo, $conteudo, $categoria, $imagem);
            $sucesso = 'Notícia atualizada com sucesso!';
            $n = $noticiaClass->buscarPorId($id);
        }
    }
}

$pageTitle = 'Editar Notícia';
include __DIR__ . '/includes/header.php';
?>

<div class="container container--narrow">
    <div class="form-card">
        <div class="form-card__header">
            <h1>✏️ Editar Notícia</h1>
            <a href="<?= BASE_URL ?>/pages/portal.php" class="btn-back">← Voltar ao Portal</a>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div class="form-group">
                <label for="titulo">Título *</label>
                <input type="text" id="titulo" name="titulo"
                       value="<?= htmlspecialchars($n['titulo']) ?>" required>
            </div>
            <div class="form-group">
                <label for="subtitulo">Subtítulo</label>
                <input type="text" id="subtitulo" name="subtitulo"
                       value="<?= htmlspecialchars($n['subtitulo'] ?? '') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="categoria">Categoria</label>
                    <select id="categoria" name="categoria">
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c ?>" <?= $n['categoria'] === $c ? 'selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="imagem">Nova imagem (opcional)</label>
                    <input type="file" id="imagem" name="imagem" accept="image/*">
                    <?php if ($n['imagem'] !== 'default_news.jpg'): ?>
                        <small>Atual: <?= htmlspecialchars($n['imagem']) ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label for="conteudo">Conteúdo *</label>
                <textarea id="conteudo" name="conteudo" rows="12" required><?= htmlspecialchars($n['conteudo']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Salvar Alterações</button>
                <a href="<?= BASE_URL ?>/pages/noticia.php?id=<?= $id ?>" class="btn btn-outline">👁 Visualizar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
