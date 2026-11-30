<?php
session_start();
require "./data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remover_produto'])) {

    $id = intval($_POST['id_produto']);

    $carrinho = $_SESSION['carrinho'] ?? [];

    $_SESSION['carrinho'] = array_values(
        array_filter($carrinho, function ($produto) use ($id) {
            return $produto != $id;
        })
    );

    header("Location: carrinho.php");
    exit;
}

$carrinho = $_SESSION['carrinho'] ?? [];

$produtosCarrinho = [];

foreach ($carrinho as $idProduto) {

    $sql = "SELECT
        produtos.id_produto,
        produtos.nome,
        categorias.nome AS categoria,
        produtos.imagem2,
        produtos.preco
    FROM produtos
    INNER JOIN categorias
    ON categorias.id_categoria = produtos.id_categoria
    WHERE produtos.id_produto = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idProduto);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $produto = $resultado->fetch_object();
        $produtosCarrinho[] = $produto;
    }
}

$subtotal = 0;

foreach ($produtosCarrinho as $produto) {
    $subtotal += $produto->preco;
}

$entrega = count($produtosCarrinho) > 0 ? 15.90 : 0;
$total = $subtotal + $entrega;
?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/carrinho.css">
    <title>Carrinho</title>
</head>

<body>
    <?php include "./view/header.php" ?>

    <img src="imagens/Fcarrinhoecompra.png" alt="" class="fundo">

    <div class="info">
        <h1>MEU CARRINHO</h1>

        <a href="/produtos.php">Continuar comprando</a>
    </div>

    <section>
        <div class="itens">
            <div class="itens-info">
                <h2>Produto</h2>
                <h2>Preço</h2>
                <h2>Quantidade</h2>
                <h2>Total</h2>
                <span></span>
            </div>


            <?php foreach ($produtosCarrinho as $produto): ?>
                <div class="item">

                    <div class="produto">
                        <section class="prodinfo">
                            <img src="<?= $produto->imagem2 ?>" alt="">

                            <div>
                                <h3><?= $produto->nome ?></h3>
                                <h4><?= $produto->categoria ?></h4>
                            </div>
                        </section>
                    </div>

                    <span class="preco"><?= $produto->preco ?></span>

                    <div class="quantidade">
                        <img src="imagens/Botao-carrinho.png" alt="">

                        <button type="button">-</button>
                        <span>1</span>
                        <button type="button">+</button>
                    </div>

                    <span class="total"><?= $produto->preco ?></span>

                    <form method="POST">
                        <input type="hidden" name="id_produto"
                            value="<?= $produto->id_produto ?>">

                        <button class="excluir" type="submit" name="remover_produto">
                            <img src="imagens/Lixeira.png" alt="Excluir">
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="resumo">
            <h2>Resumo do pedido</h2>

            <div class="bordas">
                <div class="sub">
                    <h4>Subtotal</h4>
                    <p>R$ <?= number_format($subtotal, 2, ',', '.') ?></p>
                </div>

                <div class="entrega">
                    <h4>Entrega</h4>
                    <p>R$ <?= number_format($entrega, 2, ',', '.') ?></p>
                </div>
            </div>

            <div class="Rtotal">
                <h3>Total</h3>
                <p class="totalp">
                    R$ <?= number_format($total, 2, ',', '.') ?>
                </p>
            </div>

            <div class="Rbotao">
                <img src="imagens/botao-editar.png" alt="">

                <button type="button" <?= empty($produtosCarrinho) ? 'disabled' : '' ?>>
                    FINALIZAR PEDIDO
                </button>
            </div>
        </div>
    </section>

    <?php include "./view/footer.php" ?>
    <script src="excluir-item.js"></script>
</body>

</html>