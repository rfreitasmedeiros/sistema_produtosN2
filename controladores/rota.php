<?php
    require_once __DIR__ . "/../DTOs/UsuarioDTO.php";
    require_once __DIR__ . "/../DTOs/CategoriaDTO.php";
    require_once __DIR__ . "/../DTOs/ProdutoDTO.php";
    require_once __DIR__ . "/../modelos/Usuario.php";
    require_once __DIR__ . "/../modelos/Categoria.php";
    require_once __DIR__ . "/../modelos/Produto.php";
    require_once __DIR__ . "/../servicos/UsuarioServico.php";
    require_once __DIR__ . "/../servicos/CategoriaServico.php";
    require_once __DIR__ . "/../servicos/ProdutoServico.php";
    require_once __DIR__ . "/../excecoes/NegocioException.php";

    header("Content-Type: application/json; charset=utf-8");
    session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
    session_start();

    $acao = $_GET["acao"] ?? "";

    switch($acao){
        case "salvarUsuario":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            $dados = json_decode(file_get_contents("php://input"));
            $usuarioDTO = new UsuarioDTO();
            $usuarioDTO->email = $dados->email ?? null;
            $usuarioDTO->senha = $dados->senha ?? null;
            $usuario = new Usuario();
            $usuario->setEmail($usuarioDTO->email);
            $usuario->setSenha($usuarioDTO->senha);
            try{
                $usuarioServico = new UsuarioServico();
                $usuarioSalvo = $usuarioServico->salvar($usuario);
                http_response_code(201);
                echo json_encode(["sucesso" => true, "mensagem" => "Usuário cadastrado com sucesso", "dados" => ["id" => $usuarioSalvo->getId(), "email" => $usuarioSalvo->getEmail()]], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){
                error_log($erro->getMessage());
                http_response_code(500);
                echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE);
            }catch(Exception $erro){
                http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400);
                echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE);
            }
            break;

        case "autenticar":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            $dados = json_decode(file_get_contents("php://input"));
            $usuarioDTO = new UsuarioDTO();
            $usuarioDTO->email = $dados->email ?? null;
            $usuarioDTO->senha = $dados->senha ?? null;
            $usuario = new Usuario();
            $usuario->setEmail($usuarioDTO->email);
            $usuario->setSenha($usuarioDTO->senha);
            try{
                $usuarioServico = new UsuarioServico();
                $usuarioAutenticado = $usuarioServico->autenticar($usuario);
                session_regenerate_id(true);
                $_SESSION["idUsuario"] = $usuarioAutenticado->getId();
                $_SESSION["email"] = $usuarioAutenticado->getEmail();
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Login realizado com sucesso", "dados" => ["id" => $usuarioAutenticado->getId(), "email" => $usuarioAutenticado->getEmail()]], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){
                error_log($erro->getMessage());
                http_response_code(500);
                echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE);
            }catch(Exception $erro){
                http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400);
                echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE);
            }
            break;

        case "usuarioLogado":
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use GET"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Usuário autenticado", "dados" => ["id" => $_SESSION["idUsuario"], "email" => $_SESSION["email"]]], JSON_UNESCAPED_UNICODE);
            }catch(Exception $erro){
                http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400);
                echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE);
            }
            break;

        case "sair":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                $_SESSION = [];
                session_destroy();
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Sessão encerrada"], JSON_UNESCAPED_UNICODE);
            }catch(Exception $erro){
                http_response_code(400);
                echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE);
            }
            break;

        case "salvarCategoria":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            $dados = json_decode(file_get_contents("php://input"));
            $categoriaDTO = new CategoriaDTO();
            $categoriaDTO->nome = $dados->nome ?? null;
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $categoria = new Categoria();
                $categoria->setNome($categoriaDTO->nome);
                $categoria->setIdUsuario($_SESSION["idUsuario"]);
                $servico = new CategoriaServico();
                $salva = $servico->salvar($categoria);
                $resposta = ["id" => $salva->getId(), "nome" => $salva->getNome()];
                http_response_code(201);
                echo json_encode(["sucesso" => true, "mensagem" => "Categoria cadastrada com sucesso", "dados" => $resposta], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "listarCategorias":
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use GET"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $servico = new CategoriaServico();
                $categorias = $servico->buscar($_SESSION["idUsuario"]);
                $lista = [];
                foreach($categorias as $categoria){ $lista[] = ["id" => $categoria->getId(), "nome" => $categoria->getNome()]; }
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Categorias listadas com sucesso", "dados" => $lista], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "buscarCategoria":
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use GET"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
                if($id === false || $id <= 0) throw new Exception("Parâmetro id inválido");
                $servico = new CategoriaServico();
                $categoria = $servico->buscarPorId($id,$_SESSION["idUsuario"]);
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Categoria encontrada", "dados" => ["id" => $categoria->getId(), "nome" => $categoria->getNome()]], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "atualizarCategoria":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            $dados = json_decode(file_get_contents("php://input"));
            $categoriaDTO = new CategoriaDTO();
            $categoriaDTO->id = $_GET["id"] ?? null;
            $categoriaDTO->nome = $dados->nome ?? null;
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $categoria = new Categoria();
                $categoria->setId($categoriaDTO->id);
                $categoria->setNome($categoriaDTO->nome);
                $categoria->setIdUsuario($_SESSION["idUsuario"]);
                $servico = new CategoriaServico();
                $atualizada = $servico->atualizar($categoria);
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Categoria atualizada com sucesso", "dados" => ["id" => $atualizada->getId(), "nome" => $atualizada->getNome()]], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "excluirCategoria":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
                if($id === false || $id <= 0) throw new Exception("Parâmetro id inválido");
                $servico = new CategoriaServico();
                $servico->excluir($id,$_SESSION["idUsuario"]);
                http_response_code(200);
                echo json_encode(["sucesso" => true, "mensagem" => "Categoria excluída com sucesso"], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "salvarProduto":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            $dados = json_decode(file_get_contents("php://input"));
            $produtoDTO = new ProdutoDTO();
            $produtoDTO->nome = $dados->nome ?? null;
            $produtoDTO->preco = $dados->preco ?? null;
            $produtoDTO->quantidade = $dados->quantidade ?? null;
            $produtoDTO->idCategoria = $dados->idCategoria ?? null;
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $categoria = new Categoria(); $categoria->setId($produtoDTO->idCategoria);
                $produto = new Produto();
                $produto->setNome($produtoDTO->nome); $produto->setPreco($produtoDTO->preco); $produto->setQuantidade($produtoDTO->quantidade);
                $produto->setCategoria($categoria); $produto->setIdUsuario($_SESSION["idUsuario"]);
                $servico = new ProdutoServico(); $salvo = $servico->salvar($produto);
                $resposta = ["id" => $salvo->getId(), "nome" => $salvo->getNome(), "preco" => $salvo->getPreco(), "quantidade" => $salvo->getQuantidade(), "idCategoria" => $salvo->getCategoria()->getId(), "categoria" => ["id" => $salvo->getCategoria()->getId(), "nome" => $salvo->getCategoria()->getNome()]];
                http_response_code(201); echo json_encode(["sucesso" => true, "mensagem" => "Produto cadastrado com sucesso", "dados" => $resposta], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "listarProdutos":
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use GET"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $idCategoria = null;
                if(isset($_GET["idCategoria"]) && $_GET["idCategoria"] !== "") { $idCategoria = filter_var($_GET["idCategoria"],FILTER_VALIDATE_INT); if($idCategoria === false) throw new Exception("Parâmetro idCategoria inválido"); }
                $servico = new ProdutoServico(); $produtos = $servico->buscar($_SESSION["idUsuario"],$_GET["nome"] ?? null,$idCategoria);
                $lista = [];
                foreach($produtos as $produto){ $categoria = $produto->getCategoria(); $lista[] = ["id" => $produto->getId(), "nome" => $produto->getNome(), "preco" => $produto->getPreco(), "quantidade" => $produto->getQuantidade(), "idCategoria" => $categoria->getId(), "categoria" => ["id" => $categoria->getId(), "nome" => $categoria->getNome()]]; }
                http_response_code(200); echo json_encode(["sucesso" => true, "mensagem" => "Produtos listados com sucesso", "dados" => $lista], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "buscarProduto":
            if($_SERVER["REQUEST_METHOD"] !== "GET"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use GET"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $id = filter_var($_GET["id"] ?? null,FILTER_VALIDATE_INT); if($id === false || $id <= 0) throw new Exception("Parâmetro id inválido");
                $servico = new ProdutoServico(); $produto = $servico->buscarPorId($id,$_SESSION["idUsuario"]); $categoria = $produto->getCategoria();
                $resposta = ["id" => $produto->getId(), "nome" => $produto->getNome(), "preco" => $produto->getPreco(), "quantidade" => $produto->getQuantidade(), "idCategoria" => $categoria->getId(), "categoria" => ["id" => $categoria->getId(), "nome" => $categoria->getNome()]];
                http_response_code(200); echo json_encode(["sucesso" => true, "mensagem" => "Produto encontrado", "dados" => $resposta], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "atualizarProduto":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            $dados = json_decode(file_get_contents("php://input"));
            $produtoDTO = new ProdutoDTO(); $produtoDTO->id = $_GET["id"] ?? null; $produtoDTO->nome = $dados->nome ?? null; $produtoDTO->preco = $dados->preco ?? null; $produtoDTO->quantidade = $dados->quantidade ?? null; $produtoDTO->idCategoria = $dados->idCategoria ?? null;
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $categoria = new Categoria(); $categoria->setId($produtoDTO->idCategoria);
                $produto = new Produto(); $produto->setId($produtoDTO->id); $produto->setNome($produtoDTO->nome); $produto->setPreco($produtoDTO->preco); $produto->setQuantidade($produtoDTO->quantidade); $produto->setCategoria($categoria); $produto->setIdUsuario($_SESSION["idUsuario"]);
                $servico = new ProdutoServico(); $atualizado = $servico->atualizar($produto); $cat = $atualizado->getCategoria();
                $resposta = ["id" => $atualizado->getId(), "nome" => $atualizado->getNome(), "preco" => $atualizado->getPreco(), "quantidade" => $atualizado->getQuantidade(), "idCategoria" => $cat->getId(), "categoria" => ["id" => $cat->getId(), "nome" => $cat->getNome()]];
                http_response_code(200); echo json_encode(["sucesso" => true, "mensagem" => "Produto atualizado com sucesso", "dados" => $resposta], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        case "excluirProduto":
            if($_SERVER["REQUEST_METHOD"] !== "POST"){
                http_response_code(405);
                echo json_encode(["sucesso" => false, "mensagem" => "Método não permitido. Use POST"], JSON_UNESCAPED_UNICODE);
                break;
            }
            try{
                if(!isset($_SESSION["idUsuario"])) throw new Exception("Usuário não autenticado",401);
                $id = filter_var($_GET["id"] ?? null,FILTER_VALIDATE_INT); if($id === false || $id <= 0) throw new Exception("Parâmetro id inválido");
                $servico = new ProdutoServico(); $servico->excluir($id,$_SESSION["idUsuario"]);
                http_response_code(200); echo json_encode(["sucesso" => true, "mensagem" => "Produto excluído com sucesso"], JSON_UNESCAPED_UNICODE);
            }catch(PDOException $erro){ error_log($erro->getMessage()); http_response_code(500); echo json_encode(["sucesso" => false, "mensagem" => "Erro interno ao acessar o banco de dados"], JSON_UNESCAPED_UNICODE); }
            catch(Exception $erro){ http_response_code($erro->getCode() >= 400 && $erro->getCode() <= 599 ? $erro->getCode() : 400); echo json_encode(["sucesso" => false, "mensagem" => $erro->getMessage()], JSON_UNESCAPED_UNICODE); }
            break;

        default:
            http_response_code(404);
            echo json_encode(["sucesso" => false, "mensagem" => "Ação não encontrada"], JSON_UNESCAPED_UNICODE);
            break;
    }
?>
