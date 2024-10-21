<?php

// Chuyển hướng
function redirect($location, array $data = [])
{
    foreach ($data as $key => $value) {
        $_SESSION[$key] = $value;
    }

    header('Location: ' . $location, true, 302);
    exit();
}

// Đọc và xóa một biến trong $_SESSION
function session_get_once($name, $default = null)
{
    $value = $default;
    if (isset($_SESSION[$name])) {
        $value = $_SESSION[$name];
        unset($_SESSION[$name]);
    }
    return $value;
}

// XSS prevention
function e($string)
{
    return htmlspecialchars($string);
}

function isLogin()
{
    return isset($_SESSION['user_id']);
}