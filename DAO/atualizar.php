<?php
    namespace Blog\Projeto\DAO;
    use Blog\Projeto\DAO\Conexao;

    class Atualizar{
        function atualizarUsuario(Conexao $conexao, int $codigo, string $campo, string $novoDado){
            try{
                $conn = $conexao->conectar();
                $sql = "update usuario set $campo = '$novoDado' where codigo = '$codigo'";
                $result = mysqli_query($conn, $sql);
                if($result){
                    return "<br><br>Dado atualizado!";
                }
                return "<br><br>Não atualizado!";
            }catch(Exception $erro){
                return "<br><br>Algo deu errado!<br>$erro";
            }//fim do catch
        }//fim do método de atualização
    }//fim da classe

?>