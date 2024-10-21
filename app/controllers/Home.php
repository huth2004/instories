<?php
namespace App\Controllers;
use App\Core\Controller;
class Home extends Controller{
    public $userModel='UserModel';
    function __construct(){
        parent::__construct();
        $userModel = $this->loadModel($this->userModel);
    }
    function index(){
       $this->renderView('home/index',[]);
    }
}