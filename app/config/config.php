<?php
// ---------- banco de dados ----------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'utorrent_azul');

// descobre sozinho a pasta do projeto (ex: /loja_games)
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// ---------- configuracoes da loja ----------
define('JOGOS_POR_PAGINA', 8);
define('MAX_TENTATIVAS_LOGIN', 5);
define('MINUTOS_BLOQUEIO', 15);
define('PASTA_IMAGENS', __DIR__ . '/../../public/imagens/games/');
define('TAMANHO_MAX_IMAGEM', 2 * 1024 * 1024); // 2MB

date_default_timezone_set('America/Sao_Paulo');
