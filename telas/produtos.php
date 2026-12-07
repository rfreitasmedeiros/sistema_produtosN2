<?php require_once "verificarLogin.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>
    <h1>Produtos</h1>
    <p><a href="home.php">Início</a> | <a href="categorias.php">Categorias</a></p>

    <h2 id="tituloFormulario">Novo produto</h2>
    <form onsubmit="salvarProduto(); return false;" novalidate>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome"><br>
        <label for="preco">Preço:</label>
        <input type="number" id="preco" name="preco" step="0.01"><br>
        <label for="quantidade">Quantidade:</label>
        <input type="number" id="quantidade" name="quantidade"><br>
        <label for="idCategoria">Categoria:</label>
        <select id="idCategoria" name="idCategoria"></select><br>
        <button type="submit" id="btnSalvar">Cadastrar</button>
        <button type="button" id="btnCancelar" onclick="cancelarEdicao()" hidden>Cancelar edição</button>
    </form>

    <h2>Seus produtos</h2>
    <form class="filtros" onsubmit="listarProdutos(); return false;">
        <input type="text" id="filtroNome" placeholder="Buscar pelo nome">
        <select id="filtroCategoria"></select>
        <button type="submit" id="btnBuscar">Buscar</button>
        <button type="button" id="btnLimpar" onclick="limparFiltros()">Limpar</button>
    </form>

    <table id="tabelaProdutos">
        <thead>
            <tr><th>ID</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Quantidade</th><th>Ações</th></tr>
        </thead>
        <tbody id="corpoTabela"></tbody>
    </table>
    <p id="semResultados" hidden>Nenhum produto encontrado.</p>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../scripts/produto.js"></script>
</body>
</html>
