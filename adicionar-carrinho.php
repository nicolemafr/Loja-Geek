<?php
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_GET['id']) && isset($_GET['quantidade'])) {

    $idProduto = (int) $_GET['id'];
    $quantidade = (int) $_GET['quantidade'];

    $_SESSION['carrinho'][$idProduto] = $quantidade;
}

header("Location: carrinho.php");
exit;