<?php

namespace App\Controllers\Auth;
use App\Core\Controller;
use App\Models\ValidateModel;

class Register extends Controller
{
    private $model;
    private $data;

    public function __construct()
    {
        parent::__construct();
        $this->model = $this->loadModel("AccountModel");
    }

    public function index()
    {
        if (isset($_SESSION['user_id']))
            // redirect('/home');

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
            $validateModel = new ValidateModel($data);
            $errors = $validateModel->validate();

            // Check tên tài khoản trong DB
            $check_Username = $this->model->getAccount($data['username']);
            if (!empty($check_Username))
                $errors['username']['unique'] = "Tên tài khoản đã tồn tại.";

            if (empty($errors)) {
                // Đăng ký thành công
                $this->model->fill($data)->createAccount();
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