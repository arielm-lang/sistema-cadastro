<?php

require_once "Conexao.php";

class pedidoDAO {
    //criar um atributo privado
    private $conexao;

    //metodo construtro fazemos a conexao com o banco
    public function __construct() {
        $banco = new Conexao();
        $this->conexao = $banco->conectar();
    }
    
    // Cadastrar
    public function cadastrar($idProduto, $quantidade) {
        //criar comando inser no banco
        $sqlInsert = "INSERT INTO pedidos
        (produto_id, quantidade)
        VALUES (:idProduto, :quantidade)";

        // prepara a execução do comando SQL
        $comandoId = $this->conexao->prepare($sqlInsert);

        // executa o m=comando passando os valores
        $comandoId->execute([
            "idProduto" => $idProduto,
            "quantidade" => $quantidade
        ]);
    }
}
?>