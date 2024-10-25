<?php

namespace App\Core;
use PDO;

trait QueryBuilder
{
    public $tableName = '';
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
        $this->sqlQuery = "SELECT $field FROM $this->tableName";
        return $this;
    }
    public function insert($data)
    {
        $fieldStr = '';
        $valueStr = '';
        foreach ($data as $key => $value) {
            $fieldStr .= $key . ',';
            //SQL Injection prevention
            $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($key));
            $valueStr .= ":$param,";
            $this->params[$param] = $value;
        }
        $fieldStr = rtrim($fieldStr, ",");
        $valueStr = rtrim($valueStr, ",");

        $this->sqlQuery = "INSERT INTO $this->tableName ($fieldStr) VALUES ($valueStr)";
        return $this;
    }
    public function update($data)
    {
        $updateStr = '';
        foreach ($data as $key => $value) {
            //SQL Injection prevention
            $param = preg_replace('/[^a-zA-Z0-9]/', '', uniqid($key));
            $updateStr .= "$key=:$param,";
            $this->params[$param] = $value;
        }
        $updateStr = rtrim($updateStr, ",");

        $this->sqlQuery = "UPDATE $this->tableName SET $updateStr";
        return $this;
    }
    public function delete()
    {
        $this->sqlQuery = "DELETE FROM $this->tableName";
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
        $this->where .= "$this->operator $field LIKE :$param";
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
    public function execute()
    {
        $this->sqlQuery = "$this->sqlQuery $this->innerJoin $this->where";
        echo $this->sqlQuery;
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        return $query;
    }
    public function first()
    {
        $this->sqlQuery = "$this->sqlQuery $this->innerJoin $this->where $this->orderBy";
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        if (!empty($query)) {
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function get()
    {
        $this->sqlQuery = "$this->sqlQuery $this->innerJoin $this->where $this->orderBy $this->limit";
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        if (!empty($query)) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function resetQuery()
    {
        $this->tableName = '';
        $this->where = '';
        $this->operator = '';
        $this->limit = '';
        $this->orderBy = '';
        $this->innerJoin = '';
        $this->sqlQuery = '';
        $this->params = [];
    }
}