<?php
namespace App\Controllers;
use App\Core\Controller;
class Story extends Controller
{
    private $storyService = "StoryService";
    private $storyModel = "StoryModel";
    private $user_id;

    function __construct()
    {
        if (!isLogin()) {
            redirect('/login');
        }
        parent::__construct();
        $this->loadAllData();
        $this->storyModel = $this->loadModel($this->storyModel);
        $this->storyService = $this->loadService($this->storyService);
        $this->user_id = $_SESSION['user_id'];
    }
    public function index($post_id = "")
    {
        $this->data['story'] = $this->storyModel->getStory($post_id);
        if (!in_array($post_id, $_SESSION["story_recent"])) {
            $_SESSION["story_recent"][] = $post_id;
        }
        $this->renderView("stories/index", $this->data);
    }

    public function add()
    {
        $this->storyService->addStory($this->user_id);
        redirect($_SERVER['HTTP_REFERER']??'/home');
    }

}