<?php

namespace App\Core;
use PDO;
use PHPMailer\PHPMailer\PHPMailer;
use App\App;
use Exception;

class Connection{
    private static $instance = null;
    private $connection=[];
    private function __construct(){
        //database connection
        try{
            $database = Config::getInstance()->get('database');
            //dns
            $dns = "mysql:host={$database['host']};dbname={$database['name']}";
            //option
            $option = [
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ];
            //connection
            $pdo = new PDO($dns,$database['user'],$database['pass'],$option);
            $this->connection['database'] = $pdo;
        }
        catch(Exception $ex){
            $mess=$ex->getMessage();
            App::$app->loadError('database',['message'=>$mess]);
            die();
        }

        //mail connection
        try{
            $mail = Config::getInstance()->get('mail');
            $phpMailer = new PHPMailer(true);
            $phpMailer->isSMTP();
            $phpMailer->Host = $mail['host'];
            $phpMailer->SMTPAuth = true;
            $phpMailer->Username = $mail['user'];
            $phpMailer->Password = $mail['pass'];
            $phpMailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $phpMailer->Port = $mail['port'];
            $this->connection['mail'] = $phpMailer;
        }
        catch(Exception $ex){
            $mess=$ex->getMessage();
            App::$app->loadError('mail',['message'=>$mess]);
            die();
        }
    }
    public function get($key){
        return $this->connection[$key];
    }
    public static function getInstance(){
        if(self::$instance == null){
            self::$instance = new Connection();
        }
        return self::$instance;
    }
}