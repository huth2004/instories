<?php
class AccountModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function tableFill()
    {
        return 'accounts';
    }
    public function fieldFill()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'account_id';
    }
    public function all(){
        return $this->table($this->tableFill())
        ->select($this->fieldFill())
        ->get();
    }
    public function insertAcc($data){
        return $this->table($this->tableFill())
        ->insert($data)
        ->execute();
    }
    public function updateAcc($data){
        return $this->table($this->tableFill())
        ->update($data)
        ->where($this->primaryKey(), '=', $data[$this->primaryKey()])
        ->execute();
    }
    public function deleteAcc($id){
        return $this->table($this->tableFill())->delete()
        ->where($this->primaryKey(), '=', $id)
        ->execute();
    }
    public function del(){
        return $this->table($this->tableFill())->delete()
        ->where($this->primaryKey(), '>', 2)
        ->Where($this->primaryKey(), '<', 5)
        ->execute();
    }

}