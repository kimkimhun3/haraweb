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

header("Content-type: application/json; charset=UTF-8");
$result = array(false, "msg"=>"Invalid Access");
//Setting SSH
if (isset($_POST["ssh_use"])) {
  $isRun = checkStatus("");
  if ($_POST["ssh_use"] != "on" && $_POST["ssh_use"] != "off") {
    echo json_encode($result);
    exit;
  }
  if ($isRun) {
    $result["msg"] = $arrLang["message"]["enc_error"];
    if ($obj["mode"] == "Dec") {
      $result["msg"] = $arrLang["message"]["dec_error"];
    }
    echo json_encode($result);
    exit;
  }
  $value = true;
  if ($_POST["ssh_use"] == "off") {
    $value = false;
  }
  $obj["debug"]["ssh"] = $value;
  writeSettingData($obj);

  //doCommand
  $result_nwk = setNetwork($obj["mode"]);
  if($result_nwk[0]){
    $result[0] = true;
    $result["msg"] = $arrLang["message"]["setting_ok"];
  }else{
    $result["msg"] = $result_nwk[2];
  }
  echo json_encode($result);
  exit;
}

//Setting threshold
if (isset($_POST["threshold"])) {
  if (!isset($_POST["type"])) {
    echo json_encode($result);
    exit;
  }
  if ($_POST["type"] == "delete") {
    $rtn = setTHDwrite("");
  } else if ($_POST["type"] == "setting") {
    $datas = explode(",", $_POST["threshold"]);
    $Flg = true;
    if (count($datas) > 10) {
      $result["msg"] = "The setting value is up to 10.";
      echo json_encode($result);
      exit;
    }
    //$arrLang = getLangData();
    foreach ($datas as $data) {
      if (preg_match('/^[0-9]+$/', $data)) {
        if ($data < 0 || $data > 65535) {
          $Flg = false;
          break;
        }
      } else {
        $Flg = false;
        break;
      }
    }
    if (!$Flg) {
      $result["msg"] = $arrLang["validation"]["debug_dynamic_no_Threshold"];
      echo json_encode($result);
      exit;
    }
    $rtn = setTHDwrite("--data=" . $_POST["threshold"]);
  } else {
    $rtn = readTHDwrite();
  }
  if(!$rtn[0]){
    $result["msg"] = $rtn[2];
  }else{
    $result[0] = true;
    if($_POST["type"] == "delete"){
      $result["msg"] = $arrLang["message"]["delete_done"];
    }else if($_POST["type"] == "setting"){
      $result["msg"] = $arrLang["message"]["setting_ok"];
    }else{
      $result["data"] = $rtn[1][1];
    }
  }
  echo json_encode($result);
  exit;
}

//Setting Dynamic Control paramaters
if (isset($_POST["dmcctl"])) {
  if (!isset($_POST["type"])) {
    echo json_encode($result);
    exit;
  }
  $type = $_POST["type"];
  $roi_param = "";
  $bitrate_param = "";
  $fps_param = "";

  if ($type == "roi") {
    if (!isset($_POST["roi_data"])) {
      echo json_encode($result);
      exit;
    }
    $roi_param = "--roi=";
    foreach ($_POST["roi_data"] as $roi) {
      $test = $roi;
      if ($roi == 1) {
        $roi_param .= $_POST["region_1"] . ":" . $_POST["quality_1"];
      } else if ($roi == 2) {
        if ($roi_param != "--roi=") {
          $roi_param .= ",";
        }
        $roi_param .= $_POST["region_2"] . ":" . $_POST["quality_2"];
      } else if ($roi == 3) {
        if ($roi_param != "--roi=") {
          $roi_param .= ",";
        }
        $roi_param .= $_POST["region_3"] . ":" . $_POST["quality_3"];
      }
    }
  } else {
    if (!isset($_POST["video_data"])) {
      echo json_encode($result);
      exit;
    }
    foreach ($_POST["video_data"] as $video) {
      if ($video == "bit") {
        if ($_POST["v_bitrate"] == "" || !numberCheck($_POST['v_bitrate'], 40, 25000)) {
          echo json_encode($result);
          exit;
        }
        $bitrate_param = "--bitrate=" . $_POST["v_bitrate"];
      }
      if ($video == "fps") {
        if (!isset($_POST["v_framerate"]) || $_POST["v_framerate"] == null) {
          echo json_encode($result);
          exit;
        }
        $fps_param = "--fps=" . $_POST["v_framerate"];
      }
    }
  }

  $param = "";
  if ($roi_param !== "") {
    $param .= " " . $roi_param;
  }
  if ($bitrate_param !== "") {
    $param .= " " . $bitrate_param;
  }
  if ($fps_param !== "") {
    $param .= " " . $fps_param;
  }

  $rtn = getsetDMCctl($param);
  if($rtn[0]){
    $result[0] = true;
    $result["msg"] = $arrLang["message"]["setting_ok"];
  }else{
    $result["msg"] = $rtn[2];
  }
  echo json_encode($result);
  exit;
}

echo json_encode($result);
exit;
