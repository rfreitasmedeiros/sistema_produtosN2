# Casos de teste de interface (para gravar com o TestCase Studio)

O **TestCase Studio** é uma extensão do navegador que grava as ações feitas na tela
(cliques, digitação, navegação) como passos em linguagem natural. Você pode salvar ou copiar
os passos gravados como caso de teste e tirar prints como evidência.

> O nome exato dos botões da extensão pode mudar conforme a versão. Em geral: abra a extensão,
> inicie a gravação, execute os passos abaixo, pare a gravação e salve/copie o resultado.

## Como usar este roteiro

1. Suba o Apache e o MySQL (XAMPP) e importe `banco/sistema_produtos_n2.sql`.
2. Abra `http://localhost/sistema_produtos_n2/` no Chrome com o TestCase Studio instalado.
3. Para cada caso (CT-01, CT-02, ...): inicie a gravação, execute os passos, confira o
   **resultado esperado**, pare e salve com o nome do caso.
4. Os casos dependem uns dos outros (na ordem). Use um e-mail novo a cada rodada completa
   (ex.: `aluno02@exemplo.com`), porque o e-mail é único.

Dados usados: e-mail `aluno01@exemplo.com`, senha `senha123`.

IDs dos elementos (úteis para conferir os seletores gerados): `email`, `senha`, `btnSalvar`,
`btnEntrar`, `btnSair`, `nome`, `preco`, `quantidade`, `idCategoria`, `filtroNome`,
`filtroCategoria`, `btnBuscar`, `btnLimpar`, `btnCancelar`.

---

## Usuário e login

### CT-01 – Cadastrar usuário com sucesso
- **Pré-condição:** e-mail ainda não cadastrado.
- **Passos:** abrir `index.html` → clicar em *Cadastrar* → digitar `aluno01@exemplo.com` em E-mail →
  digitar `senha123` em Senha → clicar em *Cadastrar*.
- **Esperado:** alerta "Usuário cadastrado com sucesso" e redirecionamento para a tela de login.

### CT-02 – Cadastrar com e-mail repetido
- **Passos:** repetir os passos do CT-01 com o mesmo e-mail.
- **Esperado:** alerta de erro "E-mail já cadastrado"; permanece na tela de cadastro.

### CT-03 – Cadastrar com dados inválidos
- **Passos:** (a) e-mail `isso-nao-e-email` + senha `senha123` → *Cadastrar*;
  (b) e-mail `novo@exemplo.com` + senha `123` → *Cadastrar*.
- **Esperado:** (a) "Campo e-mail inválido"; (b) "A senha deve ter pelo menos 6 caracteres".

### CT-04 – Login com senha errada
- **Passos:** abrir *Login* → e-mail `aluno01@exemplo.com`, senha `errada123` → *Entrar*.
- **Esperado:** alerta "E-mail ou senha não conferem"; continua na tela de login.

### CT-05 – Login válido
- **Passos:** e-mail `aluno01@exemplo.com`, senha `senha123` → *Entrar*.
- **Esperado:** abre `home.php` mostrando "Logado como aluno01@exemplo.com" e os links
  Categorias e Produtos.

### CT-06 – Tela protegida sem login
- **Pré-condição:** sem sessão (janela anônima ou após sair).
- **Passos:** abrir direto `http://localhost/sistema_produtos_n2/telas/produtos.php`.
- **Esperado:** redireciona para `autenticar.html`.

---

## Categorias

### CT-07 – Cadastrar categoria
- **Pré-condição:** logado (CT-05). **Passos:** *Categorias* → Nome `Bebidas` → *Cadastrar*.
- **Esperado:** alerta de sucesso; a tabela passa a listar "Geral" (criada no cadastro do usuário)
  e "Bebidas".

### CT-08 – Categoria repetida
- **Passos:** Nome `Bebidas` → *Cadastrar*.
- **Esperado:** "Já existe uma categoria com esse nome".

### CT-09 – Editar categoria
- **Passos:** na linha "Bebidas" clicar em *Editar* → título muda para "Editando categoria #..." →
  trocar o nome para `Bebidas geladas` → *Atualizar*.
- **Esperado:** alerta de sucesso e tabela com o novo nome; formulário volta ao modo "Nova categoria".

---

## Produtos

### CT-10 – Cadastrar produto
- **Passos:** *Produtos* → Nome `Refrigerante 2L`, Preço `8.50`, Quantidade `20`,
  Categoria `Bebidas geladas` → *Cadastrar*.
- **Esperado:** alerta de sucesso; linha na tabela com categoria "Bebidas geladas", preço
  "R$ 8,50" e quantidade 20.

### CT-11 – Cadastrar produto com dados inválidos
- **Passos:** (a) preço `-5`; (b) quantidade `1.5`; (c) nome vazio — sempre clicando em *Cadastrar*.
- **Esperado:** (a) "Campo preço inválido"; (b) "Campo quantidade inválido"; (c) "Campo nome inválido".
  Nenhum produto novo na tabela.

### CT-12 – Buscar e filtrar
- **Pré-condição:** estar logado e ter a categoria padrão `Geral` e a categoria `Bebidas geladas`
  (criada no CT-09).
- **Passos:** em *Produtos*, cadastre um segundo produto: Nome `Água mineral`, Preço `3.00`,
  Quantidade `10`, Categoria `Geral`. Depois digite `Refri` em *Buscar pelo nome* → *Buscar*;
  clique em *Limpar*; por fim escolha `Geral` no filtro de categoria → *Buscar*.
- **Esperado:** a busca por `Refri` mostra somente `Refrigerante 2L`; *Limpar* mostra os dois
  produtos; o filtro `Geral` mostra somente `Água mineral`.

### CT-13 – Editar produto
- **Passos:** na linha do produto clicar em *Editar* → campos vêm preenchidos → mudar Quantidade
  para `15` → *Atualizar*.
- **Esperado:** alerta de sucesso e quantidade 15 na tabela.

### CT-14 – Excluir categoria que tem produtos
- **Passos:** *Categorias* → *Excluir* na categoria "Bebidas geladas" → confirmar.
- **Esperado:** alerta de erro "Não é possível excluir: existem produtos nesta categoria".

### CT-15 – Excluir produto (cancelar e confirmar)
- **Passos:** *Produtos* → *Excluir* → clicar em *Cancelar*; depois *Excluir* de novo → *Sim, excluir*.
- **Esperado:** ao cancelar nada muda; ao confirmar, alerta de sucesso e a linha some.

### CT-16 – Excluir categoria vazia
- **Passos:** *Categorias* → *Excluir* em "Bebidas geladas" → *Sim, excluir*.
- **Esperado:** alerta de sucesso; a categoria some da tabela.

### CT-17 – Sair e tentar voltar
- **Passos:** em `home.php` clicar em *Sair* → no navegador clicar em "voltar".
- **Esperado:** vai para a tela de login e a tela protegida não é exibida (redireciona para o login).

---

## Quadro-resumo (preencher após a execução)

| Caso | Descrição | Resultado obtido | Passou? |
|------|-----------|------------------|---------|
| CT-01 | Cadastrar usuário | | |
| CT-02 | E-mail repetido | | |
| CT-03 | Dados inválidos no cadastro | | |
| CT-04 | Login com senha errada | | |
| CT-05 | Login válido | | |
| CT-06 | Tela protegida sem login | | |
| CT-07 | Cadastrar categoria | | |
| CT-08 | Categoria repetida | | |
| CT-09 | Editar categoria | | |
| CT-10 | Cadastrar produto | | |
| CT-11 | Produto com dados inválidos | | |
| CT-12 | Buscar e filtrar | | |
| CT-13 | Editar produto | | |
| CT-14 | Excluir categoria com produtos | | |
| CT-15 | Excluir produto | | |
| CT-16 | Excluir categoria vazia | | |
| CT-17 | Sair e voltar | | |
