async function salvarUsuario() {
    const usuario = {
        email: document.getElementById("email").value,
        senha: document.getElementById("senha").value
    };

    const resposta = await fetch("../controladores/rota.php?acao=salvarUsuario", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(usuario)
    });
    const dados = await resposta.json();

    if (resposta.ok) {
        await Swal.fire({ icon: "success", title: "Sucesso!", text: dados.mensagem });
        window.location.href = "autenticar.html";
    } else {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
    }
}

async function autenticar() {
    const usuario = {
        email: document.getElementById("email").value,
        senha: document.getElementById("senha").value
    };

    const resposta = await fetch("../controladores/rota.php?acao=autenticar", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(usuario)
    });
    const dados = await resposta.json();

    if (resposta.ok) {
        window.location.href = "home.php";
    } else {
        Swal.fire({ icon: "error", title: "Ops!", text: dados.mensagem });
    }
}

async function sair() {
    await fetch("../controladores/rota.php?acao=sair", { method: "POST" });
    window.location.href = "autenticar.html";
}
