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

//load config
$configs_dir=scandir(DIR_ROOT . '/configs');
if(!empty($configs_dir)){
    foreach($configs_dir as $item){
        if($item!='.' && $item!='..' && file_exists(DIR_ROOT . "/configs/{$item}")){
            require_once DIR_ROOT . "/configs/{$item}";
        }
    }
}

//load DB
if (!empty($config['database']))
{
    require_once DIR_ROOT . '/core/Connection.php';
    require_once DIR_ROOT . '/core/Database.php';
}

//load app
require_once DIR_ROOT . '/core/Route.php';
require_once DIR_ROOT . '/app/App.php';

//load core
require_once DIR_ROOT . '/core/Controller.php';
require_once DIR_ROOT . '/core/Model.php';