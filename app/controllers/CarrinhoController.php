<?php

// carrinho fica na sessao: $_SESSION['carrinho'][game_id] = quantidade
class CarrinhoController extends Controller
{
    public function index(): void
    {
        $gameModel = new Game();
        $itens = [];
        $total = 0;

        foreach ($_SESSION['carrinho'] ?? [] as $id => $qtd) {
            $game = $gameModel->buscarGamePorId((int) $id);
            if (!$game) {
                unset($_SESSION['carrinho'][$id]);
                continue;
            }
            $game['qtd']      = $qtd;
            $game['subtotal'] = $game['preco'] * $qtd;
            $total += $game['subtotal'];
            $itens[] = $game;
        }

        $this->view('loja/carrinho', ['titulo' => 'Carrinho', 'itens' => $itens, 'total' => $total]);
    }

    public function adicionar(): void
    {
        $id  = (int) ($_POST['game_id'] ?? 0);
        $qtd = max(1, (int) ($_POST['quantidade'] ?? 1));

        $game = (new Game())->buscarGamePorId($id);
        if (!$game) {
            $this->redirecionar('');
        }

        $jaTem = $_SESSION['carrinho'][$id] ?? 0;
        if ($jaTem + $qtd > $game['estoque']) {
            $this->flash('danger', "Não há estoque suficiente de {$game['titulo']}.");
        } else {
            $_SESSION['carrinho'][$id] = $jaTem + $qtd;
            $this->flash('success', "{$game['titulo']} foi adicionado ao carrinho.");
        }
        $this->redirecionar('carrinho');
    }

    public function atualizar(): void
    {
        $gameModel = new Game();
        foreach ($_POST['qtd'] ?? [] as $id => $qtd) {
            $id = (int) $id;
            $qtd = (int) $qtd;
            if ($qtd <= 0) {
                unset($_SESSION['carrinho'][$id]);
            } elseif ($game = $gameModel->buscarGamePorId($id)) {
                $_SESSION['carrinho'][$id] = min($qtd, (int) $game['estoque']);
            }
        }
        $this->flash('success', 'Carrinho atualizado.');
        $this->redirecionar('carrinho');
    }

    public function remover(int $id): void
    {
        unset($_SESSION['carrinho'][$id]);
        $this->redirecionar('carrinho');
    }

    public function finalizar(): void
    {
        Auth::exigirCliente();

        if (empty($_SESSION['carrinho'])) {
            $this->redirecionar('carrinho');
        }

        $pedido = new Pedido([
            'cliente_id'      => Auth::cliente()['id'],
            'forma_pagamento' => $_POST['forma_pagamento'] ?? 'pix',
            'itens'           => $_SESSION['carrinho'],
        ]);

        try {
            $numero = $pedido->cadastrarPedido();
            unset($_SESSION['carrinho']);
            $this->flash('success', "Pedido #{$numero} realizado com sucesso!");
            $this->redirecionar('meus-pedidos');
        } catch (Exception $e) {
            $this->flash('danger', $e->getMessage());
            $this->redirecionar('carrinho');
        }
    }
}
