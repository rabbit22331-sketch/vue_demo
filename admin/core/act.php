<?php
include "../config/database.php";
$act=$_POST['act'];
$unit=$_POST['unit'];

if(!in_array($unit,$unitList,true)){//確認是資料庫有的資料表
    http_response_code(400);
    exit;
}

include "../config/{$unit}/table_setting.php";//各自單元的欄位設定檔
$tableSetting=array_column($tableSetting,null,"name");//轉成名稱索引的陣列方便檢查

$hasImgUnit=["banner","about"];
if(in_array($unit,$hasImgUnit,true)){
    include "../config/{$unit}/image.php";
    $imageList=array_column($imageList,"name");
}

if($act==1){
    //新增
    include "./add.php";
}elseif($act==2){
    //修改
    include "./edit.php";
}elseif($act==3){
    //刪除
    include "./delete.php";
}
?>