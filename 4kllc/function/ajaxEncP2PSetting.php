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
  || !isset($_POST['ip1_ipaddress'])
  || !isset($_POST['ip1_dport'])
  || !isset($_POST['coding_mode'])
  || ($_POST['coding_mode'] != "nbs" && $_POST['coding_mode'] != "nbn" && $_POST['coding_mode'] != "nfn" && $_POST['coding_mode'] != "lfn")
  || !isset($_POST['v_codec'])
  || !isset($_POST['v_bitrate'])
  || !isset($_POST['a_codec'])
  || !isset($_POST['two_way_audio'])
  || ($_POST["v_codec"] == "none" && $_POST["a_codec"] == "none")
  || ($_POST["a_codec"] != "none" && !isset($_POST['a_bitrate']))
  || (isset($_POST['a_bitrate']) && $_POST['a_bitrate'] == "custom" && !isset($_POST['a_bitrate_custom']))
  || (isset($_POST['a_bitrate']) && $_POST['a_bitrate'] == "custom" && !abitValueCheck($_POST['a_bitrate_custom'], $_POST["a_codec"], true))
  || !validateIPorDomain($_POST['ip1_ipaddress'])
  || !portValueCheck($_POST['ip1_dport'], true)
  || $_POST['resolution'] === ""
  || ($_POST['resolution'] === "custom" && (!is_numeric($_POST['resolution_w'])
    || !numberCheck($_POST['resolution_w'], 128, $reso_w_max)
    || $_POST['resolution_w'] % 32 !== 0))
  || ($_POST['resolution'] == "custom" && (!is_numeric($_POST['resolution_h'])
    || !numberCheck($_POST['resolution_h'], 90, $reso_h_max)
    || $_POST['resolution_h'] % 2 !== 0))
  || $_POST['v_bitrate'] === ""
  || $_POST['v_framerate'] === ""
  || ($_POST['v_bitrate'] == "custom" && ($_POST['v_bitrate_custom'] === ""
    || !is_numeric($_POST['v_bitrate_custom'])
    || !numberCheck($_POST['v_bitrate_custom'], 20, 25000)))
  || ($_POST['two_way_audio'] == "on" &&
    (
      !isset($_POST['two_way_ip'])
      || !isset($_POST['two_way_port'])
      || !isset($_POST['two_way_latency'])
      || !isset($_POST['two_way_volume'])
      || !portValueCheck($_POST['two_way_port'], true)
      || !numberCheck($_POST["two_way_volume"], 0, 200)
      || !numberCheck($_POST["two_way_latency"],10,300)
      ))
  || ($_POST['two_way_audio'] == "on" &&
    isset($_POST["two_way_ip_multi"]) 
    && !filter_var($_POST['two_way_ip'], FILTER_VALIDATE_IP))
  || !isset($_POST["format"])
  || ($_POST["format"] != "ts" && $_POST["format"] != "rtp")
) {
  echo "Invalid Access!";
  exit;
}
if ($_POST['settingType'] ==  "detail") {
  if (
    !isset($_POST['ip1_sport'])
    || !isset($_POST['ip2_ipaddress'])
    || !isset($_POST['ip3_ipaddress'])
    || !isset($_POST['ip4_ipaddress'])
    || !isset($_POST['ip2_dport'])
    || !isset($_POST['ip3_dport'])
    || !isset($_POST['ip4_dport'])
    || !isset($_POST['storage_file'])
    || !isset($_POST['storage_path'])
    || !isset($_POST["cngc"])
    || ($_POST["cngc"] !== "off" && $_POST["cngc"] !== "on1" && $_POST["cngc"] !== "on2" && $_POST["cngc"] !== "on3" && $_POST["cngc"] !== "on4")
    || ($_POST["format"] == "rtp" && (!isset($_POST['function']) || !isset($_POST['encryption'])))
    || !isset($_POST['ip_dscp'])
    || !isset($_POST['intra_type'])
    || !isset($_POST['minq'])
    || !isset($_POST['ttl'])
    || !isset($_POST['intra_cycle'])
    || (!isset($_POST["multiple_delivery"]) && $_POST['ip1_sport'] !== "" && !portValueCheck($_POST['ip1_sport'], true))
    || !dstIpPortCheck($_POST['ip2_ipaddress'], $_POST['ip2_dport'])
    || !dstIpPortCheck($_POST['ip3_ipaddress'], $_POST['ip3_dport'])
    || !dstIpPortCheck($_POST['ip4_ipaddress'], $_POST['ip4_dport'])
    || (isset($_POST["multiple_delivery"]) && $_POST['ip2_ipaddress'] === "" && $_POST['ip3_ipaddress'] === "" && $_POST['ip4_ipaddress'] === "")
    || !numberCheck($_POST['ip_dscp'], 0, 63)
    || !numberCheck($_POST['ttl'], 1, 255)
    || (isset($_POST['function']) && !numberCheck($_POST['function'],0,8))
    || ($_POST['storage_file'] != "off" && $_POST['storage_path'] === "")
    || ($_POST["format"] == "ts" && (!isset($_POST["ts_alignment"]) || !numberCheck($_POST["ts_alignment"], 3, 7)))
    || ($_POST["format"] == "rtp" && (!isset($_POST["rtp_mtu"]) || !numberCheck($_POST['rtp_mtu'], 600, 1400)))
    || (isset($_POST["roi1_area"]) && !isset($_POST["roi1_quality"]))
    || (isset($_POST["roi2_area"]) && !isset($_POST["roi2_quality"]))
    || (isset($_POST["roi3_area"]) && !isset($_POST["roi3_quality"]))
    || (isset($_POST["roi1_area"]) && !numberCheck($_POST['roi1_area'], 0, 8))
    || (isset($_POST["roi2_area"]) && !numberCheck($_POST['roi2_area'], 0, 8))
    || (isset($_POST["roi3_area"]) && !numberCheck($_POST['roi3_area'], 0, 8))
    || (isset($_POST["roi1_quality"]) && !numberCheck($_POST['roi1_quality'], 1, 3))
    || (isset($_POST["roi2_quality"]) && !numberCheck($_POST['roi2_quality'], 1, 3))
    || (isset($_POST["roi3_quality"]) && !numberCheck($_POST['roi3_quality'], 1, 3))
    || ($_POST["intra_cycle"] != "0.5" && $_POST["intra_cycle"] != "1.5" && !numberCheck($_POST["intra_cycle"], 1, 5))
  ) {
    echo "Invalid Access!";
    exit;
  }
}

//Log Write
LogOut("INFO", "P2P Enc Setting Start");

//All paramater Check Done!
$msg = "OK";
//Set a Data for object
$tmp = $obj["Enc"]["data"];
$no = array_column($tmp, 'id');
$key = array_search($_POST['id'], $no);
if ($key === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "P2P Enc Setting Error.Data(id:" . $_POST['id'] . ") is not found");
  return false;
}
$mydata =  $obj[$obj['mode']]["data"][$key];
if (isset($_POST["two_way_ip_multi"])) {
  $mydata["two_way_ip_multi"] = true;
} else {
  $mydata["two_way_ip_multi"] = false;
}
$mydata["id"] = (int)$_POST["id"];
$mydata["desc"] = htmlentities($_POST["desc"]);
$mydata["ip1_ipaddress"] = $_POST['ip1_ipaddress'];
$mydata["ip1_dport"] = (int)$_POST['ip1_dport'];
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
//v_framerateが1以下
if (strpos($mydata["v_framerate"], '/') !== false) {
  $_POST["cngc"] = "off";
  $mydata["cngc"] = "off";
  $_POST["storage_fiile"] = "off";
  $mydata["storage_file"] = "off";
}
$mydata["a_codec"] = $_POST['a_codec'];
if ($mydata["a_codec"] != "none") {
  $mydata["a_bitrate"] = $_POST['a_bitrate'];
  if ($mydata["a_bitrate"] == "custom") {
    $mydata["a_bitrate_custom"] = (int)$_POST['a_bitrate_custom'];
  }
  $mydata["two_way_audio"] = $_POST['two_way_audio'];
  if ($mydata["two_way_audio"] == "on") {
    if(isset($_POST["two_way_ip_multi"])){
      $mydata["two_way_ip_multi"] = true;
    }else{
      $mydata["two_way_ip_multi"] = false;
    }
    if($mydata["two_way_ip_multi"]){
      $mydata["two_way_ip"] = $_POST['two_way_ip'];
    }
    $mydata["two_way_port"] = (int)$_POST['two_way_port'];
    $mydata["two_way_latency"] = (int)$_POST['two_way_latency'];
    $mydata["two_way_volume"] = (int)$_POST['two_way_volume'];
  }
}else{
  $mydata["two_way_audio"] = "off";
}
$mydata["format"] = $_POST['format'];
if ($_POST['settingType'] == "detail") {
  $mydata["multiple_delivery"] = false;
  if (isset($_POST["multiple_delivery"])) {
    $mydata["multiple_delivery"] = true;
  }
  //v_framerateが1以下
  if (strpos($mydata["v_framerate"], '/') !== false) {
    if($_POST['function'] >= 2){
      echo "Invalid Access!";
      exit;
    }
  }
  if($mydata["multiple_delivery"]){
    $mydata["ip2_ipaddress"] = $_POST['ip2_ipaddress'];
    $mydata["ip2_dport"] = $_POST['ip2_dport'];
    $mydata["ip3_ipaddress"] = $_POST['ip3_ipaddress'];
    $mydata["ip3_dport"] = $_POST['ip3_dport'];
    $mydata["ip4_ipaddress"] = $_POST['ip4_ipaddress'];
    $mydata["ip4_dport"] = $_POST['ip4_dport'];
  }else{
    $mydata["ip1_sport"] = $_POST['ip1_sport'];
  }
  $mydata["storage_file"] = $_POST['storage_file'];
  if($mydata["storage_file"] != "off"){
    $mydata["storage_path"] = $_POST['storage_path'];
  }
  if ($_POST["format"] == "rtp") {
    $mydata["function"] = (int)$_POST['function'];
    $mydata["encryption"] = $_POST['encryption'];
    $mydata["rtp_mtu"] = (int)$_POST['rtp_mtu'];
    //v_framerateが1以下でなければROI使用可能
    if (strpos($mydata["v_framerate"], '/') === false) {
      if (isset($_POST["roi1_area"])) {
        $mydata["roi1_area"] = (int)$_POST["roi1_area"];
        $mydata["roi1_quality"] = (int)$_POST["roi1_quality"];
      } else {
        $mydata["roi1_area"] = "";
        $mydata["roi1_quality"] = 1;
      }
      if (isset($_POST["roi2_area"])) {
        $mydata["roi2_area"] = (int)$_POST["roi2_area"];
        $mydata["roi2_quality"] = (int)$_POST["roi2_quality"];
      } else {
        $mydata["roi2_area"] = "";
        $mydata["roi2_quality"] = 1;
      }
      if (isset($_POST["roi3_area"])) {
        $mydata["roi3_area"] = (int)$_POST["roi3_area"];
        $mydata["roi3_quality"] = (int)$_POST["roi3_quality"];
      } else {
        $mydata["roi3_area"] = "";
        $mydata["roi3_quality"] = 1;
      }
    }
    if($mydata["function"] == 1 || $mydata["function"] == 2 || $mydata["function"] >= 6){
      $mydata["cngc"] = $_POST["cngc"];
    }else{
      $mydata["cngc"] = "off";
    }
  } else {
    $mydata["ts_alignment"] = (int)$_POST['ts_alignment'];
    $mydata["encryption"] = "off";
    $mydata["function"] = 0;
    $mydata["roi1_area"] = "";
    $mydata["roi2_area"] = "";
    $mydata["roi3_area"] = "";
    $mydata["roi1_quality"] = 1;
    $mydata["roi2_quality"] = 1;
    $mydata["roi3_quality"] = 1;
  }
  $mydata["ip_dscp"] = (int)$_POST['ip_dscp'];
  $mydata["intra_type"] = $_POST['intra_type'];
  $mydata["minq"] = (int)$_POST['minq'];
  $mydata["ttl"] = (int)$_POST['ttl'];
  $mydata["intra_cycle"] = $_POST["intra_cycle"];
}
$obj["Enc"]["data"][$key] = $mydata;

//Write a object in Setting File
writeSettingData($obj);

//Log Write
LogOut("INFO", "P2P Enc Setting End");
header("Content-type: application/json; charset=UTF-8");
echo json_encode(array($msg, $obj["Enc"]));
exit;
