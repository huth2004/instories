<?php

namespace App\Models;
use App\App;
use App\Core\Model;
// Validate
use Respect\Validation\Validator as v;

// Php Mailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class AccountModel extends Model
{
  private $email, $phone, $username, $password, $account_id;
  public function __construct()
  {
    parent::__construct();
  }

  public function tableFill()
  {
    return 'accounts';
  }
  public function fieldFill()
  {
    return '*';
  }
  public function primaryKey()
  {
    return 'account_id';
  }

  public function me()
  {
    return $_SESSION['account_id'] ?? "";
  }

  public function fill($data)
  {
    $this->phone = $data['phone'] ?? "";
    $this->email = $data['email'] ?? "";
    $this->username = $data['username'] ?? "";
    $this->password = isset($data['password']) ?
      password_hash($data['password'], PASSWORD_DEFAULT) : "";
    return $this;
  }

  public function createAccount($data)
  {
    // Tạo account
    $dataAccount = [
      'username' => $data['username'],
      'password' => password_hash($data['password'], PASSWORD_DEFAULT),
    ];
    $this->db->table('accounts')->insert($dataAccount)->execute();
    $account_id = $this->db->lastInsertId();

    // Tạo user
    $dataUser = [
      "account_id" => $account_id,
      "name" => $data['name'],
      "avatar" => "user.jpg"
    ];
    $this->db->query(
      "INSERT INTO users(account_id, name, avatar) VALUES (:account_id, :name, :avatar)",
      $dataUser
    );
  }

  public function getAccountByUsername($username = '')
  {
    if (!isset($username))
      $username = $this->username;
    $row = $this->db->table("accounts")
      ->select("*")
      ->where("username", '=', $username)
      ->first();
    return $row;
  }

  public function getAccountByEmail($email = '')
  {
    if (!isset($email))
      $email = $this->email;
    $row = $this->db->table("accounts")
      ->select("*")
      ->where("email", '=', $email)
      ->first();
    return $row;
  }

  public function getAccountById($account_id = "")
  {
    if (!isset($account_id))
      $account_id = $this->account_id;
    $row = $this->db->table("accounts")
      ->select("*")
      ->where("account_id", '=', $account_id)
      ->first();
    return $row;
  }


  public function getIdByUsername($username)
  {
    $row = $this->getAccountByUsername($username);
    if (!empty($row))
      return $row['account_id'];
    return null;
  }

  public function update($account_id, $data = [])
  {
    // Update Account

    $this->db->table(tableName: "accounts")
    ->update($data)
    ->where("account_id", "=", $account_id)
    ->execute();
  }

  public function setPassword($account_id, $password)
  {
    // Update password
    $password = password_hash($password, PASSWORD_DEFAULT);

    $this->db->table("accounts")
      ->update(['password' => $password])
      ->where("account_id", "=", $account_id)
      ->execute();
  }

  // Tạo token 
  public function createEmailToken($account_id, $email, $token)
  {
    $data = [
      "account_id" => $account_id,
      "email" => $email,
      "token" => $token,
      "verified" => 0
    ];

    // Insert emailverifications
    $this->db->table("emailverifications")
      ->insert($data)
      ->execute();
  }

  public function deleteEmailToken($email)
  {
    // Delete emailverifications
    $this->db->table("emailverifications")
      ->delete()
      ->where("email", "=", $email)
      ->execute();
  }

  public function checkEmailToken($email, $token)
  {
    $row = $this->db->table("emailverifications")
      ->select("email")
      ->where("token", "=", $token)
      ->where("email", "=", $email)
      ->first();
    return $row;
  }


  // Email, Username, Password, Password Confirm
  // Address, Phone
  public function validate($data = [])
  {
    // Mảng chứa các lỗi
    $errors = [];

    // -----------  Username --------------
    if (isset($data['username'])) {
      $username = trim($data['username']);
      if (empty($username))
        $errors['username']['require'] = "Vui lòng nhập tên đăng nhập";
      else if (!v::regex('/^[a-zA-Z0-9]*$/')->validate($username))
        $errors['username']['format'] = "Tên đăng nhập không được chứa kí tự đặc biệt";
      else if (!v::regex('/^[A-Za-z]{1,}/')->validate($username))
        $errors['username']['format'] = "Tên đăng nhập phải bắt đầu là ký tự";
      else if (!v::length(4, 32)->validate($username))
        $errors['username']['format'] = "Tên đăng nhập phải lớn hơn 4 và bé hơn 32 ký tự";
    }

    // -----------  Email --------------
    if (isset($data['email'])) {
      $email = trim($data['email']);
      if (empty($email))
        $errors['email']['require'] = "Vui lòng nhập email";
      else if (!v::email()->validate($email))
        $errors['email']['format'] = "Email không hợp lệ";
    }

    // -----------  Password --------------
    if (isset($data['password'])) {
      $password = trim($data['password']);
      if (empty($password))
        $errors['password']['require'] = "Vui lòng nhập mật khẩu";
      else if (!v::length(8, )->validate($password))
        $errors['password']['format'] = "Mật khẩu phải lớn hơn 8 ký tự";
    }

    // -----------  Password Confirm --------------
    if (isset($data['password_confirm'])) {
      $password_confirm = trim($data['password_confirm']);
      if (empty($password_confirm))
        $errors['password_confirm']['require'] = "Vui lòng nhập lại mật khẩu";
      else if (strcmp($password, $password_confirm) != 0)
        $errors['password_confirm']['format'] = "Mật khẩu nhập lại không đúng";
    }

    // ------------ Phone ------------
    if (isset($data['phone_number'])) {
      $phone_number = trim($data['phone_number']);
      if (empty($phone_number))
        $errors['phone_number']['require'] = "Vui lòng nhập số điện thoại";
      else if (!v::regex('/^(03|05|07|08|09|01[2|6|8|9])+([0-9]{8})\b$/')->validate($phone_number))
        $errors['phone_number']['format'] = "Số điện thoại không hợp lệ";
    }


    // ---------- Name --------------
    if (isset($data['name'])) {
      $name = trim($data['name']);
      if (empty($name))
        $errors['name']['require'] = "Vui lòng nhập họ tên";
      else if (!v::regex('/^([a-zA-Z\sÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]*)$/')->validate($name))
        $errors['name']['format'] = "Họ tên không hợp lệ";
    }

    // -----------  Address --------------
    if (isset($data['address'])) {
      $address = trim($data['address']);
      if (empty($address))
        $errors['address']['require'] = "Vui lòng nhập địa chỉ";
      else if (!v::regex('/^[A-Za-z]{1,}/')->validate($address))
        $errors['address']['format'] = "Địa chỉ không hợp lệ";
    }
    return $errors;
  }

  public function sendMail($email, $subject, $content)
  {
    //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);
    $check = 1;
    try {
      //Server settings
      $mail->CharSet = "UTF-8";
      $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
      $mail->isSMTP();                                            //Send using SMTP
      $mail->Host = 'smtp.gmail.com';                     //Set the SMTP server to send through
      $mail->SMTPAuth = true;                                   //Enable SMTP authentication
      $mail->Username = 'kakashivncm123@gmail.com';                     //SMTP username
      $mail->Password = 'lxeksevjywkcyyqn';                               //SMTP password
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
      $mail->Port = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

      //Recipients
      $mail->setFrom('kakashivncm123@gmail.com', 'Trần Thanh Phúc'); // Địa chỉ gửi
      $mail->addAddress($email);     // Địa chỉ nhận

      //Content
      $mail->isHTML(true);                                  //Set email format to HTML

      $mail->Subject = $subject;      // Tiêu đề
      $mail->Body = $content;      // Thân Email


      $sendMainStatus = $mail->send();
      if ($sendMainStatus) {
        return true;
      }
    } catch (Exception $e) {
      $check = 0;
      App::$app->loadError("sendMail", ["message" => $mail->ErrorInfo]);
      return $check;
    }
    return $check;
  }
}