# Lista - Controllers e Routes no Laravel (Semana 14)

## Parte A – Questões Teóricas de Fixação

### 1. Semântica RESTful
GET é feito só para consultar, ele não deveria mudar nada no servidor. Se a exclusão for por GET (um link `<a href="/clientes/10/excluir">`), robôs de busca como o Googlebot que seguem todos os links da página ou o pré-carregamento do navegador podem acessar esse link sozinhos e apagar os registros sem ninguém clicar. Por isso exclusão é com DELETE.

### 2. Idempotência
Idempotente é quando fazer a mesma requisição uma vez ou dez vezes deixa o servidor no mesmo estado. O PUT substitui o recurso inteiro pelos dados enviados, então mandar o mesmo PUT várias vezes dá o mesmo resultado. O POST cria um recurso novo a cada envio, então clicar 10 vezes cria 10 clientes.

### 3. Resource Controllers
- `index` → lista todos os registros
- `create` → mostra o formulário de cadastro
- `store` → salva o novo registro (POST)
- `show` → mostra os detalhes de um registro
- `edit` → mostra o formulário de edição preenchido
- `update` → atualiza o registro (PUT/PATCH)
- `destroy` → exclui o registro (DELETE)

### 4. Injeção de Dependências
O Service Container do Laravel lê o tipo dos parâmetros do método (Reflection). Quando ele vê `Request $request` na assinatura, ele mesmo cria o objeto com os dados da requisição atual e passa para o método, por isso não precisamos fazer `new Request()` nem usar `$_POST`.

### 5. Method Spoofing
O formulário HTML só aceita `method="GET"` ou `method="POST"`. O Laravel contorna isso enviando um POST com um campo escondido `_method` (gerado pelo `@method('PUT')` ou `@method('DELETE')`), e o framework lê esse campo e trata a requisição como PUT/DELETE.

### 6. Ataques CSRF
CSRF é quando um site malicioso faz o navegador da vítima (que está logada no nosso sistema) enviar uma requisição sem ela saber, aproveitando o cookie de sessão. O `@csrf` coloca um token aleatório escondido no formulário que fica guardado na sessão; o Laravel compara esse token em todo POST/PUT/PATCH/DELETE e, como o site de fora não sabe o token, a requisição é recusada (erro 419).

### 7. Constraints de Rota
Servem para validar o formato do parâmetro já na rota, antes de chegar no controller. Ex: `whereNumber('id')` só aceita números e `whereAlphaNumeric('codigo')` só letras e números. Se o formato não bater a rota não é encontrada e o Laravel retorna 404.

### 8. Rotas Nomeadas
1. Se a URL mudar (ex: `/clientes` virar `/parceiros`) é só mudar no `web.php` e todas as views continuam funcionando, sem caçar link por link.
2. O `route()` monta a URL certa com os parâmetros e dá erro se a rota não existir, evitando link quebrado escrito na mão.

### 9. Single Responsibility no Controller
O controller tem que só receber a requisição, chamar quem resolve e devolver a resposta. Se colocar uma validação gigante dentro dele o método passa das 20 linhas e mistura responsabilidades. Por isso o `$request->validate()` deve ser curto ou ir para uma classe Form Request separada.

### 10. A Ferramenta route:list
O `php artisan route:list` mostra todas as rotas com verbo, URL, nome e qual método do controller atende. Assim a equipe (front, back, testes) consegue ver todos os endpoints disponíveis sem abrir o código, e dá para conferir se não ficou rota sobrando ou exposta, como a gente fez com o `--path=fornecedores`.

---

## Parte B – Onde está cada exercício

| Exercício | Rota | Arquivo |
| :--- | :--- | :--- |
| 1. Múltiplos parâmetros com constraints | `GET /clientes/{cliente}/contratos/{ano}` | `ClienteController@contratosPorAno` |
| 2. Resource parcial com only() | `GET /fornecedores` e `GET /fornecedores/{id}` | `FornecedorController` |
| 3. Injeção de dependência (Request) | `GET /clientes/origem` | `ClienteController@origemRequisicao` |
| 4. Grupo admin com prefixo e middleware | `GET /admin/auditoria/clientes` | `ClienteController@auditoriaClientes` |
| 5. PATCH de status | `PATCH /clientes/{id}/status` | `ClienteController@alterarStatus` + botão no `clientes/index.blade.php` |

Todas as rotas estão no `routes/web.php`.
