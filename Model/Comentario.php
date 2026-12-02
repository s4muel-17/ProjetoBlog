<?php
    namespace Blog\Projeto\Model;

    class Comentario{
        //Atributo é private = Encapsulamneto
        private int $codigo;
        private string $descricao;

        public function __construct(){
            $this->codigo = 0;
            $this->descricao = "";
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
                   "<br>Descrição: ".$this->descricao
        }//fim do imprimir
    }


?>