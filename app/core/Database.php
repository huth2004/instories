<?php
namespace App\Core;
use PDO;
use Exception;
use App;
class Database
{
    private $pdo;
    use QueryBuilder;
    public function __construct($config)
    {
        $this->pdo = Connection::getInstance($config['database']);
    }
    public function query($sql, $data = [])
    {
        $status = false;
        try {
            //SQL injection prevention
            $stmt = $this->pdo->prepare($sql);
            if (empty($data)) {
                $status = $stmt->execute();
            } else {
                $status = $stmt->execute($data);
            }
        } catch (Exception $e) {
            App::$app->loadError("database", ["message" => $e->getMessage()]);
            die();
        }
        return $status ? $stmt : false;
    }
    function insertData($table, $data)
    {
        if (!empty($data)) {
            $fieldStr = '';
            $valueStr = '';
            foreach ($data as $key => $value) {
                //XSS prevention
                $data[$key] = htmlspecialchars($value);
                $fieldStr .= $key . ',';
                $valueStr .= "':$key',";
            }
            $fieldStr = rtrim($fieldStr, ",");
            $valueStr = rtrim($valueStr, ",");

            $sql = "INSERT INTO $table($fieldStr) VALUES($valueStr)";
            $status = $this->query($sql, $data);
            if($status){
                return true;
            }
        }
        return false;
    }
    function updateData($table, $data, $condition = '')
    {
        if (!empty($data)) {
            $updateStr = '';
            foreach ($data as $key => $value) {
                //XSS prevention
                $data[$key] = htmlspecialchars($value);
                $updateStr .= "$key=':$key',";
            }
            $updateStr = rtrim($updateStr, ",");

            if (!empty($condition)) {
                $sql = "UPDATE $table SET $updateStr WHERE $condition";
            } else {
                $sql = "UPDATE $table SET $updateStr";
            }

            $status = $this->query($sql, $data);

            if ($status) {
                return true;
            }
        }
        return false;
    }
    function deleteData($table, $condition = '')
    {
        if (!empty($condition)) {
            $sql = 'DELETE FROM ' . $table . ' WHERE ' . $condition;
        } else {
            $sql = 'DELETE FROM ' . $table;
        }

        $status = $this->query($sql);

        if ($status) {
            return true;
        }
        return false;
    }
    function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}