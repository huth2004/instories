<?php
//directory root
define('DIR_ROOT',__DIR__.DIRECTORY_SEPARATOR);

//web root
// $folder = explode(DIRECTORY_SEPARATOR, __DIR__);
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
    // $web_root = 'https://' . $_SERVER['HTTP_HOST'] . '/' . end($folder);
    $web_root = 'https://' . $_SERVER['HTTP_HOST'] . '/';
} else {
    // $web_root = 'http://' . $_SERVER['HTTP_HOST'] . '/' . end($folder);
    $web_root = 'http://' . $_SERVER['HTTP_HOST'] . '/' ;
}
define('WEB_ROOT',$web_root);


// Load autoload
require_once "vendor/autoload.php";

// Quản lý biến môi trường
$dotenv = Dotenv\Dotenv::createImmutable(DIR_ROOT);
$dotenv->load();