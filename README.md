# Sistema de Produtos – N2

Aplicação web em **PHP + MySQL** com **3 tabelas**, CRUD completo, **programação em camadas**
(DTO, DAO e Serviço; o roteamento também faz o papel do controlador), **API JSON**, autenticação por sessão, **transação** no banco
e testes no **Postman** e no **TestCase Studio**.

Evolução do sistema de produtos da N1 (uma tabela, páginas PHP) para o nível do sistema de
agenda (várias tabelas, login, JSON + `fetch`, transação).

## Requisitos do trabalho

| Requisito | Onde está |
|---|---|
| Mínimo de 3 tabelas | `usuarios`, `categorias`, `produtos` (`banco/sistema_produtos_n2.sql`) |
| CRUD dos dados | Categorias e produtos: criar, listar/buscar, editar, excluir. Usuários: cadastro e login |
| Programação em camadas | `DTOs/`, `modelos/`, `DAOs/`, `servicos/`, `controladores/rota.php`, `telas/` |
| Testes no Postman | `testes/postman/Sistema_Produtos_N2.postman_collection.json` (46 requisições) |
| Testes no TestCase Studio | `testes/TestCase_Studio_casos_de_teste.md` (17 casos) |

## Como executar

1. Copie a pasta `sistema_produtos_n2` para `htdocs` (XAMPP) e inicie **Apache** e **MySQL**.
2. No phpMyAdmin, importe `banco/sistema_produtos_n2.sql` (cria o banco `sistema_produtos_n2`).
   O banco tem outro nome que o da N1 de propósito, para não misturar as tabelas.
3. Acesse `http://localhost/sistema_produtos_n2/`.
4. Se o MySQL tiver senha no `root`, ajuste `conexao/Conexao.php`.

## Modelo de dados

```mermaid
erDiagram
    usuarios ||--o{ categorias : "possui"
    usuarios ||--o{ produtos : "possui"
    categorias ||--o{ produtos : "classifica"
    usuarios { int id PK  varchar email UK  varchar senha }
    categorias { int id PK  varchar nome  int id_usuarios FK }
    produtos { int id PK  varchar nome  decimal preco  int quantidade  int id_categorias FK  int id_usuarios FK }
```

- Cada usuário só enxerga e altera **os próprios** categorias e produtos (as consultas de categorias e produtos filtram por `id_usuarios`).
- `produtos.id_categorias` usa `ON DELETE RESTRICT`: o banco também impede excluir categoria em uso.

## Arquitetura em camadas

```
telas (HTML + JS: fetch)  →  rota.php  →  Serviço  →  DAO  →  MySQL
                              (HTTP/JSON)  (regras)    (SQL)
```

| Camada | Pasta | Responsabilidade |
|---|---|---|
| Apresentação | `telas/`, `scripts/` | HTML e JavaScript; chama a API com `fetch` e mostra mensagens (SweetAlert2) |
| Rota | `controladores/rota.php` | Única entrada da API: lê o JSON, valida método HTTP e login, devolve JSON com o código HTTP certo |
| Serviço | `servicos/` | Regras de negócio, validações, abre a conexão e controla a **transação** |
| DAO | `DAOs/` | Único lugar com SQL (PDO, `prepare` + `bindValue`) |
| Modelo | `modelos/` | Entidades (`Usuario`, `Categoria`, `Produto`) |
| DTO | `DTOs/` | Objetos simples que trafegam em JSON (a senha nunca volta na resposta) |
| Exceção | `excecoes/NegocioException.php` | Erro de regra de negócio, já com o código HTTP |

### Conceitos aplicados

- **Transação** (`UsuarioServico::salvar`): cadastra o usuário e cria a categoria padrão "Geral"; se um falhar, nenhum é gravado (`beginTransaction`, `commit`, `rollBack`).
- **Senha com hash**: `password_hash` ao cadastrar e `password_verify` no login.
- **Sessão**: `$_SESSION['idUsuario']`; `session_regenerate_id` no login; telas protegidas por `telas/verificarLogin.php`.
- **Associação entre objetos**: `Produto` tem um objeto `Categoria` (carregado com `JOIN`).
- **Regras de negócio**: e-mail único, categoria única por usuário, preço e quantidade válidos, categoria com produtos não pode ser excluída.
- **Verbos HTTP**: `POST` cadastra, atualiza e exclui; `GET` consulta. A ação é identificada pelo parâmetro `acao`.

## API (`controladores/rota.php?acao=...`)

Resposta padrão: `{ "sucesso": true|false, "mensagem": "...", "dados": ... }`

| acao | Método | Parâmetros / corpo JSON | Sucesso | Erros possíveis |
|---|---|---|---|---|
| `salvarUsuario` | POST | `{email, senha}` | 201 | 400, 409 |
| `autenticar` | POST | `{email, senha}` | 200 | 400, 401 |
| `usuarioLogado` | GET | – | 200 | 401 |
| `sair` | POST | – | 200 | – |
| `salvarCategoria` | POST | `{nome}` | 201 | 400, 401, 409 |
| `listarCategorias` | GET | – | 200 | 401 |
| `buscarCategoria` | GET | `?id=` | 200 | 400, 401, 404 |
| `atualizarCategoria` | POST | `?id=` + `{nome}` | 200 | 400, 401, 404, 409 |
| `excluirCategoria` | POST | `?id=` | 200 | 401, 404, 409 (tem produtos) |
| `salvarProduto` | POST | `{nome, preco, quantidade, idCategoria}` | 201 | 400, 401 |
| `listarProdutos` | GET | `?nome=` e/ou `?idCategoria=` (opcionais) | 200 | 400, 401 |
| `buscarProduto` | GET | `?id=` | 200 | 400, 401, 404 |
| `atualizarProduto` | POST | `?id=` + `{nome, preco, quantidade, idCategoria}` | 200 | 400, 401, 404 |
| `excluirProduto` | POST | `?id=` | 200 | 401, 404 |

Outros códigos: **405** (método HTTP errado), **404** (ação inexistente) e **500** (erro inesperado). Erros de conexão/SQL são registrados no log do Apache e retornam uma mensagem genérica.

## Testes

### Postman
1. *Import* → `testes/postman/Sistema_Produtos_N2.postman_collection.json`.
2. Confira a variável `baseUrl` da coleção (`http://localhost/sistema_produtos_n2/controladores/rota.php`).
3. Abra o **Collection Runner** e rode a coleção inteira, **na ordem**. Cada requisição tem testes (`pm.test`) que verificam status HTTP, `sucesso`, mensagem e dados.
4. O Postman guarda o cookie de sessão sozinho. Os ids criados (`idCategoria`, `idProduto`) são salvos em variáveis e reaproveitados nas requisições seguintes.

A coleção cobre cadastro e login, CRUD de categorias e produtos, validações (400), duplicidade (409), inexistentes (404), método errado (405), acesso sem login (401) e **isolamento entre usuários** (o usuário B não acessa dados do A).

### TestCase Studio
Siga `testes/TestCase_Studio_casos_de_teste.md`: 17 casos de interface para gravar com a extensão, com passos, dados e resultado esperado, mais um quadro-resumo para preencher.

## Estrutura de pastas

```
sistema_produtos_n2/
├── index.html
├── estilo.css
├── banco/sistema_produtos_n2.sql
├── conexao/Conexao.php
├── excecoes/NegocioException.php
├── modelos/        Usuario, Categoria, Produto
├── DTOs/           UsuarioDTO, CategoriaDTO, ProdutoDTO
├── DAOs/           UsuarioDAO, CategoriaDAO, ProdutoDAO
├── servicos/       UsuarioServico, CategoriaServico, ProdutoServico
├── controladores/  rota.php (recebe as ações e chama os serviços)
├── scripts/        usuario.js, categoria.js, produto.js
├── telas/          salvarUsuario.html, autenticar.html, home.php, categorias.php, produtos.php, verificarLogin.php
└── testes/         postman/ e TestCase_Studio_casos_de_teste.md
```

## Se algo der errado

- **Postman retorna 500 "Erro na base de dados":** confira se importou o `.sql` e se o MySQL está rodando. A causa detalhada fica em `xampp/apache/logs/error.log`.
- **Tela em branco ou nada acontece nas telas:** abra o console do navegador (F12) e veja a aba *Network* da chamada a `rota.php`.
- **Os alertas não aparecem:** o SweetAlert2 é carregado de um CDN, então precisa de internet.
