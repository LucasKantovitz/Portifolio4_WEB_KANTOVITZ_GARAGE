<?php
include "conexao.php";

$mensagem = "";
$erro     = "";

$codprod = (int) ($_GET["codprod"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($_POST)) {
    $erro = "A imagem é muito grande. Escolha um arquivo menor.";
}

if (isset($_POST["alterar"])) {
    $nome      = mysqli_real_escape_string($conn, $_POST["nome"]);
    $descricao = mysqli_real_escape_string($conn, $_POST["descricao"]);
    $preco     = (float) $_POST["preco"];

    // a imagem é opcional: se não escolher outra, fica a mesma
    $arquivo = $_FILES["imagem"] ?? null;

    if (!$arquivo || $arquivo["error"] == UPLOAD_ERR_NO_FILE) {
        mysqli_query($conn, "UPDATE produto SET nome = '$nome', descricao = '$descricao', preco = $preco
                             WHERE codprod = $codprod");
        $mensagem = "Produto alterado com sucesso!";
    } else {
        $extensao   = strtolower(pathinfo($arquivo["name"], PATHINFO_EXTENSION));
        $permitidas = ["jpg", "jpeg", "png", "gif", "webp"];

        if ($arquivo["error"] == UPLOAD_ERR_INI_SIZE) {
            $erro = "A imagem é muito grande. Escolha um arquivo menor.";
        } else if ($arquivo["error"] != UPLOAD_ERR_OK) {
            $erro = "Não foi possível enviar a imagem.";
        } else if (!in_array($extensao, $permitidas)) {
            $erro = "Formato inválido. Use JPG, PNG, GIF ou WEBP.";
        } else {
            $imagem = "IMAGENS/" . uniqid() . "." . $extensao;

            if (move_uploaded_file($arquivo["tmp_name"], __DIR__ . "/" . $imagem)) {
                mysqli_query($conn, "UPDATE produto SET nome = '$nome', descricao = '$descricao', preco = $preco, imagem = '$imagem'
                                     WHERE codprod = $codprod");
                $mensagem = "Produto alterado com sucesso!";
            } else {
                $erro = "Não foi possível salvar a imagem na pasta IMAGENS.";
            }
        }
    }
}

$resultado = mysqli_query($conn, "SELECT * FROM produto WHERE codprod = $codprod");
$produto   = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alterar Produto - Kantovitz Garage</title>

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

            <?php if (!$produto) { ?>
                <h2>Produto não encontrado</h2>
                <p><a href="consulta_produto.php" style="color:#d32f2f;">Voltar para a consulta</a></p>
            <?php } else { ?>
                <h2>Alterar Produto</h2>
                <form class="formulario" method="POST" action="alterar_produto.php?codprod=<?php echo $produto["codprod"]; ?>" enctype="multipart/form-data">
                    <label>Código</label>
                    <input type="text" value="<?php echo $produto["codprod"]; ?>" disabled>

                    <label>Nome</label>
                    <input type="text" name="nome" maxlength="100" value="<?php echo htmlspecialchars($produto["nome"]); ?>" required>

                    <label>Descrição</label>
                    <input type="text" name="descricao" maxlength="255" value="<?php echo htmlspecialchars($produto["descricao"]); ?>">

                    <label>Preço</label>
                    <input type="number" name="preco" step="0.01" min="0" value="<?php echo $produto["preco"]; ?>" required>

                    <label>Imagem atual</label>
                    <img src="<?php echo $produto["imagem"]; ?>" alt="" style="width:100%; max-height:200px; object-fit:cover; border-radius:5px; margin-bottom:20px;">

                    <label>Trocar imagem (opcional)</label>
                    <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.gif,.webp">

                    <button type="submit" name="alterar" class="btn-enviar">Salvar alterações</button>
                </form>
                <p style="margin-top:20px;"><a href="consulta_produto.php" style="color:#d32f2f;">Voltar para a consulta</a></p>
            <?php } ?>

        </section>
    </div>

</main>

<script src="js/script.js"></script>

</body>
</html>
