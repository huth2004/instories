<?php
namespace App\Models;

use App\Core\Model;

class ShareModel extends Model
{
    public function tableFill()
    {
        return 'shares';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function primaryKey()
    {
        return 'share_id';
    }

    public function addShare($user_id, $post_id, $privacy = 'public')
    {
        $status = $this->db
            ->table($this->tableFill())
            ->insert([
                'user_id' => $user_id,
                'post_id' => $post_id,
                'privacy' => $privacy,
            ])
            ->execute();
        return $status;
    }

    public function removeShare($user_id, $post_id)
    {
        $this->db
            ->table($this->tableFill())
            ->delete()
            ->where('user_id', '=', $user_id)
            ->and('post_id', '=', $post_id)
            ->execute();
    }

    public function hasShared($user_id, $post_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select()
            ->where('user_id', '=', $user_id)
            ->and('post_id', '=', $post_id)
            ->first();
        return !empty($data);
    }

    public function getShareByUser($user_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select()
            ->where('user_id', '=', $user_id)
            ->get();
        return $data;
    }

    public function getShareForPost($post_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select()
            ->where('post_id', '=', $post_id)
            ->get();
        return $data;
    }

    public function getShares($user_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users' , 'users.user_id = shares.user_id')
            ->select('shares.*, users.name as author_name, users.avatar as author_avatar')
            ->where('shares.user_id','=', $user_id)
            ->get();
        return $data;
    }
    public function getPublicShare()
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users' , 'users.user_id = shares.user_id')
            ->select('shares.*, users.name as author_name, users.avatar as author_avatar')
            ->where('shares.privacy','=', 'public')
            ->get();
        return $data;
    }
}