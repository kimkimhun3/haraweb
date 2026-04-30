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
  || !isset($_POST['layerid']) 
  || !isset($_POST['settingType'])
  || ($_POST['id'] != "1" && $_POST['id'] != "2" && $_POST['id'] != "3" && $_POST['id'] != "4")
  || !numberCheck($_POST['layerid'], 0, 4)
  || !isset($_POST['recv_port'])
  || !isset($_POST['v_codec'])
  || !isset($_POST['a_codec'])
  || !isset($_POST['two_way_audio'])
  || !isset($_POST['jitter'])
  || !isset($_POST['delay_time'])
  || !isset($_POST['delay_time_custom'])
  || !isset($_POST['sync'])
  || !isset($_POST["switch"])
  || !isset($_POST["dlyrc"])
  || ($_POST["v_codec"] == "none" && $_POST["a_codec"] == "none")
  || (!numberCheck($_POST["switch"], 0, 2))
  || ($_POST["dlyrc"] != "on" && $_POST["dlyrc"] != "off")
  || ($_POST["switch"] == 1 && !isset($_POST["switch_time"]))
  || ($_POST["switch"] == 1 && !numberCheck($_POST["switch_time"], 5, 30))
  || !numberCheck($_POST['sync'], 0, 2)
  || (($_POST["sync"] == 2) && !numberCheck($_POST["jitter"], 0, 2000))
  || (($_POST["sync"] == 0 || $_POST["sync"] == 1) && !numberCheck($_POST["jitter"], 10, 2000))
  || (($_POST["sync"] == 0 || $_POST["sync"] == 1) && ($_POST["switch"] == 1 || $_POST["switch"] == 2))
  || ($_POST["two_way_audio"] != "on" && $_POST["two_way_audio"] != "off")
  || ($_POST['two_way_audio']) == "on" &&
  (
    !isset($_POST['two_way_ip']) ||
    !isset($_POST['two_way_port']) ||
    !isset($_POST['a_bitrate']) ||
    !isset($_POST['two_way_volume']) ||
    !validateIPorDomain($_POST['two_way_ip']) ||
    !portValueCheck($_POST['two_way_port'],true) ||
    ($_POST['a_bitrate'] == "custom" && !abitValueCheck($_POST['a_bitrate_custom'], $_POST["a_codec"], true))
  )
  || (isset($_POST['ip_multi']) && (!isset($_POST['recv_ip']) || !filter_var($_POST['recv_ip'], FILTER_VALIDATE_IP)))
  || !portValueCheck($_POST['recv_port'],true)
  || ($_POST['layerid'] != "0" && $_POST['sync'] == "0")
  || (($_POST["switch"] == 1 || $_POST["switch"] == 2) && (
    (
      (isset($_POST['ip_multi2']) && (
        !isset($_POST['recv_ip2']) || 
        !filter_var($_POST['recv_ip2'], FILTER_VALIDATE_IP) || 
        !isset($_POST['recv_port2'])
        )
      )
    )
    ||
    (
      (isset($_POST['ip_multi3']) && (
        !isset($_POST['recv_ip3']) || 
        !filter_var($_POST['recv_ip3'], FILTER_VALIDATE_IP) || 
        !isset($_POST['recv_port3'])
        )
      )
    )
    ||
    (
      (isset($_POST['ip_multi4']) && (
        !isset($_POST['recv_ip4']) || 
        !filter_var($_POST['recv_ip4'], FILTER_VALIDATE_IP) || 
        !isset($_POST['recv_port4'])
        )
      )
    )
  ))
  || (($_POST["switch"] == 1 || $_POST["switch"] == 2) && isset($_POST["recv_port2"]) && $_POST["recv_port2"] !== "" && !portValueCheck($_POST["recv_port2"],true))
  || (($_POST["switch"] == 1 || $_POST["switch"] == 2) && isset($_POST["recv_port3"]) && $_POST["recv_port3"] !== "" && !portValueCheck($_POST["recv_port3"],true))
  || (($_POST["switch"] == 1 || $_POST["switch"] == 2) && isset($_POST["recv_port4"]) && $_POST["recv_port4"] !== "" && !portValueCheck($_POST["recv_port4"],true))
  || (($_POST["switch"] == 1 || $_POST["switch"] == 2) && ($_POST["recv_port3"] !== "" && $_POST["recv_port2"] == ""))
  || (($_POST["switch"] == 1 || $_POST["switch"] == 2) && ($_POST["recv_port4"] !== "" && $_POST["recv_port3"] == ""))
  || ($_POST["sync"] == 2 && (!isset($_POST["novideo"]) || !numberCheck($_POST["novideo"], 0, 1)))
  || ($_POST['two_way_audio'] == "on" && !numberCheck($_POST["two_way_volume"],0,200))
  || ($_POST["delay_time"] != "custom" && !numberCheck($_POST["delay_time"],1000,10000))
  || ($_POST["delay_time"] == "custom" && !numberCheck($_POST["delay_time_custom"],100,10000))
  ) {
  echo "Invalid Access!";
  exit;
}
if ($_POST['settingType'] ==  "detail") {
  if (
    !isset($_POST['function'])
    || !isset($_POST['ttl'])
    || !isset($_POST['encryption'])
    || !numberCheck($_POST["function"], 0, 4)
    || !isset($_POST["cngc"])
    || ($_POST["cngc"] !== "false" && $_POST["cngc"] !== "true")
    || ($_POST["function"] != 0 && ($_POST["switch"] == 1 || $_POST["switch"] == 2))
    || ($_POST['layerid'] == 0 && !isset($_POST["storage_file"]))
    || ($_POST['layerid'] == 0 && ($_POST["storage_file"] != "off" && !numberCheck($_POST["storage_file"], 10, 500)))
    || ($_POST['layerid'] == 0 && ($_POST["storage_file"] != "off" && (!isset($_POST["storage_path"]) || !isset($_POST["storage_bit"]))))
    || ($_POST['layerid'] == 0 && ($_POST["storage_file"] != "off" && !numberCheck($_POST["storage_bit"], 1000, 25000)))
    || ($_POST["encryption"] != "on" && $_POST["encryption"] != "off")
    || (($_POST['function'] == "1" || $_POST['function'] == "2" || $_POST['function'] == "4") && (!isset($_POST['encoder_ip']) || !isset($_POST['encoder_port']) || !validateIPorDomain($_POST['encoder_ip']) || !portValueCheck($_POST['encoder_port'],true)))
    || !numberCheck($_POST['ttl'], 1, 255)
    || ($_POST["sync"] == 0 && $_POST["storage_file"] != "off")
  ) {
    echo "Invalid Access!";
    exit;
  }
}

//All paramater Check Done!
//Log Write
LogOut("INFO", "P2P Dec Setting Start");
$msg = "OK";
//Set a Data for object
$tmp = $obj["Dec"]["data"];
$no_p = array_column($tmp, 'id');
$key_p = array_search($_POST['id'], $no_p);
if ($key_p === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "P2P Dec Setting Error.Data(id:" . $_POST['id'] . ") is not found");
  return false;
}
$mydata_p =  $obj[$obj['mode']]["data"][$key_p];
$no = array_column($mydata_p['layer'], 'id');
$key = array_search($_POST['layerid'], $no);
if ($key === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "P2P Dec Setting Error.Data(ID:" . $_POST['id'] . " layerid:" . $_POST['layerid'] . ") is not found");
  return false;
}
$mydata =  $mydata_p['layer'][$key];
$obj[$obj['mode']]["data"][$key_p]["id"] = (int)$_POST["id"];
$mydata["id"] = (int)$_POST['layerid'];
$mydata["desc"] = htmlentities($_POST["desc"]);
if (isset($_POST["ip_multi"])) {
  $mydata["ip_multi"] = true;
} else {
  $mydata["ip_multi"] = false;
}
if (isset($_POST["ip_multi2"])) {
  $mydata["ip_multi2"] = true;
} else {
  $mydata["ip_multi2"] = false;
}
if (isset($_POST["ip_multi3"])) {
  $mydata["ip_multi3"] = true;
} else {
  $mydata["ip_multi3"] = false;
}
if (isset($_POST["ip_multi4"])) {
  $mydata["ip_multi4"] = true;
} else {
  $mydata["ip_multi4"] = false;
}
if ($mydata["ip_multi"]) {
  $mydata["recv_ip"] = $_POST['recv_ip'];
} else {
  $mydata["recv_ip"] = "";
}

$mydata["recv_port"] = (int)$_POST['recv_port'];
if ($_POST["switch"] == 1) {
  $mydata["switch_time"] = (int)$_POST["switch_time"];
}
if ($_POST["switch"] == 1 || $_POST["switch"] == 2) {
  if ($mydata["ip_multi2"]) {
    $mydata["recv_ip2"] = $_POST['recv_ip2'];
  } else {
    $mydata["recv_ip2"] = "";
  }
  $mydata["recv_port2"] = $_POST['recv_port2'];
  if ($mydata["ip_multi3"]) {
    $mydata["recv_ip3"] = $_POST['recv_ip3'];
  } else {
    $mydata["recv_ip3"] = "";
  }
  $mydata["recv_port3"] = $_POST['recv_port3'];
  if ($mydata["ip_multi4"]) {
    $mydata["recv_ip4"] = $_POST['recv_ip4'];
  } else {
    $mydata["recv_ip4"] = "";
  }
  $mydata["recv_port4"] = $_POST['recv_port4'];
}
$mydata["v_codec"] = $_POST['v_codec'];
$mydata["a_codec"] = $_POST['a_codec'];
if($mydata["a_codec"] != "none"){
  $mydata["two_way_audio"] = $_POST['two_way_audio'];
  $mydata["two_way_ip"] = $_POST['two_way_ip'];
  $mydata["two_way_port"] = (int)$_POST['two_way_port'];
  $mydata["a_bitrate"] = $_POST['a_bitrate'];
  if($mydata["a_bitrate"] == "custom"){
    $mydata["a_bitrate_custom"] = (int)$_POST['a_bitrate_custom'];
  }
  $mydata["two_way_volume"] = (int)$_POST['two_way_volume'];
}else{
  $mydata["two_way_audio"] = "off";
}

$mydata["sync"] = (int)$_POST['sync'];
if($mydata["sync"] == 2){
  $mydata["dlyrc"] = $_POST['dlyrc'];
  $mydata["novideo"] = (int)$_POST["novideo"];
}else{
  $mydata["dlyrc"] = "off";
  $mydata["novideo"] = 0;
}
$mydata["jitter"] = (int)$_POST['jitter'];
$mydata["switch"] = (int)$_POST["switch"];
$mydata["delay_time"] = $_POST["delay_time"];
if($mydata["delay_time"] == "custom"){
  $mydata["delay_time_custom"] = (int)$_POST["delay_time_custom"];
}
if ($_POST['settingType'] == "detail") {
  $mydata["function"] = (int)$_POST['function'];
  if($mydata["function"] == 1 || $mydata["function"] == 2 || $mydata["function"] == 4){
    $mydata["encoder_ip"] = $_POST['encoder_ip'];
    $mydata["encoder_port"] = (int)$_POST['encoder_port'];
    $mydata["cngc"] = filter_var($_POST["cngc"], FILTER_VALIDATE_BOOLEAN);
  }else{
    $mydata["cngc"] = false;
  }
  $mydata["ttl"] = (int)$_POST['ttl'];
  $mydata["encryption"] = $_POST['encryption'];
  if($mydata["id"] == 0){
    $mydata["storage_file"] = $_POST['storage_file'];
    if ($_POST['storage_file'] != "off") {
      $mydata["storage_path"] = $_POST['storage_path'];
      $mydata["storage_bit"] = (int)$_POST['storage_bit'];
    }
  }
}
if($mydata["sync"] == 0){
  $mydata["storage_file"] = "off";
}
$obj["Dec"]["data"][$key_p]['layer'][$key] = $mydata;

//Write a object in Setting File
writeSettingData($obj);

//Log Write
LogOut("INFO", "P2P Dec Setting End");
header("Content-type: application/json; charset=UTF-8");
echo json_encode(array($msg, $obj["Dec"]));
exit;
