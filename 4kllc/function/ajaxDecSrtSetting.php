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

if (
  !isset($_POST['id'])
  || !isset($_POST["desc"])
  || mb_strlen($_POST["desc"], 'UTF-8') > 16
  || !isset($_POST['settingType'])
  || !isset($_POST['layerid'])
  || ($_POST['id'] != "21" && $_POST['id'] != "22")
  || !numberCheck($_POST['layerid'],0,4)
  || !isset($_POST['cnct_mode'])
  || !isset($_POST['port'])
  || !isset($_POST['ip'])
  || !isset($_POST['aes_select'])
  || !isset($_POST['password'])
  || !isset($_POST['jitter'])
  || !isset($_POST['v_codec'])
  || !isset($_POST['a_codec'])
  || !isset($_POST['audio_sync'])
  || ($_POST["v_codec"] == "none" && $_POST["a_codec"] == "none")
  || !checkPatternMatch("symbol", $_POST["password"])
  || ($_POST['audio_sync'] != "off" && $_POST['audio_sync'] != "on")
  || ($_POST["a_codec"] == "none" && $_POST['audio_sync'] != "off")
  || ($_POST['cnct_mode'] != "caller" && $_POST['cnct_mode'] != "listener")
  || ($_POST['cnct_mode'] == "caller" && !validateIPorDomain($_POST['ip']))
  || !portValueCheck($_POST['port'])
) {
  echo "Invalid Access!";
  exit;
}

//All paramater Check Done!
//Log Write
LogOut("INFO", "SRT Dec Setting Start");

//Set a Data for object
$tmp = $obj["Dec"]["data"];
$no_p = array_column($tmp, 'id');
$key_p = array_search($_POST['id'], $no_p);
if ($key_p === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "SRT Dec Setting Error.Data(id:" . $_POST['id'] . ") is not found");
  return false;
}
$mydata_p =  $obj["Dec"]["data"][$key_p];
$no = array_column($mydata_p['layer'], 'id');
$key = array_search($_POST['layerid'], $no);
if ($key === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "SRT Dec Setting Error.Data(ID:" . $_POST['id'] . " layerid:" . $_POST['layerid'] . ") is not found");
  return false;
}
$mydata =  $mydata_p['layer'][$key];
//Set a Data for object
$mydata["desc"] = htmlentities($_POST["desc"]);
$mydata["port"] = $_POST['port'];
$mydata["cnct_mode"] = $_POST['cnct_mode'];
if($mydata["cnct_mode"] == "caller"){
  $mydata["ip"] = $_POST['ip'];
}
$mydata["port"] = $_POST['port'];
$mydata["aes_select"] = $_POST['aes_select'];
if($mydata["aes_select"] != "none"){
  $mydata["password"] = $_POST['password'];
}
$mydata["jitter"] = (int)$_POST['jitter'];
$mydata["v_codec"] = $_POST['v_codec'];
$mydata["a_codec"] = $_POST['a_codec'];
$mydata["audio_sync"] = $_POST['audio_sync'];
$obj["Dec"]["data"][$key_p]['layer'][$key] = $mydata;

//Log Write
$result = true;
$msg = "OK";
//Write a object in Setting File
writeSettingData($obj);

//Log Write
LogOut("INFO", "SRT Dec Setting End");
header("Content-type: application/json; charset=UTF-8");
echo json_encode(array($msg, $obj["Dec"]));
exit;
