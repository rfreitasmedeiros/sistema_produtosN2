let idEditando = null;

async function carregarCategorias() {
    const resposta = await fetch("../controladores/rota.php?acao=listarCategorias");
    const dados = await resposta.json();
    if (!resposta.ok) {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
        if (resposta.status === 401) window.location.href = "autenticar.html";
        return;
    }

    const selectFormulario = document.getElementById("idCategoria");
    const selectFiltro = document.getElementById("filtroCategoria");
    selectFormulario.innerHTML = "";
    selectFiltro.innerHTML = '<option value="">Todas as categorias</option>';
    for (const categoria of dados.dados) {
        selectFormulario.innerHTML += `<option value="${categoria.id}">${categoria.nome}</option>`;
        selectFiltro.innerHTML += `<option value="${categoria.id}">${categoria.nome}</option>`;
    }
}

async function listarProdutos() {
    const nome = document.getElementById("filtroNome").value.trim();
    const idCategoria = document.getElementById("filtroCategoria").value;
    let url = "../controladores/rota.php?acao=listarProdutos";
    if (nome !== "") url += "&nome=" + encodeURIComponent(nome);
    if (idCategoria !== "") url += "&idCategoria=" + encodeURIComponent(idCategoria);

    const resposta = await fetch(url);
    const dados = await resposta.json();
    if (!resposta.ok) {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
        if (resposta.status === 401) window.location.href = "autenticar.html";
        return;
    }

    const produtos = dados.dados;
    const corpo = document.getElementById("corpoTabela");
    corpo.innerHTML = "";
    for (const produto of produtos) {
        corpo.innerHTML += `<tr>
            <td>${produto.id}</td>
            <td>${produto.nome}</td>
            <td>${produto.categoria.nome}</td>
            <td>${Number(produto.preco).toLocaleString("pt-BR", { style: "currency", currency: "BRL" })}</td>
            <td>${produto.quantidade}</td>
            <td>
                <button type="button" onclick="editarProduto(${produto.id}, '${String(produto.nome).replace(/'/g, "\\'")}', ${produto.preco}, ${produto.quantidade}, ${produto.idCategoria})">Editar</button>
                <button type="button" onclick="excluirProduto(${produto.id}, '${String(produto.nome).replace(/'/g, "\\'")}')">Excluir</button>
            </td>
        </tr>`;
    }
    document.getElementById("semResultados").hidden = produtos.length > 0;
}

async function salvarProduto() {
    const preco = document.getElementById("preco").value;
    const quantidade = document.getElementById("quantidade").value;
    const idCategoria = document.getElementById("idCategoria").value;
    const produto = {
        nome: document.getElementById("nome").value,
        preco: preco === "" ? null : Number(preco),
        quantidade: quantidade === "" ? null : Number(quantidade),
        idCategoria: idCategoria === "" ? null : Number(idCategoria)
    };

    let url = "../controladores/rota.php?acao=salvarProduto";
    if (idEditando !== null) url = "../controladores/rota.php?acao=atualizarProduto&id=" + idEditando;
    const resposta = await fetch(url, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(produto) });
    const dados = await resposta.json();
    if (resposta.ok) {
        await Swal.fire({ icon: "success", title: "Sucesso!", text: dados.mensagem });
        cancelarEdicao();
        listarProdutos();
    } else {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
    }
}

function editarProduto(id, nome, preco, quantidade, idCategoria) {
    idEditando = id;
    document.getElementById("nome").value = nome;
    document.getElementById("preco").value = preco;
    document.getElementById("quantidade").value = quantidade;
    document.getElementById("idCategoria").value = idCategoria;
    document.getElementById("tituloFormulario").textContent = "Editando produto #" + id;
    document.getElementById("btnSalvar").textContent = "Atualizar";
    document.getElementById("btnCancelar").hidden = false;
    window.scrollTo(0, 0);
    document.getElementById("nome").focus();
}

function cancelarEdicao() {
    idEditando = null;
    document.getElementById("nome").value = "";
    document.getElementById("preco").value = "";
    document.getElementById("quantidade").value = "";
    document.getElementById("tituloFormulario").textContent = "Novo produto";
    document.getElementById("btnSalvar").textContent = "Cadastrar";
    document.getElementById("btnCancelar").hidden = true;
}

async function excluirProduto(id, nome) {
    const confirmacao = await Swal.fire({ icon: "warning", title: "Excluir produto?", text: `O produto "${nome}" será excluído.`, showCancelButton: true, confirmButtonText: "Sim, excluir", cancelButtonText: "Cancelar" });
    if (!confirmacao.isConfirmed) return;
    const resposta = await fetch("../controladores/rota.php?acao=excluirProduto&id=" + id, { method: "POST" });
    const dados = await resposta.json();
    if (resposta.ok) {
        await Swal.fire({ icon: "success", title: "Sucesso!", text: dados.mensagem });
        listarProdutos();
    } else {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
    }
}

function limparFiltros() {
    document.getElementById("filtroNome").value = "";
    document.getElementById("filtroCategoria").value = "";
    listarProdutos();
}

async function iniciar() {
    await carregarCategorias();
    listarProdutos();
}

iniciar();
