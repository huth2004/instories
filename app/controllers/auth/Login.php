<?php
namespace App\Controllers\Auth;
use App\Core\Controller;
class Login extends Controller
{
    private $model;
    private $data;

    public function index()
    {
        $this->model = $this->loadModel("AccountModel");
        $this->data['pageTitle'] = "Đăng nhập";
        $this->data['page'] = "page/accounts/login";
        $this->renderView("page/client_account", $this->data);
    }

}