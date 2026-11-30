<?php

class ContaController extends Controller
{
    public function pedidos(): void
    {
        Auth::exigirCliente();

        $model = new Pedido();
        $pedidos = $model->listarPorCliente(Auth::cliente()['id']);
        foreach ($pedidos as &$p) {
            $p['itens'] = $model->buscarItens($p['id']);
        }
        unset($p);

        $this->view('loja/meus_pedidos', ['titulo' => 'Meus pedidos', 'pedidos' => $pedidos]);
    }
}
