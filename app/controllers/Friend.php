<?php
namespace App\Controllers;
use App\Core\Controller;

class Friend extends Controller
{
    private $userSv = 'UserService', $friendModel = 'FriendModel';
    public function __construct()
    {
        parent::__construct();
        $this->loadAllData();
        $this->friendModel = $this->loadModel($this->friendModel);
        $this->userSv = $this->loadService($this->userSv);
    }
    public function index()
    {
        redirect("/friend/list");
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
        $msg['success'] = "Xóa bạn bè thành công";
        redirect("/friend/list", [
            'msg' => $msg
        ]);
    }

    public function list()
    {
        $userId = $_SESSION['user_id'];
        $listFriends = [];
        $search = $_GET['search'] ?? "";
        if (empty($search)) {
            $listFriends = $this->friendModel->getFriend($userId);
        } else {
            $list = $this->userSv->search($search);
            foreach ($list as $friend) {
                $status = $this->friendModel->getStatus($userId, $friend['user_id']);
                if ($status == "accepted")
                    $listFriends[] = $friend;
            }
            $this->data['subData']['oldSearch'] = $search;
        }

        $this->data['subData']['msg'] = session_get_once('msg');
        $this->data['subData']['listFriends'] = $listFriends;
        $this->data['pageTitle'] = "Danh sách bạn bè";
        $this->data['page'] = "friend/list_friend";
        $this->renderView("friend/index", $this->data);
    }

    public function invite()
    {
        $userId = $_SESSION['user_id'];
        $list = $this->friendModel->getInvite($userId);
        $this->data['subData']['msg'] = session_get_once('msg');
        $this->data['subData']['listInvite'] = $list;
        $this->data['pageTitle'] = "Lời mời kết bạn";
        $this->data['page'] = "friend/invite";
        $this->renderView("friend/index", $this->data);
    }

    public function accept($friendId)
    {
        $userId = $_SESSION['user_id'];
        $status = $this->friendModel->getStatus($userId, $friendId);
        if($status == 'received'){
            $this->friendModel->updateFriend($userId, $friendId, 'accepted');
            $this->friendModel->updateFriend($friendId, $userId, 'accepted');
        }
        $msg['success'] = "Chấp nhận kết bạn thành công";
        redirect("/friend/invite", [
            "msg" => $msg
        ]);
    }

    public function ignore($friendId)
    {
        $userId = $_SESSION['user_id'];
        $status = $this->friendModel->getStatus($userId, $friendId);
        if($status == 'received'){
            $this->friendModel->removeFriend($userId, $friendId, 'accepted');
            $this->friendModel->removeFriend($friendId, $userId, 'accepted');
        }
        $msg['success'] = "Từ chối bạn bè thành công";
        redirect("/friend/invite", [
            "msg" => $msg
        ]);
    }
}
