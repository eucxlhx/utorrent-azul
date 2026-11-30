<?php $destaque = $destaques[0] ?? null; ?>

<!-- DESTAQUE -->
<?php if ($destaque): ?>
<section class="featured-section">
    <div class="section-label">🔥 Destaque da Semana</div>

    <div class="featured-card" id="featured-card">
        <div class="featured-bg" id="featured-bg"
             style="background-image: url('<?= imagemGame($destaque['imagem']) ?>')"></div>
        <div class="featured-overlay"></div>

        <div class="featured-info">
            <div class="featured-tag" id="featured-tag"><?= e($destaque['categoria']) ?></div>
            <a href="<?= url('jogo/' . $destaque['id']) ?>" class="featured-title" id="featured-title"><?= e($destaque['titulo']) ?></a>
            <div class="featured-desc" id="featured-desc"><?= e($destaque['descricao']) ?></div>
            <div class="featured-price-row">
                <div class="featured-price">
                    <span class="price-label">COMPRAR</span>
                    <span class="price-value" id="featured-price"><?= preco($destaque['preco']) ?></span>
                </div>
                <form method="POST" action="<?= url('carrinho/adicionar') ?>">
                    <?= Csrf::campo() ?>
                    <input type="hidden" name="game_id" id="featured-id" value="<?= $destaque['id'] ?>">
                    <button class="btn-featured">Adicionar ao carrinho →</button>
                </form>
            </div>
        </div>

        <!-- MINI LISTA LATERAL -->
        <div class="featured-thumbs">
            <?php foreach ($destaques as $g): ?>
            <div class="thumb-item <?= $g['id'] == $destaque['id'] ? 'active' : '' ?>"
                 data-id="<?= $g['id'] ?>"
                 data-titulo="<?= e($g['titulo']) ?>"
                 data-desc="<?= e($g['descricao']) ?>"
                 data-categoria="<?= e($g['categoria']) ?>"
                 data-img="<?= imagemGame($g['imagem']) ?>"
                 data-preco="<?= preco($g['preco']) ?>"
                 data-link="<?= url('jogo/' . $g['id']) ?>">
                <img src="<?= imagemGame($g['imagem']) ?>" class="thumb-img" alt="">
                <div class="thumb-title"><?= e($g['titulo']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- GRID DE JOGOS -->
<section class="games-section">
    <div class="section-label">
        <?= ($busca || $categoriaId) ? '🔎 Resultados' : '🕹️ Catálogo Completo' ?>
        &nbsp;<span style="color:var(--steam-blue-l);font-weight:700;text-transform:none;letter-spacing:0"><?= $total ?> jogos</span>
    </div>

    <div class="games-grid">
        <?php if ($games): ?>
            <?php foreach ($games as $g): $est = (int) $g['estoque']; ?>
            <a href="<?= url('jogo/' . $g['id']) ?>" class="game-card">
                <?php if ($img = imagemGame($g['imagem'])): ?>
                    <img src="<?= $img ?>" class="game-card-img" alt="<?= e($g['titulo']) ?>">
                <?php else: ?>
                    <div class="game-card-img-placeholder"><?= emojiCategoria($g['categoria']) ?></div>
                <?php endif; ?>

                <div class="game-card-body">
                    <div class="game-card-title"><?= e($g['titulo']) ?></div>
                    <div class="game-card-tags">
                        <span class="game-tag"><?= e($g['categoria']) ?></span>
                        <span class="game-tag tag-plataforma"><?= e($g['plataforma']) ?></span>
                    </div>
                    <div class="game-card-price-row">
                        <div class="game-price-box">
                            <span class="price"><?= preco($g['preco']) ?></span>
                        </div>
                        <span class="game-stock-info <?= classeEstoque($est) ?>"><?= textoEstoque($est) ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty">
                <div class="empty-icon">🔍</div>
                <h3>Nenhum jogo encontrado</h3>
                <p>Tente outro termo ou remova os filtros.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- PAGINACAO -->
    <?php if ($totalPaginas > 1):
        $filtros = array_filter(['buscar' => $busca, 'categoria' => $categoriaId]); ?>
        <div class="paginacao">
            <?php if ($pagina > 1): ?>
                <a href="<?= url('', $filtros + ['pagina' => $pagina - 1]) ?>">← Anterior</a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
                <a href="<?= url('', $filtros + ['pagina' => $p]) ?>" class="<?= $p === $pagina ? 'atual' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>

            <?php if ($pagina < $totalPaginas): ?>
                <a href="<?= url('', $filtros + ['pagina' => $pagina + 1]) ?>">Próxima →</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
