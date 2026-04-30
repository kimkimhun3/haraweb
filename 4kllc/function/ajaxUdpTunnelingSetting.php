<?php
include_once 'function.php';
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}
header("Content-type: application/json; charset=UTF-8");
$rtn = array(false, "msg" => "Invalid Access!");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo json_encode($rtn);
  exit;
}
if (!isset($_POST['com'])) {
  echo json_encode($rtn);
  exit;
}
//Log Write
LogOut("INFO", "UDP Tunneling Start(" . $_POST["com"] . ")");
$msg = "";
switch ($_POST["com"]) {
  case "startbtn":
    if (!isset($_POST["obj"]) || !is_array($_POST["obj"]) || !isset($_POST["ch"]) || !numberCheck((int)$_POST["ch"],1,4) || count($_POST["obj"]) !== 4) {
      echo json_encode($rtn);
      exit;
    }
    $tnludp_start = [0, 0, 0, 0];
    foreach ($_POST["obj"] as $key => $value) {
      if ($value == "true") {
        $tnludp_start[$key] = 1;
      } else {
        $tnludp_start[$key] = 0;
      }
    }
    $obj["tnludp"]["start"] = $tnludp_start;
    writeSettingData($obj);
    $rtn = array(true, "msg" => $arrLang["message"]["result_ok"]);
    break;
  case "allstopbtn":
    $result = tnl_allstop();
    $obj["tnludp"]["active"] = [0, 0, 0, 0];
    writeSettingData($obj);
    $tnlsts = getTNLsts();
    $rtn = array(true, "sts" => $tnlsts, "msg" => $arrLang["message"]["result_stop"]);
    break;
  case "activebtn":
    if (!isset($_POST["obj"]) || !is_array($_POST["obj"]) || !isset($_POST["ch"]) || !numberCheck((int)$_POST["ch"],1,4) || count($_POST["obj"]) != 4) {
      echo json_encode($rtn);
      exit;
    }
    $tnludp_active = [0, 0, 0, 0];
    foreach ($_POST["obj"] as $key => $value) {
      if ($value == "true") {
        $tnludp_active[$key] = 1;
      } else {
        $tnludp_active[$key] = 0;
      }
    }
    $rtnFlg = true;
    $result_stop = tnl_allstop();
    $msg = "";
    foreach ($tnludp_active as $key => $value) {
      if (($key +1) <= $_POST["ch"] && $value == 1) {
        $result = tnl_run_ch($key + 1);
        if (!$result[0]) {
          $msg .= "CH" . ($key + 1) . " : " . $result[2] . "\n";
          $tnludp_active[$key] = 0;
          $rtnFlg = false;
        } else {
          $msg .= "CH" . ($key + 1) . " : " . $arrLang["message"]["start"] . "\n";
        }
      }
    }
    $tnlsts = getTNLsts();
    $rtn = array($rtnFlg, "sts" => $tnlsts, "msg" => $msg);
    break;
  case "updatebtn":
    $arrResult = array();
    $tnlsts = getTNLsts();
    $rtn = array(true, "sts" => $tnlsts);
    break;
  case "ch_save":
    if (
      !isset($_POST["ch"]) || !numberCheck($_POST["ch"], 1, 4) ||
      !isset($_POST['iface']) || !isset($_POST['end']) ||
      !isset($_POST['endtxt_code']) || !isset($_POST['endtxt_time']) ||
      !isset($_POST['speed']) || !isset($_POST['data']) ||
      !isset($_POST['parity']) || !isset($_POST['stop']) ||
      !isset($_POST['flow']) || !isset($_POST['ip']) || !isset($_POST['port']) ||
      $_POST['ip'] === "" ||
      !validateIPorDomain($_POST['ip']) || !portValueCheck($_POST['port'])
      || ($_POST["end"] != "code" && $_POST["end"] != "time")
      || !numberCheck($_POST["speed"], 1200, 57600)
      || !numberCheck($_POST["data"], 7, 8)
      || !numberCheck($_POST["stop"], 1, 2)
      || ($_POST["iface"] != "RS232" && $_POST["iface"] != "RS485-2W" && $_POST["iface"] != "RS485-4W" && $_POST["iface"] != "RS422")
      || ($_POST["flow"] != "none" && $_POST["flow"] != "XON-XOFF" && $_POST["flow"] != "RTS-CTS")
      || ($_POST["parity"] != "none" && $_POST["parity"] != "odd" && $_POST["parity"] != "even")
      || ($_POST["end"] == "code" && !isHexInRange($_POST["endtxt_code"]))
      || ($_POST["end"] == "time" && !numberCheck($_POST["endtxt_time"], 10, 1000))
    ) {
      echo json_encode($rtn);
      exit;
    }
    $ch = "ch" . $_POST["ch"];
    $mydata = $obj["tnludp"][$ch];
    $mydata["iface"] = $_POST["iface"];
    $mydata["end"] = $_POST["end"];
    if ($_POST["end"] == "code") {
      $mydata["endtxt"] = $_POST["endtxt_code"];
    } else {
      $mydata["endtxt"] = $_POST["endtxt_time"];
    }
    $mydata["speed"] = (int)$_POST["speed"];
    $mydata["data"] = (int)$_POST["data"];
    $mydata["parity"] = $_POST["parity"];
    $mydata["stop"] = (int)$_POST["stop"];
    $mydata["flow"] = $_POST["flow"];
    $mydata["ip"] = $_POST["ip"];
    $mydata["port"] = (int)$_POST["port"];
    $obj["tnludp"][$ch] = $mydata;
    writeSettingData($obj);
    $rtn = array(true, "msg" => $arrLang["message"]["result_ok"],"tnl_data"=>$obj["tnludp"]);
    break;
  case "log_get":
    if (!isset($_POST["obj"]) || !numberCheck($_POST["obj"], 1, 4)) {
      echo json_encode($rtn);
      exit;
    }
    $type = "get";
    $result = tnl_log($type, $_POST["obj"]);
    if ($result[0]) {
      $rtn = array(true, "log" => $result[1]);
    } else {
      $rtn = array(false, "msg" => $result[2]);
    }
    break;
  case "log_clear":
    if (!isset($_POST["obj"]) || !numberCheck($_POST["obj"], 1, 4)) {
      echo json_encode($rtn);
      exit;
    }
    $type = "clr";
    $result = tnl_log($type, $_POST["obj"]);
    if ($result[0]) {
      $rtn = array(true);
    } else {
      $rtn = array(false, "msg" => $result[2]);
    }
    break;
  default:
    echo json_encode($rtn);
    exit;
    break;
}

//Log Write
LogOut("INFO", "UDP Tunneling End(" . $_POST["com"] . ")");
echo json_encode($rtn);
exit;
