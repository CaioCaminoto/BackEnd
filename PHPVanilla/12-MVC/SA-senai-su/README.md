# SENAI Supply MVC - Especificações de Requisitos do Sistema - Documentação em Formato ISO 29148

## 1. Identificação

- Projeto: SENAI Supply MVC 
- Versão 1.0
- Responsável: Equipe de Desenvolvimento (I1D46B)

## 2. Objetivo 

- Desenvolver uma aplicação web didática em arquitetura MVC Artesanal com PHP 8.3+;
- PostgresSQL, Composer (PSR-4), controle estrito de autenticação por sessão
- Interceptação de rotas por Guards/Middlewares, registro transacionais (ACID) de Movimentação de estoque e gravação constinua de logs de auditoria corporativa

## 3. Escopo 

### 3.1 Contextualização 

Na manufatura 4.0, sistemas legados com código espaguete geram gargalos de produção, falhas de segurança e inconsistências graves de estoque. Como desenvolvedor back-end júnior na fábrica do SENAI, sua equipe foi convocada para refatorar e modernizar o SENAI Supply, substituindo scripts desorganizados por uma arquitetura corporativa Model-View-Controller (MVC) artesanal.
O sistema deve blindar o acesso por perfis de operadores, garantir a integridade atômica das movimentações físicas de insumos e manter uma trilha contínua de auditoria em arquivos de log protegidos.

### 3.2 Orientação do Desenvolvimento

- Autenticação com senhas criptografas
- Controle de acesso baseado em papeis(RBAC) com Guards
- Elaboração das Regra de Negócio e Aplicação em Camadas MVC
- Padrão Front Controller e Autoload PSR-4
- Controle Transacional do Banco de Dados (ACID - Atomicidade, Consistência, Isolamento, Durabilidade)
- Serviço de Auditoria de Logs

## Requsitos do Sistemas


### 4.1 Requisitos Funcionais (RF)

- **RF-001** - Autenticação de Usuários: O sistema deve autenticar o usuário por e-mail e senha
- **RF-002** - Logout Seguro: O encerramento da sessão deve ocorrer exclusivamento via `POST/logout`
- **RF-003** - Guard de Autenticação: Rotas restritas devem direcionar usuário para login
- **RF-004** - Guard de Autorização por Perfil: retrição de Rotas por Perfil de Usuário
- **RF-005** - Catalogo de Produtos: `GET` listar produtos
- **RF-006** - Cadastrar Produtos: `POST` persistir novo produto
- **RF-007** - Atualizar Registro de Produtos: `UPDATE` de produtos
- **RF-008** - Registro de Movimentação: `POST` movimentação
- **RF-009** - Validação de Movimentações: impedir movimetações indevidas
- **RF-010** - histórico de Movimetações: `GET` listar as movimetações
- **RF-011** - Registro de Logs : aramazenar eventos de logs em logs/app.log

### 4.2 Requisitos Não Funcionais (RNF)

- **RNF-001** - Segurança de Senhas: Usar criptografia para salvar as senhas no banco
- **RNF-002** - Integridade Transacional (ACID): Movimentações devem usar PDO
- **RNF-003** - Prevenção XSS: sanitização de dados com `htmlspecialchars`
- **RNF-004** - Utilização de Arquitetura MVC: utilização de Model-View-Controller Artesanal


## Diagramas do Sistema

### Diagrama de Entidade Relacionais (DER)

```mermaid
erDiagram
    title ["Diagrama Entidade-Relacionamento (Modelo Conceitual)"]
   
    usuarios{
        int id PK
        varchar nome
        varchar email
        varchar senha_hash
        varchar perfil
        timestamp criado_em
    }

    produtos{
        int id PK
        varchar nome
        numeric preco
        int estoque
        varchar categoria
        timestamp cadastrado_em
    }

    movimentacoes_estoque{
        int id PK
        int produto_id FK
        int usuario_id FK
        varchar tipo
        int quantidade
        varchar motivo
        timestamp criado_em
    }

    usuarios ||--o{ movimentacoes_estoque : realiza
    produtos ||--o{ movimentacoes_estoque : registra

```

## Estrutura Completa de Diretórios do Projeto

Crie rigorosamente a seguinte árvore de pastas e arquivos no seu espaço de trabalho

```text
senai-supply-mvc/
├── README.md                   <- Requisitos e critérios de aceitação
├── composer.json               <- Mapeamento de Autoload PSR-4
├── config/
│   └── database.ini            <- Credenciais isoladas do Banco de Dados
├── logs/
│   └── app.log                 <- Arquivo de logs e auditoria da aplicação
├── public/
│   └── index.php               <- Front Controller (Ponto único de entrada)
├── schema.sql                  <- DDL de usuários, produtos e movimentações
└── src/
    ├── Controllers/
    │   ├── AuthController.php          <- Login, autenticação e logout
    │   ├── HomeController.php          <- Dashboard e métricas de estoque
    │   ├── MovimentacaoController.php  <- Registro e auditoria de movimentações
    │   └── ProdutoController.php       <- Catálogo e cadastro de insumos
    ├── Core/
    │   ├── ConexaoBanco.php    <- Provedor Singleton de conexão PDO
    │   ├── Controller.php      <- Classe base abstrata com renderização e CSRF
    │   ├── Guards/
    │   │   └── AuthGuard.php   <- Middleware/Guard de autenticação e perfis
    │   ├── Logger.php          <- Serviço centralizado de logs da aplicação
    │   └── Roteador.php        <- Roteador HTTP artesanal com suporte a Guards
    ├── Models/
    │   ├── Movimentacao.php    <- Regras e transação de movimentação (ACID)
    │   ├── Produto.php         <- Regras de negócio e catálogo de insumos
    │   └── Usuario.php         <- Persistência e busca segura de usuários
    └── Views/
        ├── layout/
        │   ├── header.php      <- Cabeçalho com sessão, perfil e logout
        │   └── footer.php      <- Rodapé corporativo compartilhado
        ├── auth/
        │   └── login.php       <- Formulário de autenticação com CSRF
        ├── home/
        │   └── index.php       <- Dashboard com métricas gerais
        ├── movimentacoes/
        │   ├── historico.php   <- Tabela de auditoria de movimentações
        │   └── novo.php        <- Formulário para registrar entrada ou saída
        └── produtos/
            ├── criar.php       <- Formulário de novo insumo
            └── listar.php      <- Tabela de insumos com atalho de movimentação
```

## Etapas do Desenvolvimento:

### Modelagem Ralacional e Script DDL (`schema.sql`)
Criar o Banco de Dados e Executar o Script SQL para Criação das Tabelas

### Configuração do Autoload PSR-4 (`composer.json`)
Criar o arquivo `composer.json` na raiz do projeto

### Criar a Conexão com o Banco de Dados
Conecta o banco de dados ao sistema

#### Criar o Arquivo `config/database.ini`
Envelopamento de dados sensíveis 

#### Criar o Arquivo ConexaoBanco (`src/Core/ConexaoBanco`)
O mesmo de sempre em formato de singleton (uma conexão por vez)

### Criar a Classe de Looger do sistema  (`src/Core/Looger.php`)
Identificar erros e permitir conexões corretas, erros detalhados para administradores do sistema e erros filtrados para os clientes


## Montagem da Arquitetura MVC (Model - View - Controller):

### Modelagem do Sistema o Model (`src/Models`)

#### Usuários (`src/Models/Usuario.php`)

#### Produtos (`src/Models/Produto.php`)

#### Movimentação (`src/Models/Movimentacao.php`)


## Como Rodar o Projeto

1. Criar o banco no PostgreSQL (`CREATE DATABASE senai_supply_mvc;`) e rodar o `SA-senai-su/schema.sql` dentro dele.
2. Copiar `config/database.example.ini` para `config/database.ini` e colocar o usuário e a senha do seu Postgres.
   O `database.ini` está no `.gitignore`, então a senha do banco nunca vai para o GitHub.
3. Na pasta `12-MVC`, gerar o autoload e subir o servidor apontando para a pasta `public`:

```bash
composer dump-autoload -o
php -S localhost:8000 -t public
```

Usuários de teste (senha salva no banco só como hash BCRYPT): `admin@senai.supply`, `gestor@senai.supply` e `almoxarife@senai.supply`, todos com a senha `Senai@2026`.

## Matriz de Permissões (RBAC)

| Rota | gestor | almoxarife | admin |
|---|---|---|---|
| `GET /`, `GET /produtos`, `GET /movimentacoes`, `POST /logout` | ✅ | ✅ | ✅ |
| `GET /produtos/novo`, `POST /produtos/salvar` | 403 | ✅ | ✅ |
| `GET /movimentacoes/novo`, `POST /movimentacoes/salvar` | 403 | ✅ | ✅ |

Visitante sem login é redirecionado para `/login` em qualquer rota protegida.

## Roteiro dos 9 Testes de Laboratório

| # | Teste | Como fazer | Resultado esperado |
|---|---|---|---|
| 1 | Bloqueio de anônimo | Acessar `http://localhost:8000/` sem login | Redireciona para `/login` e grava `[AVISO] Acesso anônimo redirecionado para login` no log |
| 2 | Login com senha errada | Entrar com `gestor@senai.supply` e senha errada | Mensagem "Credenciais incorretas." e `[AVISO] Falha na tentativa de login` no log |
| 3 | Login correto | Entrar com `gestor@senai.supply` / `Senai@2026` | Abre o painel; o ID da sessão muda (`session_regenerate_id`) e grava `[INFO] Login corporativo bem-sucedido` |
| 4 | Guard 403 por perfil | Logado como gestor, acessar `/produtos/novo` | HTTP 403 "Acesso Proibido" e `[AVISO] Acesso 403 negado por perfil incompatível` |
| 5 | Cadastro de insumo | Logado como almoxarife, cadastrar um insumo em `/produtos/novo` | Insumo aparece no catálogo e grava `[INFO] Novo insumo cadastrado` |
| 6 | Entrada de estoque | Clicar em "Movimentar", tipo ENTRADA, 10 unidades | Saldo aumenta 10 e a movimentação aparece no histórico com o operador |
| 7 | Saída maior que o saldo (ACID) | Fazer uma SAÍDA maior que o estoque atual | Mensagem "Saldo insuficiente", `rollBack()` (saldo não muda, nada no histórico) e `[AVISO] Tentativa de retirada rejeitada` |
| 8 | CSRF | No DevTools, apagar o `<input name="csrf_token">` do formulário e enviar | Operação bloqueada com "Sessão expirada" e `[AVISO]` de token CSRF inválido |
| 9 | Auditoria do log | Abrir `logs/app.log` (fora da pasta `public`) | Linhas no formato `[2026-10-28 10:15:02] [INFO] [IP: 127.0.0.1] mensagem {"contexto":"json"}` |

Teste extra: clicar em "Sair" faz o logout só por `POST /logout` (com token CSRF) e volta para `/login`.
