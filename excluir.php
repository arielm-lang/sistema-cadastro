<?php
require_once "ProdutoDAO.php";

$id = $_POST['id'] ?? null;

    // validacao de dados
if (!$id) {
    exit("Campo id precisa ser enviado");
}

$produtoDao = new ProdutoDAO();

$produtoDao->excluirPorId($id);

header("Location: index.php");
exit();