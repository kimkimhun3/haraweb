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
if (
  !isset($_POST['username']) || !isset($_POST['new_password'])
  || !isset($_POST['old_password']) || !isset($_POST['confirm_password'])
  || strlen($_POST['username']) > 32
  || strlen($_POST['new_password']) > 32
  || strlen($_POST['confirm_password']) > 32
  || !checkPatternMatch("symbol", $_POST["username"])
  || !checkPatternMatch("symbol", $_POST["new_password"])
  || !checkPatternMatch("symbol", $_POST["confirm_password"])
) {
  echo "Invalid Access!";
  exit;
}
$superusername = "hytec-6061";
if ($_POST['username'] == $superusername) {
  echo "Invalid Username!";
  exit;
}
$session_name = $obj["mode"];
if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
}else{
  $session_name = $obj["mode"]."_p";
}
if (!isAccount($_SESSION[$session_name]["user"], $_POST['old_password'])) {
  echo $arrLang["message"]["user_oldpass_ng"];
  exit;
}
if ($_POST['new_password'] != $_POST['confirm_password']) {
  echo $arrLang["message"]["user_pass_ng"];
  exit;
}

//Log Write
LogOut("INFO", "User Setting Start");

$msg = "OK";

//Set a Data for object
$obj['user']["username"] = $_POST['username'];
$obj['user']['password'] = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

//Log Write

//Write a object in Setting File
writeSettingData($obj);

echo $msg;
//Log Write
LogOut("INFO", "User Setting End");
exit;
