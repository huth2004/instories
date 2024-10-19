<?php

use App\Core\Controller;
class Reset extends Controller
{
    private $model;
    private $data;

    public function index()
    {
        $this->model = $this->loadModel("AccountModel");
        $this->data['pageTitle'] = "Đặt lại mật khẩu";
        $this->data['page'] = "page/accounts/reset";
        $this->renderView("page/client_account", $this->data);
    }

}