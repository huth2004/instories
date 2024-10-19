<?php

namespace App;
use App\Core\Route;

class App
{
    static public $app;
    private $__controller, $__action, $__params;
    private $__route;
    function __construct()
    {
        self::$app = $this;
        $this->__controller = 'home';
        $this->__action = 'index';
        $this->__params = [];

        $this->__route = new Route();

        $this->handleUrl();

    }

    public function getUrl()
    {
        $url = "/";
        if (!empty($_SERVER['PATH_INFO']))
            $url = $_SERVER["PATH_INFO"];
        return $url;
    }

    public function handleUrl()
    {
        $url = $this->getUrl();

        // Route
        $url = $this->__route->handleRoute($url);

        $urlArr = explode("/", $url);
        $urlArr = array_filter($urlArr);
        $urlArr = array_values($urlArr);

        // Định tuyến khi controller có nhiều cấp
        $urlCheckController = "";
        foreach ($urlArr as $k => $v) {

            // Viết hoa phần tử cuối cùng để tìm class
            $urlCheckController .= "/$v";
            $fileArr = explode('/', $urlCheckController);
            $fileArr[count($fileArr) - 1] = ucfirst($fileArr[count($fileArr) - 1]);

            // Tạo đường dẫn để check
            $fileCheck = implode("/", $fileArr);

            // Xóa phần tử không phải Controller
            if (!empty($urlArr[$k - 1]))
                unset($urlArr[$k - 1]);

            // Kiểm tra Controller có tồn tại không bằng đường dẫn vừa tìm được
            if (file_exists("../app/controllers/" . $fileCheck . ".php")) {
                $urlCheckController = $fileCheck;
                break;
            }
        }
        $urlArr = array_values($urlArr);
        if (empty($urlCheckController))
            $urlCheckController = $this->__controller;

        // Controller
        if (!empty($urlArr[0]))
            $this->__controller = ucfirst($urlArr[0]);
        else
            $this->__controller = ucfirst($this->__controller);

        $urlCheckController = trim($urlCheckController, "/");
        if (file_exists("../app/controllers/" . $urlCheckController . ".php")) {
            require_once "../app/controllers/" . $urlCheckController . ".php";
            if (class_exists($this->__controller)) {
                $this->__controller = new $this->__controller();
                unset($urlArr[0]);
            } else {
                $this->loadError();
            }
        } else {
            $this->loadError();
        }

        // Action
        if (!empty($urlArr[1])) {
            $this->__action = $urlArr[1];
            unset($urlArr[1]);
        }

        // Param
        $this->__params = array_values($urlArr);
        // Thực thi
        if (method_exists($this->__controller, $this->__action)) {
            call_user_func_array([$this->__controller, $this->__action], $this->__params);
        } else {
            $this->loadError();
        }
    }

    function loadError($name = '404', $data = [])
    {
        extract($data);
        require_once "views/error/" . $name . ".php";
    }
}