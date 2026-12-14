# Desafio Final — Sistema de Pedidos com Menu (Cantina SENAI)

Arquivo: `cantina_senai.php`

Como não tem teclado no exercício, as escolhas do usuário ficam simuladas no array `$cenarios`.
O número passado no terminal escolhe qual cenário rodar:

```bash
php cantina_senai.php 1
```

## O que foi usado

| Estrutura | Onde |
|---|---|
| `do-while` | menu principal, repete até finalizar (4) ou sair (0) |
| `match` | direciona as opções do menu (com `default` para opção inválida) e calcula o desconto do pagamento |
| `foreach` | lista os produtos e mostra os subtotais no resumo |
| `for` | soma o total do pedido |
| `while` | pede a quantidade de novo enquanto for inválida (≤ 0 ou maior que o estoque) |
| `if / elseif / else` | escolhe o que fazer em cada ação |
| `continue` | opção inválida, produto que não existe, pedido vazio |
| `break` | finalizar ou sair do sistema |
| arrays | `$produtos`, `$pedido`, `$cenarios` |

Pagamento: 1-Pix (5% de desconto), 2-Cartão (sem desconto), 3-Dinheiro (3% de desconto), outro valor = "Pagamento inválido".

## Testes registrados

### Teste 1 — Compra normal com Pix (`php cantina_senai.php 1`)
Lista os produtos, adiciona 3 coxinhas e 2 sanduíches, mostra o resumo e paga no Pix.

```
3x Coxinha = R$ 18,00
2x Sanduíche = R$ 24,00
Total parcial: R$ 42,00
...
Total: R$ 42,00
Total a pagar: R$ 39,90
Pedido finalizado. Bom apetite!
```

### Teste 2 — Opção inválida, produto inexistente e pagamento inválido (`php cantina_senai.php 2`)

```
Opção escolhida: 7
Opção inválida! Tente de novo.
...
Produto escolhido: 9
Produto não existe!
...
Adicionado: 2x Suco
...
Pagamento inválido! Pedido não finalizado.
```

### Teste 3 — Estoque insuficiente (`php cantina_senai.php 3`)
Pede 10 sanduíches (só tem 5), depois 0, e só aceita quando digita 2. Paga em dinheiro.

```
Quantidade 10 inválida! Estoque disponível: 5. Digite de novo.
Quantidade 0 inválida! Estoque disponível: 5. Digite de novo.
Adicionado: 2x Sanduíche
...
Total: R$ 24,00
Total a pagar: R$ 23,28
```

### Teste 4 — Resumo com pedido vazio e sair (`php cantina_senai.php 4`)

```
Opção escolhida: 3
Seu pedido está vazio.
Opção escolhida: 0
Saindo sem finalizar o pedido. Até mais!
```
