<div class="card">
    <h2><?= htmlspecialchars($titulo) ?></h2>

    <?php if ($mensagem !== ''): ?>
        <div class="aviso"><?= htmlspecialchars($mensagem) ?></div>
    <?php endif; ?>

    <form method="GET" action="/produtos">
        <select name="categoria">
            <option value="">Todas as categorias</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>" <?= $cat === $categoriaAtual ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filtrar</button>
    </form>

    <table>
        <tr>
            <th>Cód</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th></th>
        </tr>
        <?php if (empty($produtos)): ?>
            <tr><td colspan="6">Nenhum insumo encontrado.</td></tr>
        <?php endif; ?>
        <?php foreach ($produtos as $p): ?>
            <tr>
                <td>#<?= (int) $p['id'] ?></td>
                <td><a href="/produtos/<?= (int) $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></a></td>
                <td><?= htmlspecialchars($p['categoria']) ?></td>
                <td>R$ <?= number_format((float) $p['preco'], 2, ',', '.') ?></td>
                <td><?= (int) $p['estoque'] ?> un</td>
                <td>
                    <form method="POST" action="/produtos/excluir" onsubmit="return confirm('Tem certeza que deseja excluir este insumo?')">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <button type="submit" class="btn btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
