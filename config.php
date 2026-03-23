<?php

$host = "localhost";
$user = "root";
$pass = "";
$dpname = "etbar3ly";
$conn = new mysqli($host, $user , $pass, $dpname);

if($conn -> connect_error){
    die("فشل الاتصال:".$conn ->connect_error);
}

?>