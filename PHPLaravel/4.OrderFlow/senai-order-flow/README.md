# SENAI Order Flow (B2B Industrial) — Semanas 17, 18 e 19

Sistema de gestão de pedidos industriais, cotações e entregas feito em Laravel, juntando o material das três semanas:

| Semana | Tema | O que tem no projeto |
|---|---|---|
| 17 | Eloquent ORM e relacionamentos | Cliente ↔ PerfilFinanceiro (**1:1**), Cliente → Pedidos e Categoria → Produtos (**1:N**), Pedido ↔ Produto pela pivô `itens_pedido` (**N:N** com `withPivot`), escopos `aprovados()` e `recentes()`, Eager Loading com `with()` e `withCount()` |
| 18 | Form Requests e CSRF | `StoreProdutoRequest` / `UpdateProdutoRequest` com mensagens em pt-BR, `prepareForValidation()` no SKU, regra customizada `SkuIndustrialRule` (PRD-0000), upload de foto com `image` e `mimes`, `$request->validated()` contra mass assignment, `@csrf`, `old()` e `@error` |
| 19 | API RESTful | `php artisan install:api`, `Route::apiResource('entregas')`, `EntregaResource` e `PedidoResumoResource` com `whenLoaded()`, status 200 / 201 / 204 / 404 / 422 |

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Telas: `/pedidos`, `/clientes` e `/produtos`. API: `/api/entregas`.
O laboratório usa SQLite; para PostgreSQL é só trocar as variáveis `DB_*` no `.env` (que não vai para o GitHub).

Observação: os SKUs do seeder usam o padrão `PRD-0000` (ex.: `PRD-0501`) para já estarem de acordo com a `SkuIndustrialRule` da semana 18. Assim dá para editar um produto semeado sem mudar o SKU.

## Estrutura principal

```text
app/Http/Controllers/      PedidoController, ClienteController, ProdutoController, Api/EntregaController
app/Http/Requests/         StoreProdutoRequest, UpdateProdutoRequest, StoreEntregaRequest, UpdateEntregaRequest
app/Http/Resources/        EntregaResource, PedidoResumoResource
app/Rules/                 SkuIndustrialRule
app/Models/                Cliente, PerfilFinanceiro, Categoria, Produto, Pedido, Entrega
database/migrations/       clientes, perfis_financeiros, categorias, produtos, pedidos, itens_pedido, add_imagem, entregas
resources/views/           layouts/app, components/(badge-status, card-kpi), pedidos/*, clientes/index, produtos/*
routes/web.php e api.php
```

## Testes — Semana 17 (Eloquent)

| # | Teste | Resultado |
|---|---|---|
| 1 | `php artisan migrate:fresh --seed` | Tabelas criadas e carga feita sem erro |
| 2 | Tinker: `App\Models\Cliente::first()->perfilFinanceiro->limite_credito` | `250000` (relação 1:1) |
| 3 | Tinker: `App\Models\Pedido::first()->produtos->first()->pivot->quantidade` | `20` (dado da tabela pivô) |
| 4 | Tinker com `DB::listen` + `Pedido::with(['cliente', 'produtos'])->get()` | Exatamente **3 queries** usando `WHERE ... IN (1, 2)`: sem N+1 |
| 5 | Tinker: `App\Models\Pedido::aprovados()->count()` | `1` |
| 6 | Abrir `/pedidos` | Lista os pedidos com cliente, crédito (1:1), qtd de itens (`withCount`) e faturamento aprovado R$ 6.400,00 |
| 7 | Clicar em "Ver Itens (N:N)" | Mostra quantidade e preço da pivô com subtotal (20 × R$ 180,00 = R$ 3.600,00) |

## Testes — Semana 18 (Form Requests e CSRF)

| Teste | Resultado |
|---|---|
| Enviar o formulário sem o `_token` | **419 Page Expired** |
| Preço `-50` e estoque `-3` | Volta para o formulário com "O preço do produto deve ser estritamente maior que zero." e "O estoque não pode ser negativo.", mantendo os outros campos (`old()`) |
| SKU `" prd-9001 "` | Vira `PRD-9001` no `prepareForValidation()` e salva |
| SKU `ABC-123` | Bloqueado: "deve seguir o padrão industrial PRD-0000" |
| Enviar um `.txt` no campo imagem | Bloqueado: "O arquivo enviado deve ser uma imagem válida." |
| Editar só o preço de um produto, sem mexer no SKU | Salva normalmente graças ao `Rule::unique(...)->ignore($produto)` |

## Testes — Semana 19 (API com header `Accept: application/json`)

| Requisição | Resultado |
|---|---|
| `POST /api/entregas` com dados válidos | **201 Created** com o JSON dentro de `data` (inclui o pedido e o cliente) |
| `POST /api/entregas` com `pedido_id: 9999` e `motorista: ""` | **422** com as mensagens em português |
| `GET /api/entregas` | **200** com `data`, `links` e `meta` (paginado) |
| `PUT /api/entregas/1` com `status: ENTREGUE` | **200** com o status atualizado |
| `GET /api/entregas/99999` | **404** em JSON |
| `DELETE /api/entregas/1` | **204 No Content** |

Exemplo de corpo para criar uma entrega:

```json
{
  "pedido_id": 1,
  "codigo_rastreio": "ENT-2026-0001",
  "motorista": "Carlos Eduardo Silva",
  "status": "AGUARDANDO",
  "previsao_entrega": "2026-11-30",
  "observacoes": "Entregar na portaria 2"
}
```
