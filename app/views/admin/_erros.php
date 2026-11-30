<?php if (!empty($erros)): ?>
    <div class="alert alert-danger" style="display:block">
        ❌ <strong>Corrija os campos abaixo:</strong>
        <ul class="lista-erros">
            <?php foreach ($erros as $er): ?>
                <li><?= e($er) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
