<?php
namespace Blog\Projeto\DAO;

use Blog\Projeto\DAO\Conexao;

class Consultar {

    function consultarUsuario(Conexao $conexao, string $email, string $senha) {
        try {
            $conn = $conexao->conectar();

            // Prepared statement: evita SQL Injection
            $stmt = mysqli_prepare($conn, "select codigo, nome, telefone, email, senha FROM usuario WHERE email = ?");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $dados = mysqli_fetch_assoc($result);

            // Usuário não existe ou senha incorreta (mesma mensagem para os dois casos)
            if (!$dados || !password_verify($senha, $dados['senha'])) {
                return false;
            }

            // Nunca devolva a senha
            unset($dados['senha']);
            return $dados;

        } catch (\Exception $erro) {
            error_log($erro->getMessage());
            return false;
        }
    }
}