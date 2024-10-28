<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Request;
class Home extends Controller
{
    public $userModel = 'UserModel', $friendModel = 'FriendModel';
    function __construct()
    {
        if (!isset($_SESSION['user_id'])) {
            redirect('/login');
        }
        parent::__construct();
        $this->loadAllData();
        $this->userModel = $this->loadModel($this->userModel);
        $this->friendModel = $this->loadModel($this->friendModel);
    }
    function index()
    {
        $this->renderView('home/index', $this->data);
    }
    function search()
    {
        $request = new Request();
        $name = $request->getValue('name');
        $name = str_replace(' ', '', $name);
        if($request->isAjax()){
            $_SESSION['search_query'] = $name;
        }
    }

    function result($action = '')
    {
        $request = new Request();
        if (!$request->isAjax()){
            redirect('/home/search');
        }
        $user_id = $request->getValue('user_id');
        switch ($action) {
            case 'select':
                $user = $this->userModel->getUser($user_id);
                if (!empty($user)) {
                    if (!isset($_SESSION['search_recent'])) {
                        $_SESSION['search_recent'] = [];
                    }
                    array_unshift($_SESSION['search_recent'], $user_id);
                }
                break;
            case 'add':
                $user = $this->userModel->getUser($user_id);
                if (!empty($user)) {
                    if (!isset($_SESSION['search_recent'])) {
                        $_SESSION['search_recent'] = [];
                    }
                    if (!isset($_SESSION['search_fav'])) {
                        $_SESSION['search_fav'] = [];
                    }
                    array_unshift($_SESSION['search_recent'], $user_id);
                    array_unshift($_SESSION['search_fav'], $user_id);
                }
                break;
            case 'delete':
                if (($key = array_search($user_id, $_SESSION['search_recent'])) !== false) {
                    unset($_SESSION['search_recent'][$key]);
                }
                if (($key = array_search($user_id, $_SESSION['search_fav'])) !== false) {
                    unset($_SESSION['search_fav'][$key]);
                }
                break;
            default:
                redirect('/profile/' . $user_id);
                break;
        }
    }
}
