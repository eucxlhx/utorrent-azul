<?php

/*
 * Controle de sessao.
 * Equipe (painel) e cliente (loja) ficam em chaves separadas da sessao,
 * entao um nao "vira" o outro.
 */
class Auth
{
    // ---------- equipe ----------

    public static function logarEquipe(array $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['equipe'] = [
            'id'   => (int) $usuario['id'],
            'nome' => $usuario['nome'],
            'tipo' => $usuario['tipo'],
        ];
    }

    public static function equipe(): ?array
    {
        return $_SESSION['equipe'] ?? null;
    }

    public static function ehAdmin(): bool
    {
        return (self::equipe()['tipo'] ?? '') === 'admin';
    }

    public static function exigirEquipe(): void
    {
        if (!self::equipe()) {
            $_SESSION['flash'] = ['tipo' => 'warning', 'msg' => 'Faça login para acessar o painel.'];
            header('Location: ' . url('admin/login'));
            exit;
        }
    }

    // gerente nao pode mexer em usuarios
    public static function exigirAdmin(): void
    {
        self::exigirEquipe();
        if (!self::ehAdmin()) {
            $_SESSION['flash'] = ['tipo' => 'danger', 'msg' => 'Somente administradores podem acessar essa área.'];
            header('Location: ' . url('admin'));
            exit;
        }
    }

    // ---------- cliente ----------

    public static function logarCliente(array $cliente): void
    {
        session_regenerate_id(true);
        $_SESSION['cliente'] = [
            'id'   => (int) $cliente['id'],
            'nome' => $cliente['nome'],
        ];
    }

    public static function cliente(): ?array
    {
        return $_SESSION['cliente'] ?? null;
    }

    public static function exigirCliente(): void
    {
        if (!self::cliente()) {
            $_SESSION['flash'] = ['tipo' => 'warning', 'msg' => 'Entre na sua conta para continuar.'];
            header('Location: ' . url('login'));
            exit;
        }
    }

    public static function sair(string $quem): void
    {
        unset($_SESSION[$quem]);
        session_regenerate_id(true);
    }
}
