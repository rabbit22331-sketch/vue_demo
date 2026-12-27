<?php
if(!isset($_POST["id"]) || !ctype_digit($_POST["id"]) || (int)$_POST["id"]<=0){
    http_response_code(400);
    exit;
}
$id=(int)$_POST["id"];
$params[":id"]=$id;

//檢查是否已有資料
$sql="select id from {$unit} where id=:id";
$stmt=$pdo->prepare($sql);
$stmt->execute($params);
if(!$stmt->fetch()){
    http_response_code(404);
    exit;
}

//刪除
$sql="delete from {$unit} where id=:id";
$stmt=$pdo->prepare($sql);
$stmt->execute($params);
?>