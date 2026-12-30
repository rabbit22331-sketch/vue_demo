<?php
class imgUpload{
    private $pdo;
    private $uploadDir;
    private $act;
    public function __construct(PDO $pdo,string $uploadDir,int $act){
        $this->pdo=$pdo;
        $this->uploadDir=$uploadDir;
        $this->act=$act;
    }
    public function imageUpload(
        int $parentId,
        string $dataName,
        string $unit,
        string $path,
        array $imageFiles
    ){
        
        $dataArray=[];//要存的資料
        foreach ($imageFiles as $value){
            $tmpName=$value["tmp_name"];
            $fileName=$value["name"];
            if(!move_uploaded_file($tmpName,$this->uploadDir.$fileName)){
                throw new Exception("圖片上傳失敗");
            }
            $dataArray[]=[
                "parent_id"=>$parentId,
                "data_name"=>$value["name"],
                "data_unit"=>$unit,
                "data_path"=>$path,
            ];
        }
        
        foreach($dataArray as $value){
            $placeholder=[];
            $params=[];
            $columnName=array_keys($value);
            foreach($value as $key => $item){
                $placeholder[]=":{$key}";
                $params[":{$key}"]=$item;
            }
            $columnName=implode(",",$columnName);
            $placeholder=implode(",",$placeholder);
            $sql="insert into image({$columnName}) values({$placeholder})";
            $stmt=$this->pdo->prepare($sql);
            $stmt->execute($params);
            
        }
    }
}
?>