<?php
require_once __DIR__ . '/../classes/app.php';
if(isset($_POST['submit'])){

    $id    = (int)$request->get("id");
    $product = $products->selectone($id);
    if(empty($product)){
        $session->set("errors",["Product not found"]);
        $request->redirect("../index.php");
    }

    $name  = trim((string)$request->post("name"));
    $desc  = trim((string)$request->post("desc"));
    $price = trim((string)$request->post("price"));
    $img_data = $request->files("img");

    $validation->required("Name",$name);
    $validation->max("Name",$name,100);
    $validation->required("Price",$price);
    $validation->price("Price",$price);
    $validation->required("Description",$desc);
    $validation->image("Image",$img_data,false);

    if(!$validation->passes()){
        $session->set("errors",$validation->errors());
        $session->set("old",["name"=>$name,"price"=>$price,"desc"=>$desc]);
        $request->redirect("../edit.php?id=".$id);
    }

    $image_name=$product['image_name'];
    $img=null;
    if($img_data && $img_data['error'] == UPLOAD_ERR_OK){
        $img = new Img($img_data);
        $image_name=$img->new_name;
    }

    $data="name='".$products->escape($name)."',`desc`='".$products->escape($desc)."',price=".(float)$price.",image_name='".$products->escape($image_name)."'";

    if($products->update($id,$data)){
        if($img){
            $img->upload();
            Img::remove($product['image_name']);
        }
        $session->set("success","Product updated successfully");
    } else {
        $session->set("errors",["Something went wrong"]);
    }
}
$request->redirect("../index.php");
