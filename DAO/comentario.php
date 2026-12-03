<?php
    namespace Blog\Projeto\DAO;
    use Blog\Projeto\DAO\Conexao;

    class Realizar{
        public function realizarComentario(Conexao $conexao, string $descricao){
            try{
                $connect = $conexao->conectar();//Conectando com o BD
                $sql = "insert into compra(codigo, descricao)
                        values ('', '$descricao')";//Comando para o BD
                $result = mysqli_query($connect,$sql);//Executar

                //Avisar o usuário
                if($result){
                    return "<br><br>Comentado!";
                }
                return "<br><br>Não foi possível comentar!";
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }//fim do método Cadastrar



?>