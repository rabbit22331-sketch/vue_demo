<?php
$column=$_POST;
$error=[];
function checkForm(array $setting, array $column){
    //字串的trim處理
    foreach($column as $key => $value){
        if(is_string($value)){
            $column[$key]=trim($value);
        }
    }
    //檢查送出的欄位跟設定的欄位一不一樣
    $extra=array_diff_key($column,$setting);
    $missing=array_diff_key($setting,$column);
    if(!empty($extra) || !empty($missing)){
        $error[]="送出的欄位數量錯誤";
        return;
    }
    //檢查必填欄位
    foreach($setting as $setKey =>$setValue){
        $columnTitle=$setValue['title'];
        if(empty($column[$setKey]) && $setValue["required"]==true){
            $error[]="{$columnTitle} 必填";
        }
    }
    //安全性檢查
    foreach($setting as $setKey =>$setValue){
        //沒有就跳過
        if(!isset($column[$setKey])) continue;
        $value=$column[$setKey];
        //字數限制
        if(isset($setValue["limit"]) && mb_strlen($value)>$setValue["limit"]){
            $error[]="不可超過字數限制";
        }

    }
}
?>