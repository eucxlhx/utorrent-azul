<div class="login-card">
    <div class="card-header">
        <h1>CRIAR CONTA</h1>
        <p>Cadastre-se para comprar na loja</p>
    </div>

    <div class="card-body">
        <?php if ($erros): ?>
            <div class="error-box">
                <div>
                    <?php foreach ($erros as $er): ?>⚠️ <?= e($er) ?><br><?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('cadastro') ?>" data-validar novalidate>
            <?= Csrf::campo() ?>
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" value="<?= e($dados['nome'] ?? '') ?>"
                       placeholder="Seu nome" data-obrigatorio data-min="3">
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= e($dados['email'] ?? '') ?>"
                       placeholder="seu@email.com" data-obrigatorio data-tipo="email">
            </div>

            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" value="<?= e($dados['telefone'] ?? '') ?>"
                       placeholder="(31) 99999-9999" data-obrigatorio data-tipo="telefone" data-mascara="telefone">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="mínimo 6 caracteres"
                       data-obrigatorio data-min="6">
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar senha</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="repita a senha"
                       data-obrigatorio data-igual="senha">
            </div>

            <button type="submit" class="btn-signin">CRIAR CONTA</button>
        </form>
    </div>

    <div class="card-footer">
        Já tem conta? <a href="<?= url('login') ?>">Entrar</a> &nbsp;|&nbsp; <a href="<?= url() ?>">Voltar para a loja</a>
    </div>
</div>
