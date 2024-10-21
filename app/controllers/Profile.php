<?php
namespace App\Controllers;
use App\Core\Controller;
class Profile extends Controller
{
    private $userModel='UserModel', $postModel='PostModel';
    function __construct()
    {
        parent::__construct();
        $this->userModel = $this->loadModel($this->userModel);
        $this->postModel = $this->loadModel($this->postModel);
    }
    public function index()
    {
        $this->renderView('profile/index',[]);
    }
}