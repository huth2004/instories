<?php
namespace App\Core;
use League\Plates\Engine;

class Controller{
    use LoadData;
    protected $view;
    protected $data = [];
    public function __construct(){
        $this->view = new Engine(DIR_ROOT.'app/views');
    }
    public function loadModel($model){
        $modelClass = 'App\\Models\\'.$model;
        if(class_exists($modelClass)){
            return new $modelClass();
        }
    }
    public function loadService($service){
        $serviceClass = 'App\\Services\\'.$service;
        if(class_exists($serviceClass)){
            return new $serviceClass();
        }
    }
    public function renderView($view,$data=[]){
        exit( $this->view->render($view,$data));
    }

     // Lưu các giá trị của form được cho trong $data vào $_SESSION 
    protected function saveFormValues(array $data, array $except = [])
    {
        $form = [];
        foreach ($data as $key => $value) {
            if (!in_array($key, $except, true)) {
                $form[$key] = $value;
            }
        }
        $_SESSION['form'] = $form;
    }
    protected function getSavedFormValues()
    {
        return session_get_once('form', []);
    }
    public function logout(){
        session_destroy();
        redirect('/login');
    }
}