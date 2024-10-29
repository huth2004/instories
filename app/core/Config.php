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
                '/login' => '\Auth\Login',
                '/register' => '\Auth\Register',
                '/active' => '\Auth\Verify',
                '/forgot' => '\Auth\Forgot',
                '/reset' => '\Auth\Reset',
                '/profile' => '\Profile',
                '/setting' => '\Setting',
                '/friend' => '\Friend',
                '/list-friend' => '\Friend@listFriend',
            ],
            'recaptcha' => [
                'site_key' => '',
            ],
            'mail' => [
                'host' => '',
                'port' => '',
                'user' => '',
                'pass' => ''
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