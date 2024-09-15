<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

if (isLogin())
{
    $token = getSession("loginToken");
    deleteDB("tokenLogin", "token = '$token'");
    removeSession("tokenLogin");
    redirect("?modules=auth&action=login");
}