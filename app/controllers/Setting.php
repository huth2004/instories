<?php

namespace App\Controllers;
use App\App;
use App\Core\Controller;
use App\Core\Request;

class Setting extends Controller
{
    private $accountModel, $userModel;
    private $user, $user_id;
    private $account, $account_id;

    public function __construct()
    {
        if (!isLogin()) {
            $mustLogin = "Vui lòng đăng nhập vào tài khoản";
            redirect('/login', [
                'mustLogin' => $mustLogin
            ]);
        }
        parent::__construct();
        $this->getShareData();

        $this->accountModel = $this->loadModel('AccountModel');
        $this->userModel = $this->loadModel('UserModel');

        // Lấy ra id của User, Account
        $this->user_id = $_SESSION['user_id'] ?? "";
        $this->account_id = $_SESSION['account_id'] ?? "";

        // Lấy ra tất cả thông tin của User, Account
        $this->user = $this->userModel->getUser($this->user_id);
        $this->account = $this->accountModel->getAccountByField("account_id", $this->account_id);
    }

    public function index()
    {
        redirect("/setting/info");
    }

    public function info()
    {
        // Nhận thông báo
        $this->data["subData"]["msg"] = session_get_once("msg");
        $this->data["subData"]["errors"] = session_get_once("errors");

        // Lấy thông tin của user
        $this->data['subData']['dataUser'] = $this->user;
        $this->data['subData']['dataAccount'] = $this->account;

        $this->data['pageTitle'] = "Cài đặt";
        $this->data['page'] = "setting/info";
        $this->renderView("setting/index", $this->data);
    }

    public function security()
    {
        $this->data['subData']['dataAccount'] = $this->account;
        $this->data['subData']['errors'] = session_get_once("errors");
        $this->data['subData']['msg'] = session_get_once("msg");
        $this->data['pageTitle'] = "Cài đặt";
        $this->data['page'] = "setting/security";
        $this->renderView("setting/index", $this->data);
    }

    public function theme()
    {
        $this->data['pageTitle'] = "Cài đặt";
        $this->data['page'] = "setting/theme";
        $this->renderView("setting/index", $this->data);


    }

    public function storeUser()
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

            unset($data['token']);

            // Validate
            $errors = $this->accountModel->validate($data);

            if (empty($errors)) {
                // Cập nhật thành công
                $this->userModel->update($this->user_id, $data);
                $msg['success'] = "Cập nhật thông tin thành công";
                redirect('/setting/info', [
                    'msg' => $msg
                ]);
            }

            // Thất bại
            redirect("/setting/info", [
                "errors" => $errors
            ]);
        }
    }

    public function storeAccount()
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

            unset($data['token']);

            // Validate
            $errors = $this->accountModel->validate($data);

            // Kiểm tra email xem có phải là duy nhất
            $checkEmail = $this->accountModel->getAccountByField("email", $data['email']);
            if (!empty($checkEmail) && $checkEmail['account_id'] != $this->account_id)
                $errors['email']['unique'] = "Email đã tồn tại.";

            if (empty($errors)) {
                // Cập nhật thành công 
                // Kiểm tra xem email nếu có thay đổi không
                if ($this->account['email'] != $data['email'])
                    $data['email_active'] = 0;

                $this->accountModel->update($this->account_id, $data);
                $msg['success'] = "Cập nhật thông tin thành công";
                redirect('/setting/info', [
                    'msg' => $msg
                ]);
            }

            // Thất bại
            redirect("/setting/info", [
                'errors' => $errors
            ]);
        }
    }

    public function changePassword()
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

            unset($data['token']);

            // Validate
            $errors = $this->accountModel->validate($data);

            if (!password_verify($data['oldpass'], $this->account['password']))
                $errors['password']['match'] = "Mật khẩu không đúng";

            if (empty($errors)) {
                // Cập nhật thành công
                $this->accountModel->setPassword($this->account_id, $data['password']);
                $msg['success'] = "Đổi mật khẩu thành công";
            } else {
                // Thất bại
                $msg['danger'] = "Đã xảy ra lỗi khi cập nhật thông tin !";
            }

            redirect("/setting/security", [
                "errors" => $errors,
                "msg" => $msg
            ]);
        }
    }

    public function authTwoStep($choice)
    {
        echo $choice;
        if ($choice == "on") {
            if ($this->account['email_active'] == 0) {
                $errors['email']['active'] = "Email chưa xác thực !";
                redirect("/setting/security", [
                    'errors' => $errors
                ]);
            } else {
                $two_step_auth = 1;
                $this->accountModel->update($this->account_id, ['two_step_auth' => $two_step_auth]);
                $msg['success'] = "Bật xác thực 2 bước thành công";
                redirect("/setting/security", [
                    'msg' => $msg
                ]);
            }

        } else {
            if ($this->account['email_active'] == 0) {
                $errors['email']['active'] = "Email chưa xác thực !";
                redirect("/setting/security", [
                    'errors' => $errors
                ]);
            }

            $two_step_auth = 0;
            $this->accountModel->update($this->account_id, ['two_step_auth' => $two_step_auth]);
            $msg['success'] = "Tắt xác thực 2 bước thành công";
            redirect("/setting/security", [
                'msg' => $msg
            ]);
        }
    }

}