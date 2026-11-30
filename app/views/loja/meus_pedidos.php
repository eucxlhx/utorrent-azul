<section class="games-section">
    <div class="section-label">🧾 Meus Pedidos</div>

    <?php if (!$pedidos): ?>
        <div class="empty">
            <div class="empty-icon">🧾</div>
            <h3>Você ainda não fez nenhum pedido</h3>
            <p><a href="<?= url() ?>" style="color:var(--steam-blue-l)">Ir para a loja</a></p>
        </div>
    <?php endif; ?>

    <?php foreach ($pedidos as $p): ?>
        <div class="caixa pedido">
            <div class="pedido-topo">
                <strong>Pedido #<?= $p['id'] ?></strong>
                <span class="cinza"><?= dataBr($p['created_at'], true) ?></span>
                <span class="status status-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span>
                <span class="cinza"><?= nomePagamento($p['forma_pagamento']) ?></span>
                <strong class="pedido-total"><?= preco($p['total']) ?></strong>
            </div>
            <ul>
                <?php foreach ($p['itens'] as $i): ?>
                    <li><?= $i['quantidade'] ?>x <?= e($i['titulo']) ?> <span class="cinza">(<?= preco($i['preco_unitario']) ?>)</span></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</section>
