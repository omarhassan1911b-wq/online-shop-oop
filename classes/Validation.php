<?php
namespace Validations;
class Validation{
    private $errors=[];

    public function required($key,$value){
        if(trim((string)$value) === ""){
            $this->errors[]="$key is required";
        }
    }
    public function max($key,$value,$length){
        if(mb_strlen((string)$value) > $length){
            $this->errors[]="$key must be less than $length characters";
        }
    }
    public function price($key,$value){
        if($value !== "" && (!is_numeric($value) || $value <= 0)){
            $this->errors[]="$key must be a number greater than 0";
        }
    }
    public function image($key,$file,$required=true){
        if(!$file || $file['error'] == UPLOAD_ERR_NO_FILE){
            if($required){
                $this->errors[]="$key is required";
            }
            return;
        }
        if($file['error'] != UPLOAD_ERR_OK){
            $this->errors[]="$key upload failed";
            return;
        }
        $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
        if(!in_array($ext,["jpg","jpeg","png","gif","webp"]) || !getimagesize($file['tmp_name'])){
            $this->errors[]="$key must be a jpg, png, gif or webp file";
        }elseif($file['size'] > 2*1024*1024){
            $this->errors[]="$key must be less than 2MB";
        }
    }
    public function errors(){
        return $this->errors;
    }
    public function passes(){
        return empty($this->errors);
    }
}
