<?php
class App{
    static public $app;
    private $__controller, $__action, $__params;
    function __construct(){
        $this->__controller = 'home';
        $this->__action = 'index';
        $this->__params = [];

        $this->__controller = ucfirst($this->__controller);
        require_once "controllers/$this->__controller.php";
        $this->__controller = new $this->__controller();
        call_user_func_array([$this->__controller, $this->__action],$this->__params);
    }
    function loadError($name = '404',$data=[]){
        $this->__controller->renderView('error',$name,$data);
    }
}