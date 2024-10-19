<?php

use App\Core\Controller;

class Account extends Controller
{
    public $model;
    public $data = [];

    public function __construct()
    {
        $this->model = $this->loadModel("AccountModel");
        $this->data = [];
    }
    public function login()
    {
        $this->data['subData']["data"] = $this->model->all();

        $this->data['pageTitle'] = "Đăng nhập";
        $this->data['page'] = "page/accounts/login";
        // $this->data['subData']['datatest'] = $this->model->find($id);
        $this->renderView("page/client_account", $this->data);
    }

    public function register()
    {
        $this->data['subData']["data"] = $this->model->all();

        $this->data['pageTitle'] = "Đăng ký";
        $this->data['page'] = "page/accounts/register";
        $this->renderView("page/client_account", $this->data);
    }

    public function reset()
    {
        $this->data['subData']["data"] = $this->model->all();

        $this->data['pageTitle'] = "Đặt lại mật khẩu";
        $this->data['page'] = "page/accounts/reset";
        $this->renderView("page/client_account", $this->data);
    }

    public function forgot()
    {
        $this->data['subData']["data"] = $this->model->all();

        $this->data['pageTitle'] = "Quên mật khẩu";
        $this->data['page'] = "page/accounts/forgot";
        $this->renderView("page/client_account", $this->data);
    }
}