<?php
require_once __DIR__ . '/../classes/app.php';

$id=(int)$request->get("id");
$product=$products->selectone($id);

if(!empty($product) && $products->delete($id)){
    Img::remove($product['image_name']);
    $session->set("success","Product deleted successfully");
}else{
    $session->set("errors",["Product not found"]);
}
$request->redirect("../index.php");
