<?php
include_once 'function.php';
session_start();
$keep = isset($_POST["keep"]) && $_POST["keep"] === "true" ? true : false;
/*if(!isLogin($_POST["key"])){*/
if (!isLogin($keep)) {
  //header('HTTP/1.0 401 Unauthorized');
  //die();
  echo "false";
  exit;
}

echo "true";
exit;
