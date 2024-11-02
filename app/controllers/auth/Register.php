<?php

namespace App\Controllers\Auth;
use App\Core\Controller;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;

class Register extends Controller
{
    private $accountModel;
    private $capcha;

    public function __construct()
    {
        parent::__construct();
        $this->accountModel = $this->loadModel("AccountModel");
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