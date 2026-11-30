<?php

// todos os models herdam daqui pra ter o $pdo
abstract class Model
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::conectar();
    }
}
