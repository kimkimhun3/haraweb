<?php
include_once 'function.php';
/*
session_start();
if (!isLogin()) {
  header('HTTP/1.0 401 Unauthorized');
  die();
}*/
header("Content-type: text/html; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
  echo "Invalid Access!";
  exit;
}
if (!isset($_POST['restart'])) {
  echo "Invalid Access!";
  exit;
}

//Log Write
LogOut("INFO", "Restart Setting Start");
$msg = "OK";

$result = setRestart();
if (!$result[0]) {
  $msg = $result[2];
}
//Log Write
LogOut("INFO", "Restart Setting End");
echo $msg;
exit;
