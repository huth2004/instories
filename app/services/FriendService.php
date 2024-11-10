<?php
namespace App\Services;
use App\App;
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
    public function getFriendList($user_id)
    {
        $friends = $this->model->getFriendList($user_id);
        $friendList = [];
        foreach ($friends as $friend) {
            $friendList[$friend['user_id']] = $friend;
        }
        return $friendList;
    }
    public function getStatus($user_id, $friend_id)
    {
        if ($user_id == $friend_id) {
            return 'self';
        }
        $status = $this->model->getStatus($user_id, $friend_id);
        if (empty($status)) {
            return 'none';
        }
        return $status;
    }
    public function sendFriendRequest()
    {
        $request = new Request();
        if (!$request->isPost())
            redirect('/friend');

        // Kiểm tra CSRF Token
        $token = $_SESSION['token'];
        if ($token != $request->getValue('token')) {
            App::$app->loadError("405", [
                "message" => "Form không được xác thực !"
            ]);
            die();
        }
        else{
            
        }

        $friend_id = $request->getValue('friend_id');
        $user_id = $_SESSION['user_id'];
        $status = $this->getStatus($user_id, $friend_id);
        if ($status == 'none' && $user_id != $friend_id) {
            $this->model->addFriend($user_id, $friend_id, 'pending');
            $this->model->addFriend($friend_id, $user_id, 'received');
        }
    }
    public function removeFriendRequest()
    {
        $request = new Request();
        if (!$request->isPost()) {
            redirect('/friend');
        }

        // Kiểm tra CSRF Token
        $token = $_SESSION['token'];
        if ($token != $request->getValue('token')) {
            App::$app->loadError("405", [
                "message" => "Form không được xác thực !"
            ]);
            die();
        }

        $friend_id = $request->getValue('friend_id');
        $user_id = $_SESSION['user_id'];
        $status = $this->getStatus($user_id, $friend_id);
        if ($status != 'none') {
            $this->model->removeFriend($user_id, $friend_id);
            $this->model->removeFriend($friend_id, $user_id);
        }
    }
    public function acceptFriendRequest()
    {
        $request = new Request();
        if (!$request->isPost()) {
            redirect('/friend');
        }

        // Kiểm tra CSRF Token
        $token = $_SESSION['token'];
        if ($token != $request->getValue('token')) {
            App::$app->loadError("405", [
                "message" => "Form không được xác thực !"
            ]);
            die();
        }

        $friend_id = $request->getValue('friend_id');
        $user_id = $_SESSION['user_id'];
        $status = $this->getStatus($user_id, $friend_id);
        if ($status == 'received') {
            $this->model->updateFriend($user_id, $friend_id, 'accepted');
            $this->model->updateFriend($friend_id, $user_id, 'accepted');
        }
    }
}