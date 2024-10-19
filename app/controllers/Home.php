<?php

use App\Core\Controller;

class Home extends Controller{
    public $model = 'AccountModel';
    function __construct(){
        
    }
    function index(){
       $data = [];
        $this->renderView('page/home',$data);
    }
    
}