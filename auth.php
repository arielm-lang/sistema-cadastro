<?php

require_once "usuarioDAO.php";

$emailDigitado = $_POST["email"];
$senhaDigitada = $_POST["senha"];

if(!$emailDigitado || !$senhaDigitada){
    exit("Campos obrigatório!");
}

$usuarioDAO = new usuarioDAO();
$usuario = $usuarioDAO->buscarporEmail($emailDigitado);

if($usuario && $usuario ["senha"] == $senhaDigitada){
    session_start();

    $_SESSION["id"] = $usuario["id"];
    $_SESSION["nome"] = $usuario["nome"];
    
    header("Location: index.php");
    exit;
}else{
    exit("E-mail ou senha incorretos!");
}

?>