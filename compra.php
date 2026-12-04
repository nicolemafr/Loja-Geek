<?php
session_start();
require "./data/conexao.php";

$mensagem_erro = "";
$idUsuario = $_SESSION["usuario_id"] ?? 0;
$carrinho = $_SESSION["carrinho"] ?? [];
$pedido_finalizado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar_pedido'])) {
    $email = trim($_POST['email'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $cep = trim($_POST['cep'] ?? '');

    if (
        $email === '' ||
        $cpf === '' ||
        $nome === '' ||
        $telefone === '' ||
        $cep === ''
    ) {
        $mensagem_erro = "Preencha todos os campos!";
    } elseif (empty($carrinho)) {

        $mensagem_erro = "Seu carrinho está vazio!";
    } else {

        try {
            $conn->begin_transaction();

            $itensPedido = [];
            $subtotal = 0;

            foreach ($carrinho as $idProduto => $quantidade) {
                $idProduto = (int) $idProduto;
                $quantidade = (int) $quantidade;

                if ($idProduto <= 0 || $quantidade <= 0) {
                    throw new Exception("Produto ou quantidade inválida.");
                }

                $sqlProduto = "SELECT preco, quantidade_estoque FROM produtos WHERE id_produto = ? FOR UPDATE";
                $stmtProduto = $conn->prepare($sqlProduto);
                $stmtProduto->bind_param("i", $idProduto);
                $stmtProduto->execute();

                $resultado = $stmtProduto->get_result();
                $produto = $resultado->fetch_assoc();

                if (!$produto) {
                    throw new Exception("Um produto do carrinho não foi encontrado.");
                }

                if ($quantidade > $produto['quantidade_estoque']) {
                    throw new Exception("Estoque insuficiente para um dos produtos.");
                }

                $precoUnitario = (float) $produto['preco'];
                $subtotalItem = $precoUnitario * $quantidade;
                $subtotal += $subtotalItem;

                $itensPedido[] = [
                    'id_produto' => $idProduto,
                    'quantidade' => $quantidade,
                    'preco_unitario' => $precoUnitario,
                    'subtotal' => $subtotalItem
                ];
            }

            $entrega = 15.90;
            $total = $subtotal + $entrega;
            $sql = "INSERT INTO pedidos (id_usuario, preco_total, data_pedido) VALUES (?, ?, NOW())";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("id", $idUsuario, $total);
            $stmt->execute();
            $idPedido = $conn->insert_id;
            $sql2 = "INSERT INTO itens_pedido (id_pedido, id_produto, quantidade, preco_unitario, subtotal) VALUES (?, ?, ?, ?, ?)";
            $stmt2 = $conn->prepare($sql2);

            foreach ($itensPedido as $item) {

                $idProduto = $item['id_produto'];
                $quantidade = $item['quantidade'];
                $precoUnitario = $item['preco_unitario'];
                $subtotalItem = $item['subtotal'];

                $stmt2->bind_param(
                    "iiidd",
                    $idPedido,
                    $idProduto,
                    $quantidade,
                    $precoUnitario,
                    $subtotalItem
                );

                $stmt2->execute();

                $sql3 = "UPDATE produtos SET quantidade_estoque = quantidade_estoque - ? WHERE id_produto = ?";

                $stmt3 = $conn->prepare($sql3);
                $stmt3->bind_param("ii", $quantidade, $idProduto);
                $stmt3->execute();
            }

            $conn->commit();
            unset($_SESSION['carrinho']);

            $pedido_finalizado = true;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $mensagem_erro = "Não foi possível finalizar o pedido. Tente novamente.";
        } catch (Exception $e) {
            $conn->rollback();
            $mensagem_erro = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/compra.css">
    <title>Compra</title>
</head>

<body>
    <?php include "./view/header.php" ?>

    <img src="imagens/Fcarrinhoecompra.png" alt="" class="fundo">

    <form method="POST">
        <div class="body">
            <div class="identi">
                <h2>IDENTIFICAÇÃO</h2>

                <p>Usamos seus dados para processar seu pedido, enviar atualizações de entrega e ofertas, conforme a nossa Política de Privacidade.</p>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>CPF</label>
                <input type="text" name="cpf" required>
            </div>

            <div class="endetre">
                <h2>ENDEREÇO DE ENTREGA</h2>

                <label>Nome do destinatário</label>
                <input type="text" name="nome" required>

                <label>Telefone</label>
                <input type="text" name="telefone" required>

                <label>CEP</label>
                <input type="text" name="cep" required>

                <p class="cep">Não sabe seu CEP?</p>
            </div>
        </div>

        <div class="paga">
            <h2>PAGAMENTO</h2>

            <div class="option">
                <div class="bola"></div>

                <div>
                    <h1>PIX</h1>
                    <p>APROVAÇÃO IMEDIATA</p>
                </div>
            </div>

            <div class="politica">
                <div class="titulo-politica">
                    <h4>ANTES DE FINALIZAR</h4>
                    <h3>Políticas de compra</h3>
                </div>

                <div class="texto-container">
                    <div class="texto-caixa">
                        <img src="/imagens/relogio.png" alt="">
                        <div class="texto">
                            <p class="p-bold">Pagamento em até 30 minutos</p>
                            <p class="p-text">Após esse prazo, o pedido é cancelado automaticamente.</p>
                        </div>
                    </div>

                    <div class="texto-caixa">
                        <img src="/imagens/cadeado.png" alt="">
                        <div class="texto">
                            <p class="p-bold">Produto reservado após aprovação</p>
                            <p class="p-text">A separação começa assim que o Pix for confirmado.</p>
                        </div>
                    </div>

                    <div class="texto-caixa">
                        <img src="/imagens/re.png" alt="">
                        <div class="texto">
                            <p class="p-bold">Trocas em até 7 dias</p>
                            <p class="p-text">O item deve estar sem uso e em sua embalagem original.</p>
                        </div>
                    </div>

                    <div class="texto-caixa">
                        <img src="imagens/Check.png" alt="">
                        <div class="texto">
                            <p class="p-bold">Compra protegida.</p>
                            <p class="p-text">Seus dados são utilizados somente para processar o pedido.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="finalizar">
            <button id="btn-finalizar" type="submit" name="finalizar_pedido">
                FINALIZAR COMPRA
            </button>

            <img src="imagens/botao-editar.png" alt="">
        </div>
    </form>


    <div class="modal-pix <?= $pedido_finalizado ? 'isOpen' : '' ?>">
        <h1>O QR CODE FOI GERADO</h1>

        <div class="img">
            <img src="/imagens/qrcode.png" alt="">
        </div>

        <p class="p-modal">O código expirará em 30 minutos</p>
        <button id="btn-ok" class="btn-ok" type="button">
            <p>OK</p>
        </button>
    </div>

    <?php include "./view/footer.php" ?>

    <script src="./assets/modal-pix.js"></script>
</body>

</html>