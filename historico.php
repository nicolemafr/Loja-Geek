<?php
session_start();
require "./data/conexao.php";

$idUsuario = $_SESSION['usuario_id'] ?? 0;

if (!$idUsuario) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY data_pedido ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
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
            <?php while ($pedido = $resultado->fetch_assoc()) { ?>

                <div class="pedido">
                    <div class="info">
                        <h2>Pedido #<?= htmlspecialchars($pedido['id_pedido']) ?></h2>

                        <p>
                            <img src="imagens/data.png" alt="">
                            <?= date('d/m/Y', strtotime($pedido['data_pedido'])) ?>
                        </p>

                        <p>
                            <img src="imagens/pixB.png" alt="">
                            Pagamento via Pix
                        </p>
                    </div>

                    <div>
                        <p class="preco">
                            R$ <?= number_format($pedido['preco_total'], 2, ',', '.') ?>
                        </p>

                        <?php if ($pedido['status'] === 'pendente') { ?>
                            <p class="PP">Pendente</p>
                        <?php } elseif ($pedido['status'] === 'cancelado') { ?>
                            <p class="PC">Cancelado</p>
                        <?php } else { ?>
                            <p class="PA">Aprovado</p>
                        <?php } ?>
                    </div>

                    <a href="detalhes.php?id=<?= $pedido['id_pedido'] ?>" class="detalhes">
                        <img src="imagens/eye.png" alt="">Ver detalhes
                    </a>
                </div>

            <?php } ?>

        </div>
    </div>

    <?php include "./view/footer.php" ?>
</body>

</html>