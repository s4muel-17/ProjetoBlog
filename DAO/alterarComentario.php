<?php
    namespace Blog\Projeto\DAO;

    class Alterar{
        function alterarComentario(Conexao $conexao, int $codigo, string $descricao){
            $conn = $conexao->conectar();
            $descricao = mysqli_real_escape_string($conn, $descricao);
            $sql = "update comentario set descricao = '$descricao' where codigo = $codigo";
            $result = mysqli_query($conn, $sql);
            if($result){
                return "<br><br>Comentário alterado!";
            }
            return "<br><br>Não alterado!";
        }
    }
?>