<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProduto = intval($_POST['id_produto'] ?? 0);
    $quantidade = intval($_POST['quantidade'] ?? 0);

    if ($idProduto > 0 && $quantidade > 0) {
        $_SESSION['carrinho'][$idProduto] = $quantidade;

        echo json_encode([
            "sucesso" => true
        ]);

    } else {
        echo json_encode([
            "sucesso" => false
        ]);
    }
}
?>