<?php $est = (int) $game['estoque']; ?>

<section class="games-section">
    <div class="trilha">
        <a href="<?= url() ?>">Loja</a> ›
        <a href="<?= url('', ['categoria' => $game['categoria_id']]) ?>"><?= e($game['categoria']) ?></a> ›
        <?= e($game['titulo']) ?>
    </div>

    <div class="detalhe">
        <div class="detalhe-img">
            <?php if ($img = imagemGame($game['imagem'])): ?>
                <img src="<?= $img ?>" alt="<?= e($game['titulo']) ?>">
            <?php else: ?>
                <div class="game-card-img-placeholder"><?= emojiCategoria($game['categoria']) ?></div>
            <?php endif; ?>
        </div>

        <div class="detalhe-info">
            <h1><?= e($game['titulo']) ?></h1>

            <div class="game-card-tags">
                <span class="game-tag"><?= e($game['categoria']) ?></span>
                <span class="game-tag tag-plataforma"><?= e($game['plataforma']) ?></span>
            </div>

            <p class="detalhe-desc"><?= nl2br(e($game['descricao'] ?: 'Sem descrição.')) ?></p>

            <p class="game-stock-info <?= classeEstoque($est) ?>" style="font-size:13px"><?= textoEstoque($est) ?></p>

            <div class="detalhe-compra">
                <div class="featured-price">
                    <span class="price-label">PREÇO</span>
                    <span class="price-value"><?= preco($game['preco']) ?></span>
                </div>

                <?php if ($est > 0): ?>
                    <form method="POST" action="<?= url('carrinho/adicionar') ?>" class="form-add">
                        <?= Csrf::campo() ?>
                        <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                        <input type="number" name="quantidade" value="1" min="1" max="<?= $est ?>" class="campo-qtd" title="Quantidade">
                        <button class="btn-featured">Adicionar ao carrinho →</button>
                    </form>
                <?php else: ?>
                    <button class="btn-featured" disabled>Esgotado</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
