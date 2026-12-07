<?php

    /*
     * Exceção das regras de negócio (evolução da ProdutoException da N1).
     * O segundo parâmetro é o código HTTP que a rota vai devolver:
     *   400 dado inválido | 401 não autenticado | 404 não encontrado
     *   405 método não permitido | 409 conflito (duplicado / em uso)
     */
    class NegocioException extends Exception{

        public function __construct($mensagem, $codigoHttp = 400){
            parent::__construct($mensagem, $codigoHttp);
        }
    }

?>
