<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
class Profile extends Controller
{
    private $userModel = 'UserModel', $friendModel = 'FriendModel', $postModel = 'PostModel';
    function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            redirect('/login');
        }
        parent::__construct();
        $this->loadAllData();
        $this->userModel = $this->loadModel($this->userModel);
        $this->postModel = $this->loadModel($this->postModel);
        $this->friendModel = $this->loadModel($this->friendModel);
    }
    public function index($profile_id = '')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userModel->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendModel->getFriendList($profile_id);
        $this->data['posts'] = $this->postService->getProfilePost($_SESSION['user_id'], $profile_id);
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/index', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function avatar()
    {
        $this->userService->uploadAvatar($_SESSION['user_id']);
    }
    public function cover()
    {
        $this->userService->uploadCover($_SESSION['user_id']);
    }
}