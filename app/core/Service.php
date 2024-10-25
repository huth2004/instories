<?php
namespace App\Core;
class Service
{
    public function validateData($data, $rules)
    {
        $errors = [];
        foreach($rules as $key => $rule){
            $rule = explode('|', $rule);
            foreach($rule as $r){
                if($r == 'required' && empty($data[$key])){
                    $errors[$key] = 'The '.$key.' field is required';
                }
                if($r == 'email' && !filter_var($data[$key], FILTER_VALIDATE_EMAIL)){
                    $errors[$key] = 'The '.$key.' field must be a valid email address';
                }
                if($r == 'number' && !is_numeric($data[$key])){
                    $errors[$key] = 'The '.$key.' field must be a number';
                }
            }
        }
        return $errors;
    }
}