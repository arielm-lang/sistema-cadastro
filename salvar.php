<?php
require_once "ProdutoDAO.php";

$nome = trim($_POST['nome']);
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];

if (empty($nome) || $preco < 0 || $quantidade < 0) {
    exit("Dados inválidos! <a href='cadastrar.php'>Voltar</a>");
}

$produtoDAO = new ProdutoDAO();
$produtoDAO->cadastrar($nome, $preco, $quantidade);

header("Location: index.php");
exit;
?>