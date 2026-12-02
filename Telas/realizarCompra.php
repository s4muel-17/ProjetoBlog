<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/realizar.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Realizar;

    $conexao = new Conexao();
    $realizar = new Realizar();
    $mensagem = "";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento</title>
</head>
<body>
    <h1>Realize o cadastro para compra</h1>
    <form method="POST">
        <label>Email: </label>
        <input type="email" id="email" name="email" required /><br><br>

        <label>Forma de pagamento: </label>
        <input type="text" id="pagamento" name="pagamento" required /><br><br>

        <label>Nome Completo: </label>
        <input type="text" id="nomeCompleto" name="nomeCompleto" required /><br><br>

        <label>CPF: </label>
        <input type="text" id="cpf" name="cpf" maxlength="14" inputmode="numeric" required /><br><br>

        <label>Número do Cartão: </label>
        <input type="text" id="numeroCartao" name="numeroCartao" maxlength="19"
               inputmode="numeric" autocomplete="cc-number" required />

        <label>Validade: </label>
        <input type="text" id="validade" name="validade" placeholder="MM/AA"
               maxlength="5" autocomplete="cc-exp" required />

        <label>CVV/CVC: </label>
        <input type="password" id="cvv" name="cvv" maxlength="4"
               inputmode="numeric" autocomplete="cc-csc" required /><br><br>

        <button><a href="atualizarCartao.php">Atualizar</a></button><br><br>

        <button type="submit">Pagar</button>
    </form><br><br>
    
        <?php
            if(isset($_POST['email'])){
                $email = $_POST['email'];
                $pagamento = $_POST['pagamento'];
                $nomeCompleto = $_POST['nomeCompleto'];
                $CPF = $_POST['cpf'];
                $numeroCartao = $_POST['numeroCartao'];
                $validade = $_POST['validade'];
                $CVV = $_POST['cvv'];

                $mensagem = $realizar->realizarCompra($conexao, $email, $pagamento, $nomeCompleto, $CPF, $numeroCartao, $validade, $CVV);
            }
        ?>
        </button>
    </form><br><br>

    <?php
        if(isset($_POST['email'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>