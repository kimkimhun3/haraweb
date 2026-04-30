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

$inputdata = getDevCtl();
if (!$inputdata["status"]) {
  if (!isset($_POST['resolution']) || $_POST['resolution'] != "auto") {
    echo "Invalid Access!";
    exit;
  }
  if (!isset($_POST['v_framerate']) || $_POST['v_framerate'] != "auto") {
    echo "Invalid Access!";
    exit;
  }
} else {
  if ($inputdata["width"] != "1920" && $inputdata["width"] != "3840") {
    echo $arrLang["message"]["resolution_notfound"];
    exit;
  }
}
$reso_w_max = "1920";
$reso_h_max = "1080";
if ($inputdata["width"] == "3840") {
  $reso_w_max = "3840";
  $reso_h_max = "2160";
}
if (
  !isset($_POST['id']) || !isset($_POST['settingType'])
  || !isset($_POST["desc"])
  || mb_strlen($_POST["desc"], 'UTF-8') > 16
  || !isset($_POST['cnct_mode'])
  || !isset($_POST['port'])
  || !isset($_POST['aes_select'])
  || !isset($_POST['v_codec'])
  || !isset($_POST['a_codec'])
  || ($_POST["v_codec"] == "none" && $_POST["a_codec"] == "none")
  || ($_POST["v_codec"] != "none" && (
    !isset($_POST['coding_mode']) ||
    !isset($_POST['resolution']) ||
    !isset($_POST['v_bitrate']) ||
    !isset($_POST['v_framerate']) ||
    ($_POST['v_bitrate'] == "custom" && ($_POST['v_bitrate_custom'] == "" ||
      !is_numeric($_POST['v_bitrate_custom']) ||
      !numberCheck($_POST['v_bitrate_custom'], 20, 25000))
    ) ||
    ($_POST["resolution"] == "custom" && (!isset($_POST["resolution_w"]) ||
      !isset($_POST["resolution_h"]) ||
      !is_numeric($_POST['resolution_w']) ||
      !numberCheck($_POST['resolution_w'], 128, $reso_w_max) ||
      $_POST['resolution_w'] % 32 !== 0 ||
      !is_numeric($_POST['resolution_h']) ||
      !numberCheck($_POST['resolution_h'], 90, $reso_h_max) ||
      $_POST['resolution_h'] % 2 !== 0
    )) || 
    ($_POST['coding_mode'] != "nbn" && $_POST['coding_mode'] != "nfn")
  ))
  || ($_POST["a_codec"] != "none" && (
    !isset($_POST['a_bitrate']) ||
    ($_POST['a_bitrate'] == "custom" && (
      !isset($_POST['a_bitrate_custom']) ||
      !abitValueCheck($_POST['a_bitrate_custom'], $_POST["a_codec"])
      ))
    ))
  || $_POST['cnct_mode'] != "caller" && $_POST['cnct_mode'] != "listener"
  || $_POST['cnct_mode'] == "caller" && (!isset($_POST["ip"]) || !validateIPorDomain($_POST['ip']))
  || $_POST['aes_select'] != "none" && (!isset($_POST['password']) || $_POST['password'] == "")
  || $_POST['aes_select'] == "aes128" && (strlen($_POST['password']) > 16 || strlen($_POST['password']) < 10)
  || $_POST['aes_select'] == "aes258" && (strlen($_POST['password']) > 32 || strlen($_POST['password']) < 17)
  || !portValueCheck($_POST['port'])
) {
  echo "Invalid Access!";
  exit;
}
if ($_POST['settingType'] ==  "detail") {
  if (
    !isset($_POST['latency'])
    || !isset($_POST['ts_alignment'])
    || !isset($_POST['intra_type'])
    || !isset($_POST['minq'])
    || !numberCheck($_POST['ts_alignment'], 3, 7)
    || !numberCheck($_POST['latency'], 10, 2000)
    || !numberCheck($_POST['minq'], 0, 51)
  ) {
    echo "Invalid Access!";
    exit;
  }
}

//All paramater Check Done!
//Log Write
LogOut("INFO", "SRT Setting Start");

$msg = "OK";

//Set a Data for object
$tmp = $obj["Enc"]["data"];
$no = array_column($tmp, 'id');
$key = array_search($_POST['id'], $no);
if ($key === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "SRT Enc Setting Error.Data(id:" . $_POST['id'] . ") is not found");
  return false;
}
$mydata =  $obj[$obj['mode']]["data"][$key];
$mydata["id"] = (int)$_POST["id"];
$mydata["desc"] = htmlentities($_POST["desc"]);
$mydata["cnct_mode"] = $_POST['cnct_mode'];
if ($mydata["cnct_mode"] == "caller") {
  $mydata["ip"] = $_POST['ip'];
}
$mydata["port"] = (int)$_POST['port'];
$mydata["aes_select"] = $_POST['aes_select'];
if ($mydata["aes_select"] != "none") {
  $mydata["password"] = $_POST['password'];
}
$mydata["v_codec"] = $_POST['v_codec'];
if ($mydata["v_codec"] != "none") {
  $mydata["coding_mode"] = $_POST["coding_mode"];
  $mydata["resolution"] = $_POST['resolution'];
  if ($mydata["resolution"] == "custom") {
    $mydata["resolution_w"] = (int)$_POST['resolution_w'];
    $mydata["resolution_h"] = (int)$_POST['resolution_h'];
  }
  $mydata["v_bitrate"] = $_POST['v_bitrate'];
  if ($mydata["v_bitrate"] == "custom") {
    $mydata["v_bitrate_custom"] = (int)$_POST['v_bitrate_custom'];
  }
  $mydata["v_framerate"] = $_POST['v_framerate'];
}
$mydata["a_codec"] = $_POST['a_codec'];
if ($mydata["a_codec"] != "none") {
  $mydata["a_bitrate"] = $_POST['a_bitrate'];
  if ($mydata["a_bitrate"] == "custom") {
    $mydata["a_bitrate_custom"] = (int)$_POST['a_bitrate_custom'];
  }
}
if ($_POST['settingType'] == "detail") {
  $mydata["latency"] = (int)$_POST['latency'];
  $mydata["ts_alignment"] = (int)$_POST['ts_alignment'];
  $mydata["intra_type"] = $_POST['intra_type'];
  $mydata["minq"] = (int)$_POST['minq'];
}
$obj["Enc"]["data"][$key] = $mydata;

//Write a object in Setting File
writeSettingData($obj);

//Log Write
LogOut("INFO", "SRT Enc Setting End");
header("Content-type: application/json; charset=UTF-8");
echo json_encode(array($msg, $obj["Enc"]));
exit;
