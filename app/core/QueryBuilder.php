<?php

namespace App\Core;
use PDO;

trait QueryBuilder
{
    public $tableName = '';
    public $join = '';
    public $where = '';
    public $limit = '';
    public $orderBy = '';
    public $groupBy = '';
    public $having = '';
    public $sqlQuery = '';
    public $params = [];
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
        foreach ($data as $field => $value) {
            //SQL Injection prevention
            $fieldStr .= $field . ',';
            $param = $this->createParam($field);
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
        foreach ($data as $fỉeld => $value) {
            //SQL Injection prevention
            $param = $this->createParam($fỉeld);
            $updateStr .= "$fỉeld=:$param,";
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
    public function join($tableName, $relationship, $type = 'INNER')
    {
        $this->join .= "$type JOIN $tableName ON $relationship ";
        return $this;
    }
    public function groupStart()
    {
        if (empty($this->where)) {
            $this->where .= ' WHERE ( ';
        } else {
            $this->where .= " ( ";
        }
        return $this;
    }
    public function groupEnd()
    {
        $this->where .= ' ) ';
        return $this;
    }
    public function andGroup()
    {
        $this->where .= ' AND ';
        $this->groupStart();
        return $this;
    }
    public function orGroup()
    {
        $this->where .= ' OR ';
        $this->groupStart();
        return $this;
    }
    public function where($field, $compare, $value, $function = '')
    {
        if (empty($this->where)) {
            $this->where .= ' WHERE ';
        } else {
            $this->where .= ' ';
        }

        if (empty($field) && !empty($function)) {
            $this->where .= "$function";
        } else {
            if ($value == $field) {
                $field = empty($function) ? $field : $function;
                $this->where .= "$field $compare $field";
            } else {
                $param = $this->createParam($field);
                $field = empty($function) ? $field : $function;
                $this->where .= "$field $compare :$param";
                $this->params[$param] = $value;
            }
        }
        return $this;
    }
    public function and($field, $compare, $value, $function = '')
    {
        $this->where .= ' AND ';
        $this->where($field, $compare, $value, $function);
        return $this;
    }
    public function or($field, $compare, $value, $function = '')
    {
        $this->where .= ' OR ';
        $this->where($field, $compare, $value, $function);
        return $this;
    }
    public function limit($number, $offset = 0)
    {
        $param_number = $this->createParam($number);
        $param_offset = $this->createParam($offset);
        $this->limit = "LIMIT :$param_number , :$param_offset";
        $this->params[$param_number] = $number;
        $this->params[$param_offset] = $offset;
        return $this;
    }
    public function orderBy($field, $order = 'ASC')
    {
        if (empty($this->orderBy)) {
            $this->orderBy = 'ORDER BY ';
        } else {
            $this->orderBy .= ', ';
        }
        $this->orderBy .= "$field $order";
        return $this;
    }
    public function groupBy($field)
    {
        $this->groupBy = "GROUP BY $field";
        return $this;
    }
    public function having($field, $compare, $value)
    {
        if (empty($this->groupBy)) {
            return $this;
        }
        $param = $this->createParam($field);
        $this->having .= " HAVING $field $compare :$param";
        $this->params[$param] = $value;
        return $this;
    }
    public function execute()
    {
        $this->sqlQuery = "$this->sqlQuery $this->join $this->where";
        // echo $this->sqlQuery;
        // echo '<br>';
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        return $query;
    }
    public function first()
    {
        $this->sqlQuery = "$this->sqlQuery $this->join $this->where $this->orderBy";
        // echo $this->sqlQuery;
        // echo '<br>';
        $query = $this->query($this->sqlQuery, $this->params);
        $this->resetQuery();
        if (!empty($query)) {
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function get()
    {
        $this->sqlQuery = "$this->sqlQuery $this->join $this->where $this->orderBy $this->limit";
        // echo $this->sqlQuery;
        // echo '<br>';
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
        $this->limit = '';
        $this->orderBy = '';
        $this->join = '';
        $this->sqlQuery = '';
        $this->groupBy = '';
        $this->having = '';
        $this->params = [];
    }
    public function createParam($field)
    {
        //Filter class name from field before creating param
        $fieldArr = explode('.', $field);
        $field = end($fieldArr);
        return uniqid($field);
    }
}