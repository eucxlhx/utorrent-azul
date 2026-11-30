<?php

class ClienteController extends Controller
{
    public function __construct()
    {
        Auth::exigirEquipe();
    }

    public function index(): void
    {
        $busca = trim($_GET['buscar'] ?? '');

        $this->view('admin/clientes/index', [
            'titulo'   => 'Clientes',
            'menu'     => 'clientes',
            'clientes' => (new Cliente())->listarClientes($busca),
            'busca'    => $busca,
        ], 'admin');
    }

    public function novo(): void
    {
        $this->form('Novo Cliente', ['id' => null, 'nome' => '', 'email' => '', 'telefone' => '']);
    }

    public function salvar(): void
    {
        $cliente = new Cliente($_POST);
        $erros = $this->validar($cliente, true);

        if ($erros) {
            $this->form('Novo Cliente', ['id' => null] + $_POST, $erros);
            return;
        }
        $cliente->cadastrar();
        $this->flash('success', 'Cliente cadastrado.');
        $this->redirecionar('admin/clientes');
    }

    public function editar(int $id): void
    {
        $cliente = (new Cliente())->buscarPorId($id);
        if (!$cliente) {
            $this->redirecionar('admin/clientes');
        }
        $this->form('Editar Cliente', $cliente);
    }

    public function atualizar(int $id): void
    {
        $cliente = new Cliente(['id' => $id] + $_POST);
        $cliente->id = $id;
        $trocarSenha = $cliente->senha !== '';
        $erros = $this->validar($cliente, $trocarSenha);

        if ($erros) {
            $this->form('Editar Cliente', ['id' => $id] + $_POST, $erros);
            return;
        }
        $cliente->editar($trocarSenha);
        $this->flash('success', 'Cliente atualizado.');
        $this->redirecionar('admin/clientes');
    }

    public function excluir(int $id): void
    {
        $cliente = new Cliente(['id' => $id]);
        $cliente->id = $id;

        if ($cliente->temPedidos($id)) {
            $this->flash('danger', 'Esse cliente tem pedidos registrados e não pode ser excluído.');
        } else {
            $cliente->deletar();
            $this->flash('success', 'Cliente excluído.');
        }
        $this->redirecionar('admin/clientes');
    }

    private function validar(Cliente $c, bool $validarSenha): array
    {
        $erros = [];
        if (mb_strlen($c->nome) < 3)                              $erros[] = 'Informe o nome.';
        if (!filter_var($c->email, FILTER_VALIDATE_EMAIL))         $erros[] = 'E-mail inválido.';
        if (strlen(preg_replace('/\D/', '', $c->telefone)) < 10)  $erros[] = 'Telefone inválido.';
        if ($validarSenha && strlen($c->senha) < 6)               $erros[] = 'A senha precisa ter no mínimo 6 caracteres.';
        if (!$erros && $c->emailExiste($c->email, $c->id))         $erros[] = 'Esse e-mail já está em uso.';
        return $erros;
    }

    private function form(string $titulo, array $cliente, array $erros = []): void
    {
        $this->view('admin/clientes/form', [
            'titulo'  => $titulo,
            'menu'    => 'clientes',
            'cliente' => $cliente,
            'erros'   => $erros,
        ], 'admin');
    }
}
