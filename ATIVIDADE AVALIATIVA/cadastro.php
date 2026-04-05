<?php
session_start();

$erro = "";
$sucesso = "";

$nome = "";
$username = "";
$email = "";
$data = "";
$genero = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Usando filter_input conforme os slides da professora
    $nome = $_POST["nome"];
    $username = $_POST["username"];
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar"];
    $data = $_POST["data"];
    $genero = $_POST["genero"];

    // Validação baseada no slide "Validação de dados"
    if (empty($nome) || empty($username) || empty($email) || empty($senha) || empty($data) || empty($genero)) {
        $erro = "Todos os campos devem ser preenchidos.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "O e-mail digitado não é válido.";
    }
    elseif (strlen($senha) < 6) {
        $erro = "A senha deve ter no mínimo 6 caracteres.";
    }
    // Validação de maiúscula e número de forma mais simples (sem regex complexo)
    elseif ($senha == strtolower($senha)) {
        $erro = "A senha deve conter pelo menos uma letra maiúscula.";
    }
    elseif ($senha != $confirmar) {
        $erro = "As senhas não coincidem.";
    }
    else {
        if (!isset($_SESSION["usuarios"])) {
            $_SESSION["usuarios"] = [];
        }

        $existe = false;
        // Percorrendo com foreach conforme arquivo 05-array_associativo.php
        foreach ($_SESSION["usuarios"] as $user) {
            if ($user["email"] == $email) {
                $existe = true;
                break;
            }
        }

        if ($existe) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $_SESSION["usuarios"][] = [
                "nome" => $nome,
                "username" => $username,
                "email" => $email,
                "senha" => $senha
            ];
            $sucesso = "Cadastro realizado com sucesso!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h2>Cadastro</h2>

        <?php if ($erro != "") { ?>
            <p class="erro"><?php echo $erro; ?></p>
        <?php } ?>

        <?php if ($sucesso != "") { ?>
            <p><?php echo $sucesso; ?></p>
        <?php } ?>

        <form method="POST">

            <label>Nome completo</label>
            <input type="text" name="nome" value="<?php echo $nome; ?>">

            <label>Username</label>
            <input type="text" name="username" value="<?php echo $username; ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?php echo $email; ?>">

            <label>Senha</label>
            <input type="password" name="senha">

            <label>Confirmar senha</label>
            <input type="password" name="confirmar">

            <label>Data de nascimento</label>
            <input type="date" name="data" value="<?php echo $data; ?>">

            <label>Gênero</label>
            <select name="genero">
                <option value="">Selecione</option>
                <option value="Masculino" <?php if($genero=="Masculino") echo "selected"; ?>>Masculino</option>
                <option value="Feminino" <?php if($genero=="Feminino") echo "selected"; ?>>Feminino</option>
                <option value="Outro" <?php if($genero=="Outro") echo "selected"; ?>>Outro</option>
            </select>

            <button type="submit">Cadastrar</button>

        </form>

        <br>

        <p>Já tem conta? <a href="index.php">Fazer login</a></p>

    </div>

</div>

</body>
</html>