<?php
namespace App\Controllers;
use App\Core\Controller;
class Like extends Controller
{
    private $postService = 'PostService';
    function __construct()
    {
        if (!isLogin()) {
            $mustLogin = "Vui lòng đăng nhập vào tài khoản";
            redirect('/login', [
                'mustLogin' => $mustLogin
            ]);
        }
        parent::__construct();
        $this->getShareData();

        $this->postService = $this->loadService($this->postService);
    }
    public function index()
    {
        $user_id = $_SESSION['user_id'];
        $this->data['posts'] = $this->postService->getLikes($user_id); 
        $this->renderView("like/index", $this->data);
    }
}