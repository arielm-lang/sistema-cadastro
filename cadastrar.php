<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Novo Produto</title>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <form action="salvar.php" method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Preço:</label>
        <input type="number" step="0.01" name="preco" required>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" required>
        <br>
        <button type="submit">Cadastrar</button>
    </form>

    <br>
    <a href="index.php">Voltar para a Listagem</a>
</body>
</html>