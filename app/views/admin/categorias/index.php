<div class="card">
    <div class="card-header">
        <div class="card-title">🏷️ Categorias</div>
        <a href="<?= url('admin/categorias/novo') ?>" class="btn btn-primary btn-sm">➕ Nova Categoria</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th style="width:50px">#</th><th>Nome</th><th>Descrição</th><th>Jogos</th><th style="width:120px">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($categorias as $c): ?>
                <tr>
                    <td class="text-muted fs-12"><?= $c['id'] ?></td>
                    <td class="fw-bold"><?= emojiCategoria($c['nome']) ?> <?= e($c['nome']) ?></td>
                    <td class="text-muted"><?= e($c['descricao']) ?></td>
                    <td><span class="badge badge-blue"><?= $c['total_games'] ?></span></td>
                    <td>
                        <div class="td-actions">
                            <a href="<?= url('admin/categorias/editar/' . $c['id']) ?>" class="btn btn-warning btn-sm">✏️</a>
                            <button class="btn btn-danger btn-sm"
                                    data-excluir="<?= url('admin/categorias/excluir/' . $c['id']) ?>"
                                    data-nome="<?= e($c['nome']) ?>">🗑️</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
