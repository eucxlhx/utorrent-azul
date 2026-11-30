<?php

// equipe do painel - so o admin entra aqui
class UsuarioController extends Controller
{
    public function __construct()
    {
        Auth::exigirAdmin();
    }

    public function index(): void
    {
        $this->view('admin/usuarios/index', [
            'titulo'   => 'Gerenciar Usuários',
            'menu'     => 'usuarios',
            'usuarios' => (new Usuario())->listarUsuarios(),
        ], 'admin');
    }

    public function novo(): void
    {
        $this->form('Novo Usuário', ['id' => null, 'nome' => '', 'email' => '', 'tipo' => 'gerente']);
    }

    public function salvar(): void
    {
        $usuario = new Usuario($_POST);
        $erros = $this->validar($usuario, true);

        if ($erros) {
            $this->form('Novo Usuário', ['id' => null] + $_POST, $erros);
            return;
        }
        $usuario->cadastrar();
        $this->flash('success', 'Usuário cadastrado com sucesso!');
        $this->redirecionar('admin/usuarios');
    }

    public function editar(int $id): void
    {
        $usuario = (new Usuario())->buscarPorId($id);
        if (!$usuario) {
            $this->redirecionar('admin/usuarios');
        }
        $this->form('Editar Usuário', $usuario);
    }

    public function atualizar(int $id): void
    {
        $usuario = new Usuario(['id' => $id] + $_POST);
        $usuario->id = $id;
        $trocarSenha = $usuario->senha !== '';
        $erros = $this->validar($usuario, $trocarSenha);

        // nao deixa o admin logado se rebaixar para gerente
        if ($id === Auth::equipe()['id'] && $usuario->tipo !== 'admin') {
            $erros[] = 'Você não pode remover o seu próprio acesso de administrador.';
        }

        if ($erros) {
            $this->form('Editar Usuário', ['id' => $id] + $_POST, $erros);
            return;
        }

        $usuario->editar($trocarSenha);
        if ($id === Auth::equipe()['id']) {
            $_SESSION['equipe']['nome'] = $usuario->nome;
        }
        $this->flash('success', 'Usuário atualizado com sucesso!');
        $this->redirecionar('admin/usuarios');
    }

    public function excluir(int $id): void
    {
        if ($id === Auth::equipe()['id']) {
            $this->flash('danger', 'Você não pode excluir a sua própria conta.');
            $this->redirecionar('admin/usuarios');
        }

        $usuario = new Usuario();
        $alvo = $usuario->buscarPorId($id);

        if ($alvo && $alvo['tipo'] === 'admin' && $usuario->contarAdmins() <= 1) {
            $this->flash('danger', 'O sistema precisa ter pelo menos um administrador.');
        } elseif ($alvo) {
            $usuario->id = $id;
            $usuario->deletar();
            $this->flash('success', 'Usuário excluído com sucesso.');
        }
        $this->redirecionar('admin/usuarios');
    }

    private function validar(Usuario $u, bool $validarSenha): array
    {
        $erros = [];
        if (mb_strlen($u->nome) < 3)                         $erros[] = 'Informe o nome.';
        if (!filter_var($u->email, FILTER_VALIDATE_EMAIL))    $erros[] = 'E-mail inválido.';
        if ($validarSenha && strlen($u->senha) < 6)          $erros[] = 'A senha precisa ter no mínimo 6 caracteres.';
        if (!$erros && $u->emailExiste($u->email, $u->id))    $erros[] = 'Esse e-mail já está em uso.';
        return $erros;
    }

    private function form(string $titulo, array $usuario, array $erros = []): void
    {
        $this->view('admin/usuarios/form', [
            'titulo'  => $titulo,
            'menu'    => 'usuarios',
            'usuario' => $usuario,
            'erros'   => $erros,
        ], 'admin');
    }
}
