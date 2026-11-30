<?php
    namespace Blog\Projeto\DAO;
    use Blog\Projeto\DAO\Conexao;

    class Cadastrar{
        public function cadastrarUsuario(Conexao $conexao, string $nome, string $telefone, string $email, string $senha){
            try{
                $connect = $conexao->conectar();//Conectando com o BD
                $sql = "insert into usuario(codigo, nome, telefone, email, senha)
                        values ('', '$nome','$telefone','$email','$senha')";//Comando para o BD
                $result = mysqli_query($connect,$sql);//Executar

                //Avisar o usuário
                if($result){
                    return "<br><br>Cadastrado com sucesso!";
                }
                return "<br><br>Não Cadastrado";
            }catch(Exception $erro){
                echo "<br><br>Algo deu errado!<br><br>$erro";
            }
        }
    }//fim do método Cadastrar



?>