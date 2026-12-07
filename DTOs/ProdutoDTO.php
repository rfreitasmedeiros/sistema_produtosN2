<?php

    class ProdutoDTO{

        public $id;
        public $nome;
        public $preco;
        public $quantidade;
        public $idCategoria;   // usado na ENTRADA (JSON enviado pelo cliente)
        public $categoria;     // usado na SAÍDA (CategoriaDTO com id e nome)
    }

?>
