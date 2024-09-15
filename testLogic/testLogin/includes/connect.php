<!-- Kết nối Database -->
 <?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE"))
{
    echo "<h3>Access denied!</h3>";
}

// Kết nối
try{
    if (class_exists('PDO')) // Phòng trường hợp class PDO k có trong PHP
    {
        $dsn = "mysql:dbname="._DB.";host="._HOST.";"; // Chuẩn của dsn để nhập vào đối tượng PDO

        $options = [
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8', // Set utf8
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // Hiển thị các lỗi liên quan tới PDO
        ];
        $connect = new PDO($dsn, _USER, _PASS, $options);
    }
}
catch(Exception $e)
{
    echo $e->getMessage() . '<br>';
}
