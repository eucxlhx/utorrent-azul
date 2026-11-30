<div class="table-wrapper">
    <table>
        <thead><tr><th>Jogo</th><th>Qtd.</th><th>Preço unit.</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($itens as $i): ?>
            <tr>
                <td>
                    <div class="d-flex align-center gap-12">
                        <div class="game-img-thumb">
                            <?php if ($img = imagemGame($i['imagem'])): ?><img src="<?= $img ?>" alt=""><?php else: ?>🎮<?php endif; ?>
                        </div>
                        <?= e($i['titulo']) ?>
                    </div>
                </td>
                <td><?= $i['quantidade'] ?></td>
                <td><?= preco($i['preco_unitario']) ?></td>
                <td class="text-right"><?= preco($i['subtotal']) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr class="linha-total"><td colspan="3" class="text-right">TOTAL</td><td class="text-right"><?= preco($pedido['total']) ?></td></tr>
        </tbody>
    </table>
</div>
