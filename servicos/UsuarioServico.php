<?php

    require_once __DIR__ . "/../conexao/Conexao.php";
    require_once __DIR__ . "/../excecoes/NegocioException.php";
    require_once __DIR__ . "/../DAOs/UsuarioDAO.php";
    require_once __DIR__ . "/../DAOs/CategoriaDAO.php";
    require_once __DIR__ . "/../modelos/Categoria.php";

    class UsuarioServico{

        /*
         * Cadastra o usuário E cria a categoria padrão "Geral" na MESMA transação
         * (mesma ideia do Contato + Endereço da agenda): ou grava os dois ou nenhum.
         */
        public function salvar($usuario){

            $this->validar($usuario);
            $usuario->setEmail(trim($usuario->getEmail()));

            $conn = Conexao::criar();
            $usuarioDAO = new UsuarioDAO();
            $categoriaDAO = new CategoriaDAO();

            if($usuarioDAO->buscarPeloEmail($usuario,$conn) != null){
                throw new NegocioException("E-mail já cadastrado",409);
            }

            // a senha NUNCA é guardada em texto puro
            $usuario->setSenha(password_hash($usuario->getSenha(),PASSWORD_DEFAULT));

            $conn->beginTransaction();
            try{
                $id = $usuarioDAO->salvar($usuario,$conn);

                $categoria = new Categoria();
                $categoria->setNome("Geral");
                $categoria->setIdUsuario($id);
                $categoriaDAO->salvar($categoria,$conn);

                $conn->commit();
            }catch(PDOException $erro){
                $conn->rollBack();
                if($erro->getCode() == "23000"){
                    // violou a chave única do e-mail (cadastro simultâneo)
                    throw new NegocioException("E-mail já cadastrado",409);
                }
                throw $erro;
            }

            $usuario->setId($id);
            return $usuario;
        }

        public function autenticar($usuario){

            $email = $usuario->getEmail();
            $senha = $usuario->getSenha();

            if(!is_string($email) || !is_string($senha) || trim($email) === "" || $senha === ""){
                throw new NegocioException("Informe e-mail e senha");
            }
            $usuario->setEmail(trim($email));

            $conn = Conexao::criar();
            $usuarioDAO = new UsuarioDAO();
            $usuarioBase = $usuarioDAO->buscarPeloEmail($usuario,$conn);

            if($usuarioBase != null && password_verify($senha,$usuarioBase->getSenha())){
                return $usuarioBase;
            }
            // mesma mensagem para e-mail inexistente e senha errada (não revela qual deu erro)
            throw new NegocioException("E-mail ou senha não conferem",401);
        }

        private function validar($usuario){

            $email = $usuario->getEmail();
            $senha = $usuario->getSenha();

            if(!is_string($email) || strlen($email) > 255
                || filter_var(trim($email),FILTER_VALIDATE_EMAIL) === false){
                throw new NegocioException("Campo e-mail inválido");
            }
            if(!is_string($senha) || strlen($senha) < 6){
                throw new NegocioException("A senha deve ter pelo menos 6 caracteres");
            }
            if(strlen($senha) > 72){
                throw new NegocioException("A senha pode ter no máximo 72 caracteres");
            }
        }
    }

?>
