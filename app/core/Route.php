<?php

namespace App\Core;

class Route{

    public function handleRoute($url)
    {
        $routes = Config::get('routes');
        $url = trim($url, '/');
        if (empty($url))
            $url = "/";
        $handleUrl = $url;
        foreach($routes as $key => $value){
            if (preg_match("~". $key . "~is", $handleUrl))
            {
                $handleUrl = preg_replace("~". $key ."~", $value, $handleUrl);
            }
        }
        return $handleUrl;
    }
}