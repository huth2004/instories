<?php

namespace App\Controllers\Auth;
use App\Core\Controller;
use App\Models\ValidateModel;

class Register extends Controller
{
    private $accountModel;
    private $data;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel("AccountModel");
    }

    public function index()
    {
        if (isset($_SESSION['user_id']))
            redirect('/home');

        $this->data["subData"]['oldForm'] = session_get_once('oldForm');
        $this->data["subData"]['errors'] = session_get_once('errors');
        $this->data['pageTitle'] = "Đăng ký";
        $this->data['page'] = "auth/register";
        $this->renderView("auth/client", $this->data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            // Lấy dữ liệu từ form
            $this->saveFormValues($_POST);
            $data = $this->getSavedFormValues();

            // Validate
            $errors = $this->accountModel->validate($data);

            // Check tên tài khoản trong DB
            $check_Username = $this->accountModel->getAccountByUsername($data['username']);
            if (!empty($check_Username))
                $errors['username']['unique'] = "Tên tài khoản đã tồn tại.";

            if (empty($errors)) {
                // Đăng ký thành công
                $this->accountModel->fill($data)->createAccount($data);
                $successMsg = "Đăng ký thành công";
                redirect('/login', [
                    'success' => $successMsg
                ]);
            }
            redirect("/register", [
                "oldForm" => $data,
                "errors" => $errors
            ]);

        }
    }

}