<?php

namespace App\Controllers\Auth;
use App\App;
use App\Core\Controller;
class Verify extends Controller
{
    private $accountModel, $userModel;
    private $user, $user_id;
    private $account, $account_id;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel("UserModel");
        $this->user_id = $this->userModel->me();
        $this->account_id = $this->accountModel->me();
        $this->account = $this->accountModel->getAccountById($this->account_id);
        $this->user = $this->userModel->getUser($this->user_id);

    }

    public function index()
    {
        if (!isset($_GET['token']))
            redirect("/setting");

        if (!isLogin())
        {
            $mustLogin = "Vui lòng đăng nhập vào tài khoản";
            redirect('/login', [
                'mustLogin' => $mustLogin
            ]);
        }

        $activeToken = $_GET['token'];
        $row = $this->accountModel->checkEmailToken($this->account['email'], $activeToken);

        if (!empty($row)) {
            // Xác thực thành công
            $data = [
                'email_active' => 1
            ];
            // Cập nhật lại emailActive
            $this->accountModel->update($this->account_id, $data);
            // Xóa token
            $this->accountModel->deleteEmailToken($row['email']);

            $msg['success'] = "Xác thực email thành công!";
            redirect("/setting/info", [
                "msg" => $msg
            ]);
        } 
        else
            App::$app->loadError("token");
    }

    public function email()
    {
        if (!isLogin())
            redirect("/login");

        if ($this->account['email_active'] != 0)
            redirect("/setting/info");

        $this->data["subData"]["msg"] = session_get_once("msg");
        $this->data['subData']['dataAccount'] = $this->account;
        $this->data['pageTitle'] = "Xác thực email";
        $this->data['page'] = "auth/activeEmail";
        echo '<pre>';
        print_r($this->data);
        echo '</pre>';
        $this->renderView("auth/client", $this->data);
    }

    public function sendEmailToken()
    {
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            // Tạo token
            $activeToken = sha1(uniqid());

            // Nội dung gmail
            $subject = 'Xác thực gmail';
            $message = "Xin chào " . $this->user['name'] . ", vui lòng xác thực gmail theo liên kết dưới đây: <br>";
            $message .= WEB_ROOT . "active?token=" . $activeToken;

            $sendMailStatus = $this->accountModel->sendMail($this->account['email'], $subject, $message);
            if ($sendMailStatus) {
                // Xóa token cũ
                $this->accountModel->deleteEmailToken($this->account['email']);
                // Tạo token mới
                $this->accountModel->createEmailToken($this->account_id, $this->account['email'], $activeToken);

                $msg['success'] = "Gửi thành công! Vui lòng kiểm tra email";
                redirect("/setting", [
                    "msg" => $msg
                ]);
            }
        }
    }

}