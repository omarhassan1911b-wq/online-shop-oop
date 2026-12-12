<?php
class Str{
    public static function limit(string $str){
    if(mb_strlen($str) > 20){
        return mb_substr($str,0,20). ".....";
    }
    return $str;
    }
}