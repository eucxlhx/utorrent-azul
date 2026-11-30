<?php
// funcoes usadas nas views

function url(string $rota = '', array $parametros = []): string
{
    $link = BASE_URL . '/index.php';
    $query = [];
    if ($rota !== '') {
        $query['url'] = $rota;
    }
    $query = array_merge($query, $parametros);

    // deixa as barras da rota sem codificar (fica mais facil de ler na barra do navegador)
    return $query ? $link . '?' . str_replace('%2F', '/', http_build_query($query)) : $link;
}

function asset(string $caminho): string
{
    return BASE_URL . '/public/' . $caminho;
}

function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

function preco($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function dataBr(?string $data, bool $hora = false): string
{
    return $data ? date($hora ? 'd/m/Y H:i' : 'd/m/Y', strtotime($data)) : '-';
}

function imagemGame(?string $imagem): ?string
{
    if ($imagem && is_file(PASTA_IMAGENS . $imagem)) {
        return asset('imagens/games/' . $imagem);
    }
    return null;
}

// emoji usado quando o jogo nao tem imagem (igual a versao antiga)
function emojiCategoria(?string $categoria): string
{
    return match (mb_strtolower($categoria ?? '')) {
        'ação', 'acao' => '⚔️',
        'aventura'     => '🗺️',
        'rpg'          => '🧙',
        'sandbox'      => '🏗️',
        'esportes'     => '⚽',
        'corrida'      => '🏎️',
        'terror'       => '🧟',
        default        => '🎮',
    };
}

function classeEstoque(int $estoque): string
{
    if ($estoque === 0) return 'stock-zero';
    if ($estoque <= 5) return 'stock-low';
    return 'stock-ok';
}

function textoEstoque(int $estoque): string
{
    if ($estoque === 0) return 'Esgotado';
    if ($estoque <= 5) return "Últimas {$estoque}";
    return "{$estoque} em estoque";
}

function badgeStatus(string $status): string
{
    $cores = [
        'pendente'  => 'badge-orange',
        'pago'      => 'badge-blue',
        'enviado'   => 'badge-purple',
        'entregue'  => 'badge-green',
        'cancelado' => 'badge-red',
    ];
    return '<span class="badge ' . ($cores[$status] ?? 'badge-blue') . '">' . ucfirst($status) . '</span>';
}

function nomePagamento(string $forma): string
{
    return ['pix' => 'Pix', 'cartao' => 'Cartão', 'boleto' => 'Boleto'][$forma] ?? $forma;
}

function mostrarFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        $auto = $f['tipo'] === 'success' ? ' data-autohide' : '';
        echo '<div class="alert alert-' . e($f['tipo']) . '"' . $auto . '>' . e($f['msg']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function qtdCarrinho(): int
{
    return array_sum($_SESSION['carrinho'] ?? []);
}
