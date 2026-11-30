<div class="login-card">
    <div class="card-header">
        <h1>ENTRAR NA CONTA</h1>
        <p>Acesse sua conta para comprar e ver seus pedidos</p>
    </div>

    <div class="card-body">
        <?php mostrarFlash(); ?>
        <?php if ($erro): ?>
            <div class="error-box">⚠️ <?= e($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= url('login') ?>" data-validar novalidate>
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
            Ainda não tem conta? <a href="<?= url('cadastro') ?>"><strong>Criar conta grátis</strong></a><br>
            Cliente de teste: <strong>pedro@gmail.com</strong> / <strong>123456</strong>
        </div>
    </div>

    <div class="card-footer">
        <a href="<?= url() ?>">← Voltar para a loja</a>
    </div>
</div>
