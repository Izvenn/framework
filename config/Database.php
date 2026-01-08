<?php

namespace Config;

class Database extends \PDO
{
    private string $user = 'usuario';
    private string $pass = 'senha';

    public function __construct()
    {
        try {
            parent::__construct(
                'pgsql:host=localhost;dbname=teste',
                $this->user,
                $this->pass,
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
                ]
            );
        } catch (\PDOException $e) {
            throw new \RuntimeException(
                "Erro ao conectar ao banco de dados",
                0,
                $e
            );
        }
    }
}
