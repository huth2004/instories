<?php

namespace App\Controllers\Auth;
use App\Core\Controller;
class Reset extends Controller
{
    private $accountModel, $userModel;
    private $account, $user;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel("UserModel");
        $this->account = $this->accountModel->getAccountById($_SESSION['forgot_account_id'] ?? "");
        $this->user = $this->userModel->getUser($_SESSION['forgot_user_id'] ?? "");
    }

    public function index()
    {
        // Check xem người dùng có truy cập hợp lệ không
        if (session_get_once('check') != 1)
            redirect('forgot');

        // Set lại biến kiểm tra truy cập phòng người dùng reload
        $_SESSION['check'] = 1;

        $this->data['subData']['msg'] = session_get_once("msg");
        $this->data['subData']['errors'] = session_get_once("errors");
        $this->data['subData']['user'] = $this->user;
        $this->data['subData']['account'] = $this->account;
        $this->data['pageTitle'] = "Đặt lại mật khẩu";
        $this->data['page'] = "auth/reset";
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

            if (empty($errors)) {
                // Không có lỗi
                $this->accountModel->update($this->account['account_id'], [
                    'password' => password_hash($data['password'], PASSWORD_DEFAULT)
                ]);
                $success = "Đổi mật khẩu thành công";

                // Xóa thông tin người cũ
                unset($_SESSION['forgot_user_id']);
                unset($_SESSION['forgot_account_id']);
                unset($_SESSION['check']);
                
                redirect('/login', [
                    'success' => $success
                ]);
            }
            redirect("/reset", [
                "errors" => $errors,
                "check" => 1 // Gửi lại biến kiểm tra truy cập
            ]);

        }
    }
}