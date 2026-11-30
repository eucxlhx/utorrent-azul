<div class="grid-2 mb-16">
    <div class="card">
        <div class="card-header"><div class="card-title">🧑 Cliente</div></div>
        <div class="card-body info-lista">
            <p><span>Nome</span> <?= e($pedido['cliente']) ?></p>
            <p><span>E-mail</span> <?= e($pedido['cliente_email']) ?></p>
            <p><span>Telefone</span> <?= e($pedido['cliente_telefone']) ?></p>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><div class="card-title">🧾 Pedido #<?= $pedido['id'] ?></div></div>
        <div class="card-body info-lista">
            <p><span>Data</span> <?= dataBr($pedido['created_at'], true) ?></p>
            <p><span>Pagamento</span> <?= nomePagamento($pedido['forma_pagamento']) ?></p>
            <p><span>Status</span> <?= badgeStatus($pedido['status']) ?></p>
        </div>
    </div>
</div>

<div class="card mb-16">
    <div class="card-header"><div class="card-title">🕹️ Itens</div></div>
    <?php require __DIR__ . '/_itens.php'; ?>
</div>

<div class="form-actions">
    <a href="<?= url('admin/pedidos/editar/' . $pedido['id']) ?>" class="btn btn-warning btn-lg">✏️ Alterar status</a>
    <a href="<?= url('admin/pedidos') ?>" class="btn btn-secondary btn-lg">← Voltar</a>
</div>
