<?php 
    session_start();

    if(isset($_GET['id'])){
        $idProduto = $_GET['id'];

        foreach ($_SESSION['carrinho'] as $chave => $id){
            if($id === $idProduto){
                unset($_SESSION['carrinho'][$chave]);

                break;
            }
        } 
    }