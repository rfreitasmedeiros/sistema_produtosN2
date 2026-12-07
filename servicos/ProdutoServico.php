<?php

    require_once __DIR__ . "/../conexao/Conexao.php";
    require_once __DIR__ . "/../excecoes/NegocioException.php";
    require_once __DIR__ . "/../DAOs/ProdutoDAO.php";
    require_once __DIR__ . "/../DAOs/CategoriaDAO.php";

    class ProdutoServico{

        public function salvar($produto){

            $conn = Conexao::criar();
            $produtoDAO = new ProdutoDAO();

            $this->validar($produto,$conn);

            $id = $produtoDAO->salvar($produto,$conn);
            return $produtoDAO->buscarPorId($id,$produto->getIdUsuario(),$conn);
        }

        public function atualizar($produto){

            $conn = Conexao::criar();
            $produtoDAO = new ProdutoDAO();

            // 404 se não existir ou se for de outro usuário
            $this->buscarPorIdOuFalhar($produto->getId(),$produto->getIdUsuario(),$produtoDAO,$conn);

            $this->validar($produto,$conn);

            $produtoDAO->atualizar($produto,$conn);
            return $produtoDAO->buscarPorId($produto->getId(),$produto->getIdUsuario(),$conn);
        }

        public function excluir($id,$idUsuario){

            $conn = Conexao::criar();
            $produtoDAO = new ProdutoDAO();

            $this->buscarPorIdOuFalhar($id,$idUsuario,$produtoDAO,$conn);
            $produtoDAO->excluir($id,$idUsuario,$conn);
        }

        public function buscar($idUsuario,$nome,$idCategoria){
            $conn = Conexao::criar();
            $produtoDAO = new ProdutoDAO();
            return $produtoDAO->buscar($idUsuario,$nome,$idCategoria,$conn);
        }

        public function buscarPorId($id,$idUsuario){
            $conn = Conexao::criar();
            $produtoDAO = new ProdutoDAO();
            return $this->buscarPorIdOuFalhar($id,$idUsuario,$produtoDAO,$conn);
        }

        private function buscarPorIdOuFalhar($id,$idUsuario,$produtoDAO,$conn){
            $produto = $produtoDAO->buscarPorId($id,$idUsuario,$conn);
            if($produto == null){
                throw new NegocioException("Produto não encontrado",404);
            }
            return $produto;
        }

        // regras de negócio (usada no salvar e no atualizar)
        private function validar($produto,$conn){

            $nome = $produto->getNome();
            if(!is_string($nome) || trim($nome) === ""){
                throw new NegocioException("Campo nome inválido");
            }
            if(mb_strlen(trim($nome)) > 100){
                throw new NegocioException("O nome pode ter no máximo 100 caracteres");
            }

            $preco = $produto->getPreco();
            if(!is_numeric($preco) || $preco < 0 || $preco > 99999999.99){
                throw new NegocioException("Campo preço inválido");
            }

            $quantidade = $produto->getQuantidade();
            if(filter_var($quantidade,FILTER_VALIDATE_INT) === false
                || $quantidade < 0 || $quantidade > 2147483647){
                throw new NegocioException("Campo quantidade inválido");
            }

            // a categoria precisa existir e ser do próprio usuário
            $idCategoria = $produto->getCategoria()->getId();
            if(filter_var($idCategoria,FILTER_VALIDATE_INT) === false){
                throw new NegocioException("Campo categoria inválido");
            }
            $categoriaDAO = new CategoriaDAO();
            if($categoriaDAO->buscarPorId($idCategoria,$produto->getIdUsuario(),$conn) == null){
                throw new NegocioException("Categoria não encontrada");
            }

            // dados já validados: normaliza os valores antes de gravar
            $produto->setNome(trim($nome));
            $produto->setPreco(round((float) $preco,2));
            $produto->setQuantidade((int) $quantidade);
        }
    }

?>
