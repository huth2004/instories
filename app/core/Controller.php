<?php

namespace App\Core;

class Controller{
    public function loadModel($model){
        if(file_exists(DIR_ROOT.'/app/models/'.$model.'.php')){
            require_once DIR_ROOT.'/app/models/'.$model.'.php';
            if(class_exists($model)){
                $model = new $model();
                return $model;
            }
        }
        return false;
    }
    public function renderView($view,$data=[]){
        extract($data);
        if(file_exists(DIR_ROOT.'/app/views/'.$view.'.php')){
            require_once DIR_ROOT.'/app/views/'.$view.'.php';
        }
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
}