<?php
namespace App\Controllers;
use App\Core\Controller;
class Like extends Controller
{
    function __construct()
    {
        if (!isLogin()) {
            redirect('/login');
        }
        parent::__construct();
        $this->loadAllData();
    }
    public function index()
    {
        $user_id = $_SESSION['user_id'];
        $this->data['posts'] = $this->postService->getLikes($user_id); 
        $this->renderView("like/index", $this->data);
    }
}