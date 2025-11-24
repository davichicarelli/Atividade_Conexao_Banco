<?php
include 'conexao.php';

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];
    $descricao = $_POST['descricao'];

    $sql = "INSERT INTO produtos (nome, preco, quantidade, descricao)
            VALUES ('$nome', '$preco', '$quantidade', '$descricao')";

    if ($con->query($sql)) {
        $mensagem = "Produto cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar: " . $con->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Produto</title>
</head>
<body>

<h2>Cadastrar Produto</h2>
<p><?php echo $mensagem; ?></p>

<form method="POST">
    Nome:<br>
    <input type="text" name="nome" required><br><br>

    Preço:<br>
    <input type="number" step="0.01" name="preco" required><br><br>

    Quantidade:<br>
    <input type="number" name="quantidade" required><br><br>

    Descrição:<br>
    <textarea name="descricao"></textarea><br><br>

    <button type="submit">Cadastrar</button>
</form>

<br><a href="listar.php">Ver produtos cadastrados</a>

</body>
</html>