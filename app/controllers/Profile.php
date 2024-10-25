<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
class Profile extends Controller
{
    private $userModel='UserModel', $postModel='PostModel', $friendModel='FriendModel';
    private $friendService='FriendService';
    function __construct()
    {
        if(!isset($_SESSION['user_id'])){
            redirect('/login');
        }
        parent::__construct();
        $this->userModel = $this->loadModel($this->userModel);
        $this->postModel = $this->loadModel($this->postModel);
        $this->friendModel = $this->loadModel($this->friendModel);
        $this->friendService = $this->loadService($this->friendService);
    }
    public function index($profile_id='')
    {
        $profile_id = empty($profile_id) ? $_SESSION['user_id'] : $profile_id;
        $data['profile'] = $this->userModel->getUser($profile_id);
        $data['status'] = $this->friendService->getStatus($_SESSION['user_id'],$profile_id);
        $data['friends'] = $this->friendModel->getFriend($profile_id);
        if(!empty($data['profile'])){
            $this->renderView('profile/index', $data);
        }else{
            $this->renderView('errors/404');
        }
    }
}