<div class="card">
    <div class="card-header">
        <div class="card-title">🧑 Clientes da Loja</div>
        <div class="d-flex gap-8">
            <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-form">
                <input type="hidden" name="url" value="admin/clientes">
                <input type="text" name="buscar" value="<?= e($busca) ?>" placeholder="Nome ou e-mail..." class="search-input">
                <button class="btn btn-secondary btn-sm">🔍</button>
            </form>
            <a href="<?= url('admin/clientes/novo') ?>" class="btn btn-primary btn-sm">➕ Novo Cliente</a>
        </div>
    </div>

    <?php if ($clientes): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th style="width:50px">#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Pedidos</th><th>Cadastro</th><th style="width:120px">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td class="text-muted fs-12"><?= $c['id'] ?></td>
                    <td class="fw-bold"><?= e($c['nome']) ?></td>
                    <td class="text-muted"><?= e($c['email']) ?></td>
                    <td><?= e($c['telefone']) ?></td>
                    <td><span class="badge badge-blue"><?= $c['total_pedidos'] ?></span></td>
                    <td class="text-muted fs-12"><?= dataBr($c['created_at']) ?></td>
                    <td>
                        <div class="td-actions">
                            <a href="<?= url('admin/clientes/editar/' . $c['id']) ?>" class="btn btn-warning btn-sm">✏️</a>
                            <button class="btn btn-danger btn-sm"
                                    data-excluir="<?= url('admin/clientes/excluir/' . $c['id']) ?>"
                                    data-nome="<?= e($c['nome']) ?>">🗑️</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="empty-state"><div class="empty-icon">🧑</div><p>Nenhum cliente encontrado.</p></div>
    <?php endif; ?>
</div>
