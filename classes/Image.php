<?php
class Img{
    private $name,$tmpname;
    public $new_name;
    public function __construct(array $image)
    {
        $this->name=$image['name'];
        $this->tmpname=$image['tmp_name'];
        $extintion=pathinfo($this->name,PATHINFO_EXTENSION);
        $this->new_name=uniqid().".".$extintion;
    }
    
    public function upload(){
        move_uploaded_file($this->tmpname,__DIR__."/../images/".$this->new_name);
    }

    public static function remove($name){
        $path=__DIR__."/../images/".$name;
        if($name && file_exists($path)){
            unlink($path);
        }
    }
}