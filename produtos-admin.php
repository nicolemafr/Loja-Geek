<?php
require "./data/conexao.php";

$busca = $_GET['busca'] ?? '';
$categoriaFiltro = $_GET['categoria'] ?? '';

$sql = "SELECT produtos.*,
        categorias.nome AS categoria,
        NOT EXISTS (
            SELECT 1
            FROM itens_pedido
            WHERE itens_pedido.id_produto = produtos.id_produto
        ) AS pode_excluir
        FROM produtos
        INNER JOIN categorias
        ON categorias.id_categoria = produtos.id_categoria
        WHERE 1=1";

$params = [];
$types = "";

if (!empty($busca)) {
    $sql .= " AND produtos.nome LIKE ?";
    $pesquisa = "%$busca%";
    $params[] = $pesquisa;
    $types .= "s";
}

if (!empty($categoriaFiltro) && $categoriaFiltro != 'none') {
    $sql .= " AND produtos.id_categoria = ?";
    $params[] = $categoriaFiltro;
    $types .= "i";
}

$sql .= " ORDER BY produtos.id_produto DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$resultado = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['excluir_produto'])) {
    $id = intval($_POST['id_produto']);

    $sqlExcluir = "DELETE FROM produtos WHERE id_produto = ?";
    $stmt = $conn->prepare($sqlExcluir);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: produtos-admin.php");
        exit;
    }
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['adicionar_produto'])) {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = str_replace(',', '.', $_POST['preco']);
    $estoque = filter_var($_POST['quantidade_estoque'], FILTER_VALIDATE_INT);
    $id_categoria = filter_var($_POST['id_categoria'], FILTER_VALIDATE_INT);
    $id_subcategoria = filter_var($_POST['id_subcategoria'], FILTER_VALIDATE_INT);
    $imagem = "";

    try {
        if (
            $nome === "" ||
            !is_numeric($preco) ||
            $preco < 0 ||
            $estoque === false ||
            $estoque < 0 ||
            $id_categoria === false ||
            $id_subcategoria === false
        ) {
            throw new Exception("Preencha todos os campos corretamente.");
        }

        $sqlVerificar = "SELECT id_subcategoria FROM subcategorias WHERE id_subcategoria = ? AND id_categoria = ?";
        $stmtVerificar = $conn->prepare($sqlVerificar);
        $stmtVerificar->bind_param("ii", $id_subcategoria, $id_categoria);
        $stmtVerificar->execute();
        $stmtVerificar->store_result();

        if ($stmtVerificar->num_rows === 0) {
            throw new Exception("Categoria ou subcategoria inválida.");
        }

        if ($_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Erro ao enviar a imagem.");
            }

            if ($_FILES['imagem']['size'] > 5 * 1024 * 1024) {
                throw new Exception("A imagem deve ter no máximo 5 MB.");
            }

            $tiposPermitidos = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $infoImagem = getimagesize($_FILES['imagem']['tmp_name']);

            if ($infoImagem === false) {
                throw new Exception("O arquivo enviado não é uma imagem válida.");
            }

            $tipo = $infoImagem['mime'];

            if (!isset($tiposPermitidos[$tipo])) {
                throw new Exception("Formato de imagem não permitido.");
            }

            $pasta = __DIR__ . "/uploads/";

            if (!is_dir($pasta)) {
                mkdir($pasta, 0775, true);
            }

            $nomeImagem = bin2hex(random_bytes(16)) . "." . $tiposPermitidos[$tipo];

            if (!move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta . $nomeImagem)) {
                throw new Exception("Não foi possível salvar a imagem.");
            }

            $imagem = "uploads/" . $nomeImagem;
        }

        $sql = "INSERT INTO produtos (nome, descricao, preco, quantidade_estoque, imagem, id_categoria, id_subcategoria) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssdisii",
            $nome,
            $descricao,
            $preco,
            $estoque,
            $imagem,
            $id_categoria,
            $id_subcategoria
        );
        $stmt->execute();

        header("Location: " . $_SERVER['PHP_SELF'] . "?sucesso=1");
        exit;
    } catch (Throwable $e) {
        if ($imagem !== "" && file_exists(__DIR__ . "/" . $imagem)) {
            unlink(__DIR__ . "/" . $imagem);
        }
        $erro = $e->getMessage();
    }
}

$categorias = $conn->query("SELECT * FROM categorias ORDER BY nome");
$subcategorias = $conn->query("SELECT * FROM subcategorias ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css-adim/header-adim.css">
    <link rel="stylesheet" href="css-adim/produtos.css">
    <title>Produtos</title>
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
                <a class="selected" href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1>GERENCIAR PRODUTOS</h1>

            <section>
                <div class="itens">
                    <div class="filtro">
                        <form action="" method="GET">
                            <input
                                type="text"
                                name="busca"
                                id="busca"
                                placeholder="Buscar produtos..."
                                value="<?= htmlspecialchars($busca) ?>">

                            <select
                                id="filtro"
                                name="categoria"
                                onchange="this.form.submit()">
                                <option value="none">
                                    Todas as categorias
                                </option>

                                <?php
                                $categoriasFiltro = $conn->query(
                                    "SELECT * FROM categorias ORDER BY nome"
                                );

                                while ($cat = $categoriasFiltro->fetch_assoc()) {
                                ?>
                                    <option
                                        value="<?= $cat['id_categoria'] ?>"
                                        <?= $categoriaFiltro == $cat['id_categoria'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['nome']) ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </form>
                    </div>

                    <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
                        $produto = $resultado->fetch_assoc(); ?>
                        <div class="item">
                            <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="">

                            <div class="desc">
                                <span><?= htmlspecialchars($produto['nome']) ?></span>
                                <p><?= htmlspecialchars($produto['categoria']) ?></p>
                            </div>

                            <p class="valor">R$<?= htmlspecialchars($produto['preco']) ?></p>

                            <?php if ($produto['pode_excluir']) { ?>
                                <div class="acoes">
                                    <form method="POST" action="produtos-admin.php">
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

                <div class="adicionar">
                    <div class="top">
                        <h2>+ ADICIONAR PRODUTO</h2>
                    </div>

                    <form class="form-produto" method="POST" enctype="multipart/form-data">
                        <div class="pt1">
                            <div class="arrasta">
                                <label for="imagem">IMAGEM DO PRODUTO</label>
                                <input type="file" name="imagem" id="imagem" accept="image/png, image/jpeg, image/webp">
                            </div>

                            <div class="inputs">

                                <label for="nome">NOME DO PRODUTO</label>
                                <input type="text" name="nome" id="nome" required>

                                <label for="categoria">CATEGORIA</label>

                                <select id="categoria" name="id_categoria" required>
                                    <option value="">Selecione</option>

                                    <?php while ($categoria = $categorias->fetch_assoc()) { ?>
                                        <option value="<?= $categoria['id_categoria'] ?>">
                                            <?= htmlspecialchars($categoria['nome']) ?>
                                        </option>
                                    <?php } ?>

                                </select>

                                <label for="subcategoria">SUBCATEGORIA</label>

                                <select id="subcategoria" name="id_subcategoria" required disabled>
                                    <option value="">Selecione uma categoria primeiro</option>

                                    <?php while ($subcategoria = $subcategorias->fetch_assoc()) { ?>
                                        <option
                                            value="<?= $subcategoria['id_subcategoria'] ?>"
                                            data-categoria="<?= $subcategoria['id_categoria'] ?>">

                                            <?= htmlspecialchars($subcategoria['nome']) ?>

                                        </option>
                                    <?php } ?>

                                </select>

                                <label for="preco">PREÇO (R$)</label>
                                <input type="number" name="preco" id="preco" min="0" step="0.01" required>

                            </div>

                        </div>

                        <div class="pt2">

                            <label for="descricao">DESCRIÇÃO</label>
                            <textarea name="descricao" id="descricao" rows="4"></textarea>

                            <label for="estoque">ESTOQUE</label>
                            <input type="number" name="quantidade_estoque" id="estoque" min="0" required>

                        </div>

                        <div class="botao">

                            <button type="reset" class="cancela">
                                <img src="imagens-adim/Coval.png" alt="">
                                CANCELAR
                            </button>

                            <button type="submit" name="adicionar_produto">
                                ADICIONAR PRODUTO
                            </button>

                        </div>

                    </form>

                    <?php if ($erro !== "") { ?>
                        <p class="erro"><?= htmlspecialchars($erro) ?></p>
                    <?php } ?>

                    <?php if (isset($_GET['sucesso'])) { ?>
                        <p class="sucesso">Produto cadastrado com sucesso!</p>
                    <?php } ?>
                </div>
            </section>
        </main>
    </div>

    <script>
        const categoria = document.getElementById("categoria");
        const subcategoria = document.getElementById("subcategoria");

        categoria.addEventListener("change", function() {

            const idCategoria = this.value;

            subcategoria.value = "";

            subcategoria.disabled = !idCategoria;

            const opcoes = subcategoria.querySelectorAll("option");

            opcoes.forEach(function(opcao) {

                if (opcao.value === "") {
                    return;
                }

                const corresponde = opcao.dataset.categoria === idCategoria;

                opcao.hidden = !corresponde;
                opcao.disabled = !corresponde;

            });

            subcategoria.options[0].text = idCategoria ?
                "Selecione" :
                "Selecione uma categoria primeiro";

        });
    </script>
</body>

</html>