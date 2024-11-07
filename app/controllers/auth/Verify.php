<?php

namespace App\Controllers\Auth;
use App\App;
use App\Core\Controller;
use App\Core\Request;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;
class Verify extends Controller
{
    private $accountModel, $userModel;
    private $user, $user_id;
    private $account, $account_id;
    private $capcha;

    public function __construct()
    {
        if (!isLogin()) {
            $mustLogin = "Vui lòng đăng nhập vào tài khoản";
            redirect('/login', [
                'mustLogin' => $mustLogin
            ]);
        }

        parent::__construct();
        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel("UserModel");
        $this->user_id = $_SESSION['user_id'] ?? "";
        $this->account_id = $_SESSION['account_id'] ?? "";
        $this->account = $this->accountModel->getAccountByField("account_id", $this->account_id);
        $this->user = $this->userModel->getUser($this->user_id);
        // Tạo capcha
        $phraseBuilder = new PhraseBuilder(5, '0123456789');
        $this->capcha = new CaptchaBuilder(null, $phraseBuilder);
        $this->capcha->build();
    }

    public function index()
    {
        if (!isset($_GET['token']))
            redirect("/setting");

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
        } else
            App::$app->loadError("token");
    }

    public function email()
    {
        if ($this->account['email_active'] != 0)
            redirect("/setting/info");

        // Lưu capcha
        $_SESSION['phrase'] = $this->capcha->getPhrase();
        $this->data['subData']['capcha'] = $this->capcha;

        $this->data["subData"]["errors"] = session_get_once("errors");
        $this->data["subData"]["msg"] = session_get_once("msg");
        $this->data['subData']['dataAccount'] = $this->account;
        $this->data['pageTitle'] = "Xác thực email";
        $this->data['page'] = "auth/activeEmail";
        $this->renderView("auth/index", $this->data);
    }

    public function sendEmailToken()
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
                redirect('/active/email', [
                    "errors" => $errors
                ]);
            }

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