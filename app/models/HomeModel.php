<?php
class HomeModel extends Model{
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
}