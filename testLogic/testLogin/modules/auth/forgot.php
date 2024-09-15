<!-- Quên mật khẩu -->
<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

if (isPost()) {
    $inputUser = filterInput();

    //Kiểm tra DB
    $email = $inputUser['email'];
    $userQuery = selectOne("SELECT * FROM users WHERE email = '$email'");
    
    if (!empty($userQuery)) {

        //Tạo forgot token
        $forgotToken = uniqid();

        // Gửi gmail
        $to = $email;
        $subject = "Khôi phục tài khoản";
        $message = "Xin chào ". $userQuery['fullname'] . "<br>";
        $message .= "Vui lòng nhấn vào liên kết dưới đây để tạo lại mật khẩu: <br>";
        $message .= _WEB_HOST . "/?modules=auth&action=reset&token=$forgotToken";
        
        $sendMailStatus = sendMail($to, $subject, $message);
        if ($sendMailStatus)
        {
            // Update DB
            $data = [
                "forgotToken" => $forgotToken
            ];

            $updateStatus = update("users", $data, "email = '$email'");
            if ($updateStatus)
            {
                echo "Gửi thành công!<br>Vui lòng kiểm tra gmail.";
            }
        }
        else
        {
            echo "Hệ thống đang bận!<br>Vui lòng thử lại.";
        }
    }
    else
    {
        echo "Không tìm thấy email!<br>Vui lòng kiểm tra lại.";
    }
}

$data = [
    "pageTitle" => "Quên mật khẩu"
];

layouts("header", $data);
?>

<div class="row">
    <div class="col-4 " style="margin: 50px auto">
        <form action="" method="POST">
            <p class="text-center fs-2 fw-semibold">Quên mật khẩu</p>

            <div class="form-group  mg-form">
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" class="form-control" placeholder="Email">
            </div>

            <div class="form-group form-group-nav">
                <button type="" class="btn btn-primary" id="btn-cancel">Hủy</button>
                <script>
                    var cancel = document.getElementById("btn-cancel");
                    cancel.onfocus = (e) => {
                        location.href = "?modules=auth&action=login";
                    }
                </script>
                <button type="submit" class="btn btn-primary ">Tìm</button>
            </div>

        </form>
    </div>
</div>

<?php
layouts("footer", $data);