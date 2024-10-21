<?php

namespace App\Models;
use App\Core\Model;

class ValidateModel
{

    private $email;
    private $phone;
    private $username;
    private $password;
    private $password_confirm;
    private $name;
    private $birth;
    private $address;

    public function __construct($data)
    {
        if (isset($data['email']))
            $this->email = $this->setData($data['email']);
        if (isset($data['phone']))
            $this->phone = $this->setData($data['phone']);
        if (isset($data['username']))
            $this->username = $this->setData($data['username']);
        if (isset($data['password']))
            $this->password = $this->setData($data['password']);
        if (isset($data['password_confirm']))
            $this->password_confirm = $this->setData(data: $data['password_confirm']);
        if (isset($data['name']))
            $this->name = $this->setData($data['name']);
        if (isset($data['birth']))
            $this->birth = $this->setData($data['birth']);
        if (isset($data['address']))
            $this->address = $this->setData($data['address']);
    }

    public function setData($data, $default = "null")
    {
        return !empty($data) ? $data : $default;
    }

    public function validate()
    {
        // Mảng các lỗi
        $errors = [];

        // Email
        if (!empty($this->email)) {
            $email = trim($this->email);
            if (empty($email) || $email == "null")
                $errors['email']['require'] = 'Vui lòng nhập email.';
            else if (!preg_match("/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/", $email))
                $errors['email']['format'] = 'Email không hợp lệ.';
        }

        // ------------ Username ------------
        if (!empty($this->username)) {
            $username = trim($this->username);
            if (!$username || $username == "null")
                $errors['username']['require'] = 'Vui lòng nhập tên đăng nhập.';
            else if (!preg_match("/^[A-Za-z]{1,}/", $username))
                $errors['username']['format'] = 'Tên đăng nhập phải bắt đầu bằng ký tự không viết dấu.';
            else if (strlen($username) < 4)
                $errors['username']['format'] = 'Tên đăng nhập phải lớn hơn 4 ký tự.';
            else if (strlen($username) > 28)
                $errors['username']['format'] = 'Tên đăng nhập phải nhỏ hơn 28 ký tự.';
        }

        // ------------ Phone ------------
        if (!empty($this->phone)) {
            $phone = trim($this->phone);
            if (!$phone || $phone == "null")
                $errors['phone']['require'] = "Vui lòng nhập số điện thoại.";
            else {
                $validPhone = preg_match(
                    '/^(03|05|07|08|09|01[2|6|8|9])+([0-9]{8})\b$/',
                    $phone
                );
                if (!$validPhone) {
                    $errors['phone']['format'] = 'Số điện thoại không hợp lệ.';
                }
            }
        }

        // ------------ Password ------------
        if (!empty($this->password)) {

            $password = trim($this->password);
            if (!$password || $password == "null")
                $errors['password']['require'] = "Vui lòng nhập mật khẩu.";
            else if (strlen($password) < 8) {
                $errors['password']['format'] = 'Mật khẩu phải lớn hơn 8 ký tự.';
            }
        }

        // ------------ Password_confirm ------------
        if (!empty($this->password_confirm)) {
            $password_confirm = trim($this->password_confirm);
            if (!$password_confirm || $password_confirm == "null")
                $errors['password_confirm']['require'] = "Vui lòng nhập lại mật khẩu.";
            else if ($password != $password_confirm) {
                $errors['password_confirm']['format'] = 'Mật khẩu nhập lại không đúng.';
            }
        }

        // ------------ Name ------------
        if (!empty($this->name)) {
            $name = trim($this->name);
            if (empty($name) || $name == "null")
                $errors['name']['require'] = "Vui lòng nhập họ tên";

            // Regex tên tiếng việt
            else if (
                !preg_match("/^(([a-zA-Z\sÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìí
            òóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểỄ
            ỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸử
            ữựỳỵỷỹ]*)([a-zA-Z\s\'ÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâ
            ãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấ
            ầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộ
            ớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]*)([a-zA-Z\sÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèé
            êìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔ
            ỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]))*$/g", $name)
            )
                $errors['name']['format'] = "Họ tên không hợp lệ.";
        }

        // ------------ Birth ------------
        if (!empty($this->birth)) {
            $birth = trim($this->birth);
            if (empty($birth) || $birth == "null")
                $errors['birth']['require'] = "Vui lòng nhập ngày tháng.";

        }

        // ------------ Address ------------
        if (!empty($this->address)) {
            $address = trim($this->address);
            if (empty($address) || $address == "null")
                $errors['address']['require'] = "Vui lòng nhập địa chỉ.";

        }
        
        return $errors;
    }
}