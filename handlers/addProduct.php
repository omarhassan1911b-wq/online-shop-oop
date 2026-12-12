<?php
require_once __DIR__ . '/../classes/app.php';
if(isset($_POST['submit'])){

    $name  = trim((string)$request->post("name"));
    $desc  = trim((string)$request->post("desc"));
    $price = trim((string)$request->post("price"));
    $img_data = $request->files("img");

    $validation->required("Name",$name);
    $validation->max("Name",$name,100);
    $validation->required("Price",$price);
    $validation->price("Price",$price);
    $validation->required("Description",$desc);
    $validation->image("Image",$img_data);

    if(!$validation->passes()){
        $session->set("errors",$validation->errors());
        $session->set("old",["name"=>$name,"price"=>$price,"desc"=>$desc]);
        $request->redirect("../add.php");
    }

    $img = new Img($img_data);
    $insert = $products->insert($name, $desc, $price, $img->new_name);

    if($insert){
        $img->upload();
        $session->set("success","Product added successfully");
    } else {
        $session->set("errors",["Something went wrong"]);
    }
}
$request->redirect("../index.php");
