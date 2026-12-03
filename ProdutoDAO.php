<?php

require_once "Conexao.php";

class ProdutoDAO {
    private $conexao;

    public function __construct() {
        $banco = new Conexao();

        $this->conexao = $banco->conectar();
    }
    
    // Cadastrar
    public function cadastrar($nome, $preco, $quantidade) {
        $sql = "INSERT INTO produtos (nome, preco, quantidade)
        VALUES (:nome, :preco, :quantidade)";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ]);
    }

    // Listar todos
    public function listar() {
        $sql = "SELECT * FROM produtos";

        $comandoId = $this->conexao->query($sql);

        return $comandoId->fetchAll();
    }

    // Buscar ID
    public function buscarPorId($id) {
        $sql = "SELECT * FROM produtos WHERE id = :id";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "id" => $id]);

        return $comandoId->fetch();
    }

    // Atualizar 
    public function atualizarProduto($id, $nome,
    $preco, $quantidade) {
        $sql = "UPDATE produtos
        SET nome = :nome, preco = :preco,
        quantidade = :quantidade
        WHERE id = :id";

        $comandoId = $this->conexao->prepare($sql);

        $comandoId->execute([
            "id" => $id,
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ]);

    }

    // Excluir
    public function excluirPorId($id) {
        $sql = "DELETE FROM produtos WHERE id = :id";

        $comandoId = $this->conexao->prepare($sql);
        
        $comandoId->execute([
            "id" => $id
        ]);
    }
}
?>