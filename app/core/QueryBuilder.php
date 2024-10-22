<?php

namespace App\Core;
use PDO;

trait QueryBuilder
{
    public $tableName = '';
    public $option = '';
    public $selectField = '*';
    public $innerJoin = '';
    public $where = '';
    public $operator = '';
    public $limit = '';
    public $orderBy = '';
    public $params = [];
    public $sqlQuery = '';
    public function table($tableName)
    {
        $this->tableName = $tableName;
        return $this;
    }
    public function select($field = '*')
    {
        $this->option = 'SELECT';
        $this->selectField = $field;
        return $this;
    }
    public function insert($data)
    {
        $this->option = 'INSERT';
        $this->params = $data;
        return $this;
    }
    public function update($data)
    {
        $this->option = 'UPDATE';
        $this->params = $data;
        return $this;
    }
    public function delete()
    {
        $this->option = 'DELETE';
        return $this;
    }
    public function join($tableName, $relationship)
    {
        $this->innerJoin .= 'INNER JOIN ' . $tableName . ' ON ' . $relationship . ' ';
        return $this;
    }
    public function where($field, $compare, $value)
    {
        if (empty($this->where)) {
            $this->operator = ' WHERE ';
        } else {
            $this->operator = ' AND ';
        }
        if ($value == $field) {
            $this->where .= "$this->operator $field $compare $value";
        } else {
            $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($field));
            $this->where .= "$this->operator $field $compare :$param";
            $this->params[$param] = $value;
        }
        return $this;
    }
    public function orWhere($field, $compare, $value)
    {
        if (empty($this->where)) {
            $this->operator = ' WHERE ';
        } else {
            $this->operator = ' OR ';
        }
        if ($value == $field) {
            $this->where .= "$this->operator $field $compare $value";
        } else {
            $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($field));
            $this->where .= "$this->operator $field $compare :$param";
            $this->params[$param] = $value;
        }
        return $this;
    }
    public function whereLike($field, $value)
    {
        if (empty($this->where)) {
            $this->operator = ' WHERE ';
        } else {
            $this->operator = ' AND ';
        }
        $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($field));
        $this->where .= "$this->operator $field LIKE '%:$param%'";
        $this->params[$param] = $value;
        return $this;
    }
    public function limit($number, $offset = 0)
    {
        $param_number = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($number));
        $param_offset = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($offset));
        $this->limit = "LIMIT :$param_number , :$param_offset";
        $this->params[$param_number] = $number;
        $this->params[$param_offset] = $offset;
        return $this;
    }
    public function orderBy($field_type)
    {
        $fieldArr = array_filter(explode(',', $field_type));
        if (!empty($fieldArr) && count($fieldArr) >= 2) {
            $this->orderBy = 'ORDER BY ' . implode(', ', $fieldArr);
        } else {
            $fieldArr = array_filter(explode(' ', $field_type));
            if (!empty($fieldArr) && count($fieldArr) == 2) {
                $this->orderBy = 'ORDER BY ' . $field_type;
            } else {
                $this->orderBy = 'ORDER BY ' . $field_type . ' ASC';
            }
        }
        return $this;
    }
    public function buildQuery()
    {
        switch ($this->option) {
            case 'SELECT':
                $query = "SELECT $this->selectField FROM $this->tableName $this->innerJoin $this->where $this->orderBy $this->limit";
                break;
            case 'INSERT':
                $fieldStr = '';
                $valueStr = '';
                foreach ($this->params as $key => $value) {
                    $fieldStr .= $key . ',';
                    //SQL Injection prevention
                    $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($key));
                    $valueStr .= ":$param,";
                    $this->params[$param] = $value;
                    unset($this->params[$key]);
                }
                $fieldStr = rtrim($fieldStr, ",");
                $valueStr = rtrim($valueStr, ",");
                $query = "INSERT INTO $this->tableName ($fieldStr) VALUES ($valueStr)";
                break;
            case 'UPDATE':
                $updateStr = '';
                foreach ($this->params as $key => $value) {
                    //SQL Injection prevention
                    $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($key));
                    $updateStr .= "$key=:$param,";
                    $this->params[$param] = $value;
                    unset($this->params[$key]);
                }
                $updateStr = rtrim($updateStr, ",");
                $query = "UPDATE $this->tableName SET $updateStr $this->where";
                break;
            case 'DELETE':
                $query = "DELETE FROM $this->tableName $this->where";
                break;
        }
        
        $this->sqlQuery = trim($query);
        return $this;
    }
    public function execute()
    {
        $this->buildQuery();
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        return $query;
    }
    public function get()
    {
        $this->buildQuery();
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        if (!empty($query)) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function first()
    {
        $this->buildQuery();
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        if (!empty($query)) {
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function resetQuery()
    {
        $this->tableName = '';
        $this->option = '';
        $this->where = '';
        $this->operator = '';
        $this->selectField = '';
        $this->limit = '';
        $this->orderBy = '';
        $this->innerJoin = '';
        $this->sqlQuery = '';
        $this->params = [];
    }
}