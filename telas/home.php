<?php require_once "verificarLogin.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>
    <h1>Bem-vindo!</h1>
    <p>Logado como <strong id="emailLogado"><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>

    <ul>
        <li><a href="categorias.php" id="linkCategorias">Categorias</a></li>
        <li><a href="produtos.php" id="linkProdutos">Produtos</a></li>
    </ul>
    <button type="button" id="btnSair" onclick="sair()">Sair</button>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../scripts/usuario.js"></script>
</body>
</html>
