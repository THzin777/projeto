<?php

require_once __DIR__ . '/../config/database.php';

class Noticia {
    private PDO $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }


    public function listar(string $categoria = ''): array {
        $sql = "SELECT
                    n.id,
                    n.titulo,
                    n.subtitulo,
                    n.imagem,
                    n.categoria,
                    n.views,
                    n.created_at,
                    u.nome        AS autor_nome,
                    u.foto_perfil AS autor_foto,
                    COUNT(DISTINCT l.id) AS total_likes,
                    COUNT(DISTINCT c.id) AS total_comentarios
                FROM noticias n
                JOIN  usuarios     u ON u.id = n.autor_id
                LEFT JOIN likes_noticia l ON l.noticia_id = n.id
                LEFT JOIN comentarios   c ON c.noticia_id = n.id";

        $params = [];
        if ($categoria !== '') {
            $sql    .= " WHERE n.categoria = ?";
            $params[] = $categoria;
        }

        $sql .= " GROUP BY n.id ORDER BY n.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function buscarPorId(int $id): array|false {
      
        $this->db->prepare("UPDATE noticias SET views = views + 1 WHERE id = ?")->execute([$id]);

        $stmt = $this->db->prepare(
            "SELECT
                n.*,
                u.nome        AS autor_nome,
                u.foto_perfil AS autor_foto,
                u.bio         AS autor_bio,
                COUNT(DISTINCT l.id) AS total_likes,
                COUNT(DISTINCT c.id) AS total_comentarios
             FROM noticias n
             JOIN  usuarios     u ON u.id = n.autor_id
             LEFT JOIN likes_noticia l ON l.noticia_id = n.id
             LEFT JOIN comentarios   c ON c.noticia_id = n.id
             WHERE n.id = ?
             GROUP BY n.id"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function criar(string $titulo, string $subtitulo, string $conteudo,
                          string $categoria, int $autorId, string $imagem = 'default_news.jpg'): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO noticias (titulo, subtitulo, conteudo, categoria, autor_id, imagem)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$titulo, $subtitulo, $conteudo, $categoria, $autorId, $imagem]);
    }

    public function atualizar(int $id, string $titulo, string $subtitulo,
                              string $conteudo, string $categoria, string $imagem): bool {
        $stmt = $this->db->prepare(
            "UPDATE noticias SET titulo=?, subtitulo=?, conteudo=?, categoria=?, imagem=?, updated_at=NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$titulo, $subtitulo, $conteudo, $categoria, $imagem, $id]);
    }

    public function deletar(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM noticias WHERE id = ?");
        return $stmt->execute([$id]);
    }

   

    public function toggleLike(int $noticiaId, int $usuarioId): array {
    
        $stmt = $this->db->prepare(
            "SELECT id FROM likes_noticia WHERE noticia_id = ? AND usuario_id = ?"
        );
        $stmt->execute([$noticiaId, $usuarioId]);

        if ($stmt->fetch()) {
           
            $this->db->prepare(
                "DELETE FROM likes_noticia WHERE noticia_id = ? AND usuario_id = ?"
            )->execute([$noticiaId, $usuarioId]);
            $acao = 'descurtido';
        } else {
            
            $this->db->prepare(
                "INSERT INTO likes_noticia (noticia_id, usuario_id) VALUES (?, ?)"
            )->execute([$noticiaId, $usuarioId]);
            $acao = 'curtido';
        }

      
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total FROM likes_noticia WHERE noticia_id = ?"
        );
        $stmt->execute([$noticiaId]);
        $total = $stmt->fetch()['total'];

        return ['acao' => $acao, 'total' => $total];
    }

    public function jaCurtiu(int $noticiaId, int $usuarioId): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM likes_noticia WHERE noticia_id = ? AND usuario_id = ?"
        );
        $stmt->execute([$noticiaId, $usuarioId]);
        return (bool) $stmt->fetch();
    }

  

    public function listarComentarios(int $noticiaId): array {
        $stmt = $this->db->prepare(
            "SELECT
                c.id,
                c.usuario_id,
                c.texto,
                c.created_at,
                u.nome        AS autor_nome,
                u.foto_perfil AS autor_foto
             FROM comentarios c
             JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.noticia_id = ?
             ORDER BY c.created_at ASC"
        );
        $stmt->execute([$noticiaId]);
        return $stmt->fetchAll();
    }

    public function adicionarComentario(int $noticiaId, int $usuarioId, string $texto): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO comentarios (noticia_id, usuario_id, texto) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$noticiaId, $usuarioId, trim($texto)]);
    }

    public function deletarComentario(int $comentarioId, int $usuarioId): bool {
        
        $stmt = $this->db->prepare(
            "DELETE FROM comentarios WHERE id = ? AND usuario_id = ?"
        );
        return $stmt->execute([$comentarioId, $usuarioId]);
    }
}
