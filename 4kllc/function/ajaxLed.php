<?php
include_once 'function.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
header("Content-type: application/json; charset=UTF-8");
$rtn = array("result" => false, "msg" => "Invalid Access!");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo json_encode($rtn);
  exit;
}

if (!isset($_POST['disp']) || ($_POST['disp'] != "on" && $_POST['disp'] != "off")){
  echo json_encode($rtn);
  exit;
}
LogOut("INFO", "LED Setting Start");
$disp = (bool)($_POST["disp"] === "on");
$result = setLed($disp);
$rtn["result"] = $result[0];
if(!$result[0]){
  $rtn["msg"] = $result[2];
}else{
  $rtn["msg"] = $arrLang["message"]["result_ok"];
  $obj["ME"]["led"] = $disp;
  writeSettingData($obj);
}
LogOut("INFO", "LED Setting End");
echo json_encode($rtn);
exit;
