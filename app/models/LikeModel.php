<?php
namespace App\Models;

use App\Core\Model;

class LikeModel extends Model
{
    public function tableFill()
    {
        return 'likes';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function primaryKey()
    {
        return 'like_id';
    }

    public function addLike($user_id, $post_id)
    {
        $status = $this->db
            ->table($this->tableFill())
            ->insert([
                'user_id' => $user_id,
                'post_id' => $post_id
            ])
            ->execute();
        return $status;
    }

    public function removeLike($user_id, $post_id)
    {
        $status = $this->db
            ->table($this->tableFill())
            ->delete()
            ->where('user_id', '=', $user_id)
            ->and('post_id', '=', $post_id)
            ->execute();
        return $status;
    }

    public function hasLiked($user_id, $post_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select()
            ->where('user_id', '=', $user_id)
            ->and('post_id', '=', $post_id)
            ->first();
        return !empty($data);
    }
    public function getLikeByUser($user_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select()
            ->where('user_id', '=', $user_id)
            ->get();
        return $data;
    }

    public function getLikeForPost($post_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select()
            ->where('post_id', '=', $post_id)
            ->get();
        return $data;
    }
}