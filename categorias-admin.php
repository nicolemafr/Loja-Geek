<?php
require "./data/conexao.php";
$sql = "SELECT categorias.*, COUNT(produtos.id_produto) AS quantidade FROM categorias LEFT JOIN produtos ON categorias.id_categoria = produtos.id_categoria GROUP BY categorias.id_categoria";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css-adim/header-adim.css">
    <link rel="stylesheet" href="css-adim/categoria.css">
    <title>Categorias</title>
</head>

<body>
    <?php include "./view-adim/header-admin.php" ?>

    <div class="body">
        <div class="nav">
            <nav>
                <a href="painel-admin.php">Painel</a>
                <a href="usuários-admin.php">Usuários</a>
                <a class="selected" href="categorias-admin.php">Categorias</a>
                <a href="pedidos-admin.php">Pedidos</a>
                <a href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1>GERENCIAR CATEGORIAS</h1>

            <div class="caixas">
                <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
                    $categoria = $resultado->fetch_assoc(); ?>
                    <a href="editar-categorias-admin.php?id=<?= ($categoria['id_categoria']) ?>" class="caixa">
                        <div class="Fundo">
                            <img src="<?= htmlspecialchars($categoria['imagem']) ?>" alt="">
                        </div>

                        <div class="info">
                            <div>
                                <span> <?= $categoria['quantidade'] ?> PRODUTOS</span>
                                <p><?= htmlspecialchars($categoria['nome']) ?></p>
                            </div>

                            <img src="imagens-adim/Botão add.png" alt="">
                        </div>
                    </a>
                <?php } ?>
            </div>
        </main>
    </div>
</body>

</html>