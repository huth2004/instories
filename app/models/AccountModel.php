<?php

namespace App\Models;
use App\App;
use App\Core\Connection;
use App\Core\Model;
// Validate
use Respect\Validation\Validator as v;
// PhpMailer
use PHPMailer\PHPMailer\Exception;

class AccountModel extends Model
{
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

  public function createAccount($data)
  {
    // Tạo account
    $dataAccount = [
      'username' => $data['username'],
      'password' => password_hash($data['password'], PASSWORD_DEFAULT),
    ];
    $this->db->table($this->tableFill())
      ->insert($dataAccount)
      ->execute();
  }

  public function getAccountByField($field, $value)
  {
    $row = $this->db->table($this->tableFill())
      ->select("*")
      ->where($field, '=', $value)
      ->first();
    return $row;
  }

  public function update($account_id, $data = [])
  {
    // Update Account
    $this->db->table($this->tableFill())
      ->update($data)
      ->where("account_id", "=", $account_id)
      ->execute();
  }

  public function setPassword($account_id, $password)
  {
    // Update password
    $password = password_hash($password, PASSWORD_DEFAULT);

    $this->db->table($this->tableFill())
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
      ->and("email", "=", $email)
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
        $errors['username']['format'] = "Tên đăng nhập không được chứa ký tự đặc biệt";
      else if (!v::regex('/^[A-Za-z]{1,}/')->validate($username))
        $errors['username']['format'] = "Tên đăng nhập phải bắt đầu bằng chữ cái";
      else if (!v::length(4, 32)->validate($username))
        $errors['username']['format'] = "Tên đăng nhập phải có độ dài từ 4 - 32 ký tự";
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
        $errors['password']['format'] = "Mật khẩu phải từ 8 ký tự trở lên";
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
      else if (!v::regex('/^([a-zA-Z\sÀÁÂÃÈÉÊÌÍÒÓÔÕÙÚĂĐĨŨƠàáâãèéêìíòóôõùúăđĩũơƯĂẠẢẤẦẨẪẬẮẰẲẴẶẸẺẼỀỀỂưăạảấầẩẫậắằẳẵặẹẻẽềềểỄỆỈỊỌỎỐỒỔỖỘỚỜỞỠỢỤỦỨỪễệỉịọỏốồổỗộớờởỡợụủứừỬỮỰỲỴÝỶỸửữựỳỵỷỹ]*)$/')->validate($address))
        $errors['address']['format'] = "Địa chỉ không hợp lệ";
    }
    return $errors;
  }

  public function sendMail($email, $subject, $content)
  {
    //Create an instance; passing `true` enables exceptions
    $mailer = Connection::getInstance()->get("mail");
    $check = 1;
    try {
      // To
      $mailer->addAddress($email);     // Địa chỉ nhận

      //Content
      $mailer->Subject = $subject;      // Tiêu đề
      $mailer->Body = $content;      // Thân Email

      $sendMainStatus = $mailer->send();
      if ($sendMainStatus) {
        return true;
      }
    } catch (Exception $e) {
      $check = 0;
      App::$app->loadError("sendMail", ["message" => $mailer->ErrorInfo]);
      return $check;
    }
    return $check;
  }
}