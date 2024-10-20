<?php

namespace App\Core;

abstract class Model extends Database{
    protected $db;
    public function __construct()
    {
        $this->db = new Database((new Config())->get('database'));
    }
    abstract function tableFill();
    abstract function fieldFill();
    abstract function primaryKey();
    public function all(){
        $tableName = $this->tableFill();
        $fieldSelect = $this->fieldFill();
        $data = $this->db->table(  $tableName)->select($fieldSelect)->get();
        return $data;
    }
    public function find($id){
        $tableName = $this->tableFill();
        $fieldSelect = $this->fieldFill();
        $primaryKey = $this->primaryKey();
        $data = $this->db
        ->table($tableName)
        ->select()
        ->where($primaryKey, "=", $id)
        ->first();
        return $data;
    }
}