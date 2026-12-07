<?php

    require_once __DIR__ . "/../modelos/Produto.php";
    require_once __DIR__ . "/../modelos/Categoria.php";

    class ProdutoDAO{

        public function salvar($produto,$conn){

            $sql = "INSERT INTO produtos(nome,preco,quantidade,id_categorias,id_usuarios)
                    VALUES (?,?,?,?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$produto->getNome());
            $stmt->bindValue(2,$produto->getPreco());
            $stmt->bindValue(3,$produto->getQuantidade());
            $stmt->bindValue(4,$produto->getCategoria()->getId());
            $stmt->bindValue(5,$produto->getIdUsuario());
            $stmt->execute();

            return (int) $conn->lastInsertId();
        }

        public function atualizar($produto,$conn){

            $sql = "UPDATE produtos
                    SET nome = ?, preco = ?, quantidade = ?, id_categorias = ?
                    WHERE id = ? AND id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$produto->getNome());
            $stmt->bindValue(2,$produto->getPreco());
            $stmt->bindValue(3,$produto->getQuantidade());
            $stmt->bindValue(4,$produto->getCategoria()->getId());
            $stmt->bindValue(5,$produto->getId());
            $stmt->bindValue(6,$produto->getIdUsuario());
            $stmt->execute();
        }

        public function excluir($id,$idUsuario,$conn){

            $sql = "DELETE FROM produtos WHERE id = ? AND id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$id);
            $stmt->bindValue(2,$idUsuario);
            $stmt->execute();
        }

        // lista os produtos do usuário; $nome e $idCategoria são filtros opcionais (podem ser null)
        public function buscar($idUsuario,$nome,$idCategoria,$conn){

            $sql = "SELECT p.id, p.nome, p.preco, p.quantidade, p.id_categorias,
                           p.id_usuarios, c.nome AS categoria_nome
                    FROM produtos p
                    INNER JOIN categorias c ON c.id = p.id_categorias
                    WHERE p.id_usuarios = ?";
            $parametros = [$idUsuario];

            if($nome != null && $nome != ""){
                $sql = $sql . " AND p.nome LIKE ?";
                array_push($parametros,"%" . $nome . "%");
            }
            if($idCategoria !== null){
                $sql = $sql . " AND p.id_categorias = ?";
                array_push($parametros,$idCategoria);
            }
            $sql = $sql . " ORDER BY p.id DESC";

            $stmt = $conn->prepare($sql);
            $stmt->execute($parametros);
            $produtos = $stmt->fetchAll(PDO::FETCH_OBJ);

            $produtosModelo = [];
            foreach($produtos as $produto){
                array_push($produtosModelo,$this->criarProduto($produto));
            }
            return $produtosModelo;
        }

        public function buscarPorId($id,$idUsuario,$conn){

            $sql = "SELECT p.id, p.nome, p.preco, p.quantidade, p.id_categorias,
                           p.id_usuarios, c.nome AS categoria_nome
                    FROM produtos p
                    INNER JOIN categorias c ON c.id = p.id_categorias
                    WHERE p.id = ? AND p.id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$id);
            $stmt->bindValue(2,$idUsuario);
            $stmt->execute();
            $produto = $stmt->fetch(PDO::FETCH_OBJ);

            if($produto){
                return $this->criarProduto($produto);
            }
            return null;
        }

        // quantos produtos usam a categoria (regra: não excluir categoria em uso)
        public function contarPorCategoria($idCategoria,$conn){

            $sql = "SELECT COUNT(*) FROM produtos WHERE id_categorias = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$idCategoria);
            $stmt->execute();

            return (int) $stmt->fetchColumn();
        }

        // converte um registro do banco (com JOIN) para o modelo Produto + Categoria
        private function criarProduto($registro){

            $categoria = new Categoria();
            $categoria->setId((int) $registro->id_categorias);
            $categoria->setNome($registro->categoria_nome);
            $categoria->setIdUsuario((int) $registro->id_usuarios);

            $produto = new Produto();
            $produto->setId((int) $registro->id);
            $produto->setNome($registro->nome);
            $produto->setPreco((float) $registro->preco);
            $produto->setQuantidade((int) $registro->quantidade);
            $produto->setCategoria($categoria);
            $produto->setIdUsuario((int) $registro->id_usuarios);
            return $produto;
        }
    }

?>
