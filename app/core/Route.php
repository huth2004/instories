<?php
namespace App\Core;

class Route{
    public static function handleRoute($url)
    {
        $routes = Config::getInstance()->get('routes');
        $urlArr = array_values(array_filter(explode('/', $url)));

        $url = '/'.($urlArr[0]??'');
        unset($urlArr[0]);
        $urlArr = array_values($urlArr);

        $routeArr = array_values(array_filter(explode('?', $url)));
        $route = $routeArr[0]??$url;
        foreach($routes as $key => $value){
            if (preg_match("~^". $key . "$~is", $route))
            {
                $route = preg_replace('~^'. $key .'$~', $value, $route);
            }
        }

        $route = 'App\Controllers' . $route;
        if(!empty($urlArr)){
            if(!is_numeric($urlArr[0])){
                $route .= '@' . $urlArr[0];
                unset($urlArr[0]);
                $urlArr = array_values($urlArr);
            }
            else{
                $route .= '@index';
            }

            foreach($urlArr as $key => $value){
                $route .= '/'. $value;
            }
        }
        else{
            $route .= '@index';
        }
        
        return $route;
    }
}