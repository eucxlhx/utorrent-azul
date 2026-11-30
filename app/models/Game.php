<?php

class Game extends Model
{
    public const PLATAFORMAS = ['PC', 'PS5', 'Xbox', 'Switch'];

    public ?int   $id           = null;
    public int    $categoria_id = 0;
    public string $titulo       = '';
    public string $descricao    = '';
    public string $plataforma   = 'PC';
    public float  $preco        = 0.0;
    public int    $estoque      = 0;
    public string $imagem       = '';

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id           = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->categoria_id = (int) ($atrib['categoria_id'] ?? 0);
            $this->titulo       = trim($atrib['titulo'] ?? '');
            $this->descricao    = trim($atrib['descricao'] ?? '');
            $this->plataforma   = in_array($atrib['plataforma'] ?? '', self::PLATAFORMAS) ? $atrib['plataforma'] : 'PC';
            $this->preco        = (float) str_replace(',', '.', (string) ($atrib['preco'] ?? 0));
            $this->estoque      = (int) ($atrib['estoque'] ?? 0);
            $this->imagem       = $atrib['imagem'] ?? '';
        }
    }

    // monta o WHERE da busca e do filtro (usado na listagem e na contagem)
    private function filtros(string $busca, int $categoriaId, array &$params): string
    {
        $where = " WHERE 1 = 1";
        if ($busca !== '') {
            $where .= " AND g.titulo LIKE :busca";
            $params[':busca'] = '%' . $busca . '%';
        }
        if ($categoriaId > 0) {
            $where .= " AND g.categoria_id = :cat";
            $params[':cat'] = $categoriaId;
        }
        return $where;
    }

    public function listarGames(string $busca = '', int $categoriaId = 0, int $limite = 0, int $offset = 0): array
    {
        $params = [];
        $sql = "SELECT g.*, c.nome AS categoria
                FROM games g
                INNER JOIN categorias c ON c.id = g.categoria_id"
             . $this->filtros($busca, $categoriaId, $params)
             . " ORDER BY g.titulo ASC";

        if ($limite > 0) {
            $sql .= " LIMIT " . (int) $limite . " OFFSET " . (int) $offset;
        }

        $sth = $this->pdo->prepare($sql);
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function contarGames(string $busca = '', int $categoriaId = 0): int
    {
        $params = [];
        $sql = "SELECT COUNT(*) FROM games g" . $this->filtros($busca, $categoriaId, $params);
        $sth = $this->pdo->prepare($sql);
        $sth->execute($params);
        return (int) $sth->fetchColumn();
    }

    // jogos com estoque e imagem para o banner de destaque
    public function listarDestaques(int $qtd = 6): array
    {
        $sth = $this->pdo->prepare(
            "SELECT g.*, c.nome AS categoria FROM games g
             INNER JOIN categorias c ON c.id = g.categoria_id
             WHERE g.estoque > 0 AND g.imagem IS NOT NULL AND g.imagem <> ''
             ORDER BY g.updated_at DESC LIMIT :qtd"
        );
        $sth->bindValue(':qtd', $qtd, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }

    public function buscarGamePorId(int $id): array|false
    {
        $sth = $this->pdo->prepare(
            "SELECT g.*, c.nome AS categoria FROM games g
             INNER JOIN categorias c ON c.id = g.categoria_id
             WHERE g.id = :id"
        );
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrarGame(): bool
    {
        $sth = $this->pdo->prepare(
            "INSERT INTO games (categoria_id, titulo, descricao, plataforma, preco, estoque, imagem)
             VALUES (:categoria_id, :titulo, :descricao, :plataforma, :preco, :estoque, :imagem)"
        );
        return $sth->execute($this->valores());
    }

    public function editarGame(): bool
    {
        $sth = $this->pdo->prepare(
            "UPDATE games SET
                categoria_id = :categoria_id,
                titulo       = :titulo,
                descricao    = :descricao,
                plataforma   = :plataforma,
                preco        = :preco,
                estoque      = :estoque,
                imagem       = :imagem
             WHERE id = :id"
        );
        $valores = $this->valores();
        $valores[':id'] = $this->id;
        return $sth->execute($valores);
    }

    public function deletarGame(): bool
    {
        $sth = $this->pdo->prepare("DELETE FROM games WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    // jogo que ja foi vendido fica no historico, nao pode apagar
    public function temVendas(int $id): bool
    {
        $sth = $this->pdo->prepare("SELECT COUNT(*) FROM itens_pedido WHERE game_id = :id");
        $sth->execute([':id' => $id]);
        return $sth->fetchColumn() > 0;
    }

    // ---------- estoque ----------

    public function baixarEstoque(int $id, int $qtd): void
    {
        $this->pdo->prepare("UPDATE games SET estoque = estoque - :qtd WHERE id = :id")
                  ->execute([':qtd' => $qtd, ':id' => $id]);
    }

    public function devolverEstoque(int $id, int $qtd): void
    {
        $this->pdo->prepare("UPDATE games SET estoque = estoque + :qtd WHERE id = :id")
                  ->execute([':qtd' => $qtd, ':id' => $id]);
    }

    public function estoqueBaixo(int $limite = 5): array
    {
        $sth = $this->pdo->prepare("SELECT id, titulo, estoque FROM games WHERE estoque <= :lim ORDER BY estoque, titulo");
        $sth->bindValue(':lim', $limite, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetchAll();
    }

    public function valorTotalEstoque(): float
    {
        return (float) $this->pdo->query("SELECT COALESCE(SUM(preco * estoque), 0) FROM games")->fetchColumn();
    }

    public function unidadesEmEstoque(): int
    {
        return (int) $this->pdo->query("SELECT COALESCE(SUM(estoque), 0) FROM games")->fetchColumn();
    }

    private function valores(): array
    {
        return [
            ':categoria_id' => $this->categoria_id,
            ':titulo'       => $this->titulo,
            ':descricao'    => $this->descricao,
            ':plataforma'   => $this->plataforma,
            ':preco'        => $this->preco,
            ':estoque'      => $this->estoque,
            ':imagem'       => $this->imagem ?: null,
        ];
    }
}
