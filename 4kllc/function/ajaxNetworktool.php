<?php
include_once 'function.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
$rtn = array("result" => false, "msg" => "Invalid Access!");
header("Content-type: application/json; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo json_encode($rtn);
  exit;
}

if (!isset($_POST['com'])) {
  echo json_encode($rtn);
  exit;
}
switch ($_POST['com']) {
  case "bandwidth":
    if ($obj["mode"] == "Enc") {
      if (
        !isset($_POST['ipaddress']) || !isset($_POST['port']) || !isset($_POST['data']) || !isset($_POST['bandwidth'])
        || !validateIPorDomain($_POST['ipaddress'])
        || !portValueCheck($_POST['port'])
        || !numberCheck($_POST["data"], 600, 1472)
        || !numberCheck($_POST["bandwidth"], 10, 25000)
      ) {
        echo json_encode($rtn);
        exit;
      }
    } else {
      if (!isset($_POST['port'])) {
        echo json_encode($rtn);
        exit;
      }
    }
    break;
  case "jitter":
    if (
      !isset($_POST['ipaddress']) || !isset($_POST['size'])
      || !validateIPorDomain($_POST['ipaddress'])
      || !numberCheck($_POST["size"], 54, 1472)
    ) {
      echo json_encode($rtn);
      exit;
    }
    break;
  case "packet_stop":
    break;
  case "packet_start":
    if (!isset($_POST["filename"])) {
      echo json_encode($rtn);
      exit;
    }
    // 半角英数字と記号 "/", "-", "_", "." のみ許可
    if (!preg_match('/^[a-zA-Z0-9\/\-\_\.]+$/', $_POST["filename"])) {
      $rtn["msg"] = $arrLang["contents"]["networktool"]["usb"] .":" .$arrLang["message"]["error_occur"];
      echo json_encode($rtn);
      exit;
    }
    break;
  case "storage":
  case "cancel_measure":
  case "sts_measure":
    break;
  default:
    echo json_encode($rtn);
    exit;
    break;
}
//Log Write
LogOut("INFO", "Networktool " . $_POST["com"] . " Start");
switch ($_POST['com']) {
  case "cancel_measure":
    cancelBandwidth();
    $result = true;
    break;
  case "sts_measure":
    $result = getBandwidth();
    break;
  case "bandwidth":
    if ($obj["mode"] == "Enc") {
      $rtn = setBandwidth($_POST['ipaddress'], $_POST['port'], 0, $_POST['data'], $_POST['bandwidth']);
    } else {
      $rtn = setBandwidth("", $_POST['port']);
    }
    if($rtn[0]){
      $result["result"] = true;
    }else{
      $result["result"] = false;
      $result["msg"] = $rtn[2];
    }
    break;
  case "jitter":
    $rtn = setJitter($_POST['ipaddress'], 5, $_POST['size']);
    if($rtn[0]){
      $result["result"] = true;
      $result["data"] = $rtn["data"];
    }else{
      $result["result"] = false;
      $result["msg"] = $rtn["msg"];
    }
    break;
  case "detail":
    break;
  case "packet_start":
    $result = pktCapture("start", $_POST["filename"]);
    break;
  case "packet_stop":
    $result = pktCapture("stop");
    break;
  case "storage":
    $result = pktCapture("storage");
    break;
}
LogOut("INFO", "Networktool " . $_POST["com"] . " End");
echo json_encode($result);
exit;
