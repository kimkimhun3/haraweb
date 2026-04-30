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
if (!isset($_POST['id']) || !isset($_POST['show_pattern'])) {
  echo "Invalid Access!";
  exit;
}

$key = array_search($_POST["id"], array_column($obj["Dec"]["data"], 'id'));
$obj["Dec"]["data"][$key]["show_pattern"] = (int)$_POST['show_pattern'];
writeSettingData($obj);
exit;
