<div class="card">
    <h2><?= htmlspecialchars($produto['nome']) ?></h2>
    <p>Código: #<?= (int) $produto['id'] ?></p>
    <p>Categoria: <?= htmlspecialchars($produto['categoria']) ?></p>
    <p>Preço unitário: R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></p>
    <p>Estoque: <?= (int) $produto['estoque'] ?> un</p>
    <p>Cadastrado em: <?= htmlspecialchars(date('d/m/Y', strtotime($produto['cadastrado_em']))) ?></p>
    <a href="/produtos">&larr; Voltar</a>
</div>
