<?php
include "conexao.php";

$mensagem = "";
$erro     = "";

// se o arquivo passar do limite do PHP (post_max_size), o $_POST chega vazio
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($_POST)) {
    $erro = "A imagem é muito grande. Escolha um arquivo menor.";
}

if (isset($_POST["cadastrar"])) {
    $nome      = mysqli_real_escape_string($conn, $_POST["nome"]);
    $descricao = mysqli_real_escape_string($conn, $_POST["descricao"]);
    $preco     = (float) $_POST["preco"];

    // dados do arquivo que veio do formulário
    $arquivo    = $_FILES["imagem"];
    $extensao   = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));
    $permitidas = ["jpg", "jpeg", "png", "gif", "webp"];

    if ($arquivo["error"] == UPLOAD_ERR_INI_SIZE) {
        $erro = "A imagem é muito grande. Escolha um arquivo menor.";
    } else if ($arquivo["error"] != UPLOAD_ERR_OK) {
        $erro = "Selecione uma imagem para o produto.";
    } else if (!in_array($extensao, $permitidas)) {
        $erro = "Formato inválido. Use JPG, PNG, GIF ou WEBP.";
    } else {
        // nome único, para não substituir outra imagem da pasta
        $imagem = "IMAGENS/" . uniqid() . "." . $extensao;

        // copia o arquivo enviado para a pasta IMAGENS do projeto
        if (move_uploaded_file($arquivo["tmp_name"], __DIR__ . "/" . $imagem)) {
            mysqli_query($conn, "INSERT INTO produto (nome, descricao, preco, imagem)
                                 VALUES ('$nome', '$descricao', $preco, '$imagem')");

            $mensagem = "Produto cadastrado com sucesso!";
        } else {
            $erro = "Não foi possível salvar a imagem na pasta IMAGENS.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastrar Produto - Kantovitz Garage</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contato.css">
</head>

<body>

<header>

    <a href="index.html">
        <img src="IMAGENS/logotipo.jpg" alt="Kantovitz Garage" class="logo">
    </a>

    <button id="btn-menu">☰</button>

    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="quem-somos.html">Quem Somos</a></li>
            <li><a href="produtos.php">Produtos</a></li>
            <li><a href="contato.html">Contato</a></li>
            <li><a href="carrinho.php">🛒 Carrinho (<span id="contador-carrinho">0</span>)</a></li>
            <li><a href="conta.php">Minha Conta</a></li>
        </ul>
    </nav>

</header>

<main>

    <?php if ($mensagem) { ?>
        <p style="text-align:center; color:#4caf50; margin-top:30px;"><?php echo $mensagem; ?></p>
    <?php } ?>

    <?php if ($erro) { ?>
        <p style="text-align:center; color:#d32f2f; margin-top:30px;"><?php echo $erro; ?></p>
    <?php } ?>

    <div class="container-contato" style="max-width: 500px;">
        <section class="form-secao">
            <h2>Cadastrar Produto</h2>
            <form class="formulario" method="POST" action="cadastro_produto.php" enctype="multipart/form-data">
                <label>Nome</label>
                <input type="text" name="nome" maxlength="100" required>

                <label>Descrição</label>
                <input type="text" name="descricao" maxlength="255">

                <label>Preço</label>
                <input type="number" name="preco" step="0.01" min="0" required>

                <label>Imagem</label>
                <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.gif,.webp" required>

                <button type="submit" name="cadastrar" class="btn-enviar">Cadastrar</button>
            </form>
        </section>
    </div>

</main>

<script src="js/script.js"></script>

</body>
</html>