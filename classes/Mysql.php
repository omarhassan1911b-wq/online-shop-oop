<?php
namespace db\connection;
class Mysql{
    private $host="localhost",$username="username",$db="oop_fisrt_project",$pass="Your Password",$port=3306;
    protected $conn;
    public function __construct()
    {
        $this->conn=mysqli_connect($this->host,$this->username,$this->pass,$this->db,$this->port);
        mysqli_set_charset($this->conn,"utf8mb4");
    }
}

?>