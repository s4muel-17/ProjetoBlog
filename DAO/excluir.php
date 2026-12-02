<?php
    namespace Blog\projeto\DAO;
    use Blog\Proejto\DAO\Conexao;


    class Excluir{
        function excluirUsuario(Conexao $conexao, int $codigo){
            try{
                $conn = $conexao->conectar();
                $sql = "delete from usuario where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Excluído com sucesso!";
                }
                return "<br><br>Não excluído!";
            }catch(Exception $erro){
                return "<br><br>Algo deu errado!";
            }//fim do catch
        }//fim do excluir Usuario
    }//fim do Excluir
?>