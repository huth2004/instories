<!-- File quản lý chung, mặc định sẽ vào đây -->

<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

// Kiểm tra đăng nhập
if (!isLogin())
{
    echo"Truy cap khong hop le!";
    redirect('?modules=auth&action=login');
}

$login = getSession('loginToken');
$dataUser = selectOne("SELECT * FROM tokenlogin INNER JOIN
 users ON tokenlogin.user_id = users.id WHERE token = '$login'");

$data = [
"pageTitle" => "Dashboard",
];

layouts("header", $data);
?>

<h1>dashboard</h1>
<h2>Xin chao</h2>  <?= $dataUser['fullname']?>
<br/>
<button class="btn btn-primary"><a class="text-white text-decoration-none" href="?modules=auth&action=logout">Đăng xuất</a></button>
<a class="text-white text-decoration-none" href="?modules=auth&action=logout"><button class="btn btn-primary">Đăng xuất</button></a>


<?php
layouts("footer");
?>

