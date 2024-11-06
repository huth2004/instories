<?php

namespace App\Core;
use PDO;
use App\App;
use Exception;
// Php Mailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

class Connection
{
    private static $instance = null;
    private $connection = [];
    private function __construct()
    {
        //database connection
        try {
            $database = Config::getInstance()->get('database');
            //dns
            $dns = "mysql:host={$database['host']};dbname={$database['name']}";
            //option
            $option = [
                PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ];
            //connection
            $pdo = new PDO($dns, $database['user'], $database['pass'], $option);
            $this->connection['database'] = $pdo;
        } catch (Exception $ex) {
            $mess = $ex->getMessage();
            App::$app->loadError('connection', [
                'type' => "cơ sở dữ liệu",
                'message' => $mess
            ]);
            die();
        }

        //mail connection
        try {
            $mail = Config::getInstance()->get('mail');
            $mailer = new PHPMailer(true);

            //Server settings
            $mailer->CharSet = "UTF-8";
            $mailer->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
            $mailer->isSMTP();                                            //Send using SMTP
            $mailer->Host = $mail['host'];                     //Set the SMTP server to send through
            $mailer->SMTPAuth = true;                                   //Enable SMTP authentication
            $mailer->Username = $mail['user'];                     //SMTP username
            $mailer->Password = $mail['pass'];                               //SMTP password
            $mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mailer->Port = $mail['port'];                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
            $mailer->isHTML(true);                                  //Set email format to HTML


            // $mailer->addAddress("phucb2205955@student.ctu.edu.vn");     // Địa chỉ nhận

            // //Content

            // $subject = "Test Email";
            // $content = "Test gmail";
            // $mailer->Subject = $subject;      // Tiêu đề
            // $mailer->Body = $content;      // Thân Email
            // $sendMainStatus = $mailer->send();
            
            //Recipients
            $mailer->setFrom($mail['user'], $mail['name']);
            $this->connection['mail'] = $mailer;// Địa chỉ gửi
        } catch (Exception $ex) {
            $mess = $ex->getMessage();
            App::$app->loadError("connection", [
                "type" => "email",
                "message" => $mailer->ErrorInfo
            ]);
            die();
        }
    }
    public function get($key)
    {
        return $this->connection[$key];
    }
    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new Connection();
        }
        return self::$instance;
    }
}