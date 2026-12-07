let idEditando = null;

async function listarCategorias() {
    const resposta = await fetch("../controladores/rota.php?acao=listarCategorias");
    const dados = await resposta.json();
    if (!resposta.ok) {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
        if (resposta.status === 401) window.location.href = "autenticar.html";
        return;
    }

    const categorias = dados.dados;
    const corpo = document.getElementById("corpoTabela");
    corpo.innerHTML = "";
    for (const categoria of categorias) {
        corpo.innerHTML += `<tr>
            <td>${categoria.id}</td>
            <td>${categoria.nome}</td>
            <td>
                <button type="button" onclick="editarCategoria(${categoria.id}, '${String(categoria.nome).replace(/'/g, "\\'")}')">Editar</button>
                <button type="button" onclick="excluirCategoria(${categoria.id}, '${String(categoria.nome).replace(/'/g, "\\'")}')">Excluir</button>
            </td>
        </tr>`;
    }
    document.getElementById("semResultados").hidden = categorias.length > 0;
}

async function salvarCategoria() {
    const categoria = { nome: document.getElementById("nome").value };
    let url = "../controladores/rota.php?acao=salvarCategoria";
    if (idEditando !== null) url = "../controladores/rota.php?acao=atualizarCategoria&id=" + idEditando;

    const resposta = await fetch(url, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(categoria)
    });
    const dados = await resposta.json();
    if (resposta.ok) {
        await Swal.fire({ icon: "success", title: "Sucesso!", text: dados.mensagem });
        cancelarEdicao();
        listarCategorias();
    } else {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
    }
}

function editarCategoria(id, nome) {
    idEditando = id;
    document.getElementById("nome").value = nome;
    document.getElementById("tituloFormulario").textContent = "Editando categoria #" + id;
    document.getElementById("btnSalvar").textContent = "Atualizar";
    document.getElementById("btnCancelar").hidden = false;
    document.getElementById("nome").focus();
}

function cancelarEdicao() {
    idEditando = null;
    document.getElementById("nome").value = "";
    document.getElementById("tituloFormulario").textContent = "Nova categoria";
    document.getElementById("btnSalvar").textContent = "Cadastrar";
    document.getElementById("btnCancelar").hidden = true;
}

async function excluirCategoria(id, nome) {
    const confirmacao = await Swal.fire({ icon: "warning", title: "Excluir categoria?", text: `A categoria "${nome}" será excluída.`, showCancelButton: true, confirmButtonText: "Sim, excluir", cancelButtonText: "Cancelar" });
    if (!confirmacao.isConfirmed) return;

    const resposta = await fetch("../controladores/rota.php?acao=excluirCategoria&id=" + id, { method: "POST" });
    const dados = await resposta.json();
    if (resposta.ok) {
        await Swal.fire({ icon: "success", title: "Sucesso!", text: dados.mensagem });
        listarCategorias();
    } else {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
    }
}

listarCategorias();
