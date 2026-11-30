<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo ?? 'Entrar') ?> — uTorrent Azul</title>
    <link rel="stylesheet" href="<?= asset('css/login.css') ?>">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🔵</text></svg>">
</head>
<body>

<nav class="navbar">
    <a href="<?= url() ?>" class="brand">
        <div class="brand-icon">🔵</div>
        <div class="brand-name">uTorrent <span>Azul</span></div>
    </a>
</nav>

<div class="login-bg">
    <?= $conteudo ?>
</div>

<footer>© <?= date('Y') ?> uTorrent Azul — Sistema de Gestão para Loja de Jogos</footer>

<script src="<?= asset('js/validacao.js') ?>"></script>
<script src="<?= asset('js/loja.js') ?>"></script>
</body>
</html>
