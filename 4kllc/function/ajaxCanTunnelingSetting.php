<?php
include_once 'function.php';
include_once 'can_functions.php';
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

LogOut("INFO", "CAN Tunneling Start(" . $_POST["com"] . ")");

switch ($_POST["com"]) {

  // SAVE — persists Start Operation preference only.
  // Per spec: ON => LLC auto-runs CAN開始 on its next boot.
  //           OFF => LLC waits for manual Execute after reboot.
  // This handler does NOT start/stop the CAN session itself.
  case "startbtn":
    if (!isset($_POST["obj"])) {
      echo json_encode($rtn);
      exit;
    }
    $start = ($_POST["obj"] === "true") ? 1 : 0;
    $obj["tnlcan"]["start"] = $start;
    writeSettingData($obj);
    can_fake_set_start($start); // keep fake session in sync (no-op when real backend is live)
    $rtn = array(true, "msg" => $arrLang["message"]["result_ok"]);
    break;

  // EXECUTE — the only "start" path.
  // Reachable only when Active toggle is ON (frontend enforces this).
  // Per manual: "If already running, starting it again will internally
  // stop and restart the process" — so we always allstop first.
  // To STOP an active operation, the user must click the STOP button.
  case "activebtn":
    if (!isset($_POST["obj"]) || $_POST["obj"] !== "true") {
      // Defense in depth: Execute should never be reachable with
      // Active=OFF, but reject the payload if it somehow arrives.
      echo json_encode($rtn);
      exit;
    }

    // Internal stop-then-start (per manual spec)
    $result_stop = can_allstop();

    $msg = "";
    $rtnFlg = true;
    $result = can_run();
    if (!$result[0]) {
      $msg = $result[2];
      $obj["tnlcan"]["active"] = 0;
      $rtnFlg = false;
    } else {
      $msg = $arrLang["message"]["start"];
      $obj["tnlcan"]["active"] = 1;
    }

    writeSettingData($obj);

    $cansts = getCANsts();
    $rtn = array($rtnFlg, "sts" => $cansts, "msg" => $msg);
    break;

  // STOP — emergency stop. Deletes all BCM channels immediately.
  // MITRA detects ~10ms silence and self-stops.
  case "allstopbtn":
    $result = can_allstop();
    $obj["tnlcan"]["active"] = 0;
    writeSettingData($obj);
    $cansts = getCANsts();
    $rtn = array(true, "sts" => $cansts, "msg" => $arrLang["message"]["result_stop"]);
    break;

  // Status refresh — the rotate icon next to "Run Status"
  case "updatebtn":
    $cansts = getCANsts();
    $rtn = array(true, "sts" => $cansts);
    break;

  default:
    echo json_encode($rtn);
    exit;
    break;
}

LogOut("INFO", "CAN Tunneling End(" . $_POST["com"] . ")");
echo json_encode($rtn);
exit;