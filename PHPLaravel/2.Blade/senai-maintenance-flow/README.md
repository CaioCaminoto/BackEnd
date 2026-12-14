# SENAI Maintenance Flow — Semana 15 (View Blade)

Sistema de gestão de ordens de manutenção industrial (TPM) feito em Laravel, praticando o motor de templates **Blade**:

- layout mestre com `@extends`, `@section`, `@yield` e `@stack`
- componentes `<x-card-kpi>`, `<x-badge-prioridade>`, `<x-badge-status>` e `<x-alert>` (com `@props` e `$slot`)
- sub-view `partials/_barra_filtro` com `@include`
- `@forelse ... @empty` e a variável `$loop` (`iteration`, `first`, `even`)
- escape automático com `{{ }}` contra XSS e `@csrf` / `@method` nos formulários
- CRUD de equipamentos e de ordens de serviço (rota da O.S. pelo `codigo`)

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

O banco usado no laboratório é o SQLite (`database/database.sqlite`). Para usar o PostgreSQL é só trocar as variáveis `DB_*` no `.env`. As senhas ficam só no `.env`, que não vai para o GitHub.

## Estrutura principal

```text
app/Http/Controllers/  DashboardController, EquipamentoController, OrdemServicoController
app/Models/            Equipamento, OrdemServico
database/migrations/   create_equipamentos_table, create_ordens_servico_table
resources/views/       layouts/app, components/*, dashboard/index, equipamentos/*, ordens/*, partials/_barra_filtro
routes/web.php         redirect / -> /dashboard, resources de equipamentos e ordens
```

## Roteiro de testes (feito no laboratório)

| # | Teste | Resultado |
|---|---|---|
| 1 | Acessar `/` | Redireciona (302) para `/dashboard` e mostra os 4 cartões `<x-card-kpi>` |
| 2 | Navegar entre Dashboard, Equipamentos e Ordens | Cabeçalho e rodapé iguais em todas as telas; o link da rota atual recebe a classe `ativo` |
| 3 | Abrir `/equipamentos` | Linhas com cores alternadas por `$loop->even` e o primeiro item com a etiqueta `[Top 1]` |
| 4 | Abrir `/ordens?status=inexistente` | Mostra a mensagem do `@empty`: "Nenhuma ordem de serviço localizada com os critérios selecionados." |
| 5 | Cadastrar O.S. com o título `<script>alert('Ataque XSS!');</script>` | O texto aparece escapado (`&lt;script&gt;...`) na tabela e o alerta não executa |
| 6 | Olhar `storage/framework/views` | Arquivos `.php` com nome em hash gerados pelo Blade |
| 7 | Rodar `php artisan view:clear` | "Compiled views cleared successfully." e as views são compiladas de novo no próximo acesso |
| 8 | Abrir "Ver Ficha" de uma O.S. | O `<script>` do botão Imprimir aparece no final do `<body>`, no lugar do `@stack('scripts')` |

Extra: enviar o formulário sem o `_token` devolve **419 Page Expired** (proteção CSRF) e enviar campos inválidos volta para o formulário com as mensagens de erro.
