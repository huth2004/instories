<?php
namespace App\Services;
use App\Core\Service;
use App\Core\Request;
use App\Models\FriendModel;
class FriendService extends Service
{
    private $model;
    function __construct()
    {
        $this->model = new FriendModel();
    }
    public function getFriend($user_id)
    {
        return $this->model->getFriend($user_id);
    }
    // public function getMutualFriend($user_id, $friend_id)
    // {
    //     $friends = $this->model->getFriend($user_id);
    //     $mutual = [];
    //     foreach($friends as $friend){
    //         if($this->model->getStatus($friend['user_id'], $friend_id) == 'accepted'){
    //             $mutual[] = $friend;
    //         }
    //     }
    //     return $mutual;
    // }
    public function getStatus($user_id, $friend_id)
    {
        if($user_id == $friend_id){
            return 'self';
        }
        $status = $this->model->getStatus($user_id, $friend_id);
        if(empty($status)){
            return 'none';
        }
        return $status;
    }
    public function sendFriendRequest()
    {
        $request = new Request();
        if(!$request->isPost()) redirect('/friend');
        $friend_id = $request->getValue('friend_id');
        $user_id = $_SESSION['user_id'];
        $status = $this->getStatus($user_id, $friend_id);
        if($status == 'none' && $user_id != $friend_id){
            $this->model->addFriend($user_id, $friend_id, 'pending');
            $this->model->addFriend($friend_id, $user_id, 'received');
        }
    }
    public function removeFriendRequest()
    {
        $request = new Request();
        if(!$request->isPost()) redirect('/friend');
        $friend_id = $request->getValue('friend_id');
        $user_id = $_SESSION['user_id'];
        $status = $this->getStatus($user_id, $friend_id);
        if($status != 'none'){
            $this->model->removeFriend($user_id, $friend_id);
            $this->model->removeFriend($friend_id, $user_id);
        }
    }
    public function acceptFriendRequest()
    {
        $request = new Request();
        if(!$request->isPost()) redirect('/friend');
        $friend_id = $request->getValue('friend_id');
        $user_id = $_SESSION['user_id'];
        $status = $this->getStatus($user_id, $friend_id);
        if($status == 'received'){
            $this->model->updateFriend($user_id, $friend_id, 'accepted');
            $this->model->updateFriend($friend_id, $user_id, 'accepted');
        }
    }
}