<?php

namespace App\Core;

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

    ];

    public static function get($key) {
        return self::$config[$key] ?? null;
    }
}