<?php

    require_once __DIR__ . "/../modelos/Usuario.php";

    class UsuarioDAO{

        // devolve o id gerado pelo banco (usado na transação do cadastro)
        public function salvar($usuario,$conn){

            $sql = "INSERT INTO usuarios(email,senha) VALUES (?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$usuario->getEmail());
            $stmt->bindValue(2,$usuario->getSenha());
            $stmt->execute();

            return (int) $conn->lastInsertId();
        }

        public function buscarPeloEmail($usuario,$conn){

            $sql = "SELECT * FROM usuarios WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1,$usuario->getEmail());
            $stmt->execute();
            $usuarioBase = $stmt->fetch(PDO::FETCH_OBJ);

            if($usuarioBase){
                // converte o registro do banco para o modelo
                $usuarioModelo = new Usuario();
                $usuarioModelo->setId($usuarioBase->id);
                $usuarioModelo->setEmail($usuarioBase->email);
                $usuarioModelo->setSenha($usuarioBase->senha);
                return $usuarioModelo;
            }
            return null;
        }
    }

?>
