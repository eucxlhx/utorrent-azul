<?php

class GameController extends Controller
{
    public function __construct()
    {
        Auth::exigirEquipe();
    }

    public function index(): void
    {
        $busca = trim($_GET['buscar'] ?? '');
        $cat   = (int) ($_GET['categoria'] ?? 0);

        $this->view('admin/games/index', [
            'titulo'     => 'Gerenciar Jogos',
            'menu'       => 'games',
            'games'      => (new Game())->listarGames($busca, $cat),
            'categorias' => (new Categoria())->listarCategorias(),
            'busca'      => $busca,
            'cat'        => $cat,
        ], 'admin');
    }

    public function novo(): void
    {
        $this->form('Cadastrar Novo Jogo', [
            'id' => null, 'categoria_id' => 0, 'titulo' => '', 'descricao' => '',
            'plataforma' => 'PC', 'preco' => '', 'estoque' => 0, 'imagem' => '',
        ]);
    }

    public function salvar(): void
    {
        $game = new Game($_POST);
        $erros = $this->validar($game);

        if (!$erros && !empty($_FILES['imagem']['name'])) {
            try {
                $game->imagem = Upload::imagemGame($_FILES['imagem']);
            } catch (Exception $e) {
                $erros[] = $e->getMessage();
            }
        }

        if ($erros) {
            $this->form('Cadastrar Novo Jogo', $_POST + ['id' => null, 'imagem' => ''], $erros);
            return;
        }

        $game->cadastrarGame();
        $this->flash('success', 'Jogo cadastrado com sucesso!');
        $this->redirecionar('admin/games');
    }

    public function editar(int $id): void
    {
        $game = (new Game())->buscarGamePorId($id);
        if (!$game) {
            $this->flash('danger', 'Jogo não encontrado.');
            $this->redirecionar('admin/games');
        }
        $this->form('Editar Jogo', $game);
    }

    public function atualizar(int $id): void
    {
        $model = new Game();
        $antigo = $model->buscarGamePorId($id);
        if (!$antigo) {
            $this->redirecionar('admin/games');
        }

        $game = new Game(['id' => $id, 'imagem' => $antigo['imagem']] + $_POST);
        $game->id = $id;
        $erros = $this->validar($game);

        if (!$erros && !empty($_FILES['imagem']['name'])) {
            try {
                $game->imagem = Upload::imagemGame($_FILES['imagem']);
            } catch (Exception $e) {
                $erros[] = $e->getMessage();
            }
        }

        if ($erros) {
            $this->form('Editar Jogo', ['id' => $id, 'imagem' => $antigo['imagem']] + $_POST, $erros);
            return;
        }

        $game->editarGame();

        // trocou a imagem? apaga a antiga
        if ($game->imagem !== $antigo['imagem']) {
            Upload::apagar($antigo['imagem']);
        }

        $this->flash('success', 'Jogo atualizado com sucesso!');
        $this->redirecionar('admin/games');
    }

    public function excluir(int $id): void
    {
        $model = new Game(['id' => $id]);
        $model->id = $id;
        $game = $model->buscarGamePorId($id);

        if (!$game) {
            $this->redirecionar('admin/games');
        }

        if ($model->temVendas($id)) {
            $this->flash('danger', "{$game['titulo']} já tem vendas registradas e não pode ser excluído. Se não vai vender mais, deixe o estoque em 0.");
        } else {
            $model->deletarGame();
            Upload::apagar($game['imagem']);
            $this->flash('success', 'Jogo excluído com sucesso.');
        }
        $this->redirecionar('admin/games');
    }

    private function validar(Game $g): array
    {
        $erros = [];
        if (mb_strlen($g->titulo) < 2)                     $erros[] = 'Informe o título do jogo.';
        if ($g->categoria_id <= 0 || !(new Categoria())->buscarPorId($g->categoria_id)) $erros[] = 'Escolha uma categoria.';
        if ($g->preco <= 0)                                $erros[] = 'O preço deve ser maior que zero.';
        if ($g->estoque < 0)                               $erros[] = 'O estoque não pode ser negativo.';
        return $erros;
    }

    private function form(string $titulo, array $game, array $erros = []): void
    {
        $this->view('admin/games/form', [
            'titulo'     => $titulo,
            'menu'       => 'games',
            'game'       => $game,
            'erros'      => $erros,
            'categorias' => (new Categoria())->listarCategorias(),
        ], 'admin');
    }
}
