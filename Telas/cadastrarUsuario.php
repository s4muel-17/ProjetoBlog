<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/cadastrar.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Cadastrar;

    $conexao = new Conexao();
    $cadastrar = new Cadastrar();
    $mensagem = "";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário</title>
</head>
<body>
    <h1>Cadastrar Usuário</h1>
    <form method="POST">
        <label>Nome de Usuário: </label>
        <input type="text" id="nome" name="nome" /><br><br>

        <label>Telefone: </label>
        <input type="text" id="telefone" name="telefone" /><br><br>

        <label>Email: </label>
        <input type="text" id="email" name="email" /><br><br>

        <label>Senha: </label>
        <input type="password" id="senha" name="senha" required/><br><br>

        <label>Confirmar senha: </label>
        <input type="password" id="senha" name="senha" required/><br><br>


        <button type="submit">Cadastrar</button>

        <button><a href="atualizarUsuario.php">Recuperar senha</a></button>

        <?php
            if(isset($_POST['nome'])){
                $nome = $_POST['nome'];
                $telefone = $_POST['telefone'];
                $email = $_POST['email'];
                $senha = $_POST['senha'];

                $mensagem = $cadastrar->cadastrarUsuario($conexao, $nome, $telefone, $email, $senha);
            }

        ?>
        </button>
    </form>

    <?php
        if(isset($_POST['nome'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>