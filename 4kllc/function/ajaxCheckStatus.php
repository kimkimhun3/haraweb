<?php
header("Content-type: text/html; charset=UTF-8");
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest' || !isset($_POST["id"])) {
  echo "Invalid Access!";
  exit;
}
include_once 'function.php';

$result = checkStatus($_POST["id"]);
header("Content-type: application/json; charset=UTF-8");
echo json_encode((bool)$result);
exit;
