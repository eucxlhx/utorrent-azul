<div class="card">
    <div class="card-header">
        <div class="abas-status">
            <a href="<?= url('admin/pedidos') ?>" class="<?= $status === '' ? 'ativa' : '' ?>">Todos (<?= array_sum($porStatus) ?>)</a>
            <?php foreach (Pedido::STATUS as $s): ?>
                <a href="<?= url('admin/pedidos', ['status' => $s]) ?>" class="<?= $status === $s ? 'ativa' : '' ?>">
                    <?= ucfirst($s) ?> (<?= $porStatus[$s] ?>)
                </a>
            <?php endforeach; ?>
        </div>
        <a href="<?= url('admin/pedidos/novo') ?>" class="btn btn-primary btn-sm">➕ Novo Pedido</a>
    </div>

    <?php if ($pedidos): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th>#</th><th>Cliente</th><th>Data</th><th>Itens</th><th>Pagamento</th><th>Status</th><th>Total</th><th style="width:140px">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td class="fw-bold">#<?= $p['id'] ?></td>
                    <td><?= e($p['cliente']) ?></td>
                    <td class="text-muted fs-12"><?= dataBr($p['created_at'], true) ?></td>
                    <td><?= (int) $p['qtd_itens'] ?></td>
                    <td><?= nomePagamento($p['forma_pagamento']) ?></td>
                    <td><?= badgeStatus($p['status']) ?></td>
                    <td class="fw-bold"><?= preco($p['total']) ?></td>
                    <td>
                        <div class="td-actions">
                            <a href="<?= url('admin/pedidos/ver/' . $p['id']) ?>" class="btn btn-secondary btn-sm" title="Ver">👁️</a>
                            <a href="<?= url('admin/pedidos/editar/' . $p['id']) ?>" class="btn btn-warning btn-sm" title="Editar">✏️</a>
                            <button class="btn btn-danger btn-sm" title="Excluir"
                                    data-excluir="<?= url('admin/pedidos/excluir/' . $p['id']) ?>"
                                    data-nome="o pedido #<?= $p['id'] ?>">🗑️</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="empty-state"><div class="empty-icon">🧾</div><p>Nenhum pedido aqui.</p></div>
    <?php endif; ?>
</div>
