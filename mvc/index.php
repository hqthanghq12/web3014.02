<?php
// include "Models/Model.php";
// $model = new Model();
// $conn = $model->getConnection();
// var_dump($conn);
include 'app/Models/Product.php';
$pro = new Product();
var_dump($pro->getAllProduct());
?>