<?php

class Database {
    private $host    = 'localhost';
    private $dbname  = 'bdcrud';
    private $user    = 'root';
    private $pass    = '';
    private $charset = 'utf8mb4';

    private $conn = null;

    public function getConnection() {
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
            } catch (PDOException $e) {
             
                die('<div style="font-family:sans-serif;padding:2rem;color:#c0392b;">
                    <h2>Erro de conexao com o banco de dados</h2>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p>Verifique se o XAMPP esta rodando e o banco <strong>bdcrud</strong> foi criado.</p>
                </div>');
            }
        }
        return $this->conn;
    }
}
