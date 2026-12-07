<?php
    // Incluído no topo das telas protegidas: sem login, volta para a tela de login.
    session_start();

    // impede que o botão "voltar" mostre a tela depois do logout
    header("Cache-Control: no-store");

    if(!isset($_SESSION['idUsuario'])){
        header('Location: autenticar.html');
        exit;
    }
?>
