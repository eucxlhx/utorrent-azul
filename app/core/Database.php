<?php

// Conexao com o MySQL usando PDO (uma conexao so para a requisicao inteira)
class Database
{
    private static ?PDO $pdo = null;

    public static function conectar(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                    DB_USER,
                    DB_PASS,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die('<div style="font-family:sans-serif;padding:30px;background:#1a1a2e;color:#ef4444;text-align:center;">
                    <h2>Erro de Conexão</h2>
                    <p>' . $e->getMessage() . '</p>
                    <p>Verifique se o MySQL do XAMPP está rodando e se o banco <strong>' . DB_NAME . '</strong> foi importado.</p>
                </div>');
            }
        }
        return self::$pdo;
    }
}
