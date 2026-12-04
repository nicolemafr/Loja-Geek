<?php
session_start();
require "./data/conexao.php";

$idUsuario = $_SESSION['usuario_id'] ?? 0;
$idPedido = (int) ($_GET['id'] ?? 0);

if (!$idUsuario) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT
    itens_pedido.id_pedido,
    itens_pedido.id_produto,
    itens_pedido.quantidade,
    itens_pedido.preco_unitario,
    itens_pedido.subtotal,
    produtos.nome AS produto_nome,
    produtos.imagem AS produto_imagem,
    categorias.nome AS categoria,
    pedidos.status,
    pedidos.data_pedido,
    pedidos.preco_total
FROM pedidos
INNER JOIN itens_pedido
    ON pedidos.id_pedido = itens_pedido.id_pedido
INNER JOIN produtos
    ON produtos.id_produto = itens_pedido.id_produto
INNER JOIN categorias
    ON categorias.id_categoria = produtos.id_categoria
WHERE pedidos.id_pedido = ?
AND pedidos.id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $idPedido, $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
$itens = $resultado->fetch_all(MYSQLI_ASSOC);

if (empty($itens)) {
    echo "Pedido não encontrado.";
    exit;
}

$infos = $itens[0];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/detalhes.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/header.css">

    <title>Detalhes do Pedido</title>
</head>

<body>
    <?php include "./view/header.php" ?>

    <div class="body">
        <div>
            <h1>DETALHES DO PEDIDO</h1>
            <p>Confira todas as informações sobre seu pedido.</p>
        </div>

        <div class="pedido">
            <div class="info">
                <div>
                    <h3>Pedido #<?= htmlspecialchars($infos['id_pedido']) ?></h3>

                    <?php if ($infos['status'] === 'pendente') { ?>
                            <span class="PP">Pendente</span>
                        <?php } elseif ($infos['status'] === 'cancelado') { ?>
                            <span class="PC">Cancelado</span>
                        <?php } else { ?>
                            <span class="PA">Aprovado</span>
                        <?php } ?>

                </div>

                <p><img src="imagens/data.png" alt=""> Realizado em: <?= date('d/m/Y', strtotime($infos['data_pedido'])) ?></p>

            </div>

            <div class="pago">
                <p>Total pago</p>

                <span>
                    R$ <?= number_format($infos['preco_total'], 2, ',', '.') ?>
                </span>
            </div>
        </div>

        <div class="item">
            <h2>Itens do Pedido</h2>

            <?php foreach ($itens as $item) { ?>
                <div class="produto">
                    <div class="info-produ">
                        <img src="<?= htmlspecialchars($item['produto_imagem']) ?>" alt="<?= htmlspecialchars($item['produto_nome']) ?>">

                        <div>
                            <h1><?= htmlspecialchars($item['produto_nome']) ?></h1>
                            <h2><?= htmlspecialchars($item['categoria']) ?></h2>
                        </div>
                    </div>

                    <div class="info-produ2">
                        <p>
                            <?= htmlspecialchars($item['quantidade']) ?> unidade(s)
                        </p>

                        <h1>
                            R$ <?= number_format($item['subtotal'], 2, ',', '.') ?>
                        </h1>
                    </div>
                </div>
            <?php } ?>

        </div>


        <div class="pagamento">
            <div>
                <h3>Pagamento</h3>

                <p>
                    <img src="imagens/pix.png" alt="">
                    via PIX
                </p>
            </div>

            <?php if ($infos['status'] === 'pendente') { ?>
                <p class="PP">Pagamento pendente</p>
            <?php } elseif ($infos['status'] === 'cancelado') { ?>
                <p class="PC">Pagamento cancelado</p>
            <?php } else { ?>
                <p class="PA">Pagamento aprovado</p>
            <?php } ?>
        </div>
    </div>

    <?php include "./view/footer.php" ?>
</body>

</html>