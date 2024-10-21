<?php

use App\Core\Model;
class AccountModel extends Model
{
  private $email, $phone, $username, $password, $account_id;
  private $user_id;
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

  public function fill($data)
  {
    $this->phone = $data['phone'] ?? "";
    $this->email = $data['email'] ?? "";
    $this->username = $data['username'] ?? "";
    $this->password = isset($data['password']) ?
      password_hash($data['password'], PASSWORD_DEFAULT) : "";
    return $this;
  }

  public function createAccount()
  {
    $data = [
      'phone_number' => $this->phone,
      'username' => $this->username,
      'password' => $this->password
    ];
    // $this->db->table('accounts')->insert($data)->buildQuery()->execute();
    // Tạo account
    $this->db->query("INSERT INTO accounts(phone_number, username, password, created_at, updated_at) VALUES (:phone_number, :username, :password, now(), now())", $data);
    $this->account_id = $this->db->lastInsertId();

    // Tạo user
    $this->db->query(
      "INSERT INTO users(account_id) VALUES (:account_id)",
      ["account_id" => $this->account_id]
    );
    $this->user_id = $this->db->lastInsertId();
  }

  public function getAccount()
  {
    $row = $this->db->table("accounts")->select("*")
      ->where("username", '=', $this->username)->first();
    return $row;
  }

  public function getAccountID()
  {
    $row = $this->getAccount();
    if (!empty($row))
      return $row['account_id'];
    return null;
  }

  public function getUserID()
  {
    $row = $this->db->table("accounts")
    ->join("users", "accounts.account_id = users.account_id")
    ->select("user_id")
    ->first();
    if (!empty($row))
      return $row['user_id'];
    return null;
  }

  public function checkLogin($data)
  {
    $errors = [];
    // Username
    $username = trim($data['username']);
    if (empty($username))
      $errors['username']['require'] = 'Vui lòng nhập tên đăng nhập.';

    // ------------ Password ------------
    $password = trim($data['password']);
    if (empty($password))
      $errors['password']['require'] = "Vui lòng nhập mật khẩu.";

    if (!empty($errors))
      return $errors;

    // Check DB
    $accountCheck = $this->db->table("accounts")->select("*")
      ->where("username", "=", $username)->first();
    if (empty($accountCheck)) {
      $errors['username']['empty'] = 'Username không tồn tại.';
    } else {
      // Xác thực thành công
      if (password_verify($password, $accountCheck['password']))
        return [];
      else
        $errors['password']['match'] = 'Mật khẩu không chính xác.';
    }
    return $errors;
  }

  public function validate(array $data): array
  {
    $errors = [];

    // ------------ Username ------------
    $username = trim($data['username']);
    if (!$username)
      $errors['username']['require'] = 'Vui lòng nhập tên đăng nhập.';
    else if (!preg_match("/^[A-Za-z]{1,}/", $username))
      $errors['username']['format'] = 'Tên đăng nhập phải bắt đầu bằng ký tự không viết dấu.';
    else if (strlen($username) < 4)
      $errors['username']['format'] = 'Tên đăng nhập phải lớn hơn 4 ký tự.';
    else if (strlen($username) > 28)
      $errors['username']['format'] = 'Tên đăng nhập phải nhỏ hơn 28 ký tự.';

    // Kiểm tra DB 
    $usernameCheck = $this->db->table("accounts")->select("account_id")
      ->where("username", "=", $username)
      ->first();
    if (!empty($usernameCheck))
      $errors['username']['unique'] = "Tên đăng nhập đã tồn tại.";

    // ------------ Phone ------------
    $phone = trim($data['phone']);
    if (!$phone)
      $errors['phone']['require'] = "Vui lòng nhập số điện thoại.";
    else {
      $validPhone = preg_match(
        '/^(03|05|07|08|09|01[2|6|8|9])+([0-9]{8})\b$/',
        $data['phone']
      );
      if (!$validPhone) {
        $errors['phone']['format'] = 'Số điện thoại không hợp lệ.';
      }
    }
    $phoneCheck = $this->db->table("accounts")->select("account_id")
      ->where("phone_number", "=", $phone)
      ->first();
    if (!empty($phoneCheck))
      $errors['phone']['unique'] = "Số điện thoại đã tồn tại.";

    // ------------ Password ------------
    $password = trim($data['password']);
    if (!$password)
      $errors['password']['require'] = "Vui lòng nhập mật khẩu.";
    else if (strlen($password) < 8) {
      $errors['password']['format'] = 'Mật khẩu phải lớn hơn 8 ký tự.';
    }

    // ------------ Password_confirm ------------
    $password_confirm = trim($data['password_confirm']);
    if (!$password_confirm)
      $errors['password_confirm']['require'] = "Vui lòng nhập lại mật khẩu.";
    else if ($password != $password_confirm) {
      $errors['password_confirm']['format'] = 'Mật khẩu nhập lại không đúng.';
    }

    // Email
    if (!empty($data['email'])) {
      $email = trim($data['email']);
      if (empty($email))
        $errors['email']['format'] = 'Vui lòng nhập email.';
      else if (!preg_match("/^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/", $email))
        $errors['email']['format'] = 'Email không hợp lệ.';
    }

    return $errors;
  }
}