<?php
require "./data/conexao.php";
$pesquisa = trim($_GET['pesquisa'] ?? '');
$categoria = trim($_GET['categoria'] ?? '');
$preco = isset($_GET['preco']) ? (float) $_GET['preco'] : 500;
$termo = "%" . $pesquisa . "%";

$sql = "SELECT produtos.*, categorias.nome AS categoria, subcategorias.nome AS subcategoria FROM produtos INNER JOIN categorias ON categorias.id_categoria = produtos.id_categoria LEFT JOIN subcategorias  ON subcategorias.id_subcategoria = produtos.id_subcategoria WHERE ( produtos.nome LIKE ? OR categorias.nome LIKE ? OR subcategorias.nome LIKE ? ) AND (? = '' OR categorias.nome = ?) AND produtos.preco <= ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssd",
    $termo,
    $termo,
    $termo,
    $categoria,
    $categoria,
    $preco
);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/produtopesquisa.css">
    <title>Produto-Barra de Pesquisa</title>
</head>

<body>
    <?php include "./view/header.php" ?>

    <div class="body">
        <form class="filtro" id="formFiltro" method="GET" action="produtospesquisa.php">

            <input type="hidden" name="pesquisa"
                value="<?= htmlspecialchars($pesquisa) ?>">

            <input type="hidden" name="categoria" id="categoria"
                value="<?= htmlspecialchars($categoria) ?>">

            <h2>CATEGORIAS</h2>

            <button type="button"
                class="<?= $categoria == '' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('')">
                Todos
            </button>

            <button type="button"
                class="<?= $categoria == 'Cartas' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Cartas')">
                Cartas
            </button>

            <button type="button"
                class="<?= $categoria == 'Comics' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Comics')">
                Comics
            </button>

            <button type="button"
                class="<?= $categoria == 'Utensílios' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Utensílios')">
                Utensílios
            </button>

            <button type="button"
                class="<?= $categoria == 'Mangás' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Mangás')">
                Mangás
            </button>

            <button type="button"
                class="<?= $categoria == 'Funko Pop' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Funko Pop')">
                Funko Pop
            </button>

            <button type="button"
                class="<?= $categoria == 'Vestuário' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Vestuário')">
                Vestuário
            </button>

            <button type="button"
                class="<?= $categoria == 'Acessórios' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Acessórios')">
                Acessórios
            </button>

            <button type="button"
                class="<?= $categoria == 'Decoração' ? 'selected' : '' ?>"
                onclick="filtrarCategoria('Decoração')">
                Decoração
            </button>

            <div class="Fpreco">
                <h2>Preço</h2>

                <div class="range-container">
                    <input type="range" name="preco" id="preco"
                        min="0" max="500" step="5"
                        value="<?= $preco ?>">
                </div>

                <div class="valores">
                    <span>R$ 0</span>
                    <span id="valorAtual">R$ <?= number_format($preco, 2, ',', '.') ?></span>
                </div>
            </div>

            <button type="submit" class="Fpreco2">Filtrar preço</button>

        </form>

        <section>
            <div class="info-top">
                <div class="text">
                    <h2>NAVEGUE</h2>
                    <p>120 produtos encontrados</p>
                </div>
            </div>

            <div class="produtos">

                <?php if ($resultado && $resultado->num_rows > 0) { ?>

                    <?php while ($produto = $resultado->fetch_assoc()) { ?>
                        <div class="produto">
                            <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="" class="img">

                            <h3><?= htmlspecialchars($produto['nome']) ?></h3>

                            <p><?= htmlspecialchars($produto['categoria'] ?? '') ?></p>

                            <h2>
                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </h2>

                            <div class="info">
                                <?php if ($produto['quantidade_estoque'] > 0) { ?>
                                    <p><span></span> Em estoque</p>
                                <?php } else { ?>
                                    <p><span></span> Esgotado</p>
                                <?php } ?>

                                <form method="POST" action="adicionar-carrinho.php">
                                    <input type="hidden" name="id_produto" value="<?= $produto['id_produto'] ?>">
                                    <input type="hidden" name="quantidade" value="1">

                                    <button type="submit" name="adicionar_produto" class="BtnCarrinho" <?= $produto['quantidade_estoque'] <= 0 ? 'disabled' : '' ?>>
                                        <img src="imagens/Carrinho 2.png" alt="Carrinho">
                                    </button>

                                </form>
                            </div>
                        </div>
                    <?php } ?>

                <?php } else { ?>

                    <div class="sem-resultados">
                        <h2>Nada encontrado!</h2>
                        <p>Não encontramos produtos com esse nome.</p>
                    </div>

                <?php } ?>
            </div>
        </section>
    </div>

    <?php include "./view/footer.php" ?>

    <script src="./assets/carrinho.js"></script>
    <script>
        function filtrarCategoria(categoria) {
            document.getElementById("categoria").value = categoria;
            document.getElementById("formFiltro").submit();
        }
    </script>
</body>

</html>