<?php $cancelado = $pedido['status'] === 'cancelado'; ?>

<div class="card mb-16">
    <div class="card-header">
        <div class="card-title">🧾 <?= e($pedido['cliente']) ?> · <?= dataBr($pedido['created_at'], true) ?></div>
        <a href="<?= url('admin/pedidos/ver/' . $pedido['id']) ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
    <?php require __DIR__ . '/_itens.php'; ?>
</div>

<div class="card" style="max-width:640px">
    <div class="card-body">
        <?php if ($cancelado): ?>
            <div class="alert alert-warning">⚠️ Este pedido está cancelado e não pode voltar para outro status.</div>
        <?php endif; ?>

        <form method="POST" action="<?= url('admin/pedidos/atualizar/' . $pedido['id']) ?>" id="form-status">
            <?= Csrf::campo() ?>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" id="status" data-atual="<?= $pedido['status'] ?>" <?= $cancelado ? 'disabled' : '' ?>>
                        <?php foreach (Pedido::STATUS as $s): ?>
                            <option value="<?= $s ?>" <?= $pedido['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($cancelado): ?><input type="hidden" name="status" value="cancelado"><?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="form-label">Forma de pagamento</label>
                    <select name="forma_pagamento" class="form-control">
                        <?php foreach (Pedido::PAGAMENTOS as $f): ?>
                            <option value="<?= $f ?>" <?= $pedido['forma_pagamento'] === $f ? 'selected' : '' ?>><?= nomePagamento($f) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-hint mt-8">Ao mudar para <strong>Cancelado</strong>, os jogos voltam automaticamente para o estoque.</div>
            <div class="form-actions mt-16">
                <button type="submit" class="btn btn-primary btn-lg">✅ Salvar</button>
            </div>
        </form>
    </div>
</div>
