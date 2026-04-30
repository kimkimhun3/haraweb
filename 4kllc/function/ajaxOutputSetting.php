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
//parameter check
if (isset($_POST["type"]) && $_POST["type"] == "monilist") {
  $result = getMoniListAll();
  if ($result[0]) {
    $rtn = array(true, "monilist" => $result[1]);
  } else {
    $rtn = array(false, "msg" => $result[2]);
  }
  header("Content-type: application/json; charset=UTF-8");
  echo json_encode($rtn);
  exit;
} else {
  if (
    !isset($_POST['output_id'])
    || !isset($_POST['audio_volume'])
    || !isset($_POST['display_setup'])
    || !isset($_POST['resize'])
    || !isset($_POST['max_display'])
    || !numberCheck($_POST["audio_volume"], 0, 200)
    || ($_POST["output_id"] != "1" && $_POST["output_id"] != "2")
    || $_POST["display_setup"] === ""
    || !isset($_POST["backcolor"])
    || ($_POST["backcolor"] != 1 && $_POST["backcolor"] != 2)
    || ($_POST["resize"] != "true" && $_POST["resize"] != "false")
    || !isValidValue($_POST['max_display'])
  ) {
    echo "Invalid Access!";
    exit;
  }
}

header("Content-type: application/json; charset=UTF-8");
//Log Write
LogOut("INFO", "Output Setting Start");
$isRun = checkStatus("");
if($isRun){
  //Log Write
  LogOut("INFO", "Input Setting End");
  $rtn = array(false, "isRun"=>true, "msg"=>$arrLang["message"]["dec_error"]);
  echo json_encode($rtn);
  exit;
}
$moniSts = getMonists()[0];
$err_status = 0;
if (!$moniSts) {
  $err_status = -1;
}
if ($_POST['output_id'] != 1) {
  $usb_status = getUsbAudio("out");
  if (!$usb_status) {
    if ($err_status < 0) {
      $err_status = -3;
    } else {
      $err_status = -2;
    }
    $rtn = array(false, $err_status, $arrLang["message"]["ng_device"]);
    //Log Write
    LogOut("INFO", "Output Setting End");
    echo json_encode($rtn);
    exit;
  }
}
$_POST["resize"] = ($_POST["resize"] === "true");
$_POST["resize"] = boolval($_POST["resize"]);
//Set a Data for object
$rtn = setDevCtl($_POST['display_setup'], $_POST["backcolor"],$_POST["resize"],$_POST["max_display"]);
if (!$rtn[0] && $rtn[1] == "090") {
  $rtn[2] = $arrLang["message"]["devicefile_notfound"];
}
if ($rtn[0]) {
  $rtn[1] = "";
  $rtn[2] = $arrLang["message"]["result_ok"];
  $obj[$obj['mode']]["output_id"] = (int)$_POST['output_id'];
  $obj[$obj['mode']]["audio_volume"] = (int)$_POST['audio_volume'];
  $obj[$obj['mode']]["display_setup"] = $_POST['display_setup'];
  $obj[$obj['mode']]["backcolor"] = (int)$_POST['backcolor'];
  $obj[$obj['mode']]["resize"] = (bool)$_POST['resize'];
  $obj[$obj['mode']]["max_display"] = $_POST['max_display'];
  //Write a object in Setting File
  writeSettingData($obj);
}
//Log Write
LogOut("INFO", "Output Setting End");

echo json_encode($rtn);
exit;

function isValidValue($value) {
  // 数値x数値という形に一致する正規表現パターン
  $pattern = '/^(\d+)x(\d+)$/';
  // 正規表現に一致するか確認
  if (preg_match($pattern, $value, $matches)) {
      // 正規表現に一致する場合、前半と後半の数値に分割
      $firstNumber = intval($matches[1]);
      $secondNumber = intval($matches[2]);

      // 条件の確認
      if ($firstNumber >= 160 && $firstNumber <= 1920 && $secondNumber >= 90 && $secondNumber <= 1080) {
          return true;
      }
  }
  return false;
}
