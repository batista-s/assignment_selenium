### Teste Automatizado Selenium - Sistema Web PHP para Cadastro de Filmes (trios)

Desenvolver um sistema web simples para cadastrar e exibir filmes, utilizando PHP, MySQL e HTML. Ao final, criar um teste automatizado em Java + Selenium para validar o funcionamento da aplicação.

**Tarefas**
1. Banco de Dados (MySQL)
- Criar um banco de dados chamado bd_filmes.
- Criar uma tabela filme com os seguintes campos:
  • id (chave primária, auto incremento)
  • titulo (texto, obrigatório)
  • diretor (texto, obrigatório)
  • ano_lancamento (ano, obrigatório)
  • genero (texto, obrigatório)

2. Páginas HTML/PHP
- Página com formulário para cadastrar um novo filme.
- Página para exibir todos os filmes, mostrando também os detalhes (título, diretor, ano de lançamento e gênero).

3. Backend em PHP
- Implementar o cadastro e a exibição dos filmes conectando ao banco de dados.
- Exibir mensagens de sucesso ou erro ao cadastrar.

4. Teste Automatizado (Java + Selenium). Obs: vai ser acessado via localhost
- Criar um teste que:
  • Acesse a página inicial.
  • Cadastre um novo filme.
  • Verifique se o filme aparece na listagem com todos os detalhes.
