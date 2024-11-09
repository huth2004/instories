<?php
namespace App\Core;
class Request{
    public function getMethod(){
        return strtolower($_SERVER['REQUEST_METHOD']);
    }
    public function isAjax(){
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')?true:false;
    }
    public function isPost(){
        return ($this->getMethod() == 'post')?true:false;
    }
    public function isGet(){
        return ($this->getMethod() == 'get')?true:false;
    }
    public function getData(){
        $data=[];
        if($this->isGet()){
            if(!empty($_GET)){
                foreach($_GET as $key=>$value){
                    if(is_array($value)){
                        $data[$key]=filter_input(INPUT_GET,$key,FILTER_REQUIRE_ARRAY);
                    } else {
                        $data[$key]=filter_input(INPUT_GET,$key);
                    }    
                }
            }
        }
        if($this->isPost()){
            if(!empty($_POST)){
                foreach($_POST as $key=>$value){
                    if(is_array($value)){
                        $data[$key]=filter_input(INPUT_POST,$key,FILTER_REQUIRE_ARRAY);
                    } else {
                        $data[$key]=filter_input(INPUT_POST,$key);
                    }    
                }
            }

            if(!empty($_FILES)){
                foreach($_FILES as $key => $value){
                    if(is_array($value['name'])){
                        $data[$key] = [];
                        foreach($value['name'] as $index => $name){
                            $data[$key][$index] = [
                                'name' => $name,
                                'type' => $value['type'][$index],
                                'tmp_name' => $value['tmp_name'][$index],
                                'error' => $value['error'][$index],
                                'size' => $value['size'][$index]
                            ];
                        }
                    } else {
                        $data[$key] = [
                            'name' => $value['name'],
                            'type' => $value['type'],
                            'tmp_name' => $value['tmp_name'],
                            'error' => $value['error'],
                            'size' => $value['size']
                        ];
                    }
                }
            }
        }
        return $data;
    }
    public function getValue($key){
        $data=$this->getData();
        return $data[$key]??null;
    }
}