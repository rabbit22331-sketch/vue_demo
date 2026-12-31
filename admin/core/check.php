<?php
/* 要想一下錯誤回傳是否統一 */
require_once __DIR__ . '/../../vendor/autoload.php';
$column=$_POST;
if(empty($column)){
    echo json_encode([
        "success"=>false,
        "error"=>"表單不可為空"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
if(isset($imageList) && isset($_FILES) && !empty($_FILES)){
    include "./image_check.php";
}
function checkForm(array $setting, array $column){
    $error=[];
    $config = HTMLPurifier_Config::createDefault();
    $purifier = new HTMLPurifier($config);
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
        http_response_code(400);
        echo json_encode([
            "success"=>false,
            "error"=>"欄位數量不一致"
        ],JSON_UNESCAPED_UNICODE);
        exit;
    }
    //檢查必填欄位
    foreach($setting as $setKey =>$setValue){
        $columnTitle=$setValue['title'];
        if($column[$setKey]==="" && $setValue["required"]){
            $error[]="{$columnTitle} 必填";
        }
    }
    //安全性檢查
    foreach($setting as $setKey =>$setValue){
        $value=$column[$setKey];
        //檢查資料型態
        if(!is_string($value)){
            $error[]="{$setValue['title']}格式錯誤";
            continue;
        }
        //字數限制
        if($setValue["limit"]!=="" && mb_strlen($value)>$setValue["limit"]){
            $error[]="不可超過字數限制";
        }
        //檢查編輯器
        if($setValue["hasEditor"]){
            $column[$setKey] = $purifier->purify($value);
        }
        if($value!==""){
            switch($setValue["type"]){
                case "email":
                    if(!filter_var($value,  FILTER_VALIDATE_EMAIL)){
                        $error[]="{$setValue['title']} 格式錯誤";
                    }
                    break;
                case "tel":
                    if(!preg_match('/^[0-9+\-\s()]+$/', $value)){
                        $error[]="{$setValue['title']} 格式錯誤";
                    }
                    break;
                default:
                    break;
            }
        }

    }
    return [
        "error"=>$error,
        "column"=>$column
    ];
}
$result=checkForm($tableSetting,$column);
if(!empty($result["error"])){
    echo json_encode([
        "success"=>false,
        "error"=>$result["error"]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
$column=$result['column'];

    

?>