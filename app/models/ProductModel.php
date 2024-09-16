<?php
class ProductModel{
    public function getData($slug="")
    {
        $data = [
            "Bột giặt freefai",
            "Samsung phone",
            "CF",
            $slug
        ];
        return $data;
    }
}