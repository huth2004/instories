<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
class Home extends Controller
{
    public $userModel = 'UserModel', $friendModel = 'FriendModel';
    private $postService = 'PostService', $storyService = "StoryService";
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

        $post_filter = ['proposal' => 'all', 'category' => 'newest', 'type' => 'all'];
        $_SESSION['post_filter'] = $_SESSION['post_filter'] ?? $post_filter;
        $_SESSION['post_recent'] = $_SESSION['post_recent'] ?? [];
        $_SESSION['story_recent'] = $_SESSION['story_recent']?? [];

        $this->userModel = $this->loadModel($this->userModel);
        $this->friendModel = $this->loadModel($this->friendModel);
        $this->postService = $this->loadService($this->postService);
        $this->storyService = $this->loadService($this->storyService);
    }
    function index()
    {
        $this->data['stories'] = $this->storyService->getStoriesNow($_SESSION['user_id'], $_SESSION['story_recent']);
        $this->data['posts'] = $this->postService->getFeed($_SESSION['user_id'], $_SESSION['post_filter'], $_SESSION['post_recent']);
        $this->renderView('home/index', $this->data);
    }
    function search()
    {
        $request = new Request();
        $name = $request->getValue('name');
        if ($request->isAjax()) {
            $_SESSION['search_query'] = $name;
        } else {
            $this->data['results'] = $this->userService->searchUser($name);
        }
        $this->renderView('home/search', $this->data);
    }

    function result($action = '')
    {
        $request = new Request();
        if (!$request->isAjax()) {
            redirect('/home/search');
        }
        $user_id = $request->getValue('user_id');
        switch ($action) {
            case 'select':
                $user = $this->userModel->getUser($user_id);
                if (!empty($user)) {
                    if (!isset($_SESSION['search_recent'])) {
                        $_SESSION['search_recent'] = [];
                    }
                    array_unshift($_SESSION['search_recent'], $user_id);
                }
                break;
            case 'add':
                $user = $this->userModel->getUser($user_id);
                if (!empty($user)) {
                    if (!isset($_SESSION['search_recent'])) {
                        $_SESSION['search_recent'] = [];
                    }
                    if (!isset($_SESSION['search_fav'])) {
                        $_SESSION['search_fav'] = [];
                    }
                    array_unshift($_SESSION['search_recent'], $user_id);
                    array_unshift($_SESSION['search_fav'], $user_id);
                }
                break;
            case 'delete':
                if (($key = array_search($user_id, $_SESSION['search_recent'])) !== false) {
                    unset($_SESSION['search_recent'][$key]);
                }
                if (($key = array_search($user_id, $_SESSION['search_fav'])) !== false) {
                    unset($_SESSION['search_fav'][$key]);
                }
                break;
            default:
                redirect('/profile/' . $user_id);
                break;
        }
    }
    function filter()
    {
        $request = new Request();
        if ($request->isGet()) {
            $proposal = $request->getValue('proposal');
            $category = $request->getValue('category');
            $type = $request->getValue('type');
            $_SESSION['post_filter']['proposal'] = $proposal;
            $_SESSION['post_filter']['category'] = $category;
            $_SESSION['post_filter']['type'] = $type;
        }
        redirect('/home');
    }
}
