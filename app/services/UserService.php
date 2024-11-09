<?php
namespace App\Services;
use App\Core\Request;
use App\Core\Service;
use App\Models\UserModel;

class UserService extends Service {
    private $model;
    function __construct() {
        $this->model = new UserModel();
    }
    public function searchUser($name) {
        if(!empty($name)){
            return $this->model->search($name);
        }
        return [];
    }
    public function getUser($user_id) {
        $user = $this->model->getUser($user_id);
        if(!empty($user)){
            if(empty($user['avatar'])){
                $user['avatar'] = 'images/avatar/default.jpg';
            }
            if(empty($user['cover'])){
                $user['cover'] = 'images/cover/default.png';
            }
        }
        return $user;
    }
    public function uploadAvatar($user_id) {
        $request = new Request();
        if(!$request->isPost()){
            redirect('/profile');
        }

        $data = $request->getData();
        $rules = [
            'avatar' => 'required|image'
        ];

        $errors = $this->validateData($data,$rules);
        $avatar = $this->uploadFile($data['avatar'],'avatars');
        $this->model->update($user_id,['avatar'=>$avatar]);

        redirect('/profile');
    }

    public function uploadCover($user_id) {
        $request = new Request();
        if(!$request->isPost()){
            redirect('/profile');
        }

        $data = $request->getData();
        $rules = [
            'cover' => 'required|image'
        ];

        $errors = $this->validateData($data,$rules);
        $cover = $this->uploadFile($data['cover'],'covers');
        $this->model->update($user_id,['cover'=>$cover]);

        redirect('/profile');
    }
}