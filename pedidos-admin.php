<?php
require "./data/conexao.php";
$sql = "select pedidos.*, usuarios.nome from pedidos inner join usuarios on pedidos.id_usuario = usuarios.id_usuario";
$resultado = $conn->query($sql);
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
                <form action="">
                    <input type="text" name="" id="" placeholder="Buscar pedido, usuário ou produto...">
                </form>

                <select id="filtro" name="flitro">
                    <option value="none">Todos os status</option>
                    <option value="entrege">Entregue</option>
                    <option value="em trânsito">Em trânsito</option>
                    <option value="processando">Processando</option>
                    <option value="cancelado">Cancelado</option>
                </select>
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