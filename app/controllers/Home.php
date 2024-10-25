<?php
namespace App\Controllers;
use App\Core\Controller;
class Home extends Controller{
    public $userModel='UserModel', $friendModel='FriendModel';
    function __construct(){
        if(!isset($_SESSION['user_id'])){
            redirect('/login');
        }
        parent::__construct();
        $this->userModel = $this->loadModel($this->userModel);
        $this->friendModel = $this->loadModel($this->friendModel);
    }
    function index(){
       $this->renderView('home/index',[]);
    }
    function search(){
        $search = $_GET['name'] ?? '';
        $result = $this->userModel->search($search);
        redirect('/profile/'.$result[0]['user_id']);
    }
}
