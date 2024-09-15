<!-- Các hàm chung của project -->
<?php

// ----------- Kiểm tra truy cập hợp lệ không -----------
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

// ----------- Gọi Layout, Title trang -----------
function layouts($layoutName = "header", $data = [])
{
    if (file_exists(_WEB_PATH_TEMPLATES . '/layout/' . $layoutName . ".php"))
        require_once(_WEB_PATH_TEMPLATES . "/layout/" . $layoutName . ".php");
}

// ----------- Các hàm xử lý form -----------
function isGet()
{
    return $_SERVER['REQUEST_METHOD'] == "GET";
}

function isPost()
{
    return $_SERVER['REQUEST_METHOD'] == "POST";
}

// Xử lý input
function textInput($data)
{
    $data = trim($data); // Xóa khoảng trắng thừa
    $data = stripcslashes($data); // Xóa backslash
    $data = htmlspecialchars($data);   // Chuyển về định dạng html
    return $data;
}

function filterInput()
{
    $filterArr = []; // Mảng input đã được xử lý
    if (isGet()) {
        foreach ($_GET as $key => $value) {
            $filterArr[$key] = textInput($value);
        }
    }

    if (isPost()) {
        foreach ($_POST as $key => $value) {
            $filterArr[$key] = textInput($value);
        }
    }
    return $filterArr;
}

// Validate
function isEmail($data)
{
    return filter_var($data, FILTER_VALIDATE_EMAIL);
}

function isPhone($data)
{
    $pattern = "/^0[0-9]{9}$/";
    if (preg_match($pattern, $data))
        return true;
    return false;
}

// Hàm chuyển hướng
function redirect($path = "index.php")
{
    header("Location: " . $path);
}

// Kiểm tra trạng thái đăng nhập
function isLogin()
{
    $check = false;
    if (!empty(getSession("loginToken")))
    {
        $loginToken =  getSession("loginToken");
        $sql = "SELECT * FROM tokenLogin WHERE token = '$loginToken'";
        $tokenQuery = selectOne($sql);
        if (!empty($tokenQuery))
        {
            $check = true;
        }
        else
        {
            removeSession("loginToken");
        }
    }
    return $check;
}


//----------- Hàm gửi mail -----------
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($to, $subject, $content)
{

    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail -> CharSet = "UTF-8";
        $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth = true;                                   //Enable SMTP authentication
        $mail->Username = 'kakashivncm123@gmail.com';                     //SMTP username
        $mail->Password = 'rfvppfdrosobczox';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('kakashivncm123@gmail.com', 'Admin'); // Địa chỉ gửi
        $mail->addAddress($to);     // Địa chỉ nhận

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML

        $mail->Subject = $subject;      // Tiêu đề
        $mail->Body = $content;      // Thân Email


        $sendMainStatus = $mail->send();
        if ($sendMainStatus) {
            return true;
        }
        echo 'Gửi thành công';
    } catch (Exception $e) {
        echo "Gửi thất bại. Mailer Error: {$mail->ErrorInfo}";
    }
}