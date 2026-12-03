<?php
include "./data/conexao.php";

$id = intval($_GET['id']);

$sql2 = "SELECT nome, email FROM usuarios WHERE id_usuario = ?";

$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();

$resultado2 = $stmt2->get_result();
$dados = $resultado2->fetch_assoc();

$sql = "SELECT 
            itens_pedido.*,
            pedidos.id_pedido,
            produtos.nome AS produto,
            categorias.nome AS categoria,
            pedidos.data_pedido AS data
        FROM pedidos
        INNER JOIN itens_pedido 
            ON pedidos.id_pedido = itens_pedido.id_pedido
        INNER JOIN produtos 
            ON itens_pedido.id_produto = produtos.id_produto
        INNER JOIN categorias 
            ON produtos.id_categoria = categorias.id_categoria
        WHERE pedidos.id_usuario = ?
        ORDER BY pedidos.data_pedido DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

$sql3 = "SELECT
            COUNT(DISTINCT pedidos.id_pedido) AS quantidade_compras,
            COALESCE(SUM(itens_pedido.subtotal), 0) AS total_gasto FROM pedidos LEFT JOIN itens_pedido ON pedidos.id_pedido = itens_pedido.id_pedido WHERE pedidos.id_usuario = ?";

$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("i", $id);
$stmt3->execute();

$resultado3 = $stmt3->get_result();
$totais = $resultado3->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css-adim/header-adim.css">
    <link rel="stylesheet" href="css-adim/historico.css">
    <title>Historico do Usuario</title>
</head>

<body>
    <?php include "./view-adim/header-admin.php" ?>

    <div class="body">
        <div class="nav">
            <nav>
                <a href="painel-admin.php">Painel</a>
                <a class="selected" href="usuários-admin.php">Usuários</a>
                <a href="categorias-admin.php">Categorias</a>
                <a href="pedidos-admin.php">Pedidos</a>
                <a href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1> <a href="usuários-admin.php"><img src="imagens-adim/left.png" alt=""></a> HISTORICO DO USUARIO</h1>

            <div class="nome">
                <h2><?= $dados['nome'] ?></h2>
                <p><?= $dados['email'] ?></p>
            </div>

            <div class="tabela">
                <div class="info">
                    <p class="id">ID</p>
                    <p class="prod">PRODUTO</p>
                    <p class="ct">CATEGORIA</p>
                    <p class="dt">DATA</p>
                    <p class="del">PREÇO</p>
                </div>

                <?php while ($pedido = $resultado->fetch_assoc()) { ?>
                    <div class="itens">

                        <p><?= htmlspecialchars($pedido['id_pedido']) ?></p>

                        <p class="prodN">
                            <?= htmlspecialchars($pedido['produto']) ?>
                        </p>

                        <p><?= htmlspecialchars($pedido['categoria']) ?></p>

                        <p><?= htmlspecialchars($pedido['data']) ?></p>

                        <p>R$ <?= number_format($pedido['subtotal'], 2, ',', '.') ?></p>

                    </div>
                <?php } ?>
            </div>

            <div class="compra">
                <div class="QuanC">
                    <h2>Quantidade de Compras</h2>

                    <h2>
                        <?= $totais['quantidade_compras'] ?>

                        <?= $totais['quantidade_compras'] == 1 ? 'vez' : 'vezes' ?>
                    </h2>
                </div>
                <div class="Total">
                    <h2>Total de Gasto</h2>

                    <h2>
                        R$ <?= number_format($totais['total_gasto'], 2, ',', '.') ?>
                    </h2>
                </div>
            </div>
        </main>
    </div>
</body>

</html>