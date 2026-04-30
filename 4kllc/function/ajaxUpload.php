<?php
include_once 'function.php';
/*
session_start();
if (!isLogin()) {
    header('HTTP/1.0 401 Unauthorized');
    die();
}*/
header("Content-type: text/html; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo "Invalid Access!";
  exit;
}
header("Content-type: application/json; charset=UTF-8");
$result = array("msg"=>"");
if (!isset($_POST["boot"])) {
  LogOut("INFO", "Update(file upload) Setting Start");
  if (isset($_FILES["selectfiles"]) && isset($_POST["MAX_FILE_SIZE"])) {
    if (!file_exists($tmp_uploadfolder)) {
      mkdir($tmp_uploadfolder, 0777, true);
    }
    for ($i = 0; $i < count($_FILES["selectfiles"]["name"]); $i++) {
      if (!is_uploaded_file($_FILES['selectfiles']['tmp_name'][$i])) {
        return;
      }
      $rtn = move_uploaded_file($_FILES['selectfiles']['tmp_name'][$i], $tmp_uploadfolder . $_FILES['selectfiles']['name'][$i]);
    }
    //////////////BOOT.bin check/////////////////
    if(!isset($_POST["debug"])){
      $check_bootfile = getPRGview();
    }else{
      $check_bootfile = array(1,0);
    }
    /////////////////////////////////////////////
    $result["filests"] = $check_bootfile;
    LogOut("INFO", "Update(file upload) Setting End");
    echo json_encode($result);
    exit;
  }
} else {
  if (isset($_POST["delFlg"]) && $_POST["delFlg"] === true) {
    $dir = glob($tmp_uploadfolder . '*');
    foreach ($dir as $file) {
      //ファイルを削除する
      unlink($file);
    }
  } else {
    LogOut("INFO", "Update(shell execute) Setting Start");
    if ($_POST["boot"] == "true") {
      $rtn = setBOOTrenew();
    } else {
      $rtn = setPRGrenew();
      if($rtn[0]){
        //get a mode type(1:encord,0:decord)
        $modeType = getSWread();
        //get Version and submode
        $obj = getSettingData();
        $submode = setSubMode($modeType);
      }
    }
    if (!$rtn[0]) {
      if ($rtn[1] == "183") {
        $result["msg"] = $arrLang["message"]["update_fail"];
      } else {
        $result["msg"] = $rtn[2];
      }
    }    
    LogOut("INFO", "Update(shell execute) Setting End");
    echo json_encode($result);
    exit;
  }
}
