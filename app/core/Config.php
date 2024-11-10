<?php

namespace App\Core;

class Config
{
    private static $instance = null;
    private $config = [];
    public function __construct()
    {
        $this->config = [
            'app' => [
                'name' => '',
                'url' => '',
                'debug' => true
            ],
            'routes' => [
                '/' => '\Home',
                '/home' => '\Home',
                '/search' => '\Home@search',
                '/login' => '\Auth\Login',
                '/register' => '\Auth\Register',
                '/active' => '\Auth\Verify',
                '/forgot' => '\Auth\Forgot',
                '/reset' => '\Auth\Reset',
                '/logout' => '\Auth\Logout',
                '/profile' => '\Profile',
                '/setting' => '\Setting',
                '/friend' => '\Friend',
                '/post' => '\Post',
                '/like' => '\Like',
                '/story' => '\Story',
            ],
            'recaptcha' => [
                'site_key' => '',
            ],
            'mail' => [
                'host' => $_ENV['MAIL_HOST'],
                'port' => $_ENV['MAIL_PORT'],
                'user' => $_ENV['MAIL_USER'],
                'pass' => $_ENV['MAIL_PASS'],
                'name' => $_ENV['MAIL_NAME']
            ],
            'database' => [
                'host' => $_ENV['DB_HOST'],
                'name' => $_ENV['DB_NAME'],
                'user' => $_ENV['DB_USER'],
                'pass' => $_ENV['DB_PASS']
            ]
        ];
    }

    public function get($key)
    {
        return $this->config[$key];
    }
    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new Config();
        }
        return self::$instance;
    }
}