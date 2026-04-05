<?php
session_start();

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $encontrado = false;

    // verifica se existe usuários cadastrados na sessão
    if (!empty($_SESSION["usuarios"])) {

        for ($i = 0; $i < count($_SESSION["usuarios"]); $i++) {

            if (
                $_SESSION["usuarios"][$i]["email"] == $email &&
                $_SESSION["usuarios"][$i]["senha"] == $senha
            ) {

                // login correto
                $_SESSION["logado"] = true;

                // guarda dados do usuário
                $_SESSION["usuario"] = $_SESSION["usuarios"][$i];
                $_SESSION["username"] = $_SESSION["usuarios"][$i]["username"];

                $encontrado = true;
                break;
            }
        }
    }

    if ($encontrado) {
        header("Location: feed.php");
        exit();
    } else {
        $erro = "Login inválido";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>Login</h2>

        <?php if ($erro != "") { ?>
            <p class="erro"><?php echo $erro; ?></p>
        <?php } ?>

        <form method="POST">

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Senha</label>
            <input type="password" name="senha" required>

            <button type="submit">Entrar</button>

        </form>

        <br>

        <p>Não tem conta? <a href="cadastro.php">Cadastrar</a></p>

    </div>

</div>

</body>
</html>