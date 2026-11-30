<?php
    namespace redeSocial\Projeto\Model;

    class Usuario{
        //Atributo é private = Encapsulamneto
        private int $codigo;
        private string $nome;
        private string $telefone;
        private string $email;
        private string $senha;

        public function __construct(){
            $this->codigo = 0;
            $this->nome = "";
            $this->telefone = "";
            $this->$email = "";
            $this->$senha = "";
        }//fim do construtor

        public function __get(string $dado):mixed
        {
            return $this->dado;
        }//fim do get

        public function __set(string $variavel, string $novoDado):void
        {
            $this->variavel = $novoDado;
        }//fim do set

        public function imprimir():string
        {
            return "<br>Codigo: ".$this->codigo.
                   "<br>Nome: ".$this->nome.
                   "<br>Telefone: ".$this->telefone.
                   "<br>Email: ".$this->email.
                   "<br>Senha: ".$this->senha
        }//fim do imprimir
    }


?>