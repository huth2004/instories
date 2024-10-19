<?php

use App\Core\Model;

class UserModel extends Model{
    public function __construct(){
        parent::__construct();
    }
    public function tableFill(){
        return 'users';
    }
    public function fieldFill(){
        return '*';
    }
    public function primaryKey(){
        return 'user_id';
    }    
}