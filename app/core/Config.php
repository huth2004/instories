<?php

class Config {
    private static $config = [
        'app' => [
            'name' => '',
            'url' => '',
            'debug' => true
        ],
        'routes' => [
            'default' => 'home',
            'trang-chu' => 'home/index'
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
            'host' => 'localhost',
            'user' => 'root',
            'pass' => 'root',
            'db' => 'Social'
        ]
    ];

    public static function get($key) {
        return self::$config[$key] ?? null;
    }
}