<?php

namespace App\Models;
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
      'password' => $this->password,
    ];
    // Tạo account
    $this->db->table('accounts')->insert($data)->execute();
    $this->account_id = $this->db->lastInsertId();

    // Tạo user
    $this->db->query(
      "INSERT INTO users(account_id) VALUES (:account_id)",
      ["account_id" => $this->account_id]
    );
    $this->user_id = $this->db->lastInsertId();
  }

  public function getAccount($username = '')
  {
    if (!isset($username))
      $username = $this->username;
    $row = $this->db->table("accounts")->select("*")
      ->where("username", '=', $username)->first();
    return $row;
  }

  public function getAccountID($username)
  {
    $row = $this->getAccount($username);
    if (!empty($row))
      return $row['account_id'];
    return null;
  }

  public function getUserID($username)
  {
    $row = $this->db->table("accounts")
      ->join("users", "accounts.account_id = users.account_id")
      ->select("user_id")->where("accounts.username", "=", $username)
      ->first();
    if (!empty($row))
      return $row['user_id'];
    return null;
  }

}