<?php
session_start();
require "./data/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remover_produto'])) {
    $id = intval($_POST['id_produto']);
    $carrinho = $_SESSION['carrinho'] ?? [];
    unset($_SESSION['carrinho'][$id]);
    header("Location: carrinho.php");
    exit;
}

$carrinho = $_SESSION['carrinho'] ?? [];

$produtosCarrinho = [];

foreach ($carrinho as $idProduto => $quantidade) {
    $sql = "SELECT
        produtos.id_produto,
        produtos.nome,
        categorias.nome AS categoria,
        produtos.imagem2,
        produtos.quantidade_estoque as quantidadeEstoque,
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
        $produto->quantidadeCarrinho = $quantidade;
        $produtosCarrinho[] = $produto;
    }
}


$subtotal = 0;
foreach ($produtosCarrinho as $produto) {
    $subtotal += $produto->preco * $produto->quantidadeCarrinho;
}
$entrega = count($produtosCarrinho) > 0 ? 15.90 : 0;
$total = $subtotal + $entrega;


if (empty($carrinho)) {
    header("Location: carrinho.php");
    exit;
}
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
                        <div class="prodinfo">
                            <img src="<?= $produto->imagem2 ?>" alt="">

                            <div>
                                <h3><?= $produto->nome ?></h3>
                                <h4><?= $produto->categoria ?></h4>
                            </div>
                        </div>
                    </div>

                    <span class="preco" data-preco="<?= $produto->preco ?>">
                        R$ <?= number_format($produto->preco, 2, ',', '.') ?>
                    </span>

                    <div class="quantidade">
                        <img src="imagens/Botao-carrinho.png" alt="">

                        <button class="btnDiminuir" type="button">-</button>

                        <span class="quantidadeProduto" data-estoque="<?= $produto->quantidadeEstoque ?>"
                            data-id="<?= $produto->id_produto ?>">
                            <?= $produto->quantidadeCarrinho ?>
                        </span>

                        <button class="btnAumentar" type="button">+</button>
                    </div>

                    <span class="total"><span class="total">
                            R$ <?= number_format($produto->preco * $produto->quantidadeCarrinho, 2, ',', '.') ?>
                        </span></span>

                    <form method="POST">
                        <input type="hidden" name="id_produto" value="<?= $produto->id_produto ?>">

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
                    <p id="subtotal">
                        R$ <?= number_format($subtotal, 2, ',', '.') ?>
                    </p>
                </div>

                <div class="entrega">
                    <h4>Entrega</h4>
                    <p id="valorEntrega" data-entrega="<?= $entrega ?>">
                        R$ <?= number_format($entrega, 2, ',', '.') ?>
                    </p>
                </div>
            </div>

            <div class="Rtotal">
                <h3>Total</h3>
                <p class="totalp" id="totalCompra">
                    R$ <?= number_format($total, 2, ',', '.') ?>
                </p>
            </div>

            <div class="Rbotao">
                <img src="imagens/botao-editar.png" alt="">

                <form method="POST" action="compra.php">
                    <button type="submit" name="finalizar_pedido"
                        <?= empty($produtosCarrinho) ? 'disabled' : '' ?>>
                        FINALIZAR PEDIDO
                    </button>
                </form>
            </div>
        </div>
    </section>

    <?php include "./view/footer.php" ?>
    <script src="./assets/excluir-item.js"></script>
    <script src="./assets/btn-quantidade.js"></script>
</body>

</html>