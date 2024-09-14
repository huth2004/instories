<?php
class Connection{
    private static $instance = null,$conn = null;
    private function __construct($config){
        try{
            //dns
            $dns = 'mysql:dbname='.$config['db'].';host='.$config['host'];
            //option
            $option = [
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ];
            //connection
            self::$conn = new PDO($dns,$config['user'],$config['pass'],$option);
        }
        catch(Exception $ex){
            $mess=$ex->getMessage();
            App::$app->loadError('database',['message'=>$mess]);
            die();
        }
    }
    public static function getInstance($config){
        if(self::$instance == null){
            $connection = new Connection($config);
            self::$instance=self::$conn;
        }
        return self::$instance;
    }
}