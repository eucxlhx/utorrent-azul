<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::exigirEquipe();

        $game    = new Game();
        $pedido  = new Pedido();

        $this->view('admin/dashboard', [
            'titulo'       => 'Dashboard',
            'menu'         => 'dashboard',
            'totalGames'   => $game->contarGames(),
            'unidades'     => $game->unidadesEmEstoque(),
            'valorEstoque' => $game->valorTotalEstoque(),
            'totalVendido' => $pedido->totalVendido(),
            'totalPedidos' => $pedido->contarPedidos(),
            'clientes'     => (new Cliente())->contarClientes(),
            'porStatus'    => $pedido->contarPorStatus(),
            'vendasMes'    => $pedido->vendasPorMes(6),
            'estoqueBaixo' => $game->estoqueBaixo(),
            'ultimos'      => array_slice($pedido->listarPedidos(), 0, 5),
        ], 'admin');
    }
}
