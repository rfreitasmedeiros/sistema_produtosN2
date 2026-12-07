<?php

    require_once __DIR__ . "/../conexao/Conexao.php";
    require_once __DIR__ . "/../excecoes/NegocioException.php";
    require_once __DIR__ . "/../DAOs/CategoriaDAO.php";
    require_once __DIR__ . "/../DAOs/ProdutoDAO.php";

    class CategoriaServico{

        public function salvar($categoria){

            $this->validar($categoria);

            $conn = Conexao::criar();
            $categoriaDAO = new CategoriaDAO();
            $this->verificarNomeDuplicado($categoria,$categoriaDAO,$conn);

            try{
                $id = $categoriaDAO->salvar($categoria,$conn);
            }catch(PDOException $erro){
                if($erro->getCode() == "23000"){
                    throw new NegocioException("Já existe uma categoria com esse nome",409);
                }
                throw $erro;
            }
            return $categoriaDAO->buscarPorId($id,$categoria->getIdUsuario(),$conn);
        }

        public function atualizar($categoria){

            $conn = Conexao::criar();
            $categoriaDAO = new CategoriaDAO();

            // 404 se não existir ou se for de outro usuário
            $this->buscarPorIdOuFalhar($categoria->getId(),$categoria->getIdUsuario(),$categoriaDAO,$conn);

            $this->validar($categoria);
            $this->verificarNomeDuplicado($categoria,$categoriaDAO,$conn);

            try{
                $categoriaDAO->atualizar($categoria,$conn);
            }catch(PDOException $erro){
                if($erro->getCode() == "23000"){
                    throw new NegocioException("Já existe uma categoria com esse nome",409);
                }
                throw $erro;
            }
            return $categoriaDAO->buscarPorId($categoria->getId(),$categoria->getIdUsuario(),$conn);
        }

        public function excluir($id,$idUsuario){

            $conn = Conexao::criar();
            $categoriaDAO = new CategoriaDAO();
            $produtoDAO = new ProdutoDAO();

            $this->buscarPorIdOuFalhar($id,$idUsuario,$categoriaDAO,$conn);

            // regra de negócio: categoria com produtos não pode ser excluída
            if($produtoDAO->contarPorCategoria($id,$conn) > 0){
                throw new NegocioException("Não é possível excluir: existem produtos nesta categoria",409);
            }
            $categoriaDAO->excluir($id,$idUsuario,$conn);
        }

        public function buscar($idUsuario){
            $conn = Conexao::criar();
            $categoriaDAO = new CategoriaDAO();
            return $categoriaDAO->buscar($idUsuario,$conn);
        }

        public function buscarPorId($id,$idUsuario){
            $conn = Conexao::criar();
            $categoriaDAO = new CategoriaDAO();
            return $this->buscarPorIdOuFalhar($id,$idUsuario,$categoriaDAO,$conn);
        }

        private function buscarPorIdOuFalhar($id,$idUsuario,$categoriaDAO,$conn){
            $categoria = $categoriaDAO->buscarPorId($id,$idUsuario,$conn);
            if($categoria == null){
                throw new NegocioException("Categoria não encontrada",404);
            }
            return $categoria;
        }

        private function verificarNomeDuplicado($categoria,$categoriaDAO,$conn){
            $existente = $categoriaDAO->buscarPorNome($categoria->getNome(),$categoria->getIdUsuario(),$conn);
            // na edição, a própria categoria não conta como duplicada
            if($existente != null && $existente->getId() != $categoria->getId()){
                throw new NegocioException("Já existe uma categoria com esse nome",409);
            }
        }

        private function validar($categoria){

            $nome = $categoria->getNome();

            if(!is_string($nome) || trim($nome) === ""){
                throw new NegocioException("Campo nome inválido");
            }
            if(mb_strlen(trim($nome)) > 100){
                throw new NegocioException("O nome pode ter no máximo 100 caracteres");
            }
            $categoria->setNome(trim($nome));
        }
    }

?>
