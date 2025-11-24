<?php
include 'conexao.php';

$sql = "SELECT * FROM produtos";
$result = $con->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Produtos</title>
    <style>
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>Produtos Cadastrados</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Preço</th>
        <th>Quantidade</th>
        <th>Descrição</th>
    </tr>

    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nome']; ?></td>
            <td><?php echo $row['preco']; ?></td>
            <td><?php echo $row['quantidade']; ?></td>
            <td><?php echo $row['descricao']; ?></td>
        </tr>
    <?php } ?>

</table>

<br><a href="cadastrar.php">Cadastrar novo produto</a>

</body>
</html>