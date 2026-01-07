<?php

namespace Config;

class Database extends \PDO
{
    private string $user = 'postgres';
    private string $pass = '151220';

    public function __construct()
    {
        try {
            parent::__construct(
                'pgsql:host=localhost;dbname=crud',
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
