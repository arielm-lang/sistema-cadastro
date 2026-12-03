<?php

require_once "pedidoDAO.php";

$produtoId = $_POST['produto_id'];
$quantidade = $_POST['quantidade'];

if(!$produtoId || $quantidade < 0){
    exit('Alguns campos não foram preenchidos!');
}

$pedidoDAO =new pedidoDAO();
$pedidoDAO->cadastrar($produtoId, $quantidade);

header("Location: cadastrarPedido.php");
exit;
?>