<?php
$editando = !empty($usuario['id']);
require __DIR__ . '/../_erros.php';
?>
<div class="card" style="max-width:760px">
    <div class="card-header">
        <div class="card-title">👤 Dados do Usuário</div>
        <a href="<?= url('admin/usuarios') ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" data-validar novalidate
              action="<?= $editando ? url('admin/usuarios/atualizar/' . $usuario['id']) : url('admin/usuarios/salvar') ?>">
            <?= Csrf::campo() ?>
            <div class="form-grid">
                <div class="form-group form-col-full">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="nome" class="form-control" value="<?= e($usuario['nome']) ?>" data-obrigatorio data-min="3">
                </div>
                <div class="form-group">
                    <label class="form-label">E-mail *</label>
                    <input type="email" name="email" class="form-control" value="<?= e($usuario['email']) ?>" data-obrigatorio data-tipo="email">
                </div>
                <div class="form-group">
                    <label class="form-label">Perfil</label>
                    <select name="tipo" class="form-control">
                        <option value="gerente" <?= ($usuario['tipo'] ?? '') === 'gerente' ? 'selected' : '' ?>>Gerente</option>
                        <option value="admin" <?= ($usuario['tipo'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrador</option>
                    </select>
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
                <a href="<?= url('admin/usuarios') ?>" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>
        </form>
    </div>
</div>
