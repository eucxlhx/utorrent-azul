<?php
/*
 * uTorrent Azul - ponto unico de entrada
 * Toda requisicao passa por aqui: index.php?url=admin/games/editar/3
 */

session_start();

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/helpers.php';

// procura a classe nas pastas do app (core, models e controllers)
spl_autoload_register(function (string $classe) {
    foreach (['core', 'models', 'controllers'] as $pasta) {
        $arquivo = __DIR__ . "/app/$pasta/$classe.php";
        if (is_file($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

// todo POST precisa vir com o token CSRF do formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::validar($_POST['_csrf'] ?? '')) {
    http_response_code(403);
    exit('Sua sessão expirou ou o formulário é inválido. <a href="javascript:history.back()">Voltar</a> e tente de novo.');
}

$router = new Router();
require __DIR__ . '/app/routes.php';

$router->executar($_GET['url'] ?? '', $_SERVER['REQUEST_METHOD']);
