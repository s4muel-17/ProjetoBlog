<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/atualizar.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Atualizar;

    $conexao = new Conexao();
    $atualizar = new Atualizar();
    $mensagem = "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar Usuário</title>
</head>
<body>
    <h1>Atualizar Usuário</h1>
    <form method="POST">
        <label>Código: </label>
        <input type="text" id="codigo" name="codigo"/><br><br>

        <label>Escolha uma das opções abaixo: </label>
        <select name="campo" id="campo">
            <option value="nome">Nome</option>
            <option value="telefone">Telefone</option>
            <option value="email">Email</option>
            <option value="senha">Senha</option>
        </select><br><br>

        <label>Novo Dado: </label>
        <input type="text" name="novoDado" id="novoDado"/><br><br>

        <button>Atualizar
           <?php
            if(isset($_POST['codigo'])){
                $codigo = $_POST['codigo'];
                $campo = $_POST['campo'];
                $novoDado = $_POST['novoDado'];

                $mensagem = $atualizar->atualizarUsuario($conexao, $codigo, $campo, $novoDado);
            }

        ?> 
        </button>
    </form>
    <?php
        if(isset($_POST['codigo'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="cadastrarUsuario.php">Voltar</a></button>
</body>
</html>