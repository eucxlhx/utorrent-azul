<?php
$categoriaId = $categoriaId ?? 0;
$busca = $busca ?? '';
$cliente = Auth::cliente();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Loja') ?> — uTorrent Azul</title>
    <link rel="stylesheet" href="<?= asset('css/loja.css') ?>">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔵</text></svg>">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-inner">
        <a href="<?= url() ?>" class="brand">
            <div class="brand-icon">🔵</div>
            <div class="brand-name">uTorrent <span>Azul</span></div>
        </a>

        <div class="nav-links">
            <a href="<?= url() ?>" class="nav-link <?= !$categoriaId ? 'active' : '' ?>">LOJA</a>
            <?php foreach (array_slice($menuCategorias, 0, 5) as $cat): ?>
                <a href="<?= url('', ['categoria' => $cat['id']]) ?>" class="nav-link <?= $categoriaId == $cat['id'] ? 'active' : '' ?>">
                    <?= mb_strtoupper(e($cat['nome'])) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="nav-right">
            <form class="search-wrap" method="GET" action="<?= BASE_URL ?>/index.php">
                <?php if ($categoriaId): ?>
                    <input type="hidden" name="categoria" value="<?= (int) $categoriaId ?>">
                <?php endif; ?>
                <input type="text" name="buscar" placeholder="Buscar jogos..." value="<?= e($busca) ?>">
                <button type="submit">🔍</button>
            </form>

            <a href="<?= url('carrinho') ?>" class="nav-cart" title="Carrinho">
                🛒 <span class="cart-count"><?= qtdCarrinho() ?></span>
            </a>

            <?php if ($cliente): ?>
                <a href="<?= url('meus-pedidos') ?>" class="nav-user">Olá, <?= e(explode(' ', $cliente['nome'])[0]) ?></a>
                <a href="<?= url('sair') ?>" class="nav-link">Sair</a>
            <?php else: ?>
                <a href="<?= url('login') ?>" class="btn-login">Entrar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- SUB NAV CATEGORIAS -->
<div class="sub-nav">
    <div class="sub-nav-inner">
        <a href="<?= url() ?>" class="cat-link <?= !$categoriaId && !$busca ? 'active' : '' ?>">Todos os jogos</a>
        <?php foreach ($menuCategorias as $cat): ?>
            <a href="<?= url('', ['categoria' => $cat['id']]) ?>" class="cat-link <?= $categoriaId == $cat['id'] ? 'active' : '' ?>">
                <?= e($cat['nome']) ?>
            </a>
        <?php endforeach; ?>
        <?php if ($busca || $categoriaId): ?>
            <a href="<?= url() ?>" class="cat-link" style="color:#ff6b6b">✕ Limpar filtro</a>
        <?php endif; ?>
    </div>
</div>

<div class="flash-area">
    <?php mostrarFlash(); ?>
</div>

<?= $conteudo ?>

<footer>
    <p>© <?= date('Y') ?> <strong style="color:#c6d4df">uTorrent Azul</strong> — Sistema de Gestão para Loja de Jogos
       &nbsp;|&nbsp; <a href="<?= url('admin/login') ?>">Área Administrativa</a>
    </p>
</footer>

<script src="<?= asset('js/validacao.js') ?>"></script>
<script src="<?= asset('js/loja.js') ?>"></script>
</body>
</html>
