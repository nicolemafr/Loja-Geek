<?php
require "./data/conexao.php";
session_start();

if (!isset($_SESSION["usuario_adm"]) || $_SESSION["usuario_adm"] !== 1) {
    header("Location: home.php");
    exit;
}
$sql = "SELECT produtos.*, categorias.nome AS categoria, NOT EXISTS (SELECT 1 FROM itens_pedido WHERE itens_pedido.id_produto = produtos.id_produto) AS pode_excluir FROM produtos INNER JOIN categorias ON categorias.id_categoria = produtos.id_categoria";

$sql2 = "Select categorias.nome from produtos inner 
join categorias on categorias.id_categoria = produtos.id_categoria";

$sql3 = "SELECT COUNT(*) AS total, SUM(CASE WHEN quantidade_estoque >= 15 THEN 1 ELSE 0 END) AS em_estoque, SUM(CASE WHEN quantidade_estoque BETWEEN 1 AND 14 THEN 1 ELSE 0 END) AS estoque_baixo, SUM(CASE WHEN quantidade_estoque = 0 THEN 1 ELSE 0 END) AS esgotados FROM produtos";

$resultado = $conn->query($sql);
$resultado2 = $conn->query($sql2);
$resultado3 = $conn->query($sql3);
$estoque = $resultado3->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['excluir_produto'])) {
    $id = intval($_POST['id_produto']);

    $sqlExcluir = "DELETE FROM produtos WHERE id_produto = ?";
    $stmt = $conn->prepare($sqlExcluir);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: painel-admin.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css-adim/header-adim.css">
    <link rel="stylesheet" href="css-adim/painel.css">
    <title>Painel de Estoques</title>
</head>

<body>
    <?php include "./view-adim/header-admin.php" ?>

    <div class="body">
        <div class="nav">
            <nav>
                <a class="selected" href="painel-admin.php">Painel</a>
                <a href="usuários-admin.php">Usuários</a>
                <a href="categorias-admin.php">Categorias</a>
                <a href="pedidos-admin.php">Pedidos</a>
                <a href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1>GERENCIAR ESTOQUE</h1>

            <a href="produtos-admin.php" class="adicionar">
                ADICIONAR PRODUTO +
                <img src="imagens-adim/Botão8.png" alt="" class="AddF">
            </a>

            <div class="caixas">
                <div class="caixa">
                    <p>Total de produtos</p>
                    <span><?= $estoque['total'] ?></span>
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
                    <p>CATEGORIA</p>
                    <p>QUANTIDADE</p>
                    <p>STATUS</p>
                    <p>DELETAR</p>
                </div>
                <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
                    $produto = $resultado->fetch_assoc();
                    $categoria = $resultado2->fetch_assoc();
                ?>
                    <div class="itens">
                        <div class="produto">
                            <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="">
                            <p><?= htmlspecialchars($produto['nome']) ?></p>
                        </div>

                        <p><?= htmlspecialchars($produto['nome']) ?></p>
                        <p class="quantidade"><?= htmlspecialchars($produto['quantidade_estoque']) ?></p>
                        <?php if ($produto['quantidade_estoque'] >= 15) { ?>
                            <p class="em-estoque">Em estoque</p>
                        <?php } else { ?>
                            <p class="ultimas">Estoque baixo</p>
                        <?php } ?>

                        <?php if ($produto['pode_excluir']) { ?>
                            <div class="acoes">
                                <form method="POST" action="painel-admin.php">
                                    <input type="hidden" name="id_produto" value="<?= $produto['id_produto'] ?>">

                                    <button type="submit" name="excluir_produto">
                                        <img src="imagens-adim/Lixeira-perfil.png" alt="Excluir">
                                    </button>
                                </form>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

            </div>
        </main>
    </div>
</body>

</html>