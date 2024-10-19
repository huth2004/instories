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
}