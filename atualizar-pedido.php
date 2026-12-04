<?php
require "./data/conexao.php";

$idPedido = intval($_POST['id_pedido'] ?? 0);
$status = $_POST['status'] ?? '';
$statusPermitidos = [
    'pendente',
    'processando',
    'enviado',
    'entregue',
    'pago',
    'cancelado'
];

if ($idPedido > 0 && in_array($status, $statusPermitidos, true)) {
    $sql = "UPDATE pedidos SET status = ? WHERE id_pedido = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $idPedido);
    $stmt->execute();

}

header("Location: pedidos-admin.php");
exit;
?>