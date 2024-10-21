<?php

namespace App\Controllers\Auth;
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
        if (isset($_SESSION['user_id']))
            redirect('/home');
        
        $this->data["subData"]['oldForm'] = session_get_once('oldForm');
        $this->data["subData"]['errors'] = session_get_once('errors');
        $this->data['pageTitle'] = "Đăng ký";
        $this->data['page'] = "page/accounts/register";
        $this->renderView("page/client_account", $this->data);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            // Lấy dữ liệu từ form
            $this->saveFormValues($_POST);
            $data = $this->getSavedFormValues();

            // Validate
            $errors = $this->model->validate($data);
            if (empty($errors)) {
                // Lưu dữ liệu vào đối tượng và DB
                $this->model->fill($data)->createAccount();
                $successMsg = "Đăng ký thành công";
                redirect('/login', [
                    'success' => $successMsg
                ]);
            } else {
                redirect("/register", [
                    "oldForm" => $data,
                    "errors" => $errors
                ]);
            }
        }
    }

}