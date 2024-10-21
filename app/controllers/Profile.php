<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\UserModel;
use App\Models\PostModel;
class Profile extends Controller
{
    private $userModel, $postModel;
    function __construct()
    {
        parent::__construct();
        $this->userModel = new UserModel();
        $this->postModel = new PostModel();
    }
    public function index()
    {
        $this->renderView('profile/index',[]);
    }
}