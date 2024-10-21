<?php
namespace App\Models;
use App\Core\Model;
class PostModel extends Model{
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
}