<?php include "./data/conexao.php";
$id = $_GET['id'];
$sql = "SELECT categorias.*, produtos.quantidade_estoque, produtos.imagem, produtos.nome as produto_nome FROM categorias left JOIN produtos  ON categorias.id_categoria = produtos.id_categoria WHERE categorias.id_categoria = $id";
$sql2 = "SELECT COUNT(*) AS total, SUM(CASE WHEN quantidade_estoque >= 15 THEN 1 ELSE 0 END) AS em_estoque, SUM(CASE WHEN quantidade_estoque BETWEEN 1 AND 14 THEN 1 ELSE 0 END) AS estoque_baixo, SUM(CASE WHEN quantidade_estoque = 0 THEN 1 ELSE 0 END) AS esgotados FROM produtos";

$resultado = $conn->query($sql);
$dados = $resultado->fetch_assoc();
$resultado2 = $conn->query($sql2);
$estoque = $resultado2->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css-adim/header-adim.css">
    <link rel="stylesheet" href="css-adim/editar-categoria.css">
    <title>Editar Categorias</title>
</head>

<body>
    <?php include "./view-adim/header-admin.php" ?>

    <div class="body">
        <div class="nav">
            <nav>
                <a href="painel-admin.php">Painel</a>
                <a href="usuários-admin.php">Usuários</a>
                <a href="categorias-admin.php">Categorias</a>
                <a href="pedidos-admin.php">Pedidos</a>
                <a href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1> <a href="categorias-admin.php"><img src="imagens-adim/left.png" alt=""></a> EDITAR <?= $dados['nome'] ?></h1>

            <div class="caixas">
                <div class="caixa">
                    <p>Total de produtos</p>

                    <span><?= $dados['quantidade_estoque'] ?></span>
                </div>
                <div class="caixa estoque">
                    <p>Em estoque</p>

                    <span><?= $estoque['em_estoque'] ?></span>
                </div>
                <div class="caixa estoqueB">
                    <p>Estoque baixo</p>

                    <span><?= $estoque['estoque_baixo'] ?></span>
                </div>
                <div class="caixa esgotado">
                    <p>Esgotados</p>

                    <span><?= $estoque['esgotados'] ?></span>
                </div>
            </div>

            <div class="tabela">

                <div class="info">
                    <p>PRODUTO</p>
                    <p>QUANTIDADE</p>
                    <p>STATUS</p>
                    <p>DELETAR</p>
                </div>
                <?php
                $resultado->data_seek(0);

                while ($produto = $resultado->fetch_assoc()) {
                    if ($produto['produto_nome'] === null) {
                        continue;
                    }
                ?>
                    <div class="itens">
                        <div class="produto">
                            <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="">
                            <p><?= htmlspecialchars($produto['produto_nome']) ?></p>
                        </div>

                        <p class="quantidade">
                            <?= $produto['quantidade_estoque'] ?>
                        </p>

                        <?php if ($produto['quantidade_estoque'] >= 15) { ?>
                            <p class="em-estoque">Em estoque</p>
                        <?php } else { ?>
                            <p class="ultimas">Estoque baixo</p>
                        <?php } ?>

                        <div class="acoes">
                            <img src="imagens-adim/Lixeira-perfil.png" alt="Excluir">
                        </div>
                    </div>
                <?php } ?>
            </div>
        </main>
    </div>
</body>

</html>