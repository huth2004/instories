<?php

namespace App\Controllers\Auth;
use App\App;
use App\Core\Controller;
use App\Core\Request;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;

class Register extends Controller
{
    private $accountModel, $userModel;
    private $capcha;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel("AccountModel");
        $this->userModel = $this->loadModel("UserModel");
        // Tạo capcha
        $phraseBuilder = new PhraseBuilder(5, '0123456789');
        $this->capcha = new CaptchaBuilder(null, $phraseBuilder);
        $this->capcha->build();
    }

    public function index()
    {
        if (isset($_SESSION['user_id']))
            redirect('/home');

        // Xóa dữ liệu tạm (dùng kiểm tra truy cập)
        unset($_SESSION['forgot_user_id']);
        unset($_SESSION['forgot_account_id']);
        unset($_SESSION['check']);

        // Lưu capcha
        $_SESSION['phrase'] = $this->capcha->getPhrase();
        $this->data['subData']['capcha'] = $this->capcha;

        $this->data["subData"]['oldForm'] = session_get_once('oldForm');
        $this->data["subData"]['errors'] = session_get_once('errors');
        $this->data["subData"]['msg'] = session_get_once('msg');
        $this->data['pageTitle'] = "Đăng ký";
        $this->data['page'] = "auth/register";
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

            // Kiểm tra Capcha
            if ($data['capcha'] != $_SESSION['phrase']) {
                $errors['capcha']['match'] = "Capcha không hợp lệ";
                redirect('/register', [
                    "oldForm" => $data,
                    "errors" => $errors
                ]);
            }

            // Validate
            $errors = $this->accountModel->validate($data);

            // Check tên tài khoản trong DB
            $check_Username = $this->accountModel->getAccountByField("username", $data['username']);
            if (!empty($check_Username))
                $errors['username']['unique'] = "Tên tài khoản đã tồn tại.";

            if (empty($errors)) {
                // Đăng ký thành công
                $this->accountModel->createAccount($data);
                // Tạo user
                $account = $this->accountModel->getAccountByField("username", $data['username']);
                $dataUser = [
                    "account_id" => $account['account_id'],
                    "name" => $data['name'],
                    "avatar" => 'images/avatar/default.jpg',
                    "cover" => 'images/cover/default.png'
                ];
                $this->userModel->addUser($dataUser);
                $msg['success'] = "Đăng ký thành công";
                redirect('/login', [
                    'msg' => $msg
                ]);
            }
            redirect("/register", [
                "oldForm" => $data,
                "errors" => $errors
            ]);

        }
    }

}