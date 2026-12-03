<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/consultar.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Consultar;

    $conexao = new Conexao();
    $consultar = new Consultar();
    $mensagem = "";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form method="POST">
        <label>Informe seu email: </label>
        <input type="text" id="email" name="email"/><br><br>

        <label>Senha: </label>
        <input type="password" id="senha" name="senha" required/><br><br>

        <button type="submit">Login</button>

        <button><a href="cadastrarUsuario.php">Não possui uma conta?</a></button>
            <?php
                if(isset($_POST['email'])){
                $mensagem = $consultar->consultarUsuario($conexao, $_POST['email'], $_POST['senha']);
                }
            ?>
        </button>
    </form>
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