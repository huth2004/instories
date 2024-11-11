<?php
namespace App\Controllers;
use App\Core\Controller;
class Story extends Controller
{
    private $storyService = "StoryService";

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
        
        $this->storyService = $this->loadService($this->storyService);
    }
    public function index($story_id = "")
    {
        $this->data['story'] = $this->storyService->getStory($story_id);
        if (!in_array($story_id, $_SESSION["story_recent"])) {
            $_SESSION["story_recent"][] = $story_id;
        }
        $this->renderView("story/index", $this->data);
    }

    public function add()
    {
        $this->storyService->addStory($_SESSION['user_id']);
    }

}