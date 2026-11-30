<?php
require "./data/conexao.php";

$pesquisa = trim($_GET['pesquisa'] ?? '');

$resultado = null;

if ($pesquisa !== '') {
    $sql = "SELECT produtos.*, categorias.nome AS categoria FROM produtos INNER JOIN categorias ON categorias.id_categoria = produtos.id_categoria WHERE produtos.nome LIKE ? OR categorias.nome LIKE ?";

    $stmt = $conn->prepare($sql);
    $termo = "%" . $pesquisa . "%";
    $stmt->bind_param("ss", $termo, $termo);
    $stmt->execute();
    $resultado = $stmt->get_result();
}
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
        <div class="filtro">
            <h2>CATEGORIAS</h2>
            <p class="selected">Todos</p>
            <p>Colecionáveis</p>
            <p>Vestuário</p>
            <p>Acessórios</p>
            <p>Decoração</p>
            <p>Games</p>

            <div class="Fpreco">
                <h2>Preço</h2>

                <div class="range-container">
                    <input
                        type="range"
                        name="preco"
                        id="preco"
                        min="0"
                        max="500"
                        step="5"
                        value="0">
                </div>

                <div class="valores">
                    <span>R$ 0</span>
                    <span>R$ 500</span>
                </div>
            </div>
        </div>

        <section>
            <div class="info-top">
                <div class="text">
                    <h2>NAVEGUE</h2>
                    <p>120 produtos encontrados</p>
                </div>

                <div class="filtro2">
                    Ordenar por:
                    <select id="categoria" name="categoria">
                        <option value="none">Selecione...</option>
                        <option value="funko pop">Funko Pop</option>
                        <option value="mangás">Mangás</option>
                        <option value="vestuário">Vestuário</option>
                        <option value="decoração">Decoração</option>
                        <option value="utensílios">Utensílios</option>
                        <option value="comics">Comics</option>
                        <option value="cartas">Cartas</option>
                        <option value="acessórios">Acessórios</option>
                    </select>
                </div>
            </div>

            <div class="produtos">

                <?php if ($resultado && $resultado->num_rows > 0) { ?>

                    <?php while ($produto = $resultado->fetch_assoc()) { ?>
                        <div class="produto">
                            <img src="<?= htmlspecialchars($produto['imagem2']) ?>" alt="">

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

                                <img src="imagens/Carrinho 2.png" alt="Carrinho">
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

            <div class="numeracao">
                <p class="selected">1</p>
                <p>2</p>
                <p>3</p>
                <p>...</p>
            </div>
        </section>
    </div>
    <?php include "./view/footer.php" ?>
</body>

</html>