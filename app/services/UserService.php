<?php
namespace App\Services;
use App\App;
use App\Core\Request;
use App\Core\Service;
use App\Models\UserModel;
use App\Helper\QrCodeHelper;

class UserService extends Service
{
    private $model;
    function __construct()
    {
        $this->model = new UserModel();
    }
    public function searchUser($name)
    {
        if (!empty($name)) {
            return $this->model->search($name);
        }
        return [];
    }
    public function getUser($user_id)
    {
        return $this->model->getUser($user_id);
    }
    public function uploadAvatar($user_id)
    {
        $request = new Request();
        if (!$request->isPost()) {
            redirect('/profile');
        }

        // Kiểm tra CSRF Token
        $token = session_get_once("token");
        if ($token != $request->getValue('token')) {
            App::$app->loadError("405", [
                "message" => "Form không được xác thực !"
            ]);
            die();
        }

        $data = $request->getData();

        if(empty($data['avatar'])){
            redirect($_SERVER['HTTP_REFERER']??'/profile');
        }

        $avatar = $this->uploadFile($data['avatar'], 'avatars');
        $this->model->update($user_id, ['avatar' => $avatar]);

        redirect($_SERVER['HTTP_REFERER']??'/profile');
    }

    public function uploadCover($user_id)
    {
        $request = new Request();
        if (!$request->isPost()) {
            redirect('/profile');
        }

        // Kiểm tra CSRF Token
        $token = session_get_once("token");
        if ($token != $request->getValue('token')) {
            App::$app->loadError("405", [
                "message" => "Form không được xác thực !"
            ]);
            die();
        }

        $data = $request->getData();

        if(empty($data['cover'])){
            redirect($_SERVER['HTTP_REFERER']??'/profile');
        }

        $cover = $this->uploadFile($data['cover'], 'covers');
        $this->model->update($user_id, ['cover' => $cover]);

        redirect($_SERVER['HTTP_REFERER']);
    }
    public function updateBio($user_id)
    {
        $request = new Request();
        if ($request->isAjax()) {
            // Kiểm tra CSRF Token
            $token = $_SESSION['token'];
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            header('Content-Type: application/json');
            $data = $request->getData();
            $status = $this->model->update($user_id, ['bio' => $data['bio']]);
            if ($status) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false]);
            }
        }
    }
    public function setQrCode($user_id)
    {
        $link = WEB_ROOT . '/profile/' . $user_id;
        $user = $this->model->getUser($user_id);
        if(!empty($user)){
            $label = $user['name'];
            $logo = $user['avatar'];
            $qrcode = new QrCodeHelper($link, $label , $logo, 300);
            return $qrcode;
        }
        return false;
    }

    public function getQrCode($user_id, $type)
    {
        $qrcode = $this->setQrCode($user_id);
        if($qrcode){
            return $type === 'png' ? $qrcode->getPNG() : $qrcode->getSVG();
        }
        return null;
    }
    public function saveQrCode($user_id)
    {
        $qrcode = $this->setQrCode($user_id);
        if($qrcode){
            $filename = 'qrcode_' . $user_id;
            $qrcode->save($filename, 'png');
        }
    }
    public function scanQrCode()
    {
        $request = new Request();
        if ($request->isPost()) {

            // Kiểm tra CSRF Token
            $token = session_get_once("token");
            if ($token != $request->getValue('token')) {
                App::$app->loadError("405", [
                    "message" => "Form không được xác thực !"
                ]);
                die();
            }

            $file = $_FILES['qrcode']['tmp_name'];

            $qrcode = new QrCodeHelper();
            $link = $qrcode->scan($file);
            if($link){
                redirect($link);
            }
        }
        redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
}