<?php
$editando = !empty($categoria['id']);
require __DIR__ . '/../_erros.php';
?>
<div class="card" style="max-width:640px">
    <div class="card-header">
        <div class="card-title">🏷️ Dados da Categoria</div>
        <a href="<?= url('admin/categorias') ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" data-validar novalidate
              action="<?= $editando ? url('admin/categorias/atualizar/' . $categoria['id']) : url('admin/categorias/salvar') ?>">
            <?= Csrf::campo() ?>
            <div class="form-group mb-16">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" maxlength="50" placeholder="Ex: Estratégia"
                       value="<?= e($categoria['nome']) ?>" data-obrigatorio data-min="2">
            </div>
            <div class="form-group mb-16">
                <label class="form-label">Descrição</label>
                <input type="text" name="descricao" class="form-control" maxlength="255"
                       value="<?= e($categoria['descricao']) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-lg">✅ Salvar</button>
                <a href="<?= url('admin/categorias') ?>" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>
        </form>
    </div>
</div>
