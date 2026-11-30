<?php
    namespace Blog\Projeto\DAO;

    class Conexao{
        function conectar(){
        try{
            $connect = mysqli_connect('localhost','root','', 'blog');
            if($connect){
                echo "Conectado!";
                return $connect;
            }else{
                echo "Conexão Falhou!";
            }
        }
            catch(Exception $erro)
            {
            echo "<br><br>Algo deu errado!<br><br>".$erro;
            }
        }//fim do método
    }//fim da classe
?>