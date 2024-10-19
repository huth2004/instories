<?php

use App\Core\Controller;
class Forgot extends Controller
{
    private $model;
    private $data;

    public function index()
    {
        $this->model = $this->loadModel("AccountModel");
        $this->data['pageTitle'] = "Quên mật khẩu";
        $this->data['page'] = "page/accounts/forgot";
        $this->renderView("page/client_account", $this->data);
    }

}