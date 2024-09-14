<?php
class Controller{
    public $db;
    public function loadModel($model){
        if(file_exists(_DIR_ROOT.'/app/models/'.$model.'.php')){
            require_once _DIR_ROOT.'/app/models/'.$model.'.php';
            if(class_exists($model)){
                $model = new $model();
                return $model;
            }
        }
        return false;
    }
    public function renderView($type,$view,$data=[]){
        extract($data);
        if(file_exists(_DIR_ROOT.'/app/views/'.$type.'/'.$view.'.php')){
            require_once _DIR_ROOT.'/app/views/'.$type.'/'.$view.'.php';
        }
    }
}