<?php
$tableSetting=[
    [
        "title" => "單元標題",
        "name"=>"data_title",
        "type" => "text",
        "htmltag" => "input",
        "limit" => "",
        "placeholder"=>"請輸入單元標題",
        "required" => true,
        "hasEditor"=>false,
    ],
    [
        "title" => "列表簡介",
        "name"=>"data_intro",
        "type" => "",
        "htmltag" => "textarea",
        "limit" => "500",
        "placeholder"=>"請輸入首頁簡述",
        "required" => flase,
        "hasEditor"=>false,
    ],
    [
        "title" => "單元內容說明",
        "name"=>"data_desc",
        "type" => "",
        "htmltag" => "textarea",
        "limit" => "",
        "placeholder"=>"請輸入單元內容說明",
        "required" => true,
        "hasEditor"=>true,
    ],
]
?>