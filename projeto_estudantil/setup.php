<?php
session_start();
define('BASE_URL', '/projeto_estudantil');
require_once __DIR__ . '/config/database.php';

$mensagens = [];
$erro = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db = (new Database())->getConnection();

        $db->exec("CREATE DATABASE IF NOT EXISTS bdcrud CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $db->exec("USE bdcrud");

        $db->exec("CREATE TABLE IF NOT EXISTS usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            senha VARCHAR(255) NOT NULL,
            foto_perfil VARCHAR(255) DEFAULT 'default.png',
            bio TEXT DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");
        $mensagens[] = '✅ Tabela <strong>usuarios</strong> criada.';

        $db->exec("CREATE TABLE IF NOT EXISTS noticias (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(200) NOT NULL,
            subtitulo VARCHAR(300) DEFAULT NULL,
            conteudo LONGTEXT NOT NULL,
            imagem VARCHAR(255) DEFAULT 'default_news.jpg',
            categoria ENUM('Acadêmico','Eventos','Esportes','Cultura','Tecnologia','Geral') DEFAULT 'Geral',
            autor_id INT NOT NULL,
            views INT DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        $mensagens[] = '✅ Tabela <strong>noticias</strong> criada.';

        $db->exec("CREATE TABLE IF NOT EXISTS comentarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            noticia_id INT NOT NULL,
            usuario_id INT NOT NULL,
            texto TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        $mensagens[] = '✅ Tabela <strong>comentarios</strong> criada.';

        $db->exec("CREATE TABLE IF NOT EXISTS likes_noticia (
            id INT AUTO_INCREMENT PRIMARY KEY,
            noticia_id INT NOT NULL,
            usuario_id INT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unico_like (noticia_id, usuario_id),
            FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB");
        $mensagens[] = '✅ Tabela <strong>likes_noticia</strong> criada.';

        $check = $db->query("SELECT COUNT(*) as total FROM usuarios")->fetch();
        if ($check['total'] == 0) {
            $hashAdmin = password_hash('Admin@123', PASSWORD_DEFAULT);
            $hashAluno = password_hash('Aluno@123', PASSWORD_DEFAULT);

            $stmt = $db->prepare("INSERT INTO usuarios (nome, email, senha, bio) VALUES (?, ?, ?, ?)");
            $stmt->execute(['Administrador', 'admin@portal.com', $hashAdmin, 'Administrador do Portal de Notícias Estudantil.']);
            $stmt->execute(['Ana Souza', 'ana@aluno.com', $hashAluno, 'Estudante de Jornalismo, 3º período.']);
            $mensagens[] = '✅ Usuários criados (admin e aluno).';

            $adminId = 1;
            $alunoId = 2;

            $stmtN = $db->prepare("INSERT INTO noticias (titulo, subtitulo, conteudo, categoria, autor_id) VALUES (?, ?, ?, ?, ?)");

            $stmtN->execute([
                'Semana Acadêmica 2025 abre inscrições para minicursos gratuitos',
                'Evento ocorre entre os dias 14 e 18 de julho com mais de 30 atividades',
                '<p>A coordenação acadêmica da instituição abriu nesta segunda-feira as inscrições para a <strong>Semana Acadêmica 2025</strong>. O evento contará com mais de 30 minicursos gratuitos voltados a estudantes de todos os cursos.</p><p>As inscrições podem ser feitas pelo portal do aluno até o dia 10 de julho. As vagas são limitadas e a distribuição ocorre por ordem de inscrição.</p>',
                'Acadêmico', $adminId
            ]);
            $stmtN->execute([
                'Time de robótica conquista 1º lugar em competição nacional',
                'Equipe venceu nas categorias autônomo e seguidor de linha',
                '<p>O time de robótica da instituição voltou consagrado da <strong>Olimpíada Nacional de Robótica</strong>. A equipe, formada por 6 alunos do curso de Engenharia da Computação, conquistou o 1º lugar nas categorias autônomo e seguidor de linha.</p>',
                'Tecnologia', $alunoId
            ]);
            $stmtN->execute([
                'Biblioteca amplia acervo digital com mais de 5.000 títulos novos',
                'Acesso gratuito disponível para todos os alunos matriculados',
                '<p>A biblioteca da instituição anunciou a expansão do seu acervo digital. Foram adicionados mais de <strong>5.000 novos títulos</strong> em formato e-book, disponíveis gratuitamente para todos os alunos com matrícula ativa.</p>',
                'Acadêmico', $adminId
            ]);
            $stmtN->execute([
                'Festival Cultural reúne mais de 500 alunos no pátio central',
                'Apresentações de dança, música e exposições de artes plásticas marcaram o evento',
                '<p>O <strong>Festival Cultural de Inverno</strong> realizado na última sexta-feira reuniu mais de 500 alunos, professores e familiares no pátio central da instituição.</p>',
                'Cultura', $alunoId
            ]);
            $stmtN->execute([
                'Processo Seletivo de Estágio: empresa de tecnologia visita o campus',
                'Vagas abertas para alunos de TI, Sistemas e Engenharia',
                '<p>Uma das maiores empresas de tecnologia do estado visitará o campus na próxima quinta-feira para realizar um <strong>processo seletivo de estágio</strong> diretamente com os alunos. As vagas são para as áreas de desenvolvimento web, análise de dados e suporte técnico.</p>',
                'Acadêmico', $adminId
            ]);
            $mensagens[] = '✅ Notícias de exemplo inseridas.';

            $stmtC = $db->prepare("INSERT INTO comentarios (noticia_id, usuario_id, texto) VALUES (?, ?, ?)");
            $stmtC->execute([1, $alunoId, 'Adorei a iniciativa! Já me inscrevi no minicurso de Python.']);
            $stmtC->execute([1, $adminId, 'Ótima notícia, os cursos do ano passado foram excelentes.']);
            $stmtC->execute([2, $alunoId, 'Parabéns ao time! Orgulho da instituição!']);
            $mensagens[] = '✅ Comentários de exemplo inseridos.';

            $stmtL = $db->prepare("INSERT INTO likes_noticia (noticia_id, usuario_id) VALUES (?, ?)");
            foreach ([[1,$adminId],[1,$alunoId],[2,$adminId],[3,$alunoId],[4,$adminId],[5,$adminId],[5,$alunoId]] as $l) {
                $stmtL->execute($l);
            }
            $mensagens[] = '✅ Likes de exemplo inseridos.';
        } else {
            $mensagens[] = '⚠️ Usuários já existem — dados de exemplo não foram reinseridos.';
        }

        $mensagens[] = '<strong>🎉 Setup concluído com sucesso!</strong>';

    } catch (Exception $e) {
        $erro = true;
        $mensagens[] = '❌ Erro: ' . htmlspecialchars($e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Setup — Portal Estudantil</title>
<style>
  body { font-family: sans-serif; background: #f1f5f9; display: flex; justify-content: center; padding: 3rem 1rem; }
  .box { background: #fff; border-radius: 10px; padding: 2rem; max-width: 560px; width: 100%; box-shadow: 0 4px 20px rgba(0,0,0,.1); }
  h1 { color: #1a56db; margin-bottom: .5rem; }
  p.sub { color: #64748b; margin-bottom: 1.5rem; font-size: .9rem; }
  .btn { background: #1a56db; color: #fff; border: none; padding: .75rem 2rem; border-radius: 8px; font-size: 1rem; cursor: pointer; width: 100%; font-weight: 600; }
  .btn:hover { background: #1341aa; }
  .msg { margin-top: 1.5rem; }
  .msg li { padding: .4rem 0; border-bottom: 1px solid #f0f0f0; font-size: .9rem; }
  .credentials { background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; padding: 1rem; margin-top: 1.5rem; }
  .credentials h3 { color: #16a34a; margin-bottom: .5rem; }
  .credentials table { width: 100%; font-size: .88rem; border-collapse: collapse; }
  .credentials td { padding: .3rem .5rem; }
  .credentials td:first-child { font-weight: 600; color: #374151; width: 100px; }
  .link { display: inline-block; margin-top: 1.25rem; background: #16a34a; color: #fff; padding: .65rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; }
  .warning { background: #fef9c3; border: 1px solid #fde047; border-radius: 8px; padding: .75rem 1rem; font-size: .82rem; color: #713f12; margin-top: 1rem; }
</style>
</head>
<body>
<div class="box">
  <h1>🛠️ Setup do Portal Estudantil</h1>
  <p class="sub">Este script cria o banco de dados, as tabelas e os usuários iniciais automaticamente.</p>

  <?php if (empty($mensagens)): ?>
  <form method="POST">
    <button type="submit" class="btn">▶ Executar Setup</button>
  </form>
  <?php else: ?>
    <ul class="msg">
      <?php foreach ($mensagens as $m): ?>
        <li><?= $m ?></li>
      <?php endforeach; ?>
    </ul>

    <?php if (!$erro): ?>
    <div class="credentials">
      <h3>🔑 Credenciais de Acesso</h3>
      <table>
        <tr><td>👑 Admin</td><td><strong>admin@portal.com</strong> / <strong>Admin@123</strong></td></tr>
        <tr><td>👤 Aluno</td><td><strong>ana@aluno.com</strong> / <strong>Aluno@123</strong></td></tr>
      </table>
    </div>
    <a href="/projeto_estudantil/index.php" class="link">Ir para o Portal →</a>
    <div class="warning">
      ⚠️ <strong>Apague este arquivo após o setup!</strong> Deixar o <code>setup.php</code> acessível é um risco de segurança.
    </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
