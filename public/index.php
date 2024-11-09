<?php
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');
if (!isset($_SESSION['token']))
    $_SESSION['token'] = md5(uniqid());

if (!isset($_COOKIE['theme'])) {
    $_COOKIE['theme'] = 'light';
}
use App\App;
require_once "../bootstrap.php";
$app = new App();