<?php
namespace Requests;
class Request{
public function get($key){
    return (isset($_GET[$key])) ? $_GET[$key] : false;
}

public function post($key){
    return (isset($_POST[$key])) ? $_POST[$key] : false;
}

public function files($key){
    return (isset($_FILES[$key])) ? $_FILES[$key] : false;
}
public function hasrequest($key){
    return (isset($key)) ? $key : false;
}
public function redirect($path){
    header("location:".$path);exit();
}
}