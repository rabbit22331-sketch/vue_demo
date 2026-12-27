<?php
if(!isset($_POST['id']) || !ctype_digit($_POST["id"]) || (int)$_POST["id"]<=0){//ctype_digit檢查是否純數字
    http_response_code(400);
    exit;
}
include "./check.php";
$id=(int)$_POST['id'];
$paramsId[":id"]=$id;
$updateColumn = [];
$params=[];

//檢查是否已有資料
$sql="select id from {$unit} where id=:id";
$stmt=$pdo->prepare($sql);
$stmt->execute($paramsId);
if(!$stmt->fetch()){
    http_response_code(404);
    exit;
}

//修改資料
foreach($tableSetting as $key => $value){//檢查過了，直接抓tableSetting省麻煩
    $updateColumn[]="$key=:$key";
    $params[":{$key}"]=$column[$key];
}
$updateColumn=implode(",",$updateColumn);
$sql="update {$unit} set {$updateColumn} where id=:id";
$params[":id"]=$id;
$stmt=$pdo->prepare($sql);
$stmt->execute($params );

?>