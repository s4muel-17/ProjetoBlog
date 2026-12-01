<?php
    namespace redeSocial\Projeto\Model;

    class Compra{
        //Atributo é private = Encapsulamneto
        private int $codigo;
        private string $email;
        private string $pagamento;
        private string $nomeCompleto;
        private int $CPF;
        private int $numeroCartao;
        private string $validade;
        private int $CVV;

        public function __construct(){
            $this->codigo = 0;
            $this->email = "";
            $this->pagamento = "";
            $this->nomeCompleto = "";
            $this->CPF = 0;
            $this->$numeroCartao = 0;
            $this->$validade = "";
            $this->$CVV = 0;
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
                   "<br>Email: ".$this->email.
                   "<br>Pagamento: ".$this->pagamento.
                   "<br>Nome Completo: ".$this->nomeCompleto.
                   "<br>CPF: ".$this->CPF.
                   "<br>Número do Cartão: ".$this->numeroCartao.
                   "<br>Validade: ".$this->validade.
                   "<br>CVV: ".$this->CVV
        }//fim do imprimir
    }


?>