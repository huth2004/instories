<?php
class Product extends Controller{
    private $__model;
    public function __construct()
    {
        $this->__model = $this->loadModel("ProductModel");
    }
    public function index()
    {
        $data["list"] = $this->__model->getData();
        $this->renderView("page/products", "product", $data);
    }
}