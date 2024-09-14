<?php
class Home extends Controller{
    public $model = 'HomeModel';
    function index(){
        $this->model = $this->loadModel($this->model);
        $data = $this->model->getData();
        $this->renderView('page','home',$data);
    }
}