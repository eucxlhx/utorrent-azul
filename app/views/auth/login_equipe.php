<div class="login-card">
    <div class="card-header">
        <h1>PAINEL ADMINISTRATIVO</h1>
        <p>Acesso restrito à equipe da loja</p>
    </div>

    <div class="card-body">
        <?php mostrarFlash(); ?>
        <?php if ($erro): ?>
            <div class="error-box">⚠️ <?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('admin/login') ?>" data-validar novalidate>
            <?= Csrf::campo() ?>
            <div class="form-group">
                <label for="email">Endereço de e-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com"
                       value="<?= e($email) ?>" data-obrigatorio data-tipo="email" autocomplete="email">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••"
                       data-obrigatorio autocomplete="current-password">
            </div>

            <button type="submit" class="btn-signin">ENTRAR</button>
        </form>

        <hr class="divider">

        <div class="test-hint">
            🧪 <strong>Contas de teste:</strong><br>
            Admin: <strong>admin@gamestock.com</strong> / <strong>admin123</strong><br>
            Gerente: <strong>gerente@gamestock.com</strong> / <strong>gerente123</strong>
        </div>
    </div>

    <div class="card-footer">
        <a href="<?= url() ?>">← Voltar para a loja</a>
    </div>
</div>
