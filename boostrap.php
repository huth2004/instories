<?php
//directory root
define('DIR_ROOT',__DIR__);

//web root
// $folder = explode(DIRECTORY_SEPARATOR, __DIR__);
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on') {
    // $web_root = 'https://' . $_SERVER['HTTP_HOST'] . '/' . end($folder);
    $web_root = 'https://' . $_SERVER['HTTP_HOST'] ;
} else {
    // $web_root = 'http://' . $_SERVER['HTTP_HOST'] . '/' . end($folder);
    $web_root = 'http://' . $_SERVER['HTTP_HOST'] ;
}
define('WEB_ROOT',$web_root);


// Load autoload
require_once "vendor/autoload.php";

// Quản lý biến môi trường
$dotenv = Dotenv\Dotenv::createImmutable(DIR_ROOT);
$dotenv->load();

// require_once DIR_ROOT . '/app/core/Config.php';

//load DB
// if (!empty(Config::get('database')))
// {
    // require_once DIR_ROOT . '/app/core/Connection.php';
    // require_once DIR_ROOT . '/app/core/QueryBuilder.php';
    // require_once DIR_ROOT . '/app/core/Database.php';
// }

//load app
// require_once DIR_ROOT . '/app/core/Route.php';
// require_once DIR_ROOT . '/app/App.php';

//load core
// require_once DIR_ROOT . '/app/core/Controller.php';
// require_once DIR_ROOT . '/app/core/Model.php';