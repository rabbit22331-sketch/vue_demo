<?php
$host="localhost";
$username="root";
$password="";
$database="vue_demo";
$connect=new mysqli($host,$username,$password,$database);
if($connect->connect_error){
    die('資料庫連接失敗');
}
$connect->set_charset('utf8mb4');
?>