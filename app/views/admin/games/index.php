<div class="card">
    <div class="card-header">
        <div class="card-title">🕹️ Catálogo de Jogos</div>
        <div class="d-flex gap-8" style="flex-wrap:wrap">
            <form method="GET" action="<?= BASE_URL ?>/index.php" class="search-form">
                <input type="hidden" name="url" value="admin/games">
                <input type="text" name="buscar" value="<?= e($busca) ?>" placeholder="Buscar título..." class="search-input">
                <select name="categoria" class="search-input" style="width:150px">
                    <option value="0">Todas as categorias</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-secondary btn-sm">Filtrar</button>
            </form>
            <a href="<?= url('admin/games/novo') ?>" class="btn btn-primary btn-sm">➕ Novo Jogo</a>
        </div>
    </div>

    <?php if ($games): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>Jogo</th>
                    <th>Categoria</th>
                    <th>Plataforma</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th style="width:120px">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($games as $g): $est = (int) $g['estoque']; ?>
                <tr>
                    <td class="text-muted fs-12"><?= $g['id'] ?></td>
                    <td>
                        <div class="d-flex align-center gap-12">
                            <div class="game-img-thumb">
                                <?php if ($img = imagemGame($g['imagem'])): ?>
                                    <img src="<?= $img ?>" alt="">
                                <?php else: ?>
                                    <?= emojiCategoria($g['categoria']) ?>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="fw-bold"><?= e($g['titulo']) ?></div>
                                <div class="text-muted fs-12"><?= e(mb_strimwidth($g['descricao'] ?? '', 0, 55, '...')) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-purple"><?= e($g['categoria']) ?></span></td>
                    <td><span class="badge badge-blue"><?= e($g['plataforma']) ?></span></td>
                    <td class="fw-bold"><?= preco($g['preco']) ?></td>
                    <td><span class="<?= classeEstoque($est) ?>"><?= $est ?></span></td>
                    <td>
                        <div class="td-actions">
                            <a href="<?= url('admin/games/editar/' . $g['id']) ?>" class="btn btn-warning btn-sm" title="Editar">✏️</a>
                            <button class="btn btn-danger btn-sm" title="Excluir"
                                    data-excluir="<?= url('admin/games/excluir/' . $g['id']) ?>"
                                    data-nome="<?= e($g['titulo']) ?>">🗑️</button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🕹️</div>
            <p>Nenhum jogo encontrado.</p>
        </div>
    <?php endif; ?>
</div>
