<?php

class RelatorioController extends Controller
{
    public function index(): void
    {
        Auth::exigirEquipe();

        // padrao: do comeco do ano ate hoje
        $de     = $_GET['de']  ?? date('Y-01-01');
        $ate    = $_GET['ate'] ?? date('Y-m-d');
        $status = $_GET['status'] ?? '';

        // se a data vier num formato estranho volta pro padrao
        if (!$this->dataValida($de))  $de  = date('Y-01-01');
        if (!$this->dataValida($ate)) $ate = date('Y-m-d');
        if ($de > $ate) [$de, $ate] = [$ate, $de];
        if (!in_array($status, Pedido::STATUS)) $status = '';

        $model   = new Pedido();
        $pedidos = $model->relatorio($de, $ate, $status);

        $this->view('admin/relatorio', [
            'titulo'       => 'Relatório de vendas',
            'menu'         => 'relatorio',
            'de'           => $de,
            'ate'          => $ate,
            'status'       => $status,
            'pedidos'      => $pedidos,
            'soma'         => array_sum(array_column($pedidos, 'total')),
            'porCategoria' => $model->vendasPorCategoria($de, $ate),
            'maisVendidos' => $model->maisVendidos($de, $ate),
        ], 'admin');
    }

    private function dataValida(string $data): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $data);
        return $d && $d->format('Y-m-d') === $data;
    }
}
