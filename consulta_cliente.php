<?php
include "conexao.php";

$busca = "";
if (isset($_GET["busca"])) {
    $busca = mysqli_real_escape_string($conn, $_GET["busca"]);
}

$resultado = mysqli_query($conn, "SELECT codcli, nome, email FROM cliente
                                  WHERE nome LIKE '%$busca%' OR email LIKE '%$busca%'
                                  ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Consultar Clientes - Kantovitz Garage</title>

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

    <div class="container-contato" style="max-width: 900px;">
        <section class="form-secao">
            <h2>Consultar Clientes</h2>

            <form class="busca" method="GET" action="consulta_cliente.php">
                <input type="text" name="busca" placeholder="Nome ou e-mail" value="<?php echo htmlspecialchars($_GET["busca"] ?? ""); ?>">
                <button type="submit" class="btn-enviar">Buscar</button>
            </form>

            <?php if (mysqli_num_rows($resultado) == 0) { ?>
                <p style="color:#ccc;">Nenhum cliente encontrado.</p>
            <?php } else { ?>
                <table class="tabela">
                    <tr>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th></th>
                    </tr>
                    <?php while ($cliente = mysqli_fetch_assoc($resultado)) { ?>
                        <tr>
                            <td><?php echo $cliente["codcli"]; ?></td>
                            <td><?php echo htmlspecialchars($cliente["nome"]); ?></td>
                            <td><?php echo htmlspecialchars($cliente["email"]); ?></td>
                            <td><a href="alterar_cliente.php?codcli=<?php echo $cliente["codcli"]; ?>">Alterar</a></td>
                        </tr>
                    <?php } ?>
                </table>
            <?php } ?>
        </section>
    </div>

</main>

<script src="js/script.js"></script>

</body>
</html>
