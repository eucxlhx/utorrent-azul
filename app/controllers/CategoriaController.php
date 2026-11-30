<?php

class CategoriaController extends Controller
{
    public function __construct()
    {
        Auth::exigirEquipe();
    }

    public function index(): void
    {
        $this->view('admin/categorias/index', [
            'titulo'     => 'Categorias',
            'menu'       => 'categorias',
            'categorias' => (new Categoria())->listarCategorias(),
        ], 'admin');
    }

    public function novo(): void
    {
        $this->form('Nova Categoria', ['id' => null, 'nome' => '', 'descricao' => '']);
    }

    public function salvar(): void
    {
        $categoria = new Categoria($_POST);
        $erros = $this->validar($categoria, null);

        if ($erros) {
            $this->form('Nova Categoria', ['id' => null] + $_POST, $erros);
            return;
        }
        $categoria->cadastrar();
        $this->flash('success', 'Categoria cadastrada.');
        $this->redirecionar('admin/categorias');
    }

    public function editar(int $id): void
    {
        $categoria = (new Categoria())->buscarPorId($id);
        if (!$categoria) {
            $this->redirecionar('admin/categorias');
        }
        $this->form('Editar Categoria', $categoria);
    }

    public function atualizar(int $id): void
    {
        $categoria = new Categoria(['id' => $id] + $_POST);
        $categoria->id = $id;
        $erros = $this->validar($categoria, $id);

        if ($erros) {
            $this->form('Editar Categoria', ['id' => $id] + $_POST, $erros);
            return;
        }
        $categoria->editar();
        $this->flash('success', 'Categoria atualizada.');
        $this->redirecionar('admin/categorias');
    }

    public function excluir(int $id): void
    {
        $categoria = new Categoria(['id' => $id]);
        $categoria->id = $id;

        if ($categoria->temGames($id)) {
            $this->flash('danger', 'Essa categoria ainda tem jogos. Mude os jogos de categoria antes de excluir.');
        } else {
            $categoria->deletar();
            $this->flash('success', 'Categoria excluída.');
        }
        $this->redirecionar('admin/categorias');
    }

    private function validar(Categoria $c, ?int $id): array
    {
        $erros = [];
        if (mb_strlen($c->nome) < 2) {
            $erros[] = 'Informe o nome da categoria.';
        } elseif ($c->nomeExiste($c->nome, $id)) {
            $erros[] = 'Já existe uma categoria com esse nome.';
        }
        return $erros;
    }

    private function form(string $titulo, array $categoria, array $erros = []): void
    {
        $this->view('admin/categorias/form', [
            'titulo'    => $titulo,
            'menu'      => 'categorias',
            'categoria' => $categoria,
            'erros'     => $erros,
        ], 'admin');
    }
}
