<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

// Kiểm tra token
$forgotToken = $_GET["token"];
if (empty($forgotToken)) {
    echo "Truy cap khong hop le!";
    die();
}

$tokenQuery = selectOne("SELECT * FROM users WHERE forgotToken = '$forgotToken'");
if (!empty($tokenQuery))
{
    // Validate
    if (isPost())
    {
        $userInput = filterInput();
        $errorArr = [];

        //  Mật khẩu: lớn hơn 8 ký tự
        if (textInput(strlen($userInput['password'])) < 8)
        {
            $errorArr["password"]["min"] = 'Mật khẩu phải lớn hơn 8 ký tự!';
        }

        // Nhập lại mật khẩu: Khớp với mật khẩu
        if (textInput($userInput['password_confirm']) != textInput($userInput['password']))
        {
            $errorArr["password_confirm"]["match"] = 'Nhập lại mật khẩu không đúng';
        }

        if (empty($errorArr))
        {
            // Update DB
            $dataUpdate = [
                "password" => password_hash($userInput["password"], PASSWORD_DEFAULT),
                "forgotToken" => null,
                "update_at" => date("Y-m-d H:i:s")
            ];
            $email = $tokenQuery['email'];
            $updateStatus = update("users", $dataUpdate, "email = '$email'");
            if ($updateStatus)
            {
                echo "Cập nhật mật khẩu thành công!";
                // redirect('?modules=auth&action=login');
            }
        }
        else
        {
            // In loi
        }

        echo "<pre>";
        print_r($userInput);
        echo "</pre>";

        echo "<pre>";
        print_r($errorArr);
        echo "</pre>";
    }
}
else{
    echo "Liên kết không tồn tại hoặc đã hết hạn!";
    die();
}

$data = [
    "pageTitle" => "Đặt lại mật khẩu"
];
layouts("header", $data);
?>

<div class="row">
    <div class="col-4 " style="margin: 50px auto">
        <form action="" method="POST">
            <p class="text-center fs-2 fw-semibold">Đặt lại mật khẩu</p>

            <div class="form-group  mg-form">
                <label for="password">Mật khẩu:</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Mật khẩu">
            </div>

            <div class="form-group  mg-form">
                <label for="password_confirm">Nhập lại mật khẩu:</label>
                <input type="password" name="password_confirm" id="password_confirm" class="form-control"
                    placeholder="Nhập lại mật khẩu">
            </div>

            <div class="form-group form-group-nav">
                <button type="" class="btn btn-primary" id="btn-cancel">Hủy</button>
                <script>
                    var cancel = document.getElementById("btn-cancel");
                    cancel.onfocus = (e) => {
                        location.href = "?modules=auth&action=login";
                    }
                </script>
                <button type="submit" class="btn btn-primary ">Đổi mật khẩu</button>
            </div>
        </form>
    </div>
</div>

<?php
layouts("footer", $data);