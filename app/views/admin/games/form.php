<?php
$editando = !empty($game['id']);
$acao = $editando ? url('admin/games/atualizar/' . $game['id']) : url('admin/games/salvar');
require __DIR__ . '/../_erros.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">🕹️ Dados do Jogo</div>
        <a href="<?= url('admin/games') ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= $acao ?>" enctype="multipart/form-data" data-validar novalidate>
            <?= Csrf::campo() ?>
            <div class="form-grid">
                <div class="form-group form-col-full">
                    <label class="form-label">Título *</label>
                    <input type="text" name="titulo" class="form-control" maxlength="100"
                           placeholder="Ex: The Legend of Zelda: Breath of the Wild"
                           value="<?= e($game['titulo']) ?>" data-obrigatorio data-min="2">
                </div>

                <div class="form-group form-col-full">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control" placeholder="Descreva o jogo..."><?= e($game['descricao']) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Categoria *</label>
                    <select name="categoria_id" class="form-control" data-obrigatorio>
                        <option value="">Selecione...</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $game['categoria_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-hint">Não achou? <a href="<?= url('admin/categorias/novo') ?>">Cadastre uma categoria</a></div>
                </div>

                <div class="form-group">
                    <label class="form-label">Plataforma</label>
                    <select name="plataforma" class="form-control">
                        <?php foreach (Game::PLATAFORMAS as $pl): ?>
                            <option <?= $game['plataforma'] === $pl ? 'selected' : '' ?>><?= $pl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Preço (R$) *</label>
                    <input type="number" name="preco" class="form-control" step="0.01" min="0.01"
                           placeholder="Ex: 299.99" value="<?= e($game['preco']) ?>" data-obrigatorio data-tipo="positivo">
                </div>

                <div class="form-group">
                    <label class="form-label">Estoque *</label>
                    <input type="number" name="estoque" class="form-control" min="0"
                           value="<?= e($game['estoque']) ?>" data-obrigatorio data-tipo="inteiro">
                </div>

                <div class="form-group form-col-full">
                    <label class="form-label">Imagem do Jogo</label>
                    <div class="d-flex align-center gap-12">
                        <div class="img-preview-box" id="preview-box">
                            <?php if ($img = imagemGame($game['imagem'] ?? '')): ?>
                                <img src="<?= $img ?>" alt="">
                            <?php else: ?>
                                <span>🖼️</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <input type="file" name="imagem" class="form-control" accept=".jpg,.jpeg,.png,.webp"
                                   data-preview="preview-box" data-tipo="imagem" style="width:auto">
                            <div class="form-hint mt-4">
                                JPG, PNG ou WEBP. Máx 2MB.
                                <?= $editando ? 'Deixe vazio para manter a imagem atual.' : '' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions mt-16">
                <button type="submit" class="btn btn-primary btn-lg">✅ <?= $editando ? 'Salvar Alterações' : 'Cadastrar Jogo' ?></button>
                <a href="<?= url('admin/games') ?>" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>
        </form>
    </div>
</div>
