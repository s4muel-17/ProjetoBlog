<?php
    namespace Blog\Projeto\DAO;
    use Blog\Projeto\DAO\Conexao;

    class Cadastrar{
        public function cadastrarUsuario(Conexao $conexao, string $nome, string $telefone, string $email, string $senha){
            try{
                $connect = $conexao->conectar();//Conectando com o BD
                $hash = password_hash($senha, PASSWORD_DEFAULT);//Gera o hash da senha
                $sql = "insert into usuario(codigo, nome, telefone, email, senha)
                        values ('', '$nome','$telefone','$email','$hash')";//Comando para o BD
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