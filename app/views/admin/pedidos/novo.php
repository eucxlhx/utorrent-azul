<?php if ($erro): ?>
    <div class="alert alert-danger">❌ <?= e($erro) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="card-title">🧾 Lançar pedido (venda no balcão / telefone)</div>
        <a href="<?= url('admin/pedidos') ?>" class="btn btn-secondary btn-sm">← Voltar</a>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= url('admin/pedidos/salvar') ?>" id="form-pedido">
            <?= Csrf::campo() ?>
            <div class="form-grid">
                <div class="form-group form-col-full">
                    <label class="form-label">Cliente *</label>
                    <select name="cliente_id" class="form-control" required>
                        <option value="">Selecione o cliente...</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= ($_POST['cliente_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                                <?= e($c['nome']) ?> — <?= e($c['email']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status inicial</label>
                    <select name="status" class="form-control">
                        <option value="pendente">Pendente</option>
                        <option value="pago">Pago</option>
                        <option value="enviado">Enviado</option>
                        <option value="entregue">Entregue</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Forma de pagamento</label>
                    <select name="forma_pagamento" class="form-control">
                        <?php foreach (Pedido::PAGAMENTOS as $f): ?>
                            <option value="<?= $f ?>"><?= nomePagamento($f) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label class="form-label mt-16" style="display:block">Jogos</label>
            <div class="table-wrapper mt-8">
                <table id="tabela-itens">
                    <thead><tr><th>Jogo</th><th style="width:110px">Qtd.</th><th style="width:140px">Subtotal</th><th style="width:50px"></th></tr></thead>
                    <tbody>
                        <tr class="linha-item">
                            <td>
                                <select name="game_id[]" class="form-control sel-game">
                                    <option value="" data-preco="0" data-estoque="0">Selecione...</option>
                                    <?php foreach ($games as $g): ?>
                                        <option value="<?= $g['id'] ?>" data-preco="<?= $g['preco'] ?>" data-estoque="<?= $g['estoque'] ?>"
                                                <?= $g['estoque'] <= 0 ? 'disabled' : '' ?>>
                                            <?= e($g['titulo']) ?> (<?= e($g['plataforma']) ?>) — <?= preco($g['preco']) ?> · estoque <?= $g['estoque'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="quantidade[]" value="1" min="1" class="form-control qtd-item"></td>
                            <td class="subtotal-item fw-bold">R$ 0,00</td>
                            <td><button type="button" class="btn btn-danger btn-sm btn-remover-item" title="Remover">✕</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-secondary btn-sm mt-8" id="btn-add-item">➕ Adicionar outro jogo</button>

            <div class="total-pedido">Total: <strong id="total-pedido">R$ 0,00</strong></div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-lg">✅ Salvar Pedido</button>
                <a href="<?= url('admin/pedidos') ?>" class="btn btn-secondary btn-lg">Cancelar</a>
            </div>
        </form>
    </div>
</div>
