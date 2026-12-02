<?php
session_start();
require "./data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adicionar_produto'])) {
    $idProduto = (int) $_POST['id_produto'];
    $quantidade = (int) $_POST['quantidade'];

    if ($idProduto > 0 && $quantidade > 0) {
        $sql = "SELECT quantidade_estoque FROM produtos WHERE id_produto = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idProduto);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $produto = $resultado->fetch_assoc();

        if ($produto) {
            if (!isset($_SESSION['carrinho'])) {
                $_SESSION['carrinho'] = [];
            }

            $quantidadeAtual = $_SESSION['carrinho'][$idProduto] ?? 0;

            if (($quantidadeAtual + $quantidade) <= $produto['quantidade_estoque']) {
                $_SESSION['carrinho'][$idProduto] = $quantidadeAtual + $quantidade;
            } else {
                $_SESSION['mensagem_erro'] = "Quantidade maior que o estoque disponível!";
            }
        }
    }
}

header("Location: carrinho.php");
exit;