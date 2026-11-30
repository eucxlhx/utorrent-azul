<div class="card">
    <div class="card-header">
        <div class="card-title">👥 Equipe do Sistema</div>
        <div class="d-flex gap-8">
            <span class="badge badge-purple"><?= count($usuarios) ?> usuário(s)</span>
            <a href="<?= url('admin/usuarios/novo') ?>" class="btn btn-primary btn-sm">➕ Novo Usuário</a>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr><th style="width:50px">#</th><th>Usuário</th><th>E-mail</th><th>Perfil</th><th>Cadastrado em</th><th style="width:120px">Ações</th></tr>
            </thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td class="text-muted fs-12"><?= $u['id'] ?></td>
                    <td>
                        <div class="d-flex align-center gap-12">
                            <div class="avatar"><?= mb_strtoupper(mb_substr($u['nome'], 0, 1)) ?></div>
                            <div class="fw-bold"><?= e($u['nome']) ?></div>
                        </div>
                    </td>
                    <td class="text-muted"><?= e($u['email']) ?></td>
                    <td>
                        <?php if ($u['tipo'] === 'admin'): ?>
                            <span class="badge badge-purple">👑 Admin</span>
                        <?php else: ?>
                            <span class="badge badge-cyan">🧾 Gerente</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted fs-12"><?= dataBr($u['created_at']) ?></td>
                    <td>
                        <div class="td-actions">
                            <a href="<?= url('admin/usuarios/editar/' . $u['id']) ?>" class="btn btn-warning btn-sm">✏️</a>
                            <?php if ($u['id'] != Auth::equipe()['id']): ?>
                                <button class="btn btn-danger btn-sm"
                                        data-excluir="<?= url('admin/usuarios/excluir/' . $u['id']) ?>"
                                        data-nome="<?= e($u['nome']) ?>">🗑️</button>
                            <?php else: ?>
                                <span class="text-muted fs-12" title="Você não pode excluir sua própria conta">🔒</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-info mt-16">
    ℹ️ <span><strong>Admin</strong> acessa tudo. <strong>Gerente</strong> cuida de jogos, categorias, clientes, pedidos e relatório, mas não mexe na equipe.</span>
</div>
