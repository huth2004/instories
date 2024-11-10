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

    // Lấy đối tượng User bằng user_id
    public function getUser($user_id)
    {
        $data = $this->find($user_id);
        return $data;
    }

    // Lấy Id của user thông qua username
    public function getIdByUsername($username)
    {
        $row = $this->db->table($this->tableFill())
            ->join("accounts", "accounts.account_id = users.account_id")
            ->select("user_id")->where("accounts.username", "=", $username)
            ->first();
        if (!empty($row))
            return $row['user_id'];
        return null;
    }

    public function update($user_id, $data = [])
    {   
        $status = $this->db->table($this->tableFill())
        ->update($data)
        ->where("user_id", "=", $user_id)
        ->execute();
        return $status;
    }

    public function search($name)
    {
        $data = $this->db->table($this->tableFill())
            ->select($this->fieldFill())
            ->where("name", "LIKE", "%$name%", "REPLACE(name,' ','')")
            ->and("user_id", "!=", $_SESSION['user_id'])
            ->get();
        return $data;
    }

    public function addUser($data)
    {
        $this->db->table($this->tableFill())
            ->insert($data)
            ->execute();
    }
}