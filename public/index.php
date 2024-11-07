<?php
session_start();
// Tạo token cho phiên làm việc
if (!isset($_SESSION['token']))
    $_SESSION['token'] = md5(uniqid());

if (!isset($_COOKIE['theme'])) {
    $_COOKIE['theme'] = 'light';
}
use App\App;
require_once "../bootstrap.php";
$app = new App();