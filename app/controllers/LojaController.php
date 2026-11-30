<?php

class LojaController extends Controller
{
    // vitrine: destaque + catalogo com busca, filtro e paginacao
    public function index(): void
    {
        $busca       = trim($_GET['buscar'] ?? '');
        $categoriaId = (int) ($_GET['categoria'] ?? 0);
        $pagina      = max(1, (int) ($_GET['pagina'] ?? 1));

        $game  = new Game();
        $total = $game->contarGames($busca, $categoriaId);
        $totalPaginas = max(1, (int) ceil($total / JOGOS_POR_PAGINA));
        $pagina = min($pagina, $totalPaginas);

        $games = $game->listarGames($busca, $categoriaId, JOGOS_POR_PAGINA, ($pagina - 1) * JOGOS_POR_PAGINA);

        $semFiltro = $busca === '' && $categoriaId === 0;
        $destaques = $semFiltro && $pagina === 1 ? $game->listarDestaques() : [];

        $this->view('loja/index', [
            'titulo'       => 'Loja de Jogos',
            'games'        => $games,
            'destaques'    => $destaques,
            'total'        => $total,
            'busca'        => $busca,
            'categoriaId'  => $categoriaId,
            'pagina'       => $pagina,
            'totalPaginas' => $totalPaginas,
        ]);
    }

    public function jogo(int $id): void
    {
        $game = (new Game())->buscarGamePorId($id);
        if (!$game) {
            http_response_code(404);
            require __DIR__ . '/../views/erros/404.php';
            return;
        }

        $this->view('loja/jogo', [
            'titulo'      => $game['titulo'],
            'game'        => $game,
            'categoriaId' => (int) $game['categoria_id'],
        ]);
    }
}
