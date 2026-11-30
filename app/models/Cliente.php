<?php

class Cliente extends Model
{
    public ?int   $id       = null;
    public string $nome     = '';
    public string $email    = '';
    public string $telefone = '';
    public string $senha    = '';

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id       = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->nome     = trim($atrib['nome'] ?? '');
            $this->email    = mb_strtolower(trim($atrib['email'] ?? ''));
            $this->telefone = trim($atrib['telefone'] ?? '');
            $this->senha    = $atrib['senha'] ?? '';
        }
    }

    public function listarClientes(string $busca = ''): array
    {
        $sql = "SELECT c.id, c.nome, c.email, c.telefone, c.created_at,
                       COUNT(p.id) AS total_pedidos
                FROM clientes c
                LEFT JOIN pedidos p ON p.cliente_id = c.id";
        $params = [];
        if ($busca !== '') {
            $sql .= " WHERE c.nome LIKE :b1 OR c.email LIKE :b2";
            $params = [':b1' => "%$busca%", ':b2' => "%$busca%"];
        }
        $sql .= " GROUP BY c.id ORDER BY c.nome";

        $sth = $this->pdo->prepare($sql);
        $sth->execute($params);
        return $sth->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->pdo->prepare("SELECT id, nome, email, telefone, created_at FROM clientes WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function autenticar(string $email, string $senha): array|false
    {
        $sth = $this->pdo->prepare("SELECT * FROM clientes WHERE email = :email");
        $sth->bindValue(':email', mb_strtolower(trim($email)));
        $sth->execute();
        $cliente = $sth->fetch();

        if ($cliente && password_verify($senha, $cliente['senha'])) {
            return $cliente;
        }
        return false;
    }

    public function cadastrar(): int
    {
        $sth = $this->pdo->prepare(
            "INSERT INTO clientes (nome, email, telefone, senha) VALUES (:nome, :email, :telefone, :senha)"
        );
        $sth->execute([
            ':nome'     => $this->nome,
            ':email'    => $this->email,
            ':telefone' => $this->telefone,
            ':senha'    => password_hash($this->senha, PASSWORD_DEFAULT),
        ]);
        $this->id = (int) $this->pdo->lastInsertId();
        return $this->id;
    }

    public function editar(bool $alterarSenha = false): bool
    {
        $sql = "UPDATE clientes SET nome = :nome, email = :email, telefone = :telefone";
        $params = [
            ':nome'     => $this->nome,
            ':email'    => $this->email,
            ':telefone' => $this->telefone,
            ':id'       => $this->id,
        ];
        if ($alterarSenha) {
            $sql .= ", senha = :senha";
            $params[':senha'] = password_hash($this->senha, PASSWORD_DEFAULT);
        }
        return $this->pdo->prepare($sql . " WHERE id = :id")->execute($params);
    }

    public function deletar(): bool
    {
        $sth = $this->pdo->prepare("DELETE FROM clientes WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function temPedidos(int $id): bool
    {
        $sth = $this->pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE cliente_id = :id");
        $sth->execute([':id' => $id]);
        return $sth->fetchColumn() > 0;
    }

    public function emailExiste(string $email, ?int $ignorarId = null): bool
    {
        $sth = $this->pdo->prepare("SELECT id FROM clientes WHERE email = :email AND id <> :id");
        $sth->execute([':email' => mb_strtolower($email), ':id' => $ignorarId ?? 0]);
        return (bool) $sth->fetch();
    }

    public function contarClientes(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
    }
}
