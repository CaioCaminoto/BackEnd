# SENAI Tech Store — Semana 16 (Migrations, Seeders, Models e Factories)

Loja de informática feita em Laravel para praticar **Database as Code**:

- 3 migrations em ordem de dependência (`categorias` → `fornecedores` → `produtos`) com `foreignId()->constrained()->restrictOnDelete()`
- Models Eloquent com `$fillable` e relacionamentos `hasMany` / `belongsTo`
- Factories com o Faker em **pt_BR** (`CategoriaFactory`, `FornecedorFactory`, `ProdutoFactory` com SKU `TEC-00000`)
- Seeders orquestrados pelo `DatabaseSeeder` (6 categorias, 10 fornecedores e 100 produtos)
- Catálogo em Blade com KPIs, filtro por categoria, badges de estoque e paginação

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Acessar `http://localhost:8000/catalogo`. O laboratório usa SQLite; para PostgreSQL é só trocar as variáveis `DB_*` no `.env` (o `.env` não vai para o GitHub).

## Roteiro de testes (resultado obtido)

| # | Teste | Resultado |
|---|---|---|
| 1 | `php artisan migrate:fresh` | Tabelas `categorias`, `fornecedores` e `produtos` criadas em sequência, sem erro de chave estrangeira |
| 2 | `php artisan migrate:status` | As 3 migrations com status `Ran` no batch `[1]` |
| 3 | `php artisan migrate:rollback` | `down()` executado na ordem inversa: produtos → fornecedores → categorias |
| 4 | `php artisan migrate:fresh --seed` | `CategoriaSeeder` e `FornecedorSeeder` rodam (`RUNNING` / `DONE`) e depois os 100 produtos |
| 5 | Tinker | `Categoria::count()` = 6, `Produto::count()` = 100, e `$p->categoria->nome` / `$p->fornecedor->razao_social` funcionando |
| 6 | Conferir a tabela `produtos` no SGBD | `categoria_id` e `fornecedor_id` apontam para ids que existem; `preco` com 2 casas decimais |
| 7 | Abrir `/catalogo` no navegador | 4 KPIs, 12 produtos por página, badges ESGOTADO / CRÍTICO / DISPONÍVEL e links de paginação (o filtro de categoria continua entre as páginas) |
| 8 | No Tinker: `App\Models\Categoria::first()->delete();` | `QueryException` de integridade (`FOREIGN KEY constraint failed`): o banco não deixa apagar categoria com produtos |
