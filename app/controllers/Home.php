<?php
class Home extends Controller{
    public $model = 'AccountModel';
    function __construct(){
        
    }
    function index($id=1){
        $this->model = $this->loadModel($this->model);
        $this->model->insertAcc([
            'account_id' => $id,
            'username' => uniqid(),
            'password' => '12345'
        ]);
        $data = $this->model->all();
        $this->renderView('page/home',$data);
    }
    function delete($id=1){
        $this->model = $this->loadModel($this->model);
        $this->model->deleteAcc($id);
        $data = $this->model->all();
        $this->renderView('page/home',$data);
    }
    function update($id=1){
        $this->model = $this->loadModel($this->model);
        $this->model->updateAcc([
            'account_id' => $id,
            'username' => 'user',
            'password' => '12345'
        ]);
        $data = $this->model->all();
        $this->renderView('page/home',$data);
    }
}