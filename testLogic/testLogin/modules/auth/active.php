<!-- Kích hoạt tài khoản -->
<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

// Kiem tra token
$activeToken = filterInput()['token'];
if (!empty($activeToken))
{
    $tokenQuery = selectOne("SELECT id FROM users WHERE activeToken='$activeToken'");
    if (!empty($tokenQuery))
    {
        $userId = $tokenQuery['id'];

        // Update status
        $data = [
            "activeToken" => null,
            "status" => 1
        ];

        update("users", $data, "id = '$userId'");
        echo "Kích hoạt tài khoản thành công!";
    }
    else
    {
        echo "Liên kết không tồn tại hoặc đã hết hạn!";
    }
}
?>
