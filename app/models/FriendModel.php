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
    public function getFriendList($user_id){
        $data = $this->db
        ->table($this->tableFill())
        ->join('users', 'users.user_id = friends.friend_id')
        ->select('users.*')
        ->where('friends.user_id', '=', $user_id)
        ->and('friends.status', '=', 'accepted')
        ->get();
        return $data;
    }
    public function getStatus($user_id, $friend_id){
        $data = $this->db
        ->table($this->tableFill())
        ->select('status')
        ->where('user_id', '=', $user_id)
        ->and('friend_id', '=', $friend_id)
        ->first();
        return $data['status']??null;
    }
    public function addFriend($user_id, $friend_id, $status){
        $this->db
        ->table($this->tableFill())
        ->insert([
            'user_id' => $user_id,
            'friend_id' => $friend_id,
            'status' => $status
        ])->execute();
    }
    public function updateFriend($user_id, $friend_id, $status){
        $this->db
        ->table($this->tableFill())
        ->update([
            'status' => $status
        ])
        ->where('user_id', '=', $user_id)
        ->and('friend_id', '=', $friend_id)
        ->execute();
    }
    public function removeFriend($user_id, $friend_id){
        $this->db
        ->table($this->tableFill())
        ->delete()
        ->where('user_id', '=', $user_id)
        ->and('friend_id', '=', $friend_id)
        ->execute();
    }
    public function getInvite($user_id){
        $data = $this->db
        ->table($this->tableFill())
        ->join('users', 'users.user_id = friends.friend_id')
        ->select('users.*')
        ->where('friends.user_id', '=', $user_id)
        ->and('friends.status', '=', 'received')
        ->get();
        return $data;
    }

}