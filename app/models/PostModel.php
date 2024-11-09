<?php
namespace App\Models;
use App\Core\Model;
use App\Services\FriendService;
class PostModel extends Model
{
    private $friendService;
    public function __construct()
    {
        parent::__construct();
        $this->friendService = new FriendService();
    }
    public function tableFill()
    {
        return 'posts';
    }
    public function fieldFill()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'post_id';
    }
    public function getPost($post_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users', 'posts.user_id = users.user_id', )
            ->select('posts.*, users.name as author_name, users.avatar as author_avatar')
            ->where($this->primaryKey(), '=', $post_id)
            ->first();
        return $data;
    }
    public function addPost($data)
    {
        $this->db
            ->table($this->tableFill())
            ->insert($data)
            ->execute();
    }
    public function getPublicPost()
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users', 'posts.user_id = users.user_id')
            ->select('posts.*, users.name as author_name, users.avatar as author_avatar')
            ->where('privacy', '=', 'public')
            ->orderBy('created_at', 'DESC')
            ->get();
        return $data;
    }

    public function getPosts($user_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users', 'posts.user_id = users.user_id')
            ->select('posts.*, users.name as author_name, users.avatar as author_avatar')
            ->where('posts.user_id', '=', $user_id)
            ->orderBy('created_at', 'DESC')
            ->get();
        return $data;
    }

    public function increaseView($post_id)
    {
        $views = $this->getViews($post_id);
        $status = $this->db
            ->table($this->tableFill())
            ->update(['views' => $views + 1])
            ->where($this->primaryKey(), '=', $post_id)
            ->execute();
        return $status;
    }
    public function getViews($post_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->select('views')
            ->where($this->primaryKey(), '=', $post_id)
            ->first();
        return $data['views'];
    }
}