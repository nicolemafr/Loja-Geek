<?php
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_GET['id'])) {

    $idProduto = $_GET['id'];

    $_SESSION['carrinho'][] = $idProduto;
}