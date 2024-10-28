<?php
namespace App\Services;
use App\Core\Service;
use App\Models\UserModel;

class UserService extends Service {
    private $model;
    function __construct() {
        $this->model = new UserModel();
    }
    public function search($name) {
        if(!empty($name)){
            return $this->model->search($name);
        }
        return [];
    }
    public function getUser($user_id) {
        return $this->model->getUser($user_id);
    }
}