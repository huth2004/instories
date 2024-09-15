<?php

// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

// Kiểm tra đăng nhập
// if (isLogin())
// {
//     redirect("?modules=home&action=dashboard");
// }

// Xử lý form
if (isPost()) {
    $inputUser = filterInput();
    $errorArr = []; // Mảng chứa lỗi

    // Name: Không để trống
    if (empty($inputUser['fullname']))
        $errorArr['fullname']['required'] = "Vui lòng nhập họ tên!";

    // Email: Khống trống, định dạng, chưa tồn tại
    if (empty($inputUser['email']))
        $errorArr['email']['required'] = "Vui lòng nhập email!";
    else if (!isEmail($inputUser['email']))
        $errorArr['email']['format'] = "Định dạng email không đúng!";
    else {
        $email = $inputUser['email'];
        $sql = "SELECT * FROM `users` WHERE email = '$email'";
        if (getRow($sql) > 0) {
            $errorArr['email']['unique'] = "Email đã tồn tại!";
        }
    }

    // Phone: Không trống, định dạng
    if (empty($inputUser['phone']))
        $errorArr['phone']['required'] = "Vui lòng nhập số điện thoại!";
    else if (!isPhone($inputUser['phone']))
        $errorArr['phone']['format'] = "Định dạng số điện thoại không đúng!";

    // Password: Không trống, lớn hơn 8 ký tự
    if (empty($inputUser['password']))
        $errorArr['password']['required'] = "Vui lòng nhập mật khẩu!";
    else if (strlen($inputUser['password']) < 8)
        $errorArr['password']['min'] = "Mật khẩu phải lớn hơn 8 ký tự!";

    // Password_confirm: Không trống, khớp với mật khẩu
    if (empty($inputUser['password_confirm']))
        $errorArr['password_confirm']['required'] = "Vui lòng nhập lại mật khẩu!";
    else if (($inputUser['password_confirm']) != $inputUser['password'])
        $errorArr['password_confirm']['match'] = "Mật khẩu nhập lại không đúng!";

    if (empty($errorArr)) {

        // Token để active tài khoản
        $activeToken = sha1(uniqid());

        // Gửi mail kích hoạt
        $to = $inputUser['email'];
        $subject = 'Kích hoạt tài khoản';
        $message = "Xin chào " . $inputUser['fullname'] . ", vui lòng kích hoạt tài khoản theo liên kết dưới đây: <br>";
        $message .= _WEB_HOST . "?modules=auth&action=active&token=" . $activeToken;
        $sendMailStatus = sendMail($to, $subject, $message);

        if ($sendMailStatus) {
            // Insert DB
            $dataInsert = [
                "fullname" => $inputUser['fullname'],
                "email" => $inputUser['email'],
                "phone" => $inputUser['phone'],
                "password" => password_hash($inputUser['password'], PASSWORD_DEFAULT),
                // "password" => $inputUser['password'],
                "activeToken" => $activeToken,
                "create_at" => date("Y-m-d H:i:s")
            ];
            $insertStatus = insert('users', $dataInsert);
            if ($insertStatus) {
                echo "Đăng ký thành công!<br>Vui lòng kiểm tra gmail để kích hoạt tài khoản!";
            }
        } 
        else {
            echo "Hệ thống đang bận!<br>Vui lòng thử lại sau!";
        }
    }
    else {
        echo "Lỗi (VALIDATE)";
    }
    
    echo "<pre>";
    print_r($inputUser);
    echo "</pre>";

    echo "<pre>";
    print_r($errorArr);
    echo "</pre>";
}

$data = [
    "pageTitle" => "Đăng Ký"

];

layouts("header", $data);
?>

<div class="row">
    <div class="col-4 " style="margin: 50px auto">
        <form action="#" method="POST">
            <p class="text-center fs-2 fw-semibold">Đăng ký</p>

            <div class="form-group  mg-form">
                <label for="fullname">Họ tên:</label>
                <input type="fullname" name="fullname" id="fullname" class="form-control" placeholder="Họ tên">
            </div>

            <div class="form-group  mg-form">
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" class="form-control" placeholder="Email">
            </div>

            <div class="form-group  mg-form">
                <label for="phone">Số điện thoại:</label>
                <input type="text" name="phone" id="phone" class="form-control" placeholder="Số điện thoại">
            </div>

            <div class="form-group  mg-form">
                <label for="password">Mật khẩu:</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Mật khẩu">
            </div>

            <div class="form-group  mg-form">
                <label for="password_confirm">Nhập lại mật khẩu:</label>
                <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                    placeholder="Nhập lại mật khẩu">
            </div>

            <button type="submit" class="btn btn-primary mg-btn">Đăng Ký</button>
            <hr>
            <p class=" text-center"><a class="text-decoration-none" href="?modules=auth&action=login">Đăng nhập</a></p>
            <p class=" text-center"><a class="text-decoration-none" href="?modules=auth&action=forgot">Quên mật khẩu</a>
            </p>

        </form>
    </div>
</div>


<?php
layouts("footer");