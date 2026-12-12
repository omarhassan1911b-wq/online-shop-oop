<?php
namespace ClassProducts;
require_once 'Mysql.php';
use db\connection\Mysql;
class Products extends Mysql{
    public function selectall($columns="*",$table="products"){
        $query="select $columns from $table;";
        $selectall=mysqli_query($this->conn,$query);
        $products=[];
        if(mysqli_num_rows($selectall) > 0){
            $products=mysqli_fetch_all($selectall,MYSQLI_ASSOC);
            }
             return $products;
            }
    public function selectone(int $id,$columns="*",$table="products",$cond="where id = "){
        $query="select $columns from $table $cond $id;";
        $selectone=mysqli_query($this->conn,$query);
        $products=[];
        if(mysqli_num_rows($selectone) == 1){
            $products=mysqli_fetch_assoc($selectone);
            }
        return $products;
    }
    public function escape($value){
        return mysqli_real_escape_string($this->conn,$value);
    }
    public function insert($name,$desc,$price,$image_name){
        $name=$this->escape($name);
        $desc=$this->escape($desc);
        $price=(float)$price;
        $query="insert into products (name,`desc`,price,image_name) values ('$name','$desc',$price,'$image_name');";
        $insert=mysqli_query($this->conn,$query);
        if($insert){
            return true;
        }else{
            return false;
        }
    }
    public function update(int $id,$data,$table="products",$cond="where id = "){
       $query="update $table set $data $cond $id;";
        $update=mysqli_query($this->conn,$query);
        if($update){
        return true;
        }else{
             return false;
        }
    }
    public function delete(int $id,$table="products",$cond="where id = "){
       $query="delete from $table  $cond $id;";
        $delete=mysqli_query($this->conn,$query);
        if(mysqli_affected_rows($this->conn)){
        return true;
        }else{
             return false;
        }
    }
}