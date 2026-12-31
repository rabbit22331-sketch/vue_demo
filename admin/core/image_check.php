<?php 
/*
前端欄位設定:
image_id的name是image[資料庫名稱] 
file的name是資料庫名稱 

act整理好的:
$imageList是欄位索引陣列(來自config設定檔)

三個funciton
1. addCheckImage
    (檢查事項)
    a.
2. editCheckImage
3. deleteCheckImage

*/
function imageCheck(){
    //檢查是否視http上傳的檔案

    //檢查圖片大小

    //檢查圖片類型

}
function addCheckImage(){
    //檢查欄位是否一致

    //檢查必填圖片

    //圖片錯誤碼
   
    //回傳檢查好的$imageUploadList[file]

}
function editCheckImage(){
    //檢查是否有圖片需要變更

    //檢查變更的圖片欄位是否在設定檔中

    //檢查圖片id
    
    //圖片錯誤碼
   
    //整理$imageNewList[file](要包含image_id)

    //整理$imageOldList[string](完整路徑)
    
}
function deleteCheckImage(){
    //檢查主資料是否有對應的圖片

    //檢查是否存在檔案

    //整理$imageDeleteList[file]

}
/* 也許以後會有的只刪除圖片的檢查
function delImageCheck(){

}*/
switch($act){
    case 1:
        $checkImage=imageCheck();
        $addImage=addCheckImage();
        $imageUploadList=$addImage;
        break;
    case 2:
        $editImage=editCheckImage();
        $checkImage=imageCheck();
        $imageNewList=$checkImage;
        //$imageOldList=??
        break;
    case 3:
        $imageDeleteList=deleteCheckImage();
        break;
}

//[舊的，待刪]
// $filesList=array_keys($_FILES);
// if($act===2){
//     $filesArray=[];
//     $extraFiles=array_diff($filesList,$imageList);
//     if(!empty($extraFiles)){
//         http_response_code(400);
//         exit;
//     }
//     //檢查圖片id存不存在以及是否是陣列
//     if(!isset($_POST["image"]) && )
//     foreach()

// }else{
//     $extraFiles=array_diff($filesList,$imageList);
//     $missingFiles=array_diff($imageList,$filesList);
//     if(!empty($extraFiles) || !empty($missingFiles)){
//         http_response_code(400);
//         exit;
//     }
//     $filesArray=$_FILES;
// }

// function imageCheck(array $imageList,array $filesArray){
//     $allowType=[
//         "image/jpeg",
//         "image/png",
//         "image/webp",
//         "image/gif",
//     ];
//     $maxSize=2*1024*1024;
//     foreach($filesArray as $key=>$value){
//         //檢查上傳錯誤
//         if($value["error"] !== UPLOAD_ERR_OK){
//             $error="{$value['name']} 圖片上傳失敗";
//             return [
//                 "error"=>$error,
//                 "filesArray"=>$filesArray
//             ];
//         }
//         //檢查是否是http上傳檔案
//         if(!is_uploaded_file($value["tmp_name"])){
//             $error="{$value['name']} 無效上傳檔案";
//            return [
//                 "error"=>$error,
//                 "filesArray"=>$filesArray
//             ];
//         }
//         //檢查大小限制
//         if($value["size"]>$maxSize){
//             $error="{$value['name']} 超過2MB限制";
//             return [
//                 "error"=>$error,
//                 "filesArray"=>$filesArray
//             ];
//         }
//         //檢查實際檔案類型
//         $finfo=new finfo(FILEINFO_MIME_TYPE);//建立一個用來識別檔案類型的工具
//         $mimeType=$finfo->file($value["tmp_name"]);//用file分析檔案
//         if(!in_array($mimeType,$allowType,true)){
//             $error="{$value['name']} 不支援的圖片格式";
//             return [
//                 "error"=>$error,
//                 "filesArray"=>$filesArray
//             ];
//         }
//         if(!getimagesize($value["tmp_name"])){
//             $error="{$value['name']} 無效圖片檔案";
//             return [
//                 "error"=>$error,
//                 "filesArray"=>$filesArray
//             ];
//         }
//     }
//     return [
//         "error" => "",
//         "filesArray" => $filesArray
//     ];
    
// }
// $result=imageCheck($imageSetting,$filesArray);
// if(!empty($result["error"])){
//     echo json_encode([
//         "success"=>false,
//         "error"=>$result["error"]
//     ], JSON_UNESCAPED_UNICODE);
//     exit;
// }
// $imageFiles=$result['filesArray'];
?>