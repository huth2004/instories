<?php
namespace App\Controllers;
use App\Core\Controller;
class Profile extends Controller
{
    private $userModel='UserModel', $postModel='PostModel', $friendModel='FriendModel';
    function __construct()
    {
        parent::__construct();
        $this->userModel = $this->loadModel($this->userModel);
        $this->postModel = $this->loadModel($this->postModel);
        $this->friendModel = $this->loadModel($this->friendModel);
    }
    public function index($id='')
    {
        $id = empty($id) ? $_SESSION['user_id'] : $id;
        $data['user'] = $this->userModel->getUser($id);
        $data['status'] = $this->friendModel->getStatus($_SESSION['user_id'], $id);
        $data['friends'] = $this->friendModel->getFriend($id);

        if(!empty($data['user'])){
            $this->renderView('profile/index', $data);
        }
        else{
            $this->renderView('errors/404');
        }
    }
}