<?php
namespace App\Models;
use App\Core\Model;
use PDO;

class SettingModel extends Model{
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
    
    public function getUser($user_id = '')
    {
      $row = $this->find($user_id);
      return $row;
    }

    public function get($user_id = '')
    {
        // $row = $this->db->table('users')
        // ->join('accounts', 'users.account_id = accounts.account_id')
        // ->select()->where('users.user_id', '=', $user_id)->first();
        $row = $this->db->query("SELECT * FROM users INNER JOIN accounts ON 
        users.account_id = accounts.account_id WHERE users.user_id = :user_id", ['user_id' => $user_id])
        ->fetch(PDO::FETCH_ASSOC);
        return $row;
    }
}