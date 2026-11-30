<?php
$editando = !empty($cliente['id']);
require __DIR__ . '/../_erros.php';
?>
<div class="card" style="max-width:760px">
    <div class="card-header">
        <div class="card-title">🧑 Dados do Cliente</div>
        <a href="<?= url('admin/clientes') ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" data-validar novalidate
              action="<?= $editando ? url('admin/clientes/atualizar/' . $cliente['id']) : url('admin/clientes/salvar') ?>">
            <?= Csrf::campo() ?>
            <div class="form-grid">
                <div class="form-group form-col-full">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="nome" class="form-control" value="<?= e($cliente['nome']) ?>" data-obrigatorio data-min="3">
                </div>
                <div class="form-group">
                    <label class="form-label">E-mail *</label>
                    <input type="email" name="email" class="form-control" value="<?= e($cliente['email']) ?>" data-obrigatorio data-tipo="email">
                </div>
                <div class="form-group">
                    <label class="form-label">Telefone *</label>
                    <input type="text" name="telefone" class="form-control" value="<?= e($cliente['telefone']) ?>"
                           placeholder="(31) 99999-9999" data-obrigatorio data-tipo="telefone" data-mascara="telefone">
                </div>
                <div class="form-group form-col-full">
                    <label class="form-label">Senha <?= $editando ? '' : '*' ?></label>
                    <input type="password" name="senha" class="form-control" placeholder="mínimo 6 caracteres"
                           <?= $editando ? '' : 'data-obrigatorio' ?> data-min="6">
                    <?php if ($editando): ?>
                        <div class="form-hint">Deixe em branco para manter a senha atual.</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-actions mt-16">
                <button type="submit" class="btn btn-primary btn-lg">✅ Salvar</button>
                <a href="<?= url('admin/clientes') ?>" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>
        </form>
    </div>
</div>
