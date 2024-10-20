<?php
namespace App\Controllers;
use App\Core\Controller;

class Home extends Controller{
    public $model = 'AccountModel';
    function __construct(){
        
    }
    function index(){
        $data = [
            'title' => 'Home',
            'name' => 'Home'
        ];
        $this->renderView('page/home',$data);
    }
    
}