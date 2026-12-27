<?php
include "./check.php";
$columnName=[];
$placeholder=[];
$params=[];
foreach($tableSetting as $key=>$value){
    $columnName[]=$key;
    $placeholder[]=":{$key}";
    $params[":{$key}"]=$column[$key];
}
$columnName=implode(",",$columnName);
$placeholder=implode(",",$placeholder);
$sql="insert into {$unit}({$columnName}) values({$placeholder})";
$stmt=$pdo->prepare($sql);
$stmt->execute($params);
?>