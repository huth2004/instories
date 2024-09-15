<!-- Chức năng đăng nhập tài khoản -->
<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
    die();
}

// Kiểm tra đăng nhập
if (isLogin())
{
    redirect("?modules=home&action=dashboard");
}


if (isPost()) {
    $inputUser = filterInput(); // Lấy input người dùng
    if (!empty(trim($inputUser['email'])) && !empty(trim($inputUser['email']))) {
        $email = $inputUser['email'];
        $password = $inputUser['password'];

        // Kiểm tra DB
        $userQuery = selectOne("SELECT * from users WHERE email = '$email'");
        if (!empty($userQuery)) {

            // Kiểm tra xem tài khoản kích hoạt chưa
            if ($userQuery['status'] == 1) {

                // Kiểm tra mật khẩu
                $passwordHash = $userQuery['password'];
                if (password_verify($password, $passwordHash)) {

                    // Tạo tokenLogin
                    $tokenLogin = sha1(uniqid());

                    // Insert vào DB
                    $dataInsert = [
                        "user_id" => $userQuery["id"],
                        "token" => $tokenLogin,
                        "create_at" => date("Y-m-d H:i:s"),
                    ];

                    // Token kiểm tra đăng nhập
                    setSession("loginToken", $tokenLogin);
                    insert("tokenLogin", $dataInsert);
                    redirect("?modules=home&action=dashboard");
                    
                } else {
                    echo "Mat khau khong dung!";
                }
            } else {
                echo "Email chưa được kích hoạt! <br>Vui lòng kiểm tra lại";
            }
        } else {
            echo "Email không tồn tại!";
        }
    } else {
        echo "Vui lòng nhập thông tin";
    }
}

$dataPage = [
    "pageTitle" => "Đăng Nhập"

];
layouts("header", $dataPage);


?>

<div class="row">
    <div class="col-4 " style="margin: 50px auto">
        <form action="#" method="POST">
            <p class="text-center fs-2 fw-semibold">Đăng nhập</p>
            <div class="form-group  mg-form">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email">
            </div>

            <div class="form-group  mg-form">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Mật khẩu">
            </div>

            <button type="submit" class="btn btn-primary mg-btn">Đăng nhập</button>
            <hr>
            <p class=" text-center"><a class="text-decoration-none" href="?modules=auth&action=register">Đăng ký</a></p>
            <p class=" text-center"><a class="text-decoration-none" href="?modules=auth&action=forgot">Quên mật khẩu</a>
            </p>

        </form>
    </div>
</div>

<?php
layouts("footer");