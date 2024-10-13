<?php
class Home extends Controller{
    public $model = 'HomeModel';
    function index(){
        $this->model = $this->loadModel($this->model);
        $data = $this->model->getData();
        $data1= $this->model->get();
        $this->renderView('page/home',$data1);
    }
}