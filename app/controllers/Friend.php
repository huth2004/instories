<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
class Friend extends Controller
{
    private $userModel='UserModel', $friendModel='FriendModel';
    public function __construct()
    {
        parent::__construct();
        $this->friendModel = $this->loadModel($this->friendModel);
        $this->friendService = $this->loadService($this->friendService);
    }
    public function index()
    {
    }
    public function addFriend()
    {
        $this->friendService->sendFriendRequest();
    }
    public function acceptFriend()
    {
        $this->friendService->acceptFriendRequest();
    }
    public function removeFriend()
    {
        $this->friendService->removeFriendRequest();
    }
}
