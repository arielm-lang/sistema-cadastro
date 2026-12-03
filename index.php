<?php

require_once "verificarLogin.php";
require_once "ProdutoDAO.php";

// criar um objeto da classe produtoDAO
$produtoDAO = new ProdutoDAO();

$informacoesProdutos = $produtoDAO->listar();

// echo "<pre>";
// var_dump($informacoesProdutos);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informações Produtos</title>
</head>
<body>
    <h1>Olá, <?=$_SESSION["nome"] ?></h1>
    <br>
    <form action="sair.php" method="post">
        <button type=submit>Enviar</button>
    </form>
    <hr>
    <h1>Produtos Cadastrados</h1>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Quantidade</th>
                <th>Visualizar</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($informacoesProdutos as $produto): ?>
                <tr>
                    <td><?=((string) $produto['id']) ?></td>
                    <td><?=((string) $produto['nome']) ?></td>
                    <td>R$ <?=((string) $produto['preco']) ?></td>
                    <td><?=((string) $produto['quantidade']) ?></td>
                    <!-- visualizar -->
                    <td>
                        <a href="visualizar.php?id=<?= ($produto['id']) ?>">
                            Visualizar
                        </a>
                    </td>
                    <!-- editar -->
                    <td>
                        <a href="editar.php?id=<?= ($produto['id']) ?>">
                            Editar
                        </a>
                    </td>
                    <!-- excluir -->
                    <td>
                        <form action="excluir.php" method="post">
                            <input type="hidden" name="id" value="<?=($produto['id']) ?>">
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <a href="cadastrar.php">Cadastrar novo produto</a>
    <br>
    <br>
    <a href="cadastrarPedido.php">Cadastrar Nov Pedido</a>
</body>
</html>