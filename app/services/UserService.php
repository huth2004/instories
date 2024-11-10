<?php
namespace App\Services;
use App\App;
use App\Core\Request;
use App\Core\Service;
use App\Models\UserModel;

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

        $avatar = $this->uploadFile($data['avatar'], 'avatars');
        $this->model->update($user_id, ['avatar' => $avatar]);

        redirect('/profile');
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
    
        $cover = $this->uploadFile($data['cover'], 'covers');
        $this->model->update($user_id, ['cover' => $cover]);

        redirect('/profile');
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
}