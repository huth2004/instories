<!-- Hàm liên quan đến session -->
<?php
    // Kiểm tra truy cập hợp lệ không
    if (!defined("_CODE"))
    {
        echo "<h3>Access denied!</h3>";
    }

// Tạo session
function setSession($key, $value)
{
    $_SESSION[$key] = $value;
    return true;
}

// Lấy session
function getSession($key='')
{
    if (empty($key))
        return $_SESSION;
    return $_SESSION[$key] ?? null;
}

// Xóa session
function removeSession($key="")
{
    if (!empty($key))
    {
        session_destroy(); // Xóa all session
        return true;
    }
    if (isset($_SESSION[$key]))
    {
        unset($_SESSION[$key]);
        return true;
    }
    return false;
}
