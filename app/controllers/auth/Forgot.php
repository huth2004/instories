<?php

namespace App\Controllers\Auth;
use App\App;
use App\Core\Controller;
use App\Core\Request;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;

class Forgot extends Controller
{
    private $accountModel, $userModel;
    private $account, $user, $capcha;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel("UserModel");

        // Tạo capcha
        $phraseBuilder = new PhraseBuilder(5, '0123456789');
        $this->capcha = new CaptchaBuilder(null, $phraseBuilder);
        $this->capcha->build();
    }
    public function index()
    {
        if (isLogin())
            redirect('/home');

        // Xóa dữ liệu tạm (dùng kiểm tra truy cập)
        unset($_SESSION['forgot_user_id']);
        unset($_SESSION['forgot_account_id']);
        unset($_SESSION['check']);

        // Lưu capcha
        $_SESSION['phrase'] = $this->capcha->getPhrase();
        $this->data['subData']['capcha'] = $this->capcha;

        // Lấy data
        $this->data['subData']['oldForm'] = session_get_once("oldForm");
        $this->data['subData']['msg'] = session_get_once("msg");
        $this->data['subData']['errors'] = session_get_once("errors");
        $this->data['pageTitle'] = "Quên mật khẩu";
        $this->data['page'] = "auth/forgot";
        $this->renderView("auth/index", $this->data);
    }

    public function findUser()
    {
        $request = new Request();
        if ($request->isPost()) {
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

            // Kiểm tra Capcha
            if ($data['capcha'] != $_SESSION['phrase']) {
                $errors['capcha']['match'] = "Capcha không hợp lệ";
                redirect('/forgot', [
                    "oldForm" => $data,
                    "errors" => $errors
                ]);
            }

            // Validate
            $errors = $this->accountModel->validate($data);

            if (empty($errors)) {
                // Kiểm tra DB
                $this->account = $this->accountModel->getAccountByField("username", $data['username']);

                if (!empty($this->account)) {
                    $user_id = $this->userModel->getIdByUsername($data['username']);

                    // Lưu thông tin tạm vào session
                    $_SESSION['forgot_account_id'] = $this->account['account_id'];
                    $_SESSION['forgot_user_id'] = $user_id;
                    redirect("/forgot/sendBy");
                } else {
                    $msg['danger'] = "Tài khoản không tồn tại";
                }
            }

            redirect("/forgot", [
                'errors' => $errors,
                'oldForm' => $data,
                'msg' => $msg
            ]);
        }
    }

    public function sendBy()
    {
        // Check xem người dùng có truy cập hợp lệ không
        if (!isset($_SESSION['forgot_account_id']) || !isset($_SESSION['forgot_user_id']))
            redirect('/forgot');

        // Xóa biến kiểm tra truy cập
        unset($_SESSION['check']);

        // Lấy user, account
        $this->user = $this->userModel->getUser($_SESSION['forgot_user_id']);
        $this->account = $this->accountModel->getAccountByField("account_id", $_SESSION['forgot_account_id']);


        // Lấy data
        $this->data['subData']['msg'] = session_get_once("msg");
        $this->data['subData']['user'] = $this->user;
        $this->data['subData']['account'] = $this->account;
        $this->data['pageTitle'] = "Quên mật khẩu";
        $this->data['page'] = "auth/sendBy";
        $this->renderView("auth/index", $this->data);
    }

    public function sendMail()
    {
        $request = new Request();
        if ($request->isPost()) {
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

            // Lấy account và user
            $this->user = $this->userModel->getUser($_SESSION['forgot_user_id']);
            $this->account = $this->accountModel->getAccountByField("account_id", $_SESSION['forgot_account_id']);


            // Kiểm tra người dùng có email
            if ($this->account['email'] == "") {
                $msg['danger'] = "Tài khoản chưa cập nhật email";
                redirect("/forgot/sendBy", [
                    'msg' => $msg
                ]);
            }

            // Kiểm tra email đã được kích hoạt
            if ($this->account['email_active'] == 0) {
                $msg['danger'] = "Email chưa được kích hoạt";
                redirect("/forgot/sendBy", [
                    "msg" => $msg
                ]);
            }

            // Tạo token
            $activeToken = sha1(uniqid());

            // Nội dung gmail
            $subject = 'Đặt lại mật khẩu';
            $message = "Xin chào " . $this->user['name'] . ", vui lòng đặt lại mật khẩu theo liên kết dưới đây: <br>";
            $message .= WEB_ROOT . "forgot/checkToken/" . $activeToken;

            $sendMailStatus = $this->accountModel->sendMail($this->account['email'], $subject, $message);
            if ($sendMailStatus) {
                // Xóa token cũ
                $this->accountModel->deleteEmailToken($this->account['email']);
                // Tạo token mới
                $this->accountModel->createEmailToken($this->account['account_id'], $this->account['email'], $activeToken);

                $msg['success'] = "Gửi thành công! Vui lòng kiểm tra email";
                redirect("/forgot/sendBy", [
                    "msg" => $msg
                ]);
            }
        }
    }

    public function checkToken($token)
    {
        if (!isset($_SESSION['forgot_account_id'])) {
            $msg['danger'] = "Vui lòng truy cập vào tài khoản";
            redirect('/forgot', [
                "msg" => $msg 
            ]);
        }
        if (empty($token)) {
            $msg['danger'] = "Đã có lỗi xảy ra! Vui lòng thử lại";
            redirect("/forgot/sendBy", [
                "msg" => $msg
            ]);
        }

        $this->account = $this->accountModel->getAccountByField("account_id", $_SESSION['forgot_account_id']);

        // Kiểm tra token trong DB
        $row = $this->accountModel->checkEmailToken($this->account['email'], $token);

        if (!empty($row)) {
            // Xóa token
            $this->accountModel->deleteEmailToken($row['email']);

            $msg['warning'] = "Vui lòng cập nhật lại mật khẩu";
            redirect("/reset", [
                "msg" => $msg,
                "check" => 1
            ]);
        } else
            App::$app->loadError("token");
    }

}