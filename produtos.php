<?php include "./data/conexao.php";
$sql = "Select * from produtos";

$sql2 = "select subcategorias.nome
from produtos
inner join subcategorias
on subcategorias.id_subcategoria = produtos.id_subcategoria";

$resultado = $conn->query($sql);
$resultado2 = $conn->query($sql2);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/produtos.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <title>Produto</title>
</head>

<body>
    <?php include "./view/header.php" ?>

    <div class="top">
        <nav>
            <p>MANGAS <img src="imagens/arrow_down.png" alt=""> </p>
            <p>VESTUÁRIO <img src="imagens/arrow_down.png" alt=""> </p>
            <p>DECORAÇÃO <img src="imagens/arrow_down.png" alt=""> </p>
            <p>FUNK POP <img src="imagens/arrow_down.png" alt=""> </p>
            <p>ACESSORIOS <img src="imagens/arrow_down.png" alt=""> </p>
            <p>CARTAS <img src="imagens/arrow_down.png" alt=""> </p>
            <p>COMISCS <img src="imagens/arrow_down.png" alt=""> </p>
            <p>UTENSILIOS <img src="imagens/arrow_down.png" alt=""> </p>
        </nav>
    </div>

    <div class="info-top">
        <div class="text">
            <h2>NAVEGUE</h2>
            <p>120 produtos encontrados</p>
        </div>
    </div>

    <div class="produtos">
        <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
            $produto = $resultado->fetch_assoc();
            $subcategoria = $resultado2->fetch_assoc();
        ?>

            <div class="produto">

                <a href="produto.php?id=<?= $produto['id_produto'] ?>">
                    <img src="<?= $produto['imagem'] ?>" alt="" class="img">
                    <h3><?= htmlspecialchars($produto['nome']) ?></h3>
                    <p><?= htmlspecialchars($subcategoria['nome']) ?></p>

                    <h2>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></h2>

                    <div class="info">

                        <?php if ($produto['quantidade_estoque'] > 0) { ?>
                            <p><span></span> Em estoque</p>
                        <?php } else { ?>
                            <p>Sem estoque</p>
                        <?php } ?>
                </a>
                <form method="POST" action="adicionar-carrinho.php">

                    <input type="hidden" name="id_produto"
                        value="<?= $produto['id_produto'] ?>">

                    <input type="hidden" name="quantidade" value="1">

                    <button type="submit" name="adicionar_produto" class="BtnCarrinho">
                        <img src="imagens/Carrinho 2.png" alt="Carrinho">
                    </button>

                </form>

            </div>
    </div>
<?php } ?>

</div>


<?php include "./view/footer.php" ?>
<script src="./assets/carrinho.js"></script>
</body>

</html>