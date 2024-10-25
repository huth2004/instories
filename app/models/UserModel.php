<?php
namespace App\Models;
use App\Core\Model;

class UserModel extends Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function tableFill()
    {
        return 'users';
    }
    public function fieldFill()
    {
        return '*';
    }
    public function primaryKey()
    {
        return 'user_id';
    }
    public function me()
    {
        return $_SESSION['user_id'] ?? "";
    }

    // Lấy đối tượng User bằng user_id
    public function getUserById($user_id)
    {
        $data = $this->find($user_id);
        return $data;
    }

    // Lấy Id của user thông qua username
    public function getIdByUsername($username)
    {
        $row = $this->db->table("accounts")
            ->join("users", "accounts.account_id = users.account_id")
            ->select("user_id")->where("accounts.username", "=", $username)
            ->first();
        if (!empty($row))
            return $row['user_id'];
        return null;
    }

    public function update($user_id, $data = [])
    {
        // Update User

        // $this->db->table(tableName: "users")
        // ->update($data)
        // ->where("user_id", "=", $user_id)
        // ->execute();

        foreach ($data as $key => $value) {
            $field .= "$key = :$key ,";
        }
        $data['user_id'] = $user_id;
        $field = trim($field, ",");
        $this->db->query("UPDATE users SET $field WHERE user_id=:user_id", $data);
    }

    public function search($name)
    {
        $data = $this->db->table($this->tableFill())
            ->select($this->fieldFill())
            ->whereLike('name', "%$name%")
            ->get();
        return $data;
    }
}