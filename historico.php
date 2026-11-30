<?php include "./data/conexao.php";
$sql = "select pedidos.*, itens_pedido.id_produto from pedidos INNER JOIN itens_pedido ON pedidos.id_pedido = itens_pedido.id_pedido";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/historico.css">
    <title>Historico de Compras</title>
</head>

<body>
    <?php include "./view/header.php" ?>

    <div class="body">
        <h1>MEU HISTORICO DE COMPRAS</h1>
        <p>Acompanhe todos os seus pedidos realizados na MIKROSKOSMOS.</p>

        <div class="pedidos">
            <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
                $produto = $resultado->fetch_assoc();
            ?>
                <div class="pedido">
                    <div class="info">
                        <h2>Pedido #<?= htmlspecialchars($produto['id_pedido']) ?></h2>
                        <p> <img src="imagens/data.png" alt=""> <?= htmlspecialchars($produto['data_pedido']) ?></p>
                        <p> <img src="imagens/pixB.png" alt=""> Pagamento via Pix</p>
                    </div>
                    <div>
                        <p class="preco">R$<?= htmlspecialchars($produto['preco_total']) ?></p>
                        <p class="status"><?= htmlspecialchars($produto['status']) ?></p>
                    </div>

                    <a href="detalhes.php?id=<?= $produto['id_produto'] ?>" class="detalhes"> <img src="imagens/eye.png" alt=""> Ver detalhes</a>
                </div>
            <?php } ?>

        </div>
    </div>

    <?php include "./view/footer.php" ?>
</body>

</html>