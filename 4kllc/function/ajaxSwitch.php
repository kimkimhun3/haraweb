<?php
include_once 'encdeccommand.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
header("Content-type: application/json; charset=UTF-8");
$rtn = array("result" => true, "msg" => "");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  $rtn["result"] = false;
  $rtn["msg"] = "Invalid Access!";
  return $rtn;
}
$filteredKeys = array_filter(
  array_keys($_POST),
  function ($key) {
    return preg_match('/^switch_num\d+$/', $key);
  }
);
if (empty($filteredKeys)) {
  $rtn["result"] = false;
  $rtn["msg"] = "Invalid Access!";
  return $rtn;
}
//Log Write
LogOut("INFO", "Switch Setting Start");
$active_id = $obj["Dec"]["active_id"];
if($active_id == 0){
  $rtn["result"] = false;
  $rtn["msg"] = $arrLang["message"]["active_id0"];
  return $rtn;
}
$switchtxt = "";
$myiddata = isExistIDdata("P2P_dec", $active_id);
if($myiddata["show_pattern"] == 1){
  $switchtxt .= " --layer1=".$_POST["switch_num0"];
}else{
  for($i = 1; $i <= 4; $i++){
    if(!array_key_exists("switch",$myiddata["layer"][$i])){
      $myiddata["layer"][$i]["switch"] = 0;
    }
    if($myiddata["layer"][$i]["switch"] > 0){
      $switchtxt .= " --layer".$i."=".$_POST["switch_num".$i];
    }
  }
}
if($switchtxt !== ""){
  $result = goSwitch($switchtxt);
  if($result[0]){
    $rtn["msg"] = $arrLang["message"]["setting_ok"];
  }else{
    $rtn["msg"] = $result[2];
  }
}

//Log Write
LogOut("INFO", "Switch Setting End");
echo json_encode($rtn);
exit;
