<?php
namespace App\Models;
use App\Core\Model;
class StoryModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function tableFill()
    {
        return 'stories';
    }
    public function fieldFill()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'story_id';
    }
    public function getStory($story_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users', 'stories.user_id = users.user_id', )
            ->select('stories.*, users.name as author_name, users.avatar as author_avatar')
            ->where("stories.story_id", "=", $story_id)
            ->first();
        return $data;
    }
    public function getStories($user_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users', 'stories.user_id = users.user_id', )
            ->select('stories.*, users.name as author_name, users.avatar as author_avatar')
            ->where("stories.user_id", "=", $user_id)
            ->orderBy('stories.created_at', "DESC")
            ->get();
        return $data;
    }
    public function getStoriesNow($user_id)
    {
        $data = $this->db
            ->table($this->tableFill())
            ->join('users', 'stories.user_id = users.user_id', )
            ->select('stories.*, users.name as author_name, users.avatar as author_avatar')
            ->where("stories.user_id", "=", $user_id)
            ->and("", "", "", ' NOW() < DATE_ADD(stories.created_at, INTERVAL 24 HOUR)')
            ->orderBy('stories.created_at', "DESC")
            ->get();
        return $data;
    }
    public function addStory($data)
    {
        $this->db
            ->table($this->tableFill())
            ->insert($data)
            ->execute();
    }
}