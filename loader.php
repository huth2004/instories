<?php
//directory root
define('_DIR_ROOT',__DIR__);

//web root
if(count(explode('/',_DIR_ROOT))!=1){
    $folder=explode('/',_DIR_ROOT);//Mac OS
}
else{
    $folder=explode('\\',_DIR_ROOT);//Window & Linux
}
if(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']=='on'){
    $web_root = 'https://'.$_SERVER['HTTP_HOST'].'/'.end($folder);
}
else{
    $web_root = 'http://'.$_SERVER['HTTP_HOST'].'/'.end($folder);
}
define('_WEB_ROOT',$web_root);

//load config
// $configs_dir=scandir('configs');
// if(!empty($configs_dir)){
//     foreach($configs_dir as $item){
//         if($item!='.'&&$item!='..'&&file_exists('configs/'.$item)){
//             require_once 'configs/'.$item;
//         }
//     }
// }

require_once "configs/routes.php";
//load app
require_once "core/Route.php";
require_once 'app/App.php';

//load core
require_once "core/Controller.php";
require_once "core/Model.php";