<?php

use App\Core\Controller;
class Register extends Controller
{
    private $model;
    private $data;

    public function __construct()
    {
        $this->model = $this->loadModel("AccountModel");
    }

    public function index()
    {
        $this->data['pageTitle'] = "Đăng ký";
        $this->data['page'] = "page/accounts/register";
        $this->renderView("page/client_account", $this->data);
    }

    public function store()
    {
        echo '<pre>';
        print_r($_POST);
        echo '</pre>';
    }

}