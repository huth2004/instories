<?php
namespace App\Models;

use App\Core\Model;

class CommentModel extends Model
{
    public function tableFill()
    {
        return 'comments';
    }

    public function fieldFill()
    {
        return '*';
    }

    public function primaryKey()
    {
        return 'comment_id';
    }

    public function addComment($user_id, $post_id, $content)
    {
        $status = $this->db
        ->table($this->tableFill())
        ->insert([
            'user_id' => $user_id,
            'post_id' => $post_id,
            'content' => $content
        ])
        ->execute();
        return $status;
    }

    public function removeComment($comment_id)
    {
        $status = $this->db
        ->table($this->tableFill())
        ->delete()
        ->where($this->primaryKey(), '=', $comment_id)
        ->execute();
        return $status;
    }

    public function getCommentForPost($post_id)
    {
        $data = $this->db
        ->table($this->tableFill())
        ->join('users', 'comments.user_id = users.user_id')
        ->select('comments.*, users.name as name, avatar as avatar')
        ->where('post_id', '=', $post_id)
        ->orderBy('created_at', 'DESC')
        ->get();
        return $data;
    }

    public function getCommentByUser($user_id)
    {
        $data = $this->db
        ->table($this->tableFill())
        ->select()
        ->where('user_id', '=', $user_id)
        ->orderBy('created_at', 'DESC')
        ->get();
        return $data;
    }

    public function getComment($comment_id)
    {
        $data = $this->db
        ->table($this->tableFill())
        ->select()
        ->where($this->primaryKey(), '=', $comment_id)
        ->first();
        return $data;
    }

    public function updateComment($comment_id, $new_content)
    {
        $status = $this->db
        ->table($this->tableFill())
        ->update([
            'content' => $new_content
        ])
        ->where($this->primaryKey(), '=', $comment_id)
        ->execute();
        return $status;
    }
}