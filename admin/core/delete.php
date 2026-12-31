<?php
if(!isset($_POST["data_id"]) || !ctype_digit($_POST["data_id"]) || (int)$_POST["data_id"]<=0){
    http_response_code(400);
    exit;
}
$data_id=(int)$_POST["data_id"];
include "./image_check.php";

$params[":data_id"]=$data_id;

//檢查是否已有資料
$sql="select data_id from {$unit} where data_id=:data_id";
$stmt=$pdo->prepare($sql);
$stmt->execute($params);
if(!$stmt->fetch()){
    http_response_code(404);
    exit;
}

//刪除
$sql="delete from {$unit} where data_id=:data_id";
$stmt=$pdo->prepare($sql);
$stmt->execute($params);
?>