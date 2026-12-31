<?php
/*
前端收到後端的config設定產生表單>使用者按下submit>資料、act值、單元名稱(跟資料表/資料夾同名)進入各單元api
設置資料表白名單，檢查前端傳來的單元名稱，不存在就400

[ 流程設計 ]
 api跟前台串接
    /各unit
    /login
    /logout
 config提供前台產生表單的陣列(包含欄位設定陣列及圖片設定陣列，圖片資料表是獨立表單，parent_id對應)
    /各unit
        視需求
        /image.php($imageList，二維陣列)
        /table_settin(需要的欄位及設定)
 core是核心程式
    [ 資料部分 ]
    /act 分流
        (include)視情況
        /add 新增
            (include) 
            check            
                (include)
                image_check  
            image_upload

        /edit 修改
            (include)
            check                
                (include)
                image_check  
            image_upload
            image_delete

        /delete 刪除                
            (include)
            image_check
            image_delete
    [ 登入與權限部分 ](暫定)
    /login
    /logout
    /token
    /login_check(密碼錯誤三次、帳號一次限一人、操作金鑰)
    [ 其他 ](暫定)
    /log(錯誤紀錄)

[ 資料進入後端 ]
vue的資料進入各自單元API後會進入act
act分流新增、修改、刪除
回傳json給vue

[ 圖片檢查 ]
1.新增:存不存在要上傳的圖片、圖片上傳是否有錯誤、檔案大小限制、檔案類型檢查
2.修改:存不存在變更的圖片、既有的圖片id(用於搜尋與刪除)、圖片上傳是否有錯誤、檔案大小限制、檔案類型檢查
3.刪除:存不存在圖片欄位(用於判斷是否刪檔)、檔案存不存在

[ 新增 ] 
需要檢查欄位及圖片欄位($imageUploadList=$_FILES)
新增資料及圖片上傳、交易處理失敗要回圈unlink移除有上傳的圖片

[ 修改 ] 
修改除了檢查欄位跟圖片外，還需確認圖片是否變更、image_id，並整理成$imageNewList
imageNewList[
    [
        "image_id"=>數字
        "圖片欄位"=>檔案
    ]
]
圖片處理大致流程:
1.檢查
2.從$imageList(config的設定檔)，array_column取欄位=>路徑 $imageSetting
3.整理陣列:$imageNewList[file](圖片陣列)、$imageOldList[string](圖片改名暫存用)
4.$imageNewList處理檔案上傳及新增資料
5.$imageOldList處理檔案暫存(要確定string是不是就可以)
6.交易處理後再刪

[ 刪除 ]
檢查後刪除資料庫
圖片大致流程
1.檢查
2.從$imageList(config的設定檔)，array_column取欄位=>路徑 $imageSetting
3.搜尋出要刪除的圖片
4.圖片暫存
5.交易處理後再刪

[ 補充 ]
1.image_upload跟delete練習oop
2.後續add、edit、delete練習交易處理
*/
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
    $imageList=array_column($imageList,"name");//欄位當陣列索引
}

switch($act){
    case 1:        
        //新增
        include "./add.php";
        break;
    case 2:
        //修改
        include "./edit.php";
        break;
    case 3:        
        //刪除
        include "./delete.php";
        break;        
}
?>