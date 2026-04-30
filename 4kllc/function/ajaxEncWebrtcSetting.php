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

// Valid WebRTC video codecs: hevc, avcB, avcM, avcH, avccb, avccm, avcch, none
$valid_video_codecs = array("none", "hevc", "avcB", "avcM", "avcH", "avccb", "avccm", "avcch");
// Valid WebRTC coding modes: nbs, nbn, nfn, lfn
$valid_coding_modes = array("nbs", "nbn", "nfn", "lfn");
// Valid intra types: slice, cframe, vframe
$valid_intra_types = array("slice", "cframe", "vframe");
// Valid audio codecs: opus, none (WebRTC doesn't support AAC)
$valid_audio_codecs = array("none", "opus");

if (
  !isset($_POST['id']) || !isset($_POST['settingType'])
  || !isset($_POST["desc"])
  || mb_strlen($_POST["desc"], 'UTF-8') > 16
  || !isset($_POST['v_codec'])
  || !in_array($_POST['v_codec'], $valid_video_codecs)
  || !isset($_POST['resolution'])
  || !isset($_POST['v_bitrate'])
  || !isset($_POST['v_framerate'])
  || !isset($_POST['a_codec'])
  || !in_array($_POST['a_codec'], $valid_audio_codecs)
  || ($_POST["v_codec"] == "none" && $_POST["a_codec"] == "none")
  || ($_POST["a_codec"] != "none" && !isset($_POST['a_bitrate']))
  || (isset($_POST['a_bitrate']) && $_POST['a_bitrate'] == "custom" && !isset($_POST['a_bitrate_custom']))
  || (isset($_POST['a_bitrate']) && $_POST['a_bitrate'] == "custom" && !abitValueCheck($_POST['a_bitrate_custom'], $_POST["a_codec"], true))
  || $_POST['resolution'] === ""
  || ($_POST['resolution'] == "custom" && (!is_numeric($_POST['resolution_w'])
    || !numberCheck($_POST['resolution_w'], 128, $reso_w_max)
    || $_POST['resolution_w'] % 32 !== 0))
  || ($_POST['resolution'] == "custom" && (!is_numeric($_POST['resolution_h'])
    || !numberCheck($_POST['resolution_h'], 90, $reso_h_max)
    || $_POST['resolution_h'] % 2 !== 0))
  || $_POST['v_bitrate'] === ""
  || ($_POST['v_bitrate'] == "custom" && ($_POST['v_bitrate_custom'] === ""
    || !is_numeric($_POST['v_bitrate_custom'])
    || !numberCheck($_POST['v_bitrate_custom'], 20, 25000)))
  || $_POST['v_framerate'] === ""
) {
  echo "Invalid Access!";
  exit;
}

// Validate coding_mode for video codecs (not required for "none")
if ($_POST['v_codec'] != "none") {
  if (!isset($_POST['coding_mode']) || !in_array($_POST['coding_mode'], $valid_coding_modes)) {
    echo "Invalid Access!";
    exit;
  }
}

// server_port, TURN/STUN validation removed - these are now managed in webrtc_parameters.conf

if ($_POST['settingType'] ==  "detail") {
  if (
    !isset($_POST['function'])
    || !numberCheck($_POST['function'], 0, 1)
    || !isset($_POST['intra_type'])
    || !in_array($_POST['intra_type'], $valid_intra_types)
    || !isset($_POST['minq'])
    || !numberCheck($_POST['minq'], 0, 51)
    || !isset($_POST['mtu'])
    || !numberCheck($_POST['mtu'], 600, 1400)
  ) {
    echo "Invalid Access!";
    exit;
  }
  
  // Validate intra_cycle only for cframe/vframe
  if ($_POST['intra_type'] == "cframe" || $_POST['intra_type'] == "vframe") {
    if (
      !isset($_POST['intra_cycle'])
      || ($_POST["intra_cycle"] != "0.5" && $_POST["intra_cycle"] != "1.5" && !numberCheck($_POST["intra_cycle"], 1, 5))
    ) {
      echo "Invalid Access!";
      exit;
    }
  }
}

// updateWebRTCServerPort() function removed - no longer needed

//All paramater Check Done!
//Log Write
LogOut("INFO", "WebRTC Setting Start");

$msg = "OK";

//Set a Data for object
$tmp = $obj["Enc"]["data"];
$no = array_column($tmp, 'id');
$key = array_search($_POST['id'], $no);
if ($key === false) {
  echo "Invalid Error.";
  //Log Write
  LogOut("ERROR", "WebRTC Setting Error. Data(id:" . $_POST['id'] . ") is not found");
  return false;
}

$mydata =  $obj[$obj['mode']]["data"][$key];
$mydata["id"] = (int)$_POST["id"];
$mydata["desc"] = htmlentities($_POST["desc"]);
// server_port, TURN/STUN removed - managed in webrtc_parameters.conf
$mydata["v_codec"] = $_POST['v_codec'];

if($mydata["v_codec"] != "none"){
  $mydata["coding_mode"] = $_POST["coding_mode"];
  $mydata["resolution"] = $_POST['resolution'];
  if($mydata["resolution"] == "custom"){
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
  $mydata["function"] = (int)$_POST['function'];
  $mydata["intra_type"] = $_POST['intra_type'];
  $mydata["minq"] = (int)$_POST['minq'];
  $mydata["mtu"] = (int)$_POST['mtu'];
  
  // Only save intra_cycle for cframe/vframe
  if ($mydata["intra_type"] == "cframe" || $mydata["intra_type"] == "vframe") {
    $mydata["intra_cycle"] = $_POST["intra_cycle"];
  } else {
    // For slice, use default value or empty
    $mydata["intra_cycle"] = "1";
  }
}

$obj["Enc"]["data"][$key] = $mydata;

//Write a object in Setting File
writeSettingData($obj);

// updateWebRTCServerPort() call removed - no longer needed

//Log Write
LogOut("INFO", "WebRTC Enc Setting End");
header("Content-type: application/json; charset=UTF-8");
echo json_encode(array($msg, $obj["Enc"]));
exit;