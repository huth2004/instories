<?php
class Database
{
    private $__connection;

    public function __construct()
    {
        global $config;
        $this->__connection = Connection::getInstance($config['database']);
    }

    public function query($sql, $data = [])
    {
        $status = false;
        try {
            $stmt = $this->__connection->prepare($sql);
            if (empty($data))
                $status = $stmt->execute();
            else
                $status = $stmt->execute($data);
        }catch (Exception $e)
        {
            App::$app->loadError("database", ["message" => $e->getMessage()]);
            die();
        }
        return $status ? $stmt : false;
    }


}