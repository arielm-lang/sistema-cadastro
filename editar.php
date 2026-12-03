<?php
require_once "ProdutoDAO.php";

$idEnviado = $_GET['id'] ?? null;

$produtoDAO = new ProdutoDAO();
$informacoes = $produtoDAO->buscarPorId($idEnviado);

if (!$informacoes) {
    exit("Produto não encontrado!");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar <?=($informacoes['nome']) ?></title>
</head>
<body>
    <h1>Editar Produto</h1>

    <form action="atualizar.php" method="POST">
        <!-- nome -->
        <label for="nome">Nome:</label>
        <br>
        <input 
          type="text"
          id="nome"
          name="nome"
          value="<?=($informacoes['nome']) ?>"
          required>
        <br>

        <!-- preco -->
        <label for="preco">Preço:</label>
        <br>
        <input 
          type="number"
          step="0.01" 
          id="preco" 
          name="preco"
          value="<?=($informacoes['preco']) ?>"
          required>
        <br>

        <!-- qnts -->
        <label for="quantidade">Quantidade:</label>
        <br>
        <input 
          type="number" 
          id="quantidade" 
          name="quantidade"
          value="<?=($informacoes['quantidade']) ?>" 
          required>
        <br>

        <input
          type="hidden" 
          name="id" 
          value="<?=($informacoes['id']) ?>">

        <button type="submit">Salvar Alterações</button>
    </form>

    <br>
    <a href="index.php">Cancelar e Voltar</a>
</body>
</html>