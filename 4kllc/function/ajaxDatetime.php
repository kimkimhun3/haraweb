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

$msg = "OK";
if (isset($_GET['type']) && $_GET['type'] == "get") {
  $time = getTime();
  if (!array_key_exists('time', $obj) || !array_key_exists('time_zone', $obj["time"])) {
    $obj["time"]["time_zone"] = "+09:00";
  }
  $data = array("date" => $time, "time_zone" => $obj["time"]["time_zone"]);
  print(json_encode($data));
  exit;
}
if (isset($_POST['type']) && $_POST['type'] == "set") {
  if (!isset($_POST["time_zone"]) || !isset($_POST["now"])) {
    header("Content-type: text/html; charset=UTF-8");
    return "Invalid Access!";
  }
  //Log Write
  LogOut("INFO", "Time Setting Start");
  $result = setRTCctl($_POST["now"], $_POST["time_zone"]);

  //Log Write
  LogOut("INFO", "Time Setting End");

  if ($result[0]) {
    $obj["time"]["time_zone"] = $_POST["time_zone"];
    writeSettingData($obj);
    $time = getTime();
    $result[1] = $time;
  }

  echo json_encode($result);
  exit;
}
