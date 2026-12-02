<?php
require "./data/conexao.php";
session_start();
$mensagem_erro = "";
$avatarAtual = $_SESSION["usuario_avatar"] ?? "./imagens/avatar11.png";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION["usuario_id"];
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $avatar = $_POST['avatar'] ?? './imagens/avatar11.png';

    if ($nome == '' || $email == '' || $senha == '') {
        $mensagem_erro = 'Preencha todos os campos';
    } else {
        $sql = "UPDATE usuarios SET nome = ?, email = ?, senha = ?, avatar = ? WHERE id_usuario = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $email, $senha, $avatar, $id);

        try {
            $stmt->execute();
            $_SESSION["usuario_nome"] = $nome;
            $_SESSION["usuario_avatar"] = $avatar;
            header("Location: home.php");
            exit;

        } catch (mysqli_sql_exception $e) {
            $mensagem_erro = $e->getCode() === 1062 ? "Email já cadastrado" : "Erro ao atualizar";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/header.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="./css/home.css">
    <link rel="stylesheet" href="./css/editar-Perfil.css">

    <title>Editar Perfil</title>
</head>

<body>
    <?php include("./view/header.php") ?>

    <div class="editar-container">

        <div class="formulario-editar">
            <div class="foto-form">
                <img src="./imagens/Fundo-Perfil1.png" alt="">
                <img class="avatarzinho" src="<?= htmlspecialchars($avatarAtual) ?>" alt="">
                <a class="lixeira" href="logout.php"><img src="./imagens/Lixeira-perfil.png" alt=""></a>
            </div>

            <form method="POST">

                <input type="hidden" name="avatar" id="avatarSelecionado">


                <label for="">MUDAR NOME</label>
                <input placeholder="Altere aqui o seu nome" type="text" name="nome" id="nome" required>
                <label for="">MUDAR EMAIL</label>
                <input placeholder="Altere aqui o seu email" type="email" name="email" id="email" required>
                <label for="">MUDAR SENHA</label>
                <input placeholder="Altere aqui sua senha" type="password" name="senha" id="senha" required>

                <div class="btn-editar">
                    <button type="submit" class="btn-alterar"> ALTERAR </button>
                </div>
            </form>

        </div>


        <div class="avatar-editar">

            <div id="avatar1" class="fotos-perfil">
                <img class="avatar" src="./imagens/avatar1.png" alt="">
                <img class="avatar" src="./imagens/avatar2.png" alt="">
                <img class="avatar" src="./imagens/avatar3.png" alt="">
                <img class="avatar" src="./imagens/avatar4.png" alt="">
                <img class="avatar" src="./imagens/avatar5.png" alt="">
                <img class="avatar" src="./imagens/avatar6.png" alt="">
                <img class="avatar" src="./imagens/avatar7.png" alt="">
                <img class="avatar" src="./imagens/avatar8.png" alt="">
                <img class="avatar" src="./imagens/avatar9.png" alt="">
                <img class="avatar" src="./imagens/avatar10.png" alt="">
                <img class="avatar" src="./imagens/avatar11.png" alt="">
                <img class="avatar" src="./imagens/avatar12.png" alt="">
                <img class="avatar" src="./imagens/avatar13.png" alt="">
                <img class="avatar" src="./imagens/avatar14.png" alt="">
                <img class="avatar" src="./imagens/avatar15.png" alt="">
                <img class="avatar" src="./imagens/avatar16.png" alt="">
            </div>
            <div id="avatar2" class="fotos-perfil">
                <img class="avatar" src="./imagens/avatar17.png" alt="">
                <img class="avatar" src="./imagens/avatar18.png" alt="">
                <img class="avatar" src="./imagens/avatar19.png" alt="">
                <img class="avatar" src="./imagens/avatar20.png" alt="">
                <img class="avatar" src="./imagens/avatar21.png" alt="">
                <img class="avatar" src="./imagens/avatar22.png" alt="">
                <img class="avatar" src="./imagens/avatar23.png" alt="">
                <img class="avatar" src="./imagens/avatar24.png" alt="">
                <img class="avatar" src="./imagens/avatar25.png" alt="">
                <img class="avatar" src="./imagens/avatar26.png" alt="">
                <img class="avatar" src="./imagens/avatar27.png" alt="">
                <img class="avatar" src="./imagens/avatar15.png" alt="">
                <img class="avatar" src="./imagens/avatar11.png" alt="">
                <img class="avatar" src="./imagens/avatar8.png" alt="">
                <img class="avatar" src="./imagens/avatar4.png" alt="">
                <img class="avatar" src="./imagens/avatar25.png" alt="">
            </div>

            <div class="btn-session">
                <button type="button" class="btn-alterar ativo" id="btn1">1</button>
                <button type="button" class="btn-alterar" id="btn2">2</button>
            </div>


        </div>


    </div>

    <?php include("./view/footer.php") ?>

    <script src="./assets/avatar-page.js"></script>
</body>

</html>