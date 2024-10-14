<?php
class UserModel extends Model{
    public function tableFill(){
        return 'users';
    }
    public function fieldFill(){
        return 'user_id, name, avatar, cover, gender, birth, address, bio, role, created_at';
    }
    public function primaryKey(){
        return 'user_id';
    }
    
}