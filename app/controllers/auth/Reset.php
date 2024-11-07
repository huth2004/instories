<?php

namespace App\Controllers\Auth;
use App\App;
use App\Core\Controller;
use App\Core\Request;
class Reset extends Controller
{
    private $accountModel, $userModel;
    private $account, $user;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel("UserModel");
        $this->account = $this->accountModel->getAccountByField("account_id", $_SESSION['forgot_account_id'] ?? "");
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
        $this->renderView("auth/index", $this->data);
    }

    public function store()
    {
        $request = new Request();
        if ($request->isPost()) {
            // Lấy dữ liệu từ form
            $this->saveFormValues($request->getData());
            $data = $this->getSavedFormValues();

            // Kiểm tra CSRF Token
            $token = session_get_once("token");
            if ($token != $data['token']) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            // Validate
            $errors = $this->accountModel->validate($data);

            if (empty($errors)) {
                // Không có lỗi
                $this->accountModel->update($this->account['account_id'], [
                    'password' => password_hash($data['password'], PASSWORD_DEFAULT)
                ]);
                $msg['success'] = "Đổi mật khẩu thành công";

                // Xóa thông tin người cũ
                unset($_SESSION['forgot_user_id']);
                unset($_SESSION['forgot_account_id']);
                unset($_SESSION['check']);

                redirect('/login', [
                    'msg' => $msg
                ]);
            }
            redirect("/reset", [
                "errors" => $errors,
                "check" => 1 // Gửi lại biến kiểm tra truy cập
            ]);

        }
    }
}