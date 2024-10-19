<?php

use App\Core\Model;

class HomeModel extends Model{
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
}