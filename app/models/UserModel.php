<?php
namespace App\Models;
use App\Core\Model;

class UserModel extends Model{
    private $userModel = 'UserModel';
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
    public function me(){
        return $_SESSION['user_id'];
    }
    public function getUser($id){
        $data = $this->find($id);
        return $data;
    }
}