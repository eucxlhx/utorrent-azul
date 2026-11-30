<?php

abstract class Controller
{
    /**
     * Renderiza a view dentro de um layout (loja, admin ou login).
     * O conteudo da view fica na variavel $conteudo, que o layout imprime.
     */
    protected function view(string $arquivo, array $dados = [], string $layout = 'loja'): void
    {
        // o menu de categorias aparece em todas as paginas da loja
        if ($layout === 'loja' && !isset($dados['menuCategorias'])) {
            $dados['menuCategorias'] = (new Categoria())->listarCategorias();
        }

        extract($dados);

        ob_start();
        require __DIR__ . '/../views/' . $arquivo . '.php';
        $conteudo = ob_get_clean();

        require __DIR__ . '/../views/layouts/' . $layout . '.php';
    }

    protected function redirecionar(string $rota, array $parametros = []): void
    {
        header('Location: ' . url($rota, $parametros));
        exit;
    }

    // mensagem que aparece uma vez na proxima pagina
    protected function flash(string $tipo, string $mensagem): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $mensagem];
    }

    protected function campo(string $nome, string $padrao = ''): string
    {
        return trim($_POST[$nome] ?? $padrao);
    }
}
