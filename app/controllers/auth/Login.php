<?php

namespace App\Controllers\Auth;
use App\Core\Controller;
use App\Models\ValidateModel;

class Login extends Controller
{
    private $accountModel;
    private $userModel;
    private $data;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel("UserModel");
    }
    public function index()
    {
        if (isset($_SESSION['user_id']))
            redirect('/home');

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
            $errors = $this->accountModel->validate($data);

            if (empty($errors)) {
                // Kiểm tra DB
                $account = $this->accountModel->getAccountByUsername($data['username']);
                if (empty($account))
                    $errors['username']['isset'] = 'Tên tài khoản không tồn tại.';
                else {
                    // Xác thực thành công
                    if (password_verify($password, $account['password'])) {
                        $user_id = $this->userModel->getIdByUsername($data['username']);
                        $account_id = $this->accountModel->getIdByUsername($data['username']);
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['account_id'] = $account_id;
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