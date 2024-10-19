<?php

namespace App\Core;
use PDO;
use App\App;
use Exception;

class Connection{
    private static $instance = null;
    private $pdo = null;
    private function __construct($config){
        try{
            //dns
            $dns = 'mysql:dbname='.$_ENV['DB_NAME'].';host='.$_ENV['DB_HOST'];
            //option
            $option = [
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ];
            //connection
            $this->pdo = new PDO($dns,$_ENV['DB_USER'],$_ENV['DB_PASS'],$option);
        }
        catch(Exception $ex){
            $mess=$ex->getMessage();
            App::$app->loadError('database',['message'=>$mess]);
            die();
        }
    }
    public function getPDO(){
        return $this->pdo;
    }
    public static function getInstance($config){
        if(self::$instance == null){
            $connection = new Connection($config);
            self::$instance = $connection;
        }
        return self::$instance;
    }
}