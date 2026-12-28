<?php
$filesList=array_keys($_FILES);
if($act===2){
    $filesArray=[];
    $extraFiles=array_diff($filesList,$imageList);
    if(!empty($extraFiles)){
        http_response_code(400);
        exit;
    }
    //如果是編輯就檢查是否有需要變更的圖片
    foreach($_FILES as $key => $value){
        if($value["error"]!==UPLOAD_ERR_NO_FILE){
            $filesArray[$key]=$_FILES[$key];
        }
    }
}else{
    $extraFiles=array_diff($filesList,$imageList);
    $missingFiles=array_diff($imageList,$filesList);
    if(!empty($extraFiles) || !empty($missingFiles)){
        http_response_code(400);
        exit;
    }
    $filesArray=$_FILES;
}

function imageCheck(array $imageList,array $filesArray){
    $allowType=[
        "image/jpeg",
        "image/png",
        "image/webp",
        "image/gif",
    ];
    $maxSize=2*1024*1024;
    foreach($filesArray as $key=>$value){
        //檢查上傳錯誤
        if($value["error"] !== UPLOAD_ERR_OK){
            $error="{$value['name']} 圖片上傳失敗";
            return [
                "error"=>$error,
                "filesArray"=>$filesArray
            ];
        }
        //檢查是否是http上傳檔案
        if(!is_uploaded_file($value["tmp_name"])){
            $error="{$value['name']} 無效上傳檔案";
           return [
                "error"=>$error,
                "filesArray"=>$filesArray
            ];
        }
        //檢查大小限制
        if($value["size"]>$maxSize){
            $error="{$value['name']} 超過2MB限制";
            return [
                "error"=>$error,
                "filesArray"=>$filesArray
            ];
        }
        //檢查實際檔案類型
        $finfo=new finfo(FILEINFO_MIME_TYPE);//建立一個用來識別檔案類型的工具
        $mimeType=$finfo->file($value["tmp_name"]);//用file分析檔案
        if(!in_array($mimeType,$allowType,true)){
            $error="{$value['name']} 不支援的圖片格式";
            return [
                "error"=>$error,
                "filesArray"=>$filesArray
            ];
        }
        if(!getimagesize($value["tmp_name"])){
            $error="{$value['name']} 無效圖片檔案";
            return [
                "error"=>$error,
                "filesArray"=>$filesArray
            ];
        }
    }
    return [
        "error" => "",
        "filesArray" => $filesArray
    ];
    
}
$result=imageCheck($imageSetting,$filesArray);
if(!empty($result["error"])){
    echo json_encode([
        "success"=>false,
        "error"=>$result["error"]
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
$imageFiles=$result['filesArray'];
?>