<?php
/*
 * Tabela de rotas
 * $router->get / post ('caminho', 'Controller@metodo')
 * {id} vira um numero e e passado como parametro do metodo
 */

// ---------- loja (publico) ----------
$router->get('',                        'LojaController@index');
$router->get('jogo/{id}',               'LojaController@jogo');

$router->get('carrinho',                'CarrinhoController@index');
$router->post('carrinho/adicionar',     'CarrinhoController@adicionar');
$router->post('carrinho/atualizar',     'CarrinhoController@atualizar');
$router->post('carrinho/remover/{id}',  'CarrinhoController@remover');
$router->post('carrinho/finalizar',     'CarrinhoController@finalizar');

$router->get('login',                   'AuthController@loginCliente');
$router->post('login',                  'AuthController@entrarCliente');
$router->get('cadastro',                'AuthController@cadastro');
$router->post('cadastro',               'AuthController@salvarCadastro');
$router->get('sair',                    'AuthController@sairCliente');

$router->get('meus-pedidos',            'ContaController@pedidos');

// ---------- painel ----------
$router->get('admin/login',             'AuthController@loginEquipe');
$router->post('admin/login',            'AuthController@entrarEquipe');
$router->get('admin/sair',              'AuthController@sairEquipe');

$router->get('admin',                   'DashboardController@index');
$router->get('admin/relatorio',         'RelatorioController@index');

// os 5 CRUDs seguem o mesmo padrao de rotas
$cruds = [
    'games'      => 'GameController',
    'categorias' => 'CategoriaController',
    'clientes'   => 'ClienteController',
    'usuarios'   => 'UsuarioController',
    'pedidos'    => 'PedidoController',
];

foreach ($cruds as $caminho => $controller) {
    $router->get("admin/$caminho",                  "$controller@index");
    $router->get("admin/$caminho/novo",             "$controller@novo");
    $router->post("admin/$caminho/salvar",          "$controller@salvar");
    $router->get("admin/$caminho/editar/{id}",      "$controller@editar");
    $router->post("admin/$caminho/atualizar/{id}",  "$controller@atualizar");
    $router->post("admin/$caminho/excluir/{id}",    "$controller@excluir");
}

$router->get('admin/pedidos/ver/{id}',  'PedidoController@ver');
