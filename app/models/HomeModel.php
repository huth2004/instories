<?php
class HomeModel extends Model{

    function __construct(){
        parent::__construct();
    }
    function getData(){
        $data = array('Mạng','Xã','Hội');
        return $data;
    }

    public function getDetail()
    {
        $data = [
            'id'=> 1,
            'ten' => "freefire"
        ];
        return $data;
    }

    public function get()
    {
        $sql = "SELECT * FROM user";
        $this->db->query($sql);
    }
}