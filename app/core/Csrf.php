<?php

/*
 * Protecao contra CSRF: cada sessao recebe um token aleatorio que vai
 * escondido em todos os formularios. Se o POST chegar sem o token certo
 * ele e recusado (index.php faz essa checagem).
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // campo pronto pra colocar dentro do <form>
    public static function campo(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function validar(string $token): bool
    {
        return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
