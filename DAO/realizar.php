<?php
    namespace Blog\Projeto\DAO;
    use Blog\Projeto\DAO\Conexao;

    class Realizar{
        public function realizarCompra(Conexao $conexao, string $email, string $pagamento, string $nomeCompleto, string $CPF, string $numeroCartao, string $validade, string $CVV){
            try{
                $connect = $conexao->conectar();//Conectando com o BD
                $sql = "insert into compra(codigo, email, pagamento, nomeCompleto, CPF, numeroCartao, validade, CVV)
                        values ('', '$email','$pagamento','$nomeCompleto','$CPF','$numeroCartao','$validade','$CVV')";//Comando para o BD
                $result = mysqli_query($connect,$sql);//Executar

                //Avisar o usuário
                if($result){
                    return "<br><br>Pagamento realizado com sucesso!";
                }
                return "<br><br>Pagamento não realizado";
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }//fim do método Cadastrar



?>