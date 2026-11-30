<section class="games-section">
    <div class="section-label">🛒 Meu Carrinho</div>

    <?php if (!$itens): ?>
        <div class="empty">
            <div class="empty-icon">🛒</div>
            <h3>Seu carrinho está vazio</h3>
            <p><a href="<?= url() ?>" style="color:var(--steam-blue-l)">Ver jogos da loja</a></p>
        </div>
    <?php else: ?>

    <div class="carrinho">
        <form method="POST" action="<?= url('carrinho/atualizar') ?>" class="caixa">
            <?= Csrf::campo() ?>
            <table class="tabela">
                <thead>
                    <tr><th>Jogo</th><th>Preço</th><th>Qtd.</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($itens as $item): ?>
                    <tr>
                        <td>
                            <div class="item-jogo">
                                <?php if ($img = imagemGame($item['imagem'])): ?>
                                    <img src="<?= $img ?>" alt="">
                                <?php else: ?>
                                    <span class="item-emoji"><?= emojiCategoria($item['categoria']) ?></span>
                                <?php endif; ?>
                                <a href="<?= url('jogo/' . $item['id']) ?>"><?= e($item['titulo']) ?></a>
                            </div>
                        </td>
                        <td><?= preco($item['preco']) ?></td>
                        <td><input type="number" name="qtd[<?= $item['id'] ?>]" value="<?= $item['qtd'] ?>" min="0" max="<?= $item['estoque'] ?>" class="campo-qtd"></td>
                        <td><?= preco($item['subtotal']) ?></td>
                        <td>
                            <button type="submit" formaction="<?= url('carrinho/remover/' . $item['id']) ?>" class="link-remover" title="Remover">✕</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn-cinza">Atualizar quantidades</button>
        </form>

        <div class="caixa resumo">
            <div class="resumo-total">
                <span>Total</span>
                <strong><?= preco($total) ?></strong>
            </div>

            <?php if (Auth::cliente()): ?>
                <form method="POST" action="<?= url('carrinho/finalizar') ?>">
                    <?= Csrf::campo() ?>
                    <label class="rotulo">Forma de pagamento</label>
                    <label class="opcao"><input type="radio" name="forma_pagamento" value="pix" checked> Pix</label>
                    <label class="opcao"><input type="radio" name="forma_pagamento" value="cartao"> Cartão de crédito</label>
                    <label class="opcao"><input type="radio" name="forma_pagamento" value="boleto"> Boleto</label>
                    <button class="btn-featured w-100">Finalizar pedido</button>
                </form>
            <?php else: ?>
                <p class="aviso">Para finalizar a compra você precisa entrar na sua conta.</p>
                <a href="<?= url('login') ?>" class="btn-featured w-100 centro">Entrar</a>
                <p class="aviso">Não tem conta? <a href="<?= url('cadastro') ?>">Cadastre-se</a></p>
            <?php endif; ?>
        </div>
    </div>

    <?php endif; ?>
</section>
