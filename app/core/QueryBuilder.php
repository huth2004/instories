<?php
namespace App\Core;
use PDO;
trait QueryBuilder{
    public $tableName='';
    public $selectField ='*';
    public $innerJoin= '';
    public $where='';
    public $operator='';
    public $limit='';
    public $orderBy= '';
    public $data=[];

    public function table($tableName){
        $this->tableName=$tableName;
        return $this;
    }
    public function select($field='*'){
        $this->selectField=$field;
        return $this;
    }
    public function insert($data){
        $tableName=$this->tableName;
        $insertStatus = $this->insertData($tableName,$data);
        return $insertStatus;
    }
    public function update($data){
        $tableName=$this->tableName;
        $updateStatus = $this->updateData($tableName,$data,$this->where);
        return $updateStatus;
    }
    public function delete(){
        $tableName=$this->tableName;
        $deleteStatus = $this->deleteData($tableName,$this->where);
        return $deleteStatus;
    }
    public function join($tableName,$relationship){
        $this->innerJoin.='INNER JOIN '.$tableName.' ON '.$relationship.' ';
        return $this;
    }
    public function where($field,$compare,$value){
        if(empty($this->where)){
            $this->operator= ' WHERE ';
        }
        else{
            $this->operator = ' AND ';
        }
        if($value==$field){
            $this->where .= "$this->operator $field $compare $value";
        }
        else{
            $param = generateUniqueVariableName($field);
            $this->where .= "$this->operator $field $compare :$param";
            $this->data[$param]=$value;
        }
        return $this;
    }
    public function orWhere($field,$compare,$value){
        if(empty($this->where)){
            $this->operator = ' WHERE ';
        }
        else{
            $this->operator = ' OR ';
        }
        if($value==$field){
            $this->where .= "$this->operator $field $compare $value";
        }
        else{
            $param = generateUniqueVariableName($field);
            $this->where .= "$this->operator $field $compare :$param";
            $this->data[$param]=$value;
        }
        return $this;
    }
    public function whereLike($field,$value){
        if(empty($this->where)){
            $this->operator = ' WHERE ';
        }
        else{
            $this->operator = ' AND ';
        }
        $param = generateUniqueVariableName($field);
        $this->where .= "$this->operator $field LIKE '%:$param%'";
        $this->data[$param]=$value;
        return $this;
    }
    public function limit($number, $offset=0){
        $this->limit='LIMIT '.$offset.', '.$number;
        return $this;
    }
    public function orderBy($field_type){
        $fieldArr = array_filter(explode(',', $field_type));
        if(!empty($fieldArr)&&count($fieldArr)>=2){
            $this->orderBy='ORDER BY '.implode(', ',$fieldArr);
        } else {
            $fieldArr = array_filter(explode(' ', $field_type));
            if(!empty($fieldArr)&&count($fieldArr)==2){
                $this->orderBy='ORDER BY '.$field_type;
            }
            else{
                $this->orderBy='ORDER BY '.$field_type.' ASC';
            }
        }
        return $this;
    }
    public function get(){
        $sqlQuery="SELECT $this->selectField FROM $this->tableName $this->innerJoin $this->where $this->orderBy $this->limit";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function first(){
        $sqlQuery= "SELECT $this->selectField FROM $this->tableName $this->innerJoin $this->where $this->orderBy $this->limit";
        $sqlQuery=trim($sqlQuery);
        
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    function count(){
        $sqlQuery="SELECT COUNT(*) as count FROM $this->tableName $this->innerJoin $this->where";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    function count_distinct($field){
        $sqlQuery="SELECT COUNT(DISTINCT $field) as count FROM $this->tableName $this->innerJoin $this->where";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    function sum($field){
        $sqlQuery="SELECT SUM($field) as sum FROM $this->tableName $this->innerJoin $this->where";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    function avg($field){
        $sqlQuery="SELECT AVG($field) as avg FROM $this->tableName $this->innerJoin $this->where";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    function max($field){
        $sqlQuery="SELECT MAX($field) as max FROM $this->tableName $this->innerJoin $this->where";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    function min($field){
        $sqlQuery="SELECT MIN($field) as min FROM $this->tableName $this->innerJoin $this->where";
        $sqlQuery=trim($sqlQuery);
        $query = $this->query($sqlQuery, $this->data);
        
        $this->resetQuery();

        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function resetQuery(){
        $this->tableName='';
        $this->where='';
        $this->operator='';
        $this->selectField= '';
        $this->limit= '';
        $this->orderBy= '';
        $this->innerJoin= '';
        $this->data=[];
    }
}