<?php
    namespace Blog\Projeto\Telas;

    require_once('../DAO/conexao.php');
    require_once('../DAO/comentario.php');

    use Blog\Projeto\DAO\Conexao;
    use Blog\Projeto\DAO\Comentario;

    $conexao = new Conexao();
    $comentario = new Comentario();
    $mensagem = "";

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comentar</title>
</head>
<body>
    <h1>Faça um comentário</h1>
    <form method="POST">
        <label>Comente: </label>
        <input type="text" id="descricao" name="descricao" required placeholder="Digite sua mensagem aqui..." rows="2" cols="50"/><br><br>

        <button type="submit">Postar</button>
    
        <button><a href="alterarComentario.php">Alterar</a></button>
    </form><br><br>
    
        <?php
            if(isset($_POST['descricao'])){
                $descricao = $_POST['descricao'];
                

                $mensagem = $comentario->realizarComentario($conexao, $descricao);
            }
        ?>
        </button>
    </form>

    <?php
        if(isset($_POST['descricao'])){
            echo $mensagem;
        }else{
            echo "Preencha os campos!";
        }
    ?>
    <br><br>
    <button><a href="../index.php">Voltar</a></button>
</body>
</html>