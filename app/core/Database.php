<?php

namespace App\Core;
use Exception;
use App\App;

class Database
{
    use QueryBuilder;
    private $pdo;
    public function __construct($config)
    {
        $this->pdo = Connection::getInstance($config)->getPDO();
    }
    public function query($sql, $params = [])
    {
        $status = false;
        try {
            //XSS prevention
            foreach ($params as $key => $value) {
                $params[$key] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            }
            //SQL injection prevention
            $stmt = $this->pdo->prepare($sql);
            if (empty($params)) {
                $status = $stmt->execute();
            } else {
                $status = $stmt->execute($params);
            }
        } catch (Exception $e) {
            App::$app->loadError("database", ["message" => $e->getMessage()]);
            // die();
        }
        return $status ? $stmt : false;
    }
    function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
}