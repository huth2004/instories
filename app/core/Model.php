<?php
namespace App\Core;
use PDO;
abstract class Model extends Database{
    public function __construct()
    {
        parent::__construct();
    }
    abstract function tableFill();
    abstract function fieldFill();
    abstract function primaryKey();
    public function all(){
        $tableName = $this->tableFill();
        $fieldSelect = $this->fieldFill();
        if(empty($fieldSelect)){
            $fieldSelect='*';
        }
        $sql="SELECT $fieldSelect FROM $tableName";
        $query=$this->query($sql);
        if(!empty($query)){
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return false;
    }
    public function find($id){
        $tableName = $this->tableFill();
        $fieldSelect = $this->fieldFill();
        $primaryKey = $this->primaryKey();
        if(empty($fieldSelect)){
            $fieldSelect='*';
        }
        $sql="SELECT $fieldSelect FROM $tableName WHERE $primaryKey=':id'";
        $query=$this->query($sql,['id'=>$id]);
        if(!empty($query)){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }
}