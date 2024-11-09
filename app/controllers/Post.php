<?php
namespace App\Controllers;
use App\Core\Controller;
class Post extends Controller
{
    private $postModel = 'PostModel';
    function __construct()
    {
        if (!isLogin()) {
            redirect('/login');
        }
        parent::__construct();
        $this->postModel = $this->loadModel($this->postModel);
        $this->loadAllData();
    }
    public function index($post_id = '')
    {
        if (empty($post_id)) {
            redirect('/home');
        }

        $this->data['post'] = $this->postService->getPost($_SESSION['user_id'], $post_id);
        if (empty($this->data['post'])) {
           
            $this->renderView('errors/404');
        }
        
        $this->renderView('post/index', $this->data);
    }
    public function upload()
    {
        $this->postService->upload($_SESSION['user_id']);
    }
    public function likePost()
    {
        $this->postService->likePost($_SESSION['user_id']);
    }
    public function commentPost()
    {
        $this->postService->commentPost($_SESSION['user_id']);
    }
    public function editComment()
    {
        $this->postService->editComment($_SESSION['user_id']);
    }
    public function removeComment()
    {
        $this->postService->removeComment($_SESSION['user_id']);
    }
    public function sharePost()
    {
        $this->postService->sharePost($_SESSION['user_id']);
    }
    public function viewPost()
    {
        $_SESSION['view_recent'] = $_SESSION['view_recent'] ?? [];
        $post_id = $this->postService->viewPost($_SESSION['user_id'], $_SESSION['view_recent']);
        if (!empty($post_id)) {
            array_unshift($_SESSION['view_recent'], $post_id);
        }
    }
    public function showShare()
    {
        $data = $this->postService->getShares($_SESSION['user_id']);
        var_dump($data);
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }
}