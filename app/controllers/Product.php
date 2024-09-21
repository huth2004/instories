<?php
class Product extends Controller{
    private $__model;
    public function __construct()
    {
        
        $this->__model = $this->loadModel("ProductModel");
    }
    public function index($slug="")
    {
        $data["list"] = $this->__model->getData($slug);
        $this->renderView("page/products/product", $data);
    }
}