<?php

class Pedido extends Model
{
    public const STATUS     = ['pendente', 'pago', 'enviado', 'entregue', 'cancelado'];
    public const PAGAMENTOS = ['pix', 'cartao', 'boleto'];

    public ?int   $id              = null;
    public int    $cliente_id      = 0;
    public string $status          = 'pendente';
    public string $forma_pagamento = 'pix';
    // itens: [ game_id => quantidade, ... ]
    public array  $itens           = [];

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id              = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->cliente_id      = (int) ($atrib['cliente_id'] ?? 0);
            $this->status          = in_array($atrib['status'] ?? '', self::STATUS) ? $atrib['status'] : 'pendente';
            $this->forma_pagamento = in_array($atrib['forma_pagamento'] ?? '', self::PAGAMENTOS) ? $atrib['forma_pagamento'] : 'pix';
            $this->itens           = $atrib['itens'] ?? [];
        }
    }

    public function listarPedidos(string $status = ''): array
    {
        $sql = "SELECT p.*, c.nome AS cliente,
                       (SELECT SUM(quantidade) FROM itens_pedido WHERE pedido_id = p.id) AS qtd_itens
                FROM pedidos p
                INNER JOIN clientes c ON c.id = p.cliente_id";
        $params = [];
        if ($status !== '') {
            $sql .= " WHERE p.status = :status";
            $params[':status'] = $status;
        }
        $sth = $this->pdo->prepare($sql . " ORDER BY p.created_at DESC");
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function listarPorCliente(int $clienteId): array
    {
        $sth = $this->pdo->prepare("SELECT * FROM pedidos WHERE cliente_id = :id ORDER BY created_at DESC");
        $sth->execute([':id' => $clienteId]);
        return $sth->fetchAll();
    }

    public function buscarPedidoPorId(int $id): array|false
    {
        $sth = $this->pdo->prepare(
            "SELECT p.*, c.nome AS cliente, c.email AS cliente_email, c.telefone AS cliente_telefone
             FROM pedidos p
             INNER JOIN clientes c ON c.id = p.cliente_id
             WHERE p.id = :id"
        );
        $sth->execute([':id' => $id]);
        return $sth->fetch();
    }

    public function buscarItens(int $pedidoId): array
    {
        $sth = $this->pdo->prepare(
            "SELECT i.*, g.titulo, g.imagem, (i.quantidade * i.preco_unitario) AS subtotal
             FROM itens_pedido i
             INNER JOIN games g ON g.id = i.game_id
             WHERE i.pedido_id = :id"
        );
        $sth->execute([':id' => $pedidoId]);
        return $sth->fetchAll();
    }

    /**
     * Cria o pedido com os itens e baixa o estoque.
     * Tudo dentro de uma transacao: se algum jogo nao tiver estoque, nada e gravado.
     */
    public function cadastrarPedido(): int
    {
        $this->itens = array_filter($this->itens, fn($qtd) => (int) $qtd > 0);
        if (!$this->itens) {
            throw new Exception('Adicione pelo menos um jogo ao pedido.');
        }

        $gameModel = new Game();

        try {
            $this->pdo->beginTransaction();

            $sth = $this->pdo->prepare(
                "INSERT INTO pedidos (cliente_id, status, forma_pagamento, total) VALUES (:cliente, :status, :pagamento, 0)"
            );
            $sth->execute([
                ':cliente'   => $this->cliente_id,
                ':status'    => $this->status,
                ':pagamento' => $this->forma_pagamento,
            ]);
            $pedidoId = (int) $this->pdo->lastInsertId();

            $buscaGame  = $this->pdo->prepare("SELECT titulo, preco, estoque FROM games WHERE id = :id FOR UPDATE");
            $insereItem = $this->pdo->prepare(
                "INSERT INTO itens_pedido (pedido_id, game_id, quantidade, preco_unitario)
                 VALUES (:pedido, :game, :qtd, :preco)"
            );
            $total = 0;

            foreach ($this->itens as $gameId => $qtd) {
                $qtd = (int) $qtd;
                $buscaGame->execute([':id' => $gameId]);
                $game = $buscaGame->fetch();

                if (!$game) {
                    throw new Exception('Um dos jogos do pedido não existe mais.');
                }
                if ($game['estoque'] < $qtd) {
                    throw new Exception("Estoque insuficiente para {$game['titulo']} (disponível: {$game['estoque']}).");
                }

                $insereItem->execute([
                    ':pedido' => $pedidoId,
                    ':game'   => $gameId,
                    ':qtd'    => $qtd,
                    ':preco'  => $game['preco'],
                ]);
                $gameModel->baixarEstoque((int) $gameId, $qtd);
                $total += $game['preco'] * $qtd;
            }

            $this->pdo->prepare("UPDATE pedidos SET total = :total WHERE id = :id")
                      ->execute([':total' => $total, ':id' => $pedidoId]);

            $this->pdo->commit();
            return $this->id = $pedidoId;

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Editar pedido = mudar status e forma de pagamento.
     * Cancelar devolve o estoque. Pedido cancelado nao volta atras.
     */
    public function editarPedido(): void
    {
        $atual = $this->buscarPedidoPorId($this->id);
        if (!$atual) {
            throw new Exception('Pedido não encontrado.');
        }
        if ($atual['status'] === 'cancelado' && $this->status !== 'cancelado') {
            throw new Exception('Esse pedido foi cancelado e não pode ser reaberto.');
        }

        $this->pdo->beginTransaction();

        if ($this->status === 'cancelado' && $atual['status'] !== 'cancelado') {
            $this->devolverEstoque($this->id);
        }

        $this->pdo->prepare("UPDATE pedidos SET status = :status, forma_pagamento = :pag WHERE id = :id")
                  ->execute([':status' => $this->status, ':pag' => $this->forma_pagamento, ':id' => $this->id]);

        $this->pdo->commit();
    }

    public function deletarPedido(): bool
    {
        $atual = $this->buscarPedidoPorId($this->id);
        if (!$atual) {
            return false;
        }

        $this->pdo->beginTransaction();
        // se ainda nao estava cancelado, os jogos voltam pro estoque
        if ($atual['status'] !== 'cancelado') {
            $this->devolverEstoque($this->id);
        }
        // os itens saem junto por causa do ON DELETE CASCADE
        $this->pdo->prepare("DELETE FROM pedidos WHERE id = :id")->execute([':id' => $this->id]);
        return $this->pdo->commit();
    }

    private function devolverEstoque(int $pedidoId): void
    {
        $gameModel = new Game();
        foreach ($this->buscarItens($pedidoId) as $item) {
            $gameModel->devolverEstoque((int) $item['game_id'], (int) $item['quantidade']);
        }
    }

    // ---------- numeros do dashboard ----------

    public function contarPedidos(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
    }

    public function totalVendido(): float
    {
        return (float) $this->pdo->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE status <> 'cancelado'")->fetchColumn();
    }

    public function contarPorStatus(): array
    {
        $resultado = array_fill_keys(self::STATUS, 0);
        foreach ($this->pdo->query("SELECT status, COUNT(*) AS qtd FROM pedidos GROUP BY status") as $linha) {
            $resultado[$linha['status']] = (int) $linha['qtd'];
        }
        return $resultado;
    }

    // vendas dos ultimos N meses, inclusive os meses sem venda (pro grafico nao ficar com buraco)
    public function vendasPorMes(int $meses = 6): array
    {
        $resultado = [];
        for ($i = $meses - 1; $i >= 0; $i--) {
            $chave = date('Y-m', strtotime("first day of -$i month"));
            $resultado[$chave] = 0.0;
        }

        $sth = $this->pdo->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS mes, SUM(total) AS valor
             FROM pedidos
             WHERE status <> 'cancelado' AND created_at >= :inicio
             GROUP BY mes"
        );
        $sth->execute([':inicio' => array_key_first($resultado) . '-01']);
        foreach ($sth->fetchAll() as $linha) {
            $resultado[$linha['mes']] = (float) $linha['valor'];
        }
        return $resultado;
    }

    // ---------- relatorio de vendas ----------

    public function relatorio(string $de, string $ate, string $status = ''): array
    {
        $sql = "SELECT p.*, c.nome AS cliente
                FROM pedidos p
                INNER JOIN clientes c ON c.id = p.cliente_id
                WHERE DATE(p.created_at) BETWEEN :de AND :ate";
        $params = [':de' => $de, ':ate' => $ate];
        if ($status !== '') {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        } else {
            $sql .= " AND p.status <> 'cancelado'";
        }
        $sth = $this->pdo->prepare($sql . " ORDER BY p.created_at");
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function vendasPorCategoria(string $de, string $ate): array
    {
        $sth = $this->pdo->prepare(
            "SELECT cat.nome AS categoria, SUM(i.quantidade) AS qtd, SUM(i.quantidade * i.preco_unitario) AS valor
             FROM itens_pedido i
             INNER JOIN pedidos p    ON p.id = i.pedido_id
             INNER JOIN games g      ON g.id = i.game_id
             INNER JOIN categorias cat ON cat.id = g.categoria_id
             WHERE p.status <> 'cancelado' AND DATE(p.created_at) BETWEEN :de AND :ate
             GROUP BY cat.id, cat.nome
             ORDER BY valor DESC"
        );
        $sth->execute([':de' => $de, ':ate' => $ate]);
        return $sth->fetchAll();
    }

    public function maisVendidos(string $de, string $ate, int $limite = 5): array
    {
        $sth = $this->pdo->prepare(
            "SELECT g.titulo, SUM(i.quantidade) AS qtd, SUM(i.quantidade * i.preco_unitario) AS valor
             FROM itens_pedido i
             INNER JOIN pedidos p ON p.id = i.pedido_id
             INNER JOIN games g   ON g.id = i.game_id
             WHERE p.status <> 'cancelado' AND DATE(p.created_at) BETWEEN :de AND :ate
             GROUP BY g.id, g.titulo
             ORDER BY qtd DESC, valor DESC
             LIMIT " . (int) $limite
        );
        $sth->execute([':de' => $de, ':ate' => $ate]);
        return $sth->fetchAll();
    }
}
