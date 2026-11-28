<?php
include "conexao.php";

$busca = "";
if (isset($_GET["busca"])) {
    $busca = mysqli_real_escape_string($conn, $_GET["busca"]);
}

$resultado = mysqli_query($conn, "SELECT codprod, nome, descricao, preco, imagem FROM produto
                                  WHERE nome LIKE '%$busca%'
                                  ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Consultar Produtos - Kantovitz Garage</title>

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

    <div class="container-contato" style="max-width: 1000px;">
        <section class="form-secao">
            <h2>Consultar Produtos</h2>

            <form class="busca" method="GET" action="consulta_produto.php">
                <input type="text" name="busca" placeholder="Nome do produto" value="<?php echo htmlspecialchars($_GET["busca"] ?? ""); ?>">
                <button type="submit" class="btn-enviar">Buscar</button>
            </form>

            <?php if (mysqli_num_rows($resultado) == 0) { ?>
                <p style="color:#ccc;">Nenhum produto encontrado.</p>
            <?php } else { ?>
                <table class="tabela">
                    <tr>
                        <th>Imagem</th>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th></th>
                    </tr>
                    <?php while ($produto = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><img src="<?php echo $produto["imagem"]; ?>" alt="" style="width:60px; height:45px; object-fit:cover; border-radius:4px;"></td>
                            <td><?php echo $produto["codprod"]; ?></td>
                            <td><?php echo htmlspecialchars($produto["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($produto["descricao"]); ?></td>
                            <td>R$ <?php echo number_format($produto["preco"], 2, ",", "."); ?></td>
                            <td><a href="alterar_produto.php?codprod=<?php echo $produto["codprod"]; ?>">Alterar</a></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>

            <p style="margin-top:20px;"><a href="cadastro_produto.php" style="color:#d32f2f;">Cadastrar novo produto</a></p>
        </section>
    </div>

</main>

<script src="js/script.js"></script>

</body>
</html>
