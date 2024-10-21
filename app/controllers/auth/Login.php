<?php

namespace App\Controllers\Auth;
use App\Core\Controller;
use App\Models\ValidateModel;

class Login extends Controller
{
    private $model;
    private $data;

    public function __construct()
    {
        parent::__construct();
        $this->model = $this->loadModel('AccountModel');
    }
    public function index()
    {
        if (isset($_SESSION['user_id']))
            // redirect('/home');

            $this->data['subData']['errors'] = session_get_once("errors");
        $this->data['subData']['oldForm'] = session_get_once("oldForm");
        $this->data['subData']['success'] = session_get_once("success");
        $this->data['pageTitle'] = "Đăng nhập";
        $this->data['page'] = "auth/login";
        $this->renderView("auth/client", $this->data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            $this->saveFormValues($_POST);
            $data = $this->getSavedFormValues();
            
            // Không validate mật khẩu
            $password = $data['password'] ?? "";
            unset($data['password']);

            // Validate
            $validate = new ValidateModel($data);
            $errors = $validate->validate();

            if (empty($errors)) {
                // Kiểm tra DB
                $account = $this->model->getAccount($data['username']);
                var_dump($account);
                if (empty($account))
                    $errors['username']['isset'] = 'Tên tài khoản không tồn tại.';
                else {
                    // Xác thực thành công
                    if (password_verify($password, $account['password'])) {
                        $this->model->fill($data);
                        $user_id = $this->model->getUserID();
                        $_SESSION['user_id'] = $user_id;
                        redirect('/home');
                    } else
                        $errors['password']['match'] = 'Mật khẩu không chính xác.';
                }
            }
            $this->data['subData']['errors'] = $errors;
            $this->data['subData']['oldForm'] = $data;
        }
        redirect('/login', [
            "oldForm" => $data,
            "errors" => $errors
        ]);
    }

}