<?php
namespace App\Models;
use App\Core\Model;

class FriendModel extends Model{
    public function __construct(){
        parent::__construct();
    }
    public function tableFill(){
        return 'friends';
    }
    public function fieldFill(){
        return '*';
    }
    public function primaryKey(){
        return 'user_id';
    }
    public function getFriend($id){
        $data = $this->db
        ->table($this->tableFill())
        ->join('users', 'users.user_id = friends.friend_id')
        ->select('users.*')
        ->where('friends.user_id', '=', $id)
        ->where('friends.status', '=', 'accepted')
        ->get();
        return $data;
    }
    public function getStatus($user_id, $friend_id){
        $data = $this->db
        ->table($this->tableFill())
        ->select('status')
        ->where('user_id', '=', $user_id)
        ->where('friend_id', '=', $friend_id)
        ->first();
        return $data['status']??'none';
    }
}