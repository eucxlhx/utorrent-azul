<?php

class Categoria extends Model
{
    public ?int   $id        = null;
    public string $nome      = '';
    public string $descricao = '';

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id        = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->nome      = trim($atrib['nome'] ?? '');
            $this->descricao = trim($atrib['descricao'] ?? '');
        }
    }

    // junto vem quantos jogos cada categoria tem
    public function listarCategorias(): array
    {
        $sql = "SELECT c.*, COUNT(g.id) AS total_games
                FROM categorias c
                LEFT JOIN games g ON g.categoria_id = c.id
                GROUP BY c.id
                ORDER BY c.nome";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->pdo->prepare("SELECT * FROM categorias WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function cadastrar(): bool
    {
        $sth = $this->pdo->prepare("INSERT INTO categorias (nome, descricao) VALUES (:nome, :descricao)");
        return $sth->execute([':nome' => $this->nome, ':descricao' => $this->descricao]);
    }

    public function editar(): bool
    {
        $sth = $this->pdo->prepare("UPDATE categorias SET nome = :nome, descricao = :descricao WHERE id = :id");
        return $sth->execute([':nome' => $this->nome, ':descricao' => $this->descricao, ':id' => $this->id]);
    }

    public function deletar(): bool
    {
        $sth = $this->pdo->prepare("DELETE FROM categorias WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function temGames(int $id): bool
    {
        $sth = $this->pdo->prepare("SELECT COUNT(*) FROM games WHERE categoria_id = :id");
        $sth->execute([':id' => $id]);
        return $sth->fetchColumn() > 0;
    }

    public function nomeExiste(string $nome, ?int $ignorarId = null): bool
    {
        $sth = $this->pdo->prepare("SELECT id FROM categorias WHERE nome = :nome AND id <> :id");
        $sth->execute([':nome' => $nome, ':id' => $ignorarId ?? 0]);
        return (bool) $sth->fetch();
    }
}
