<?php

class Router
{
    private array $rotas = [];

    public function get(string $caminho, string $acao): void
    {
        $this->adicionar('GET', $caminho, $acao);
    }

    public function post(string $caminho, string $acao): void
    {
        $this->adicionar('POST', $caminho, $acao);
    }

    private function adicionar(string $metodo, string $caminho, string $acao): void
    {
        // transforma "admin/games/editar/{id}" em uma regex
        $regex = str_replace('{id}', '(\d+)', trim($caminho, '/'));
        $this->rotas[] = [
            'metodo' => $metodo,
            'regex'  => '#^' . $regex . '$#',
            'acao'   => $acao,
        ];
    }

    public function executar(string $url, string $metodo): void
    {
        $url = trim($url, '/');

        foreach ($this->rotas as $rota) {
            if ($rota['metodo'] !== $metodo) {
                continue;
            }
            if (preg_match($rota['regex'], $url, $partes)) {
                array_shift($partes); // tira o texto inteiro, sobra so o {id}
                [$classe, $funcao] = explode('@', $rota['acao']);

                $controller = new $classe();
                $controller->$funcao(...array_map('intval', $partes));
                return;
            }
        }

        http_response_code(404);
        require __DIR__ . '/../views/erros/404.php';
    }
}
