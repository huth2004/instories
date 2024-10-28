<?php
session_start();
if(!isset($_COOKIE['theme'])){
    $_COOKIE['theme'] = 'light';
}
use App\App;
require_once "../bootstrap.php";
$app = new App();