<?php

    require_once __DIR__ . "/../modelos/Categoria.php";

    class CategoriaDAO{

        public function salvar($categoria,$conn){

            $sql = "INSERT INTO categorias(nome,id_usuarios) VALUES (?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$categoria->getNome());
            $stmt->bindValue(2,$categoria->getIdUsuario());
            $stmt->execute();

            return (int) $conn->lastInsertId();
        }

        public function atualizar($categoria,$conn){

            $sql = "UPDATE categorias SET nome = ? WHERE id = ? AND id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$categoria->getNome());
            $stmt->bindValue(2,$categoria->getId());
            $stmt->bindValue(3,$categoria->getIdUsuario());
            $stmt->execute();
        }

        public function excluir($id,$idUsuario,$conn){

            $sql = "DELETE FROM categorias WHERE id = ? AND id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$id);
            $stmt->bindValue(2,$idUsuario);
            $stmt->execute();
        }

        public function buscar($idUsuario,$conn){

            $sql = "SELECT * FROM categorias WHERE id_usuarios = ? ORDER BY nome";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$idUsuario);
            $stmt->execute();
            $categorias = $stmt->fetchAll(PDO::FETCH_OBJ);

            $categoriasModelo = [];
            foreach($categorias as $categoria){
                array_push($categoriasModelo,$this->criarCategoria($categoria));
            }
            return $categoriasModelo;
        }

        public function buscarPorId($id,$idUsuario,$conn){

            $sql = "SELECT * FROM categorias WHERE id = ? AND id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$id);
            $stmt->bindValue(2,$idUsuario);
            $stmt->execute();
            $categoria = $stmt->fetch(PDO::FETCH_OBJ);

            if($categoria){
                return $this->criarCategoria($categoria);
            }
            return null;
        }

        public function buscarPorNome($nome,$idUsuario,$conn){

            $sql = "SELECT * FROM categorias WHERE nome = ? AND id_usuarios = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$nome);
            $stmt->bindValue(2,$idUsuario);
            $stmt->execute();
            $categoria = $stmt->fetch(PDO::FETCH_OBJ);

            if($categoria){
                return $this->criarCategoria($categoria);
            }
            return null;
        }

        // converte um registro do banco para o modelo
        private function criarCategoria($registro){
            $categoria = new Categoria();
            $categoria->setId((int) $registro->id);
            $categoria->setNome($registro->nome);
            $categoria->setIdUsuario((int) $registro->id_usuarios);
            return $categoria;
        }
    }

?>
