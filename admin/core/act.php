<?php
include "../config/database.php";
$act=$_REQUEST['act'];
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