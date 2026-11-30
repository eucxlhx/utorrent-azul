<?php

class PedidoController extends Controller
{
    public function __construct()
    {
        Auth::exigirEquipe();
    }

    public function index(): void
    {
        $status = $_GET['status'] ?? '';
        if (!in_array($status, Pedido::STATUS)) {
            $status = '';
        }

        $model = new Pedido();
        $this->view('admin/pedidos/index', [
            'titulo'    => 'Pedidos',
            'menu'      => 'pedidos',
            'pedidos'   => $model->listarPedidos($status),
            'porStatus' => $model->contarPorStatus(),
            'status'    => $status,
        ], 'admin');
    }

    public function ver(int $id): void
    {
        $model = new Pedido();
        $pedido = $model->buscarPedidoPorId($id);
        if (!$pedido) {
            $this->redirecionar('admin/pedidos');
        }

        $this->view('admin/pedidos/ver', [
            'titulo' => 'Pedido #' . $id,
            'menu'   => 'pedidos',
            'pedido' => $pedido,
            'itens'  => $model->buscarItens($id),
        ], 'admin');
    }

    // pedido lancado pela equipe (venda no balcao, por telefone etc)
    public function novo(string $erro = ''): void
    {
        $this->view('admin/pedidos/novo', [
            'titulo'   => 'Novo Pedido',
            'menu'     => 'pedidos',
            'clientes' => (new Cliente())->listarClientes(),
            'games'    => (new Game())->listarGames(),
            'erro'     => $erro,
        ], 'admin');
    }

    public function salvar(): void
    {
        // o form manda game_id[] e quantidade[] em paralelo
        $itens = [];
        foreach ($_POST['game_id'] ?? [] as $i => $gameId) {
            $gameId = (int) $gameId;
            $qtd = (int) ($_POST['quantidade'][$i] ?? 0);
            if ($gameId > 0 && $qtd > 0) {
                $itens[$gameId] = ($itens[$gameId] ?? 0) + $qtd; // mesmo jogo 2x = soma
            }
        }

        $pedido = new Pedido([
            'cliente_id'      => $_POST['cliente_id'] ?? 0,
            'status'          => $_POST['status'] ?? 'pendente',
            'forma_pagamento' => $_POST['forma_pagamento'] ?? 'pix',
            'itens'           => $itens,
        ]);

        try {
            if (!(new Cliente())->buscarPorId($pedido->cliente_id)) {
                throw new Exception('Escolha o cliente do pedido.');
            }
            if ($pedido->status === 'cancelado') {
                throw new Exception('Não dá pra criar um pedido já cancelado.');
            }
            $id = $pedido->cadastrarPedido();
            $this->flash('success', "Pedido #{$id} cadastrado e estoque atualizado.");
            $this->redirecionar("admin/pedidos/ver/$id");
        } catch (Exception $e) {
            $this->novo($e->getMessage());
        }
    }

    public function editar(int $id): void
    {
        $model = new Pedido();
        $pedido = $model->buscarPedidoPorId($id);
        if (!$pedido) {
            $this->redirecionar('admin/pedidos');
        }

        $this->view('admin/pedidos/editar', [
            'titulo' => 'Editar Pedido #' . $id,
            'menu'   => 'pedidos',
            'pedido' => $pedido,
            'itens'  => $model->buscarItens($id),
        ], 'admin');
    }

    public function atualizar(int $id): void
    {
        $pedido = new Pedido([
            'id'              => $id,
            'status'          => $_POST['status'] ?? '',
            'forma_pagamento' => $_POST['forma_pagamento'] ?? '',
        ]);

        try {
            $pedido->editarPedido();
            $msg = $pedido->status === 'cancelado' ? 'Pedido cancelado. Os jogos voltaram para o estoque.' : 'Pedido atualizado.';
            $this->flash('success', $msg);
        } catch (Exception $e) {
            $this->flash('danger', $e->getMessage());
        }
        $this->redirecionar("admin/pedidos/ver/$id");
    }

    public function excluir(int $id): void
    {
        $pedido = new Pedido(['id' => $id]);
        $pedido->id = $id;
        $pedido->deletarPedido();
        $this->flash('success', "Pedido #{$id} excluído.");
        $this->redirecionar('admin/pedidos');
    }
}
