<?php

// Usuarios da equipe (admin ou gerente)
class Usuario extends Model
{
    public ?int   $id    = null;
    public string $nome  = '';
    public string $email = '';
    public string $senha = '';
    public string $tipo  = 'gerente';

    public function __construct(array $atrib = [])
    {
        parent::__construct();

        if (!empty($atrib)) {
            $this->id    = isset($atrib['id']) ? (int) $atrib['id'] : null;
            $this->nome  = trim($atrib['nome'] ?? '');
            $this->email = mb_strtolower(trim($atrib['email'] ?? ''));
            $this->senha = $atrib['senha'] ?? '';
            $this->tipo  = ($atrib['tipo'] ?? '') === 'admin' ? 'admin' : 'gerente';
        }
    }

    public function listarUsuarios(): array
    {
        return $this->pdo->query("SELECT id, nome, email, tipo, created_at FROM usuarios ORDER BY nome ASC")->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sth = $this->pdo->prepare("SELECT id, nome, email, tipo FROM usuarios WHERE id = :id");
        $sth->bindValue(':id', $id, PDO::PARAM_INT);
        $sth->execute();
        return $sth->fetch();
    }

    public function buscarPorEmail(string $email): array|false
    {
        $sth = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
        $sth->bindValue(':email', mb_strtolower(trim($email)));
        $sth->execute();
        return $sth->fetch();
    }

    // agora so aceita password_hash (o fallback de SHA256 da versao parcial foi removido)
    public function autenticar(string $email, string $senha): array|false
    {
        $usuario = $this->buscarPorEmail($email);
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        return false;
    }

    public function cadastrar(): bool
    {
        $sth = $this->pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)"
        );
        $sth->bindValue(':nome',  $this->nome);
        $sth->bindValue(':email', $this->email);
        $sth->bindValue(':senha', password_hash($this->senha, PASSWORD_DEFAULT));
        $sth->bindValue(':tipo',  $this->tipo);
        return $sth->execute();
    }

    public function editar(bool $alterarSenha = false): bool
    {
        if ($alterarSenha) {
            $sth = $this->pdo->prepare(
                "UPDATE usuarios SET nome = :nome, email = :email, senha = :senha, tipo = :tipo WHERE id = :id"
            );
            $sth->bindValue(':senha', password_hash($this->senha, PASSWORD_DEFAULT));
        } else {
            $sth = $this->pdo->prepare(
                "UPDATE usuarios SET nome = :nome, email = :email, tipo = :tipo WHERE id = :id"
            );
        }
        $sth->bindValue(':id',    $this->id, PDO::PARAM_INT);
        $sth->bindValue(':nome',  $this->nome);
        $sth->bindValue(':email', $this->email);
        $sth->bindValue(':tipo',  $this->tipo);
        return $sth->execute();
    }

    public function deletar(): bool
    {
        $sth = $this->pdo->prepare("DELETE FROM usuarios WHERE id = :id");
        $sth->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $sth->execute();
    }

    public function contarAdmins(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 'admin'")->fetchColumn();
    }

    public function emailExiste(string $email, ?int $ignorarId = null): bool
    {
        $sth = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = :email AND id <> :id");
        $sth->bindValue(':email', mb_strtolower($email));
        $sth->bindValue(':id', $ignorarId ?? 0, PDO::PARAM_INT);
        $sth->execute();
        return (bool) $sth->fetch();
    }
}
