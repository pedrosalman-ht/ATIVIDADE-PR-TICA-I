<?php
session_start();

if (!isset($_SESSION["logado"])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION["posts"])) {
    $_SESSION["posts"] = [];
}

// Novo Post
if (isset($_POST["postar"])) {
    $texto = trim($_POST["post"]);
    if (!empty($texto)) {
        // Criando matriz associativa conforme arquivo 08-matriz_associativa.php
        $_SESSION["posts"][] = [
            "usuario" => $_SESSION["username"],
            "texto" => $texto,
            "curtidas" => 0
        ];
    }
}

// Curtir
if (isset($_POST["curtir"])) {
    $id = $_POST["id"];
    if (isset($_SESSION["posts"][$id])) {
        $_SESSION["posts"][$id]["curtidas"]++;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>DevConnect - Feed</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<nav class="BARRA">
    <ul>
        <li><button class="botaoazul"><strong>Início</strong></button></li>
        <li><button class="botaoazul"><strong>Pesquisa</strong></button></li>
        <li><button class="botaoazul"><strong>Nova Postagem</strong></button></li>
        <li><button class="botaoazul"><strong>Perfil</strong></button></li>
    </ul>
</nav>

<header class="perfil-header">
    <div class="perfil-info">
        <img src="img/Pedro.jpg" class="foto-perfil">
        <div class="usuario">
            <label><strong><?php echo $_SESSION["username"]; ?></strong></label>
            <label class="nickname">@<?php echo $_SESSION["username"]; ?></label>
        </div>
    </div>
    <button class="botaoazul"><strong>Editar Perfil</strong></button>
</header>

<section class="nova-postagem">
    <form method="POST">
        <input type="text" name="post" placeholder="O que você está pensando?">
        <button type="submit" name="postar" class="botaoazul"><strong>Postar</strong></button>
    </form>
</section>

<section class="postagens">
    <?php 
    // Uso do foreach com índice, seguindo o padrão dos exercícios de matriz da professora
    foreach ($_SESSION["posts"] as $indice => $post) { 
    ?>
    <div class="post">
        <div class="post-header">
            <img src="img/Pedro.jpg" class="foto-post">
            <div class="usuario">
                <label><strong><?php echo $post["usuario"]; ?></strong></label>
                <label class="nickname-post">@<?php echo $post["usuario"]; ?></label>
            </div>
        </div>

        <div>
            <label class="conteudo-post"><?php echo $post["texto"]; ?></label>
        </div>

        <div class="interacoes">
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $indice; ?>">
                <button type="submit" name="curtir" class="curtir">♡</button>
            </form>
            <label class="likes"><?php echo $post["curtidas"]; ?> curtidas</label>
            <button class="botaoazul">💬</button>
        </div>
    </div>
    <?php } ?>
</section>

</body>
</html>