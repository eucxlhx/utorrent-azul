<?php
$equipe = Auth::equipe();
$menu = $menu ?? '';
function ativo(string $item, string $menu): string {
    return $item === $menu ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Admin') ?> — uTorrent Azul</title>
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔵</text></svg>">
</head>
<body>
<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">🔵</div>
            <div>
                <h1>uTorrent <span>Azul</span></h1>
                <small>Painel Admin</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Principal</div>
            <a href="<?= url('admin') ?>" class="nav-link <?= ativo('dashboard', $menu) ?>">
                <span class="icon">📊</span> Dashboard
            </a>
            <a href="<?= url('admin/relatorio') ?>" class="nav-link <?= ativo('relatorio', $menu) ?>">
                <span class="icon">📈</span> Relatório de Vendas
            </a>

            <div class="nav-section-label">Loja</div>
            <a href="<?= url('admin/pedidos') ?>" class="nav-link <?= ativo('pedidos', $menu) ?>">
                <span class="icon">🧾</span> Pedidos
            </a>
            <a href="<?= url('admin/games') ?>" class="nav-link <?= ativo('games', $menu) ?>">
                <span class="icon">🕹️</span> Jogos
            </a>
            <a href="<?= url('admin/categorias') ?>" class="nav-link <?= ativo('categorias', $menu) ?>">
                <span class="icon">🏷️</span> Categorias
            </a>
            <a href="<?= url('admin/clientes') ?>" class="nav-link <?= ativo('clientes', $menu) ?>">
                <span class="icon">🧑</span> Clientes
            </a>

            <?php if (Auth::ehAdmin()): ?>
            <div class="nav-section-label">Equipe</div>
            <a href="<?= url('admin/usuarios') ?>" class="nav-link <?= ativo('usuarios', $menu) ?>">
                <span class="icon">👥</span> Usuários
            </a>
            <?php endif; ?>

            <div class="nav-section-label">Site</div>
            <a href="<?= url() ?>" class="nav-link" target="_blank">
                <span class="icon">🏪</span> Ver Vitrine
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar"><?= mb_strtoupper(mb_substr($equipe['nome'], 0, 1)) ?></div>
                <div class="sidebar-user-info">
                    <div class="user-name"><?= e($equipe['nome']) ?></div>
                    <div class="user-role"><?= $equipe['tipo'] === 'admin' ? '👑 Admin' : '🧾 Gerente' ?></div>
                </div>
            </div>
            <a href="<?= url('admin/sair') ?>" class="btn btn-secondary w-100">🚪 Sair</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <div class="topbar">
            <h2><?= e($titulo ?? 'Painel') ?></h2>
            <div class="topbar-actions">
                <span class="text-muted fs-12">
                    Olá, <strong style="color:var(--text)"><?= e($equipe['nome']) ?></strong>
                </span>
            </div>
        </div>
        <div class="page-body">
            <?php mostrarFlash(); ?>
            <?= $conteudo ?>
        </div>
    </main>
</div>

<!-- Modal de Confirmação de Exclusão (agora envia um POST com o token CSRF) -->
<div class="modal-overlay" id="modal-excluir">
    <div class="modal">
        <div class="modal-icon">⚠️</div>
        <h3>Confirmar Exclusão</h3>
        <p>Tem certeza que deseja excluir <strong id="modal-titulo"></strong>? Esta ação não pode ser desfeita.</p>
        <form method="POST" id="modal-form" class="modal-actions">
            <?= Csrf::campo() ?>
            <button type="button" class="btn btn-secondary" onclick="fecharModal('modal-excluir')">Cancelar</button>
            <button type="submit" class="btn btn-danger">🗑️ Excluir</button>
        </form>
    </div>
</div>

<script src="<?= asset('js/validacao.js') ?>"></script>
<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
