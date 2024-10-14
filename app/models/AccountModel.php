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
}