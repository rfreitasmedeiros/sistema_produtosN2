<?php require_once "verificarLogin.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias</title>
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>
    <h1>Categorias</h1>
    <p><a href="home.php">Início</a> | <a href="produtos.php">Produtos</a></p>

    <h2 id="tituloFormulario">Nova categoria</h2>
    <form onsubmit="salvarCategoria(); return false;" novalidate>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome"><br>
        <button type="submit" id="btnSalvar">Cadastrar</button>
        <button type="button" id="btnCancelar" onclick="cancelarEdicao()" hidden>Cancelar edição</button>
    </form>

    <h2>Suas categorias</h2>
    <table id="tabelaCategorias">
        <thead>
            <tr><th>ID</th><th>Nome</th><th>Ações</th></tr>
        </thead>
        <tbody id="corpoTabela"></tbody>
    </table>
    <p id="semResultados" hidden>Nenhuma categoria cadastrada.</p>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../scripts/categoria.js"></script>
</body>
</html>
