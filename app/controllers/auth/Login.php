<?php

namespace App\Controllers\Auth;
use App\App;
use App\Core\Controller;
use App\Core\Request;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;

class Login extends Controller
{
    private $accountModel;
    private $userModel;
    private $capcha;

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

        $this->data['subData']['mustLogin'] = session_get_once("mustLogin");
        $this->data['subData']['errors'] = session_get_once("errors");
        $this->data['subData']['oldForm'] = session_get_once("oldForm");
        $this->data['subData']['msg'] = session_get_once("msg");
        $this->data['pageTitle'] = "Đăng nhập";
        $this->data['page'] = "auth/login";
        $this->renderView("auth/index", $this->data);
    }

    public function store()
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
                redirect('/login', [
                    "oldForm" => $data,
                    "errors" => $errors
                ]);
            }

            // Không validate mật khẩu
            $password = $data['password'] ?? "";
            unset($data['password']);

            // Validate
            $errors = $this->accountModel->validate($data);

            if (empty($errors)) {
                // Kiểm tra DB
                $account = $this->accountModel->getAccountByField("username", $data['username']);

                if (empty($account))
                    $errors['username']['isset'] = 'Tên tài khoản không tồn tại.';
                else {
                    // Xác thực thành công
                    if (password_verify($password, $account['password'])) {
                        $user_id = $this->userModel->getIdByUsername($data['username']);
                        $account_id = $account['account_id'];

                        // Xác thực 2 bước
                        if ($account['two_step_auth'] == 1) {
                            // Tạo token
                            $loginToken = sha1(uniqid());

                            // Nội dung gmail
                            $subject = 'Xác thực 2 bước';
                            $message = "Có phải bạn đang đăng nhập? Vui lòng xác minh theo đường link dưới đây <br>";
                            $message .= WEB_ROOT . "login/twoStepAuth/" . $account_id . "/" . $loginToken;

                            $sendMailStatus = $this->accountModel->sendMail($account['email'], $subject, $message);
                            if ($sendMailStatus) {
                                // Tạo token mới
                                $this->accountModel->update($account_id, ['token_login' => $loginToken]);

                                $msg['success'] = "Vui lòng kiểm tra email để hoàn thành xác thực 2 bước";
                                redirect("/login", [
                                    "msg" => $msg
                                ]);
                            }
                        }

                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['account_id'] = $account_id;
                        redirect('/home');

                    } else
                        $errors['password']['match'] = 'Mật khẩu không chính xác.';
                }
            }
        }
        redirect('/login', [
            "oldForm" => $data,
            "errors" => $errors
        ]);
    }

    public function twoStepAuth($account_id, $token)
    {
        if (isLogin()) {
            redirect('/home');
        }

        $account = $this->accountModel->getAccountByField("account_id", $account_id);
        if ($account['token_login'] == $token) {
            // Xóa token login
            $this->accountModel->update($account_id, ['token_login' => 0]);
            // Set session
            $user_id = $this->userModel->getIdByUsername($account['username']);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['account_id'] = $account_id;
            redirect("/home");
        } else {
            App::$app->loadError("token");
        }
    }
}