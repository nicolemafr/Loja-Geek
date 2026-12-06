<?php
require "./data/conexao.php";

$busca = $_GET['busca'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT pedidos.*, usuarios.nome FROM pedidos INNER JOIN usuarios ON pedidos.id_usuario = usuarios.id_usuario WHERE 1=1";

$params = [];
$types = "";

if (!empty($busca)) {
    $sql .= " AND (
        CAST(pedidos.id_pedido AS CHAR) LIKE ?
        OR usuarios.nome LIKE ?
    )";

    $pesquisa = "%$busca%";

    $params[] = $pesquisa;
    $params[] = $pesquisa;
    $types .= "ss";
}

if (!empty($status) && $status != 'none') {
    $sql .= " AND pedidos.status = ?";

    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY pedidos.id_pedido DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css-adim/header-adim.css">
    <link rel="stylesheet" href="css-adim/pedidos.css">
    <title>Pedidos</title>
</head>

<body>
    <?php include "./view-adim/header-admin.php" ?>

    <div class="body">
        <div class="nav">
            <nav>
                <a href="painel-admin.php">Painel</a>
                <a href="usuários-admin.php">Usuários</a>
                <a href="categorias-admin.php">Categorias</a>
                <a class="selected" href="pedidos-admin.php">Pedidos</a>
                <a href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1>GERENCIAR PEDIDOS</h1>

            <div class="filtro">
                <form action="" method="GET">

                    <input
                        type="text"
                        name="busca"
                        id="busca"
                        placeholder="Buscar pedido ou usuário..."
                        value="<?= htmlspecialchars($busca) ?>"
                        autocomplete="off">

                    <select id="filtro" name="status" onchange="this.form.submit()">
                        <option value="none" <?= $status == 'none' || $status == '' ? 'selected' : '' ?>>
                            Todos os status
                        </option>

                        <option value="pendente" <?= $status == 'pendente' ? 'selected' : '' ?>>
                            Pendente
                        </option>

                        <option value="pago" <?= $status == 'pago' ? 'selected' : '' ?>>
                            Pago
                        </option>

                        <option value="entregue" <?= $status == 'entregue' ? 'selected' : '' ?>>
                            Entregue
                        </option>

                        <option value="enviado" <?= $status == 'enviado' ? 'selected' : '' ?>>
                            Em trânsito
                        </option>

                        <option value="processando" <?= $status == 'processando' ? 'selected' : '' ?>>
                            Processando
                        </option>

                        <option value="cancelado" <?= $status == 'cancelado' ? 'selected' : '' ?>>
                            Cancelado
                        </option>
                    </select>
                </form>
            </div>

            <div class="tabela">
                <div class="info">
                    <p class="NP">N° DO PEDIDO</p>
                    <p>USUÁRIO</p>
                    <p>DATA E HORA</p>
                    <p>TOTAL</p>
                    <p>STATUS</p>
                    <p>EDITAR</p>
                </div>

                <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
                    $pedido = $resultado->fetch_assoc(); ?>
                    <div class="itens">
                        <p><?= htmlspecialchars($pedido['id_pedido']) ?></p>

                        <p class="nome"><?= htmlspecialchars($pedido['nome']) ?></p>

                        <p class="data"><?= htmlspecialchars($pedido['data_pedido']) ?></p>

                        <p class="total">R$<?= htmlspecialchars($pedido['preco_total']) ?></p>

                        <p class="status"><?= htmlspecialchars($pedido['status']) ?></p>

                        <button type="button" class="editar" data-id="<?= $pedido['id_pedido'] ?>" data-status="<?= htmlspecialchars($pedido['status']) ?>"> <img src="imagens-adim/Caneta-Editar.png" alt="Editar"> </button>
                    </div>
                <?php } ?>

            </div>
        </main>
    </div>

    <div class="modal" id="modalEditar">
        <div class="modal-conteudo">
            <button type="button" class="fechar" id="fecharModal">
                &times;
            </button>

            <h2>EDITAR PEDIDO</h2>

            <form action="atualizar-pedido.php" method="POST">
                <input type="hidden" name="id_pedido" id="idPedido">

                <label>Status do pedido</label>
                <select name="status" id="statusPedido" required>
                    <option value="pendente">Pendente</option>
                    <option value="processando">Processando</option>
                    <option value="enviado">Enviado</option>
                    <option value="pago">Pago</option>
                    <option value="entregue">Entregue</option>
                    <option value="cancelado">Cancelado</option>
                </select>

                <button type="submit" class="salvar">
                    SALVAR ALTERAÇÕES
                </button>
            </form>
        </div>
    </div>

    <script src="./assets/pedido-modal.js"></script>
</body>

</html>