<?php
include_once 'function.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}

header("Content-type: text/html; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo "Invalid Access!";
  exit;
}

if (!isset($_POST["id"]) || 
!isset($_POST["volume"]) || 
!numberCheck($_POST["id"], 1, 2) || 
!numberCheck($_POST["volume"], 0, 200)
) {
  echo "Invalid Access!";
  exit;
}
//Log Write
LogOut("INFO", "Input Setting Start");
header("Content-type: application/json; charset=UTF-8");
$isRun = checkStatus("");
if($isRun){
  //Log Write
  LogOut("INFO", "Input Setting End");
  $rtn = array(false, "isRun"=>true, "msg"=>$arrLang["message"]["enc_error"]);
  echo json_encode($rtn);
  exit;
}
$usb_status = true;
if ($_POST['id'] != 1) {
  $usb_status = getUsbAudio("in");
}

if(!$usb_status){    
  LogOut("INFO", "Input Setting End");
  $rtn = array(false, "hdmi"=>true,"usb"=>false, "msg"=>$arrLang["message"]["ng_device"]);
  echo json_encode($rtn);
  exit;
}

//Set a Data for object
$obj["Enc"]["input_id"] = (int)$_POST['id'];
$obj["Enc"]["audio_volume"] = (int)$_POST["volume"];

//Write a object in Setting File
writeSettingData($obj);
$rtn = array(true, "hdmi"=>true, "usb"=>true,"msg"=>$arrLang["message"]["result_ok"]);

//Log Write
LogOut("INFO", "Input Setting End");

echo json_encode($rtn);
exit;
