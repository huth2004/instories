<?php

namespace App;
use App\Core\Route;
use App\Core\Response;

class App
{
    static public $app;
    private $controller, $function, $params;
    function __construct()
    {
        self::$app = $this;
        $this->controller;
        $this->handleUrl();
    }

    public function getUrl()
    {
        $url = "/";
        if (!empty($_SERVER['PATH_INFO']))
            $url = $_SERVER["PATH_INFO"];
        if($url=="/") redirect('/home');
        return $url;
    }

    public function handleUrl()
    {
        //Route 
        $route = Route::handleRoute($this->getUrl());
        if (!empty($route)) {
            //Controller
            $routeArr = explode('@', $route);
            $this->controller = $routeArr[0];
            $action = $routeArr[1];

            //Function
            $actionArr = explode('/', $action);
            $this->function = $actionArr[0];

            //Params;
            $this->params = array_slice($actionArr, 1);

            //Load Controller
            if (class_exists($this->controller)) {
                $this->controller = new $this->controller();
                if (method_exists($this->controller, $this->function)) {
                    call_user_func_array([$this->controller, $this->function], $this->params);
                } else {
                    $this->loadError();
                }
            } else {
                $this->loadError();
            }
        }
        else {
            $this->loadError();
        }
    }

    function loadError($name = '404', $data = [])
    {
        extract($data);
        require_once "views/errors/" . $name . ".php";
    }
}