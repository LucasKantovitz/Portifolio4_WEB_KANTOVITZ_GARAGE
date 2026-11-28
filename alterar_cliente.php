<?php
include "conexao.php";

$mensagem = "";
$erro     = "";

$codcli = (int) ($_GET["codcli"] ?? 0);

if (isset($_POST["alterar"])) {
    $nome  = mysqli_real_escape_string($conn, $_POST["nome"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);

    // não deixa usar um e-mail que já é de outro cliente
    $existe = mysqli_query($conn, "SELECT codcli FROM cliente WHERE email = '$email' AND codcli <> $codcli");

    if (mysqli_num_rows($existe) > 0) {
        $erro = "Este e-mail já está sendo usado por outro cliente.";
    } else {
        mysqli_query($conn, "UPDATE cliente SET nome = '$nome', email = '$email' WHERE codcli = $codcli");

        // a senha só muda se o campo for preenchido
        if ($_POST["senha"] != "") {
            $senha = password_hash($_POST["senha"], PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE cliente SET senha = '$senha' WHERE codcli = $codcli");
        }

        // se for o cliente logado, atualiza o nome que aparece na conta
        if (isset($_SESSION["codcli"]) && $_SESSION["codcli"] == $codcli) {
            $_SESSION["nome"] = $_POST["nome"];
        }

        $mensagem = "Cliente alterado com sucesso!";
    }
}

$resultado = mysqli_query($conn, "SELECT codcli, nome, email FROM cliente WHERE codcli = $codcli");
$cliente   = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alterar Cliente - Kantovitz Garage</title>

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

            <?php if (!$cliente) { ?>
                <h2>Cliente não encontrado</h2>
                <p><a href="consulta_cliente.php" style="color:#d32f2f;">Voltar para a consulta</a></p>
            <?php } else { ?>
                <h2>Alterar Cliente</h2>
                <form class="formulario" method="POST" action="alterar_cliente.php?codcli=<?php echo $cliente["codcli"]; ?>">
                    <label>Código</label>
                    <input type="text" value="<?php echo $cliente["codcli"]; ?>" disabled>

                    <label>Nome</label>
                    <input type="text" name="nome" maxlength="100" value="<?php echo htmlspecialchars($cliente["nome"]); ?>" required>

                    <label>E-mail</label>
                    <input type="email" name="email" maxlength="100" value="<?php echo htmlspecialchars($cliente["email"]); ?>" required>

                    <label>Nova senha (deixe em branco para manter a atual)</label>
                    <input type="password" name="senha">

                    <button type="submit" name="alterar" class="btn-enviar">Salvar alterações</button>
                </form>
                <p style="margin-top:20px;"><a href="consulta_cliente.php" style="color:#d32f2f;">Voltar para a consulta</a></p>
            <?php } ?>

        </section>
    </div>

</main>

<script src="js/script.js"></script>

</body>
</html>
