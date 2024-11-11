<?php
namespace App\Controllers;
use App\Core\Controller;
class Profile extends Controller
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
    public function index($profile_id = '')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userService->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendService->getFriendList($profile_id);
        $this->data['posts'] = $this->postService->getProfilePost($_SESSION['user_id'], $profile_id);
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/index', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function about($profile_id = '')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userService->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendService->getFriendList($profile_id);
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/about', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function friend($profile_id = '')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userService->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendService->getFriendList($profile_id);
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/friend', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function image($profile_id = '')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userService->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendService->getFriendList($profile_id);
        $this->data['posts'] = $this->postService->getProfilePost($_SESSION['user_id'], $profile_id, 'image');
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/image', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function video($profile_id = '')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userService->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendService->getFriendList($profile_id);
        $this->data['posts'] = $this->postService->getProfilePost($_SESSION['user_id'], $profile_id, 'video');
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/video', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function story($profile_id = '')
    {
        $storyService = $this->loadService('StoryService');
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $this->data['profile'] = $this->userService->getUser($profile_id);
        $this->data['status'] = $this->friendService->getStatus($_SESSION['user_id'], $profile_id);
        $this->data['friends'] = $this->friendService->getFriendList($profile_id);
        $this->data['stories'] = $storyService->getProfileStory($profile_id);
        if (!empty($this->data['profile'])) {
            $this->renderView('profile/story', $this->data);
        } else {
            $this->renderView('errors/404');
        }
    }
    public function cover()
    {
        $this->userService->uploadCover($_SESSION['user_id']);
    }
    public function avatar()
    {
        $this->userService->uploadAvatar($_SESSION['user_id']);
    }
    public function bio()
    {
        $this->userService->updateBio($_SESSION['user_id']);
    }
    public function saveQr(){
        $this->userService->saveQrCode($_SESSION['user_id']);
    }
    public function scanQr(){
        $this->userService->scanQrCode();
    }
}