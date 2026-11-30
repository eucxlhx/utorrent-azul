<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green">💰</div>
        <div class="stat-info">
            <div class="stat-value"><?= preco($totalVendido) ?></div>
            <div class="stat-label">Total vendido (sem cancelados)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">🧾</div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalPedidos ?></div>
            <div class="stat-label">Pedidos · <?= $porStatus['pendente'] ?> pendente(s)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple">🕹️</div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalGames ?></div>
            <div class="stat-label">Jogos · <?= $unidades ?> unidades em estoque</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">🧑</div>
        <div class="stat-info">
            <div class="stat-value"><?= $clientes ?></div>
            <div class="stat-label">Clientes cadastrados</div>
        </div>
    </div>
</div>

<div class="grid-2">
    <!-- GRAFICO -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">📈 Vendas dos últimos 6 meses</div>
            <a href="<?= url('admin/relatorio') ?>" class="btn btn-secondary btn-sm">Ver relatório</a>
        </div>
        <div class="card-body">
            <?php
            $rotulos = [];
            foreach (array_keys($vendasMes) as $mes) {
                $rotulos[] = date('m/y', strtotime($mes . '-01'));
            }
            ?>
            <canvas id="grafico-vendas" height="230"
                    data-rotulos='<?= e(json_encode($rotulos)) ?>'
                    data-valores='<?= e(json_encode(array_values($vendasMes))) ?>'></canvas>
        </div>
    </div>

    <!-- PEDIDOS POR STATUS -->
    <div class="card">
        <div class="card-header">
            <div class="card-title">🧾 Pedidos por status</div>
        </div>
        <div class="card-body">
            <?php foreach ($porStatus as $st => $qtd): ?>
                <div class="linha-status">
                    <a href="<?= url('admin/pedidos', ['status' => $st]) ?>"><?= badgeStatus($st) ?></a>
                    <div class="barra-fundo">
                        <div class="barra barra-<?= $st ?>" style="width: <?= $totalPedidos ? round($qtd / $totalPedidos * 100) : 0 ?>%"></div>
                    </div>
                    <strong><?= $qtd ?></strong>
                </div>
            <?php endforeach; ?>
            <p class="text-muted fs-12 mt-16">Valor dos jogos em estoque: <strong style="color:var(--text)"><?= preco($valorEstoque) ?></strong></p>
        </div>
    </div>
</div>

<div class="grid-2 mt-16">
    <div class="card">
        <div class="card-header">
            <div class="card-title">🕒 Últimos pedidos</div>
            <a href="<?= url('admin/pedidos') ?>" class="btn btn-secondary btn-sm">Todos</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>#</th><th>Cliente</th><th>Data</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                <?php foreach ($ultimos as $p): ?>
                    <tr>
                        <td><a href="<?= url('admin/pedidos/ver/' . $p['id']) ?>">#<?= $p['id'] ?></a></td>
                        <td><?= e($p['cliente']) ?></td>
                        <td class="text-muted fs-12"><?= dataBr($p['created_at']) ?></td>
                        <td><?= badgeStatus($p['status']) ?></td>
                        <td class="fw-bold"><?= preco($p['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">⚠️ Estoque baixo (5 ou menos)</div>
        </div>
        <?php if (!$estoqueBaixo): ?>
            <div class="empty-state"><p>Nenhum jogo com estoque baixo.</p></div>
        <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Jogo</th><th>Estoque</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($estoqueBaixo as $g): ?>
                    <tr>
                        <td><?= e($g['titulo']) ?></td>
                        <td><span class="<?= classeEstoque((int) $g['estoque']) ?>"><?= $g['estoque'] ?></span></td>
                        <td><a href="<?= url('admin/games/editar/' . $g['id']) ?>" class="btn btn-warning btn-sm">Repor</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
