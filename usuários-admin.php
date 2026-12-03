<?php
require "./data/conexao.php";
$sql = "Select * from usuarios";
$resultado = $conn->query($sql);
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['excluir_usuario'])) {
    $id = intval($_POST['id_usuario']);

    $sqlExcluir = "DELETE FROM usuarios WHERE id_usuario= ?";
    $stmt = $conn->prepare($sqlExcluir);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: usuários-admin.php");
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
    <link rel="stylesheet" href="css-adim/usuarios.css">
    <title>Usuários</title>
</head>

<body>
    <?php include "./view-adim/header-admin.php" ?>

    <div class="body">
        <div class="nav">
            <nav>
                <a href="painel-admin.php">Painel</a>
                <a class="selected" href="usuários-admin.php">Usuários</a>
                <a href="categorias-admin.php">Categorias</a>
                <a href="pedidos-admin.php">Pedidos</a>
                <a href="produtos-admin.php">Produtos</a>

                <a href="../logout.php" class="sair">Sair</a>
            </nav>
        </div>

        <main>
            <h1>GERENCIAR USUARIOS</h1>

            <div class="tabela">
                <div class="info">
                    <p class="id">ID</p>
                    <p>NOME</p>
                    <p>E-MAIL</p>
                    <p>TIPO</p>
                    <p class="del">DELETAR</p>
                </div>
                <?php for ($i = 0; $i < $resultado->num_rows; $i++) {
                    $usuario = $resultado->fetch_assoc();
                ?>
                    <a href="historico-admin.php?id=<?= ($usuario['id_usuario']) ?>" class="itens">
                        <p><?= htmlspecialchars($usuario['id_usuario']) ?></p>

                        <p><?= htmlspecialchars($usuario['nome']) ?></p>

                        <p><?= htmlspecialchars($usuario['email']) ?></p>

                        <?php if ($usuario['adm'] == 1) { ?>
                            <p class="tipo"> <span></span> Administrador</p>
                        <?php } else { ?>
                            <p>Usuário</p>
                        <?php } ?>

                        <form method="POST" action="usuários.php">
                            <input type="hidden" name="id_usuario" value="<?= $usuario['id_usuario'] ?>">

                            <button type="submit" name="excluir_usuario">
                                <img src="imagens-adim/Lixeira-perfil.png" alt="Excluir">
                            </button>
                        </form>
                    </a>
                <?php } ?>
            </div>
        </main>
    </div>
</body>

</html>