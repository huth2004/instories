<?php
abstract class Model extends Database{
    protected $db;
    public function __construct()
    {
        $this->db = new Database();
    }

    abstract public function tableFill();
    abstract public function fieldFill();

    public function get()
    {
        $tableName = $this->tableFill();
        $field = $this->fieldFill();
        $sql = "SELECT $field FROM $tableName";
        $query = $this->db->query($sql);
        if (!empty($query))
            return $query->fetchAll(PDO::FETCH_ASSOC);
        return false;
    }

    public function first()
    {
        $tableName = $this->tableFill();
        $field = $this->fieldFill();
        $sql = "SELECT $field FROM $tableName";
        $query = $this->db->query($sql);
        if (!empty($query))
            return $query->fetch(PDO::FETCH_ASSOC);
        return false;
    }
}