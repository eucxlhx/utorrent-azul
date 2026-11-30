<div class="card mb-16 nao-imprimir">
    <div class="card-body">
        <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-form" style="flex-wrap:wrap">
            <input type="hidden" name="url" value="admin/relatorio">
            <label class="form-label">De</label>
            <input type="date" name="de" value="<?= e($de) ?>" class="search-input" style="width:auto">
            <label class="form-label">Até</label>
            <input type="date" name="ate" value="<?= e($ate) ?>" class="search-input" style="width:auto">
            <select name="status" class="search-input" style="width:auto">
                <option value="">Todos (menos cancelados)</option>
                <?php foreach (Pedido::STATUS as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary btn-sm">Filtrar</button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">🖨️ Imprimir</button>
        </form>
    </div>
</div>

<h3 class="so-imprimir">uTorrent Azul — Relatório de vendas</h3>
<p class="text-muted mb-16">Período: <strong style="color:var(--text)"><?= dataBr($de) ?> a <?= dataBr($ate) ?></strong>
   <?= $status ? ' · Status: ' . ucfirst($status) : '' ?></p>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">💰</div>
        <div class="stat-info">
            <div class="stat-value"><?= preco($soma) ?></div>
            <div class="stat-label">Faturamento no período</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">🧾</div>
        <div class="stat-info">
            <div class="stat-value"><?= count($pedidos) ?></div>
            <div class="stat-label">Pedidos no período</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">🎯</div>
        <div class="stat-info">
            <div class="stat-value"><?= preco(count($pedidos) ? $soma / count($pedidos) : 0) ?></div>
            <div class="stat-label">Ticket médio</div>
        </div>
    </div>
</div>

<div class="grid-2 mb-16">
    <div class="card">
        <div class="card-header"><div class="card-title">🏷️ Vendas por categoria</div></div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Categoria</th><th>Unidades</th><th>Valor</th></tr></thead>
                <tbody>
                <?php foreach ($porCategoria as $c): ?>
                    <tr><td><?= e($c['categoria']) ?></td><td><?= $c['qtd'] ?></td><td><?= preco($c['valor']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$porCategoria): ?><tr><td colspan="3" class="text-muted">Sem vendas no período.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><div class="card-title">🏆 Mais vendidos</div></div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Jogo</th><th>Unidades</th><th>Valor</th></tr></thead>
                <tbody>
                <?php foreach ($maisVendidos as $m): ?>
                    <tr><td><?= e($m['titulo']) ?></td><td><?= $m['qtd'] ?></td><td><?= preco($m['valor']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$maisVendidos): ?><tr><td colspan="3" class="text-muted">Sem vendas no período.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title">📋 Pedidos do período</div></div>
    <div class="table-wrapper">
        <table>
            <thead><tr><th>#</th><th>Data</th><th>Cliente</th><th>Pagamento</th><th>Status</th><th class="text-right">Total</th></tr></thead>
            <tbody>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td>#<?= $p['id'] ?></td>
                    <td><?= dataBr($p['created_at'], true) ?></td>
                    <td><?= e($p['cliente']) ?></td>
                    <td><?= nomePagamento($p['forma_pagamento']) ?></td>
                    <td><?= badgeStatus($p['status']) ?></td>
                    <td class="text-right"><?= preco($p['total']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pedidos): ?>
                <tr><td colspan="6" class="text-muted">Nenhum pedido nesse período.</td></tr>
            <?php else: ?>
                <tr class="linha-total"><td colspan="5" class="text-right">TOTAL</td><td class="text-right"><?= preco($soma) ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
