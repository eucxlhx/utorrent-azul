<?php

/*
 * Login da loja (clientes) e login do painel (equipe).
 * Os dois usam o bloqueio de tentativas.
 */
class AuthController extends Controller
{
    // ======================= CLIENTE =======================

    public function loginCliente(): void
    {
        if (Auth::cliente()) {
            $this->redirecionar('');
        }
        $this->view('auth/login_cliente', ['titulo' => 'Entrar', 'erro' => '', 'email' => ''], 'login');
    }

    public function entrarCliente(): void
    {
        $email = $this->campo('email');
        $senha = $_POST['senha'] ?? '';

        $erro = $this->tentarLogin($email, $senha, new Cliente(), function (array $cliente) {
            Auth::logarCliente($cliente);
        });

        if ($erro === null) {
            // se tinha coisa no carrinho, volta pra la pra finalizar
            $this->redirecionar(!empty($_SESSION['carrinho']) ? 'carrinho' : '');
        }

        $this->view('auth/login_cliente', ['titulo' => 'Entrar', 'erro' => $erro, 'email' => $email], 'login');
    }

    public function cadastro(): void
    {
        $this->view('auth/cadastro', [
            'titulo' => 'Criar conta',
            'dados'  => ['nome' => '', 'email' => '', 'telefone' => ''],
            'erros'  => [],
        ], 'login');
    }

    // o cadastro publico SO cria cliente (nunca usuario do painel)
    public function salvarCadastro(): void
    {
        $cliente = new Cliente([
            'nome'     => $this->campo('nome'),
            'email'    => $this->campo('email'),
            'telefone' => $this->campo('telefone'),
            'senha'    => $_POST['senha'] ?? '',
        ]);

        $erros = $this->validarCliente($cliente, $_POST['confirmar_senha'] ?? '');

        if ($erros) {
            $this->view('auth/cadastro', ['titulo' => 'Criar conta', 'dados' => $_POST, 'erros' => $erros], 'login');
            return;
        }

        $cliente->cadastrar();
        Auth::logarCliente(['id' => $cliente->id, 'nome' => $cliente->nome]);
        $this->flash('success', 'Conta criada! Bem-vindo(a), ' . explode(' ', $cliente->nome)[0] . '.');
        $this->redirecionar(!empty($_SESSION['carrinho']) ? 'carrinho' : '');
    }

    public function sairCliente(): void
    {
        Auth::sair('cliente');
        $this->redirecionar('');
    }

    // ======================= EQUIPE =======================

    public function loginEquipe(): void
    {
        if (Auth::equipe()) {
            $this->redirecionar('admin');
        }
        $this->view('auth/login_equipe', ['titulo' => 'Painel', 'erro' => '', 'email' => ''], 'login');
    }

    public function entrarEquipe(): void
    {
        $email = $this->campo('email');
        $senha = $_POST['senha'] ?? '';

        $erro = $this->tentarLogin($email, $senha, new Usuario(), function (array $usuario) {
            Auth::logarEquipe($usuario);
        });

        if ($erro === null) {
            $this->redirecionar('admin');
        }

        $this->view('auth/login_equipe', ['titulo' => 'Painel', 'erro' => $erro, 'email' => $email], 'login');
    }

    public function sairEquipe(): void
    {
        Auth::sair('equipe');
        $this->flash('info', 'Você saiu do painel.');
        $this->redirecionar('admin/login');
    }

    // ======================= comum =======================

    /**
     * Faz a checagem de bloqueio, confere a senha e registra a tentativa.
     * Retorna null se deu certo ou a mensagem de erro.
     */
    private function tentarLogin(string $email, string $senha, Cliente|Usuario $model, callable $aoLogar): ?string
    {
        if ($email === '' || $senha === '') {
            return 'Preencha o e-mail e a senha.';
        }

        $tentativas = new TentativaLogin();
        $minutos = $tentativas->minutosBloqueado($email);
        if ($minutos > 0) {
            return "Muitas tentativas erradas. Tente novamente em {$minutos} minuto(s).";
        }

        $conta = $model->autenticar($email, $senha);
        if ($conta) {
            $tentativas->limpar($email);
            $aoLogar($conta);
            return null;
        }

        $restam = $tentativas->registrarFalha($email);
        if ($restam === 0) {
            return 'Você errou a senha ' . MAX_TENTATIVAS_LOGIN . ' vezes. Login bloqueado por ' . MINUTOS_BLOQUEIO . ' minutos.';
        }
        return "E-mail ou senha incorretos. Restam {$restam} tentativa(s).";
    }

    private function validarCliente(Cliente $c, string $confirmacao): array
    {
        $erros = [];
        if (mb_strlen($c->nome) < 3)                         $erros[] = 'Informe seu nome completo.';
        if (!filter_var($c->email, FILTER_VALIDATE_EMAIL))    $erros[] = 'E-mail inválido.';
        if (strlen(preg_replace('/\D/', '', $c->telefone)) < 10) $erros[] = 'Telefone inválido (use DDD + número).';
        if (strlen($c->senha) < 6)                           $erros[] = 'A senha precisa ter no mínimo 6 caracteres.';
        if ($c->senha !== $confirmacao)                      $erros[] = 'A confirmação de senha não confere.';
        if (!$erros && $c->emailExiste($c->email))           $erros[] = 'Já existe uma conta com esse e-mail.';
        return $erros;
    }
}
