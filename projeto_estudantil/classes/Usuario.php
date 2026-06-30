<?php

require_once __DIR__ . '/../config/database.php';

class Usuario {
    private PDO $db;

    public function __construct() {
        $database   = new Database();
        $this->db   = $database->getConnection();
    }



   
    public function registrar(string $nome, string $email, string $senha): bool|string {
      
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return 'Este e-mail já está cadastrado.';
        }

        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$nome, $email, $hash]);
    }

  
    public function login(string $email, string $senha): array|false {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            unset($usuario['senha']);
            return $usuario;
        }
        return false;
    }

  

  
    public function listar(): array {
        $stmt = $this->db->query(
            "SELECT id, nome, email, foto_perfil, bio, created_at FROM usuarios ORDER BY created_at DESC"
        );
        return $stmt->fetchAll();
    }

   
    public function buscarPorId(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT id, nome, email, foto_perfil, bio, created_at FROM usuarios WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }



    public function atualizarPerfil(int $id, string $nome, string $bio, string $foto): bool {
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET nome = ?, bio = ?, foto_perfil = ?, updated_at = NOW() WHERE id = ?"
        );
        return $stmt->execute([$nome, $bio, $foto, $id]);
    }

  
    public function atualizarSenha(int $id, string $senhaAtual, string $novaSenha): bool|string {
     
        $stmt = $this->db->prepare("SELECT senha FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($senhaAtual, $row['senha'])) {
            return 'Senha atual incorreta.';
        }

        $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }



    // CORRIGIDO: adicionado try/catch para capturar erros silenciosos do PDO
    public function deletar(int $id): bool {
        try {
            $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (\PDOException $e) {
            error_log("Erro ao deletar usuário ID $id: " . $e->getMessage());
            return false;
        }
    }
}
