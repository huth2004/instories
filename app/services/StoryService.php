<?php
namespace App\Services;
use App\App;
use App\Models\StoryModel;
use App\Core\Service;
use App\Core\Request;
use App\Services\FriendService;

class StoryService extends Service
{
    private $model;
    private $friendService;
    function __construct()
    {
        $this->model = new StoryModel();
        $this->friendService = new FriendService();
        if (!isset($_SESSION['story_recent']))
                $_SESSION['story_recent'] = [];
    }

    public function addStory($user_id)
    {

        $request = new Request();
        if ($request->isPost()) {
            $data = $request->getData();

            // Kiểm tra CSRF Token
            $token = session_get_once("token");
            if ($token != $data['token']) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }
            unset($data['token']);

            // Validate input
            $imgCheck = ['png', 'jpg', 'jpeg'];
            $name = explode('.', $data['story']['name']);
            $lastName = $name[count($name) - 1];
            if (!in_array($lastName, $imgCheck)) {
                $errors['img']['format'] = "Vui lòng chỉ chọn hình ảnh!";
                redirect($_SERVER['HTTP_REFERER']??'/home', [
                    'errors' => $errors
                ]);
            }

            if (!empty($data['story']['tmp_name'])) {
                $media_type = 'image';
                $media_url = $this->uploadFile($data['story'], 'stories/images');
            } else {
                $media_type = 'none';
                $media_url = null;
            }

            $story = [
                'user_id' => $user_id,
                'media_type' => $media_type,
                'media_url' => $media_url,
                'privacy' => "friend",
            ];

            $this->model->addStory($story);
        }
        redirect($_SERVER['HTTP_REFERER']??'/home');
    }
    public function getStory($story_id)
    {
        $story = $this->model->getStory($story_id);
        return $story;
    }
    public function getStories($user_id){
        $stories = $this->model->getStories($user_id);
        return $stories;
    }

    public function getStoriesNow($user_id)
    {
        $stories = [];
        // Lấy story của bản thân
        $myStories = $this->model->getStoriesNow($user_id);

        // Lấy story của bạn bè
        $friends = $this->friendService->getFriendList($user_id);
        $friendStories = [];
        foreach ($friends as $friend) {
            $friend_id = $friend['user_id'];
            $story = $this->model->getStoriesNow($friend['user_id']);
            $friendStories = array_merge($friendStories, $story);
        }
        usort($friendStories, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        $stories = array_merge($myStories, $friendStories);

        foreach ($stories as $key => $story) {
            if(in_array($story['story_id'], $_SESSION['story_recent'])){
                unset($stories[$key]);
                $stories[] = $story;
            }
        }
        return $stories;
    }

    public function getProfileStory($profile_id)
    {
        $stories = $this->model->getStories($profile_id);
        return $stories;
    }
}

