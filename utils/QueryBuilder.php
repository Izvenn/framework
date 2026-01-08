<?php

namespace Utils;

use Config\Database;

class QueryBuilder extends Database
{

    private string $table = '';
    private array $columns = ['*'];
    private string $query = '';
    private array $bindings = [];
    private bool $hasWhere = false;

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
            $this->reset();
            throw new \InvalidArgumentException("Símbolo não permitido");
        }
    }

    function where(string $column, mixed $value, string $operator = '=')
    {
        $this->validateOperator($operator);
        $this->hasWhere = true;

        $this->query .= " WHERE $column $operator ?";
        $this->bindings[] = $value;
        return $this;
    }
    function andWhere(string $column, mixed $value, string $operator = '=')
    {
        if ($this->hasWhere == false) {
            $this->reset();
            throw new \LogicException('Necessario inserir where primeiro');
        }
        $this->validateOperator($operator);

        $this->query .= " AND $column $operator ?";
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
        $this->hasWhere = false;
    }

    function update(string $table, array $columns, array $value)
    {
        $this->columns = $columns;
        $set = implode(',', array_map(fn($n) => $n = "$n = ?", $columns));
        $this->query = "UPDATE {$table} SET {$set}";
        $this->bindings = $value;
        return $this;
    }

    function execute()
    {
        $sql = $this->query;

        $stmt = $this->prepare($sql);
        $stmt->execute($this->bindings);
        $this->reset();
        return $stmt->rowCount();
    }

    function delete(string $table)
    {
        $this->query = "DELETE FROM {$table}";
        return $this;
    }

    function insert(string $table, array $columns, array $values)
    {

        $cols = implode(',', $columns);
        $placeholders = array_map(fn($v) => '?', $values);
        $formatPlaceholders = implode(',', $placeholders);
        $this->query = "INSERT INTO {$table}({$cols}) VALUES({$formatPlaceholders})";
        $this->bindings = $values;
        return $this;
    }
}
