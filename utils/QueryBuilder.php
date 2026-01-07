<?php

namespace Utils;

use Config\Database;

class QueryBuilder extends Database
{

    private string $table = '';
    private array $columns = ['*'];
    private string $query = '';
    private array $bindings = [];

    function select(string $table, array $columns = ['*'])
    {
        $this->table = $table;
        $this->columns = $columns;
        $cols = implode(",", $columns);
        $this->query = "SELECT {$cols} from {$table}";
        return $this;
    }
    private function validateOperator(string $operator): void
    {
        $allowed = ['=', '!=', '>', '<', '<=', '>=', 'LIKE'];

        if (!in_array($operator, $allowed, true)) {
            throw new \InvalidArgumentException("Símbolo não permitido");
        }
    }

    function where(string $column, string $symbol = '=', mixed $value)
    {
        $this->validateOperator($symbol);
        $this->query .= " WHERE $column $symbol ?";
        $this->bindings[] = $value;
        return $this;
    }
    function andWhere(string $column, string $symbol = '=', mixed  $value)
    {
        $this->validateOperator($symbol);

        $this->query .= " AND $column $symbol ?";
        $this->bindings[] = $value;

        return $this;
    }

    function get()
    {
        $sql = $this->query;
        $stmt = $this->prepare($sql);
        $stmt->execute($this->bindings);
        $this->reset();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    private function reset(): void
    {
        $this->query = '';
        $this->bindings = [];
        $this->columns = ['*'];
        $this->table = '';
    }
}
