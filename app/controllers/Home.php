<?php
class Home extends Controller{
    public $model = 'AccountModel';
    function __construct(){
        
    }
    function index(){
        $this->model = $this->loadModel($this->model);
        $data = $this->model->all();
        $this->renderView('page/home',$data);
    }
}