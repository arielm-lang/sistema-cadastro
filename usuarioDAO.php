<?php

require_once "Conexao.php";

class usuarioDAO {
    private $conexao;

    public function __construct() {
        $banco = new Conexao();

        $this->conexao = $banco->conectar();
    }
    
    // Buscar ID
    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        $comandoEmail = $this->conexao->prepare($sql);

        $comandoEmail->execute([
            "email" => $email]);

        return $comandoEmail->fetch();
    }

    // Atualizar 
    public function atualizarProduto($email, $nome,
    $preco, $quantidade) {
        $sql = "UPDATE produtos
        SET nome = :nome, preco = :preco,
        quantidade = :quantidade
        WHERE email = :email";

        $comandoemail = $this->conexao->prepare($sql);

        $comandoemail->execute([
            "email" => $email,
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ]);

    }

    // Excluir
    public function excluirPorEmail($email) {
        $sql = "DELETE FROM produtos WHERE email = :email";

        $comandoEmail = $this->conexao->prepare($sql);
        
        $comandoEmail->execute([
            "email" => $email
        ]);
    }
}
?>