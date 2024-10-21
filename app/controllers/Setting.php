<?php

namespace App\Controllers;
use App\Core\Controller;
use App\Models\UserModel;
class Setting extends Controller
{
    private $model;
    private $data;
    private $user;
    private $dataUser;

    public function __construct()
    {
        parent::__construct();
        $this->model = $this->loadModel('SettingModel');
    }

    public function index()
    {
        if (!isLogin())
            redirect("/login");
        redirect("/setting/info");

    }

    public function info()
    {
        // Lấy id user
        $user_id = $_SESSION['user_id'];

        // Lấy ra tất cả thông tin của User
        $this->dataUser = $this->model->get($user_id);

        // Lấy thông tin của user
        $this->data['subData']['dataUser'] = $this->dataUser;

        $this->data['pageTitle'] = "Cài đặt";
        $this->data['page'] = "setting/info";
        $this->renderView("setting/client", $this->data);
    }

    public function security()
    {
        $this->data['pageTitle'] = "Cài đặt";
        $this->data['page'] = "setting/security";
        $this->renderView("setting/client", $this->data);
    }

    public function theme()
    {
        $this->data['pageTitle'] = "Cài đặt";
        $this->data['page'] = "setting/theme";
        $this->renderView("setting/client", $this->data);
    }

}