<?php

namespace App\Controllers\Auth;
use App\Core\Controller;

class Login extends Controller
{
    private $model;
    private $data;

    public function __construct()
    {
        $this->model = $this->loadModel('AccountModel');
    }
    public function index()
    {
        if (isset($_SESSION['user_id']))
            redirect('/home');
        
        $this->data['subData']['errors'] = session_get_once("errors");
        $this->data['subData']['oldForm'] = session_get_once("oldForm");
        $this->data['subData']['success'] = session_get_once("success");
        $this->data['pageTitle'] = "Đăng nhập";
        $this->data['page'] = "page/accounts/login";
        $this->renderView("page/client_account", $this->data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $this->saveFormValues($_POST);
            $data = $this->getSavedFormValues();
            $errors = $this->model->checkLogin($data);
            if (empty($errors)) {
                $this->model->fill($data);
                $user_id = $this->model->getUserID();
                $_SESSION['user_id'] = $user_id;
                redirect('/home');

            } else {
                $this->data['subData']['errors'] = $errors;
                $this->data['subData']['oldForm'] = $data;
            }
        }
        redirect('/login', [
            "oldForm" => $data,
            "errors" => $errors
        ]);
    }

}