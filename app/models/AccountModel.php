<?php

namespace App\Models;
use App\Core\Model;
use Respect\Validation\Validator as v;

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
    $row = $this->db->table("accounts")->select("*")
      ->where("username", '=', $username)->first();
    return $row;
  }

  public function getAccountById($account_id = "")
  {
    if (!isset($account_id))
      $account_id = $this->account_id;
    $row = $this->db->table("accounts")->select("*")
      ->where("account_id", '=', $account_id)->first();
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

    // $this->db->table(tableName: "users")
    // ->update($data)
    // ->where("user_id", "=", $user_id)
    // ->execute();

    $field = "";
    foreach ($data as $key => $value) {
      $field .= "$key = :$key ,";
    }
    $data['account_id'] = $account_id;
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    $field = trim($field, ",");
    $this->db->query("UPDATE accounts SET $field WHERE account_id=:account_id", $data);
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

}