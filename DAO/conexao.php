<?php
    namespace Blog\Projeto\DAO;

    class Conexao{
        public function __conectar() {
    try {
        $this->conexao = new PDO(
            "mysql:host=localhost;dbname=SEU_BANCO;charset=utf8mb4",
            "root",
            "",
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        throw new RuntimeException("Erro ao conectar ao banco.");
    }
        }
    }
?>