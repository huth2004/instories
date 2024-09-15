<!-- Các hàm liên quan đến Database -->
<?php
// Kiểm tra truy cập hợp lệ không
if (!defined("_CODE")) {
    echo "<h3>Access denied!</h3>";
}

// Câu truy vấn dùng chung
function query($sql, $data=[], $select = false)
{
    global $connect;
    $queryStatus = false;
    try{
        $statement = $connect->prepare($sql); // con là biến kết nối đến SQL

        // Trường hợp Insert, Update, Delete
        if (!empty($data))
           $queryStatus = $statement->execute($data);
        
        // Trường hợp Select
        else
            $queryStatus = $statement->execute();
    }catch(Exception $e){
        echo $e->getMessage() . "<br>";
        echo $e->getFile() . "<br>";
        echo $e->getLine() . "<br>";
        die();
    }
    // Trường hợp Select
    if ($select)
        return $statement;

    return $queryStatus;
}

// Insert : INSERT INTO sinhvien(fullname, age) VALUES(:fullname, :age)
function insert($tableName, $data=[])
{
    $keys = array_keys($data);
    $fields = implode(",", $keys);
    $values =  ":" . implode(", :", $keys);
    $sql = "INSERT INTO  $tableName  ( $fields ) VALUES ( $values )";
    return query($sql, $data); 
}

// Update: UPDATE sinhvien SET fullname = :fullname, age = :age WHERE id = :id
function update($tableName, $data = [], $condition)
{
    $update = "";
    foreach($data as $key => $value)
    {
        $update .= "$key = :$key,"; 
    }
    $update = trim($update, ",");
    if (!empty($condition))
        $sql = "UPDATE $tableName SET $update WHERE $condition";
    else
        $sql = "UPDATE $tableName SET $update";
    return query($sql, $data);
}

// Delete: DELETE FROM sinhvien WHERE id = :id
function deleteDB($tableName, $condition)
{
    if (!empty($condition))
        $sql = "DELETE FROM $tableName WHERE $condition";
    else
        $sql = "DELETE FROM $tableName";
    return query($sql);
}

// Select: SELECT * FROM users WHERE
function selectAll($sql)
{
    $statement = query($sql, '', true);
    $dataFetch = "";
    if (is_object($statement))
        $dataFetch = $statement->fetchAll(PDO::FETCH_ASSOC);
    return $dataFetch;
}

function selectOne($sql){
    $statement = query($sql, '', true);
    $dataFetch = "";
    if (is_object($statement))
        $dataFetch = $statement->fetch(PDO::FETCH_ASSOC);
    return $dataFetch;
}

// Đếm số dòng trong bảng
function getRow($sql)
{
    $statement = query($sql, '', true);
    {
        if (!empty($statement))
            return $statement->rowCount();
    }
    return 0;
}