<?php
    namespace Blog\projeto\DAO;
    use Blog\Proejto\DAO\Conexao;


    class Excluir{
        function excluirComentario(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();
                $sql = "delete from comentario where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Excluído com sucesso!";
                }
                return "<br><br>Não excluído!";
            }catch(Exception $erro){
                return "<br><br>Algo deu errado!";
            }//fim do catch
        }//fim do excluir Comentário   
    }//fim do Excluir
?>